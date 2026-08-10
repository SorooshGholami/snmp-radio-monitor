# Contributing

This is proprietary software. See [LICENSE](LICENSE).

**Pull requests are not accepted** unless agreed with the repository owner in
advance. A PR opened without that agreement will be closed unread, because
merging it would raise questions about who owns the result.

If you want to propose a change, open an issue describing it first.

Security problems go through [SECURITY.md](SECURITY.md), not the issue
tracker.

---

## If you have been granted access

House rules, so the codebase stays the way the 2026 reorganisation left it.

**Where things go**

| | |
|---|---|
| Shared PHP | `web/app/` |
| Pages | `web/public/` |
| JSON endpoints | `web/public/api/` |
| Monitoring scripts | `monitor/` |
| Shared shell code | `monitor/lib/` |

Nothing outside `web/public` is served.

**Every page starts the same way**

```php
require_once __DIR__ . '/../app/bootstrap.php';
require_login();
```

**Database access**

Use `db_query()`, `db_all()`, `db_row()`, `db_value()` from
`web/app/database.php`, always with bound parameters. In shell scripts, use
`db_device` and friends from `monitor/lib/common.sh`, and pass every value
through `sql_quote`. Do not build SQL by concatenation anywhere.

**Escaping**

Escape at output, with `e()`. Do not filter input on the way in — it corrupts
what gets stored and misses whatever you forget.

**Forms**

Any form that changes something carries `csrf_field()`, and its handler calls
`csrf_verify()` before acting. Searches are GET and need neither.

**Configuration**

One file, `config/snmp-monitor.conf`, read by both halves. No new credentials
or paths anywhere else. Its syntax is restricted to `KEY="value"` because Bash
sources it directly.

**Shell scripts**

Quote every expansion. Add new validation to `monitor/lib/validation.sh` as a
function, never as a bare regex variable — a quoted right-hand side of `=~` is
matched literally, which is how several checks in the original silently never
ran.

**Line endings**

LF, always. `.gitattributes` enforces it. A shell script with CRLF fails on
Linux with `bad interpreter: /bin/bash^M`.

**Before pushing**

```bash
for f in monitor/*.sh monitor/lib/*.sh; do bash -n "$f" || echo "FAIL $f"; done
find web tools -name '*.php' -exec php -l {} \;
```

Both run in CI as well.
