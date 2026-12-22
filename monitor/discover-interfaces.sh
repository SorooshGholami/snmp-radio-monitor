#!/bin/bash
#
# Reads the interface list off a device and records it, so the web interface
# can offer the operator a set of interfaces to choose from.
#
# Called by web/public/device-interfaces.php while adding a device.
#
#   monitor/discover-interfaces.sh <ip>
#
# Two problems in the original are fixed here. It looked up "the device that
# was added most recently" globally rather than being told which device to
# work on, so two operators adding devices at the same time would overwrite
# each other's rows. And it wrote each interface as a separate row containing
# only a name, then a second set of rows containing only a speed, leaving the
# two to be matched up later by ordering. Name and speed are now written to the
# same row.

set -uo pipefail

export SCRIPT_NAME="discover-interfaces"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"

(( $# == 1 )) || die "usage: $(basename "$0") <ip>"

readonly IP="$1"
is_ipv4 "$IP" || die "'$IP' is not a valid IPv4 address"

readonly OID_IF_DESCRIPTIONS='.1.3.6.1.2.1.2.2.1.2'
readonly OID_IF_HIGH_SPEED='.1.3.6.1.2.1.31.1.1.1.15'

read -r brand version community < <(db_device_rows "
    SELECT COALESCE(Brand, ''), COALESCE(snmp_version, ''), COALESCE(snmp_community, '')
      FROM Devices
     WHERE IP = $(sql_quote "$IP")
     LIMIT 1")

[[ -n "${version:-}" && -n "${community:-}" ]] || die "no SNMP settings stored for $IP"

# Discovery only runs once per device. Re-running it after the operator has
# made a selection would duplicate the candidate rows.
already_discovered="$(db_device_value "
    SELECT COUNT(*) FROM Devices
     WHERE IP = $(sql_quote "$IP") AND IfName IS NOT NULL")"

if [[ "$already_discovered" != "0" ]]; then
    log_info "$IP already has discovered interfaces, nothing to do"
    exit 0
fi

# Build an index -> speed lookup once, rather than issuing a fresh snmpwalk per
# interface.
declare -A speed_by_index=()
while IFS=$'\t' read -r index speed; do
    [[ -n "$index" ]] && speed_by_index["$index"]="$speed"
done < <(snmp_walk_indexed "$version" "$community" "$IP" "$OID_IF_HIGH_SPEED")

found=0
while IFS=$'\t' read -r index name; do
    [[ -n "$name" ]] || continue
    is_identifier "$name" || { log_warn "skipping unusable interface name '$name'"; continue; }

    speed="${speed_by_index[$index]:-}"
    is_number "$speed" || speed=""

    db_device "INSERT INTO Devices (IP, Brand, IfName, IfSpeed)
               VALUES ($(sql_quote "$IP"), $(sql_quote "${brand:-}"),
                       $(sql_quote "$name"),
                       $([[ -n "$speed" ]] && sql_quote "$speed" || printf 'NULL'))"
    (( found++ ))
done < <(snmp_walk_indexed "$version" "$community" "$IP" "$OID_IF_DESCRIPTIONS")

if (( found == 0 )); then
    die "$IP returned no interfaces - check the SNMP version and community string"
fi

log_info "recorded $found interfaces for $IP"
