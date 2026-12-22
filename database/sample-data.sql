-- ---------------------------------------------------------------------------
-- SNMP Monitor - sample data
-- ---------------------------------------------------------------------------
-- Optional. Gives a fresh installation something to draw so the dashboard and
-- device list can be looked at before any real hardware is connected.
--
--   mysql -u root -p Device_Information < database/sample-data.sql
--
-- Everything here is invented: documentation-range addresses (RFC 5737) and
-- made-up device names. Delete these rows before pointing the poller at a real
-- network, or it will try to reach 192.0.2.x every couple of seconds.
--
--   DELETE FROM Devices WHERE IP LIKE '192.0.2.%';
--   DELETE FROM Information WHERE IP LIKE '192.0.2.%';
--   DELETE FROM Alert WHERE IP LIKE '192.0.2.%';
--
-- No account is created here. Accounts are made with:
--   php tools/create-account.php <username>
-- ---------------------------------------------------------------------------

SET NAMES utf8mb4;
USE `Device_Information`;

-- Two fully configured devices, as the add-device wizard would leave them.
INSERT INTO `Devices`
    (`IP`, `Brand`, `ChoiceIfName`, `ChoiceIfSpeed`,
     `Signal_Strength`, `Choice_Signal_Strength`, `snmp_version`, `snmp_community`)
VALUES
    ('192.0.2.10', 'Mikrotik', 'ether1,ether2,wlan1', '1000,1000,100', '64', '75', '2c', 'public'),
    ('192.0.2.20', 'Mikrotik',   'ether1',              '1000',          '58', '70', '2c', 'public');

-- A few readings, so the history search and device charts have something.
INSERT INTO `Information` (`IP`, `Identity`, `SignalStrength`, `PortSpeed`, `LastUpdate`) VALUES
    ('192.0.2.10', 'core-router',  64, 1000, NOW() - INTERVAL 5 HOUR),
    ('192.0.2.10', 'core-router',  66, 1000, NOW() - INTERVAL 4 HOUR),
    ('192.0.2.10', 'core-router',  71,  100, NOW() - INTERVAL 3 HOUR),
    ('192.0.2.10', 'core-router',  68, 1000, NOW() - INTERVAL 2 HOUR),
    ('192.0.2.10', 'core-router',  65, 1000, NOW() - INTERVAL 1 HOUR),
    ('192.0.2.20', 'north-link',   58, 1000, NOW() - INTERVAL 3 HOUR),
    ('192.0.2.20', 'north-link',   62, 1000, NOW() - INTERVAL 2 HOUR),
    ('192.0.2.20', 'north-link',   77, 1000, NOW() - INTERVAL 1 HOUR);

-- One alert of each kind, both unacknowledged so the bell menu is populated.
INSERT INTO `Alert`
    (`IP`, `Identity`, `CurrentPortSpeed`, `TruePortSpeed`,
     `CurrentSignalStrength`, `TrueSignalStrength`, `BellTable`, `BellCount`)
VALUES
    ('192.0.2.10', 'core-router', 100, 1000, NULL, NULL, 1, 1),
    ('192.0.2.20', 'north-link',  NULL, NULL,   77,   70, 1, 1);

-- Alert counts for the dashboard chart.
INSERT INTO `Chart` (`bellnumber`, `LastUpdate`) VALUES
    (0, NOW() - INTERVAL 5 HOUR),
    (1, NOW() - INTERVAL 3 HOUR),
    (2, NOW() - INTERVAL 1 HOUR);
