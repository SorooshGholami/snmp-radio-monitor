<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();
if (must_change_password()) {
    redirect('change-password.php');
}

$overview = fleet_overview();
$summary  = $overview['summary'];
$devices  = $overview['devices'];

$extraDrawers = '';
$drawerOpen   = false;
require APP_DIR . '/views/search-history.php';
require APP_DIR . '/views/search-charts.php';

layout_header('Overview', 'dashboard', ['showSearch' => true]);
?>

<section class="kpi-grid" aria-label="Fleet summary">
  <div class="kpi-card">
    <div class="kpi-label">Monitored Radios</div>
    <div class="kpi-val" id="kpiTotal"><?= $summary['total'] ?></div>
    <div class="kpi-sub">Active SNMP fleet</div>
  </div>
  <div class="kpi-card kpi-ok">
    <div class="kpi-label">Nominal</div>
    <div class="kpi-val" id="kpiOk"><?= $summary['ok'] ?></div>
    <div class="kpi-sub">Within speed &amp; dBm limits</div>
  </div>
  <div class="kpi-card kpi-warn">
    <div class="kpi-label">Degraded</div>
    <div class="kpi-val" id="kpiWarn"><?= $summary['warn'] ?></div>
    <div class="kpi-sub">Signal or link mismatch</div>
  </div>
  <div class="kpi-card kpi-crit">
    <div class="kpi-label">Unreachable</div>
    <div class="kpi-val" id="kpiCrit"><?= $summary['crit'] ?></div>
    <div class="kpi-sub">ICMP timeout / backoff</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Open Alerts</div>
    <div class="kpi-val" id="kpiAlerts"><?= $summary['open_alerts'] ?></div>
    <div class="kpi-sub">Deduplicated queue</div>
  </div>
</section>

<section class="card">
  <div class="card-head">
    <div>
      <h2 class="card-title">Wireless Fleet Status</h2>
      <p class="card-sub">Observed signal &amp; negotiated link speed compared directly against configured thresholds.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
      <div class="filter-pills" role="group" aria-label="Filter fleet by state">
        <button type="button" class="filter-pill active" data-state-filter="all">All <span class="cnt"><?= $summary['total'] ?></span></button>
        <button type="button" class="filter-pill" data-state-filter="ok">OK <span class="cnt"><?= $summary['ok'] ?></span></button>
        <button type="button" class="filter-pill" data-state-filter="warn">Degraded <span class="cnt"><?= $summary['warn'] ?></span></button>
        <button type="button" class="filter-pill" data-state-filter="crit">Down <span class="cnt"><?= $summary['crit'] ?></span></button>
      </div>
      <a class="btn btn-sm" href="<?= e(base_path('api/export-csv.php?type=fleet')) ?>">Export CSV</a>
      <a class="btn btn-primary btn-sm" href="<?= e(base_path('device-new.php')) ?>">+ Add radio</a>
    </div>
  </div>
  <div class="table-wrap">
    <table class="noc-table">
      <thead>
        <tr>
          <th>Status</th>
          <th>Radio / IP</th>
          <th>Signal vs Threshold</th>
          <th>Port Speed</th>
          <th>Interfaces</th>
          <th>Last Sample</th>
          <th style="text-align:right">Inspect</th>
        </tr>
      </thead>
      <tbody id="fleetMatrixBody">
<?php if ($devices === []): ?>
        <tr><td colspan="7" class="dim">No radios configured yet. Click "+ Add radio" to onboard a MikroTik link.</td></tr>
<?php else: ?>
<?php   foreach ($devices as $dev):
            $state = (string) $dev['state'];
            $pillClass = $state === 'crit' ? 'pill-crit' : ($state === 'warn' ? 'pill-warn' : 'pill-ok');
            $stateLabel = $state === 'crit' ? 'DOWN' : ($state === 'warn' ? 'DEGRADED' : 'OK');
            $sig = $dev['current_signal'];
            $thr = (int) $dev['signal_threshold'];
            $fillPct = $sig !== null ? max(4, min(100, (int) round(($sig - 30) / 70 * 100))) : 0;
            $tickPct = max(4, min(98, (int) round(($thr - 30) / 70 * 100)));
            $sigClass = $state === 'crit' ? 'crit' : (($sig !== null && $sig > $thr) ? 'warn' : 'ok');
            $spd = $dev['current_speed'];
            $expSpd = (int) $dev['expected_speed'];
            $spdBad = ($spd !== null && $spd !== $expSpd) || $state === 'crit';
?>
        <tr data-state="<?= e($state) ?>">
          <td><span class="pill <?= $pillClass ?>"><span class="pill-dot"></span><?= $stateLabel ?></span></td>
          <td>
            <div class="mono" style="font-weight:700"><?= e((string) $dev['identity']) ?></div>
            <div class="mono faint" style="font-size:11.5px"><?= e((string) $dev['ip']) ?> &middot; <?= e((string) $dev['brand']) ?></div>
<?php if ($state !== 'ok'): ?>
            <div class="fault-chip <?= e($state) ?>"><?= e((string) $dev['reason']) ?></div>
<?php endif; ?>
          </td>
          <td>
            <div class="track-wrap">
              <div class="track-labels">
                <span><?= $sig !== null ? '-' . $sig . ' dBm' : 'n/a' ?></span>
                <span class="faint">limit -<?= $thr ?> dBm</span>
              </div>
              <div class="track-bar" title="<?= e((string) $dev['reason']) ?>">
                <div class="track-fill <?= $sigClass ?>" style="width:<?= $fillPct ?>%"></div>
                <div class="track-tick" style="left:<?= $tickPct ?>%" title="Threshold: -<?= $thr ?> dBm"></div>
              </div>
            </div>
          </td>
          <td class="mono">
            <span style="color:<?= $spdBad ? 'var(--warn)' : 'var(--ok)' ?>;font-weight:700">
              <?= $spd !== null ? $spd . ' Mb' : '--' ?>
            </span>
            <span class="faint">/ <?= $expSpd ?> Mb</span>
          </td>
          <td class="mono dim" style="font-size:12px"><?= e(implode(', ', (array) $dev['interfaces'])) ?></td>
          <td class="mono dim" style="font-size:12px"><?= e((string) $dev['last_seen']) ?></td>
          <td style="text-align:right;white-space:nowrap;">
            <a class="btn btn-sm" href="<?= e(base_path('dashboard.php?chart_search=' . urlencode((string) $dev['ip']))) ?>">Charts</a>
            <a class="btn btn-sm btn-ghost" href="<?= e(base_path('dashboard.php?history_search=' . urlencode((string) $dev['ip']))) ?>">History</a>
          </td>
        </tr>
<?php   endforeach; ?>
<?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="charts-grid">
  <div class="card">
    <div class="card-head">
      <div>
        <h2 class="card-title">Alert Volume Over Time</h2>
        <p class="card-sub">Unacknowledged alert trend recorded by <span class="mono">sync-alert-chart.sh</span></p>
      </div>
      <div class="seg-group">
        <button type="button" class="seg-btn active" data-alert-range="all">All</button>
        <button type="button" class="seg-btn" data-alert-range="d45">45d</button>
        <button type="button" class="seg-btn" data-alert-range="d30">30d</button>
        <button type="button" class="seg-btn" data-alert-range="d15">15d</button>
      </div>
    </div>
    <div class="card-body">
      <div id="alertTrendChart" class="svg-chart-box" style="height:260px"></div>
    </div>
  </div>

  <div class="server-stack">
    <div class="card">
      <div class="card-head">
        <h2 class="card-title">Poller Host CPU</h2>
        <span class="mono" id="cpuLatest" style="color:var(--accent);font-weight:700">--</span>
      </div>
      <div class="card-body"><div id="cpuChartBox" class="svg-chart-box compact"></div></div>
    </div>
    <div class="card">
      <div class="card-head">
        <h2 class="card-title">Poller Host RAM</h2>
        <span class="mono" id="ramLatest" style="color:var(--ok);font-weight:700">--</span>
      </div>
      <div class="card-body"><div id="ramChartBox" class="svg-chart-box compact"></div></div>
    </div>
  </div>
</section>

<?php
layout_footer([
    'jsData' => [
        'bell'   => $overview['alert_series'],
        'server' => $overview['server'],
    ] + ($chartSearchData ?? []),
    'extraDrawers' => $extraDrawers,
    'drawerOpen'   => $drawerOpen,
]);
