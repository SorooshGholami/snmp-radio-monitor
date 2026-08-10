/*
 * Shared browser-side helpers.
 *
 * Loaded before dashboard-charts.js, which expects window.SNMP to exist.
 * The page sets SNMP.basePath and, on the dashboard, SNMP.bell before this
 * file's behaviour runs.
 */

window.SNMP = window.SNMP || {};

(function (SNMP, $) {
  'use strict';

  SNMP.basePath = SNMP.basePath || '/';

  /** Builds a URL for an endpoint under api/. */
  SNMP.api = function (endpoint) {
    return SNMP.basePath + 'api/' + endpoint;
  };

  /**
   * Appends the newest sample from an endpoint to a live chart.
   *
   * The endpoint returns the whole retained window, of which only the last
   * row is new; older rows are already plotted. The chart keeps at most
   * MAX_POINTS samples so it scrolls rather than growing without bound.
   */
  var MAX_POINTS = 15;

  SNMP.pollInto = function (chart, endpoint, valueKey) {
    $.getJSON(SNMP.api(endpoint))
      .done(function (rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
          return;
        }

        var latest = rows[rows.length - 1];
        var dataset = chart.data.datasets[0];

        chart.data.labels.push(latest[valueKey]);
        dataset.data.push(latest[valueKey]);
        dataset.data2.push(latest.LastUpdate);

        while (chart.data.labels.length > MAX_POINTS) {
          chart.data.labels.shift();
          dataset.data.shift();
          dataset.data2.shift();
        }

        chart.update();
      })
      .fail(function (xhr) {
        // A 401 means the session expired while the tab was open. Reloading
        // sends the operator to the login page instead of leaving a dashboard
        // that quietly stops updating.
        if (xhr.status === 401) {
          window.location.reload();
        }
      });
  };

  /** Keeps the unacknowledged-alert badge in the navbar up to date. */
  function startAlertCountPolling() {
    var badge = document.getElementById('alertCount');
    if (!badge) {
      return;
    }

    function refresh() {
      $.getJSON(SNMP.api('alert-count.php'))
        .done(function (response) {
          badge.textContent = response.count;
          badge.style.display = response.count > 0 ? '' : 'none';
        });
    }

    refresh();
    setInterval(refresh, 10000);
  }

  /** Marks alerts as seen when the bell menu is opened. */
  function acknowledgeAlertsOnOpen() {
    $('#alertMenu').on('show.bs.dropdown', function () {
      $.post(SNMP.api('alerts-acknowledge.php'), {
        csrf_token: $('#alertDeleteForm input[name="csrf_token"]').val()
      });
    });
  }

  /** Select-all checkbox and delete confirmation in the alert table. */
  function wireAlertTable() {
    var $all = $('#alertSelectAll');
    var $boxes = $('.alert-checkbox');

    $all.on('change', function () {
      $boxes.prop('checked', $all.prop('checked'));
    });

    $boxes.on('change', function () {
      $all.prop('checked', $boxes.length === $boxes.filter(':checked').length);
    });

    $('#alertDeleteForm').on('submit', function (event) {
      if ($boxes.filter(':checked').length === 0) {
        event.preventDefault();
        window.alert('Select at least one alert to delete.');
        return;
      }
      if (!window.confirm('Delete the selected alerts?')) {
        event.preventDefault();
      }
    });
  }

  /** Filters a table as the operator types into a search box. */
  SNMP.filterTable = function (inputSelector, rowSelector) {
    var $rows = $(rowSelector);

    $(inputSelector).on('keyup', function () {
      var needle = $.trim($(this).val()).toLowerCase();

      $rows.each(function () {
        var haystack = $(this).text().replace(/\s+/g, ' ').toLowerCase();
        $(this).toggle(needle === '' || haystack.indexOf(needle) !== -1);
      });
    });
  };

  $(function () {
    startAlertCountPolling();
    acknowledgeAlertsOnOpen();
    wireAlertTable();

    // Notifications rendered by the server fade out on their own.
    $('.alert-autohide').delay(2500).fadeOut('slow');
  });
})(window.SNMP, jQuery);
