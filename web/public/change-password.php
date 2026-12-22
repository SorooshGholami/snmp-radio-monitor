<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_login();

$errors = [];
$saved  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $current = (string) ($_POST['current_password'] ?? '');
    $new     = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if ($current === '' || $new === '' || $confirm === '') {
        $errors[] = 'Please fill in all three fields.';
    } else {
        $account = account_find((string) current_username());
        if ($account === null || !password_check_and_upgrade((int) $account['id'], $current, (string) $account['password'])) {
            $errors[] = 'Your current password is not correct.';
        } elseif ($new !== $confirm) {
            $errors[] = 'The new password and confirmation do not match.';
        } elseif ($new === $current) {
            $errors[] = 'The new password must differ from the current one.';
        } else {
            $errors = validate_password($new);
            if ($errors === []) {
                password_store((int) $account['id'], $new);
                password_mark_changed((int) $account['id']);
                $_SESSION['must_change_password'] = false;
                $saved = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Change Password &middot; SNMP Radio Monitor</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/noc.css')) ?>">
</head>
<body>
<div class="auth-shell">
  <div class="auth-card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
      <h1 style="font-size:18px;margin:0;">Change Password</h1>
      <a class="btn btn-sm btn-ghost" href="<?= e(base_path('dashboard.php')) ?>">Back</a>
    </div>
<?php if ($saved): ?>
    <div class="banner banner-ok">Password updated. <a href="<?= e(base_path('dashboard.php')) ?>">Return to Overview</a>.</div>
<?php else: ?>
<?php   if (must_change_password()): ?>
    <div class="banner banner-warn" style="margin-bottom:12px;">Initial password must be changed before continuing.</div>
<?php   endif; ?>
<?= errors_to_html($errors) ?>
    <form method="post" action="<?= e(base_path('change-password.php')) ?>" class="form-stack">
      <?= csrf_field() ?>
      <div class="field">
        <label for="current_password">Current password</label>
        <input id="current_password" name="current_password" type="password" class="input mono" minlength="8" maxlength="128" required>
      </div>
      <div class="field">
        <label for="new_password">New password</label>
        <input id="new_password" name="new_password" type="password" class="input mono" minlength="8" maxlength="128" required>
        <p class="hint">8–128 characters, uppercase, lowercase, digit, and a symbol (no spaces).</p>
      </div>
      <div class="field">
        <label for="confirm_password">Confirm new password</label>
        <input id="confirm_password" name="confirm_password" type="password" class="input mono" minlength="8" maxlength="128" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Update password</button>
    </form>
<?php endif; ?>
  </div>
</div>
</body>
</html>
