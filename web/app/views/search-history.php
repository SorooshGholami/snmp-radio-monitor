<?php
declare(strict_types=1);

$historyRows  = [];
$historyLabel = '';
$historyOpen  = false;

if (isset($_GET['history_search']) || isset($_GET['hour_search'])) {
    $historyOpen = true;
    if (isset($_GET['history_search'])) {
        $term = trim((string) $_GET['history_search']);
        $historyLabel = $term;
        $historyRows = db_all(
            'SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate
               FROM Information
              WHERE IP = ? OR Identity = ? OR DATE(LastUpdate) = ?
              ORDER BY LastUpdate DESC
              LIMIT 500',
            [$term, $term, $term]
        );
    } else {
        $hour = (string) $_GET['hour_search'];
        if (ctype_digit($hour) && (int) $hour >= 0 && (int) $hour <= 23) {
            $historyLabel = sprintf('Hour %02d:00', (int) $hour);
            $historyRows = db_all(
                'SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate
                   FROM Information
                  WHERE HOUR(LastUpdate) = ?
                  ORDER BY LastUpdate DESC
                  LIMIT 500',
                [(int) $hour]
            );
        }
    }
}

if (!$historyOpen) {
    return;
}
ob_start();
?>
<aside id="historyDrawer" class="drawer open" aria-label="History search results">
  <div class="drawer-head">
    <div>
      <h2 class="card-title">History: <span class="mono"><?= e($historyLabel) ?></span></h2>
      <p class="card-sub"><?= count($historyRows) ?> sample(s) found</p>
    </div>
    <div style="display:flex;gap:6px;"><a class="btn btn-sm" href="<?= e(base_path('api/export-csv.php?type=history&q=' . urlencode((string) ($_GET['history_search'] ?? '')))) ?>">CSV</a><button type="button" class="btn btn-sm btn-ghost" data-close-drawer>Close &times;</button></div>
  </div>
  <div class="drawer-body">
<?php if ($historyRows === []): ?>
    <div class="banner">No telemetry samples recorded for this query.</div>
<?php else: ?>
    <div class="table-wrap">
      <table class="noc-table">
        <thead>
          <tr><th>Device</th><th>IP</th><th>Signal</th><th>Port Speed</th><th>Recorded</th></tr>
        </thead>
        <tbody>
<?php foreach ($historyRows as $row): ?>
          <tr>
            <td class="mono" style="font-weight:600"><?= e((string) $row['Identity']) ?></td>
            <td class="mono dim"><?= e((string) $row['IP']) ?></td>
            <td class="mono">-<?= e((string) $row['SignalStrength']) ?> dBm</td>
            <td class="mono"><?= e((string) $row['PortSpeed']) ?> Mb</td>
            <td class="mono dim" style="font-size:12px"><?= e((string) $row['LastUpdate']) ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
  </div>
</aside>
<?php
$extraDrawers = ($extraDrawers ?? '') . (string) ob_get_clean();
$drawerOpen = true;
