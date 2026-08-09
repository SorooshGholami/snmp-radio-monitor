#!/bin/bash
#
# Input validation for values read out of the Devices table.
#
# These are functions rather than bare regex strings because of a subtlety in
# Bash: inside [[ ... =~ ... ]] a quoted right-hand side is matched literally,
# not as a pattern. The original scripts stored patterns in variables and used
# some of them quoted, so those checks silently never matched and the
# validation branch was dead code. Wrapping each check in a function makes the
# usage impossible to get wrong at the call site.

[[ -n "${SNMP_MONITOR_VALIDATION_LOADED:-}" ]] && return 0
SNMP_MONITOR_VALIDATION_LOADED=1

_IPV4_OCTET='([1-9]?[0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])'

# is_ipv4 <value>
is_ipv4() {
    [[ -n "$1" ]] || return 1
    [[ $1 =~ ^${_IPV4_OCTET}\.${_IPV4_OCTET}\.${_IPV4_OCTET}\.${_IPV4_OCTET}$ ]]
}

# is_number <value>
is_number() {
    [[ -n "$1" ]] || return 1
    [[ $1 =~ ^[0-9]+$ ]]
}

# is_alphanumeric <value>
is_alphanumeric() {
    [[ -n "$1" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9]+$ ]]
}

# is_identifier <value>
# Alphanumerics plus the punctuation legitimately found in interface names and
# SNMP community strings.
is_identifier() {
    [[ -n "$1" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9._@-]+$ ]]
}

# is_email <value>
is_email() {
    [[ -n "$1" ]] || return 1
    [[ $1 =~ ^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$ ]]
}

# in_range <value> <min> <max>
# Numeric bounds check that fails cleanly on non-numeric input instead of
# letting Bash arithmetic evaluate it.
in_range() {
    is_number "$1" || return 1
    (( $1 >= $2 && $1 <= $3 ))
}

# max_length <value> <limit>
max_length() {
    (( ${#1} <= $2 ))
}
