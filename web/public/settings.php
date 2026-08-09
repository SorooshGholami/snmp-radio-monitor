<?php
/**
 * Settings: the address monitoring alerts are sent to.
 *
 * Called icons.php originally - another theme demo page whose name survived
 * being repurposed.
 *
 * The address used to be written to email.txt inside the web root by an
 * endpoint with no login check, and the monitoring scripts read that file and
 * passed its contents unquoted into a shell command. It is a database row now,
 * and the page it is set from requires a login.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once APP_DIR . '/views/layout.php';

require_login();

if (must_change_password()) {
    redirect('change-password.php');
}

/** @var list<string> $errors */
$errors  = [];
$saved   = false;
$address = setting_get('alert_email', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $address = trim((string) ($_POST['alert_email'] ?? ''));
    $errors  = validate_email($address);

    if ($errors === []) {
        setting_set('alert_email', $address);
        $saved = true;
    }
}

// No page stylesheet. The old settings page was a single floating input
// positioned by hand, and its stylesheet styled bare `form`, `input` and
// `label` elements plus `*`. Loading it now would restyle every input on the
// page, including the checkboxes in the shared alert menu. This page is an
// ordinary card, which the theme already styles.
layout_header('Set Mail', 'settings');
?>

      <div class="content">
        <div class="row">
          <div class="col-md-8 offset-md-2">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Alert email address</h3>
                <p class="card-category">
                  Port speed changes, weak signal readings and unreachable devices are
                  reported to this address.
                </p>
              </div>

              <div class="card-body">
<?php if ($saved): ?>
                <div class="alert alert-success alert-autohide" role="alert">
                  Alert address saved.
                </div>
<?php endif; ?>
<?= errors_to_html($errors) ?>

                <form method="post" action="<?= e(base_path('settings.php')) ?>">
                  <?= csrf_field() ?>
                  <div class="form-group">
                    <label for="alert_email">Email address</label>
                    <input type="email" class="form-control" id="alert_email" name="alert_email"
                           value="<?= e($address) ?>" placeholder="alerts@example.com" required>
                  </div>
                  <button type="submit" class="btn btn-primary">Save</button>
                </form>

<?php if ($address === ''): ?>
                <p class="text-muted mt-3">
                  No address is configured, so alerts are being logged and discarded.
                </p>
<?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

<?php
layout_footer();
