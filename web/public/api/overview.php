<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

header('Content-Type: application/json');
echo json_encode(fleet_overview(), JSON_THROW_ON_ERROR);
