#!/bin/bash
#
# Removes data that has aged past its retention window. Intended to be run from
# cron a few times a day; see config/crontab.example.
#
# This replaces three separate delete scripts. The fourth one, which trimmed
# the CPU/RAM sample table, now lives in collect-server-stats.sh next to the
# code that writes those rows.
#
# Retention windows are configured in config/snmp-monitor.conf.

set -uo pipefail

export SCRIPT_NAME="prune-database"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"

log_info "pruning aged records"

# Device history samples.
db_device "DELETE FROM Information
            WHERE LastUpdate < NOW() - INTERVAL ${RETENTION_INFORMATION_DAYS:-7} DAY"

# Alert chart counters. The original wiped this table outright once a month;
# an age limit keeps the chart bounded without discarding the current window.
db_device "DELETE FROM Chart
            WHERE bellnumber IS NOT NULL
              AND LastUpdate < NOW() - INTERVAL ${RETENTION_ALERT_CHART_DAYS:-30} DAY"

# Failed login attempts, used for rate limiting.
db_user "DELETE FROM ip
          WHERE timestamp < NOW() - INTERVAL ${RETENTION_LOGIN_ATTEMPTS_MONTHS:-6} MONTH"

log_info "done"
