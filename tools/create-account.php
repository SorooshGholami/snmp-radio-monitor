#!/usr/bin/env php
<?php
/**
 * Creates or resets an operator account.
 *
 * There is no sign-up page - the interface has one class of user and accounts
 * are made deliberately, from the server. The original project had no way to
 * do this at all: the single account was inserted by hand, which is why a real
 * account's hashes ended up committed in a database dump.
 *
 *   php tools/create-account.php <username>
 *
 * The password is read from the terminal, never passed as an argument, so it
 * does not end up in the shell history or in `ps`.
 *
 * Run it again for an existing account to reset that account's password.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../web/app/bootstrap.php';

/**
 * Reads a line from the terminal without echoing it.
 *
 * Falls back to a visible prompt where `stty` is unavailable, with a warning,
 * rather than silently displaying the password as if it were hidden.
 */
function prompt_secret(string $label): string
{
    fwrite(STDOUT, $label);

    $hasStty = stripos(PHP_OS_FAMILY, 'Windows') === false
        && shell_exec('command -v stty 2>/dev/null') !== null;

    if (!$hasStty) {
        fwrite(STDOUT, "\n  (warning: input will be visible on this platform)\n> ");
        return rtrim((string) fgets(STDIN), "\r\n");
    }

    shell_exec('stty -echo');
    $value = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo');
    fwrite(STDOUT, "\n");

    return $value;
}

$username = $argv[1] ?? '';

if ($username === '') {
    fwrite(STDERR, "Usage: php tools/create-account.php <username>\n\n");
    fwrite(STDERR, "The username must be 8-15 characters, letters digits @ and _ only,\n");
    fwrite(STDERR, "and must contain at least one @ or _\n");
    exit(64);  // EX_USAGE
}

$problems = validate_username($username);
if ($problems !== []) {
    fwrite(STDERR, "That username cannot be used:\n");
    foreach ($problems as $problem) {
        fwrite(STDERR, "  - {$problem}\n");
    }
    exit(65);  // EX_DATAERR
}

$password = prompt_secret('Password: ');
$confirm  = prompt_secret('Confirm password: ');

if ($password !== $confirm) {
    fwrite(STDERR, "The two passwords do not match.\n");
    exit(65);
}

$problems = validate_password($password);
if ($problems !== []) {
    fwrite(STDERR, "That password cannot be used:\n");
    foreach ($problems as $problem) {
        fwrite(STDERR, "  - {$problem}\n");
    }
    exit(65);
}

$digest   = hash('sha512', $username);
$existing = db_value('SELECT id FROM accounts WHERE username = ?', [$digest], 'user');

if ($existing !== null) {
    password_store((int) $existing, $password);
    password_mark_changed((int) $existing);
    fwrite(STDOUT, "Password reset for '{$username}'.\n");
} else {
    // The password was chosen here rather than issued, so there is nothing for
    // the operator to be prompted to change on first sign-in.
    db_query(
        'INSERT INTO accounts (username, password, firstLogin) VALUES (?, ?, ?)',
        [$digest, password_hash($password, PASSWORD_DEFAULT), ACCOUNT_PASSWORD_CHANGED],
        'user'
    );
    fwrite(STDOUT, "Account '{$username}' created.\n");
}
