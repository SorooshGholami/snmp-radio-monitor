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

/**
 * Device brands with SNMP support in check-device.sh, mapped to the element
 * ids the stylesheet positions them by.
 *
 * The layout is absolute pixel positioning driven entirely by id, so markup and
 * stylesheet have to agree on the names. They are declared together here rather
 * than being spelled out twice.
 */
const SUPPORTED_BRANDS = [
    'Mikrotik' => 'brandMikrotik',
    'Mimosa'   => 'brandMimosa',
];

/** @var list<string> $errors */
$errors    = [];
$brand     = (string) ($_POST['brand'] ?? '');
$ip        = trim((string) ($_POST['ip'] ?? ''));
$version   = trim((string) ($_POST['snmp_version'] ?? '2c'));
$community = trim((string) ($_POST['snmp_community'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    if (!array_key_exists($brand, SUPPORTED_BRANDS)) {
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

<?php
    // Radio buttons rather than the original pair of checkboxes, which could
    // both be ticked and relied on a JavaScript handler to untick the other.
    // Exclusivity is what radio buttons are for, and it holds with scripting
    // off. The ids match the stylesheet, which positions this page by id.
    foreach (SUPPORTED_BRANDS as $option => $elementId):
?>
    <input type="radio" id="<?= e($elementId) ?>" name="brand" value="<?= e($option) ?>"
           <?= $brand === $option ? 'checked' : '' ?> required>
    <label for="<?= e($elementId) ?>" id="<?= e($elementId) ?>Label"><?= e($option) ?></label>
<?php endforeach; ?>

    <h2 class="text3">Device</h2>

    <label for="ip" class="inp" id="fieldIp">
      <input type="text" id="ip" name="ip" placeholder="&nbsp;" value="<?= e($ip) ?>" required>
      <span class="label">IP Address</span>
      <span class="focus-bg"></span>
    </label>

    <label for="snmp_version" class="inp" id="fieldSnmpVersion">
      <input type="text" id="snmp_version" name="snmp_version" placeholder="&nbsp;"
             value="<?= e($version) ?>" required>
      <span class="label">SNMP Version</span>
      <span class="focus-bg"></span>
    </label>

    <label for="snmp_community" class="inp" id="fieldSnmpCommunity">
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
