<?php
/**
 * Deletes the alerts selected in the bell menu.
 *
 * Was checkboxbelltable/action.php, which looped over the submitted ids and
 * ran a shell script per id to issue one DELETE each. It is a single statement.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

csrf_verify();

/** @var list<string> $submitted */
$submitted = (array) ($_POST['alert_ids'] ?? []);

// Only well-formed ids reach the query, and each one is bound separately.
$ids = array_values(array_filter(
    array_map('strval', $submitted),
    static fn (string $id): bool => ctype_digit($id)
));

if ($ids !== []) {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    db_query("DELETE FROM Alert WHERE id IN ({$placeholders})", $ids);
}

redirect('dashboard.php');
