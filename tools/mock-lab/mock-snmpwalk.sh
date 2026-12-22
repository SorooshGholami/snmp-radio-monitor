#!/bin/bash
# Simulates snmpwalk responses for MikroTik wireless radios in fleet.json.
set -euo pipefail
SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
# Last two args are <host> <oid>
args=("$@")
n=${#args[@]}
(( n >= 2 )) || exit 1
host="${args[$((n-2))]}"
oid="${args[$((n-1))]}"
python3 - "$SCRIPT_DIR/fleet.json" "$host" "$oid" <<'PYEOF'
import json, sys, time
fleet = json.load(open(sys.argv[1], encoding="utf-8"))
dev = fleet.get(sys.argv[2])
oid = sys.argv[3]
if not dev or not dev.get("reachable"):
    sys.exit(1)

if oid == ".1.3.6.1.2.1.1.5.0":
    print(f'SNMPv2-MIB::sysName.0 = STRING: "{dev["identity"]}"')
elif oid == ".1.3.6.1.4.1.14988.1.1.1.2.1.3":
    # Subtle deterministic +/-1 dBm atmospheric drift over time
    drift = int(time.time() // 15) % 3 - 1
    sig = dev["signal"] + drift
    print(f"SNMPv2-SMI::enterprises.14988.1.1.1.2.1.3.1 = INTEGER: {sig}")
elif oid == ".1.3.6.1.2.1.2.2.1.2":
    for it in dev["interfaces"]:
        print(f'IF-MIB::ifDescr.{it["index"]} = STRING: "{it["name"]}"')
elif oid == ".1.3.6.1.2.1.31.1.1.1.15":
    for it in dev["interfaces"]:
        print(f'IF-MIB::ifHighSpeed.{it["index"]} = Gauge32: {it["speed"]}')
elif oid.startswith(".1.3.6.1.2.1.31.1.1.1.15."):
    want = int(oid.rsplit(".", 1)[1])
    for it in dev["interfaces"]:
        if it["index"] == want:
            print(f'IF-MIB::ifHighSpeed.{it["index"]} = Gauge32: {it["speed"]}')
            break
else:
    sys.exit(1)
PYEOF
