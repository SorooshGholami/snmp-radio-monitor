#!/usr/bin/env php
<?php
/**
 * Seeds a realistic MikroTik wireless radio fleet (RFC 5737 192.0.2.x),
 * 24 hours of historical signal/speed telemetry, server CPU/RAM samples,
 * active alerts across OK/WARN/CRIT states, and a demo operator account.
 *
 * Safe to run repeatedly (idempotent: replaces RFC 5737 192.0.2.% rows only).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../web/app/bootstrap.php';

// 1. Ensure demo operator account exists (admin_noc / Noc@Admin2026)
$demoUser = 'admin_noc';
$demoPass = 'Noc@Admin2026';
$digest   = hash('sha512', $demoUser);
$existing = db_value('SELECT id FROM accounts WHERE username = ?', [$digest], 'user');
if ($existing === null) {
    db_query(
        'INSERT INTO accounts (username, password, firstLogin) VALUES (?, ?, ?)',
        [$digest, password_hash($demoPass, PASSWORD_DEFAULT), ACCOUNT_PASSWORD_CHANGED],
        'user'
    );
    fwrite(STDOUT, "Created demo operator account: {$demoUser}\n");
} else {
    password_store((int) $existing, $demoPass);
    password_mark_changed((int) $existing);
    fwrite(STDOUT, "Updated demo operator account: {$demoUser}\n");
}

// 2. Replace RFC 5737 demo telemetry cleanly
db_query("DELETE FROM Devices WHERE IP LIKE '192.0.2.%'");
db_query("DELETE FROM Information WHERE IP LIKE '192.0.2.%'");
db_query("DELETE FROM Alert WHERE IP LIKE '192.0.2.%'");
db_query("DELETE FROM Chart");

$fleet = [
    ['192.0.2.10', 'core-ptp-north',      'Mikrotik', 'ether1,sfp1,wlan1',  '1000,1000,866', 61, 75, 1000],
    ['192.0.2.11', 'tower-east-backhaul', 'Mikrotik', 'ether1,wlan1',       '1000,1000',     67, 75,  100],
    ['192.0.2.12', 'sector-west-01',      'Mikrotik', 'ether1,wlan1',       '1000,300',      79, 72, 1000],
    ['192.0.2.13', 'relay-hilltop-02',    'Mikrotik', 'ether1,sfp1,wlan60', '1000,1000,1000',58, 70, 1000],
    ['192.0.2.14', 'edge-campus-link',    'Mikrotik', 'ether1,wlan1',       '1000,500',      64, 75, 1000],
    ['192.0.2.15', 'backup-south-ptp',    'Mikrotik', 'ether1',             '1000',          88, 75,    0],
];

foreach ($fleet as [$ip, $id, $brand, $ifaces, $speeds, $sig, $thresh, $curSpeed]) {
    db_query(
        'INSERT INTO Devices
            (IP, Brand, ChoiceIfName, ChoiceIfSpeed, Signal_Strength, Choice_Signal_Strength, snmp_version, snmp_community)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
        [$ip, $brand, $ifaces, $speeds, (string) $sig, (string) $thresh, '2c', 'public']
    );

    // 24 hourly history samples per radio (with realistic drift & event transitions)
    for ($h = 24; $h >= 1; $h--) {
        $drift = (int) round(sin(($h + strlen($id)) * 0.65) * 2.5);
        $sampleSig = max(45, min(95, $sig + $drift));
        $sampleSpd = $curSpeed > 0 ? $curSpeed : 1000;

        // Show recent degradation transition on east-backhaul (3h ago) and sector-west (5h ago)
        if ($ip === '192.0.2.11' && $h > 3) {
            $sampleSpd = 1000;
        }
        if ($ip === '192.0.2.12' && $h > 5) {
            $sampleSig = 68 + $drift;
        }
        if ($ip === '192.0.2.15' && $h <= 2) {
            continue; // unreachable last 2 hours
        }

        db_query(
            'INSERT INTO Information (IP, Identity, SignalStrength, PortSpeed, LastUpdate)
             VALUES (?, ?, ?, ?, NOW() - INTERVAL ? HOUR)',
            [$ip, $id, $sampleSig, $sampleSpd, $h]
        );
    }
}

// 3. Active open alerts (1 critical unreachable, 1 port-speed mismatch, 1 weak signal)
db_query(
    'INSERT INTO Alert
        (IP, Identity, CurrentPortSpeed, TruePortSpeed, CurrentSignalStrength, TrueSignalStrength, LastUpdate, BellTable, BellCount)
     VALUES
        (?, ?, 0, 1, NULL, NULL, NOW() - INTERVAL 18 MINUTE, 1, 1),
        (?, ?, 100, 1000, NULL, NULL, NOW() - INTERVAL 42 MINUTE, 1, 1),
        (?, ?, NULL, NULL, 79, 72, NOW() - INTERVAL 75 MINUTE, 1, 1)',
    ['192.0.2.15', 'backup-south-ptp (unreachable)', '192.0.2.11', 'tower-east-backhaul', '192.0.2.12', 'sector-west-01']
);

// 4. Alert trend history (14 days) + initial server CPU/RAM samples
$alertHistory = [0, 1, 0, 2, 1, 0, 1, 3, 2, 1, 0, 1, 2, 3];
foreach ($alertHistory as $idx => $count) {
    $daysAgo = count($alertHistory) - $idx;
    db_query(
        'INSERT INTO Chart (bellnumber, LastUpdate) VALUES (?, NOW() - INTERVAL ? DAY)',
        [$count, $daysAgo]
    );
}
for ($s = 14; $s >= 1; $s--) {
    $cpu = round(14.5 + sin($s * 0.7) * 6.2, 1);
    $ram = round(41.2 + cos($s * 0.4) * 3.8, 1);
    db_query(
        'INSERT INTO Chart (cpuusage, ramusagepercent, LastUpdate) VALUES (?, ?, NOW() - INTERVAL ? SECOND)',
        [$cpu, $ram, $s * 3]
    );
}

setting_set('alert_email', 'noc-alerts@example.com');
fwrite(STDOUT, "Seeded 6 MikroTik radios, 24h telemetry history, 3 active alerts, and server metrics.\n");
