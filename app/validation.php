<?php
/**
 * Input validation.
 *
 * Each function returns a list of human-readable problems, empty when the
 * value is acceptable. Collecting every problem rather than stopping at the
 * first means a form can tell the operator everything that is wrong in one
 * pass.
 *
 * These rules were spread across six pages as copy-pasted blocks of preg_match
 * calls, with the same rule written slightly differently each time - one copy
 * of the "no special characters" check omitted the hyphen, another included
 * it. They are defined once here.
 */

declare(strict_types=1);

/**
 * Characters the account policy allows in a username or password.
 *
 * The original tested against a blacklist - a character class listing the
 * punctuation to reject - written out separately on six pages, and the copies
 * had drifted apart: one included the hyphen, another did not. A blacklist also
 * has to be complete to work, and this one was not; among other things it let
 * through a backtick, a semicolon and a backslash, and it contained a literal
 * £ sign, which is two bytes in UTF-8 and so put two meaningless bytes into the
 * character class. Stating what is allowed is both shorter and correct.
 */
const ALLOWED_ACCOUNT_CHARACTERS = '/^[A-Za-z0-9@_]+$/';

/**
 * Account name policy.
 *
 * @return list<string>
 */
function validate_username(string $username): array
{
    $errors = [];

    if (mb_strlen($username) < 8 || mb_strlen($username) > 15) {
        $errors[] = 'Username must be between 8 and 15 characters.';
    }
    if (preg_match('/\s/', $username)) {
        $errors[] = 'Username must not contain spaces.';
    }
    if (!preg_match(ALLOWED_ACCOUNT_CHARACTERS, $username)) {
        $errors[] = 'Username may only contain letters, digits, @ and _.';
    }
    if (!preg_match('/[@_]/', $username)) {
        $errors[] = 'Username must contain at least one @ or _ character.';
    }

    return $errors;
}

/**
 * Password policy.
 *
 * The 15 character ceiling is inherited from the original installation and is
 * kept so existing passwords stay valid. It is a weak rule - length is the
 * single most useful property a password has - and is worth relaxing once the
 * matching pattern attributes in the login and change-password forms are
 * updated too.
 *
 * @return list<string>
 */
function validate_password(string $password): array
{
    $errors = [];

    if (mb_strlen($password) < 8 || mb_strlen($password) > 15) {
        $errors[] = 'Password must be between 8 and 15 characters.';
    }
    if (!preg_match('/\d/', $password)) {
        $errors[] = 'Password must contain at least one digit.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one capital letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lower case letter.';
    }
    if (preg_match('/\s/', $password)) {
        $errors[] = 'Password must not contain spaces.';
    }
    if (!preg_match(ALLOWED_ACCOUNT_CHARACTERS, $password)) {
        $errors[] = 'Password may only contain letters, digits, @ and _.';
    }
    if (!preg_match('/[@_]/', $password)) {
        $errors[] = 'Password must contain at least one @ or _ character.';
    }

    return $errors;
}

/**
 * Device address.
 *
 * @return list<string>
 */
function validate_ip(string $ip): array
{
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)
        ? []
        : ["'" . $ip . "' is not a valid IPv4 address."];
}

/**
 * SNMP protocol version, as accepted by snmpwalk -v (1, 2c, 3).
 *
 * @return list<string>
 */
function validate_snmp_version(string $version): array
{
    return in_array($version, ['1', '2c', '3'], true)
        ? []
        : ['SNMP version must be 1, 2c or 3.'];
}

/**
 * SNMP community string.
 *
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
 * Signal strength threshold, held as a positive number of dBm.
 *
 * @return list<string>
 */
function validate_signal_threshold(string $signal): array
{
    if (!ctype_digit($signal)) {
        return ['Signal strength must be a whole number.'];
    }
    return ((int) $signal >= 1 && (int) $signal <= 100)
        ? []
        : ['Signal strength must be between 1 and 100.'];
}

/**
 * Expected interface speed in Mb.
 *
 * @return list<string>
 */
function validate_interface_speed(string $speed): array
{
    if (!ctype_digit($speed)) {
        return ["Interface speed '" . $speed . "' must be a whole number."];
    }
    return ((int) $speed >= 1 && (int) $speed <= 1000)
        ? []
        : ["Interface speed '" . $speed . "' must be between 1 and 1000."];
}

/**
 * Interface name as reported by the device.
 *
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
 * Alert destination address.
 *
 * @return list<string>
 */
function validate_email(string $email): array
{
    return filter_var($email, FILTER_VALIDATE_EMAIL)
        ? []
        : ['Please enter a valid email address.'];
}

/**
 * Formats a list of problems for display.
 *
 * @param list<string> $errors
 */
function errors_to_html(array $errors): string
{
    if ($errors === []) {
        return '';
    }

    $items = array_map(static fn (string $error): string => '<li>' . e($error) . '</li>', $errors);
    return '<ul class="form-errors">' . implode('', $items) . '</ul>';
}
