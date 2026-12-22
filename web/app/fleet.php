<?php
/**
 * Fleet telemetry snapshot: merges configured Devices, latest Information
 * readings, and open Alert rows into a single operator view model.
 */

declare(strict_types=1);

/**
 * @return array{
 *   summary: array{total: int, ok: int, warn: int, crit: int, open_alerts: int, unacked_alerts: int},
 *   devices: list<array<string, mixed>>,
 *   open_alerts: list<array<string, mixed>>,
 *   server: array{cpu: list<array<string, mixed>>, ram: list<array<string, mixed>>},
 *   alert_series: array<string, array{values: list<string>, times: list<string>}>
 * }
 */

/**
 * Checks live status of the three background monitoring services using PID files.
 *
 * @return array<string, bool>
 */
function monitor_services_status(): array
{
    $runtimeDir = config('RUNTIME_DIR') ?: (PROJECT_ROOT . '/var');
    $services = ['poll-devices', 'collect-server-stats', 'sync-alert-chart'];
    $status = [];

    foreach ($services as $svc) {
        $pidFile = rtrim($runtimeDir, '/') . '/' . $svc . '.pid';
        $alive = false;
        if (is_readable($pidFile)) {
            $pidStr = trim((string) file_get_contents($pidFile));
            if (ctype_digit($pidStr) && (int) $pidStr > 0) {
                $pid = (int) $pidStr;
                if (function_exists('posix_kill')) {
                    $alive = @posix_kill($pid, 0);
                } else {
                    $alive = is_dir('/proc/' . $pid);
                }
            }
        }
        $status[$svc] = $alive;
    }

    return $status;
}

function fleet_overview(): array
{
    $devices = db_all(
        'SELECT id, IP, Brand, ChoiceIfName, ChoiceIfSpeed,
                Signal_Strength, Choice_Signal_Strength,
                snmp_version, snmp_community, Timestamp
           FROM Devices
          WHERE ChoiceIfName IS NOT NULL
          ORDER BY id ASC'
    );

    // Latest reading per IP from Information
    $latestRows = db_all(
        'SELECT i.IP, i.Identity, i.SignalStrength, i.PortSpeed, i.LastUpdate
           FROM Information i
           INNER JOIN (
               SELECT IP, MAX(id) AS max_id
                 FROM Information
                GROUP BY IP
           ) latest ON latest.max_id = i.id'
    );
    $latestByIp = [];
    foreach ($latestRows as $row) {
        $latestByIp[(string) $row['IP']] = $row;
    }

    // Open alerts
    $openAlerts = db_all(
        'SELECT id, IP, Identity, CurrentPortSpeed, TruePortSpeed,
                CurrentSignalStrength, TrueSignalStrength, LastUpdate, BellCount
           FROM Alert
          WHERE BellTable = 1
          ORDER BY id DESC
          LIMIT 100'
    );
    $alertsByIp = [];
    foreach ($openAlerts as $a) {
        $alertsByIp[(string) $a['IP']][] = $a;
    }

    $unackedCount = (int) db_value('SELECT COUNT(*) FROM Alert WHERE BellCount = 1');

    $fleet = [];
    $counts = ['ok' => 0, 'warn' => 0, 'crit' => 0];

    foreach ($devices as $dev) {
        $ip = (string) $dev['IP'];
        $latest = $latestByIp[$ip] ?? null;
        $devAlerts = $alertsByIp[$ip] ?? [];

        $ifNames = array_values(array_filter(array_map('trim', explode(',', (string) $dev['ChoiceIfName']))));
        $ifSpeeds = array_values(array_filter(array_map('trim', explode(',', (string) $dev['ChoiceIfSpeed']))));
        $expectedSpeed = isset($ifSpeeds[0]) && ctype_digit($ifSpeeds[0]) ? (int) $ifSpeeds[0] : 1000;
        $signalThreshold = ctype_digit((string) $dev['Choice_Signal_Strength'])
            ? (int) $dev['Choice_Signal_Strength'] : 75;

        $currentSignal = $latest !== null && $latest['SignalStrength'] !== null
            ? (int) $latest['SignalStrength']
            : (ctype_digit((string) $dev['Signal_Strength']) ? (int) $dev['Signal_Strength'] : null);
        $currentSpeed = $latest !== null && $latest['PortSpeed'] !== null
            ? (int) $latest['PortSpeed'] : null;

        $identity = $latest !== null && !empty($latest['Identity'])
            ? (string) $latest['Identity'] : $ip;

        $state = 'ok';
        $reason = 'Nominal';

        foreach ($devAlerts as $a) {
            if ($a['CurrentPortSpeed'] !== null && (int) $a['CurrentPortSpeed'] === 0 && (int) $a['TruePortSpeed'] === 1) {
                $state = 'crit';
                $reason = 'Unreachable (ICMP timeout)';
                break;
            }
            if ($a['CurrentPortSpeed'] !== null && $a['TruePortSpeed'] !== null && (int) $a['CurrentPortSpeed'] !== (int) $a['TruePortSpeed']) {
                $state = 'warn';
                $currentSpeed = (int) $a['CurrentPortSpeed'];
                $reason = sprintf('Port speed %d Mb (expected %d Mb)', (int) $a['CurrentPortSpeed'], (int) $a['TruePortSpeed']);
            }
            if ($a['CurrentSignalStrength'] !== null && $a['TrueSignalStrength'] !== null && (int) $a['CurrentSignalStrength'] > (int) $a['TrueSignalStrength']) {
                $state = 'warn';
                $currentSignal = (int) $a['CurrentSignalStrength'];
                $reason = sprintf('Signal -%d dBm (threshold -%d dBm)', (int) $a['CurrentSignalStrength'], (int) $a['TrueSignalStrength']);
            }
        }

        if ($state === 'ok' && $currentSignal !== null && $currentSignal > $signalThreshold) {
            $state = 'warn';
            $reason = sprintf('Signal -%d dBm exceeds -%d dBm', $currentSignal, $signalThreshold);
        }
        if ($state === 'ok' && $currentSpeed !== null && $currentSpeed !== $expectedSpeed) {
            $state = 'warn';
            $reason = sprintf('Port speed %d Mb vs %d Mb expected', $currentSpeed, $expectedSpeed);
        }

        $counts[$state]++;

        $fleet[] = [
            'id'               => (int) $dev['id'],
            'ip'               => $ip,
            'identity'         => $identity,
            'brand'            => (string) $dev['Brand'],
            'interfaces'       => $ifNames,
            'expected_speeds'  => array_map('intval', $ifSpeeds),
            'expected_speed'   => $expectedSpeed,
            'current_speed'    => $currentSpeed,
            'signal_threshold' => $signalThreshold,
            'current_signal'   => $currentSignal,
            'snmp_version'     => (string) $dev['snmp_version'],
            'snmp_community'   => (string) $dev['snmp_community'],
            'last_seen'        => $latest !== null ? (string) $latest['LastUpdate'] : (string) $dev['Timestamp'],
            'state'            => $state,
            'reason'           => $reason,
            'alert_count'      => count($devAlerts),
        ];
    }

    $cpu = db_all('SELECT cpuusage, LastUpdate FROM Chart WHERE cpuusage IS NOT NULL ORDER BY LastUpdate');
    $ram = db_all('SELECT ramusagepercent, LastUpdate FROM Chart WHERE ramusagepercent IS NOT NULL ORDER BY LastUpdate');

    return [
        'summary' => [
            'total'          => count($fleet),
            'ok'             => $counts['ok'],
            'warn'           => $counts['warn'],
            'crit'           => $counts['crit'],
            'open_alerts'    => count($openAlerts),
            'unacked_alerts' => $unackedCount,
        ],
        'devices'      => $fleet,
        'open_alerts'  => $openAlerts,
        'server'       => ['cpu' => $cpu, 'ram' => $ram],
        'services'     => monitor_services_status(),
        'alert_series' => [
            'all' => alert_count_series(),
            'd45' => alert_count_series(45),
            'd30' => alert_count_series(30),
            'd15' => alert_count_series(15),
        ],
    ];
}
