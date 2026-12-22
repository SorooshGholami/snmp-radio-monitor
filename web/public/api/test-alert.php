<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

csrf_verify();

$result = monitor_send_test_alert();
header('Content-Type: application/json');
echo json_encode([
    'ok'     => $result['ok'],
    'output' => $result['output'],
], JSON_THROW_ON_ERROR);
