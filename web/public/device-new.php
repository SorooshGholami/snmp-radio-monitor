<?php
/**
 * Add device, step 1: which device, and how to reach it over SNMP.
 *
 * Was Devices.php (the form) and Devices2.php (the handler). The handler had
 * the entire body written out twice, once under `if Mikrotik` and once under
 * `elseif Mimosa`, with the two copies differing only in which variable held
 * the brand - including a copy of every validation rule, one of which had
 * drifted out of step with its twin.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();

/** Device brands with SNMP support in check-device.sh. */
const SUPPORTED_BRANDS = ['Mikrotik', 'Mimosa'];

/** @var list<string> $errors */
$errors    = [];
$brand     = (string) ($_POST['brand'] ?? '');
$ip        = trim((string) ($_POST['ip'] ?? ''));
$version   = trim((string) ($_POST['snmp_version'] ?? '2c'));
$community = trim((string) ($_POST['snmp_community'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (!in_array($brand, SUPPORTED_BRANDS, true)) {
        $errors[] = 'Choose one device brand.';
    }

    $errors = array_merge(
        $errors,
        validate_ip($ip),
        validate_snmp_version($version),
        validate_snmp_community($community)
    );

    if ($errors === [] && db_value('SELECT COUNT(*) FROM Devices WHERE IP = ?', [$ip]) > 0) {
        $errors[] = 'That device is already being monitored.';
    }

    if ($errors === []) {
        db_query(
            'INSERT INTO Devices (IP, Brand, snmp_version, snmp_community)
             VALUES (?, ?, ?, ?)',
            [$ip, $brand, $version, $community]
        );

        wizard_set_device($ip);
        redirect('device-interfaces.php');
    }
}

wizard_header(
    'Add Your Device',
    'Tell us where the device is and how to talk to it.',
    'device-new.php',
    'pages/wizard.css'
);
?>

  <div class="background">
<?php for ($i = 0; $i < 20; $i++): ?>
    <span></span>
<?php endfor; ?>
  </div>

<?= errors_to_html($errors) ?>

  <form id="deviceForm" method="post" action="<?= e(base_path('device-new.php')) ?>">
    <?= csrf_field() ?>

    <h2 class="text2">Brand</h2>
    <div class="brand-choice">
<?php foreach (SUPPORTED_BRANDS as $index => $option): ?>
      <input type="radio" id="brand<?= $index ?>" name="brand" value="<?= e($option) ?>"
             <?= $brand === $option ? 'checked' : '' ?> required>
      <label for="brand<?= $index ?>"><?= e($option) ?></label>
<?php endforeach; ?>
    </div>

    <h2 class="text3">Device</h2>

    <label for="ip" class="inp">
      <input type="text" id="ip" name="ip" placeholder="&nbsp;" value="<?= e($ip) ?>" required>
      <span class="label">IP Address</span>
      <span class="focus-bg"></span>
    </label>

    <label for="snmp_version" class="inp">
      <input type="text" id="snmp_version" name="snmp_version" placeholder="&nbsp;"
             value="<?= e($version) ?>" required>
      <span class="label">SNMP Version (1, 2c or 3)</span>
      <span class="focus-bg"></span>
    </label>

    <label for="snmp_community" class="inp">
      <input type="text" id="snmp_community" name="snmp_community" placeholder="&nbsp;"
             value="<?= e($community) ?>" maxlength="20" required>
      <span class="label">SNMP Community</span>
      <span class="focus-bg"></span>
    </label>

    <div class="wrapper">
      <button type="submit" id="button1">Continue</button>
    </div>
  </form>

<?php
wizard_footer();
