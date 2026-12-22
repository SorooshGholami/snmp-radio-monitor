#!/bin/bash
#
# Sends a test notification across all currently configured alert channels.
# Called safely from the Settings UI via monitor_run('send-test-alert').

set -uo pipefail

export SCRIPT_NAME="send-test-alert"
source "$(dirname -- "${BASH_SOURCE[0]}")/lib/common.sh"
source "$LIB_DIR/validation.sh"
source "$LIB_DIR/notify.sh"

notify "SNMP Monitor test alert" \
       "This is a test notification triggered from the SNMP Radio Monitor console at $(date -u '+%Y-%m-%d %H:%M:%S UTC')." \
       "info"
