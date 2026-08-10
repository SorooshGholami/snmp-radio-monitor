<?php
/**
 * The minimal page shell used by the add-device wizard.
 *
 * The wizard pages are full-bleed animated pages rather than dashboard pages,
 * so they do not use layout.php. They did each carry their own copy of the
 * document head, which is what this replaces.
 */

declare(strict_types=1);

/**
 * The wizard's steps, in order, for the progress indicator.
 *
 * @return array<string, string> page => label
 */
function wizard_steps(): array
{
    return [
        'device-new.php'        => 'Device',
        'device-interfaces.php' => 'Port speed',
        'device-signal.php'     => 'Signal strength',
    ];
}

/**
 * Opens a wizard page.
 */
function wizard_header(string $title, string $subtitle, string $currentPage, string $pageCss): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="<?= e(base_path('assets/img/apple-icon.png')) ?>">
  <link rel="icon" type="image/png" href="<?= e(base_path('assets/img/favicon.png')) ?>">
  <title><?= e($title) ?> &middot; Add device</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/' . $pageCss)) ?>">
  <link rel="stylesheet" href="<?= e(base_path('assets/css/app.css')) ?>">
</head>
<body>

  <nav class="wizard-steps">
<?php
    $reached = true;
    foreach (wizard_steps() as $page => $label):
        $isCurrent = $page === $currentPage;
?>
    <span class="wizard-step<?= $isCurrent ? ' current' : ($reached ? ' done' : '') ?>">
      <?= e($label) ?>
    </span>
<?php
        if ($isCurrent) {
            $reached = false;
        }
    endforeach;
?>
    <a class="wizard-cancel" href="<?= e(base_path('devices.php')) ?>">Cancel</a>
  </nav>

  <div class="context">
    <h1 class="text"><?= e($title) ?></h1>
    <h2 class="text1"><?= e($subtitle) ?></h2>
  </div>
<?php
}

/**
 * Closes a wizard page.
 *
 * @param list<string> $scripts Files under assets/js/ to load.
 */
function wizard_footer(array $scripts = []): void
{
    ?>
  <script src="<?= e(base_path('assets/js/core/jquery.min.js')) ?>"></script>
<?php foreach ($scripts as $script): ?>
  <script src="<?= e(base_path('assets/js/' . $script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
<?php
}

/**
 * The device the wizard is currently working on.
 *
 * Held in the session rather than passed in the URL, so a half-finished wizard
 * cannot be pointed at somebody else's device by editing the address bar.
 */
function wizard_device(): ?string
{
    return $_SESSION['wizard_device_ip'] ?? null;
}

/**
 * Records which device the wizard is working on.
 */
function wizard_set_device(string $ip): void
{
    $_SESSION['wizard_device_ip'] = $ip;
}

/**
 * Clears the wizard state once the device is fully configured.
 */
function wizard_finish(): void
{
    unset($_SESSION['wizard_device_ip']);
}

/**
 * Returns the device the wizard is on, or sends the operator back to the start.
 *
 * The original read $_SESSION["IP"] straight into an UPDATE without checking
 * it was set. Worse, two steps ended by calling session_unset($_SESSION["IP"]),
 * which is not how that function works: it takes no arguments and wipes the
 * entire session. That logged the operator out midway through the wizard and
 * left the final step updating a row matched on an empty address, so the
 * signal threshold was silently never saved.
 */
function wizard_require_device(): string
{
    $ip = wizard_device();

    if ($ip === null) {
        redirect('device-new.php');
    }

    return $ip;
}
