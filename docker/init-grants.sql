GRANT SELECT, INSERT, UPDATE, DELETE ON `Device_Information`.* TO 'snmpmonitor'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON `User_Information`.*   TO 'snmpmonitor'@'%';
FLUSH PRIVILEGES;
