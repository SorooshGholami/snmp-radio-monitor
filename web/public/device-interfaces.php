<?php
/**
 * Add device, step 2: choose which interfaces to watch and what speed each
 * one should be running at.
 *
 * Was Devices3.php (a heading), Devices4.php (1440 lines, of which 1320 were
 * an inline stylesheet) and Devices5.php (the handler). Devices3 existed only
 * to print a title and then `include "Devices4.php"`.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/wizard.php';

require_login();

$ip = wizard_require_device();

/** @var list<string> $errors */
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    /** @var array<int, string> $selected */
    $selected = (array) ($_POST['interfaces'] ?? []);
    /** @var array<string, string> $speeds */
    $speeds   = (array) ($_POST['speeds'] ?? []);

    if ($selected === []) {
        $errors[] = 'Select at least one interface.';
    }

    $names = [];
    $expected = [];

    foreach ($selected as $name) {
        $name = (string) $name;
        $nameErrors = validate_interface_name($name);

        if ($nameErrors !== []) {
            $errors = array_merge($errors, $nameErrors);
            continue;
        }

        $speed = trim((string) ($speeds[$name] ?? ''));
        if ($speed === '') {
            $errors[] = "Enter the expected speed for interface '{$name}'.";
            continue;
        }

        $speedErrors = validate_interface_speed($speed);
        if ($speedErrors !== []) {
            $errors = array_merge($errors, $speedErrors);
            continue;
        }

        $names[] = $name;
        $expected[] = $speed;
    }

    if ($errors === []) {
        // Stored as comma separated lists, matched by position. That is the
        // shape check-device.sh reads, so it is kept.
        db_query(
            'UPDATE Devices SET ChoiceIfName = ?, ChoiceIfSpeed = ? WHERE IP = ?',
            [implode(',', $names), implode(',', $expected), $ip]
        );

        // The candidate rows written during discovery have served their
        // purpose. Deleting them here also stops them being offered again if
        // the operator revisits this step.
        db_query(
            'DELETE FROM Devices WHERE IP = ? AND ChoiceIfName IS NULL',
            [$ip]
        );

        redirect('device-signal.php');
    }
}

// Ask the device what interfaces it has. The script is a no-op when this has
// already run for the device, so a page refresh does not duplicate anything.
$discovery = monitor_discover_interfaces($ip);

$interfaces = db_all(
    'SELECT IfName, IfSpeed FROM Devices
      WHERE IP = ? AND IfName IS NOT NULL
      ORDER BY id',
    [$ip]
);

$brand = (string) db_value(
    'SELECT Brand FROM Devices WHERE IP = ? AND Brand IS NOT NULL LIMIT 1',
    [$ip]
);

// The speeds the device is currently reporting, shown alongside the form so
// the operator has real numbers to enter expected values against.
$reportedSpeeds = implode(', ', array_filter(array_map(
    static fn (array $row): string => (string) ($row['IfSpeed'] ?? ''),
    $interfaces
)));

wizard_header(
    'Port Speed',
    'Pick the interfaces to watch and the speed each should be running at.',
    'device-interfaces.php',
    'pages/wizard-interfaces.css'
);
?>

<?php
// Brand, address and the reported speeds, each in the element the stylesheet
// positions. These were dropped when the page was rebuilt and are restored:
// choosing an expected speed without being shown the current one is guesswork.
?>
  <p><span id="device"><?= e($brand) ?></span></p>
  <p><span id="ip"><?= e($ip) ?></span></p>
<?php if ($reportedSpeeds !== ''): ?>
  <p>
    <strong id="portspeed2">Port Speed:</strong>&nbsp;
    <span id="portspeed"><?= e($reportedSpeeds) ?></span>
  </p>
<?php endif; ?>

<?= errors_to_html($errors) ?>

<?php if ($interfaces === []): ?>
  <div class="alert alert-danger">
    <p>No interfaces came back from <?= e($ip) ?>.</p>
    <p>Check that the device is reachable and that the SNMP version and community are correct.</p>
<?php if (!$discovery['ok'] && $discovery['output'] !== ''): ?>
    <pre class="discovery-output"><?= e($discovery['output']) ?></pre>
<?php endif; ?>
    <a class="btn btn-secondary" href="<?= e(base_path('device-new.php')) ?>">Start over</a>
  </div>
<?php else: ?>

  <p><strong id="Interface2">Interface:</strong></p>

  <form method="post" action="<?= e(base_path('device-interfaces.php')) ?>">
    <?= csrf_field() ?>

<?php foreach ($interfaces as $interface): ?>
<?php   $name = (string) $interface['IfName']; ?>
    <div id="Interface">
      <div class="checkbox form-inline">
        <label class="check">
          <input type="checkbox" name="interfaces[]" value="<?= e($name) ?>">
          <?= e($name) ?>
        </label>
        <label class="inp">
          <input type="text" name="speeds[<?= e($name) ?>]" placeholder="&nbsp;"
                 value="<?= e((string) ($interface['IfSpeed'] ?? '')) ?>"
                 class="form-control" inputmode="numeric">
          <span class="label">Expected speed for <?= e($name) ?> (Mb)</span>
          <span class="focus-bg"></span>
        </label>
      </div>
    </div>
<?php endforeach; ?>

    <div id="container">
      <button type="submit" class="learn-more">
        <span class="circle" aria-hidden="true"><span class="icon arrow"></span></span>
        <span class="button-text">Continue</span>
      </button>
    </div>
  </form>

<?php endif; ?>

<?php
wizard_footer(['wizard-interfaces.js']);
