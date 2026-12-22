#!/bin/bash
# Simulates ICMP ping against tools/mock-lab/fleet.json for local demo/tests.
set -euo pipefail
SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
args=("$@")
(( ${#args[@]} >= 1 )) || exit 1
ip="${args[$((${#args[@]} - 1))]}"
python3 - "$SCRIPT_DIR/fleet.json" "$ip" <<'PYEOF'
import json, sys
fleet = json.load(open(sys.argv[1], encoding="utf-8"))
dev = fleet.get(sys.argv[2])
sys.exit(0 if (dev and dev.get("reachable")) else 1)
PYEOF
