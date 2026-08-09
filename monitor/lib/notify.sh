#!/bin/bash
#
# Alert delivery.
#
# Alerts are sent by email only. The project previously also pushed every alert
# through `telegram-cli`, passing unquoted message text straight into a shell
# command; that delivery channel has been removed entirely.

[[ -n "${SNMP_MONITOR_NOTIFY_LOADED:-}" ]] && return 0
SNMP_MONITOR_NOTIFY_LOADED=1

# The destination address is managed from the web interface and stored in the
# Settings table. It is looked up once per process and cached, so a long-running
# poll loop does not query for it on every device.
_ALERT_EMAIL_CACHE=""

alert_email() {
    if [[ -z "$_ALERT_EMAIL_CACHE" ]]; then
        _ALERT_EMAIL_CACHE="$(db_device_value \
            "SELECT value FROM Settings WHERE name = 'alert_email'")"
    fi
    printf '%s' "$_ALERT_EMAIL_CACHE"
}

# notify <subject> <body>
# Sends one alert email. Never fails the caller: a broken mail setup should not
# stop monitoring, it should just be logged.
notify() {
    local subject="$1" body="$2" recipient

    if [[ "${ALERT_EMAIL_ENABLED:-yes}" != "yes" ]]; then
        log_info "alerting disabled, would have sent: $subject"
        return 0
    fi

    recipient="$(alert_email)"

    if ! is_email "$recipient"; then
        log_warn "no valid alert address configured, dropping alert: $subject"
        return 0
    fi

    # Both arguments are quoted, so a device name containing shell punctuation
    # is treated as text rather than as part of the command.
    if printf '%s\n' "$body" | mailx -s "$subject" "$recipient"; then
        log_info "alert sent to $recipient: $subject"
    else
        log_warn "mailx failed while sending: $subject"
    fi
}
