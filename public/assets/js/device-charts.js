/*
 * The two charts in the device search panel: port speed and signal strength
 * over time, with buttons to narrow the window.
 *
 * Reads window.SNMP.deviceCharts, which dashboard.php renders when a search
 * returns results.
 *
 * The axes are the right way round here. The original used the readings
 * themselves as the x-axis labels and put the timestamps in the tooltip, so a
 * chart of port speed was labelled 100, 100, 100, 100 along the bottom with no
 * indication of when any of it happened.
 */

(function (SNMP, $) {
  'use strict';

  if (!SNMP.deviceCharts) {
    return;
  }

  /** Trims "2021-06-03 15:40:17" down to something that fits on an axis. */
  function shortTime(timestamp) {
    return String(timestamp).replace(/^\d{4}-/, '').replace(/:\d{2}$/, '');
  }

  function axisOptions(gridColor) {
    return {
      maintainAspectRatio: false,
      legend: { display: false },
      responsive: true,
      tooltips: {
        backgroundColor: '#f5f5f5',
        titleFontColor: '#333',
        bodyFontColor: '#666',
        bodySpacing: 4,
        xPadding: 12,
        mode: 'nearest',
        intersect: 0,
        position: 'nearest'
      },
      scales: {
        yAxes: [{
          gridLines: { drawBorder: false, color: 'rgba(29,140,248,0.0)', zeroLineColor: 'transparent' },
          ticks: { beginAtZero: true, padding: 20, fontColor: '#9a9a9a' }
        }],
        xAxes: [{
          gridLines: { drawBorder: false, color: gridColor, zeroLineColor: 'transparent' },
          ticks: { padding: 20, fontColor: '#9a9a9a', maxTicksLimit: 12 }
        }]
      }
    };
  }

  function buildChart(canvasId, label, colour, gridColour, series) {
    var canvas = document.getElementById(canvasId);
    if (!canvas) {
      return null;
    }

    return new Chart(canvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: series.times.map(shortTime),
        datasets: [{
          label: label,
          data: series.values,
          borderColor: colour,
          backgroundColor: colour,
          pointBackgroundColor: colour,
          pointBorderColor: 'rgba(255,255,255,0)',
          pointHoverBackgroundColor: colour,
          pointHoverRadius: 5,
          pointRadius: 4,
          borderWidth: 3,
          fill: false
        }]
      },
      options: axisOptions(gridColour)
    });
  }

  $(function () {
    var data = SNMP.deviceCharts;

    var charts = {
      portSpeed: buildChart('portSpeedChart', 'Port speed (Mb)', '#1f8ef1',
                            'rgba(29,140,248,0.1)', data.portSpeed.all),
      signal:    buildChart('signalChart', 'Signal strength', '#fd5d93',
                            'rgba(253,93,147,0.1)', data.signal.all)
    };

    // One handler for both charts; which chart and which window are on the
    // button. The original wrote fourteen near-identical click handlers.
    $('[data-chart][data-window]').on('click', function () {
      var which = $(this).data('chart');
      var window_ = $(this).data('window');
      var chart = charts[which];
      var series = data[which][window_];

      if (!chart || !series) {
        return;
      }

      chart.data.labels = series.times.map(shortTime);
      chart.data.datasets[0].data = series.values;
      chart.update();
    });
  });
})(window.SNMP, jQuery);
