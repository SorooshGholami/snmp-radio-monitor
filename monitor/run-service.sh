#!/bin/bash
#
# Starts, stops and inspects the long-running monitoring services.
#
#   monitor/run-service.sh start   poll-devices
#   monitor/run-service.sh stop    poll-devices
#   monitor/run-service.sh status
#   monitor/run-service.sh restart all
#
# This replaces four near-identical wrapper scripts, each of which re-launched
# one service in an endless shell loop with no record of what was running. Each
# service now writes a PID file, so stopping one and checking whether one died
# are both possible.
#
# On a systemd host, prefer the unit files in monitor/systemd/ - they give you
# proper restart-on-failure and journal integration. This script exists for
# hosts without systemd, and for running a service in the foreground while
# debugging.

set -uo pipefail

export SCRIPT_NAME="run-service"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"

readonly SERVICES=(poll-devices collect-server-stats sync-alert-chart)

pid_file()  { printf '%s/%s.pid' "$RUNTIME_DIR" "$1"; }
log_file()  { printf '%s/%s.log' "$RUNTIME_DIR" "$1"; }

is_known_service() {
    local candidate="$1" service
    for service in "${SERVICES[@]}"; do
        [[ "$service" == "$candidate" ]] && return 0
    done
    return 1
}

service_pid() {
    local file; file="$(pid_file "$1")"
    [[ -r "$file" ]] || return 1

    local pid; pid="$(cat "$file")"
    # A PID file left behind by a crash points at nothing, or worse at some
    # unrelated process that has since reused the number.
    if [[ -n "$pid" ]] && kill -0 "$pid" 2>/dev/null; then
        printf '%s' "$pid"
        return 0
    fi
    return 1
}

start_service() {
    local service="$1"

    if service_pid "$service" >/dev/null; then
        log_info "$service is already running (pid $(service_pid "$service"))"
        return 0
    fi

    nohup "$MONITOR_DIR/$service.sh" >>"$(log_file "$service")" 2>&1 &
    printf '%s' "$!" > "$(pid_file "$service")"
    log_info "$service started (pid $!), logging to $(log_file "$service")"
}

stop_service() {
    local service="$1" pid

    if ! pid="$(service_pid "$service")"; then
        log_info "$service is not running"
        rm -f "$(pid_file "$service")"
        return 0
    fi

    kill -TERM "$pid" 2>/dev/null

    # Give the service a few seconds to finish the checks already in flight
    # before insisting.
    local waited=0
    while (( waited < 10 )) && kill -0 "$pid" 2>/dev/null; do
        sleep 1
        (( waited++ ))
    done
    kill -0 "$pid" 2>/dev/null && kill -KILL "$pid" 2>/dev/null

    rm -f "$(pid_file "$service")"
    log_info "$service stopped"
}

status_service() {
    local service="$1" pid
    if pid="$(service_pid "$service")"; then
        printf '  %-22s running (pid %s)\n' "$service" "$pid"
    else
        printf '  %-22s stopped\n' "$service"
    fi
}

# Expand "all" or an empty argument to the full service list.
resolve_targets() {
    local requested="${1:-all}"
    if [[ "$requested" == "all" ]]; then
        printf '%s\n' "${SERVICES[@]}"
    elif is_known_service "$requested"; then
        printf '%s\n' "$requested"
    else
        die "unknown service '$requested'. Known services: ${SERVICES[*]}"
    fi
}

action="${1:-status}"
target="${2:-all}"

case "$action" in
    start)   while read -r s; do start_service  "$s"; done < <(resolve_targets "$target") ;;
    stop)    while read -r s; do stop_service   "$s"; done < <(resolve_targets "$target") ;;
    status)  printf 'SNMP Monitor services:\n'
             while read -r s; do status_service "$s"; done < <(resolve_targets "$target") ;;
    restart) while read -r s; do stop_service   "$s"; start_service "$s"; done < <(resolve_targets "$target") ;;
    *)
        printf 'Usage: %s {start|stop|restart|status} [service|all]\n\n' "$(basename "$0")" >&2
        printf 'Services: %s\n' "${SERVICES[*]}" >&2
        exit 64  # EX_USAGE
        ;;
esac
