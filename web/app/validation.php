<?php
/**
 * Input validation.
 *
 * Each function returns a list of human-readable problems, empty when valid.
 */

declare(strict_types=1);

const ALLOWED_ACCOUNT_CHARACTERS = '/^[A-Za-z0-9@_]+$/';

/**
 * @return list<string>
 */
function validate_username(string $username): array
{
    $errors = [];

    if (mb_strlen($username) < 4 || mb_strlen($username) > 32) {
        $errors[] = 'Username must be between 4 and 32 characters.';
    }
    if (preg_match('/\s/', $username)) {
        $errors[] = 'Username must not contain spaces.';
    }
    if (!preg_match(ALLOWED_ACCOUNT_CHARACTERS, $username)) {
        $errors[] = 'Username may only contain letters, digits, @ and _.';
    }

    return $errors;
}

/**
 * Password policy: 8..128 characters, mixed case, digit, and symbol.
 * Existing 8..15-char passwords using @ or _ remain 100% valid.
 *
 * @return list<string>
 */
function validate_password(string $password): array
{
    $errors = [];
    $len = mb_strlen($password);

    if ($len < 8 || $len > 128) {
        $errors[] = 'Password must be between 8 and 128 characters.';
    }
    if (!preg_match('/\d/', $password)) {
        $errors[] = 'Password must contain at least one digit.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
        $errors[] = 'Password must contain at least one symbol (e.g. @, _, !, #).';
    }
    if (preg_match('/\s/', $password)) {
        $errors[] = 'Password must not contain spaces.';
    }

    return $errors;
}

/**
 * @return list<string>
 */
function validate_ip(string $ip): array
{
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
        ? []
        : ["'" . $ip . "' is not a valid IPv4 address."];
}

/**
 * @return list<string>
 */
function validate_snmp_version(string $version): array
{
    return in_array($version, ['1', '2c'], true)
        ? []
        : ['SNMP version must be 1 or 2c (community-based SNMP).'];
}

/**
 * @return list<string>
 */
function validate_snmp_community(string $community): array
{
    $errors = [];

    if ($community === '' || mb_strlen($community) > 20) {
        $errors[] = 'SNMP community must be between 1 and 20 characters.';
    }
    if (!preg_match('/^[A-Za-z0-9._@-]*$/', $community)) {
        $errors[] = 'SNMP community may only contain letters, digits and . _ @ -';
    }

    return $errors;
}

/**
 * @return list<string>
 */
function validate_signal_threshold(string $signal): array
{
    if (!ctype_digit($signal)) {
        return ['Signal strength threshold must be a whole number.'];
    }
    return ((int) $signal >= 1 && (int) $signal <= 100)
        ? []
        : ['Signal strength threshold must be between 1 and 100 (representing -1 to -100 dBm).'];
}

/**
 * @return list<string>
 */
function validate_interface_speed(string $speed): array
{
    if (!ctype_digit($speed)) {
        return ["Interface speed '" . $speed . "' must be a whole number."];
    }
    return ((int) $speed >= 1 && (int) $speed <= 10000)
        ? []
        : ["Interface speed '" . $speed . "' must be between 1 and 10000 Mb."];
}

/**
 * @return list<string>
 */
function validate_interface_name(string $name): array
{
    if ($name === '' || mb_strlen($name) > 15) {
        return ['Interface name must be between 1 and 15 characters.'];
    }
    return preg_match('/^[A-Za-z0-9._@-]+$/', $name)
        ? []
        : ["Interface name '" . $name . "' contains unsupported characters."];
}

/**
 * @return list<string>
 */
function validate_email(string $email): array
{
    if ($email === '') {
        return [];
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL)
        ? []
        : ['Please enter a valid email address.'];
}

/**
 * @return list<string>
 */
function validate_webhook_url(string $url): array
{
    if ($url === '') {
        return [];
    }
    if (mb_strlen($url) > 255) {
        return ['Webhook URL must be 255 characters or fewer.'];
    }
    $valid = filter_var($url, FILTER_VALIDATE_URL);
    $scheme = $valid ? strtolower((string) parse_url($url, PHP_URL_SCHEME)) : '';
    return ($valid && in_array($scheme, ['http', 'https'], true))
        ? []
        : ['Webhook URL must be a valid http:// or https:// address.'];
}


/**
 * @param list<string> $errors
 */
function errors_to_html(array $errors): string
{
    if ($errors === []) {
        return '';
    }

    $items = array_map(static fn (string $error): string => '<li>' . e($error) . '</li>', $errors);
    return '<ul class="form-errors" role="alert">' . implode('', $items) . '</ul>';
}
