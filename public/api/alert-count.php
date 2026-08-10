<?php
/**
 * Number of unacknowledged alerts, for the badge on the navbar bell.
 *
 * Was Bellnumrows.php, which opened its own connection with the credentials
 * inline, had no login check, and echoed a bare number.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

header('Content-Type: application/json');

echo json_encode([
    'count' => (int) db_value('SELECT COUNT(*) FROM Alert WHERE BellCount = 1'),
], JSON_THROW_ON_ERROR);
