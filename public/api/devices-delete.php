<?php
/**
 * Deletes devices selected on the device list, along with their history.
 *
 * Was checkboxdevices/delete.php. That file was eleven lines long and was the
 * single worst thing in the project: no login check, and the submitted id
 * concatenated straight into the DELETE. Anybody who could reach the URL could
 * empty the device table, or anything else in the schema.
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
$submitted = (array) ($_POST['device_ids'] ?? []);

$ids = array_values(array_filter(
    array_map('strval', $submitted),
    static fn (string $id): bool => ctype_digit($id)
));

header('Content-Type: application/json');

if ($ids === []) {
    echo json_encode(['deleted' => 0], JSON_THROW_ON_ERROR);
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));

// Read the addresses first: once the rows are gone there is no way to find the
// history and alerts that belonged to them.
$addresses = array_column(
    db_all("SELECT DISTINCT IP FROM Devices WHERE id IN ({$placeholders})", $ids),
    'IP'
);

$connection = db();
$connection->beginTransaction();

try {
    $deleted = db_query("DELETE FROM Devices WHERE id IN ({$placeholders})", $ids)->rowCount();

    if ($addresses !== []) {
        $addressPlaceholders = implode(',', array_fill(0, count($addresses), '?'));
        db_query("DELETE FROM Information WHERE IP IN ({$addressPlaceholders})", $addresses);
        db_query("DELETE FROM Alert WHERE IP IN ({$addressPlaceholders})", $addresses);
    }

    $connection->commit();
} catch (PDOException $e) {
    $connection->rollBack();
    error_log('SNMP Monitor: device deletion failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Deletion failed'], JSON_THROW_ON_ERROR);
    exit;
}

echo json_encode(['deleted' => $deleted], JSON_THROW_ON_ERROR);
