#!/bin/bash
#
# Keeps the dashboard's alert chart in step with the Alert table.
#
# The chart is drawn from Chart.bellnumber, which stores a running count of
# unacknowledged alerts. Whenever a new alert arrives after the last recorded
# count, a fresh count is appended.
#
# Runs until stopped. Start it with:
#   monitor/run-service.sh sync-alert-chart

set -uo pipefail

export SCRIPT_NAME="sync-alert-chart"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"

trap 'log_info "stopping"; exit 0' INT TERM

log_info "started"

while true; do
    # A single statement replaces the original three round trips and the string
    # comparison of two timestamps that it used to decide whether to write.
    db_device "
        INSERT INTO Chart (bellnumber)
        SELECT COUNT(*)
          FROM Alert
         WHERE BellCount = 1
           AND EXISTS (
               SELECT 1 FROM Alert
                WHERE BellCount = 1
                  AND LastUpdate > COALESCE(
                      (SELECT MAX(LastUpdate) FROM Chart WHERE bellnumber IS NOT NULL),
                      '1970-01-01')
           )
        HAVING COUNT(*) > 0"

    sleep "${POLL_INTERVAL_SECONDS:-2}"
done
