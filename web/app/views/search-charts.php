<?php
declare(strict_types=1);

const CHART_WINDOWS = ['all' => null, 'd6' => 6, 'd5' => 5, 'd4' => 4, 'd3' => 3, 'd2' => 2, 'd1' => 1];

if (!isset($_GET['chart_search'])) {
    return;
}

$term = trim((string) $_GET['chart_search']);
$portSpeed = [];
$signal    = [];
foreach (CHART_WINDOWS as $key => $days) {
    $portSpeed[$key] = device_metric_series($term, 'PortSpeed', $days);
    $signal[$key]    = device_metric_series($term, 'SignalStrength', $days);
}

$device = db_row(
    'SELECT IP, Identity FROM Information WHERE IP = ? OR Identity = ? LIMIT 1',
    [$term, $term]
);

$hasData = $portSpeed['all']['values'] !== [] || $signal['all']['values'] !== [];
$chartSearchData = ['deviceCharts' => ['portSpeed' => $portSpeed, 'signal' => $signal]];

ob_start();
?>
<aside id="chartDrawer" class="drawer open" aria-label="Device telemetry charts">
  <div class="drawer-head">
    <div>
      <h2 class="card-title mono"><?= e($device ? (string) $device['Identity'] : $term) ?></h2>
      <p class="card-sub mono"><?= e($device ? (string) $device['IP'] : 'Device telemetry history') ?></p>
    </div>
    <button type="button" class="btn btn-sm btn-ghost" data-close-drawer>Close &times;</button>
  </div>
  <div class="drawer-body">
<?php if (!$hasData): ?>
    <div class="banner">No telemetry samples recorded for <?= e($term) ?>.</div>
<?php else: ?>
    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Signal Strength (dBm magnitude)</h3>
        <div class="seg-group">
<?php foreach (CHART_WINDOWS as $key => $days): ?>
          <button type="button" class="seg-btn<?= $key === 'all' ? ' active' : '' ?>"
                  data-dev-chart="signal" data-window="<?= e($key) ?>"><?= $days === null ? 'All' : $days . 'd' ?></button>
<?php endforeach; ?>
        </div>
      </div>
      <div class="card-body"><div id="devSignalChart" class="svg-chart-box"></div></div>
    </div>

    <div class="card">
      <div class="card-head">
        <h3 class="card-title">Negotiated Port Speed (Mb)</h3>
        <div class="seg-group">
<?php foreach (CHART_WINDOWS as $key => $days): ?>
          <button type="button" class="seg-btn<?= $key === 'all' ? ' active' : '' ?>"
                  data-dev-chart="portSpeed" data-window="<?= e($key) ?>"><?= $days === null ? 'All' : $days . 'd' ?></button>
<?php endforeach; ?>
        </div>
      </div>
      <div class="card-body"><div id="devSpeedChart" class="svg-chart-box"></div></div>
    </div>
<?php endif; ?>
  </div>
</aside>
<?php
$extraDrawers = ($extraDrawers ?? '') . (string) ob_get_clean();
$drawerOpen = true;
