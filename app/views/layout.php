<?php
/**
 * The shared page chrome: document head, sidebar, top navigation and the
 * closing scripts.
 *
 * The dashboard, devices and settings pages each carried their own copy of all
 * of this - around four hundred lines of identical markup per page, which is
 * why the three of them had drifted apart in small ways. A page now writes:
 *
 *     layout_header('Dashboard', 'dashboard');
 *     ... its own content ...
 *     layout_footer();
 *
 * Pages that are part of the add-device wizard use their own minimal shell
 * instead; see wizard.php.
 */

declare(strict_types=1);

/**
 * The sidebar entries, in display order.
 *
 * @return array<string, array{label: string, icon: string, page: string}>
 */
function layout_navigation(): array
{
    return [
        'dashboard' => ['label' => 'Dashboard', 'icon' => 'icon-chart-pie-36', 'page' => 'dashboard.php'],
        'settings'  => ['label' => 'Set Mail',  'icon' => 'icon-email-85',     'page' => 'settings.php'],
        'devices'   => ['label' => 'Devices',   'icon' => 'icon-tablet-2',     'page' => 'devices.php'],
    ];
}

/**
 * Opens the page: document head, sidebar and top navigation bar.
 *
 * @param string               $title   Text for the browser title bar.
 * @param string               $active  Key from layout_navigation() to highlight.
 * @param array{pageCss?: string|list<string>, showSearch?: bool, showAlerts?: bool} $options
 */
function layout_header(string $title, string $active = '', array $options = []): void
{
    $pageCss    = (array) ($options['pageCss'] ?? []);
    $showSearch = $options['showSearch'] ?? false;
    $showAlerts = $options['showAlerts'] ?? true;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="<?= e(base_path('assets/img/apple-icon.png')) ?>">
  <link rel="icon" type="image/png" href="<?= e(base_path('assets/img/favicon.png')) ?>">
  <title><?= e($title) ?> &middot; SNMP Monitor</title>

  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <link href="<?= e(base_path('assets/css/nucleo-icons.css')) ?>" rel="stylesheet">
  <link href="<?= e(base_path('assets/css/black-dashboard.css?v=1.0.0')) ?>" rel="stylesheet">
  <link href="<?= e(base_path('assets/css/theme-extras.css')) ?>" rel="stylesheet">
  <link href="<?= e(base_path('assets/css/app.css')) ?>" rel="stylesheet">
<?php foreach ($pageCss as $stylesheet): ?>
  <link href="<?= e(base_path('assets/css/' . $stylesheet)) ?>" rel="stylesheet">
<?php endforeach; ?>
</head>

<body>
  <div class="wrapper">
    <div class="sidebar">
      <div class="sidebar-wrapper">
        <div class="logo">
          <a href="<?= e(base_path('dashboard.php')) ?>" class="simple-text logo-normal">SNMP Monitor</a>
        </div>
        <ul class="nav">
<?php foreach (layout_navigation() as $key => $item): ?>
          <li<?= $key === $active ? ' class="active"' : '' ?>>
            <a href="<?= e(base_path($item['page'])) ?>">
              <i class="tim-icons <?= e($item['icon']) ?>"></i>
              <p><?= e($item['label']) ?></p>
            </a>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="main-panel">
      <nav class="navbar navbar-expand-lg navbar-absolute navbar-transparent">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <div class="navbar-toggle d-inline">
              <button type="button" class="navbar-toggler">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </button>
            </div>
            <a class="navbar-brand" href="javascript:void(0)"><?= e($title) ?></a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                  aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>

          <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ml-auto">
<?php if ($showSearch): ?>
              <li class="search-bar input-group">
                <button class="btn btn-link" data-toggle="modal" data-target="#historySearchModal"
                        title="Search device history">
                  <i class="tim-icons icon-zoom-split"></i>
                  <span class="d-lg-none d-md-block">Search</span>
                </button>
                <button class="btn btn-link" data-toggle="modal" data-target="#chartSearchModal"
                        title="Search device charts">
                  <i class="tim-icons icon-chart-bar-32"></i>
                  <span class="d-lg-none d-md-block">Charts</span>
                </button>
              </li>
<?php endif; ?>
<?php if ($showAlerts) { require __DIR__ . '/alert-dropdown.php'; } ?>
              <li class="dropdown nav-item">
                <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <div class="photo">
                    <img src="<?= e(base_path('assets/img/anime3.png')) ?>" alt="Profile">
                  </div>
                  <b class="caret d-none d-lg-block d-xl-block"></b>
                  <p class="d-lg-none">Account</p>
                </a>
                <ul class="dropdown-menu dropdown-navbar">
                  <li class="nav-link">
                    <a href="<?= e(base_path('change-password.php')) ?>" class="nav-item dropdown-item">Change Password</a>
                  </li>
                  <li class="dropdown-divider"></li>
                  <li class="nav-link">
                    <a href="<?= e(base_path('logout.php')) ?>" class="nav-item dropdown-item">Log out</a>
                  </li>
                </ul>
              </li>
              <li class="separator d-lg-none"></li>
            </ul>
          </div>
        </div>
      </nav>
<?php
}

/**
 * Closes the page: theme switcher, scripts, and any page script requested.
 *
 * @param array{pageJs?: string|list<string>, inlineJs?: string, jsData?: array<string, mixed>} $options
 */
function layout_footer(array $options = []): void
{
    ?>
    </div><!-- /.main-panel -->
  </div><!-- /.wrapper -->

  <div class="fixed-plugin">
    <div class="dropdown show-dropdown">
      <a href="#" data-toggle="dropdown"><i class="fa fa-cog fa-2x"></i></a>
      <ul class="dropdown-menu">
        <li class="header-title">Sidebar Background</li>
        <li class="adjustments-line">
          <a href="javascript:void(0)" class="switch-trigger background-color">
            <div class="badge-colors text-center">
              <span class="badge filter badge-primary active" data-color="primary"></span>
              <span class="badge filter badge-info" data-color="blue"></span>
              <span class="badge filter badge-success" data-color="green"></span>
            </div>
            <div class="clearfix"></div>
          </a>
        </li>
        <li class="adjustments-line text-center color-change">
          <span class="color-label">LIGHT MODE</span>
          <span class="badge light-badge mr-2"></span>
          <span class="badge dark-badge ml-2"></span>
          <span class="color-label">DARK MODE</span>
        </li>
      </ul>
    </div>
  </div>

  <script src="<?= e(base_path('assets/js/core/jquery.min.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/core/popper.min.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/core/bootstrap.min.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/plugins/perfect-scrollbar.jquery.min.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/plugins/chartjs.min.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/plugins/bootstrap-notify.js')) ?>"></script>
  <script src="<?= e(base_path('assets/js/black-dashboard.min.js?v=1.0.0')) ?>"></script>
  <script src="<?= e(base_path('assets/js/theme-switcher.js')) ?>"></script>

  <script>
    // Server-rendered data the page scripts read. Emitting it as JSON rather
    // than pasting values into the middle of a script keeps the scripts static
    // files and makes it impossible for a stored value to end a string literal
    // early and become code.
    window.SNMP = Object.assign(window.SNMP || {}, <?=
        json_encode(
            ['basePath' => base_path()] + ($options['jsData'] ?? []),
            JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
                | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
        ) ?>);
  </script>
  <script src="<?= e(base_path('assets/js/snmp.js')) ?>"></script>
<?php foreach ((array) ($options['pageJs'] ?? []) as $script): ?>
  <script src="<?= e(base_path('assets/js/' . $script)) ?>"></script>
<?php endforeach; ?>
<?php if (isset($options['inlineJs'])): ?>
  <script><?= $options['inlineJs'] ?></script>
<?php endif; ?>
</body>
</html>
<?php
}
