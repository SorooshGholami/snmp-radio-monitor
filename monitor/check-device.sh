#!/bin/bash
#
# Checks a single MikroTik/wireless radio and raises deduplicated alerts +
# recovery notices when readings disagree with configured expectations.

set -uo pipefail

export SCRIPT_NAME="check-device"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"
source "$LIB_DIR/notify.sh"

if (( $# != 7 )); then
    die "expected 7 arguments, got $#. See the usage comment at the top of this file."
fi

readonly IP="$1"
readonly BRAND="$2"
readonly INTERFACES="$3"
readonly EXPECTED_SPEEDS="$4"
readonly SIGNAL_THRESHOLD="$5"
readonly SNMP_VERSION="$6"
readonly SNMP_COMMUNITY="$7"

readonly OID_MIKROTIK_IDENTITY='.1.3.6.1.2.1.1.5.0'
readonly OID_MIKROTIK_SIGNAL='.1.3.6.1.4.1.14988.1.1.1.2.1.3'
readonly OID_MIMOSA_IDENTITY='.1.3.6.1.4.1.43356.2.1.2.3'
readonly OID_MIMOSA_SIGNAL='.1.3.6.1.4.1.43356.2.1.2.6.6'
readonly OID_IF_DESCRIPTIONS='.1.3.6.1.2.1.2.2.1.2'
readonly OID_IF_HIGH_SPEED='.1.3.6.1.2.1.31.1.1.1.15'

# --- Reachability ---------------------------------------------------------

if ! host_reachable "$IP"; then
    if alert_should_fire "down_${IP}"; then
        notify "Device unreachable: $IP" \
               "Device $IP ($BRAND) did not answer ICMP ping." "critical"
        db_device "INSERT INTO Alert
                       (IP, Identity, CurrentPortSpeed, TruePortSpeed, BellTable, BellCount)
                   VALUES
                       ($(sql_quote "$IP"), $(sql_quote "$IP (unreachable)"), 0, 1, 1, 1)"
        log_warn "$IP is down (alert raised)"
    else
        log_warn "$IP is still down (cooldown active)"
    fi
    exit 0
fi

# --- Identity -------------------------------------------------------------

device_identity() {
    case "$BRAND" in
        Mikrotik) snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIKROTIK_IDENTITY" | head -n 1 ;;
        Mimosa)   snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIMOSA_IDENTITY"   | head -n 1 ;;
        *)        log_warn "unknown brand '$BRAND' for $IP, cannot read identity"; printf '' ;;
    esac
}

IDENTITY="$(device_identity)"
[[ -n "$IDENTITY" ]] || IDENTITY="$IP"

if alert_clear_if_active "down_${IP}"; then
    notify "[RECOVERED] Device reachable: $IP ($IDENTITY)" \
           "Device $IP ($IDENTITY) is answering ping again." "ok"
    log_info "$IP ($IDENTITY) recovered"
fi

# --- Port speed -----------------------------------------------------------

declare -A if_index_by_name=()
while IFS=$'\t' read -r idx ifname; do
    [[ -n "$idx" && -n "$ifname" ]] && if_index_by_name["$ifname"]="$idx"
done < <(snmp_walk_indexed "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_IF_DESCRIPTIONS")

IFS=',' read -r -a interface_names <<< "$INTERFACES"
IFS=',' read -r -a expected_speeds <<< "$EXPECTED_SPEEDS"

observed_speed=""
mismatched_speed=""

for position in "${!interface_names[@]}"; do
    name="${interface_names[$position]}"
    expected="${expected_speeds[$position]:-}"

    [[ -n "$name" && -n "$expected" ]] || continue

    if ! is_identifier "$name"; then
        log_warn "$IP: skipping malformed interface name '$name'"
        continue
    fi

    index="${if_index_by_name[$name]:-}"
    if [[ -z "$index" ]]; then
        log_warn "$IP: interface '$name' not present on the device"
        continue
    fi

    current="$(snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_IF_HIGH_SPEED.$index" | head -n 1)"
    if ! is_number "$current"; then
        log_warn "$IP: no speed reading for interface '$name'"
        continue
    fi

    if [[ -z "$observed_speed" ]]; then
        observed_speed="$current"
    fi

    if [[ "$current" != "$expected" ]]; then
        mismatched_speed="$current"
        if alert_should_fire "speed_${IP}_${name}"; then
            notify "Port speed mismatch: $IDENTITY ($name)" \
"Device: $IP ($IDENTITY)
Interface: $name
Expected speed: $expected Mb
Current speed: $current Mb" "warning"

            db_device "INSERT INTO Alert
                           (IP, Identity, CurrentPortSpeed, TruePortSpeed, BellTable, BellCount)
                       VALUES
                           ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                            $(sql_quote "$current"), $(sql_quote "$expected"), 1, 1)"

            log_info "$IP: $name speed $current Mb, expected $expected Mb (alert raised)"
        fi
    else
        if alert_clear_if_active "speed_${IP}_${name}"; then
            notify "[RECOVERED] Port speed restored: $IDENTITY ($name)" \
                   "Device $IP ($IDENTITY) interface $name returned to ${current} Mb." "ok"
            log_info "$IP: $name speed recovered to $current Mb"
        fi
    fi
done

if [[ -n "$mismatched_speed" ]]; then
    observed_speed="$mismatched_speed"
fi

# --- Signal strength ------------------------------------------------------

read_signal() {
    local raw
    case "$BRAND" in
        Mikrotik)
            raw="$(snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIKROTIK_SIGNAL" | head -n 1)"
            ;;
        Mimosa)
            raw="$(snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIMOSA_SIGNAL" | head -n 1)"
            raw="${raw%?}"
            ;;
        *)
            return 1
            ;;
    esac

    printf '%s' "${raw//-/}"
}

observed_signal="$(read_signal)"

if ! in_range "$SIGNAL_THRESHOLD" 0 100; then
    log_warn "$IP: signal threshold '$SIGNAL_THRESHOLD' is not between 0 and 100, skipping signal check"
elif ! is_number "$observed_signal"; then
    log_warn "$IP: no signal reading available"
elif (( observed_signal > SIGNAL_THRESHOLD )); then
    if alert_should_fire "signal_${IP}"; then
        notify "Weak radio signal: $IDENTITY (-${observed_signal} dBm)" \
"Device: $IP ($IDENTITY)
Threshold: -${SIGNAL_THRESHOLD} dBm
Current signal: -${observed_signal} dBm" "warning"

        db_device "INSERT INTO Alert
                       (IP, Identity, CurrentSignalStrength, TrueSignalStrength, BellTable, BellCount)
                   VALUES
                       ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                        $(sql_quote "$observed_signal"), $(sql_quote "$SIGNAL_THRESHOLD"), 1, 1)"

        log_info "$IP: signal -${observed_signal} dBm, threshold -${SIGNAL_THRESHOLD} dBm (alert raised)"
    fi
else
    if alert_clear_if_active "signal_${IP}"; then
        notify "[RECOVERED] Signal strength healthy: $IDENTITY (-${observed_signal} dBm)" \
               "Device $IP ($IDENTITY) signal returned to -${observed_signal} dBm (threshold -${SIGNAL_THRESHOLD} dBm)." "ok"
        log_info "$IP: signal recovered to -${observed_signal} dBm"
    fi
fi

# --- History --------------------------------------------------------------

last_sample_age="$(db_device_value \
    "SELECT COALESCE(TIMESTAMPDIFF(SECOND, MAX(LastUpdate), NOW()), 999999)
       FROM Information
      WHERE IP = $(sql_quote "$IP")")"

if is_number "$last_sample_age" && (( last_sample_age >= ${HISTORY_INTERVAL_SECONDS:-3600} )); then
    db_device "INSERT INTO Information (IP, Identity, SignalStrength, PortSpeed)
               VALUES ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                       $([[ -n "$observed_signal" ]] && sql_quote "$observed_signal" || printf 'NULL'),
                       $([[ -n "$observed_speed" ]] && sql_quote "$observed_speed" || printf 'NULL'))"
fi
