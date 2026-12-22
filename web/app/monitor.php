<?php
/**
 * Safe subprocess bridge to whitelisted monitoring scripts under monitor/.
 */

declare(strict_types=1);

/**
 * @param list<string> $arguments
 * @return array{ok: bool, output: string}
 */
function monitor_run(string $script, array $arguments = []): array
{
    $allowed = ['discover-interfaces', 'read-signal-strength', 'send-test-alert'];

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

function monitor_discover_interfaces(string $ip): array
{
    return monitor_run('discover-interfaces', [$ip]);
}

function monitor_read_signal_strength(string $ip): array
{
    return monitor_run('read-signal-strength', [$ip]);
}

function monitor_send_test_alert(): array
{
    return monitor_run('send-test-alert');
}
