#!/bin/bash
set -euo pipefail

ROOT="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

echo "=== 1. PHP syntax check (php -l) ==="
php_count=0
while IFS= read -r -d '' f; do
    php -l "$f" >/dev/null
    php_count=$((php_count + 1))
done < <(find web tools -name '*.php' -print0)
echo "PASS: $php_count PHP files linted cleanly"

echo "=== 2. Bash static analysis (shellcheck) ==="
sh_files=()
while IFS= read -r -d '' f; do
    sh_files+=("$f")
done < <(find monitor tools/mock-lab docker tests -name '*.sh' -print0)
shellcheck -x -S warning "${sh_files[@]}"
echo "PASS: ${#sh_files[@]} Bash scripts passed shellcheck"

echo "=== 3. PHP unit tests (validation.php) ==="
php <<'PYEOF'
<?php
declare(strict_types=1);
require_once 'web/app/validation.php';
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function assert_true(bool $cond, string $msg): void {
    if (!$cond) { fwrite(STDERR, "FAIL: $msg\n"); exit(1); }
}

// Password policy: 8..128 chars, mixed case, digit, symbol
assert_true(validate_password('Noc@Admin2026') === [], 'valid 13-char password');
assert_true(validate_password('VeryLongPassphrase!2026_Secure') === [], 'valid >15-char password');
assert_true(validate_password('Short1@') !== [], 'reject <8 chars');
assert_true(validate_password('NoSymbol2026') !== [], 'reject missing symbol');
assert_true(validate_password('Has Space@2026') !== [], 'reject spaces');

assert_true(validate_ip('192.0.2.10') === [], 'valid IPv4');
assert_true(validate_ip('999.1.2.3') !== [], 'invalid IPv4');
assert_true(validate_snmp_version('2c') === [], 'valid SNMPv2c');
assert_true(validate_snmp_version('3') !== [], 'reject unsupported SNMPv3 without authPriv');
assert_true(validate_interface_speed('1000') === [], 'valid 1G speed');
assert_true(validate_interface_speed('10000') === [], 'valid 10G speed');
assert_true(validate_interface_speed('0') !== [], 'reject 0 speed');
assert_true(validate_signal_threshold('75') === [], 'valid signal threshold');
assert_true(validate_signal_threshold('105') !== [], 'reject signal >100');
assert_true(validate_webhook_url('') === [], 'allow empty webhook');
assert_true(validate_webhook_url('https://hooks.example.com/abc') === [], 'valid https webhook');
assert_true(validate_webhook_url('ftp://bad.example.com') !== [], 'reject ftp webhook');
echo "PASS: all PHP validation unit tests passed\n";
PYEOF

echo "=== 4. Bash unit tests (validation.sh, sql_quote, cooldown & recovery) ==="
TMP_TEST="$(mktemp -d)"
trap 'rm -rf "$TMP_TEST"' EXIT
cat > "$TMP_TEST/test.conf" <<CONF
DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_USER="test"
DB_PASSWORD="test"
DB_DEVICE_SCHEMA="Device_Information"
DB_USER_SCHEMA="User_Information"
RUNTIME_DIR="$TMP_TEST/var"
ALERT_COOLDOWN_SECONDS="300"
CONF

SNMP_MONITOR_CONFIG="$TMP_TEST/test.conf" bash -c '
set -euo pipefail
source monitor/lib/common.sh
source monitor/lib/validation.sh
source monitor/lib/notify.sh

is_ipv4 "192.0.2.10"
! is_ipv4 "300.1.1.1"
is_http_url "https://hooks.example.com/test"
! is_http_url "javascript:alert(1)"

quoted="$(sql_quote "O'\''Reilly\\test")"
[[ "$quoted" == "'\''O\'\''Reilly\\\\test'\''" ]]

# Cooldown & recovery tests
alert_should_fire "signal_192.0.2.12"
! alert_should_fire "signal_192.0.2.12"   # suppressed within cooldown
alert_clear_if_active "signal_192.0.2.12" # returns 0 -> recovery triggered
! alert_clear_if_active "signal_192.0.2.12" # already cleared -> returns 1

# Mock SNMP lab smoke test
out="$(tools/mock-lab/mock-snmpwalk.sh -v 2c -c public 192.0.2.10 .1.3.6.1.2.1.1.5.0)"
[[ "$out" == *"core-ptp-north"* ]]
tools/mock-lab/mock-ping.sh -c 1 -w 1 192.0.2.10
! tools/mock-lab/mock-ping.sh -c 1 -w 1 192.0.2.15
echo "PASS: all Bash unit & mock-SNMP tests passed"
'

echo "=== ALL TESTS PASSED ==="
