/*
 * Device list behaviour: filtering and bulk delete.
 */

(function (SNMP, $) {
  'use strict';

  $(function () {
    SNMP.filterTable('#deviceFilter', '.device-table tbody tr');

    $('#deleteDevices').on('click', function () {
      var ids = $('.device-checkbox:checked').map(function () {
        return this.value;
      }).get();

      if (ids.length === 0) {
        window.alert('Select at least one device to delete.');
        return;
      }

      if (!window.confirm('Delete ' + ids.length + ' device(s)? This also removes their history.')) {
        return;
      }

      $.post(SNMP.api('devices-delete.php'), {
        csrf_token: SNMP.csrfToken,
        device_ids: ids
      })
        .done(function () {
          ids.forEach(function (id) {
            $('#device-' + id).fadeOut('slow', function () {
              $(this).remove();
            });
          });
        })
        .fail(function (xhr) {
          window.alert(
            xhr.status === 401
              ? 'Your session expired. Please sign in again.'
              : 'Could not delete the selected devices.'
          );
        });
    });
  });
})(window.SNMP, jQuery);
