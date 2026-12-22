<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();

const SUPPORTED_BRANDS = [
    'Mikrotik' => 'MikroTik Wireless Radio',
];

$errors    = [];
$brand     = (string) ($_POST['brand'] ?? 'Mikrotik');
$ip        = trim((string) ($_POST['ip'] ?? ''));
$version   = trim((string) ($_POST['snmp_version'] ?? '2c'));
$community = trim((string) ($_POST['snmp_community'] ?? 'public'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (!array_key_exists($brand, SUPPORTED_BRANDS)) { $errors[] = 'Choose a supported radio brand.'; }
    $errors = array_merge($errors, validate_ip($ip), validate_snmp_version($version), validate_snmp_community($community));
    if ($errors === [] && db_value('SELECT COUNT(*) FROM Devices WHERE IP = ?', [$ip]) > 0) {
        $errors[] = 'That IP address is already registered.';
    }
    if ($errors === []) {
        db_query('INSERT INTO Devices (IP, Brand, snmp_version, snmp_community) VALUES (?, ?, ?, ?)', [$ip, $brand, $version, $community]);
        wizard_set_device($ip);
        redirect('device-interfaces.php');
    }
}

wizard_header('Device & SNMP Parameters', 'Enter the radio IP and SNMP credentials to discover its interfaces.', 'device-new.php');
?>
<?= errors_to_html($errors) ?>
<form method="post" action="<?= e(base_path('device-new.php')) ?>" class="form-stack">
  <?= csrf_field() ?>
  <div class="field">
    <label>Device Platform</label>
    <div class="radio-group">
<?php foreach (SUPPORTED_BRANDS as $key => $label): ?>
      <label class="radio-pill">
        <input type="radio" name="brand" value="<?= e($key) ?>"<?= $brand === $key ? ' checked' : '' ?> required>
        <span><?= e($label) ?></span>
      </label>
<?php endforeach; ?>
    </div>
  </div>
  <div class="field">
    <label for="ip">IPv4 Address</label>
    <input id="ip" name="ip" type="text" class="input mono" value="<?= e($ip) ?>" placeholder="192.0.2.16" required autofocus>
  </div>
  <div style="display:grid;grid-template-columns:140px 1fr;gap:12px;">
    <div class="field">
      <label for="snmp_version">SNMP Version</label>
      <select id="snmp_version" name="snmp_version" class="select mono">
        <option value="2c"<?= $version === '2c' ? ' selected' : '' ?>>2c</option>
        <option value="1"<?= $version === '1' ? ' selected' : '' ?>>1</option>
      </select>
    </div>
    <div class="field">
      <label for="snmp_community">SNMP Community</label>
      <input id="snmp_community" name="snmp_community" type="text" class="input mono" value="<?= e($community) ?>" maxlength="20" required>
    </div>
  </div>
  <div style="display:flex;justify-content:flex-end;margin-top:8px;">
    <button type="submit" class="btn btn-primary">Discover interfaces &rarr;</button>
  </div>
</form>
<?php wizard_footer();
