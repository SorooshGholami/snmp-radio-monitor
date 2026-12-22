<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();
if (must_change_password()) {
    redirect('change-password.php');
}

$errors  = [];
$saved   = false;
$email   = (string) setting_get('alert_email', '');
$webhook = (string) setting_get('alert_webhook_url', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $email   = trim((string) ($_POST['alert_email'] ?? ''));
    $webhook = trim((string) ($_POST['alert_webhook_url'] ?? ''));

    $errors = array_merge(
        validate_email($email),
        validate_webhook_url($webhook)
    );

    if ($errors === []) {
        setting_set('alert_email', $email);
        setting_set('alert_webhook_url', $webhook);
        $saved = true;
    }
}

layout_header('Alert Channels', 'settings');
?>

<div class="card" style="max-width:720px;">
  <div class="card-head">
    <div>
      <h2 class="card-title">Notification Delivery Channels</h2>
      <p class="card-sub">Fault alerts and automatic recovery notices fan out to every configured channel below.</p>
    </div>
    <button type="button" class="btn btn-ok btn-sm" id="sendTestAlertBtn">Send test alert</button>
  </div>
  <div class="card-body">
<?php if ($saved): ?>
    <div class="banner banner-ok" style="margin-bottom:14px;">Alert channel settings saved.</div>
<?php endif; ?>
    <div id="testAlertResult" style="display:none;margin-bottom:14px;"></div>
<?= errors_to_html($errors) ?>

    <form method="post" action="<?= e(base_path('settings.php')) ?>" class="form-stack">
      <?= csrf_field() ?>
      <div class="field">
        <label for="alert_email">Email address (mailx / local MTA)</label>
        <input type="email" class="input" id="alert_email" name="alert_email"
               value="<?= e($email) ?>" placeholder="noc-alerts@example.com">
        <p class="hint">Leave blank to disable email delivery.</p>
      </div>
      <div class="field">
        <label for="alert_webhook_url">Webhook URL (Slack / Discord / ntfy / custom JSON)</label>
        <input type="url" class="input mono" id="alert_webhook_url" name="alert_webhook_url"
               value="<?= e($webhook) ?>" placeholder="https://hooks.example.com/services/...">
        <p class="hint">Receives a JSON POST with <span class="mono">severity</span>, <span class="mono">subject</span>, <span class="mono">message</span>, and <span class="mono">timestamp</span>.</p>
      </div>
      <div style="display:flex;align-items:center;justify-content:space-between;padding-top:6px;">
        <span class="faint mono" style="font-size:12px;">Cooldown: <?= e((string) config('ALERT_COOLDOWN_SECONDS', '300')) ?>s &middot; Backoff max: <?= e((string) config('DOWN_BACKOFF_MAX_SECONDS', '60')) ?>s</span>
        <button type="submit" class="btn btn-primary">Save channels</button>
      </div>
    </form>
  </div>
</div>

<?php layout_footer();
