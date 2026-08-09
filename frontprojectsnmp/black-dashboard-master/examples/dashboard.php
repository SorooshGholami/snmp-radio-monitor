<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();

// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
	header('Location: /frontprojectsnmp/index.php');
	exit;
}

?>
<!--
=========================================================
* * Black Dashboard - v1.0.1
=========================================================

* Product Page: https://www.creative-tim.com/product/black-dashboard
* Copyright 2019 Creative Tim (https://www.creative-tim.com)


* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Black Dashboard
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <!-- Nucleo Icons -->
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link href="../assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="../assets/demo/demo.css" rel="stylesheet" />
  <link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body class="">
  <div class="wrapper">
    <div class="sidebar">
      <!--
        Tip 1: You can change the color of the sidebar using: data-color="blue | green | orange | red"
    -->
      <div class="sidebar-wrapper">
        <div class="logo">
          <a href="javascript:void(0)" class="simple-text logo-mini">
            
          </a>
          <a href="javascript:void(0)" class="simple-text logo-normal">
            Dashboard
          </a>
        </div>
        <ul class="nav">
          <li class="active ">
            <a href="./dashboard.php">
              <i class="tim-icons icon-chart-pie-36"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li>
            <a href="./icons.php">
              <i class="tim-icons icon-email-85"></i>
              <p>Set Mail</p>
            </a>
          </li>
          <li>
            <a href="./map.php">
              <i class="tim-icons icon-tablet-2"></i>
              <p>Devices</p>
            </a>
          </li>
        </ul>
      </div>
    </div>
    
    <div class="main-panel">
    
      <!-- Navbar -->

       
      <nav class="navbar navbar-expand-lg navbar-absolute navbar-transparent">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <div class="navbar-toggle d-inline">
              <button type="button" class="navbar-toggler">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </button>
            </div>
            <a class="navbar-brand" href="javascript:void(0)">Dashboard</a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
          <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ml-auto">
              <li class="search-bar input-group">

              <!-- ip, identity, date search box icon -->
                <button class="btn btn-link" id="search-button" data-toggle="modal" data-target="#searchModal"><i class="tim-icons icon-zoom-split" ></i>
                  <span class="d-lg-none d-md-block">Search</span>
                </button>

          <!-- Device Chart Information search box icon -->
<button class="btn btn-link" id="search-button" data-toggle="modal" data-target="#searchModall"><i class="tim-icons icon-chart-bar-32" style="left:7px;"></i>
                  <span class="d-lg-none d-md-block">Search</span>
                </button>
              </li>
               <!-- Bell section -->
              <li class="dropdown nav-item" style="margin-top:3px;">
                <a href="javascript:void(0)" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <div class="d-none d-lg-block d-xl-block"></div>
                  <i class="tim-icons icon-bell-55" id="BellNumber">0</i>
                  <p class="d-lg-none">
                    Notifications
                  </p>
                </a>


                 <script type="text/javascript">
 function loadDoc() {
  

  setInterval(function(){

   var xhttp = new XMLHttpRequest();
   xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
     document.getElementById("BellNumber").innerHTML = this.responseText;
    }
   };
   xhttp.open("POST", "Bellnumrows.php", true);
   xhttp.send();

  },1000);


 }
 loadDoc();
</script>
<!-- this section is for run bellupdate file that (change bell number) using ajax on click bell icon that has id "#BellNumber"  -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
 $(document).ready(function(){
        $("#BellNumber").click(function(){

            $.ajax({
                type: 'POST',
                url: 'bellupdate.php',
                success: function(data) {
                    $(this).load(data);

                }
            });
   });
});
</script>
<!-- this is the end of bell update using ajax  -->
<!-- this section is for handling checkbox delete system and bell table content in html file.(this file).(not in another php file)   -->

       <ul id="BellTable" class="dropdown-menu dropdown-menu-right dropdown-navbar">
        
   <?php
require './checkboxbelltable/dbconnect.php';
$query = mysqli_query($con, "SELECT * FROM Alert WHERE BellTable='1' ORDER BY id DESC");
?>
<form name="bulk_action" action="./checkboxbelltable/action.php" method="POST" onsubmit="return deleteConfirm();">
    <table class="table" style="text-align:center;border-collapse:separate;border-spacing:0.5em;font-family: small-caps bold 24px/1 sans-serif; font-weight: bold;">
        <thead>
        <tr>
            <th><input type="checkbox" name="select_all" id="select_all" value="" /></th>
<i id="refreshicon" class="fa fa-refresh fa-spin" style="color:Blue;font-size:24px;margin-left:16px;cursor:pointer;" onclick="return updateDiv()"></i>

            <th style="color:Fuchsia;">IP</th>
            <th style="color:Fuchsia;">Identity</th>
            <th style="color:Fuchsia;">CurrentPortSpeed</th>
            <th style="color:Fuchsia;">TruePortSpeed</th> 
            <th style="color:Fuchsia;">CurrentSignalStrength</th>
            <th style="color:Fuchsia;">TrueSignalStrength</th>
            <th style="color:Fuchsia;">LastUpdate</th>

        </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($query) > 0) {
            while($row = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td align="center"><input type="checkbox" name="checked_id[]" class="checkbox" value="<?php echo $row['id']; ?>"></td>
                    <td><?php echo $row['IP']; ?></td>
                    <td><?php echo $row['Identity']; ?></td>
                    <td><?php echo $row['CurrentPortSpeed']; ?></td>
                    <td><?php echo $row['TruePortSpeed']; ?></td>
                    <td><?php echo $row['CurrentSignalStrength']; ?></td>
                    <td><?php echo $row['TrueSignalStrength']; ?></td>
                    <td><?php echo $row['LastUpdate']; ?></td>

                </tr>
                <?php
            }
        }else{
            ?>
            <tr><td colspan="5">No records found.</td></tr>
        <?php } ?>
        </tbody>
    </table>
<center>
    <input style="top:-20px;" type="submit" class="btn btn-success btn-md" name="bulk_delete_submit" value="Delete" />

</center>
</form>

<script>
//this section is for load content each time on bell table on click refresh icon
function updateDiv()
{ 
    $("#BellTable").load("#BellTable #BellTable > *");
//we have the problem that when click on refresh icon on table then select all checkbox donot work but now with this piece of code its gonna work.
$("#BellTable").on('change','#select_all',function(){
 $(".checkbox").prop('checked', $(this).prop("checked"));
});
}
</script>
                </ul>
              </li>

<script type="text/javascript">
    function deleteConfirm(){
        var result = confirm("Are you sure to delete rows?");
        if (result) {
            return true;
        }else{
            return false;
        }
    }
    $(document).ready(function(){
        $('#select_all').on('click', function(){
            if (this.checked) {
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
        });
        $('.checkbox').on('click', function(){
            if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('#select_all').prop('checked', true);
            }else{
                $('#select_all').prop('checked', false);
            }
        });
    });
</script>
               <!-- End of handling Bell table content and checkbox delete system -->

               <!-- End of Bell section -->
              <li class="dropdown nav-item">
                <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <div class="photo">
                    <img src="../assets/img/anime3.png" alt="Profile Photo">
                  </div>
                  <b class="caret d-none d-lg-block d-xl-block"></b>
                  <p class="d-lg-none">
                    Log out
                  </p>
                </a>
                <ul class="dropdown-menu dropdown-navbar">
                  <li class="nav-link"><a href="../../reset-password.php" class="nav-item dropdown-item">Change Password</a></li>
                  <li class="dropdown-divider"></li>
                  <li class="nav-link"><a href="../../logout.php" class="nav-item dropdown-item">Log out</a></li>
                </ul>
              </li>
              <li class="separator d-lg-none"></li>
            </ul>
          </div>
        </div>
      </nav>
<!-- ip, identity, date search box -->
      <div class="modal modal-search fade" id="searchModal" tabindex="-1" role="dialog" aria-labelledby="searchModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div id="searchboxcolor" class="modal-content">
	  <form method="post">
            <div class="modal-header"> 
              <input name="search" type="text" class="form-control" id="inlineFormInputGroup" placeholder="IP | Identity | Date Ex: 2020-12-18">
	      <button name="submit" id="button1111" class="button1212">Search</button>
	       </form>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <i class="tim-icons icon-simple-remove"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

<!-- Device Chart Information search box -->
 <div class="modal modal-search fade" id="searchModall" tabindex="-1" role="dialog" aria-labelledby="searchModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div id="searchboxcolor2" class="modal-content">
          <form method="post">
            <div class="modal-header"> 
              <input name="search11" type="text" class="form-control" id="inlineFormInputGroup" placeholder="IP | Identity">
              <button name="submit11" id="button1111" class="button1212">Search</button>
               </form>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <i class="tim-icons icon-simple-remove"></i>
              </button>

            </div>
          </div>
        </div>
      </div>

      <!-- this is select box section -->

      <form method="post">
<div class="select">
  <select name="search1" id="slct">
    <option selected disabled>Time SearchBox</option>
    <option value="1">1:00</option>
    <option value="2">2:00</option>
    <option value="3">3:00</option>
    <option value="4">4:00</option>
    <option value="5">5:00</option>
    <option value="6">6:00</option>
    <option value="7">7:00</option>
    <option value="8">8:00</option>
    <option value="9">9:00</option>
    <option value="10">10:00</option>
    <option value="11">11:00</option>
    <option value="12">12:00</option>
    <option value="13">13:00</option>
    <option value="14">14:00</option>
    <option value="15">15:00</option>
    <option value="16">16:00</option>
    <option value="17">17:00</option>
    <option value="18">18:00</option>
    <option value="19">19:00</option>
    <option value="20">20:00</option>
    <option value="21">21:00</option>
    <option value="22">22:00</option>
    <option value="23">23:00</option>
    <option value="00">24:00</option>
  </select>
</div>
<button name="submit1" class="bubbly-button">Search</button>
</form>
      <!-- this is the end of select box section -->

      <!-- End Navbar -->
       
      <div class="content">
        <div class="row">
          <div class="col-12">
            <div class="card card-chart">
              <div class="card-header ">
                <div class="row">
                  <div class="col-sm-6 text-left">
                    <h5 class="card-category">Notification</h5>
                    <h2 class="card-title"><i class="tim-icons icon-bell-55 text-info"></i>Bell</h2>
                  </div>
                  <div class="col-sm-6">
                    <div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
<label class="btn btn-sm btn-info btn-simple active" id="btn111">
                        <input type="radio" name="options" checked>
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">60d</span>
                        <span class="d-block d-sm-none">
                          <div>60d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-info btn-simple" id="btn33">
                        <input type="radio" class="d-none d-sm-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">45d</span>
                        <span class="d-block d-sm-none">
                          <div>45d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-info btn-simple" id="btn44">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">30d</span>
                        <span class="d-block d-sm-none">
                          <div>30d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-info btn-simple" id="btn55">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">15d</span>
                        <span class="d-block d-sm-none">
                          <div>15d</div>
                        </span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="chartBig1"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
  <div class="col-lg-12">
            <div class="card card-chart">
              <div class="card-header">
                  <div class="col-sm-12">
<div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                      <label class="btn btn-sm btn-success btn-simple active" id="btn133">
                        <input type="radio" name="options" checked="">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Percent</span>
                        <span class="d-block d-sm-none">
                          <div>Percent</div>
                        </span>
                      </label>
                    </div>
</div>
                <h5 class="card-category">usage</h5>
                <h3 class="card-title"><i class="tim-icons icon-sound-wave  text-success"></i>RAM</h3>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="chartLineGreen"></canvas>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="card card-chart">
              <div class="card-header">
 <div class="col-sm-12">
<div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                      <label class="btn btn-sm btn-primary btn-simple active" id="">
                        <input type="radio" name="options" checked="">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Percent</span>
                        <span class="d-block d-sm-none">
                          <div>Percent</div>
                        </span>
                      </label>
                    </div>
</div>
                <h5 class="card-category">usage</h5>
                <h3 class="card-title"><i class="tim-icons icon-laptop text-primary"></i>CPU</h3>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="chartLinePurple"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>  
  <div class="fixed-plugin">
    <div class="dropdown show-dropdown">
      <a href="#" data-toggle="dropdown">
        <i class="fa fa-cog fa-2x"> </i>
      </a>
      <ul class="dropdown-menu">
        <li class="header-title"> Sidebar Background</li>
        <li class="adjustments-line">
          <a href="javascript:void(0)" class="switch-trigger background-color">
            <div class="badge-colors text-center">
              <span class="badge filter badge-primary active" data-color="primary"></span>
              <span class="badge filter badge-info" data-color="blue"></span>
              <span class="badge filter badge-success" data-color="green"></span>
            </div>
            <div class="clearfix"></div>
          </a>
        </li>
        <li class="adjustments-line text-center color-change">
          <span class="color-label">LIGHT MODE</span>
          <span class="badge light-badge mr-2"></span>
          <span class="badge dark-badge ml-2"></span>
          <span class="color-label">DARK MODE</span>
        </li>
      </ul>
    </div>
  </div>

  <!--   Core JS Files   -->
  <script src="../assets/js/core/jquery.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <!--  Google Maps Plugin    -->
  <!-- Place this tag in your head or just before your close body tag. -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->
  <script src="../assets/js/plugins/chartjs.min.js"></script>
  <!--  Notifications Plugin    -->
  <script src="../assets/js/plugins/bootstrap-notify.js"></script>
  <!-- Control Center for Black Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/black-dashboard.min.js?v=1.0.0"></script><!-- Black Dashboard DEMO methods, don't include it in your project! -->
  <script src="../assets/demo/demo.php"></script>
  <script>
    $(document).ready(function() {
      $().ready(function() {
        $sidebar = $('.sidebar');
        $navbar = $('.navbar');
        $main_panel = $('.main-panel');

        $full_page = $('.full-page');

        $sidebar_responsive = $('body > .navbar-collapse');
        sidebar_mini_active = true;
        white_color = false;

        window_width = $(window).width();

        fixed_plugin_open = $('.sidebar .sidebar-wrapper .nav li.active a p').html();



        $('.fixed-plugin a').click(function(event) {
          if ($(this).hasClass('switch-trigger')) {
            if (event.stopPropagation) {
              event.stopPropagation();
            } else if (window.event) {
              window.event.cancelBubble = true;
            }
          }
        });

        $('.fixed-plugin .background-color span').click(function() {
          $(this).siblings().removeClass('active');
          $(this).addClass('active');

          var new_color = $(this).data('color');

          if ($sidebar.length != 0) {
            $sidebar.attr('data', new_color);
          }

          if ($main_panel.length != 0) {
            $main_panel.attr('data', new_color);
          }

          if ($full_page.length != 0) {
            $full_page.attr('filter-color', new_color);
          }

          if ($sidebar_responsive.length != 0) {
            $sidebar_responsive.attr('data', new_color);
          }
        });

        $('.switch-sidebar-mini input').on("switchChange.bootstrapSwitch", function() {
          var $btn = $(this);

          if (sidebar_mini_active == true) {
            $('body').removeClass('sidebar-mini');
            sidebar_mini_active = false;
            blackDashboard.showSidebarMessage('Sidebar mini deactivated...');
          } else {
            $('body').addClass('sidebar-mini');
            sidebar_mini_active = true;
            blackDashboard.showSidebarMessage('Sidebar mini activated...');
          }

          // we simulate the window Resize so the charts will get updated in realtime.
          var simulateWindowResize = setInterval(function() {
            window.dispatchEvent(new Event('resize'));
          }, 180);

          // we stop the simulation of Window Resize after the animations are completed
          setTimeout(function() {
            clearInterval(simulateWindowResize);
          }, 1000);
        });

        $('.switch-change-color input').on("switchChange.bootstrapSwitch", function() {
          var $btn = $(this);

          if (white_color == true) {

            $('body').addClass('change-background');
            setTimeout(function() {
              $('body').removeClass('change-background');
              $('body').removeClass('white-content');
            }, 900);
            white_color = false;
          } else {

            $('body').addClass('change-background');
            setTimeout(function() {
              $('body').removeClass('change-background');
              $('body').addClass('white-content');
            }, 900);

            white_color = true;
          }


        });

        $('.light-badge').click(function() {
          $('body').addClass('white-content');
        });

        $('.dark-badge').click(function() {
          $('body').removeClass('white-content');
        });
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
      demo.initDashboardPageCharts();

    });
  </script>
  <script src="https://cdn.trackjs.com/agent/v3/latest/t.js"></script>
  <script>
    window.TrackJS &&
      TrackJS.install({
        token: "ee6fab19c5a04ac1a32a645abde4613a",
        application: "black-dashboard-free"
      });
  </script>
  
</body>

</html>

<?php

include "searchbox.php";
include "Timesearchbox.php";
include "chartsearchbox.php";

?>

<script>
//  this section is for preventing included php file from reload on page refresh using java script(like my side navbar in this project that open on every refresh).

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
         $(".alert").delay(1500).fadeOut("slow");
    </script>    
