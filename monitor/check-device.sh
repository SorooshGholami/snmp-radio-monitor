#!/bin/bash
#
# Checks a single device and raises alerts when a reading disagrees with the
# values configured for it in the Devices table.
#
# Three things are checked, in order:
#   1. reachability  - a device that does not answer ping is reported and the
#                      remaining SNMP checks are skipped
#   2. port speed    - the negotiated speed of each selected interface against
#                      the expected speed recorded for it
#   3. signal        - the radio's signal strength against its threshold
#
# A history sample is then written, at most once per HISTORY_INTERVAL_SECONDS
# per device.
#
# Usage:
#   check-device.sh <ip> <brand> <interfaces> <expected-speeds> \
#                   <signal-threshold> <snmp-version> <community>
#
# <interfaces> and <expected-speeds> are the comma separated lists stored in
# Devices.ChoiceIfName and Devices.ChoiceIfSpeed, positionally matched.
#
# This script is normally started by poll-devices.sh rather than by hand.

set -uo pipefail

SCRIPT_NAME="check-device"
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

# Brand specific OIDs, kept together so adding a vendor is a single edit here
# instead of a new branch in three different places.
readonly OID_MIKROTIK_IDENTITY='.1.3.6.1.2.1.1.5.0'
readonly OID_MIKROTIK_SIGNAL='.1.3.6.1.4.1.14988.1.1.1.2.1.3'
readonly OID_MIMOSA_IDENTITY='.1.3.6.1.4.1.43356.2.1.2.3'
readonly OID_MIMOSA_SIGNAL='.1.3.6.1.4.1.43356.2.1.2.6.6'
readonly OID_IF_DESCRIPTIONS='.1.3.6.1.2.1.2.2.1.2'
readonly OID_IF_HIGH_SPEED='.1.3.6.1.2.1.31.1.1.1.15'


# --- Reachability ---------------------------------------------------------

if ! ping -c 1 -w 1 "$IP" &>/dev/null; then
    notify "$IP is down" "Device $IP did not answer a ping."
    log_warn "$IP is down"
    exit 0
fi


# --- Identity -------------------------------------------------------------
# The name the device reports for itself, used to make alerts readable.

device_identity() {
    case "$BRAND" in
        Mikrotik) snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIKROTIK_IDENTITY" | head -n 1 ;;
        Mimosa)   snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIMOSA_IDENTITY"   | head -n 1 ;;
        *)        log_warn "unknown brand '$BRAND' for $IP, cannot read identity"; printf '' ;;
    esac
}

IDENTITY="$(device_identity)"
[[ -n "$IDENTITY" ]] || IDENTITY="$IP"


# --- Port speed -----------------------------------------------------------
# interface_index <name> - the ifIndex the device uses for that interface.
# Needed because ifHighSpeed is addressed by index, not by name.

interface_index() {
    local name="$1"

    snmp_walk_indexed "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_IF_DESCRIPTIONS" |
        awk -F '\t' -v want="$name" '$2 == want { print $1; exit }'
}

# The interface list and the expected speed list are positional: the Nth name
# is expected to run at the Nth speed. Splitting both into arrays makes that
# relationship explicit; the original paired them by piping through `paste` and
# relied on unquoted expansion to re-split the result.
IFS=',' read -r -a interface_names <<< "$INTERFACES"
IFS=',' read -r -a expected_speeds <<< "$EXPECTED_SPEEDS"

observed_speed=""

for position in "${!interface_names[@]}"; do
    name="${interface_names[$position]}"
    expected="${expected_speeds[$position]:-}"

    # Trailing commas in the stored lists produce empty trailing entries.
    [[ -n "$name" && -n "$expected" ]] || continue

    if ! is_identifier "$name"; then
        log_warn "$IP: skipping malformed interface name '$name'"
        continue
    fi

    index="$(interface_index "$name")"
    if [[ -z "$index" ]]; then
        log_warn "$IP: interface '$name' not present on the device"
        continue
    fi

    current="$(snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_IF_HIGH_SPEED.$index" | head -n 1)"
    if ! is_number "$current"; then
        log_warn "$IP: no speed reading for interface '$name'"
        continue
    fi

    observed_speed="$current"

    if [[ "$current" != "$expected" ]]; then
        notify "Check your port speed" \
"Device: $IP ($IDENTITY)
Interface: $name
Expected speed: $expected Mb
Current speed: $current Mb"

        db_device "INSERT INTO Alert
                       (IP, Identity, CurrentPortSpeed, TruePortSpeed, BellTable, BellCount)
                   VALUES
                       ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                        $(sql_quote "$current"), $(sql_quote "$expected"), 1, 1)"

        log_info "$IP: $name speed $current Mb, expected $expected Mb"
    fi
done


# --- Signal strength ------------------------------------------------------
# Both vendors report signal as a negative dBm value. The sign is dropped so
# the comparison reads naturally: a larger number means a weaker signal, and
# the configured threshold is the weakest value still considered acceptable.

read_signal() {
    local raw
    case "$BRAND" in
        Mikrotik)
            raw="$(snmp_get "$SNMP_VERSION" "$SNMP_COMMUNITY" "$IP" "$OID_MIKROTIK_SIGNAL" | head -n 1)"
            ;;
        Mimosa)
            # Mimosa reports one decimal place; the original dropped it rather
            # than switching the comparison to floating point.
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
    log_warn "$IP: signal threshold '$SIGNAL_THRESHOLD' is not a number between 0 and 100, skipping signal check"
elif ! is_number "$observed_signal"; then
    log_warn "$IP: no signal reading available"
elif (( observed_signal > SIGNAL_THRESHOLD )); then
    notify "Check your signal strength" \
"Device: $IP ($IDENTITY)
Threshold: $SIGNAL_THRESHOLD
Current signal: $observed_signal"

    db_device "INSERT INTO Alert
                   (IP, Identity, CurrentSignalStrength, TrueSignalStrength, BellTable, BellCount)
               VALUES
                   ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                    $(sql_quote "$observed_signal"), $(sql_quote "$SIGNAL_THRESHOLD"), 1, 1)"

    log_info "$IP: signal $observed_signal, threshold $SIGNAL_THRESHOLD"
fi


# --- History --------------------------------------------------------------
# One sample per device per HISTORY_INTERVAL_SECONDS. The original wrote a row
# whenever the wall clock minute happened to be :00, which with a two second
# poll interval produced about thirty duplicate rows every hour. Asking the
# database when this device was last recorded gives exactly one.

last_sample_age="$(db_device_value \
    "SELECT COALESCE(TIMESTAMPDIFF(SECOND, MAX(LastUpdate), NOW()), 999999)
       FROM Information
      WHERE IP = $(sql_quote "$IP")")"

if is_number "$last_sample_age" && (( last_sample_age >= ${HISTORY_INTERVAL_SECONDS:-3600} )); then
    db_device "INSERT INTO Information (IP, Identity, SignalStrength, PortSpeed)
               VALUES ($(sql_quote "$IP"), $(sql_quote "$IDENTITY"),
                       $(sql_quote "$observed_signal"), $(sql_quote "$observed_speed"))"
fi
