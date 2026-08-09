<?php
/**
 * Authentication, session state and login rate limiting.
 *
 * Twelve pages and endpoints in the original had no login check at all, among
 * them the ones that deleted devices, deleted alerts and set the address
 * alerts are mailed to. Everything except the login page itself now calls
 * require_login() as its first statement.
 */

declare(strict_types=1);

/**
 * Marks the value stored in accounts.firstLogin.
 *
 * The column holds 1 while the account still has its initial password and 2
 * once it has been changed. The original compared against the bare numbers in
 * four places.
 */
const ACCOUNT_PASSWORD_UNCHANGED = 1;
const ACCOUNT_PASSWORD_CHANGED   = 2;

/**
 * True when the current visitor is signed in.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Stops the request unless the visitor is signed in.
 *
 * Page requests are redirected to the login form; requests from JavaScript get
 * a 401 instead, so a fetch() does not silently receive the HTML of the login
 * page and treat it as a successful response.
 */
function require_login(): void
{
    if (is_logged_in()) {
        return;
    }

    $isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

    if ($isAjax) {
        http_response_code(401);
        header('Content-Type: application/json');
        exit(json_encode(['error' => 'Not authenticated']));
    }

    redirect('index.php');
}

/**
 * The signed-in account's display name, or null.
 */
function current_username(): ?string
{
    return $_SESSION['username'] ?? null;
}

/**
 * Looks up an account.
 *
 * Usernames are stored as a SHA-512 digest rather than in the clear. That is
 * unusual, but it is how the existing account rows were written, and changing
 * it would lock the operator out of their own installation. It is kept
 * deliberately; only the password handling below was modernised.
 *
 * @return array<string, mixed>|null
 */
function account_find(string $username): ?array
{
    return db_row(
        'SELECT id, username, password, firstLogin FROM accounts WHERE username = ?',
        [hash('sha512', $username)],
        'user'
    );
}

/**
 * Checks a password against a stored hash, upgrading the hash when needed.
 *
 * Passwords were stored as an unsalted SHA-512 digest, which a commodity GPU
 * works through at billions of guesses a second. They are now stored with
 * password_hash(), which is salted and deliberately slow.
 *
 * Existing accounts cannot be rehashed in bulk because the plaintext is not
 * known, so a legacy digest is still accepted once and immediately replaced
 * with a modern hash. Operators do not have to reset anything; the upgrade
 * happens the next time each account signs in.
 */
function password_check_and_upgrade(int $accountId, string $password, string $storedHash): bool
{
    // A legacy value is exactly 128 hexadecimal characters.
    $isLegacy = strlen($storedHash) === 128 && ctype_xdigit($storedHash);

    if ($isLegacy) {
        if (!hash_equals($storedHash, hash('sha512', $password))) {
            return false;
        }
        password_store($accountId, $password);
        return true;
    }

    if (!password_verify($password, $storedHash)) {
        return false;
    }

    // Re-hash when PHP's default cost or algorithm has moved on.
    if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
        password_store($accountId, $password);
    }
    return true;
}

/**
 * Writes a new password hash for an account.
 *
 * Deliberately leaves firstLogin alone. This runs both when the operator
 * chooses a new password and when an old hash is silently upgraded during
 * sign-in; folding the flag in here would have meant that upgrading the hash
 * of an account that had never changed its initial password also cleared the
 * prompt telling it to.
 */
function password_store(int $accountId, string $password): void
{
    db_query(
        'UPDATE accounts SET password = ? WHERE id = ?',
        [password_hash($password, PASSWORD_DEFAULT), $accountId],
        'user'
    );
}

/**
 * Records that an account no longer has its initial password.
 */
function password_mark_changed(int $accountId): void
{
    db_query(
        'UPDATE accounts SET firstLogin = ? WHERE id = ?',
        [ACCOUNT_PASSWORD_CHANGED, $accountId],
        'user'
    );
}

// --- Login rate limiting --------------------------------------------------

/**
 * The requesting client's IP address.
 */
function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * True when this address has used up its allowed attempts.
 *
 * The original recorded the attempt before counting, so the limit fired one
 * attempt early, and it recorded successful logins alongside failed ones.
 * Only failures are recorded now, and a success clears the address.
 */
function login_is_blocked(): bool
{
    $attempts = (int) db_value(
        'SELECT COUNT(*) FROM ip
          WHERE address = ? AND timestamp > NOW() - INTERVAL ? MINUTE',
        [client_ip(), config_int('LOGIN_ATTEMPT_WINDOW_MINUTES', 5)],
        'user'
    );

    return $attempts >= config_int('LOGIN_MAX_ATTEMPTS', 3);
}

/**
 * Records one failed login attempt from the current address.
 */
function login_record_failure(): void
{
    db_query(
        'INSERT INTO ip (address, timestamp) VALUES (?, CURRENT_TIMESTAMP)',
        [client_ip()],
        'user'
    );
}

/**
 * Clears the recorded failures for the current address.
 */
function login_clear_failures(): void
{
    db_query('DELETE FROM ip WHERE address = ?', [client_ip()], 'user');
}

// --- Session transitions --------------------------------------------------

/**
 * Establishes a signed-in session for an account.
 *
 * @param array<string, mixed> $account
 */
function login_establish_session(array $account, string $username): void
{
    // A new session id, so an id planted by an attacker before login cannot be
    // used to ride along afterwards.
    session_regenerate_id(true);
    csrf_rotate();

    $_SESSION['user_id']  = (int) $account['id'];
    $_SESSION['username'] = $username;
    $_SESSION['must_change_password'] =
        (int) $account['firstLogin'] === ACCOUNT_PASSWORD_UNCHANGED;
    $_SESSION['last_activity'] = time();
}

/**
 * True when the account still has its initial password and should be sent to
 * the change-password page before anything else.
 */
function must_change_password(): bool
{
    return !empty($_SESSION['must_change_password']);
}

/**
 * Ends the session completely.
 */
function logout(): void
{
    $_SESSION = [];

    // Expire the cookie too, or the browser keeps presenting a dead id.
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'],
                  $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
