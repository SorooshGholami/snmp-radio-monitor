<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();
$ip        = wizard_require_device();
$errors    = [];
$threshold = trim((string) ($_POST['signal_threshold'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $errors = validate_signal_threshold($threshold);
    if ($errors === []) {
        db_query('UPDATE Devices SET Choice_Signal_Strength = ? WHERE IP = ?', [$threshold, $ip]);
        wizard_finish();
        redirect('devices.php');
    }
}

monitor_read_signal_strength($ip);
$current = db_value('SELECT Signal_Strength FROM Devices WHERE IP = ? AND Signal_Strength IS NOT NULL LIMIT 1', [$ip]);

wizard_header('Signal Strength Threshold', "Set the maximum acceptable signal attenuation for {$ip}.", 'device-signal.php');
?>
<?php if ($current !== null): ?>
<div class="banner banner-ok" style="margin-bottom:14px;">
  Current SNMP reading on <span class="mono"><?= e($ip) ?></span>: <strong class="mono">-<?= e((string) $current) ?> dBm</strong>
</div>
<?php else: ?>
<div class="banner banner-warn" style="margin-bottom:14px;">
  No signal OID reading returned from <span class="mono"><?= e($ip) ?></span>. You can still set a threshold manually.
</div>
<?php endif; ?>
<?= errors_to_html($errors) ?>
<form method="post" action="<?= e(base_path('device-signal.php')) ?>" class="form-stack">
  <?= csrf_field() ?>
  <div class="field">
    <label for="signal_threshold">Alert threshold (positive dBm magnitude, 1–100)</label>
    <input id="signal_threshold" name="signal_threshold" type="text" class="input mono"
           value="<?= e($threshold !== '' ? $threshold : (string) ($current !== null ? min(95, (int) $current + 10) : '75')) ?>"
           maxlength="3" inputmode="numeric" required>
    <p class="hint">Example: entering <span class="mono">75</span> raises an alert when signal weakens past <span class="mono">-75 dBm</span>.</p>
  </div>
  <div style="display:flex;justify-content:flex-end;margin-top:8px;">
    <button type="submit" class="btn btn-primary">Save &amp; start monitoring</button>
  </div>
</form>
<?php wizard_footer();
