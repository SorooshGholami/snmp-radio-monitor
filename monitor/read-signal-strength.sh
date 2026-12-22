#!/bin/bash
#
# Reads the current signal strength off a device and stores it, so the web
# interface can show the operator a real reading while they choose a threshold.
#
# Called by web/public/device-signal.php while adding a device.
#
#   monitor/read-signal-strength.sh <ip>

set -uo pipefail

export SCRIPT_NAME="read-signal-strength"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"

(( $# == 1 )) || die "usage: $(basename "$0") <ip>"

readonly IP="$1"
is_ipv4 "$IP" || die "'$IP' is not a valid IPv4 address"

readonly OID_MIKROTIK_SIGNAL='.1.3.6.1.4.1.14988.1.1.1.2.1.3'
readonly OID_MIMOSA_SIGNAL='.1.3.6.1.4.1.43356.2.1.2.6.6'

read -r brand version community < <(db_device_rows "
    SELECT COALESCE(Brand, ''), COALESCE(snmp_version, ''), COALESCE(snmp_community, '')
      FROM Devices
     WHERE IP = $(sql_quote "$IP")
     LIMIT 1")

[[ -n "${version:-}" && -n "${community:-}" ]] || die "no SNMP settings stored for $IP"

already_read="$(db_device_value "
    SELECT COUNT(*) FROM Devices
     WHERE IP = $(sql_quote "$IP") AND Signal_Strength IS NOT NULL")"

if [[ "$already_read" != "0" ]]; then
    log_info "$IP already has a stored signal reading, nothing to do"
    exit 0
fi

case "${brand:-}" in
    Mikrotik) raw="$(snmp_get "$version" "$community" "$IP" "$OID_MIKROTIK_SIGNAL" | head -n 1)" ;;
    Mimosa)   raw="$(snmp_get "$version" "$community" "$IP" "$OID_MIMOSA_SIGNAL"   | head -n 1)"
              raw="${raw%?}" ;;   # Mimosa appends a decimal place
    *)        die "unknown brand '${brand:-}' for $IP" ;;
esac

# Reported as a negative dBm value; stored without the sign so that a larger
# number means a weaker signal, matching how thresholds are entered.
signal="${raw//-/}"
is_number "$signal" || die "$IP returned no usable signal reading"

db_device "UPDATE Devices
              SET Signal_Strength = $(sql_quote "$signal")
            WHERE IP = $(sql_quote "$IP")"

log_info "recorded signal strength $signal for $IP"
