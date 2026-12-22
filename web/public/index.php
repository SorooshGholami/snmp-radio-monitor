<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (is_logged_in()) {
    redirect(must_change_password() ? 'change-password.php' : 'dashboard.php');
}

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'Please enter both username and password.';
    } elseif (login_is_blocked()) {
        $errors[] = sprintf('Too many failed attempts. Try again in %d minutes.', config_int('LOGIN_ATTEMPT_WINDOW_MINUTES', 5));
    } else {
        $account = account_find($username);
        if ($account !== null && password_check_and_upgrade((int) $account['id'], $password, (string) $account['password'])) {
            login_clear_failures();
            login_establish_session($account, $username);
            redirect(must_change_password() ? 'change-password.php' : 'dashboard.php');
        }
        login_record_failure();
        $errors[] = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in &middot; SNMP Radio Monitor</title>
  <link rel="stylesheet" href="<?= e(base_path('assets/css/noc.css')) ?>">
</head>
<body>
<div class="auth-shell">
  <div class="auth-card">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
      <span class="noc-brand-mark" style="width:36px;height:36px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2fc4a8" stroke-width="2">
          <path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/>
          <circle cx="12" cy="12" r="2" fill="#5b9df9" stroke="#5b9df9"/>
          <path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.2 19.1 19.1"/>
        </svg>
      </span>
      <div>
        <h1 style="font-size:18px;margin:0;">SNMP Radio Monitor</h1>
        <p class="dim" style="margin:0;font-size:12.5px;">MikroTik Wireless Telemetry &amp; Alerting Console</p>
      </div>
    </div>
<?= errors_to_html($errors) ?>
    <form method="post" action="<?= e(base_path('index.php')) ?>" class="form-stack">
      <?= csrf_field() ?>
      <div class="field">
        <label for="username">Operator Username</label>
        <input id="username" name="username" type="text" class="input mono"
               value="<?= e($username) ?>" minlength="4" maxlength="32" autocomplete="username" required autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" class="input mono"
               minlength="8" maxlength="128" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:9px 14px;margin-top:4px;">Sign in to Console</button>
    </form>
  </div>
</div>
</body>
</html>
