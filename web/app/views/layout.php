<?php
declare(strict_types=1);

function layout_navigation(): array
{
    return [
        'dashboard' => [
            'label' => 'Overview',
            'page'  => 'dashboard.php',
            'icon'  => '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>',
        ],
        'devices' => [
            'label' => 'Devices',
            'page'  => 'devices.php',
            'icon'  => '<svg viewBox="0 0 24 24"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><circle cx="12" cy="19.5" r="1.2" fill="currentColor"/><path d="M2 8.82a15 15 0 0 1 20 0"/></svg>',
        ],
        'settings' => [
            'label' => 'Alert Channels',
            'page'  => 'settings.php',
            'icon'  => '<svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
        ],
    ];
}

function layout_header(string $title, string $active = '', array $options = []): void
{
    $showSearch = $options['showSearch'] ?? false;
    $unacked    = (int) db_value('SELECT COUNT(*) FROM Alert WHERE BellCount = 1');
    $opUser     = (string) (current_username() ?? 'operator');
    $initials   = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $opUser) ?: 'OP', 0, 2));
    $svcs       = monitor_services_status();
    $svcsUp     = count(array_filter($svcs));
    $allUp      = $svcsUp === count($svcs);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> &middot; SNMP Radio Monitor</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/noc.css')) ?>">
</head>
<body>
<div class="noc-shell">
  <header class="noc-header">
    <div class="noc-header-inner">
      <div class="noc-header-left">
        <a class="noc-brand" href="<?= e(base_path('dashboard.php')) ?>">
          <span class="noc-brand-mark" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 28 28" fill="none">
              <path d="M5.5 19.5A10.5 10.5 0 0 1 19.5 5.5" stroke="#c4b5fd" stroke-width="1.9" stroke-linecap="round" opacity="0.55"/>
              <path d="M9.5 19.5a6.5 6.5 0 0 1 10-10" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round"/>
              <path d="M7 22.5h14" stroke="#e0e7ff" stroke-width="1.9" stroke-linecap="round"/>
              <path d="M14 14.5v8" stroke="#c4b5fd" stroke-width="2" stroke-linecap="round"/>
              <circle cx="14" cy="14" r="2.9" fill="#ffffff" stroke="#a78bfa" stroke-width="1.4"/>
              <circle cx="21.5" cy="7.5" r="1.8" fill="#f472b6"/>
            </svg>
          </span>
          <div>
            <div class="noc-brand-title">SNMP Monitor</div>
            <div class="noc-brand-sub">MikroTik RF NOC</div>
          </div>
        </a>

        <nav class="top-nav" aria-label="Main navigation">
<?php foreach (layout_navigation() as $key => $item): ?>
          <a href="<?= e(base_path($item['page'])) ?>" class="<?= $key === $active ? 'active' : '' ?>">
            <?= $item['icon'] ?>
            <span><?= e($item['label']) ?></span>
          </a>
<?php endforeach; ?>
        </nav>
      </div>

      <div class="noc-header-right">
        <div class="pop-wrap">
          <button type="button" class="status-chip <?= $allUp ? 'up' : 'warn' ?>" data-popover-toggle="daemonsPop" aria-expanded="false">
            <span class="svc-dot <?= $allUp ? 'up' : 'down' ?>"></span>
            <span class="mono"><?= $svcsUp ?>/<?= count($svcs) ?> LIVE</span>
          </button>
          <div id="daemonsPop" class="glass-popover" role="region" aria-label="Daemon status">
            <div class="svc-head">
              <span>Poller Daemons</span>
              <span class="mono" style="color:<?= $allUp ? 'var(--ok)' : 'var(--warn)' ?>"><?= $allUp ? 'ALL NOMINAL' : 'DEGRADED' ?></span>
            </div>
<?php foreach ($svcs as $svcName => $svcAlive): ?>
            <div class="svc-row">
              <span><span class="svc-dot <?= $svcAlive ? 'up' : 'down' ?>"></span><?= e(str_replace('collect-', '', $svcName)) ?></span>
              <span style="color:<?= $svcAlive ? 'var(--ok)' : 'var(--crit)' ?>"><?= $svcAlive ? 'OK' : 'OFF' ?></span>
            </div>
<?php endforeach; ?>
            <div class="svc-links">
              <a href="<?= e(base_path('metrics.php')) ?>" target="_blank">/metrics</a>
              <a href="<?= e(base_path('api/health.php')) ?>" target="_blank">/health</a>
            </div>
          </div>
        </div>

        <button type="button" class="btn btn-sm bell-btn" id="openAlertsBtn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          <span>Alerts</span>
          <span class="bell-badge" id="alertCount" data-count="<?= $unacked ?>"><?= $unacked ?></span>
        </button>

        <div class="pop-wrap">
          <button type="button" class="op-pill" data-popover-toggle="operatorPop" aria-expanded="false">
            <span class="op-avatar"><?= e($initials) ?></span>
            <span class="mono op-name"><?= e($opUser) ?></span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="operatorPop" class="glass-popover narrow" role="menu">
            <div class="pop-meta">
              <div class="mono" style="font-weight:700;color:#fff"><?= e($opUser) ?></div>
              <div class="faint mono" style="font-size:11px;">NOC Operator &middot; v2.0</div>
            </div>
            <a class="pop-item" href="<?= e(base_path('change-password.php')) ?>">Change password</a>
            <a class="pop-item danger" href="<?= e(base_path('logout.php')) ?>">Sign out</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="noc-content">
    <div class="page-head">
      <h1 class="noc-page-title"><?= e($title) ?></h1>
<?php if ($showSearch): ?>
      <div class="noc-top-actions">
        <form method="get" action="<?= e(base_path('dashboard.php')) ?>" class="cmd-group">
          <svg class="cmd-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
          </svg>
          <input name="history_search" type="text" style="width:230px"
                 value="<?= e((string) ($_GET['history_search'] ?? '')) ?>"
                 placeholder="Search IP, radio or YYYY-MM-DD" required>
          <button type="submit" class="btn btn-sm">History</button>
        </form>
<?php
        $activeHour = isset($_GET['hour_search']) && ctype_digit((string) $_GET['hour_search']) && (int) $_GET['hour_search'] <= 23
            ? (int) $_GET['hour_search'] : null;
?>
        <div class="pop-wrap">
          <button type="button" class="hour-trigger<?= $activeHour !== null ? ' has-val' : '' ?>" data-popover-toggle="hourPop" aria-expanded="false">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>
            </svg>
            <span class="mono"><?= $activeHour !== null ? sprintf('%02d:00', $activeHour) : 'Hour' ?></span>
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div id="hourPop" class="glass-popover hour-pop" role="region" aria-label="Filter history by hour">
            <div class="svc-head">
              <span>Jump to Hour</span>
              <span class="mono faint">24h UTC/Local</span>
            </div>
            <div class="hour-grid">
<?php for ($h = 0; $h < 24; $h++): ?>
              <a class="hour-cell<?= $activeHour === $h ? ' active' : '' ?>" href="<?= e(base_path('dashboard.php?hour_search=' . $h)) ?>"><?= sprintf('%02d:00', $h) ?></a>
<?php endfor; ?>
            </div>
          </div>
        </div>
      </div>
<?php endif; ?>
    </div>
<?php
}

function layout_footer(array $options = []): void
{
    $jsData = ['basePath' => base_path(), 'csrfToken' => csrf_token()] + ($options['jsData'] ?? []);
    ?>
  </main>
</div>

<div id="drawerBackdrop" class="drawer-backdrop<?= !empty($options['drawerOpen']) ? ' open' : '' ?>"></div>
<?php require APP_DIR . '/views/alert-dropdown.php'; ?>
<?php if (!empty($options['extraDrawers'])) { echo $options['extraDrawers']; } ?>

<script>
window.SNMP = <?= json_encode(
    $jsData,
    JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
) ?>;
</script>
<script src="<?= e(base_path('assets/js/noc.js')) ?>"></script>
</body>
</html>
<?php
}
