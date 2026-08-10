<?php
/**
 * Cross-site request forgery protection.
 *
 * Every form that changes something carries a token tied to the session, and
 * the handler verifies it before acting.
 *
 * The original implementation minted a fresh token on each page render and
 * expired it after two minutes. That gave no extra security - the token is
 * already unguessable and session-bound - but it did break any form left open
 * for longer than two minutes, and it broke a second browser tab immediately,
 * because opening one tab invalidated the other's token. The token now lives
 * for as long as the session and is rotated when privileges change.
 */

declare(strict_types=1);

/**
 * Returns the session's CSRF token, creating it on first use.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Issues a new token. Called on login and logout so a token captured before
 * authentication cannot be replayed after it.
 */
function csrf_rotate(): void
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Renders the hidden input to drop inside a <form>.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifies the token submitted with the current request.
 *
 * Returns normally when the token is valid and stops the request when it is
 * not, so callers can treat a return as permission to proceed.
 */
function csrf_verify(): void
{
    $submitted = $_POST['csrf_token'] ?? '';

    if (!is_string($submitted)
        || empty($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $submitted)) {
        http_response_code(400);
        exit('Your session has expired. Please reload the page and try again.');
    }
}
