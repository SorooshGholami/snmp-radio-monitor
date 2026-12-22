#!/bin/bash
#
# Input validation for values read out of the Devices and Settings tables.

[[ -n "${SNMP_MONITOR_VALIDATION_LOADED:-}" ]] && return 0
SNMP_MONITOR_VALIDATION_LOADED=1

_IPV4_OCTET='([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])'

is_ipv4() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^${_IPV4_OCTET}\.${_IPV4_OCTET}\.${_IPV4_OCTET}\.${_IPV4_OCTET}$ ]]
}

is_number() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^[0-9]+$ ]]
}

is_alphanumeric() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9]+$ ]]
}

is_identifier() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9._@-]+$ ]]
}

is_email() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$ ]]
}

is_http_url() {
    [[ -n "${1:-}" ]] || return 1
    [[ $1 =~ ^https?://[^[:space:]]+$ ]]
}


in_range() {
    is_number "${1:-}" || return 1
    (( $1 >= $2 && $1 <= $3 ))
}

max_length() {
    (( ${#1} <= $2 ))
}
