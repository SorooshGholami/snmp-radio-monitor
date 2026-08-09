<?php
/**
 * RAM usage samples for the dashboard gauge.
 *
 * Was assets/demo/data/data2.php, inside the theme's asset folder,
 * with the database credentials written into it and no login check.
 *
 * Returns the retained window oldest first; the browser plots the newest
 * sample and drops the oldest, so the gauge scrolls.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

header('Content-Type: application/json');

echo json_encode(
    db_all(
        'SELECT ramusagepercent, LastUpdate
           FROM Chart
          WHERE ramusagepercent IS NOT NULL
          ORDER BY LastUpdate'
    ),
    JSON_THROW_ON_ERROR
);
