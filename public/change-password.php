<?php
/**
 * Change password.
 *
 * The form and the handler were previously two files, reset-password.php and
 * resetpass.php. Only the first checked that the visitor was logged in, so the
 * handler could be posted to directly; it then took the account name from the
 * session, which for an anonymous visitor was empty, and ran an UPDATE with an
 * empty username. Both halves live here and the login check covers both.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

require_login();

/** @var list<string> $errors */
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

        if ($account === null
            || !password_check_and_upgrade((int) $account['id'], $current, (string) $account['password'])) {
            $errors[] = 'Your current password is not correct.';
        } elseif ($new !== $confirm) {
            $errors[] = 'The new password and its confirmation do not match.';
        } elseif ($new === $current) {
            $errors[] = 'The new password must be different from the current one.';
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
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Change password &middot; SNMP Monitor</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/pages/change-password.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_path('assets/css/app.css')) ?>">
</head>

<body>
<?php
// This page is laid out entirely by absolute pixel positioning keyed on the
// element ids below, so the markup and change-password.css have to agree on
// them. The three fields keep the div-wrapper-plus-line structure the
// stylesheet was written around: its bare `input` rule sizes every input to
// fill its container, so an unwrapped input would stretch across the page and
// the three would land on top of each other.
?>
<?php if ($saved): ?>
  <div class="alert alert-success" role="alert">
    Your password has been changed.
    <a href="<?= e(base_path('dashboard.php')) ?>">Continue to the dashboard</a>.
  </div>
<?php else: ?>
<?= errors_to_html($errors) ?>

<?php if (must_change_password()): ?>
  <div class="alert alert-warning" role="alert">
    This account still has its initial password. Please choose a new one.
  </div>
<?php endif; ?>

  <form id="changePasswordForm" action="<?= e(base_path('change-password.php')) ?>" method="post">
    <?= csrf_field() ?>

    <button id="submitButton" class="glow-on-hover" type="submit">Change My Password</button>

    <div id="fieldCurrentPassword" class="field">
      <input name="current_password" type="password" placeholder="Current Password"
             minlength="8" maxlength="15" autocomplete="current-password" required>
      <div class="line"></div>
    </div>

    <div id="fieldNewPassword" class="field">
      <input name="new_password" type="password" placeholder="New Password"
             pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$"
             minlength="8" maxlength="15" autocomplete="new-password" required>
      <div class="line"></div>
    </div>

    <div id="fieldConfirmPassword" class="field">
      <input name="confirm_password" type="password" placeholder="Confirm New Password"
             pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$"
             minlength="8" maxlength="15" autocomplete="new-password" required>
      <div class="line"></div>
    </div>
  </form>
<?php endif; ?>

  <h1 id="pageHeading">Change Password</h1>

  <p class="back-link"><a href="<?= e(base_path('dashboard.php')) ?>">Back to dashboard</a></p>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?= e(base_path('assets/js/password-field.js')) ?>"></script>
</body>
</html>
