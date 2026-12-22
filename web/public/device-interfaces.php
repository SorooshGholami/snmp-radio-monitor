<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();
$ip = wizard_require_device();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $selected = (array) ($_POST['interfaces'] ?? []);
    $speeds   = (array) ($_POST['speeds'] ?? []);
    if ($selected === []) { $errors[] = 'Select at least one interface to monitor.'; }
    $names = [];
    $expected = [];
    foreach ($selected as $name) {
        $name = (string) $name;
        $nameErrors = validate_interface_name($name);
        if ($nameErrors !== []) { $errors = array_merge($errors, $nameErrors); continue; }
        $speed = trim((string) ($speeds[$name] ?? ''));
        if ($speed === '') { $errors[] = "Enter expected speed for '{$name}'."; continue; }
        $speedErrors = validate_interface_speed($speed);
        if ($speedErrors !== []) { $errors = array_merge($errors, $speedErrors); continue; }
        $names[] = $name;
        $expected[] = $speed;
    }
    if ($errors === []) {
        db_query('DELETE FROM Devices WHERE IP = ? AND IfName IS NOT NULL', [$ip]);
        db_query('UPDATE Devices SET ChoiceIfName = ?, ChoiceIfSpeed = ? WHERE IP = ? AND IfName IS NULL', [implode(',', $names), implode(',', $expected), $ip]);
        redirect('device-signal.php');
    }
}

$discovery  = monitor_discover_interfaces($ip);
$interfaces = db_all('SELECT IfName, IfSpeed FROM Devices WHERE IP = ? AND IfName IS NOT NULL ORDER BY id', [$ip]);
$brand      = (string) db_value('SELECT Brand FROM Devices WHERE IP = ? AND Brand IS NOT NULL LIMIT 1', [$ip]);

wizard_header('Select Interfaces & Expected Speeds', "Live SNMP walk from {$ip} ({$brand}). Tick each interface to watch.", 'device-interfaces.php');
?>
<?= errors_to_html($errors) ?>
<?php if ($interfaces === []): ?>
<div class="banner banner-crit" style="margin-bottom:14px;">
  <strong>No interfaces discovered on <?= e($ip) ?>.</strong> Verify reachability and SNMP community.
</div>
<?php if (!$discovery['ok'] && $discovery['output'] !== ''): ?>
<pre class="pre-box"><?= e($discovery['output']) ?></pre>
<?php endif; ?>
<div style="margin-top:16px;"><a class="btn" href="<?= e(base_path('device-new.php')) ?>">&larr; Start over</a></div>
<?php else: ?>
<form method="post" action="<?= e(base_path('device-interfaces.php')) ?>" class="form-stack">
  <?= csrf_field() ?>
<?php foreach ($interfaces as $idx => $iface):
        $name = (string) $iface['IfName'];
        $spd  = (string) ($iface['IfSpeed'] ?? '1000');
?>
  <div class="iface-row">
    <label class="check">
      <input type="checkbox" name="interfaces[]" value="<?= e($name) ?>"<?= $idx === 0 ? ' checked' : '' ?>>
      <span><?= e($name) ?></span>
    </label>
    <div style="display:flex;align-items:center;gap:8px;">
      <input type="text" class="input mono" style="width:120px" name="speeds[<?= e($name) ?>]" value="<?= e($spd) ?>" inputmode="numeric">
      <span class="faint mono" style="font-size:12px;">Mb expected (live: <?= e($spd) ?> Mb)</span>
    </div>
  </div>
<?php endforeach; ?>
  <div style="display:flex;justify-content:flex-end;margin-top:8px;">
    <button type="submit" class="btn btn-primary">Read signal strength &rarr;</button>
  </div>
</form>
<?php endif; ?>
<?php wizard_footer();
