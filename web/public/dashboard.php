<?php
/**
 * Dashboard: alert history, and the monitoring server's own CPU and RAM usage.
 *
 * The two search panels reached from the navbar render into this page, so they
 * are included at the bottom rather than being pages of their own.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();

if (must_change_password()) {
    redirect('change-password.php');
}

// The alert chart is drawn from data rendered with the page. The two gauges
// poll api/cpu-usage.php and api/ram-usage.php instead, because they update
// every couple of seconds.
$alertSeries = [
    'all' => alert_count_series(),
    'd45' => alert_count_series(45),
    'd30' => alert_count_series(30),
    'd15' => alert_count_series(15),
];

layout_header('Dashboard', 'dashboard', [
    // search-chart.css styles the device chart panel. The page it came from
    // linked its own stylesheet from the middle of the document body; it
    // belongs in the head with the rest.
    'pageCss'    => ['pages/dashboard.css', 'pages/search-chart.css'],
    'showSearch' => true,
]);
?>

      <!-- Device history search -->
      <div class="modal modal-search fade" id="historySearchModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <form method="get" action="<?= e(base_path('dashboard.php')) ?>">
              <div class="modal-header">
                <input name="history_search" type="text" class="form-control"
                       value="<?= e((string) ($_GET['history_search'] ?? '')) ?>"
                       placeholder="IP address, identity or date (2021-06-03)" required>
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <i class="tim-icons icon-simple-remove"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Device chart search -->
      <div class="modal modal-search fade" id="chartSearchModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <form method="get" action="<?= e(base_path('dashboard.php')) ?>">
              <div class="modal-header">
                <input name="chart_search" type="text" class="form-control"
                       value="<?= e((string) ($_GET['chart_search'] ?? '')) ?>"
                       placeholder="IP address or identity" required>
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <i class="tim-icons icon-simple-remove"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="content">

        <!-- Search history by hour of day -->
        <form method="get" action="<?= e(base_path('dashboard.php')) ?>" class="hour-search">
          <div class="select">
            <select name="hour_search" id="hourSelect" required>
              <option value="" disabled<?= isset($_GET['hour_search']) ? '' : ' selected' ?>>
                Search by hour
              </option>
<?php for ($hour = 0; $hour < 24; $hour++): ?>
              <option value="<?= $hour ?>"
                      <?= (string) ($_GET['hour_search'] ?? '') === (string) $hour ? 'selected' : '' ?>>
                <?= sprintf('%02d:00', $hour) ?>
              </option>
<?php endfor; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-sm btn-info">Search</button>
        </form>

        <div class="row">
          <div class="col-12">
            <div class="card card-chart">
              <div class="card-header">
                <div class="row">
                  <div class="col-sm-6 text-left">
                    <h5 class="card-category">Notification</h5>
                    <h2 class="card-title"><i class="tim-icons icon-bell-55 text-info"></i> Alerts</h2>
                  </div>
                  <div class="col-sm-6">
                    <div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                      <label class="btn btn-sm btn-info btn-simple active" id="alertRangeAll">
                        <input type="radio" name="alertRange" checked> <span>All</span>
                      </label>
                      <label class="btn btn-sm btn-info btn-simple" id="alertRange45">
                        <input type="radio" name="alertRange"> <span>45d</span>
                      </label>
                      <label class="btn btn-sm btn-info btn-simple" id="alertRange30">
                        <input type="radio" name="alertRange"> <span>30d</span>
                      </label>
                      <label class="btn btn-sm btn-info btn-simple" id="alertRange15">
                        <input type="radio" name="alertRange"> <span>15d</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-area"><canvas id="chartBig1"></canvas></div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Usage</h5>
                <h3 class="card-title"><i class="tim-icons icon-sound-wave text-success"></i> RAM</h3>
              </div>
              <div class="card-body">
                <div class="chart-area"><canvas id="chartLineGreen"></canvas></div>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Usage</h5>
                <h3 class="card-title"><i class="tim-icons icon-laptop text-primary"></i> CPU</h3>
              </div>
              <div class="card-body">
                <div class="chart-area"><canvas id="chartLinePurple"></canvas></div>
              </div>
            </div>
          </div>
        </div>

<?php
        // Search results render as slide-out panels over the dashboard.
        require APP_DIR . '/views/search-history.php';
        require APP_DIR . '/views/search-charts.php';
?>
      </div><!-- /.content -->

<?php
// device-charts.js is only loaded when a chart search actually returned data.
$pageScripts = ['dashboard-charts.js'];
if (isset($chartSearchData)) {
    $pageScripts[] = 'device-charts.js';
}

layout_footer([
    'jsData'   => ['bell' => $alertSeries] + ($chartSearchData ?? []),
    'pageJs'   => $pageScripts,
    'inlineJs' => '$(document).ready(function () { demo.initDashboardPageCharts(); });',
]);
