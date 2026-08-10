-- ---------------------------------------------------------------------------
-- SNMP Monitor - database schema
-- ---------------------------------------------------------------------------
-- Creates both schemas from scratch. Safe to run on a fresh server:
--
--   mysql -u root -p < database/schema.sql
--
-- This replaces two mysqldump files that were checked into the repository.
-- Those were backups of a live server, not a schema: they carried production
-- device data, real alert history, and the SHA-512 hash of a real account's
-- username and password. They also began with DROP TABLE, so running one to
-- "set up the database" would have destroyed an existing installation.
--
-- Creating an account is a separate, deliberate step - see the README.
-- ---------------------------------------------------------------------------

SET NAMES utf8mb4;


-- ===========================================================================
-- Device_Information: everything the monitor collects
-- ===========================================================================

CREATE DATABASE IF NOT EXISTS `Device_Information`
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `Device_Information`;


-- Monitored devices.
--
-- The table does double duty, which is worth knowing before reading it. A row
-- with ChoiceIfName set is a configured device the poller watches. Rows with
-- IfName set but ChoiceIfName NULL are candidates written during the add
-- wizard, listing what interfaces the device reported; they are deleted once
-- the operator has chosen. Splitting them into two tables would be tidier and
-- is the obvious next change, but it would need a data migration, so the
-- existing shape is kept.
CREATE TABLE IF NOT EXISTS `Devices` (
    `id`                     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `IP`                     VARCHAR(45)  NOT NULL COMMENT 'device address',
    `Brand`                  VARCHAR(15)  DEFAULT NULL COMMENT 'Mikrotik or Mimosa',

    -- Interfaces the device reported during discovery, one per row.
    `IfName`                 VARCHAR(15)  DEFAULT NULL,
    `IfSpeed`                VARCHAR(15)  DEFAULT NULL,

    -- What the operator chose to watch: comma separated, matched by position.
    `ChoiceIfName`           VARCHAR(250) DEFAULT NULL,
    `ChoiceIfSpeed`          VARCHAR(255) DEFAULT NULL,

    -- Signal strength, stored without its minus sign, so a larger number is a
    -- weaker signal.
    `Signal_Strength`        VARCHAR(15)  DEFAULT NULL COMMENT 'reading taken during setup',
    `Choice_Signal_Strength` VARCHAR(15)  DEFAULT NULL COMMENT 'threshold to alert on',

    `snmp_version`           VARCHAR(5)   DEFAULT NULL,
    `snmp_community`         VARCHAR(20)  DEFAULT NULL,
    `Timestamp`              TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    -- The poller reads by address on every pass, and the wizard checks for
    -- duplicates by address before inserting.
    KEY `idx_devices_ip` (`IP`),
    KEY `idx_devices_configured` (`ChoiceIfName`(1), `IP`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Raised alerts. BellTable marks an alert as still listed in the bell menu;
-- BellCount marks it as not yet acknowledged.
CREATE TABLE IF NOT EXISTS `Alert` (
    `id`                    INT NOT NULL AUTO_INCREMENT,
    `IP`                    VARCHAR(45) DEFAULT NULL,
    `Identity`              VARCHAR(64) DEFAULT NULL COMMENT 'name the device reports',
    `CurrentPortSpeed`      INT         DEFAULT NULL,
    `TruePortSpeed`         INT         DEFAULT NULL,
    `CurrentSignalStrength` INT         DEFAULT NULL,
    `TrueSignalStrength`    INT         DEFAULT NULL,
    `LastUpdate`            TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `BellTable`             TINYINT(1)  DEFAULT NULL COMMENT '1 = shown in the bell menu',
    `BellCount`             TINYINT(1)  DEFAULT NULL COMMENT '1 = not yet acknowledged',

    PRIMARY KEY (`id`),
    KEY `idx_alert_unacknowledged` (`BellCount`),
    KEY `idx_alert_listed` (`BellTable`, `id`),
    KEY `idx_alert_ip` (`IP`),
    KEY `idx_alert_time` (`LastUpdate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Device readings over time, behind the history search and the device charts.
CREATE TABLE IF NOT EXISTS `Information` (
    `id`             INT NOT NULL AUTO_INCREMENT,
    `IP`             VARCHAR(45) DEFAULT NULL,
    `Identity`       VARCHAR(64) DEFAULT NULL,
    `SignalStrength` INT         DEFAULT NULL,
    `PortSpeed`      INT         DEFAULT NULL,
    `LastUpdate`     TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    -- Every history query filters on address or identity and orders by time.
    KEY `idx_information_ip_time` (`IP`, `LastUpdate`),
    KEY `idx_information_identity_time` (`Identity`, `LastUpdate`),
    -- Used by the retention job.
    KEY `idx_information_time` (`LastUpdate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Dashboard chart samples.
--
-- Two unrelated series share this table: rows with cpuusage and
-- ramusagepercent are server load samples, rows with bellnumber are alert
-- counts. Each query therefore filters on IS NOT NULL for the column it wants.
CREATE TABLE IF NOT EXISTS `Chart` (
    `id`              INT NOT NULL AUTO_INCREMENT,
    `cpuusage`        FLOAT     DEFAULT NULL,
    `ramusagepercent` FLOAT     DEFAULT NULL,
    `bellnumber`      INT       DEFAULT NULL COMMENT 'unacknowledged alerts at this moment',
    `LastUpdate`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    KEY `idx_chart_alerts` (`bellnumber`, `LastUpdate`),
    KEY `idx_chart_server_load` (`cpuusage`, `LastUpdate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Application settings, currently just the alert destination address.
--
-- This replaces a text file inside the web root that an unauthenticated
-- endpoint wrote and the monitoring scripts read.
CREATE TABLE IF NOT EXISTS `Settings` (
    `name`  VARCHAR(64)  NOT NULL,
    `value` VARCHAR(255) NOT NULL DEFAULT '',

    PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `Settings` (`name`, `value`) VALUES ('alert_email', '');


-- ===========================================================================
-- User_Information: accounts and login rate limiting
-- ===========================================================================

CREATE DATABASE IF NOT EXISTS `User_Information`
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `User_Information`;


-- Operator accounts.
--
-- `username` holds a SHA-512 digest of the name rather than the name itself.
-- That is how the original installation was written and is kept so existing
-- accounts keep working.
--
-- `password` holds a password_hash() value. Accounts created before this
-- reorganisation hold a 128-character SHA-512 digest instead; those are
-- accepted once more and replaced with a modern hash at the next sign-in.
CREATE TABLE IF NOT EXISTS `accounts` (
    `id`         INT NOT NULL AUTO_INCREMENT,
    `username`   VARCHAR(150) NOT NULL COMMENT 'SHA-512 of the account name',
    `password`   VARCHAR(255) NOT NULL COMMENT 'password_hash() value',
    `firstLogin` TINYINT(1)   NOT NULL DEFAULT 1
                              COMMENT '1 = initial password, must be changed; 2 = changed',

    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_accounts_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Failed login attempts, for the per-address rate limit.
CREATE TABLE IF NOT EXISTS `ip` (
    `id`        INT NOT NULL AUTO_INCREMENT,
    `address`   VARCHAR(45) NOT NULL COMMENT 'wide enough for IPv6',
    `timestamp` TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    -- The limit counts recent rows for one address on every login attempt.
    KEY `idx_ip_address_time` (`address`, `timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
