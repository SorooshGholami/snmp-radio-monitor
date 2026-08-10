# Security

## Reporting a vulnerability

Please do not open a public issue for a security problem.

Report it privately through GitHub's **Security → Report a vulnerability**
form on this repository, or to the address on the repository owner's profile.
Include what you found, how to reproduce it, and what an attacker could do
with it. You will get an acknowledgement within a few days.

## Before you deploy

This project reads SNMP from network equipment and stores credentials for it.
Get these right or the rest does not matter:

- **Never expose the interface to the public internet.** Put it behind a VPN
  or restrict it by source address. It is a single-account admin panel for
  your network equipment.
- **Serve it over HTTPS.** Session cookies are marked `Secure` only when the
  connection is encrypted; over plain HTTP a login is readable on the wire.
- **Point the document root at `web/public`, never at the project root.**
  Everything outside that directory — the configuration file with the database
  password, the monitoring scripts, the schema — is meant to be unreachable
  over HTTP. The `.htaccess` files are a safety net for a misconfiguration,
  not the primary defence.
- **Use a dedicated database account**, not `root`. The exact `GRANT`
  statements are in the README.
- **Keep `config/snmp-monitor.conf` at mode 640**, owned by a group containing
  only the web server user and the monitoring user. It holds the database
  password in clear text, as it must, because a shell script has to read it.
- **SNMP v1 and v2c send the community string in clear text.** Treat a
  community string as a password that is being broadcast, and keep SNMP
  traffic on a management network.

## What the application does for itself

- All SQL is prepared statements with bound parameters.
- Every page and endpoint requires a session; requests from JavaScript get a
  401 rather than the HTML of the login page.
- Every state-changing request carries and verifies a CSRF token.
- Passwords are stored with `password_hash()`. Accounts created before 2026
  hold an unsalted SHA-512 digest; that is accepted once more and replaced
  automatically at the next sign-in.
- Failed logins are rate limited per source address.
- Session cookies are `HttpOnly`, `SameSite=Lax`, and `Secure` under HTTPS.
  The session id is regenerated on login.
- Values reaching a shell command are escaped, and only two named scripts can
  be invoked from the web interface.
- Errors are logged, never rendered, so a stack trace cannot leak paths or
  credentials to a visitor.

## Known limitations

- **One account class.** There are no roles; anyone who can sign in can do
  everything, including deleting devices.
- **No audit log.** There is no record of who changed what.
- **No brute-force protection on the change-password form**, only on login.
- **The alert email address is not verified.** Anyone signed in can redirect
  alerts to any address.
