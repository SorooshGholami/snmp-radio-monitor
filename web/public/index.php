<?php
/**
 * Login page.
 *
 * Renders the form and, on POST, authenticates. The original split these
 * across index.php and authenticate.php, which meant a failed login rendered a
 * bare error string on a blank page with no way back to the form.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (is_logged_in()) {
    redirect(must_change_password() ? 'change-password.php' : 'dashboard.php');
}

/** @var list<string> $errors */
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'Please fill in both the username and password.';
    } elseif (login_is_blocked()) {
        $errors[] = sprintf(
            'Too many failed attempts. Try again in %d minutes.',
            config_int('LOGIN_ATTEMPT_WINDOW_MINUTES', 5)
        );
    } else {
        $account = account_find($username);

        // The same message whether the account is unknown or the password is
        // wrong, so the form cannot be used to discover which usernames exist.
        if ($account !== null
            && password_check_and_upgrade((int) $account['id'], $password, (string) $account['password'])) {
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
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in &middot; SNMP Monitor</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cookie&display=swap">
  <link rel="stylesheet" href="<?= e(base_path('assets/css/pages/login.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_path('assets/css/app.css')) ?>">
</head>

<body>
  <form class="needs-validation" id="loginForm" action="<?= e(base_path('index.php')) ?>" method="post">
    <?= csrf_field() ?>

    <a href="javascript:;" onclick="document.getElementById('loginForm').submit();">
      <div id="btn"><span class="noselect">Login</span><div id="circle"></div></div>
    </a>

    <div class="container">
      <section class="content bgcolor-4">

        <div class="input1">
          <span class="input input--ruri">
            <span toggle="#password-field" id="show_password"
                  class="fa fa-fw fa-eye field_icon toggle-password"></span>
            <input name="password" class="input__field input__field--ruri" type="password"
                   id="validationPassword"
                   pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@_])[A-Za-z\d@_]{8,15}$"
                   minlength="8" maxlength="15" autocomplete="current-password" required>
            <label class="input__label input__label--ruri" for="validationPassword">
              <span class="input__label-content input__label-content--ruri">Password</span>
            </label>
          </span>

          <div class="form-group">
            <div class="col">
              <div class="progress" style="height: 5px;">
                <div id="progressbar" class="progress-bar progress-bar-striped progress-bar-animated"
                     role="progressbar" style="width: 10%;"
                     aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div>
          </div>

          <small id="passwordHelpBlock" class="form-text text-muted">
            Your password must be 8-15 characters long and contain at least one capital letter,
            one lower case letter, one digit and one of @ or _
          </small>

          <div id="feedbackin" class="valid-feedback">Strong password.</div>
          <div id="feedbackirn" class="invalid-feedback">
            At least 8 characters, a digit, @ or _, a capital and a lower case letter.
          </div>
        </div>

        <div class="input2">
          <span class="input input--ruri">
            <input name="username" class="input__field input__field--ruri" type="text"
                   id="input-27" minlength="8" maxlength="15" autocomplete="username" required>
            <label class="input__label input__label--ruri" for="input-27">
              <span class="input__label-content input__label-content--ruri">Username</span>
            </label>
          </span>
        </div>

      </section>
    </div>
  </form>

  <h1 id="toptext">Login Page</h1>

<?php if ($errors !== []): ?>
  <div id="loginErrors" class="alert alert-danger" role="alert">
    <?= errors_to_html($errors) ?>
  </div>
<?php endif; ?>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="<?= e(base_path('assets/js/password-field.js')) ?>"></script>
</body>
</html>
