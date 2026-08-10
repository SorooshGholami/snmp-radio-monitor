<?php
/**
 * Marks open alerts as seen, which clears the badge on the navbar bell.
 *
 * Was bellupdate.php, which did this:
 *
 *     $sql = shell_exec("./updatephp.sh");
 *     $result = $con->query($sql);
 *     echo $result->num_rows;
 *
 * The shell script ran the UPDATE itself and printed nothing, so $sql was
 * empty, query('') returned false, and ->num_rows on false was a fatal error.
 * The badge cleared anyway - the script had already done the work - so the
 * failure was invisible.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

csrf_verify();

$statement = db_query('UPDATE Alert SET BellCount = 0 WHERE BellCount = 1');

header('Content-Type: application/json');
echo json_encode(['acknowledged' => $statement->rowCount()], JSON_THROW_ON_ERROR);
