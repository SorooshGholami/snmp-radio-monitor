-- ---------------------------------------------------------------------------
-- Migration 001 - bring an existing installation up to the reorganised schema
-- ---------------------------------------------------------------------------
-- Only needed for a database that was already running the old code. A fresh
-- install gets everything from schema.sql and should skip this file.
--
--   mysql -u root -p < database/migrations/001-reorganisation.sql
--
-- Nothing here drops or rewrites existing data. Take a backup first anyway:
--
--   mysqldump -u root -p --databases Device_Information User_Information \
--       > backup-before-migration.sql
--
-- Written for MariaDB 10.3, which is what the project runs on. The
-- IF NOT EXISTS clauses on indexes are MariaDB syntax; on MySQL, drop them and
-- skip whichever statements report a duplicate key.
-- ---------------------------------------------------------------------------

SET NAMES utf8mb4;


-- --- Device_Information ----------------------------------------------------

USE `Device_Information`;

-- Settings replaces the email.txt file that used to hold the alert address.
-- After running this, open the Set Mail page and enter the address again;
-- the old file is not read any more.
CREATE TABLE IF NOT EXISTS `Settings` (
    `name`  VARCHAR(64)  NOT NULL,
    `value` VARCHAR(255) NOT NULL DEFAULT '',
    PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `Settings` (`name`, `value`) VALUES ('alert_email', '');

-- Indexes. The tables had none beyond their primary keys, so every history
-- search and every poll of the device list was a full table scan.
ALTER TABLE `Devices`
    ADD INDEX IF NOT EXISTS `idx_devices_ip` (`IP`),
    ADD INDEX IF NOT EXISTS `idx_devices_configured` (`ChoiceIfName`(1), `IP`);

ALTER TABLE `Alert`
    ADD INDEX IF NOT EXISTS `idx_alert_unacknowledged` (`BellCount`),
    ADD INDEX IF NOT EXISTS `idx_alert_listed` (`BellTable`, `id`),
    ADD INDEX IF NOT EXISTS `idx_alert_ip` (`IP`),
    ADD INDEX IF NOT EXISTS `idx_alert_time` (`LastUpdate`);

ALTER TABLE `Information`
    ADD INDEX IF NOT EXISTS `idx_information_ip_time` (`IP`, `LastUpdate`),
    ADD INDEX IF NOT EXISTS `idx_information_identity_time` (`Identity`, `LastUpdate`),
    ADD INDEX IF NOT EXISTS `idx_information_time` (`LastUpdate`);

ALTER TABLE `Chart`
    ADD INDEX IF NOT EXISTS `idx_chart_alerts` (`bellnumber`, `LastUpdate`),
    ADD INDEX IF NOT EXISTS `idx_chart_server_load` (`cpuusage`, `LastUpdate`);

-- Room for IPv6 addresses and for device names longer than 25 characters,
-- which were silently truncated.
ALTER TABLE `Devices`     MODIFY `IP` VARCHAR(45) NOT NULL;
ALTER TABLE `Alert`       MODIFY `IP` VARCHAR(45) DEFAULT NULL,
                          MODIFY `Identity` VARCHAR(64) DEFAULT NULL;
ALTER TABLE `Information` MODIFY `IP` VARCHAR(45) DEFAULT NULL,
                          MODIFY `Identity` VARCHAR(64) DEFAULT NULL;


-- --- User_Information ------------------------------------------------------

USE `User_Information`;

-- password_hash() output is longer than the old SHA-512 digest for some
-- algorithms, so the column is widened before any account is upgraded.
ALTER TABLE `accounts` MODIFY `password` VARCHAR(255) NOT NULL;

-- Two accounts with the same name would make sign-in ambiguous.
ALTER TABLE `accounts`
    ADD UNIQUE INDEX IF NOT EXISTS `uniq_accounts_username` (`username`);

-- The rate limit table was MyISAM with a 16 character address column, which
-- could not hold an IPv6 address and had no index on the columns every login
-- attempt filtered by.
ALTER TABLE `ip`
    ENGINE=InnoDB,
    CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE `ip` MODIFY `address` VARCHAR(45) NOT NULL;

ALTER TABLE `ip`
    ADD INDEX IF NOT EXISTS `idx_ip_address_time` (`address`, `timestamp`);
