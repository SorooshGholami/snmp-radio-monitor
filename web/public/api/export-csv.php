<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_login();

$type = (string) ($_GET['type'] ?? 'fleet');
if (!in_array($type, ['fleet', 'alerts', 'history'], true)) {
    http_response_code(400);
    exit('Invalid export type.');
}

// Neutralize spreadsheet formula injection while preserving negative numbers like -61
$safeCell = static function (mixed $value): string {
    $s = (string) ($value ?? '');
    if ($s !== '' && in_array($s[0], ['=', '+', '@'], true)) {
        return "'" . $s;
    }
    if ($s !== '' && $s[0] === '-' && !preg_match('/^-[0-9]+(\.[0-9]+)?(\s*dBm)?$/', $s)) {
        return "'" . $s;
    }
    return $s;
};

$filename = sprintf('snmp-monitor-%s-%s.csv', $type, gmdate('Ymd-His'));
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
if ($out === false) {
    exit;
}

if ($type === 'fleet') {
    $overview = fleet_overview();
    fputcsv($out, ['IP', 'Identity', 'Brand', 'Status', 'Reason', 'Signal_dBm', 'Threshold_dBm', 'PortSpeed_Mb', 'ExpectedSpeed_Mb', 'Interfaces', 'LastSeen']);
    foreach ($overview['devices'] as $d) {
        fputcsv($out, array_map($safeCell, [
            $d['ip'],
            $d['identity'],
            $d['brand'],
            strtoupper((string) $d['state']),
            $d['reason'],
            $d['current_signal'] !== null ? '-' . $d['current_signal'] : '',
            '-' . $d['signal_threshold'],
            $d['current_speed'] ?? '',
            $d['expected_speed'],
            implode(';', (array) $d['interfaces']),
            $d['last_seen'],
        ]));
    }
} elseif ($type === 'alerts') {
    $rows = db_all('SELECT id, IP, Identity, CurrentPortSpeed, TruePortSpeed, CurrentSignalStrength, TrueSignalStrength, LastUpdate FROM Alert WHERE BellTable = 1 ORDER BY id DESC');
    fputcsv($out, ['ID', 'IP', 'Identity', 'CurrentPortSpeed_Mb', 'ExpectedPortSpeed_Mb', 'CurrentSignal_dBm', 'ThresholdSignal_dBm', 'Timestamp']);
    foreach ($rows as $r) {
        fputcsv($out, array_map($safeCell, [
            $r['id'], $r['IP'], $r['Identity'],
            $r['CurrentPortSpeed'], $r['TruePortSpeed'],
            $r['CurrentSignalStrength'] !== null ? '-' . $r['CurrentSignalStrength'] : '',
            $r['TrueSignalStrength'] !== null ? '-' . $r['TrueSignalStrength'] : '',
            $r['LastUpdate'],
        ]));
    }
} else {
    $q = trim((string) ($_GET['q'] ?? ''));
    $rows = $q !== ''
        ? db_all('SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate FROM Information WHERE IP = ? OR Identity = ? OR DATE(LastUpdate) = ? ORDER BY LastUpdate DESC LIMIT 1000', [$q, $q, $q])
        : db_all('SELECT IP, Identity, SignalStrength, PortSpeed, LastUpdate FROM Information ORDER BY LastUpdate DESC LIMIT 1000');
    fputcsv($out, ['IP', 'Identity', 'Signal_dBm', 'PortSpeed_Mb', 'Recorded']);
    foreach ($rows as $r) {
        fputcsv($out, array_map($safeCell, [
            $r['IP'], $r['Identity'],
            $r['SignalStrength'] !== null ? '-' . $r['SignalStrength'] : '',
            $r['PortSpeed'], $r['LastUpdate'],
        ]));
    }
}

fclose($out);
