<?php
declare(strict_types=1);

function wizard_steps(): array
{
    return [
        'device-new.php'        => '1. Device & SNMP',
        'device-interfaces.php' => '2. Interfaces',
        'device-signal.php'     => '3. Signal Threshold',
    ];
}

function wizard_header(string $title, string $subtitle, string $currentPage, string $pageCss = ''): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> &middot; Add Device &middot; SNMP Monitor</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/noc.css')) ?>">
</head>
<body>
<div class="auth-shell">
  <div class="auth-card wide">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <span class="mono dim" style="font-size:12px;">ADD MONITORED RADIO</span>
      <a class="btn btn-sm btn-ghost" href="<?= e(base_path('devices.php')) ?>">Cancel</a>
    </div>

    <nav class="wizard-steps" aria-label="Wizard steps">
<?php
    $reached = true;
    foreach (wizard_steps() as $page => $label):
        $isCurrent = $page === $currentPage;
?>
      <span class="wizard-step<?= $isCurrent ? ' current' : ($reached ? ' done' : '') ?>"><?= e($label) ?></span>
<?php
        if ($isCurrent) { $reached = false; }
    endforeach;
?>
    </nav>

    <h1 style="font-size:20px;margin:0 0 4px;"><?= e($title) ?></h1>
    <p class="dim" style="margin:0 0 20px;font-size:13px;"><?= e($subtitle) ?></p>
<?php
}

function wizard_footer(array $scripts = []): void
{
    ?>
  </div>
</div>
<script src="<?= e(base_path('assets/js/noc.js')) ?>"></script>
</body>
</html>
<?php
}

function wizard_device(): ?string { return $_SESSION['wizard_device_ip'] ?? null; }
function wizard_set_device(string $ip): void { $_SESSION['wizard_device_ip'] = $ip; }
function wizard_finish(): void { unset($_SESSION['wizard_device_ip']); }
function wizard_require_device(): string
{
    $ip = wizard_device();
    if ($ip === null) { redirect('device-new.php'); }
    return $ip;
}
