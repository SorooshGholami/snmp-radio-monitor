# SNMP Monitor

![licence](https://img.shields.io/badge/licence-proprietary-red)
![php](https://img.shields.io/badge/php-8.1%2B-777bb4)
![database](https://img.shields.io/badge/database-MariaDB%2010.3%2B-003545)
![platform](https://img.shields.io/badge/platform-linux-lightgrey)

A small network monitoring system for Mikrotik and Mimosa radios. Bash scripts
poll each device over SNMP, record what they find in MariaDB, and email an alert
when a reading disagrees with what was configured for that device. A PHP web
interface shows the history, the current alerts, and the monitoring server's own
load.

Originally built in 2020–2021; reorganised in 2026. See
[docs/REORGANIZATION.md](docs/REORGANIZATION.md) for what changed and why.

> **Have a look first:** open [`demo.html`](demo.html) in a browser. One file,
> no dependencies, nothing to install. Invented data and no backend, but the
> OIDs, the order of the checks and the intervals are the real ones.

---

## What it watches

For every configured device, on each polling pass:

| Check | Raised when |
|---|---|
| **Reachability** | the device does not answer a ping |
| **Port speed** | an interface negotiates a speed other than the one recorded for it |
| **Signal strength** | the radio's signal is weaker than its threshold |

Readings are also written to a history table once an hour per device, which is
what the search and the per-device charts are drawn from.

Alerts are delivered by email. They also appear in the bell menu in the web
interface, where they can be acknowledged and deleted.

---

## Layout

```
.
├── demo.html                   Static preview of the interface, opens locally
│
├── config/                     Configuration; the one place credentials live
│   ├── snmp-monitor.conf.example
│   └── crontab.example
│
├── database/
│   ├── schema.sql              Fresh install
│   ├── sample-data.sql         Optional demo rows
│   └── migrations/             Upgrades for an existing database
│
├── monitor/                    The polling engine (Bash)
│   ├── lib/                    Shared: config, database, validation, alerting
│   ├── poll-devices.sh         Main loop: reads the device table, checks each
│   ├── check-device.sh         One device: ping, port speed, signal
│   ├── collect-server-stats.sh Server CPU and RAM samples
│   ├── sync-alert-chart.sh     Keeps the dashboard alert chart current
│   ├── discover-interfaces.sh  Called by the web interface while adding a device
│   ├── read-signal-strength.sh Called by the web interface while adding a device
│   ├── prune-database.sh       Retention (cron)
│   ├── watchdog.sh             Restarts a stopped service (cron)
│   ├── run-service.sh          start / stop / status, for hosts without systemd
│   └── systemd/                Unit files, preferred where available
│
├── tools/
│   └── create-account.php      Creates and resets operator accounts
│
└── web/
    ├── app/                    Shared PHP: config, database, auth, views
    ├── public/                 The document root — nothing else is served
    │   ├── api/                JSON endpoints used by the pages
    │   └── assets/             Compiled CSS, JS, images, fonts
    └── theme/                  Theme SCSS sources and build files
```

The two halves meet in exactly two places: the database, and the two SNMP
scripts under `monitor/` that the add-device wizard runs.

---

## Requirements

| | |
|---|---|
| OS | Linux (developed against Debian/Ubuntu) |
| Database | MariaDB 10.3+ or MySQL 5.7+ |
| PHP | 8.1 or newer, with `pdo_mysql` |
| Web server | Apache or nginx with PHP-FPM |
| SNMP | `snmp` package, for `snmpwalk` |
| Stats | `sysstat` package, for `mpstat` |
| Mail | a working `mailx` and a local MTA |

```bash
sudo apt install mariadb-server php-fpm php-mysql snmp sysstat mailutils
```

PHP 8.1 is a real requirement, not a preference: the code uses `str_contains()`
(8.0) and the `never` return type (8.1). Debian 12 and Ubuntu 22.04 ship a new
enough version; Debian 11 does not.

---

## Installation

### 1. Put the project somewhere outside the web root

```bash
sudo git clone <your-remote> /opt/snmp-monitor
```

Any path works — the scripts locate themselves — but `/opt/snmp-monitor` is what
the example unit files and crontab use.

### 2. Create the database

```bash
sudo mysql < /opt/snmp-monitor/database/schema.sql
```

Upgrading an existing installation instead? Back up first, then run the
migration:

```bash
mysqldump -u root -p --databases Device_Information User_Information > backup.sql
sudo mysql < /opt/snmp-monitor/database/migrations/001-reorganisation.sql
```

### 3. Create a database user

Do not reuse `root`. This account needs only the two schemas:

```sql
CREATE USER 'snmpmonitor'@'localhost' IDENTIFIED BY 'a-long-random-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON `Device_Information`.* TO 'snmpmonitor'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `User_Information`.*   TO 'snmpmonitor'@'localhost';
FLUSH PRIVILEGES;
```

### 4. Configure

```bash
cd /opt/snmp-monitor
cp config/snmp-monitor.conf.example config/snmp-monitor.conf
$EDITOR config/snmp-monitor.conf
```

At minimum set `DB_PASSWORD`. Every option is documented in the file itself.
There is no install path to configure — the scripts and the PHP both locate the
project from their own position on disk.

Then lock it down. It holds the database password and is read by both the web
server and the monitoring user:

```bash
sudo groupadd snmpmonitor
sudo useradd -r -g snmpmonitor -d /opt/snmp-monitor -s /usr/sbin/nologin snmpmonitor
sudo usermod -a -G snmpmonitor www-data

sudo chown root:snmpmonitor config/snmp-monitor.conf
sudo chmod 640 config/snmp-monitor.conf

sudo chown -R snmpmonitor:snmpmonitor var/
sudo chmod 750 var/
```

`www-data` also needs to execute the two SNMP helper scripts:

```bash
sudo chmod 750 monitor/*.sh
sudo chown root:snmpmonitor monitor/*.sh
```

### 5. Create an account

```bash
sudo -u www-data php tools/create-account.php your_name
```

The username must be 8–15 characters, letters, digits, `@` and `_` only, and
must contain at least one `@` or `_`. The password is prompted for, not passed
as an argument. Run the same command again later to reset a password.

### 6. Point a virtual host at `web/public`

Apache:

```apache
<VirtualHost *:443>
    ServerName monitor.example.com
    DocumentRoot /opt/snmp-monitor/web/public

    <Directory /opt/snmp-monitor/web/public>
        AllowOverride All
        Require all granted
    </Directory>

    SSLEngine on
    SSLCertificateFile    /etc/ssl/certs/monitor.crt
    SSLCertificateKeyFile /etc/ssl/private/monitor.key
</VirtualHost>
```

nginx:

```nginx
server {
    listen 443 ssl;
    server_name monitor.example.com;
    root /opt/snmp-monitor/web/public;
    index index.php;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }
}
```

`DocumentRoot` must be `web/public`, not the project root. Everything outside
that directory — the configuration file, the monitoring scripts, the schema —
is meant to be unreachable over HTTP.

Serve it over HTTPS. Session cookies are marked `Secure` when the connection is
encrypted; over plain HTTP the login is readable on the wire.

### 7. Start the monitoring services

With systemd:

```bash
sudo cp monitor/systemd/*.service /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable --now snmp-monitor-poll-devices \
                            snmp-monitor-collect-server-stats \
                            snmp-monitor-sync-alert-chart
```

Without systemd:

```bash
sudo -u snmpmonitor monitor/run-service.sh start all
sudo -u snmpmonitor monitor/run-service.sh status
```

### 8. Schedule the periodic jobs

```bash
sudo crontab -u snmpmonitor config/crontab.example
```

That covers retention, and — if you are not using systemd — the watchdog and
starting the services at boot. Edit the paths in the file if the project is not
at `/opt/snmp-monitor`.

### 9. Set the alert address

Sign in, open **Set Mail**, and enter the address alerts should go to. Until one
is set, alerts are logged and discarded rather than sent.

---

## Using it

| Page | What it does |
|---|---|
| **Dashboard** | Alert count over time, and the monitoring server's CPU and RAM. The two magnifier icons search device history and per-device charts. The bell lists open alerts. |
| **Devices** | Everything being monitored. Filter, delete, or start the add-device wizard. |
| **Set Mail** | The address alerts are sent to. |

### Adding a device

Three steps:

1. **Device** — brand, IP address, SNMP version and community.
2. **Port speed** — the interfaces the device reports; tick the ones to watch
   and give each an expected speed in Mb.
3. **Signal strength** — the current reading is shown; enter the threshold to
   alert on.

The device starts being polled as soon as the third step is saved.

Signal strength is stored without its minus sign, so **a larger number means a
weaker signal**. A threshold of 75 alerts when the reading rises above 75, i.e.
when the signal drops below −75 dBm.

---

## Configuration reference

Everything lives in `config/snmp-monitor.conf`, read by both the PHP and the
Bash sides. The file is deliberately restricted to `KEY="value"` lines so Bash
can `source` it directly.

| Setting | Default | Notes |
|---|---|---|
| `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD` | | Database connection |
| `DB_DEVICE_SCHEMA`, `DB_USER_SCHEMA` | | The two schema names |
| `RUNTIME_DIR` | `<project>/var` | PID files and service logs |
| `WEB_BASE_PATH` | `/` | URL path the interface is served under |
| `SESSION_TIMEOUT_SECONDS` | `1800` | Idle timeout before sign-out |
| `LOGIN_MAX_ATTEMPTS` | `3` | Failed logins allowed per address |
| `LOGIN_ATTEMPT_WINDOW_MINUTES` | `5` | Over this window |
| `POLL_INTERVAL_SECONDS` | `2` | Between polling passes |
| `MAX_PARALLEL_CHECKS` | `10` | Concurrent device checks |
| `SERVER_STATS_INTERVAL_SECONDS` | `2` | Between CPU/RAM samples |
| `HISTORY_INTERVAL_SECONDS` | `3600` | Between history rows per device |
| `SNMP_TIMEOUT_SECONDS` | `5` | Per snmpwalk call |
| `ALERT_EMAIL_ENABLED` | `yes` | Set to `no` to silence alerts while testing |
| `RETENTION_INFORMATION_DAYS` | `7` | History age limit |
| `RETENTION_LOGIN_ATTEMPTS_MONTHS` | `6` | Failed-login records age limit |
| `RETENTION_ALERT_CHART_DAYS` | `30` | Alert chart age limit |
| `RETENTION_CHART_SAMPLES` | `14` | CPU/RAM samples kept, a rolling window |

A two second poll interval means every device is contacted 30 times a minute.
That is fine for a handful of radios and much less fine for a hundred; raise
`POLL_INTERVAL_SECONDS` as the device list grows.

---

## Operating

```bash
# What is running
monitor/run-service.sh status

# Restart everything
monitor/run-service.sh restart all

# Follow a service
tail -f var/poll-devices.log            # or: journalctl -fu snmp-monitor-poll-devices

# Check one device by hand
monitor/check-device.sh 192.0.2.10 Mikrotik ether1 1000 75 2c public
```

Running a script by hand prints its log to the terminal, which is the quickest
way to see why a device is not being polled.

---

## Troubleshooting

**"cannot read configuration file"**
`config/snmp-monitor.conf` does not exist or the user cannot read it. Copy it
from the `.example` and check that the user running the script is in the
`snmpmonitor` group.

**The web interface says "Server configuration error"**
Same cause, from the web server's side. `www-data` must be able to read the
config file — confirm it is in the `snmpmonitor` group and that the group
membership has taken effect (restart PHP-FPM).

**A device is never polled**
Only devices that completed all three wizard steps are polled; a half-finished
one has no `ChoiceIfName` and is skipped. Check the log — validation failures
are reported on every pass. Then try it by hand:

```bash
snmpwalk -v 2c -c public 192.0.2.10 .1.3.6.1.2.1.1.5.0
```

**No interfaces appear in step 2**
The device did not answer. Usually the community string or the SNMP version;
sometimes a firewall in front of UDP 161. The page prints the script's own
output when discovery fails.

**No alert emails**
Check in order: an address is set on the Set Mail page; `ALERT_EMAIL_ENABLED`
is `yes`; `mailx` works (`echo test | mailx -s test you@example.com`); the local
MTA is running and its mail is not being filtered.

**Charts are empty**
`collect-server-stats.sh` needs `mpstat` from the `sysstat` package. The alert
chart stays empty until there has been at least one alert.

**"bad interpreter: /bin/bash^M"**
A script was checked out with Windows line endings. `.gitattributes` forces LF;
re-clone, or run `dos2unix monitor/*.sh monitor/lib/*.sh`.

---

## Notes for whoever works on this next

**Where things go.** Shared PHP in `web/app/`, pages in `web/public/`, JSON
endpoints in `web/public/api/`. Nothing outside `web/public` is served. Every
page starts with `require_once __DIR__ . '/../app/bootstrap.php';` followed by
`require_login()`.

**Queries.** Use `db_query()`, `db_all()`, `db_row()`, `db_value()` from
`web/app/database.php`, always with bound parameters. In Bash, `db_device` and
friends from `monitor/lib/common.sh`, with every value passed through
`sql_quote`.

**Escaping.** Output through `e()`. Do not filter input on the way in — it
corrupts what gets stored and misses whatever you forget.

**Forms.** Any form that changes something carries `csrf_field()` and its
handler calls `csrf_verify()`.

**Adding a device brand.** The OIDs are at the top of
`monitor/check-device.sh`, and `SUPPORTED_BRANDS` is at the top of
`web/public/device-new.php`. Those two lists are the whole of it.

**The theme.** Creative Tim's Black Dashboard, MIT licensed — see
`web/theme/LICENSE.md`. The compiled CSS is in `web/public/assets/css/`; the
SCSS sources and gulpfile are in `web/theme/` if it needs rebuilding.

### Known rough edges

Honest list of things that work but would be the next thing to fix:

- **The `Devices` table does double duty.** Configured devices and the interface
  candidates written during the wizard share it, distinguished by which columns
  are NULL. Two tables would be clearer; it needs a data migration.
- **Interface names and speeds are comma-separated strings**, matched by
  position, rather than rows in a child table.
- **`Chart` holds two unrelated series** in one table, which is why every query
  against it filters on `IS NOT NULL`.
- **Account names are stored as a SHA-512 digest.** Kept because changing it
  would lock existing operators out. It is not a security measure worth
  preserving deliberately.
- **The password policy caps length at 15 characters**, which is backwards —
  length is the most useful property a password has. Relaxing it means updating
  `validate_password()` and the `pattern` attributes on both password forms.
- **Polling is a fixed-interval loop, not a scheduler.** Every device is checked
  at the same rate; there is no per-device interval and no backoff for a device
  that is down.

---

## Licence

**Proprietary. All rights reserved.** See [LICENSE](LICENSE).

No permission is granted to use, run, copy, modify or redistribute this
software. Being able to read this repository is not permission to use it. To
ask for permission, open an issue.

The repository bundles third-party components — the Black Dashboard theme,
Bootstrap, jQuery, Chart.js and others — which are MIT licensed and are **not**
covered by the above. They are listed with their origins and licences in
[THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md). Those notices must be kept.

## Related documents

| | |
|---|---|
| [CHANGELOG.md](CHANGELOG.md) | What changed, by release |
| [docs/REORGANIZATION.md](docs/REORGANIZATION.md) | Where every original file went, and why |
| [SECURITY.md](SECURITY.md) | Reporting a vulnerability, and deployment hardening |
| [CONTRIBUTING.md](CONTRIBUTING.md) | House rules, if you have been granted access |
| [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md) | Bundled components and their licences |
