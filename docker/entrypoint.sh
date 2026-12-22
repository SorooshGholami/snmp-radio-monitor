#!/bin/bash
set -euo pipefail

cd /opt/snmp-monitor

if [[ ! -f config/snmp-monitor.conf ]]; then
    cat > config/snmp-monitor.conf <<CONF
DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-3306}"
DB_USER="${DB_USER:-snmpmonitor}"
DB_PASSWORD="${DB_PASSWORD:-snmpmonitor_dev}"
DB_DEVICE_SCHEMA="${DB_DEVICE_SCHEMA:-Device_Information}"
DB_USER_SCHEMA="${DB_USER_SCHEMA:-User_Information}"
WEB_BASE_PATH="${WEB_BASE_PATH:-/}"
SESSION_TIMEOUT_SECONDS="${SESSION_TIMEOUT_SECONDS:-1800}"
LOGIN_MAX_ATTEMPTS="${LOGIN_MAX_ATTEMPTS:-5}"
LOGIN_ATTEMPT_WINDOW_MINUTES="${LOGIN_ATTEMPT_WINDOW_MINUTES:-5}"
POLL_INTERVAL_SECONDS="${POLL_INTERVAL_SECONDS:-5}"
MAX_PARALLEL_CHECKS="${MAX_PARALLEL_CHECKS:-10}"
SERVER_STATS_INTERVAL_SECONDS="${SERVER_STATS_INTERVAL_SECONDS:-3}"
HISTORY_INTERVAL_SECONDS="${HISTORY_INTERVAL_SECONDS:-3600}"
SNMP_TIMEOUT_SECONDS="${SNMP_TIMEOUT_SECONDS:-5}"
ALERT_COOLDOWN_SECONDS="${ALERT_COOLDOWN_SECONDS:-300}"
DOWN_BACKOFF_MAX_SECONDS="${DOWN_BACKOFF_MAX_SECONDS:-60}"
ALERT_EMAIL_ENABLED="${ALERT_EMAIL_ENABLED:-no}"
ALERT_WEBHOOK_URL="${ALERT_WEBHOOK_URL:-}"
RETENTION_INFORMATION_DAYS="7"
RETENTION_LOGIN_ATTEMPTS_MONTHS="6"
RETENTION_ALERT_CHART_DAYS="30"
RETENTION_CHART_SAMPLES="24"
CONF
    if [[ "${SNMP_MOCK_LAB:-0}" == "1" ]]; then
        cat >> config/snmp-monitor.conf <<MOCK
SNMP_WALK_BIN="/opt/snmp-monitor/tools/mock-lab/mock-snmpwalk.sh"
PING_BIN="/opt/snmp-monitor/tools/mock-lab/mock-ping.sh"
MOCK
    fi
    chmod 640 config/snmp-monitor.conf
fi

# Wait for MariaDB readiness
for _ in $(seq 1 30); do
    if mysql -h "${DB_HOST:-db}" -P "${DB_PORT:-3306}" -u "${DB_USER:-snmpmonitor}" -p"${DB_PASSWORD:-snmpmonitor_dev}" -e "SELECT 1" >/dev/null 2>&1; then
        break
    fi
    sleep 1
done

if [[ "${SEED_DEMO:-0}" == "1" ]]; then
    php tools/seed-demo.php
fi

monitor/run-service.sh start all
exec php -S 0.0.0.0:8090 -t web/public
