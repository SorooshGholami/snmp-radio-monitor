#!/bin/bash
#
# Restarts any monitoring service that is no longer running. Meant to be run
# from cron every few minutes; see config/crontab.example.
#
# The original version of this script had its entire body commented out while
# remaining scheduled in cron, so for the life of the project there was no
# watchdog at all: if the poller died, monitoring stopped silently and nothing
# said so.
#
# On a systemd host this script is unnecessary - use Restart=always in the unit
# files instead.

set -uo pipefail

export SCRIPT_NAME="watchdog"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"

restarted=()

while read -r service; do
    if ! "$MONITOR_DIR/run-service.sh" status "$service" | grep -q running; then
        log_warn "$service is not running, restarting it"
        "$MONITOR_DIR/run-service.sh" start "$service"
        restarted+=("$service")
    fi
done < <(printf '%s\n' poll-devices collect-server-stats sync-alert-chart)

if (( ${#restarted[@]} > 0 )); then
    source "$LIB_DIR/validation.sh"
    source "$LIB_DIR/notify.sh"
    notify "SNMP Monitor restarted a stopped service" \
"The watchdog found these services stopped and restarted them:

$(printf '  - %s\n' "${restarted[@]}")
Check $RUNTIME_DIR for the service logs to find out why they stopped."
fi
