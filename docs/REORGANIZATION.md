# Reorganisation, 2026

The project was written in 2020–2021 and left untouched afterwards. It worked,
but it had grown the way code does when it is written page by page under
deadline: 33 files each carrying the database password, seven files named
`Devices.php` through `Devices7.php` forming one form, and application code
living inside the example folder of a downloaded theme.

This document records what moved where, what was fixed, and what deliberately
did not change.

The pre-reorganisation code is not in this repository's history. It contained a
working account's password hash, a personal email address and real device
addresses, none of which belong in a published repository; it is kept in a
private archive instead.

---

## Where everything went

### Monitoring engine

| Was | Is | Note |
|---|---|---|
| `projectsnmpbash/snmp.sh` | `monitor/poll-devices.sh` | |
| `projectsnmpbash/App.sh` | `monitor/check-device.sh` | |
| `projectsnmpbash/serverinfo.sh` | `monitor/collect-server-stats.sh` | now loops internally |
| `projectsnmpbash/bellchart.sh` | `monitor/sync-alert-chart.sh` | now loops internally |
| `projectsnmpbash/validation.sh` | `monitor/lib/validation.sh` | regex constants became functions |
| `projectsnmpbash/checkrunning.sh` | `monitor/watchdog.sh` | body was entirely commented out |
| `projectsnmpbash/looprun{,2,3,4}.sh` | `monitor/run-service.sh` | four files, one job |
| `projectsnmpbash/Deletemysqlrows{,1,2}.sh` | `monitor/prune-database.sh` | `1` folded into the stats collector |
| `examples/Devices.sh` | `monitor/discover-interfaces.sh` | |
| `examples/Devices3.sh` | `monitor/read-signal-strength.sh` | |
| `examples/Devices2.sh`, `deletephp.sh`, `updatephp.sh`, `frontprojectsnmp/{insert,delete,updatephp}.sh` | *(removed)* | replaced by prepared statements |
| `cronfile.txt` | `config/crontab.example` | |
| — | `monitor/lib/common.sh` | new: config, database, logging |
| — | `monitor/lib/notify.sh` | new: alert delivery |
| — | `monitor/systemd/*.service` | new |

### Web interface

| Was | Is |
|---|---|
| `frontprojectsnmp/index.php` | `web/public/index.php` (form and handler together) |
| `frontprojectsnmp/authenticate.php` | merged into `web/public/index.php` |
| `frontprojectsnmp/reset-password.php` | `web/public/change-password.php` |
| `frontprojectsnmp/resetpass.php` | merged into `web/public/change-password.php` |
| `frontprojectsnmp/logout.php` | `web/public/logout.php` |
| `examples/dashboard.php` | `web/public/dashboard.php` |
| `examples/map.php` | `web/public/devices.php` |
| `examples/icons.php` | `web/public/settings.php` |
| `examples/Devices.php` + `Devices2.php` | `web/public/device-new.php` |
| `examples/Devices3.php` + `Devices4.php` + `Devices5.php` | `web/public/device-interfaces.php` |
| `examples/Devices6.php` + `Devices7.php` | `web/public/device-signal.php` |
| `examples/searchbox.php` + `Timesearchbox.php` | `web/app/views/search-history.php` |
| `examples/chartsearchbox.php` | `web/app/views/search-charts.php` |
| `examples/Bellnumrows.php` | `web/public/api/alert-count.php` |
| `examples/bellupdate.php` | `web/public/api/alerts-acknowledge.php` |
| `examples/checkboxbelltable/action.php` | `web/public/api/alerts-delete.php` |
| `examples/checkboxdevices/delete.php` | `web/public/api/devices-delete.php` |
| `examples/setmail.php` | merged into `web/public/settings.php` |
| `assets/demo/data/data.php` | `web/public/api/cpu-usage.php` |
| `assets/demo/data/data2.php` | `web/public/api/ram-usage.php` |
| `assets/demo/demo.php` | `web/public/assets/js/dashboard-charts.js` |
| `examples/checkboxbelltable/dbconnect.php` | *(removed)* — `web/app/database.php` |
| `black-dashboard-master/assets/` | `web/public/assets/` |
| `black-dashboard-master/assets/scss/`, `package.json`, `gulpfile.js` | `web/theme/` |
| `examples/email.txt`, `projectsnmpbash/.@gmail.com` | *(removed)* |

New shared layer, none of which existed before: `web/app/bootstrap.php`,
`database.php`, `auth.php`, `csrf.php`, `validation.php`, `series.php`,
`monitor.php`, and `web/app/views/` for the layout and the wizard shell.

### Database

The two `mysqldump` files in `database/` were backups of a live server. They
held production device data, real alert history, and the SHA-512 hashes of a
working account's username and password. Each began with `DROP TABLE`, so
running one to "set the database up" would have destroyed an existing install.

They are replaced by `schema.sql` (DDL only), `sample-data.sql` (invented rows
in the RFC 5737 documentation range) and `migrations/001-reorganisation.sql`.

---

## What was fixed

### Security

**An unauthenticated path to running commands as root.** `setmail.php` had no
login check and wrote whatever it was posted into `email.txt`. `snmp.sh` read
that file and interpolated it, unquoted, into a `mailx` command and a
`telegram-cli` command. `snmp.sh` ran from root's crontab. One HTTP POST from
anyone who could reach the page was enough to run a command as root. The address
is now a database row, written by a page that requires a login and read through
a bound parameter.

**The database password in 33 files**, 53 times, including 35 times as
`-p<password>` on a `mysql` command line where `ps` showed it to every user on the
machine. It is in `config/snmp-monitor.conf` once. Bash reaches the database
through a mode-0600 option file; PHP reads the same config.

**Twelve pages and endpoints had no login check.** Among them the one that
deleted devices, the one that deleted alerts, and the one that set the alert
address. `web/public/api/devices-delete.php` — eleven lines, in a subdirectory —
took a POSTed id and concatenated it into a `DELETE`, with no authentication.
Anyone who found the URL could empty the schema.

**SQL injection.** Beyond the above: `REMOTE_ADDR` concatenated into the
rate-limit query; `$_SESSION["IP"]` and form values concatenated into `UPDATE`s;
two search pages that called `PDO::prepare()` on a string they had already
interpolated the search term into, so the prepared statement carried no
parameters and provided nothing. Every query is now a bound prepared statement.
In Bash, every value goes through `sql_quote`.

**Passwords stored as unsalted SHA-512.** Now `password_hash()`. Existing
hashes are recognised, accepted once more, and replaced at the next sign-in, so
nobody has to reset anything.

**No CSRF protection on most forms.** The login form had a token; nothing else
did. Every state-changing request now carries and verifies one.

**Unquoted shell variables throughout the monitoring scripts.** A device name
or interface name containing shell punctuation was interpreted as part of the
command. Everything is quoted.

**A third-party analytics agent** (`cdn.trackjs.com`, with the theme author's
token) loaded on the dashboard, left over from the theme demo. Removed, along
with a Google Maps script tag whose API key was still the literal string
`YOUR_KEY_HERE`.

### Bugs

**`session_unset($_SESSION["IP"])`**, in two of the wizard steps. That function
takes no arguments and wipes the whole session. It ran while rendering step 3,
so the operator was logged out mid-wizard and the final `UPDATE` matched on an
empty address — the signal threshold was never saved. Every device added through
the wizard was missing its threshold.

**`bellupdate.php`** ran `$sql = shell_exec("./updatephp.sh")` and then
`$con->query($sql)`. The script did the UPDATE itself and printed nothing, so
`$sql` was empty, `query('')` returned `false`, and `->num_rows` on `false` was
fatal. It appeared to work because the script had already done the job.

**`bind_param('s', hash('sha512', $_POST['username']))`** — `bind_param` takes
its arguments by reference, and a function call result cannot be passed by
reference.

**`$conn->close()` on a connection named `$con`** in `Devices5.php`.

**Validation that could never run.** `[[ $x =~ '^[0-9]+$' ]]` — quoting the
right-hand side of `=~` makes Bash match it literally, so several checks in
`App.sh` were dead code.

**Concurrency limiting that never limited anything.** `snmp.sh` meant to `wait`
after every ten devices, but used `i` as both the batch counter and an inner
loop variable, so the counter was overwritten before it was tested. Every device
forked immediately.

**~30 duplicate history rows an hour.** `App.sh` wrote a history row whenever
`date +%T` contained `:00:`, which is true for the whole minute at the top of
each hour — about 30 times at a two-second poll interval. It is now once per
device per `HISTORY_INTERVAL_SECONDS`.

**Interface lookups that worked by accident.** The port-speed check paired
interface names with speeds by piping arrays through `paste` and relying on
unquoted expansion to re-split the result. Adding a pair of quotes anywhere
would have broken it. Names and speeds are now matched by array index, and the
real `ifIndex` is read from the OID rather than inferred.

**Device discovery targeted the wrong device.** `Devices.sh` and `Devices4.php`
both looked up "the most recently inserted row" globally instead of the device
being added, so two operators adding devices at the same time overwrote each
other.

**Broken operator precedence in the chart search.** `WHERE IP = ? OR Identity =
? AND PortSpeed IS NOT NULL` binds as `IP = ? OR (Identity = ? AND ...)`, so
searching by address returned rows with no reading in them.

**The watchdog did nothing.** `checkrunning.sh` had every line commented out
while remaining scheduled in cron every ten minutes. For the life of the
project, if the poller died, monitoring stopped silently.

**The rate limit was off by one** and counted successful logins as attempts: the
attempt was recorded before the count was taken. Only failures are recorded now,
and a success clears the address.

**`header('Location: …')` without `exit`**, in several places, sometimes
followed by a second redirect that cancelled the first.

### Structure

- **~400 lines of navigation markup** were copied into each of three pages.
  One `layout.php` now.
- **`chartsearchbox.php` was 804 lines**: 28 near-identical queries feeding
  variables named `$data1` to `$data28`, echoed one at a time into a chart
  config. It is now a loop over two calls to `device_metric_series()`.
- **`Devices4.php` was 1440 lines**, 1320 of them an inline stylesheet.
  `Devices6.php` was 926, with 835 of stylesheet. Both extracted to CSS files.
- **A ~200-line password script** was pasted into two pages; it is
  `assets/js/password-field.js`.
- **`assets/demo/demo.php` was a JavaScript file with four database queries
  spliced into the top of it**, served to the browser through a `<script src>`
  pointing at a `.php` URL. It is `assets/js/dashboard-charts.js`, a static
  file; the data reaches it as JSON. Trimming the theme demo functions nothing
  called — including a Google Maps initialiser for a map that was never on any
  page, loaded with the literal API key `YOUR_KEY_HERE` — took it from 943
  lines to 471.
- **Validation rules were copy-pasted across six pages** and had drifted — one
  copy of the "no special characters" rule omitted the hyphen its twin
  included. They are defined once in `web/app/validation.php`.
- **Escaping happened at input**, stacking `strip_tags()`, `htmlspecialchars()`
  and `htmlentities()` on the way into the database, which mangled stored values
  and still missed places where they were echoed. It happens at output now.
- **No indexes** beyond primary keys, so every history search was a full scan.
- **The page stylesheets position everything absolutely, by element id.** That
  makes markup and stylesheet a matched pair: rename an id in one and the page
  falls apart. Where a page was rebuilt, the ids in both were renamed together
  to something meaningful — `#checkbox`/`#checkbox2` to `#brandMikrotik`/
  `#brandMimosa`, `#inp1`/`#inp2`/`#inp3` to `#fieldIp`/`#fieldSnmpVersion`/
  `#fieldSnmpCommunity`, `#input1`/`#input2`/`#input3` to
  `#fieldCurrentPassword`/`#fieldNewPassword`/`#fieldConfirmPassword`.

---

## Behaviour that changed on purpose

Nothing above alters what the system does. These do:

1. **Telegram alerts are gone**, as requested. Email is the only channel.
2. **The alert address moved from `email.txt` to the database.** After
   migrating, re-enter it on the Set Mail page — the file is not read any more.
3. **Alert emails for invalid device data are rate limited** to one per device
   per hour. The old code mailed on every pass: 1800 identical messages an hour
   for one bad row.
4. **The alert badge polls every 10 seconds instead of every second.**
5. **Chart axes are the right way round.** The device charts used the readings
   as x-axis labels and put the timestamps in the tooltip, so a port speed chart
   read `100, 100, 100, 100` along the bottom with no indication of when. Time
   is on the x-axis now.
6. **The CSRF token lasts as long as the session** instead of two minutes. The
   old expiry broke any form left open, and a second browser tab immediately.
7. **Paste is no longer blocked in password fields.** The old code cancelled
   `cut copy paste` on every input, which stops password managers and pushes
   people towards passwords short enough to retype.
8. **Deleting a device also deletes its history and alerts**, in a transaction.
   They used to be orphaned.
9. **The alert chart is pruned by age (30 days)** rather than wiped wholesale on
   the 2nd of each month.
10. **Sample data uses documentation-range addresses.** The old dumps carried
    real device addresses, so loading one to set up a database started the
    poller against somebody's actual equipment.
11. **Searches are GET requests instead of POST.** A search changes nothing, so
    it needs no CSRF token, its results can be linked to, and reloading the page
    no longer raises a "resend form data" prompt. The original posted its
    searches and tried to suppress that prompt with `history.replaceState()`,
    which rewrites the address bar but does not stop the browser re-posting.
12. **The settings page is an ordinary card** in the dashboard chrome rather
    than a single floating input. Its old stylesheet is deleted: it styled bare
    `form`, `input`, `label` and `*`, so loading it now would have restyled
    every input on the page including the shared alert menu's checkboxes.

---

## What deliberately did not change

- **Account names are still stored as a SHA-512 digest.** Odd, but changing it
  would lock existing operators out of their own installation.
- **The 8–15 character password policy** is kept so existing passwords stay
  valid. It is listed under "known rough edges" in the README.
- **The `Devices` table still does double duty** as device registry and wizard
  scratch space. Splitting it needs a data migration.
- **Interface names and speeds are still comma-separated strings** matched by
  position, because that is what the poller reads and the stored data is in that
  shape.
- **The visual design is unchanged.** The theme, the layout, the colours and the
  animations are all as they were.
