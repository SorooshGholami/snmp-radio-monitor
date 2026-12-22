<?php
declare(strict_types=1);

$openAlerts = db_all(
    'SELECT id, IP, Identity, CurrentPortSpeed, TruePortSpeed,
            CurrentSignalStrength, TrueSignalStrength, LastUpdate, BellCount
       FROM Alert
      WHERE BellTable = 1
      ORDER BY id DESC
      LIMIT 100'
);
?>
<aside id="alertsDrawer" class="drawer" aria-label="Open alerts">
  <div class="drawer-head">
    <div>
      <h2 class="card-title">Open Alerts (<?= count($openAlerts) ?>)</h2>
      <p class="card-sub">Select resolved alerts to clear them from the active queue.</p>
    </div>
    <div style="display:flex;gap:6px;"><a class="btn btn-sm" href="<?= e(base_path('api/export-csv.php?type=alerts')) ?>">CSV</a><button type="button" class="btn btn-sm btn-ghost" data-close-drawer>Close &times;</button></div>
  </div>
  <div class="drawer-body">
    <form method="post" action="<?= e(base_path('api/alerts-delete.php')) ?>" id="alertDeleteForm">
      <?= csrf_field() ?>
      <div class="table-wrap">
        <table class="noc-table">
          <thead>
            <tr>
              <th><input type="checkbox" id="alertSelectAll" title="Select all"></th>
              <th>Device</th>
              <th>Fault</th>
              <th>Observed vs Expected</th>
              <th>Time</th>
            </tr>
          </thead>
          <tbody>
<?php if ($openAlerts === []): ?>
            <tr><td colspan="5" class="dim">No open alerts. Fleet nominal.</td></tr>
<?php else: ?>
<?php   foreach ($openAlerts as $alert):
            $isDown = $alert['CurrentPortSpeed'] !== null && (int) $alert['CurrentPortSpeed'] === 0 && (int) $alert['TruePortSpeed'] === 1;
            $isSpeed = !$isDown && $alert['CurrentPortSpeed'] !== null;
            $badgeClass = $isDown ? 'pill-crit' : 'pill-warn';
            $faultLabel = $isDown ? 'UNREACHABLE' : ($isSpeed ? 'PORT SPEED' : 'WEAK SIGNAL');
            $detail = $isDown
                ? 'ICMP timeout'
                : ($isSpeed
                    ? sprintf('%s Mb (exp %s Mb)', (string) $alert['CurrentPortSpeed'], (string) $alert['TruePortSpeed'])
                    : sprintf('-%s dBm (max -%s dBm)', (string) $alert['CurrentSignalStrength'], (string) $alert['TrueSignalStrength']));
?>
            <tr>
              <td><input type="checkbox" name="alert_ids[]" class="alert-checkbox" value="<?= e((string) $alert['id']) ?>"></td>
              <td>
                <div class="mono" style="font-weight:600"><?= e((string) $alert['Identity']) ?></div>
                <div class="mono faint" style="font-size:11.5px"><?= e((string) $alert['IP']) ?></div>
              </td>
              <td><span class="pill <?= $badgeClass ?>"><span class="pill-dot"></span><?= $faultLabel ?></span></td>
              <td class="mono"><?= e($detail) ?></td>
              <td class="mono dim" style="font-size:12px"><?= e((string) $alert['LastUpdate']) ?></td>
            </tr>
<?php   endforeach; ?>
<?php endif; ?>
          </tbody>
        </table>
      </div>
<?php if ($openAlerts !== []): ?>
      <div style="margin-top:14px;display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-danger btn-sm">Clear selected alerts</button>
      </div>
<?php endif; ?>
    </form>
  </div>
</aside>
