<?php
/**
 * Add device, step 3: the signal strength threshold.
 *
 * Was Devices6.php (926 lines, 835 of them an inline stylesheet) and
 * Devices7.php (the handler). This is the last step; saving it completes the
 * device and hands it to the poller.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();

$ip = wizard_require_device();

/** @var list<string> $errors */
$errors    = [];
$threshold = trim((string) ($_POST['signal_threshold'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $errors = validate_signal_threshold($threshold);

    if ($errors === []) {
        db_query(
            'UPDATE Devices SET Choice_Signal_Strength = ? WHERE IP = ?',
            [$threshold, $ip]
        );

        wizard_finish();
        redirect('devices.php');
    }
}

// Read what the device currently reports, so the operator has a real number to
// set a threshold against. A no-op if it has already been read.
monitor_read_signal_strength($ip);

$current = db_value(
    'SELECT Signal_Strength FROM Devices WHERE IP = ? AND Signal_Strength IS NOT NULL LIMIT 1',
    [$ip]
);

wizard_header(
    'Signal Strength',
    'Alert when the signal gets weaker than this threshold.',
    'device-signal.php',
    'pages/wizard-signal.css'
);
?>

  <p class="device-summary">
    <span id="ip"><?= e($ip) ?></span>
<?php if ($current !== null): ?>
    &mdash; <strong id="signal2">currently reading</strong>
    <span id="signal"><?= e((string) $current) ?></span>
<?php endif; ?>
  </p>

<?php if ($current === null): ?>
  <div class="alert alert-warning">
    No signal reading came back from this device. You can still set a threshold,
    but check the SNMP settings if readings never appear.
  </div>
<?php endif; ?>

<?= errors_to_html($errors) ?>

  <form method="post" action="<?= e(base_path('device-signal.php')) ?>">
    <?= csrf_field() ?>

    <label for="signal_threshold" class="inp">
      <input type="text" id="signal_threshold" name="signal_threshold" placeholder="&nbsp;"
             value="<?= e($threshold !== '' ? $threshold : (string) ($current ?? '')) ?>"
             maxlength="3" inputmode="numeric" required>
      <span class="label">Signal Strength threshold (1-100)</span>
      <span class="focus-bg"></span>
    </label>

    <p class="hint">
      Readings are stored without their minus sign, so a larger number means a weaker
      signal. An alert is raised when the reading rises above this value.
    </p>

    <div id="container">
      <button type="submit" class="learn-more">
        <span class="circle" aria-hidden="true"><span class="icon arrow"></span></span>
        <span class="button-text">Finish</span>
      </button>
    </div>
  </form>

<?php
wizard_footer();
