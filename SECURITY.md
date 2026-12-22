# Security Policy

## Scope & Hardening

`SNMP Radio Monitor` is engineered for internal/private NOC networks and includes:
- Strict `DocumentRoot` isolation (`web/public/` only; `config/`, `monitor/`, and `database/` stay outside the web root).
- Parameterized PDO queries (`PDO::ATTR_EMULATE_PREPARES => false`) and shell `sql_quote()` escaping across every database operation.
- Per-session CSRF tokens (`hash_equals`), `HttpOnly` + `SameSite=Lax` + `Secure` (over HTTPS) cookies, and per-IP login rate limiting.
- `password_hash()` storage (bcrypt/Argon2) with automatic legacy hash migration and 8–128 character password support.
- Zero external CDN dependencies (safe for air-gapped LAN NOC deployments).
- `0640` config permissions and `0600` MySQL client option files (credentials never appear in process arguments).

## Reporting a Vulnerability

If you discover a security issue, please contact the author directly via GitHub (`@SorooshGholami`) rather than opening a public issue with exploit details.
