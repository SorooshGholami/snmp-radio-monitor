/* SNMP Radio Monitor — Vanilla JS NOC telemetry & interactive SVG charts (zero dependencies) */
(function () {
  'use strict';

  const cfg = window.SNMP || { basePath: '/' };
  const base = cfg.basePath || '/';

  function qs(sel, root) { return (root || document).querySelector(sel); }
  function qsa(sel, root) { return Array.from((root || document).querySelectorAll(sel)); }
  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /* ── Smooth Bezier SVG Area/Line Chart + Mouseover Crosshair HUD ──────── */

  function smoothPath(pts) {
    if (pts.length === 1) return `M${pts[0].x.toFixed(1)},${pts[0].y.toFixed(1)}`;
    let d = `M${pts[0].x.toFixed(1)},${pts[0].y.toFixed(1)}`;
    for (let i = 0; i < pts.length - 1; i++) {
      const p0 = pts[i];
      const p1 = pts[i + 1];
      const cx = ((p0.x + p1.x) / 2).toFixed(1);
      d += ` C${cx},${p0.y.toFixed(1)} ${cx},${p1.y.toFixed(1)} ${p1.x.toFixed(1)},${p1.y.toFixed(1)}`;
    }
    return d;
  }

  function renderSvgChart(container, series, opts) {
    if (!container) return;
    const rawVals = (series && series.values ? series.values : []);
    const rawTimes = (series && series.times ? series.times : []);
    const pairs = [];
    for (let i = 0; i < rawVals.length; i++) {
      const n = Number(rawVals[i]);
      if (Number.isFinite(n)) pairs.push({ v: n, t: rawTimes[i] || '' });
    }

    if (!pairs.length) {
      container.innerHTML = '<div style="height:100%;display:grid;place-items:center;color:#5a6e84;font-size:12px;font-family:var(--mono)">No samples recorded in this window</div>';
      return;
    }

    const cs = getComputedStyle(document.documentElement);
    const cssVar = (k, fb) => (cs.getPropertyValue(k) || '').trim() || fb;
    const color = (opts && opts.colorVar ? cssVar(opts.colorVar, opts.color) : (opts && opts.color)) || cssVar('--accent', '#38bdf8');
    const colorEnd = (opts && opts.colorEnd) || color;
    const gridCol = cssVar('--chart-grid', '#1b273a');
    const axisCol = cssVar('--chart-axis', '#647a99');
    const groundCol = cssVar('--ground', '#0d131d');
    const inkCol = cssVar('--ink', '#e6eef8');
    const unit  = (opts && opts.unit) || '';
    const prefix = (opts && opts.prefix) || '';
    const values = pairs.map((p) => p.v);
    const minY   = opts && opts.minY != null ? opts.minY : Math.min(...values);
    const maxYRaw = opts && opts.maxY != null ? opts.maxY : Math.max(...values);
    const maxY   = maxYRaw <= minY ? minY + 1 : maxYRaw;

    const W = 560, H = opts && opts.compact ? 112 : 176;
    const padL = 42, padR = 14, padT = 14, padB = 22;
    const plotW = W - padL - padR;
    const plotH = H - padT - padB;

    const pts = pairs.map((p, i) => {
      const x = padL + (pairs.length === 1 ? plotW / 2 : (i / (pairs.length - 1)) * plotW);
      const ratio = Math.max(0, Math.min(1, (p.v - minY) / (maxY - minY)));
      const y = padT + (1 - ratio) * plotH;
      return { x, y, v: p.v, t: p.t };
    });

    const lineD = smoothPath(pts);
    const areaD = lineD + ` L${pts[pts.length - 1].x.toFixed(1)},${(padT + plotH).toFixed(1)} L${pts[0].x.toFixed(1)},${(padT + plotH).toFixed(1)} Z`;
    const gradId = 'g_' + Math.random().toString(36).slice(2, 8);
    const strokeId = 's_' + Math.random().toString(36).slice(2, 8);

    const gridYs = [0, 0.5, 1].map((f) => {
      const y = padT + f * plotH;
      const val = maxY - f * (maxY - minY);
      return `<line x1="${padL}" y1="${y.toFixed(1)}" x2="${W - padR}" y2="${y.toFixed(1)}" stroke="${gridCol}" stroke-width="1"/>` +
             `<text x="${padL - 7}" y="${(y + 3.5).toFixed(1)}" fill="${axisCol}" font-size="10" font-family="ui-monospace,monospace" text-anchor="end">${prefix}${Math.round(val)}${esc(unit)}</text>`;
    }).join('');

    const firstLbl = pts[0].t ? String(pts[0].t).slice(5, 16) : '';
    const lastLbl  = pts[pts.length - 1].t ? String(pts[pts.length - 1].t).slice(5, 16) : '';
    const lastPt = pts[pts.length - 1];

    container.innerHTML = `
      <svg viewBox="0 0 ${W} ${H}" preserveAspectRatio="none" role="img">
        <defs>
          <linearGradient id="${strokeId}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="${color}"/>
            <stop offset="100%" stop-color="${colorEnd}"/>
          </linearGradient>
          <linearGradient id="${gradId}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="${colorEnd}" stop-opacity="0.34"/>
            <stop offset="55%" stop-color="${color}" stop-opacity="0.14"/>
            <stop offset="100%" stop-color="${color}" stop-opacity="0.01"/>
          </linearGradient>
        </defs>
        ${gridYs}
        <path d="${areaD}" fill="url(#${gradId})"/>
        <path d="${lineD}" fill="none" stroke="url(#${strokeId})" stroke-width="2.4" stroke-linejoin="round" stroke-linecap="round" style="filter:drop-shadow(0 0 8px ${colorEnd}66)"/>
        <circle cx="${lastPt.x.toFixed(1)}" cy="${lastPt.y.toFixed(1)}" r="3.6" fill="${colorEnd}" stroke="${groundCol}" stroke-width="1.5"/>
        <line class="xhair" x1="0" y1="${padT}" x2="0" y2="${padT + plotH}" stroke="${axisCol}" stroke-width="1" stroke-dasharray="3 3" opacity="0"/>
        <circle class="xdot" cx="0" cy="0" r="4" fill="${color}" stroke="${inkCol}" stroke-width="1.6" opacity="0"/>
        <text x="${padL}" y="${H - 4}" fill="${axisCol}" font-size="10" font-family="ui-monospace,monospace">${esc(firstLbl)}</text>
        <text x="${W - padR}" y="${H - 4}" fill="${axisCol}" font-size="10" font-family="ui-monospace,monospace" text-anchor="end">${esc(lastLbl)}</text>
      </svg>
      <div class="chart-tooltip"></div>`;

    const svg = qs('svg', container);
    const xhair = qs('.xhair', svg);
    const xdot = qs('.xdot', svg);
    const tip = qs('.chart-tooltip', container);

    const onMove = (evt) => {
      const rect = svg.getBoundingClientRect();
      if (!rect.width) return;
      const mx = ((evt.clientX - rect.left) / rect.width) * W;
      let nearest = pts[0];
      let bestDist = Infinity;
      for (const p of pts) {
        const d = Math.abs(p.x - mx);
        if (d < bestDist) { bestDist = d; nearest = p; }
      }
      xhair.setAttribute('x1', nearest.x.toFixed(1));
      xhair.setAttribute('x2', nearest.x.toFixed(1));
      xhair.setAttribute('opacity', '0.65');
      xdot.setAttribute('cx', nearest.x.toFixed(1));
      xdot.setAttribute('cy', nearest.y.toFixed(1));
      xdot.setAttribute('opacity', '1');

      const pctX = Math.max(12, Math.min(88, (nearest.x / W) * 100));
      const pctY = Math.max(18, (nearest.y / H) * 100);
      tip.style.left = pctX + '%';
      tip.style.top = pctY + '%';
      tip.innerHTML = `<div class="tt-val" style="color:${color}">${esc(prefix)}${nearest.v}${esc(unit)}</div><div class="tt-time">${esc(nearest.t)}</div>`;
      tip.classList.add('show');
    };

    const onLeave = () => {
      xhair.setAttribute('opacity', '0');
      xdot.setAttribute('opacity', '0');
      tip.classList.remove('show');
    };

    svg.addEventListener('mousemove', onMove);
    svg.addEventListener('mouseleave', onLeave);
  }

  /* ── Drawers (Alerts / History / Device Charts) ───────────────────────── */

  const backdrop = qs('#drawerBackdrop');
  function closeDrawers() {
    qsa('.drawer.open').forEach((d) => d.classList.remove('open'));
    if (backdrop) backdrop.classList.remove('open');
  }
  function openDrawer(id) {
    closeDrawers();
    const el = qs('#' + id);
    if (el) {
      el.classList.add('open');
      if (backdrop) backdrop.classList.add('open');
    }
  }
  if (backdrop) backdrop.addEventListener('click', closeDrawers);
  qsa('[data-close-drawer]').forEach((btn) => btn.addEventListener('click', closeDrawers));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawers(); });

  const openAlertsBtn = qs('#openAlertsBtn');
  if (openAlertsBtn) {
    openAlertsBtn.addEventListener('click', () => {
      openDrawer('alertsDrawer');
      const badge = qs('#alertCount');
      if (badge && Number(badge.dataset.count || 0) > 0 && cfg.csrfToken) {
        const body = new URLSearchParams({ csrf_token: cfg.csrfToken });
        fetch(base + 'api/alerts-acknowledge.php', {
          method: 'POST',
          headers: { 'Accept': 'application/json' },
          body,
        }).then(() => {
          badge.textContent = '0';
          badge.dataset.count = '0';
        }).catch(() => {});
      }
    });
  }

  const selectAllAlerts = qs('#alertSelectAll');
  if (selectAllAlerts) {
    selectAllAlerts.addEventListener('change', () => {
      qsa('.alert-checkbox').forEach((cb) => { cb.checked = selectAllAlerts.checked; });
    });
  }

  /* ── Fleet Status Filter Pills on Overview ────────────────────────────── */

  qsa('[data-state-filter]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const want = btn.dataset.stateFilter;
      qsa('[data-state-filter]').forEach((b) => b.classList.toggle('active', b === btn));
      qsa('#fleetMatrixBody tr[data-state]').forEach((tr) => {
        tr.style.display = (want === 'all' || tr.dataset.state === want) ? '' : 'none';
      });
    });
  });

  /* ── Dashboard Charts & Live Refresh ──────────────────────────────────── */

  let alertSeriesMap = cfg.bell || null;
  let activeAlertRange = 'all';

  function drawAlertChart() {
    const box = qs('#alertTrendChart');
    if (!box || !alertSeriesMap) return;
    const s = alertSeriesMap[activeAlertRange] || { values: [], times: [] };
    renderSvgChart(box, s, { color: '#a78bfa', colorEnd: '#f472b6', minY: 0 });
  }

  qsa('[data-alert-range]').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeAlertRange = btn.dataset.alertRange;
      qsa('[data-alert-range]').forEach((b) => b.classList.toggle('active', b === btn));
      drawAlertChart();
    });
  });

  function drawServerCharts(cpuRows, ramRows) {
    const cpuBox = qs('#cpuChartBox');
    const ramBox = qs('#ramChartBox');
    if (cpuBox && Array.isArray(cpuRows)) {
      const vals = cpuRows.map((r) => Number(r.cpuusage));
      const times = cpuRows.map((r) => r.LastUpdate);
      const latest = vals.length ? vals[vals.length - 1].toFixed(1) + '%' : '--';
      const el = qs('#cpuLatest'); if (el) el.textContent = latest;
      renderSvgChart(cpuBox, { values: vals, times }, { color: '#38bdf8', colorEnd: '#818cf8', unit: '%', minY: 0, maxY: 100, compact: true });
    }
    if (ramBox && Array.isArray(ramRows)) {
      const vals = ramRows.map((r) => Number(r.ramusagepercent));
      const times = ramRows.map((r) => r.LastUpdate);
      const latest = vals.length ? vals[vals.length - 1].toFixed(1) + '%' : '--';
      const el = qs('#ramLatest'); if (el) el.textContent = latest;
      renderSvgChart(ramBox, { values: vals, times }, { color: '#34d399', colorEnd: '#2dd4bf', unit: '%', minY: 0, maxY: 100, compact: true });
    }
  }

  if (cfg.server) drawServerCharts(cfg.server.cpu, cfg.server.ram);
  drawAlertChart();

  if (qs('#fleetMatrixBody')) {
    const refreshOverview = () => {
      fetch(base + 'api/overview.php', { headers: { 'Accept': 'application/json' } })
        .then((r) => r.ok ? r.json() : null)
        .then((data) => {
          if (!data || !data.summary) return;
          const setTxt = (id, val) => { const n = qs('#' + id); if (n) n.textContent = String(val); };
          setTxt('kpiTotal', data.summary.total);
          setTxt('kpiOk', data.summary.ok);
          setTxt('kpiWarn', data.summary.warn);
          setTxt('kpiCrit', data.summary.crit);
          setTxt('kpiAlerts', data.summary.open_alerts);
          const badge = qs('#alertCount');
          if (badge) {
            badge.textContent = String(data.summary.unacked_alerts);
            badge.dataset.count = String(data.summary.unacked_alerts);
          }
          if (data.server) drawServerCharts(data.server.cpu, data.server.ram);
          if (data.alert_series) { alertSeriesMap = data.alert_series; drawAlertChart(); }
        })
        .catch(() => {});
    };
    setInterval(refreshOverview, 5000);
  }

  /* ── Per-Device Chart Drawer ──────────────────────────────────────────── */

  if (cfg.deviceCharts) {
    const drawDevChart = (metric, winKey) => {
      const series = cfg.deviceCharts[metric] && cfg.deviceCharts[metric][winKey];
      if (metric === 'portSpeed') {
        renderSvgChart(qs('#devSpeedChart'), series, { colorVar: '--ok', color: '#2dd4bf', unit: ' Mb', minY: 0 });
      } else {
        renderSvgChart(qs('#devSignalChart'), series, { colorVar: '--warn', color: '#f59e0b', prefix: '-', unit: ' dBm', minY: 30, maxY: 100 });
      }
    };
    drawDevChart('portSpeed', 'all');
    drawDevChart('signal', 'all');
    qsa('[data-dev-chart]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const m = btn.dataset.devChart;
        const w = btn.dataset.window;
        qsa(`[data-dev-chart="${m}"]`).forEach((b) => b.classList.toggle('active', b === btn));
        drawDevChart(m, w);
      });
    });
  }

  /* ── Devices Page Filter & Bulk Delete ────────────────────────────────── */

  const filterInput = qs('#deviceFilter');
  if (filterInput) {
    filterInput.addEventListener('input', () => {
      const q = filterInput.value.trim().toLowerCase();
      qsa('#devicesTableBody tr').forEach((tr) => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  const deleteDevicesBtn = qs('#deleteDevices');
  if (deleteDevicesBtn) {
    deleteDevicesBtn.addEventListener('click', () => {
      const ids = qsa('.device-checkbox:checked').map((cb) => cb.value);
      if (!ids.length) { alert('Select at least one device to remove.'); return; }
      if (!confirm(`Remove ${ids.length} selected device(s) and their history?`)) return;
      const body = new URLSearchParams({ csrf_token: cfg.csrfToken || '' });
      ids.forEach((id) => body.append('device_ids[]', id));
      fetch(base + 'api/devices-delete.php', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body,
      })
        .then((r) => r.json())
        .then((res) => {
          if (res.deleted > 0) {
            ids.forEach((id) => { const tr = qs('#device-' + id); if (tr) tr.remove(); });
          }
        })
        .catch(() => alert('Failed to delete selected devices.'));
    });
  }

  /* ── Settings Test Alert Button ───────────────────────────────────────── */

  const testAlertBtn = qs('#sendTestAlertBtn');
  if (testAlertBtn) {
    testAlertBtn.addEventListener('click', () => {
      const out = qs('#testAlertResult');
      testAlertBtn.disabled = true;
      testAlertBtn.textContent = 'Sending...';
      const body = new URLSearchParams({ csrf_token: cfg.csrfToken || '' });
      fetch(base + 'api/test-alert.php', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body,
      })
        .then((r) => r.json())
        .then((res) => {
          if (out) {
            out.style.display = 'block';
            out.className = 'banner ' + (res.ok ? 'banner-ok' : 'banner-warn');
            out.textContent = (res.ok ? 'Test alert executed: ' : 'Alert command returned warnings: ') + (res.output || 'completed.');
          }
        })
        .catch(() => {
          if (out) {
            out.style.display = 'block';
            out.className = 'banner banner-crit';
            out.textContent = 'Request failed while triggering test alert.';
          }
        })
        .finally(() => {
          testAlertBtn.disabled = false;
          testAlertBtn.textContent = 'Send test alert';
        });
    });
  }


  /* ── Topbar Glass Popovers (Daemons & Operator) ───────────────────────── */

  function closePopovers() {
    qsa('.glass-popover.open').forEach((p) => p.classList.remove('open'));
    qsa('[data-popover-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
  }
  qsa('[data-popover-toggle]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const target = qs('#' + btn.dataset.popoverToggle);
      const wasOpen = target && target.classList.contains('open');
      closePopovers();
      if (target && !wasOpen) {
        target.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.pop-wrap')) closePopovers();
  });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closePopovers(); });
})();
