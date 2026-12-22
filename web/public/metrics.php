<?php
/**
 * Prometheus / OpenMetrics scrape endpoint.
 *
 * Expose to Prometheus on your internal LAN (or protect with METRICS_BEARER_TOKEN
 * in config/snmp-monitor.conf).
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$requiredToken = trim((string) (config('METRICS_BEARER_TOKEN', '') ?? ''));
if ($requiredToken !== '' && !is_logged_in()) {
    $authHeader = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? '');
    $expected   = 'Bearer ' . $requiredToken;
    if (!hash_equals($expected, $authHeader)) {
        http_response_code(401);
        header('Content-Type: text/plain; charset=utf-8');
        exit("# Unauthorized\n");
    }
}

$overview = fleet_overview();
$summary  = $overview['summary'];
$devices  = $overview['devices'];
$services = $overview['services'] ?? [];
$cpuRows  = $overview['server']['cpu'] ?? [];
$ramRows  = $overview['server']['ram'] ?? [];

$promEscape = static function (string $val): string {
    return str_replace(['\\', '"', "\n"], ['\\\\', '\\"', '\\n'], $val);
};

header('Content-Type: text/plain; version=0.0.4; charset=utf-8');

$lines = [];
$lines[] = '# HELP snmp_radio_up 1 if radio is reachable over ICMP/SNMP, 0 if unreachable.';
$lines[] = '# TYPE snmp_radio_up gauge';
foreach ($devices as $d) {
    $labels = sprintf(
        'ip="%s",identity="%s",brand="%s"',
        $promEscape((string) $d['ip']),
        $promEscape((string) $d['identity']),
        $promEscape((string) $d['brand'])
    );
    $up = $d['state'] === 'crit' ? 0 : 1;
    $lines[] = "snmp_radio_up{{$labels}} {$up}";
}

$lines[] = '# HELP snmp_radio_signal_dbm Latest observed wireless signal strength in dBm (negative).';
$lines[] = '# TYPE snmp_radio_signal_dbm gauge';
foreach ($devices as $d) {
    if ($d['current_signal'] === null) { continue; }
    $labels = sprintf(
        'ip="%s",identity="%s",brand="%s"',
        $promEscape((string) $d['ip']),
        $promEscape((string) $d['identity']),
        $promEscape((string) $d['brand'])
    );
    $lines[] = sprintf('snmp_radio_signal_dbm{%s} -%d', $labels, (int) $d['current_signal']);
}

$lines[] = '# HELP snmp_radio_signal_threshold_dbm Configured alert threshold in dBm (negative).';
$lines[] = '# TYPE snmp_radio_signal_threshold_dbm gauge';
foreach ($devices as $d) {
    $labels = sprintf(
        'ip="%s",identity="%s",brand="%s"',
        $promEscape((string) $d['ip']),
        $promEscape((string) $d['identity']),
        $promEscape((string) $d['brand'])
    );
    $lines[] = sprintf('snmp_radio_signal_threshold_dbm{%s} -%d', $labels, (int) $d['signal_threshold']);
}

$lines[] = '# HELP snmp_radio_port_speed_mbps Latest observed interface speed in Mbps.';
$lines[] = '# TYPE snmp_radio_port_speed_mbps gauge';
foreach ($devices as $d) {
    if ($d['current_speed'] === null) { continue; }
    $labels = sprintf(
        'ip="%s",identity="%s",brand="%s"',
        $promEscape((string) $d['ip']),
        $promEscape((string) $d['identity']),
        $promEscape((string) $d['brand'])
    );
    $lines[] = sprintf('snmp_radio_port_speed_mbps{%s} %d', $labels, (int) $d['current_speed']);
}

$lines[] = '# HELP snmp_monitor_devices_total Monitored radios grouped by current health state.';
$lines[] = '# TYPE snmp_monitor_devices_total gauge';
$lines[] = 'snmp_monitor_devices_total{state="ok"} ' . (int) $summary['ok'];
$lines[] = 'snmp_monitor_devices_total{state="degraded"} ' . (int) $summary['warn'];
$lines[] = 'snmp_monitor_devices_total{state="down"} ' . (int) $summary['crit'];

$lines[] = '# HELP snmp_monitor_open_alerts Number of open alerts in the active queue.';
$lines[] = '# TYPE snmp_monitor_open_alerts gauge';
$lines[] = 'snmp_monitor_open_alerts ' . (int) $summary['open_alerts'];

$lines[] = '# HELP snmp_monitor_unacknowledged_alerts Number of unacknowledged alerts.';
$lines[] = '# TYPE snmp_monitor_unacknowledged_alerts gauge';
$lines[] = 'snmp_monitor_unacknowledged_alerts ' . (int) $summary['unacked_alerts'];

$lines[] = '# HELP snmp_monitor_service_up Background poller daemon liveness (1=running, 0=stopped).';
$lines[] = '# TYPE snmp_monitor_service_up gauge';
foreach ($services as $svc => $alive) {
    $lines[] = sprintf('snmp_monitor_service_up{service="%s"} %d', $promEscape((string) $svc), $alive ? 1 : 0);
}

if ($cpuRows !== []) {
    $lastCpu = $cpuRows[count($cpuRows) - 1];
    $lines[] = '# HELP snmp_monitor_host_cpu_percent Poller host CPU usage percent.';
    $lines[] = '# TYPE snmp_monitor_host_cpu_percent gauge';
    $lines[] = sprintf('snmp_monitor_host_cpu_percent %.1f', (float) $lastCpu['cpuusage']);
}
if ($ramRows !== []) {
    $lastRam = $ramRows[count($ramRows) - 1];
    $lines[] = '# HELP snmp_monitor_host_ram_percent Poller host RAM usage percent.';
    $lines[] = '# TYPE snmp_monitor_host_ram_percent gauge';
    $lines[] = sprintf('snmp_monitor_host_ram_percent %.1f', (float) $lastRam['ramusagepercent']);
}

echo implode("\n", $lines) . "\n";
