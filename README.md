<h1 align="center">SNMP Radio Monitor — MikroTik Wireless NOC Console</h1>

<p align="center">
  Self-hosted Linux network monitoring and alerting platform for <strong>MikroTik wireless radios</strong>, pairing a concurrent <strong>Bash + SNMP</strong> polling engine and <strong>MariaDB</strong> time-series store with a zero-dependency <strong>Cyber Indigo PHP 8.2</strong> NOC console, <strong>Prometheus <code>/metrics</code></strong> exporter, and <strong>Docker Compose</strong> stack.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Linux-Bash%20%2B%20systemd-1f2937?style=flat-square&logo=linux&logoColor=white" alt="Linux Bash" />
  <img src="https://img.shields.io/badge/PHP-8.2%20Strict-6366f1?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2" />
  <img src="https://img.shields.io/badge/MariaDB-10.11-0891b2?style=flat-square&logo=mariadb&logoColor=white" alt="MariaDB" />
  <img src="https://img.shields.io/badge/Prometheus-%2Fmetrics-e6522c?style=flat-square&logo=prometheus&logoColor=white" alt="Prometheus" />
  <img src="https://img.shields.io/badge/Docker-Compose-2496ed?style=flat-square&logo=docker&logoColor=white" alt="Docker Compose" />
    <a href="https://github.com/SorooshGholami/snmp-radio-monitor/actions/workflows/ci.yml"><img src="https://github.com/SorooshGholami/snmp-radio-monitor/actions/workflows/ci.yml/badge.svg" alt="CI" /></a>
  <a href="https://sorooshgholami.github.io/snmp-radio-monitor/demo.html"><img src="https://img.shields.io/badge/Live%20Demo-Interactive-10b981?style=flat-square" alt="Live Demo" /></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-All%20Rights%20Reserved-f43f5e?style=flat-square" alt="All Rights Reserved" /></a>
</p>

---

## Preview

<p align="center">
  <img src="docs/preview-overview.png" alt="SNMP Radio Monitor — Cyber Indigo NOC Overview" width="100%" />
</p>

<p align="center">
  <strong>  <a href="https://github.com/SorooshGholami/snmp-radio-monitor/actions/workflows/ci.yml"><img src="https://github.com/SorooshGholami/snmp-radio-monitor/actions/workflows/ci.yml/badge.svg" alt="CI" /></a>
  <a href="https://sorooshgholami.github.io/snmp-radio-monitor/demo.html">Launch Live Interactive Cyber Indigo Demo &rarr;</a></strong>
</p>

<details>
<summary><strong>Device Telemetry Charts &amp; Alert Drawers Preview</strong></summary>
<br />
<p align="center">
  <img src="docs/preview-charts.png" alt="Per-Device Signal and Port Speed Telemetry Charts" width="100%" />
</p>
</details>

---

## Key Features

- **Concurrent Bash + SNMP Polling Engine (`monitor/`)**
  - Parallel device checks capped by `MAX_PARALLEL_CHECKS` with ICMP reachability, MikroTik interface speed (`IF-MIB::ifHighSpeed`), and wireless signal strength (`MIKROTIK-MIB`) verification.
  - **Per-Device Cooldown & Auto-Recovery:** Deduplicates repeat faults via `ALERT_COOLDOWN_SECONDS` and automatically sends `[RECOVERED]` alerts when a link or signal returns to normal.
  - **Exponential Down-Device Backoff:** Avoids hammering unreachable IPs (`DOWN_BACKOFF_MAX_SECONDS`) while keeping healthy links responsive.
- **Zero-Dependency Cyber Indigo NOC Console (`web/`)**
  - Zero external CDNs, zero jQuery/Bootstrap/npm build steps — works out-of-the-box on air-gapped LAN management networks.
  - **Visual Comparison Tracks:** Observed signal (`dBm`) and negotiated port speed (`Mb`) drawn directly against configured thresholds, with inline fault chips and one-click `All / OK / Degraded / Down` filtering.
  - **Interactive Bezier SVG Telemetry:** Live Alert Volume, Poller Host CPU/RAM, and per-device Signal/Speed history charts with pointer crosshairs, floating tooltips, and a 4×6 glass Hour Picker.
  - **3-Step Guided Onboarding Wizard:** Live SNMP interface walk (`discover-interfaces.sh`) and live signal probe (`read-signal-strength.sh`) before saving thresholds.
- **Multi-Channel Alerting & Observability**
  - In-app alert queue (acknowledge + selective clear), **Email (`mailx`)**, and **Generic JSON Webhook (`curl`)** for Slack, Discord, ntfy, or custom receivers — plus a live **Send test alert** trigger.
  - **Prometheus OpenMetrics (`/metrics.php`):** Exports `snmp_radio_up`, `snmp_radio_signal_dbm`, `snmp_radio_port_speed_mbps`, `snmp_monitor_service_up`, and host CPU/RAM gauges (with optional `METRICS_BEARER_TOKEN`).
  - **Healthcheck (`/api/health.php`) & CSV Export (`/api/export-csv.php`):** Ready for Docker healthchecks, reverse proxies, and NOC reporting.

---

## System Architecture

```mermaid
flowchart LR
    subgraph Radios["MikroTik Wireless Fleet"]
        R1["PtP Backhaul / Sector Radios<br/>ICMP + SNMP v1/v2c (UDP 161)"]
    end

    subgraph Poller["Linux Monitoring Engine (Bash + systemd)"]
        Poll["poll-devices.sh<br/>(backoff + concurrency cap)"]
        Check["check-device.sh<br/>(ping, ifHighSpeed, RF dBm)"]
        Stats["collect-server-stats.sh<br/>& sync-alert-chart.sh"]
        Notify["lib/notify.sh<br/>(cooldown + recovery)"]
    end

    subgraph Data["MariaDB 10.11"]
        DB[("Device_Information<br/>User_Information")]
    end

    subgraph Web["PHP 8.2 Cyber Indigo NOC (web/public)"]
        UI["Overview · Devices · Wizard · Settings<br/>(Zero-CDN HTML/CSS/SVG)"]
        API["/api/overview · /api/health · /api/export-csv"]
        Prom["/metrics.php (Prometheus)"]
    end

    subgraph Alerts["External Receivers"]
        Mail["Email (mailx) / JSON Webhook"]
        Grafana["Prometheus + Grafana"]
    end

    Poll --> Check
    Check <-->|"ICMP / SNMP"| Radios
    Check --> DB
    Stats --> DB
    Check --> Notify --> Mail
    DB <--> UI
    DB <--> API
    DB <--> Prom --> Grafana
```

---

## Quick Start (Docker Compose + Built-in Mock Radio Lab)

Run the entire live stack (MariaDB + PHP 8.2 + all 3 background daemons + simulated RFC 5737 MikroTik radio fleet) in one command:

```bash
docker compose up --build
```

Open `http://127.0.0.1:8090` and sign in with the seeded demo operator:
- **Username:** `admin_noc`
- **Password:** `Noc@Admin2026`
- Try adding the simulated test radio **`192.0.2.16`** (`2c` / `public`) in **Devices → + Add radio** to watch live SNMP interface & signal discovery in action.

To connect real MikroTik radios on your LAN, set `SNMP_MOCK_LAB=0` and `SEED_DEMO=0` in `docker-compose.yml` (or deploy natively on Debian/Ubuntu with `systemd` — see below).

---

## Native Linux Deployment (Debian / Ubuntu)

```bash
# 1. Install packages
sudo apt update && sudo apt install -y mariadb-server php-fpm php-mysql php-mbstring snmp sysstat curl mailutils

# 2. Initialize schemas & dedicated DB account
sudo mysql < database/schema.sql
# Grant SELECT, INSERT, UPDATE, DELETE on Device_Information.* and User_Information.* to 'snmpmonitor'@'127.0.0.1'

# 3. Configure & lock down permissions
cp config/snmp-monitor.conf.example config/snmp-monitor.conf
chmod 640 config/snmp-monitor.conf

# 4. Create an operator account
php tools/create-account.php your_operator

# 5. Start background services (systemd or run-service.sh)
sudo cp monitor/systemd/*.service /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable --now snmp-monitor-poll-devices snmp-monitor-collect-server-stats snmp-monitor-sync-alert-chart
```

Point Apache or Nginx `DocumentRoot` strictly to **`web/public/`** over HTTPS.

---

## Automated Verification & CI

Run the full local test suite (PHP syntax lint, `shellcheck -x` across all 17 Bash scripts, PHP/Bash validation unit tests, SQL quoting, cooldown/recovery state machine, and mock-SNMP smoke tests):

```bash
bash tests/run-tests.sh
```


---

## Project Layout

```text
.
├── config/               Single shared KEY="value" config + crontab example
├── database/             Idempotent MariaDB schema, sample data & migrations
├── docker/               Container entrypoint & least-privilege DB grants
├── docs/                 Interactive GitHub Pages demo (demo.html) & previews
├── monitor/              Concurrent Bash poller, libs, watchdog & systemd units
├── tests/                Automated PHP/Bash lint & unit test suite
├── tools/                CLI account manager, demo seeder & mock MikroTik SNMP lab
└── web/
    ├── app/              Strict PHP 8.2 bootstrap, PDO, auth, CSRF, fleet model & views
    └── public/           Isolated DocumentRoot (pages, JSON APIs, /metrics.php, noc.css/js)
```

---

## License

Copyright (c) 2026 Soroosh Gholami. **All Rights Reserved.** See [LICENSE](LICENSE).
Published as a public source-available preview for technical evaluation only.
