# Changelog

## 2.0.0 — 2026

A full reorganisation of the 2021 codebase. Everything it did, it still does;
almost nothing is in the same file.

Full detail, including where every original file went, is in
[docs/REORGANIZATION.md](docs/REORGANIZATION.md).

### Security

- Closed an unauthenticated path to running commands as root: an endpoint with
  no login check wrote to a file that a root cron job read and interpolated,
  unquoted, into a shell command.
- Moved the database password out of 33 files and off every `mysql` command
  line, where `ps` exposed it to every user on the host, into one 0640
  configuration file.
- Added login checks to twelve pages and endpoints that had none, among them
  the ones that deleted devices, deleted alerts and set the alert address.
- Replaced every concatenated query with a bound prepared statement.
- Moved passwords from unsalted SHA-512 to `password_hash()`, with existing
  hashes upgraded automatically at next sign-in.
- Added CSRF verification to every state-changing request.
- Quoted every shell expansion in the monitoring scripts.
- Removed a third-party analytics agent left over from the theme demo.
- Removed Telegram alert delivery entirely.

### Fixed

- The add-device wizard called `session_unset()` with an argument, wiping the
  whole session mid-flow: the operator was logged out and the signal threshold
  was silently never saved.
- Alert acknowledgement executed a shell script's empty output as SQL and then
  called `->num_rows` on the resulting `false`.
- Interface discovery targeted the most recently inserted row globally rather
  than the device being added, so concurrent operators overwrote each other.
- Discarding wizard candidate rows deleted them for every device, not just the
  one being configured, because of unparenthesised `AND`/`OR`.
- Chart search returned rows with no readings when searching by address, from
  the same precedence mistake.
- Validation in the device checker could never match: the regex was quoted, so
  Bash compared it literally.
- Concurrency limiting never limited anything: the batch counter was reused as
  a loop variable and overwritten before it was tested.
- History rows were written about thirty times an hour instead of once.
- The watchdog had its entire body commented out while remaining scheduled, so
  a dead poller was never restarted and nothing said so.
- Login rate limiting was off by one and counted successful logins.
- `bind_param()` was passed a function result, which cannot be passed by
  reference.
- Several redirects continued executing, one of them issuing a second redirect
  that cancelled the first.

### Changed

- Alerts about invalid device data are rate limited to one per device per hour;
  previously one bad row generated 1800 emails an hour.
- Searches are GET rather than POST, so reloading no longer prompts to resend.
- Device charts put time on the x-axis instead of using the readings as labels.
- The CSRF token lasts as long as the session instead of two minutes.
- Paste is no longer blocked in password fields.
- Deleting a device also deletes its history and alerts, in a transaction.
- The alert chart is pruned by age instead of being wiped monthly.
- The alert badge polls every 10 seconds instead of every second.
- The alert email address moved from a file in the web root to the database.

### Structure

- Application code moved out of the vendor theme's `examples/` folder.
- `Devices.php` through `Devices7.php` became three named pages.
- One shared layout replaced ~400 lines of navigation markup copied per page.
- The chart search dropped from 804 lines and 28 hand-written queries to one
  function.
- Two 1400-line pages had their inline stylesheets extracted.
- Four `looprun` wrappers became one service runner; three delete scripts
  became one retention job.
- The production database dumps — which carried real device data and a real
  account's password hash — were replaced with a schema, sample data and a
  migration.
- Added a command-line tool for creating accounts; there had been no way to
  make one.
- Added indexes; the tables had none beyond their primary keys.

## 1.0.0 — 2021

Original release.
