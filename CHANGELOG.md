# Changelog

## v2.0.0 — 2026-12-22
- **Zero-Dependency Cyber Indigo NOC Console:** Replaced legacy Black Dashboard/Bootstrap/jQuery/CDN assets with a custom offline-ready dark NOC UI featuring top navigation, live daemon health popover, visual signal/speed comparison tracks, inline fault badges, 4x6 glass hour picker, and smooth Bezier SVG charts with pointer crosshairs and tooltips.
- **Alert Cooldown, Recovery & Multi-Channel Delivery:** Added `ALERT_COOLDOWN_SECONDS` deduplication, automatic `[RECOVERED]` notifications, exponential backoff for unreachable radios (`DOWN_BACKOFF_MAX_SECONDS`), and generic JSON Webhook delivery (`curl`) alongside email (`mailx`) with a live `Send test alert` control.
- **Observability & Export:** Added Prometheus/OpenMetrics `/metrics.php` endpoint (with optional `METRICS_BEARER_TOKEN`), JSON `/api/health.php` healthcheck, and CSV export (`/api/export-csv.php`) for fleet, alerts, and history.
- **Bug Fixes & Hardening:** Fixed wizard duplicate-row bug when saving discovered interfaces, fixed multi-interface speed tracking in `check-device.sh`, relaxed password length limit from 15 to 128 characters, and aligned SNMP version validation to community-based `1`/`2c`.

## v1.0.0 — 2026-08-13
- Initial security and architectural reorganization of the original 2020–2021 Bash + PHP + MariaDB SNMP radio monitoring system.
