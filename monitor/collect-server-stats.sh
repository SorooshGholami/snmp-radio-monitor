#!/bin/bash
#
# Samples the monitoring server's own CPU and RAM usage into the Chart table,
# which is what the dashboard's two gauge charts are drawn from.
#
# Runs until stopped. Start it with:
#   monitor/run-service.sh collect-server-stats
#
# This was previously a one-shot script re-launched by a wrapper loop every two
# seconds, which meant a new Bash process, a new config read and a new MySQL
# connection per sample. It now loops internally and reuses everything.

set -uo pipefail

export SCRIPT_NAME="collect-server-stats"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"

command -v mpstat >/dev/null 2>&1 || die "mpstat not found - install the sysstat package"

# cpu_usage_percent
# mpstat reports idle time in its last column; usage is the remainder.
cpu_usage_percent() {
    mpstat 2>/dev/null | awk 'END { printf "%.1f", 100 - $NF }'
}

# ram_usage_percent
ram_usage_percent() {
    free 2>/dev/null | awk '/^Mem/ { printf "%.1f", $3 / $2 * 100 }'
}

trap 'log_info "stopping"; exit 0' INT TERM

log_info "started (sampling every ${SERVER_STATS_INTERVAL_SECONDS:-2}s)"

while true; do
    cpu="$(cpu_usage_percent)"
    ram="$(ram_usage_percent)"

    if [[ -n "$cpu" && -n "$ram" ]]; then
        db_device "INSERT INTO Chart (cpuusage, ramusagepercent)
                   VALUES ($(sql_quote "$cpu"), $(sql_quote "$ram"))"

        # The gauges only ever display the most recent samples, so older rows
        # are dropped as soon as they are written. Trimming here, in the script
        # that does the inserting, replaces a separate wrapper loop that ran a
        # delete script every two seconds purely to keep this table in check.
        db_device "
            DELETE FROM Chart
             WHERE cpuusage IS NOT NULL
               AND ramusagepercent IS NOT NULL
               AND id <= (SELECT keep_from FROM (
                     SELECT MAX(id) - ${RETENTION_CHART_SAMPLES:-14} AS keep_from
                       FROM Chart
                      WHERE cpuusage IS NOT NULL
                        AND ramusagepercent IS NOT NULL
                   ) AS boundary)"
    else
        log_warn "could not read CPU or RAM usage, skipping this sample"
    fi

    sleep "${SERVER_STATS_INTERVAL_SECONDS:-2}"
done
