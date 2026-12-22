#!/bin/bash
#
# Main polling loop: reads every configured device, applies exponential backoff
# to unreachable devices, validates stored fields, and runs check-device.sh
# concurrently up to MAX_PARALLEL_CHECKS.

set -uo pipefail

export SCRIPT_NAME="poll-devices"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"
source "$LIB_DIR/notify.sh"

readonly VALIDATION_NOTICE_INTERVAL=3600
declare -A last_notified=()
declare -A down_strikes=()
declare -A next_check_at=()

notify_throttled() {
    local key="$1" subject="$2" body="$3" now
    now="$(date +%s)"

    if (( now - ${last_notified[$key]:-0} >= VALIDATION_NOTICE_INTERVAL )); then
        last_notified[$key]="$now"
        notify "$subject" "$body" "warning"
    fi
}

device_is_valid() {
    local ip="$1" brand="$2" interfaces="$3" speeds="$4"
    local signal="$5" version="$6" community="$7"
    local -a problems=()
    local entry

    is_ipv4 "$ip"                                  || problems+=("IP address '$ip' is not a valid IPv4 address")
    { is_alphanumeric "$brand" && max_length "$brand" 15; } \
                                                   || problems+=("brand '$brand' is not a plain alphanumeric name")
    { is_alphanumeric "$version" && max_length "$version" 5; } \
                                                   || problems+=("SNMP version '$version' is invalid")
    { is_identifier "$community" && max_length "$community" 20; } \
                                                   || problems+=("SNMP community is invalid")
    in_range "$signal" 0 100                       || problems+=("signal threshold '$signal' is not between 0 and 100")

    [[ -n "$interfaces" ]] || problems+=("no interfaces selected")
    IFS=',' read -r -a _names <<< "$interfaces"
    for entry in "${_names[@]}"; do
        [[ -n "$entry" ]] || continue
        { is_identifier "$entry" && max_length "$entry" 15; } \
            || problems+=("interface name '$entry' is invalid")
    done

    [[ -n "$speeds" ]] || problems+=("no interface speeds recorded")
    IFS=',' read -r -a _speeds <<< "$speeds"
    for entry in "${_speeds[@]}"; do
        [[ -n "$entry" ]] || continue
        in_range "$entry" 1 10000 \
            || problems+=("interface speed '$entry' is not between 1 and 10000")
    done

    if (( ${#problems[@]} > 0 )); then
        local report
        report="$(printf '  - %s\n' "${problems[@]}")"
        log_warn "device $ip has invalid configuration:"$'\n'"$report"
        notify_throttled "$ip" "Check your device table" \
"The configuration stored for device $ip cannot be used:

$report
Monitoring of this device is paused until the values are corrected."
        return 1
    fi

    return 0
}

should_skip_backoff() {
    local ip="$1" now due
    now="$(date +%s)"
    local state_file="$RUNTIME_DIR/state/down_${ip//[^a-zA-Z0-9._-]/_}.state"
    if [[ ! -f "$state_file" ]]; then
        down_strikes[$ip]=0
        next_check_at[$ip]=0
        return 1
    fi

    due="${next_check_at[$ip]:-0}"
    if (( now < due )); then
        return 0
    fi

    local strikes=$(( ${down_strikes[$ip]:-0} + 1 ))
    down_strikes[$ip]=$strikes
    local base="${POLL_INTERVAL_SECONDS:-5}"
    local max_backoff="${DOWN_BACKOFF_MAX_SECONDS:-60}"
    local delay=$(( base * (1 << (strikes > 4 ? 4 : strikes)) ))
    (( delay > max_backoff )) && delay=$max_backoff
    next_check_at[$ip]=$(( now + delay ))
    return 1
}

wait_for_free_slot() {
    while (( $(jobs -rp | wc -l) >= ${MAX_PARALLEL_CHECKS:-10} )); do
        wait -n 2>/dev/null || break
    done
}

shutdown() {
    log_info "stopping, waiting for running checks to finish"
    wait
    exit 0
}
trap shutdown INT TERM

log_info "started (poll interval ${POLL_INTERVAL_SECONDS:-5}s, max ${MAX_PARALLEL_CHECKS:-10} parallel, cooldown ${ALERT_COOLDOWN_SECONDS:-300}s)"

while true; do
    while IFS=$'\t' read -r ip brand interfaces speeds signal version community; do
        [[ -n "$ip" ]] || continue

        if should_skip_backoff "$ip"; then
            continue
        fi

        if device_is_valid "$ip" "$brand" "$interfaces" "$speeds" \
                           "$signal" "$version" "$community"; then
            wait_for_free_slot
            "$MONITOR_DIR/check-device.sh" \
                "$ip" "$brand" "$interfaces" "$speeds" \
                "$signal" "$version" "$community" &
        fi
    done < <(db_device_rows "
        SELECT IP,
               COALESCE(Brand, ''),
               COALESCE(ChoiceIfName, ''),
               COALESCE(ChoiceIfSpeed, ''),
               COALESCE(Choice_Signal_Strength, ''),
               COALESCE(snmp_version, ''),
               COALESCE(snmp_community, '')
          FROM Devices
         WHERE ChoiceIfName IS NOT NULL")

    sleep "${POLL_INTERVAL_SECONDS:-5}"
done
