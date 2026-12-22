#!/bin/bash
#
# Shared helpers for the monitoring scripts: configuration loading, database
# access, SNMP wrappers, and logging. Every script under monitor/ sources this.

[[ -n "${SNMP_MONITOR_COMMON_LOADED:-}" ]] && return 0
SNMP_MONITOR_COMMON_LOADED=1

set -o pipefail

LIB_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
MONITOR_DIR="$(dirname -- "$LIB_DIR")"
PROJECT_ROOT="$(dirname -- "$MONITOR_DIR")"
CONFIG_FILE="${SNMP_MONITOR_CONFIG:-$PROJECT_ROOT/config/snmp-monitor.conf}"

if [[ ! -r "$CONFIG_FILE" ]]; then
    printf 'FATAL: cannot read configuration file: %s\n' "$CONFIG_FILE" >&2
    printf 'Copy config/snmp-monitor.conf.example to config/snmp-monitor.conf and edit it.\n' >&2
    exit 78  # EX_CONFIG
fi

# shellcheck source=../../config/snmp-monitor.conf.example
source "$CONFIG_FILE"

: "${RUNTIME_DIR:=$PROJECT_ROOT/var}"
mkdir -p "$RUNTIME_DIR" "$RUNTIME_DIR/state" 2>/dev/null || true

# --- Logging --------------------------------------------------------------

log() {
    local level="$1"; shift
    printf '%s [%s] %s: %s\n' \
        "$(date '+%Y-%m-%d %H:%M:%S')" "$level" "${SCRIPT_NAME:-monitor}" "$*" >&2
}

log_info()  { log INFO  "$@"; }
log_warn()  { log WARN  "$@"; }
log_error() { log ERROR "$@"; }

die() {
    log_error "$@"
    exit 1
}

# --- Database -------------------------------------------------------------

MYSQL_DEFAULTS_FILE="$RUNTIME_DIR/mysql-client.cnf"

_write_mysql_defaults_file() {
    local previous_umask
    previous_umask="$(umask)"
    umask 077
    cat > "$MYSQL_DEFAULTS_FILE" <<CNF_EOF
[client]
host=$DB_HOST
port=$DB_PORT
user=$DB_USER
password=$DB_PASSWORD
CNF_EOF
    umask "$previous_umask"
    chmod 600 "$MYSQL_DEFAULTS_FILE" 2>/dev/null || \
        log_warn "could not restrict permissions on $MYSQL_DEFAULTS_FILE"
}

if [[ ! -f "$MYSQL_DEFAULTS_FILE" || "$CONFIG_FILE" -nt "$MYSQL_DEFAULTS_FILE" ]]; then
    _write_mysql_defaults_file
fi

db_query() {
    local schema="$1" sql="$2"; shift 2
    mysql --defaults-extra-file="$MYSQL_DEFAULTS_FILE" "$@" "$schema" -e "$sql"
}

db_device()       { db_query "$DB_DEVICE_SCHEMA" "$1"; }
db_device_rows()  { db_query "$DB_DEVICE_SCHEMA" "$1" -N; }
db_device_value() { db_query "$DB_DEVICE_SCHEMA" "$1" -N -B | head -n 1; }

db_user()         { db_query "$DB_USER_SCHEMA" "$1"; }
db_user_rows()    { db_query "$DB_USER_SCHEMA" "$1" -N; }

sql_quote() {
    local value="$1"
    value="${value//\\/\\\\}"
    value="${value//\'/\\\'}"
    printf "'%s'" "$value"
}

# --- SNMP & Reachability --------------------------------------------------

host_reachable() {
    local ip="$1"
    local ping_cmd="${PING_BIN:-ping}"
    "$ping_cmd" -c 1 -w 1 "$ip" &>/dev/null
}

snmp_get() {
    local version="$1" community="$2" host="$3" oid="$4"
    local walk_cmd="${SNMP_WALK_BIN:-snmpwalk}"

    "$walk_cmd" -v "$version" -c "$community" \
        -t "${SNMP_TIMEOUT_SECONDS:-5}" -r 1 \
        "$host" "$oid" 2>/dev/null |
        cut -d ' ' -f 4- |
        tr -d '"'
}

snmp_walk_indexed() {
    local version="$1" community="$2" host="$3" oid="$4"
    local walk_cmd="${SNMP_WALK_BIN:-snmpwalk}"
    local line oid_part value_part

    "$walk_cmd" -v "$version" -c "$community" \
        -t "${SNMP_TIMEOUT_SECONDS:-5}" -r 1 \
        "$host" "$oid" 2>/dev/null |
    while IFS= read -r line; do
        [[ "$line" == *" = "* ]] || continue
        oid_part="${line%% = *}"
        value_part="${line#* = }"
        value_part="${value_part#*: }"
        value_part="${value_part//\"/}"
        printf '%s\t%s\n' "${oid_part##*.}" "$value_part"
    done
}

# --- Process management ---------------------------------------------------

is_running() {
    local name="$1"
    pgrep -f "monitor/$name" >/dev/null 2>&1
}
