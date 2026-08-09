<?php
/**
 * Calls into the monitoring scripts.
 *
 * Adding a device needs two things the web server cannot do for itself: walk
 * the device's interface table, and read its current signal strength. Both are
 * SNMP operations that already exist as scripts under monitor/, so the web
 * interface runs those rather than reimplementing them.
 *
 * Everything else the pages used to shell out for - inserting rows, deleting
 * rows, updating a password - is now a prepared statement. Those calls existed
 * only because the pages had no database helper of their own; each one ran a
 * script that interpolated a request value straight into a mysql -e argument.
 */

declare(strict_types=1);

/**
 * Runs one of the monitoring scripts.
 *
 * The script path is fixed here rather than taken from the caller, and each
 * argument is escaped, so a request value can only ever arrive as a single
 * argument to the intended program.
 *
 * @param list<string> $arguments
 * @return array{ok: bool, output: string}
 */
function monitor_run(string $script, array $arguments = []): array
{
    $allowed = ['discover-interfaces', 'read-signal-strength'];

    if (!in_array($script, $allowed, true)) {
        error_log("SNMP Monitor: refusing to run unknown script '{$script}'");
        return ['ok' => false, 'output' => ''];
    }

    $path = PROJECT_ROOT . '/monitor/' . $script . '.sh';
    if (!is_executable($path)) {
        error_log("SNMP Monitor: {$path} is missing or not executable");
        return ['ok' => false, 'output' => ''];
    }

    $command = escapeshellcmd($path);
    foreach ($arguments as $argument) {
        $command .= ' ' . escapeshellarg($argument);
    }

    $output = [];
    $status = 0;
    exec($command . ' 2>&1', $output, $status);

    $text = implode("\n", $output);
    if ($status !== 0) {
        error_log("SNMP Monitor: {$script} exited {$status}: {$text}");
    }

    return ['ok' => $status === 0, 'output' => $text];
}

/**
 * Walks a device's interface table and records what it finds.
 *
 * @return array{ok: bool, output: string}
 */
function monitor_discover_interfaces(string $ip): array
{
    return monitor_run('discover-interfaces', [$ip]);
}

/**
 * Reads a device's current signal strength and records it.
 *
 * @return array{ok: bool, output: string}
 */
function monitor_read_signal_strength(string $ip): array
{
    return monitor_run('read-signal-strength', [$ip]);
}
