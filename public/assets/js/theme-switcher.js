/*
 * The theme's sidebar colour picker and light/dark toggle.
 *
 * This was pasted inline into the bottom of three pages, identically each
 * time. It is theme behaviour with no application logic in it, so it belongs
 * in a file the pages link to.
 */

$(document).ready(function () {
  var $sidebar = $('.sidebar');
  var $mainPanel = $('.main-panel');
  var $fullPage = $('.full-page');
  var $sidebarResponsive = $('body > .navbar-collapse');

  var sidebarMiniActive = true;
  var whiteColor = false;

  // Clicking inside the settings panel should not close it.
  $('.fixed-plugin a').on('click', function (event) {
    if ($(this).hasClass('switch-trigger')) {
      event.stopPropagation();
    }
  });

  $('.fixed-plugin .background-color span').on('click', function () {
    $(this).siblings().removeClass('active');
    $(this).addClass('active');

    var newColor = $(this).data('color');

    [$sidebar, $mainPanel, $sidebarResponsive].forEach(function ($element) {
      if ($element.length) {
        $element.attr('data', newColor);
      }
    });
    if ($fullPage.length) {
      $fullPage.attr('filter-color', newColor);
    }
  });

  $('.switch-sidebar-mini input').on('switchChange.bootstrapSwitch', function () {
    if (sidebarMiniActive) {
      $('body').removeClass('sidebar-mini');
      sidebarMiniActive = false;
      blackDashboard.showSidebarMessage('Sidebar mini deactivated...');
    } else {
      $('body').addClass('sidebar-mini');
      sidebarMiniActive = true;
      blackDashboard.showSidebarMessage('Sidebar mini activated...');
    }

    // Nudge the charts to re-measure while the sidebar animates.
    var resizing = setInterval(function () {
      window.dispatchEvent(new Event('resize'));
    }, 180);
    setTimeout(function () {
      clearInterval(resizing);
    }, 1000);
  });

  $('.switch-change-color input').on('switchChange.bootstrapSwitch', function () {
    $('body').addClass('change-background');
    setTimeout(function () {
      $('body').removeClass('change-background');
      $('body').toggleClass('white-content', !whiteColor);
    }, 900);
    whiteColor = !whiteColor;
  });

  $('.light-badge').on('click', function () {
    $('body').addClass('white-content');
  });

  $('.dark-badge').on('click', function () {
    $('body').removeClass('white-content');
  });
});
