#!/bin/bash
#
# Shared helpers for the monitoring scripts: configuration loading, database
# access and logging. Every script under monitor/ sources this file first.
#
# Sourcing it also locates the installation, so nothing below needs to know
# where the project lives on disk.

# Guard against being sourced twice when scripts call each other.
[[ -n "${SNMP_MONITOR_COMMON_LOADED:-}" ]] && return 0
SNMP_MONITOR_COMMON_LOADED=1

set -o pipefail

# --- Locate the installation ----------------------------------------------
# BASH_SOURCE[0] is this file; the project root is two levels up from it.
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
mkdir -p "$RUNTIME_DIR" 2>/dev/null || true


# --- Logging --------------------------------------------------------------
# Messages go to stderr so they never contaminate a function's stdout, which
# is frequently a database value the caller wants to capture.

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
# The password is passed through a 0600 option file rather than on the command
# line, where `ps` would expose it to every user on the machine.

MYSQL_DEFAULTS_FILE="$RUNTIME_DIR/mysql-client.cnf"

_write_mysql_defaults_file() {
    local previous_umask
    previous_umask="$(umask)"
    umask 077
    cat > "$MYSQL_DEFAULTS_FILE" <<EOF
[client]
host=$DB_HOST
port=$DB_PORT
user=$DB_USER
password=$DB_PASSWORD
EOF
    umask "$previous_umask"

    # Set the mode explicitly as well: umask only applies at creation, so an
    # existing file being rewritten would keep whatever mode it already had.
    chmod 600 "$MYSQL_DEFAULTS_FILE" 2>/dev/null || \
        log_warn "could not restrict permissions on $MYSQL_DEFAULTS_FILE"
}

# Rewrite the option file when it is missing or older than the configuration
# it was generated from, so credential changes take effect automatically.
if [[ ! -f "$MYSQL_DEFAULTS_FILE" || "$CONFIG_FILE" -nt "$MYSQL_DEFAULTS_FILE" ]]; then
    _write_mysql_defaults_file
fi

# db_query <schema> <sql> [extra mysql args...]
# Runs a statement and prints whatever the client returns.
db_query() {
    local schema="$1" sql="$2"; shift 2
    mysql --defaults-extra-file="$MYSQL_DEFAULTS_FILE" "$@" "$schema" -e "$sql"
}

# db_device <sql>            - tab separated rows, with a header line
# db_device_rows <sql>       - tab separated rows, no header
# db_device_value <sql>      - first column of the first row only
db_device()       { db_query "$DB_DEVICE_SCHEMA" "$1"; }
db_device_rows()  { db_query "$DB_DEVICE_SCHEMA" "$1" -N; }
db_device_value() { db_query "$DB_DEVICE_SCHEMA" "$1" -N -B | head -n 1; }

db_user()         { db_query "$DB_USER_SCHEMA" "$1"; }
db_user_rows()    { db_query "$DB_USER_SCHEMA" "$1" -N; }

# sql_quote <value>
# Renders a value as a safe single-quoted SQL literal. Every value that reaches
# a query must go through this - the original scripts interpolated raw shell
# variables straight into SQL, which is how a device name could rewrite a
# statement.
sql_quote() {
    local value="$1"
    value="${value//\\/\\\\}"   # backslash first, or it would double-escape
    value="${value//\'/\\\'}"
    printf "'%s'" "$value"
}


# --- SNMP -----------------------------------------------------------------
# snmp_get <version> <community> <host> <oid>
# Prints the value column of every returned row, quotes stripped. Returns
# non-zero when the device does not answer, so callers can react instead of
# silently treating a timeout as an empty reading.
snmp_get() {
    local version="$1" community="$2" host="$3" oid="$4"

    snmpwalk -v "$version" -c "$community" \
             -t "${SNMP_TIMEOUT_SECONDS:-5}" -r 1 \
             "$host" "$oid" 2>/dev/null |
        cut -d ' ' -f 4- |
        tr -d '"'
}

# snmp_walk_indexed <version> <community> <host> <oid>
# Prints one "<index><TAB><value>" row per entry, where <index> is the final
# segment of the returned OID. Tables such as ifDescr are addressed by that
# index elsewhere in the MIB, so it has to be preserved rather than thrown away
# with the rest of the OID.
snmp_walk_indexed() {
    local version="$1" community="$2" host="$3" oid="$4"
    local line oid_part value_part

    snmpwalk -v "$version" -c "$community" \
             -t "${SNMP_TIMEOUT_SECONDS:-5}" -r 1 \
             "$host" "$oid" 2>/dev/null |
    while IFS= read -r line; do
        [[ "$line" == *" = "* ]] || continue
        oid_part="${line%% = *}"
        value_part="${line#* = }"
        value_part="${value_part#*: }"   # drop the "STRING: " / "Gauge32: " tag
        value_part="${value_part//\"/}"
        printf '%s\t%s\n' "${oid_part##*.}" "$value_part"
    done
}


# --- Process management ---------------------------------------------------
# is_running <script-name>
# True when a monitor script of that name already has a live process. Used by
# the watchdog to decide whether a service needs restarting.
is_running() {
    local name="$1"
    pgrep -f "monitor/$name" >/dev/null 2>&1
}
