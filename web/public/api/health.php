<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

header('Content-Type: application/json');

try {
    $deviceCount = (int) db_value('SELECT COUNT(*) FROM Devices WHERE ChoiceIfName IS NOT NULL');
    $openAlerts  = (int) db_value('SELECT COUNT(*) FROM Alert WHERE BellTable = 1');
    $services    = monitor_services_status();
    $running     = count(array_filter($services));

    echo json_encode([
        'status'           => $running === count($services) ? 'ok' : 'degraded',
        'database'         => 'connected',
        'services'         => $services,
        'services_running' => $running,
        'services_total'   => count($services),
        'devices'          => $deviceCount,
        'open_alerts'      => $openAlerts,
        'timestamp'        => gmdate('Y-m-d\TH:i:s\Z'),
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode([
        'status'   => 'error',
        'database' => 'unavailable',
    ], JSON_THROW_ON_ERROR);
}
