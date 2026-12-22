<?php
/**
 * Entry point for every PHP file in the project.
 *
 * Loads configuration, hardens and starts the session, and pulls in the rest
 * of the application layer. Public pages begin with:
 *
 *     require_once __DIR__ . '/../app/bootstrap.php';
 *
 * Previously each page opened its own database connection with the credentials
 * written inline, in five different styles across twenty-odd files. There is
 * now one connection helper and one place the credentials come from.
 */

declare(strict_types=1);

// Errors are logged, never printed: a stack trace in an HTTP response hands an
// attacker the file layout and often the database credentials with it.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

define('APP_DIR', __DIR__);
define('PROJECT_ROOT', dirname(__DIR__, 2));

/**
 * Reads config/snmp-monitor.conf.
 *
 * The same file is sourced by the Bash monitoring scripts, so it uses shell
 * syntax: KEY="value" one per line, # for comments. That is a small enough
 * subset to parse directly, which avoids parse_ini_file()'s habit of coercing
 * values like "yes" and "off" into booleans.
 *
 * @return array<string, string>
 */
function config_load(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $path = getenv('SNMP_MONITOR_CONFIG')
        ?: PROJECT_ROOT . '/config/snmp-monitor.conf';

    if (!is_readable($path)) {
        error_log("SNMP Monitor: cannot read configuration file at {$path}");
        http_response_code(500);
        exit('Server configuration error. See the server error log.');
    }

    $config = [];
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (!preg_match('/^([A-Z_][A-Z0-9_]*)=(.*)$/', $line, $matches)) {
            continue;
        }
        // Strip one layer of surrounding quotes, matching how Bash reads it.
        $config[$matches[1]] = trim($matches[2], "\"'");
    }

    return $config;
}

/**
 * Reads a single configuration value.
 */
function config(string $key, ?string $default = null): ?string
{
    return config_load()[$key] ?? $default;
}

/**
 * Reads a configuration value that must be a whole number.
 */
function config_int(string $key, int $default): int
{
    $value = config($key);
    return ($value !== null && ctype_digit($value)) ? (int) $value : $default;
}

/**
 * URL path the interface is served under, always with a trailing slash.
 * Every link and redirect is built from this, so the application works
 * unchanged whether it sits at a document root or in a subdirectory.
 */
function base_path(string $relative = ''): string
{
    $base = rtrim(config('WEB_BASE_PATH', '/') ?? '/', '/') . '/';
    return $base . ltrim($relative, '/');
}

/**
 * Escapes a value for output in HTML.
 *
 * Pages used to run user input through strip_tags(), htmlspecialchars() and
 * htmlentities() stacked together at the point of *input*, which mangled the
 * stored data and still missed places where it was echoed. Escaping belongs
 * here, at the point of output.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Sends a redirect and stops. Several pages previously called header() and
 * then carried on executing, sometimes issuing a second redirect that
 * cancelled the first.
 */
function redirect(string $relative): never
{
    header('Location: ' . base_path($relative));
    exit;
}

// --- Session --------------------------------------------------------------

/**
 * Starts a session with cookie settings that resist hijacking and fixation,
 * and enforces the idle timeout from the configuration.
 */
function session_begin(): void
{
    // The command line tools load this file for its config and database
    // helpers; there is no browser to hold a session for.
    if (PHP_SAPI === 'cli' || session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => base_path(),
        'httponly' => true,               // not reachable from JavaScript
        'samesite' => 'Lax',              // not sent on cross-site POSTs
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    ini_set('session.use_only_cookies', '1');   // no session id in URLs
    ini_set('session.use_strict_mode', '1');    // reject ids we never issued

    session_start();

    $timeout = config_int('SESSION_TIMEOUT_SECONDS', 1800);
    if (isset($_SESSION['last_activity'])
        && time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = time();
}

// --- Application layer ----------------------------------------------------

require_once APP_DIR . '/database.php';
require_once APP_DIR . '/csrf.php';
require_once APP_DIR . '/auth.php';
require_once APP_DIR . '/validation.php';
require_once APP_DIR . '/series.php';
require_once APP_DIR . '/monitor.php';
require_once APP_DIR . '/fleet.php';

session_begin();
