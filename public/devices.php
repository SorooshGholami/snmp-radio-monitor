<?php
/**
 * Device list: everything currently monitored, with a filter box, a delete
 * action, and the entry point to the add-device wizard.
 *
 * Called map.php originally, a name left over from the theme's Google Maps
 * demo page it was built on top of. Nothing on it has been a map for years.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();

if (must_change_password()) {
    redirect('change-password.php');
}

// Only rows that completed the wizard are real devices. The others are the
// interface candidates the wizard writes while it runs.
$devices = db_all(
    'SELECT id, IP, Brand, ChoiceIfName, ChoiceIfSpeed, Choice_Signal_Strength,
            snmp_version, snmp_community, Timestamp
       FROM Devices
      WHERE ChoiceIfName IS NOT NULL
      ORDER BY id DESC'
);

layout_header('Devices', 'devices', ['pageCss' => 'pages/devices.css']);
?>

      <div class="content">
        <div class="device-toolbar">
          <a class="btn btn-success" href="<?= e(base_path('device-new.php')) ?>" title="Add a device">
            <i class="fa fa-plus"></i> Add device
          </a>
          <button type="button" class="btn btn-danger" id="deleteDevices" title="Delete selected">
            <i class="fa fa-minus"></i> Delete selected
          </button>

          <div class="search-box">
            <input id="deviceFilter" type="text" placeholder="Filter devices">
          </div>
        </div>

        <h3 class="text-center">Add, delete and search monitored devices</h3>

<?php if ($devices === []): ?>
        <p class="text-center">No devices are being monitored yet.</p>
<?php else: ?>
        <div class="table-responsive">
          <table class="table table-bordered device-table">
            <thead>
              <tr>
                <th>IP</th>
                <th>Brand</th>
                <th>Interfaces</th>
                <th>Expected speeds</th>
                <th>Signal threshold</th>
                <th>SNMP version</th>
                <th>Community</th>
                <th>Added</th>
                <th>Select</th>
              </tr>
            </thead>
            <tbody>
<?php foreach ($devices as $device): ?>
              <tr id="device-<?= e((string) $device['id']) ?>">
                <td><?= e((string) $device['IP']) ?></td>
                <td><?= e((string) $device['Brand']) ?></td>
                <td><?= e(trim((string) $device['ChoiceIfName'], ',')) ?></td>
                <td><?= e(trim((string) $device['ChoiceIfSpeed'], ',')) ?></td>
                <td><?= e((string) $device['Choice_Signal_Strength']) ?></td>
                <td><?= e((string) $device['snmp_version']) ?></td>
                <td><?= e((string) $device['snmp_community']) ?></td>
                <td><?= e((string) $device['Timestamp']) ?></td>
                <td>
                  <input type="checkbox" class="device-checkbox"
                         value="<?= e((string) $device['id']) ?>">
                </td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endif; ?>
      </div>

<?php
layout_footer([
    'jsData' => ['csrfToken' => csrf_token()],
    'pageJs' => 'devices.js',
]);
