<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();
if (must_change_password()) {
    redirect('change-password.php');
}

$overview = fleet_overview();
$devices  = $overview['devices'];

layout_header('Devices', 'devices');
?>

<div class="card">
  <div class="card-head">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
      <a class="btn btn-primary btn-sm" href="<?= e(base_path('device-new.php')) ?>">+ Add radio</a>
      <button type="button" class="btn btn-danger btn-sm" id="deleteDevices">Delete selected</button>
    </div>
    <input id="deviceFilter" type="text" class="input" style="width:240px" placeholder="Filter by IP, identity, interface...">
  </div>

  <div class="table-wrap">
    <table class="noc-table">
      <thead>
        <tr>
          <th style="width:36px"></th>
          <th>Status</th>
          <th>IP / Identity</th>
          <th>Brand</th>
          <th>Interfaces</th>
          <th>Expected Speeds</th>
          <th>Signal Limit</th>
          <th>SNMP</th>
          <th style="text-align:right">Telemetry</th>
        </tr>
      </thead>
      <tbody id="devicesTableBody">
<?php if ($devices === []): ?>
        <tr><td colspan="9" class="dim">No devices are being monitored yet.</td></tr>
<?php else: ?>
<?php   foreach ($devices as $dev):
            $state = (string) $dev['state'];
            $pillClass = $state === 'crit' ? 'pill-crit' : ($state === 'warn' ? 'pill-warn' : 'pill-ok');
            $stateLabel = $state === 'crit' ? 'DOWN' : ($state === 'warn' ? 'DEGRADED' : 'OK');
?>
        <tr id="device-<?= e((string) $dev['id']) ?>">
          <td><input type="checkbox" class="device-checkbox" value="<?= e((string) $dev['id']) ?>"></td>
          <td><span class="pill <?= $pillClass ?>"><span class="pill-dot"></span><?= $stateLabel ?></span></td>
          <td>
            <div class="mono" style="font-weight:700"><?= e((string) $dev['ip']) ?></div>
            <div class="mono faint" style="font-size:11.5px"><?= e((string) $dev['identity']) ?></div>
          </td>
          <td><?= e((string) $dev['brand']) ?></td>
          <td class="mono" style="font-size:12px"><?= e(implode(', ', (array) $dev['interfaces'])) ?></td>
          <td class="mono" style="font-size:12px"><?= e(implode(', ', (array) $dev['expected_speeds'])) ?> Mb</td>
          <td class="mono">-<?= e((string) $dev['signal_threshold']) ?> dBm</td>
          <td class="mono dim" style="font-size:12px">v<?= e((string) $dev['snmp_version']) ?> / <?= e((string) $dev['snmp_community']) ?></td>
          <td style="text-align:right;white-space:nowrap;">
            <a class="btn btn-sm" href="<?= e(base_path('dashboard.php?chart_search=' . urlencode((string) $dev['ip']))) ?>">Charts</a>
          </td>
        </tr>
<?php   endforeach; ?>
<?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php layout_footer();
