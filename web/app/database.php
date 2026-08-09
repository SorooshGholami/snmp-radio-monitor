<?php
/**
 * Database access.
 *
 * The project uses two schemas: Device_Information for monitoring data and
 * User_Information for accounts. Each gets one lazily-created PDO connection,
 * reused for the rest of the request.
 *
 * Every query in the application goes through db_query() or one of the fetch
 * helpers, all of which take bound parameters. No caller builds SQL by
 * concatenating a value into a string.
 */

declare(strict_types=1);

/**
 * Returns the PDO connection for one of the two schemas.
 *
 * @param 'device'|'user' $schema
 */
function db(string $schema = 'device'): PDO
{
    static $connections = [];

    if (isset($connections[$schema])) {
        return $connections[$schema];
    }

    $database = $schema === 'user'
        ? config('DB_USER_SCHEMA', 'User_Information')
        : config('DB_DEVICE_SCHEMA', 'Device_Information');

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        config('DB_HOST', 'localhost'),
        config('DB_PORT', '3306'),
        $database
    );

    try {
        $connections[$schema] = new PDO(
            $dsn,
            config('DB_USER'),
            config('DB_PASSWORD'),
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Real prepared statements, so values are never substituted
                // into the SQL text on the client side.
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    } catch (PDOException $e) {
        // The message can contain the credentials, so it goes to the log only.
        error_log('SNMP Monitor: database connection failed: ' . $e->getMessage());
        http_response_code(503);
        exit('The database is unavailable. Please try again shortly.');
    }

    return $connections[$schema];
}

/**
 * Runs a statement with bound parameters.
 *
 * @param array<string|int, scalar|null> $params
 */
function db_query(string $sql, array $params = [], string $schema = 'device'): PDOStatement
{
    $statement = db($schema)->prepare($sql);
    $statement->execute($params);
    return $statement;
}

/**
 * Returns every matching row.
 *
 * @param array<string|int, scalar|null> $params
 * @return array<int, array<string, mixed>>
 */
function db_all(string $sql, array $params = [], string $schema = 'device'): array
{
    return db_query($sql, $params, $schema)->fetchAll();
}

/**
 * Returns the first matching row, or null.
 *
 * @param array<string|int, scalar|null> $params
 * @return array<string, mixed>|null
 */
function db_row(string $sql, array $params = [], string $schema = 'device'): ?array
{
    $row = db_query($sql, $params, $schema)->fetch();
    return $row === false ? null : $row;
}

/**
 * Returns the first column of the first matching row, or null.
 *
 * @param array<string|int, scalar|null> $params
 */
function db_value(string $sql, array $params = [], string $schema = 'device'): mixed
{
    $value = db_query($sql, $params, $schema)->fetchColumn();
    return $value === false ? null : $value;
}

/**
 * Reads a value from the Settings table.
 */
function setting_get(string $name, ?string $default = null): ?string
{
    $value = db_value('SELECT value FROM Settings WHERE name = ?', [$name]);
    return $value === null ? $default : (string) $value;
}

/**
 * Writes a value to the Settings table, inserting it if it is not there yet.
 *
 * The alert email address used to live in a text file inside the web root that
 * the monitoring scripts read and passed unquoted to a shell command. Keeping
 * it in the database removes both the writable file in a served directory and
 * the shell round trip.
 */
function setting_set(string $name, string $value): void
{
    db_query(
        'INSERT INTO Settings (name, value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE value = VALUES(value)',
        [$name, $value]
    );
}
