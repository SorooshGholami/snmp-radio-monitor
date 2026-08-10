<?php
/**
 * Port speed and signal strength charts for one device, shown as a panel over
 * the dashboard.
 *
 * This replaces chartsearchbox.php, which was 804 lines: twenty-eight queries
 * differing only in metric and time window, feeding twenty-eight variables
 * named $data1 to $data28, then pasted into the chart configuration one echo
 * at a time. The queries are now two calls to device_metric_series() inside a
 * loop over the windows, and the results reach the browser as JSON.
 *
 * Sets $chartSearchData for the page to hand to layout_footer().
 *
 * Included by dashboard.php. Not a standalone page.
 */

declare(strict_types=1);

/** Time windows offered above each chart, in days. null means everything. */
const CHART_WINDOWS = ['all' => null, 'd6' => 6, 'd5' => 5, 'd4' => 4, 'd3' => 3, 'd2' => 2, 'd1' => 1];

// GET rather than POST: see the note in search-history.php.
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

// Whichever of address or identity the operator did not type, so the panel can
// show both.
$device = db_row(
    'SELECT IP, Identity FROM Information WHERE IP = ? OR Identity = ? LIMIT 1',
    [$term, $term]
);

$hasData = $portSpeed['all']['values'] !== [] || $signal['all']['values'] !== [];

/** Read by dashboard.php when it calls layout_footer(). */
$chartSearchData = ['deviceCharts' => ['portSpeed' => $portSpeed, 'signal' => $signal]];
?>
<div id="chartPanel" class="sidenav open">
  <a href="javascript:void(0)" class="closebtn"
     onclick="document.getElementById('chartPanel').classList.remove('open')">&times;</a>

  <h3 class="charttable"><?= e($term) ?></h3>
<?php if ($device !== null): ?>
  <h3 class="charttable"><?= e((string) $device['IP']) ?></h3>
  <h3 class="charttable"><?= e((string) $device['Identity']) ?></h3>
<?php endif; ?>

<?php if (!$hasData): ?>
  <p class="panel-empty">No readings recorded for that device.</p>
<?php else: ?>

  <div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
<?php foreach (CHART_WINDOWS as $key => $days): ?>
    <label class="btn btn-sm btn-success btn-simple<?= $key === 'all' ? ' active' : '' ?>"
           data-chart="portSpeed" data-window="<?= e($key) ?>">
      <input type="radio" name="portSpeedWindow"<?= $key === 'all' ? ' checked' : '' ?>>
      <span><?= $days === null ? 'All' : $days . 'd' ?></span>
    </label>
<?php endforeach; ?>
  </div>
  <canvas id="portSpeedChart" height="350"></canvas>

  <div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
<?php foreach (CHART_WINDOWS as $key => $days): ?>
    <label class="btn btn-sm btn-danger btn-simple<?= $key === 'all' ? ' active' : '' ?>"
           data-chart="signal" data-window="<?= e($key) ?>">
      <input type="radio" name="signalWindow"<?= $key === 'all' ? ' checked' : '' ?>>
      <span><?= $days === null ? 'All' : $days . 'd' ?></span>
    </label>
<?php endforeach; ?>
  </div>
  <canvas id="signalChart" height="350"></canvas>

<?php endif; ?>
</div>
