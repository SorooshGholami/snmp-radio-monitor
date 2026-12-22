#!/bin/bash
#
# Alert delivery (Email via mailx + generic JSON Webhook via curl)
# plus per-device fault cooldown and automatic recovery tracking.

[[ -n "${SNMP_MONITOR_NOTIFY_LOADED:-}" ]] && return 0
SNMP_MONITOR_NOTIFY_LOADED=1

_setting_or_default() {
    local name="$1" fallback="${2:-}" val=""
    val="$(db_device_value "SELECT value FROM Settings WHERE name = $(sql_quote "$name")" 2>/dev/null || true)"
    if [[ -n "$val" ]]; then
        printf '%s' "$val"
    else
        printf '%s' "$fallback"
    fi
}

_json_escape() {
    local s="$1"
    s="${s//\\/\\\\}"
    s="${s//\"/\\\"}"
    s="${s//$'\n'/\\n}"
    s="${s//$'\r'/}"
    s="${s//$'\t'/\\t}"
    printf '%s' "$s"
}

alert_email()       { _setting_or_default "alert_email" ""; }
alert_webhook_url() { _setting_or_default "alert_webhook_url" "${ALERT_WEBHOOK_URL:-}"; }

_state_file() {
    local safe_key="${1//[^a-zA-Z0-9._-]/_}"
    printf '%s/state/%s.state' "$RUNTIME_DIR" "$safe_key"
}

alert_should_fire() {
    local key="$1"
    local cooldown="${ALERT_COOLDOWN_SECONDS:-300}"
    local file now prev=0
    file="$(_state_file "$key")"
    now="$(date +%s)"

    if [[ -r "$file" ]]; then
        prev="$(cat "$file" 2>/dev/null || printf '0')"
        is_number "$prev" || prev=0
    fi

    if (( cooldown <= 0 || now - prev >= cooldown )); then
        mkdir -p "$RUNTIME_DIR/state" 2>/dev/null || true
        printf '%s\n' "$now" > "$file"
        return 0
    fi

    return 1
}

alert_clear_if_active() {
    local key="$1"
    local file
    file="$(_state_file "$key")"
    if [[ -f "$file" ]]; then
        rm -f "$file"
        return 0
    fi
    return 1
}

notify() {
    local subject="$1" body="$2" severity="${3:-warning}"
    local delivered=0 recipient webhook

    if [[ "${ALERT_EMAIL_ENABLED:-yes}" == "yes" ]]; then
        recipient="$(alert_email)"
        if is_email "$recipient"; then
            if command -v mailx >/dev/null 2>&1; then
                if printf '%s\n' "$body" | mailx -s "$subject" "$recipient"; then
                    log_info "email alert sent to $recipient: $subject"
                    delivered=1
                else
                    log_warn "mailx failed while sending: $subject"
                fi
            else
                log_warn "mailx not installed; skipping email delivery for: $subject"
            fi
        fi
    fi

    webhook="$(alert_webhook_url)"
    if is_http_url "$webhook" && command -v curl >/dev/null 2>&1; then
        local payload
        payload="$(printf '{"service":"snmp-radio-monitor","severity":"%s","subject":"%s","message":"%s","text":"[%s] %s\\n%s","timestamp":"%s"}' \
            "$(_json_escape "$severity")" \
            "$(_json_escape "$subject")" \
            "$(_json_escape "$body")" \
            "$(_json_escape "$severity")" \
            "$(_json_escape "$subject")" \
            "$(_json_escape "$body")" \
            "$(date -u '+%Y-%m-%dT%H:%M:%SZ')")"
        if curl -fsS --max-time 8 -H 'Content-Type: application/json' -d "$payload" "$webhook" >/dev/null 2>&1; then
            log_info "webhook alert sent: $subject"
            delivered=1
        else
            log_warn "webhook delivery failed for: $subject"
        fi
    fi

    if (( delivered == 0 )); then
        log_info "alert recorded locally (no active external channel): $subject"
    fi

    return 0
}
