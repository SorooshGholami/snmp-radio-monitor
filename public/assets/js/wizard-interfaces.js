/*
 * Shows the expected-speed box only for interfaces that have been ticked.
 */

$(document).ready(function () {
  $('.checkbox input[type="checkbox"]').on('change', function () {
    $(this).closest('.check').next('.inp').toggle(this.checked);
  }).trigger('change');
});
