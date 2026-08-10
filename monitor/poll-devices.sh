#!/bin/bash
#
# The main polling loop. Reads every configured device, validates the values
# stored for it, and runs check-device.sh for the ones that pass.
#
# Runs until stopped. Start it with:
#   monitor/run-service.sh poll-devices
#
# Two behaviours differ from the original snmp.sh:
#
#   * concurrency is actually limited. The original tried to `wait` after every
#     ten devices, but reused the variable `i` as both the batch counter and an
#     inner loop variable, so the counter was overwritten before it was ever
#     tested and every device forked immediately.
#
#   * a device with bad data no longer generates an email on every pass. At a
#     two second interval that was 1800 identical messages an hour; problems
#     are now logged every pass but mailed at most once per hour per device.

set -uo pipefail

SCRIPT_NAME="poll-devices"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"
source "$LIB_DIR/notify.sh"

readonly VALIDATION_NOTICE_INTERVAL=3600
declare -A last_notified=()

# notify_throttled <key> <subject> <body>
# Sends an alert only if the same key has not been alerted on recently.
notify_throttled() {
    local key="$1" subject="$2" body="$3" now
    now="$(date +%s)"

    if (( now - ${last_notified[$key]:-0} >= VALIDATION_NOTICE_INTERVAL )); then
        last_notified[$key]="$now"
        notify "$subject" "$body"
    fi
}

# device_is_valid <ip> <brand> <interfaces> <speeds> <signal> <version> <community>
# Reports every problem found rather than stopping at the first, so one pass
# tells the operator everything that needs fixing on that row.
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
        in_range "$entry" 1 1000 \
            || problems+=("interface speed '$entry' is not between 1 and 1000")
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

# wait_for_free_slot
# Blocks until fewer than MAX_PARALLEL_CHECKS device checks are running.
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

log_info "started (poll interval ${POLL_INTERVAL_SECONDS:-2}s, max ${MAX_PARALLEL_CHECKS:-10} parallel checks)"

while true; do
    # Named columns rather than SELECT *: the original picked fields out by
    # awk column number, so inserting a column anywhere in the table silently
    # shifted every reading by one.
    while IFS=$'\t' read -r ip brand interfaces speeds signal version community; do
        [[ -n "$ip" ]] || continue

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

    sleep "${POLL_INTERVAL_SECONDS:-2}"
done
