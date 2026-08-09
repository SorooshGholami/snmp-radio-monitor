<?php

if (isset($_POST["submit11"])) {

$str = $_POST["search11"];

//use strip tags for prevention from sql enjection and xss attack.(striptags() remove php html xml tags.)
$str = strip_tags(trim($str));

//this section is for xss prevention
$str = htmlentities(htmlspecialchars($str, ENT_QUOTES));

//checking whitespace and special character
if (preg_match("/\s/", $_POST['search11'])) {

die();

}

if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['search11'])) {

    die();
}

$host = 'localhost:3306';
        $user = 'username';
        $pass = '12345678';
        $db = 'Device_Information';
        $mysqli = new mysqli($host,$user,$pass,$db) or die($mysqli->error);

        $data1 = '';
        $data2 = '';
        $data3 = '';
        $data4 = '';
        $data5 = '';
        $data6 = '';
        $data7 = '';
        $data8 = '';
        $data9 = '';
        $data10 = '';
        $data11 = '';
        $data12 = '';
        $data13 = '';
        $data14 = '';
        $data15 = '';
        $data16 = '';
        $data17 = '';
        $data18 = '';
        $data19 = '';
        $data20 = '';
        $data21 = '';
        $data22 = '';
        $data23 = '';
        $data24 = '';
        $data25 = '';
        $data26 = '';
        $data27 = '';
        $data28 = '';




//i use multiple sql query for a problem. the problem is that chart show database null value as 0 and show 0 on chart.thats the reason that i use these multiple query and it will be ok.

        //query to get data from the table
        $sql = "SELECT * FROM Information where IP = '$str' OR Identity='$str' and PortSpeed IS NOT NULL";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
 if (mysqli_num_rows($result) > 0) {
    
        while ($row = mysqli_fetch_array($result)) {

                $data1 = $data1 . '"'. $row['PortSpeed'].'",';
                $data15 = $data15 . '"'. $row['LastUpdate'].'",';

        }

        $data1 = trim($data1,",");
        $data15 = trim($data15,",");

$sql = "SELECT * FROM Information where IP = '$str' OR Identity='$str' and SignalStrength IS NOT NULL";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data2 = $data2 . '"'. $row['SignalStrength'].'",';
                $data16 = $data16 . '"'. $row['LastUpdate'].'",';

        }

        $data2 = trim($data2,",");
        $data16 = trim($data16,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data3 = $data3 . '"'. $row['PortSpeed'].'",';
                $data17 = $data17 . '"'. $row['LastUpdate'].'",';
        }

        $data3 = trim($data3,",");
        $data17 = trim($data17,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data3 = $data3 . '"'. $row['PortSpeed'].'",';
                $data17 = $data17 . '"'. $row['LastUpdate'].'",';
        }

        $data3 = trim($data3,",");
        $data17 = trim($data17,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 5 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data4 = $data4 . '"'. $row['PortSpeed'].'",';
                $data18 = $data18 . '"'. $row['LastUpdate'].'",';
        }

        $data4 = trim($data4,",");
        $data18 = trim($data18,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 5 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data4 = $data4 . '"'. $row['PortSpeed'].'",';
                $data18 = $data18 . '"'. $row['LastUpdate'].'",';
        }

        $data4 = trim($data4,",");
        $data18 = trim($data18,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 4 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data5 = $data5 . '"'. $row['PortSpeed'].'",';
                $data19 = $data19 . '"'. $row['LastUpdate'].'",';
        }

        $data5 = trim($data5,",");
        $data19 = trim($data19,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 4 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data5 = $data5 . '"'. $row['PortSpeed'].'",';
                $data19 = $data19 . '"'. $row['LastUpdate'].'",';
        }

        $data5 = trim($data5,",");
        $data19 = trim($data19,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 3 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data6 = $data6 . '"'. $row['PortSpeed'].'",';
                $data20 = $data20 . '"'. $row['LastUpdate'].'",';
        }

        $data6 = trim($data6,",");
        $data20 = trim($data20,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 3 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data6 = $data6 . '"'. $row['PortSpeed'].'",';
                $data20 = $data20 . '"'. $row['LastUpdate'].'",';
        }

        $data6 = trim($data6,",");
        $data20 = trim($data20,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data7 = $data7 . '"'. $row['PortSpeed'].'",';
                $data21 = $data21 . '"'. $row['LastUpdate'].'",';
        }

        $data7 = trim($data7,",");
        $data21 = trim($data21,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data7 = $data7 . '"'. $row['PortSpeed'].'",';
                $data21 = $data21 . '"'. $row['LastUpdate'].'",';
        }

        $data7 = trim($data7,",");
        $data21 = trim($data21,",");

$sql = "select * from Information where IP = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data8 = $data8 . '"'. $row['PortSpeed'].'",';
                $data22 = $data22 . '"'. $row['LastUpdate'].'",';
        }

        $data8 = trim($data8,",");
        $data22 = trim($data22,",");

$sql = "select * from Information where Identity = '$str' and PortSpeed IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data8 = $data8 . '"'. $row['PortSpeed'].'",';
                $data22 = $data22 . '"'. $row['LastUpdate'].'",';
        }

        $data8 = trim($data8,",");
        $data22 = trim($data22,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data9 = $data9 . '"'. $row['SignalStrength'].'",';
                $data23 = $data23 . '"'. $row['LastUpdate'].'",';
        }

        $data9 = trim($data9,",");
        $data23 = trim($data23,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data9 = $data9 . '"'. $row['SignalStrength'].'",';
                $data23 = $data23 . '"'. $row['LastUpdate'].'",';
        }

        $data9 = trim($data9,",");
        $data23 = trim($data23,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 5 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data10 = $data10 . '"'. $row['SignalStrength'].'",';
                $data24 = $data24 . '"'. $row['LastUpdate'].'",';
        }

        $data10 = trim($data10,",");
        $data24 = trim($data24,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 5 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data10 = $data10 . '"'. $row['SignalStrength'].'",';
                $data24 = $data24 . '"'. $row['LastUpdate'].'",';
        }

        $data10 = trim($data10,",");
        $data24 = trim($data24,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 4 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data11 = $data11 . '"'. $row['SignalStrength'].'",';
                $data25 = $data25 . '"'. $row['LastUpdate'].'",';
        }

        $data11 = trim($data11,",");
        $data25 = trim($data25,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 4 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data11 = $data11 . '"'. $row['SignalStrength'].'",';
                $data25 = $data25 . '"'. $row['LastUpdate'].'",';
        }

        $data11 = trim($data11,",");
        $data25 = trim($data25,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 3 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data12 = $data12 . '"'. $row['SignalStrength'].'",';
                $data26 = $data26 . '"'. $row['LastUpdate'].'",';
        }

        $data12 = trim($data12,",");
        $data26 = trim($data26,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 3 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data12 = $data12 . '"'. $row['SignalStrength'].'",';
                $data26 = $data26 . '"'. $row['LastUpdate'].'",';
        }

        $data12 = trim($data12,",");
        $data26 = trim($data26,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data13 = $data13 . '"'. $row['SignalStrength'].'",';
                $data27 = $data27 . '"'. $row['LastUpdate'].'",';
        }

        $data13 = trim($data13,",");
        $data27 = trim($data27,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 2 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data13 = $data13 . '"'. $row['SignalStrength'].'",';
                $data27 = $data27 . '"'. $row['LastUpdate'].'",';
        }

        $data13 = trim($data13,",");
        $data27 = trim($data27,",");

$sql = "select * from Information where IP = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data14 = $data14 . '"'. $row['SignalStrength'].'",';
                $data28 = $data28 . '"'. $row['LastUpdate'].'",';
        }

        $data14 = trim($data14,",");
        $data28 = trim($data28,",");

$sql = "select * from Information where Identity = '$str' and SignalStrength IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data14 = $data14 . '"'. $row['SignalStrength'].'",';
                $data28 = $data28 . '"'. $row['LastUpdate'].'",';
        }

        $data14 = trim($data14,",");
        $data28 = trim($data28,",");

?>

<!-- my sidenavbar styles is on dashboard.css file. and i include it on this file. -->
<link rel="stylesheet" href="./dashboard.css" type="text/css">
  <div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>


<!-- This Section is for if user type ip or identity in input box, php return ip and identity of device on title of sidenavbar. --> 
<?php
$sql = "SELECT Identity FROM Information where IP='$str' LIMIT 1";
    $result = mysqli_query($mysqli, $sql);
while($row = mysqli_fetch_assoc($result)) {

$identity = $row['Identity'];

}

?>

<?php
$sql = "SELECT IP FROM Information where Identity='$str' LIMIT 1";
    $result = mysqli_query($mysqli, $sql);
while($row = mysqli_fetch_assoc($result)) {

$ip = $row['IP'];

}

?>

<link rel="stylesheet" href="./chartsearchbox.css" type="text/css">

<h3 id="div" class="charttable"><?php echo $str; ?></h3>
<h3 class="charttable"><?php echo $ip; ?></h3>
<h3 class="charttable"><?php echo $identity; ?></h3>

<!-- This Section is multiple button that onclick shows each day chart info. --> 
<div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                      <label class="btn btn-sm btn-success btn-simple active" id="btn1">
                        <input type="radio" name="options" checked="">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">7d</span>
                        <span class="d-block d-sm-none">
                          <div>7d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-success btn-simple" id="btn2">
                        <input type="radio" class="d-none d-sm-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">6d</span>
                        <span class="d-block d-sm-none">
                          <div>6d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-success btn-simple" id="btn3">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">5d</span>
                        <span class="d-block d-sm-none">
                          <div>5d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-success btn-simple" id="btn4">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">4d</span>
                        <span class="d-block d-sm-none">
                          <div>4d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-success btn-simple" id="btn5">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">3d</span>
                        <span class="d-block d-sm-none">
                          <div>3d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-success btn-simple" id="btn6">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">2d</span>
                        <span class="d-block d-sm-none">
                        <div>2d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-success btn-simple" id="btn7">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">1d</span>
                        <span class="d-block d-sm-none">
                          <div>1d</div>
                        </span>
                      </label>
                    </div>

<canvas id="myChart" width="1920" height="350"></canvas>
<script>
var ctx = document.getElementById('myChart').getContext('2d');

var myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php echo $data1; ?>],
        datasets: [{
            label: 'Port Speed',
            data: [<?php echo $data1; ?>],
            data2: [<?php echo $data15; ?>],
            backgroundColor: [
                '#0072ff'
            ],

        pointBackgroundColor: 'blue',
        borderDash: [],
        borderDashOffset: 0.0,
        pointBackgroundColor: '#00d6b4',
        pointBorderColor: 'rgba(255,255,255,0)',
        pointHoverBackgroundColor: '#00d6b4',
        pointHoverRadius: 5,
        pointRadius: 5,


            borderColor: [
                'blue'
            ],
            borderWidth: 4
        }]
    },
    options: {
                responsive: true,
 tooltips: {
 backgroundColor: '#f5f5f5',
        titleFontColor: '#333',
        bodyFontColor: '#666',
        bodySpacing: 4,
        xPadding: 12,
        mode: "nearest",
        intersect: 0,
        position: "nearest",

//this section is for set custom data on tooltip.

    callbacks: {
      label: function(tooltipItem, data) {
        console.log(data);
        console.log(tooltipItem);

        var label = data.datasets[tooltipItem.datasetIndex].data2[tooltipItem.index] || '';

        return label;
      }
    }
  },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

//this section is for update chartdata onclick on specific button.
$("#btn1").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data1; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data15; ?>];
    myChart.data.labels = [<?php echo $data1; ?>];
    myChart.update();
});

$("#btn2").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data3; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data17; ?>];
    myChart.data.labels = [<?php echo $data3; ?>];
    myChart.update();
});

$("#btn3").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data4; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data18; ?>];
    myChart.data.labels = [<?php echo $data4; ?>];
    myChart.update();
});

$("#btn4").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data5; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data19; ?>];
    myChart.data.labels = [<?php echo $data5; ?>];
    myChart.update();
});

$("#btn5").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data6; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data20; ?>];
    myChart.data.labels = [<?php echo $data6; ?>];
    myChart.update();
});

$("#btn6").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data7; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data21; ?>];
    myChart.data.labels = [<?php echo $data7; ?>];
    myChart.update();
});

$("#btn7").on("click", function() {
    myChart.data.datasets[0].data = [<?php echo $data8; ?>];
    myChart.data.datasets[0].data2 = [<?php echo $data22; ?>];
    myChart.data.labels = [<?php echo $data8; ?>];
    myChart.update();
});


</script>

<!-- This Section is multiple button that onclick shows each day chart info. --> 
<div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                      <label class="btn btn-sm btn-danger btn-simple active" id="btn8">
                        <input type="radio" name="options" checked="">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">7d</span>
                        <span class="d-block d-sm-none">
                          <div>7d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-danger btn-simple" id="btn9">
                        <input type="radio" class="d-none d-sm-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">6d</span>
                        <span class="d-block d-sm-none">
                          <div>6d</div>
                        </span>
                      </label>
                      <label class="btn btn-sm btn-danger btn-simple" id="btn10">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">5d</span>
                        <span class="d-block d-sm-none">
                          <div>5d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-danger btn-simple" id="btn11">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">4d</span>
                        <span class="d-block d-sm-none">
                          <div>4d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-danger btn-simple" id="btn12">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">3d</span>
                        <span class="d-block d-sm-none">
                          <div>3d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-danger btn-simple" id="btn13">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">2d</span>
                        <span class="d-block d-sm-none">
                          <div>2d</div>
                        </span>
                      </label>
 <label class="btn btn-sm btn-danger btn-simple" id="btn14">
                        <input type="radio" class="d-none" name="options">
                        <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">1d</span>
                        <span class="d-block d-sm-none">
                          <div>1d</div>
                        </span>
                      </label>
                    </div>


<canvas id="myChart2" width="1920" height="350"></canvas>
<script>
var ctx = document.getElementById('myChart2').getContext('2d');

var myChart2 = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php echo $data2; ?>],
        datasets: [{
            label: 'Signal Strength',
            data: [<?php echo $data2; ?>],
            data2: [<?php echo $data16; ?>],
            backgroundColor: [
                '#dd5e89'
            ],

      pointBackgroundColor: 'blue',
        borderDash: [],
        borderDashOffset: 0.0,
        pointBackgroundColor: 'blue',
        pointBorderColor: 'rgba(255,255,255,0)',
        pointHoverRadius: 5,
        pointRadius: 5,

            borderColor: [
                '#f7bb97'
            ],
            borderWidth: 4
        }]
    },
    options: {
                responsive: true,

tooltips: {
backgroundColor: '#f5f5f5',
        titleFontColor: '#333',
        bodyFontColor: '#666',
        bodySpacing: 4,
        xPadding: 12,
        mode: "nearest",
        intersect: 0,
        position: "nearest",

    callbacks: {
      label: function(tooltipItem, data) {
        console.log(data);
        console.log(tooltipItem);

        var label = data.datasets[tooltipItem.datasetIndex].data2[tooltipItem.index] || '';

        return label;
      }
    }
  },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

$("#btn8").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data2; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data16; ?>];
    myChart2.data.labels = [<?php echo $data2; ?>];
    myChart2.update();
});
$("#btn9").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data9; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data23; ?>];
    myChart2.data.labels = [<?php echo $data9; ?>];
    myChart2.update();
});
$("#btn10").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data10; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data24; ?>];
    myChart2.data.labels = [<?php echo $data10; ?>];
    myChart2.update();
});
$("#btn11").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data11; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data25; ?>];
    myChart2.data.labels = [<?php echo $data11; ?>];
    myChart2.update();
});
$("#btn12").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data12; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data26; ?>];
    myChart2.data.labels = [<?php echo $data12; ?>];
    myChart2.update();
});
$("#btn13").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data13; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data27; ?>];
    myChart2.data.labels = [<?php echo $data13; ?>];
    myChart2.update();
});
$("#btn14").on("click", function() {
    myChart2.data.datasets[0].data = [<?php echo $data14; ?>];
    myChart2.data.datasets[0].data2 = [<?php echo $data28; ?>];
    myChart2.data.labels = [<?php echo $data14; ?>];
    myChart2.update();
});


</script>
</div>

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "100%";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}
</script>

<script>openNav();</script>


<?php
 
}
else {
echo '<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-warning alert-with-icon" role="alert" data-notify-position="top-center" style="display: inline-block; margin: 0px auto; position: fixed; transition: all 0.5s ease-in-out 0s; z-index: 1060; top: 20px; left: 0px; right: 0px;">
                  <span data-notify="icon" class="tim-icons icon-bell-55"></span>
                  <span data-notify="message">Value doesn,t exist.</span>
                </div>';

}
}

?>
