<?php
	/* Database connection settings */
	$host = 'localhost:3306';
	$user = 'username';
	$pass = '12345678';
	$db = 'Device_Information';
	$mysqli = new mysqli($host,$user,$pass,$db) or die($mysqli->error);

        $data4 = '';
        $data5 = '';
        $data6 = '';
        $data7 = '';
        $data8 = '';
        $data9 = '';
        $data10 = '';
        $data11 = '';


//i use multiple sql query for a problem. the problem is that chart show database null value as 0 and show 0 on chart.thats the reason that i use these multiple query and it will be ok.

	//query to get data from the table

$sql = "SELECT * FROM `Chart` where bellnumber IS NOT NULL";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data4 = $data4 . '"'. $row['bellnumber'] .'",';
                $data5 = $data5 . '"'. $row['LastUpdate'] .'",';


        }

        $data4 = trim($data4,",");
        $data5 = trim($data5,",");


$sql = "SELECT * FROM `Chart` where bellnumber IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 45 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data6 = $data6 . '"'. $row['bellnumber'] .'",';
                $data9 = $data9 . '"'. $row['LastUpdate'] .'",';

        }

        $data6 = trim($data6,",");
        $data9 = trim($data9,",");


$sql = "SELECT * FROM `Chart` where bellnumber IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data7 = $data7 . '"'. $row['bellnumber'] .'",';
                $data10 = $data10 . '"'. $row['LastUpdate'] .'",';

        }

        $data7 = trim($data7,",");
        $data10 = trim($data10,",");


$sql = "SELECT * FROM `Chart` where bellnumber IS NOT NULL and `LastUpdate` >= DATE_SUB(CURDATE(), INTERVAL 15 DAY)";
    $result = mysqli_query($mysqli, $sql);

        //loop through the returned data
        while ($row = mysqli_fetch_array($result)) {

                $data8 = $data8 . '"'. $row['bellnumber'] .'",';
                $data11 = $data11 . '"'. $row['LastUpdate'] .'",';

        }

        $data8 = trim($data8,",");
        $data11 = trim($data11,",");


?>

type = ['primary', 'info', 'success', 'warning', 'danger'];

demo = {
  initPickColor: function() {
    $('.pick-class-label').click(function() {
      var new_class = $(this).attr('new-class');
      var old_class = $('#display-buttons').attr('data-class');
      var display_div = $('#display-buttons');
      if (display_div.length) {
        var display_buttons = display_div.find('.btn');
        display_buttons.removeClass(old_class);
        display_buttons.addClass(new_class);
        display_div.attr('data-class', new_class);
      }
    });
  },

  initDocChart: function() {
    chartColor = "#FFFFFF";

    // General configuration for the charts with Line gradientStroke
    gradientChartOptionsConfiguration = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },
      tooltips: {
        bodySpacing: 4,
        mode: "nearest",
        intersect: 0,
        position: "nearest",
        xPadding: 10,
        yPadding: 10,
        caretPadding: 10
      },
      responsive: true,
      scales: {
        yAxes: [{
          display: 0,
          gridLines: 0,
          ticks: {
            display: false
          },
          gridLines: {
            zeroLineColor: "transparent",
            drawTicks: false,
            display: false,
            drawBorder: false
          }
        }],
        xAxes: [{
          display: 0,
          gridLines: 0,
          ticks: {
            display: false
          },
          gridLines: {
            zeroLineColor: "transparent",
            drawTicks: false,
            display: false,
            drawBorder: false
          }
        }]
      },
      layout: {
        padding: {
          left: 0,
          right: 0,
          top: 15,
          bottom: 15
        }
      }
    };

    ctx = document.getElementById('lineChartExample').getContext("2d");

    gradientStroke = ctx.createLinearGradient(500, 0, 100, 0);
    gradientStroke.addColorStop(0, '#80b6f4');
    gradientStroke.addColorStop(1, chartColor);

    gradientFill = ctx.createLinearGradient(0, 170, 0, 50);
    gradientFill.addColorStop(0, "rgba(128, 182, 244, 0)");
    gradientFill.addColorStop(1, "rgba(249, 99, 59, 0.40)");

    myChart = new Chart(ctx, {
      type: 'line',
      responsive: true,
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [{
          label: "Active Users",
          borderColor: "#f96332",
          pointBorderColor: "#FFF",
          pointBackgroundColor: "#f96332",
          pointBorderWidth: 2,
          pointHoverRadius: 4,
          pointHoverBorderWidth: 1,
          pointRadius: 4,
          fill: true,
          backgroundColor: gradientFill,
          borderWidth: 2,
          data: [542, 480, 430, 550, 530, 453, 380, 434, 568, 610, 700, 630]
        }]
      },
      options: gradientChartOptionsConfiguration
    });
  },

  initDashboardPageCharts: function() {

    gradientChartOptionsConfigurationWithTooltipBlue = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },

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
      responsive: true,
      scales: {
        yAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.0)',
            zeroLineColor: "transparent",
          },
          ticks: {
            suggestedMin: 0,
            suggestedMax: 100,
            stepSize: 20,
            padding: 20,
            fontColor: "#9a9a9a"
          }
        }],

        xAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            padding: 20,
            fontColor: "#9a9a9a"
          }
        }]
      }
    };

    gradientChartOptionsConfigurationWithTooltipPurple = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },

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
      responsive: true,
      scales: {
        yAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.0)',
            zeroLineColor: "transparent",
          },
          ticks: {
            suggestedMin: 0,
            suggestedMax: 100,
            stepSize: 20,
            padding: 20,
            fontColor: "#9a9a9a"
          }
        }],

        xAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(225,78,202,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            padding: 20,
            fontColor: "#9a9a9a"
          }
        }]
      }
    };

    gradientChartOptionsConfigurationWithTooltipOrange = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },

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
      responsive: true,
      scales: {
        yAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.0)',
            zeroLineColor: "transparent",
          },
          ticks: {
            suggestedMin: 0,
            suggestedMax: 100,
            stepSize: 20,
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }],

        xAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }]
      }
    };

    gradientChartOptionsConfigurationWithTooltipGreen = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },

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
      responsive: true,
      scales: {
        yAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.0)',
            zeroLineColor: "transparent",
          },
          ticks: {
            suggestedMin: 0,
            suggestedMax: 100,
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }],

        xAxes: [{
          barPercentage: 1.6,
          gridLines: {
            drawBorder: false,
            color: 'rgba(0,242,195,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }]
      }
    };


    gradientBarChartConfiguration = {
      maintainAspectRatio: false,
      legend: {
        display: false
      },

      tooltips: {
        backgroundColor: '#f5f5f5',
        titleFontColor: '#333',
        bodyFontColor: '#666',
        bodySpacing: 4,
        xPadding: 12,
        mode: "nearest",
        intersect: 0,
        position: "nearest"
      },
      responsive: true,
      scales: {
        yAxes: [{

          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            suggestedMin: 0,
            suggestedMax: 120,
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }],

        xAxes: [{

          gridLines: {
            drawBorder: false,
            color: 'rgba(29,140,248,0.1)',
            zeroLineColor: "transparent",
          },
          ticks: {
            padding: 20,
            fontColor: "#9e9e9e"
          }
        }]
      }
    };

    var ctx = document.getElementById("chartLinePurple").getContext("2d");

    var gradientStroke = ctx.createLinearGradient(0, 230, 0, 50);

    gradientStroke.addColorStop(1, 'rgba(72,72,176,0.2)');
    gradientStroke.addColorStop(0.2, 'rgba(72,72,176,0.0)');
    gradientStroke.addColorStop(0, 'rgba(119,52,169,0)'); //purple colors

    var data = {
      labels: [],
      datasets: [{
        label: "Usage",
        fill: true,
        backgroundColor: gradientStroke,
        borderColor: 'deeppink',
        borderWidth: 3,
        borderDash: [],
        borderDashOffset: 0.0,
        pointBackgroundColor: 'deeppink',
        pointBorderColor: 'rgba(255,255,255,0)',
        pointHoverBackgroundColor: '#d048b6',
        pointBorderWidth: 20,
        pointHoverRadius: 4,
        pointHoverBorderWidth: 15,
        pointRadius: 4,
        data: [],
        data2: [],
      }]
    };

    var myChart = new Chart(ctx, {
      type: 'line',
      data: data,
      options: gradientChartOptionsConfigurationWithTooltipPurple
    });

var getData = function() {
  $.ajax({
    url: '../assets/demo/data/data.php',
    method: "GET",
    success: function(data) {
    var data = JSON.parse(data);
    var cpuusage = [];
    var LastUpdate = [];
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
       for(var i in data) {
        cpuusage.push(data[i].cpuusage);
        LastUpdate.push(data[i].LastUpdate);

    }

 myChart.data.labels.push(data[i].cpuusage);
      myChart.data.datasets[0].data.push(data[i].cpuusage);
      myChart.data.datasets[0].data2.push(data[i].LastUpdate);

      // add new label and data point to chart's underlying data structures

      // re-render the chart

      myChart.update();

//shifting lable and data. means that donot allow to show more than 15 data. 
if ( myChart.data.labels.length > 15){

 myChart.data.labels.shift();
          myChart.data.datasets[0].data.shift();
          myChart.data.datasets[0].data2.shift();


      myChart.update();


}

    }
  });
};

// get new data every 3 seconds
setInterval(getData, 2000);


    var ctxGreen = document.getElementById("chartLineGreen").getContext("2d");

    var gradientStroke = ctx.createLinearGradient(0, 230, 0, 50);

    gradientStroke.addColorStop(1, 'rgba(66,134,121,0.15)');
    gradientStroke.addColorStop(0.4, 'rgba(66,134,121,0.0)'); //green colors
    gradientStroke.addColorStop(0, 'rgba(66,134,121,0)'); //green colors

    var data = {
      labels: [],
      datasets: [{
        label: "Usage",
        fill: true,
        backgroundColor: gradientStroke,
        borderColor: '#00d6b4',
        borderWidth: 3,
        borderDash: [],
        borderDashOffset: 0.0,
        pointBackgroundColor: '#00d6b4',
        pointBorderColor: 'rgba(255,255,255,0)',
        pointHoverBackgroundColor: '#00d6b4',
        pointBorderWidth: 20,
        pointHoverRadius: 4,
        pointHoverBorderWidth: 15,
        pointRadius: 4,
        data: [],
        data2: [],
      }]
    };

    var myChart2 = new Chart(ctxGreen, {
      type: 'line',
      data: data,
      options: gradientChartOptionsConfigurationWithTooltipGreen

    });

var getData2 = function() {
  $.ajax({
    url: '../assets/demo/data/data2.php',
    method: "GET",
    success: function(data) {
    var data = JSON.parse(data);
    var ramusagepercent = [];
    var LastUpdate = [];
      // process your data to pull out what you plan to use to update the chart
      // e.g. new label and a new data point
       for(var i in data) {
        ramusagepercent.push(data[i].ramusagepercent);
        LastUpdate.push(data[i].LastUpdate);

    }

 myChart2.data.labels.push(data[i].ramusagepercent);
      myChart2.data.datasets[0].data.push(data[i].ramusagepercent);
      myChart2.data.datasets[0].data2.push(data[i].LastUpdate);

      // add new label and data point to chart's underlying data structures

      // re-render the chart
      myChart2.update();

//shifting lable and data. means that donot allow to show more than 15 data.
if ( myChart2.data.labels.length > 15){

 myChart2.data.labels.shift();
          myChart2.data.datasets[0].data.shift();
          myChart2.data.datasets[0].data2.shift();


      myChart2.update();


}

    }
  });
};

// get new data every 3 seconds
setInterval(getData2, 2000);

    var chart_labels = [<?php echo $data4; ?>];
    var chart_data = [<?php echo $data4; ?>];

    var ctx = document.getElementById("chartBig1").getContext('2d');

    var gradientStroke = ctx.createLinearGradient(0, 230, 0, 50);

 gradientStroke.addColorStop(1, 'rgba(29,140,248,0.2)');
    gradientStroke.addColorStop(0.4, 'rgba(29,140,248,0.0)');
    gradientStroke.addColorStop(0, 'rgba(29,140,248,0)'); //blue colors


    var config = {
      type: 'line',
      data: {
        labels: chart_labels,
        datasets: [{
          label: "Number of Notify",
          fill: true,
          backgroundColor: gradientStroke,
          borderColor: '#1f8ef1',
          borderWidth: 3,
          borderDash: [],
          borderDashOffset: 0.0,
          pointBackgroundColor: '#1f8ef1',
          pointBorderColor: 'rgba(255,255,255,0)',
          pointBorderWidth: 20,
          pointHoverRadius: 4,
          pointHoverBorderWidth: 15,
          pointRadius: 4,
          data: chart_data,
          data2: [<?php echo $data5; ?>],
        }]
      },
      options: gradientChartOptionsConfigurationWithTooltipBlue
    };

 var myChartData = new Chart(ctx, config);
    $("#btn111").click(function() {
      var chart_data = [<?php echo $data4; ?>];
      var data = myChartData.config.data;
      data.datasets[0].data = chart_data;
      data.datasets[0].data2 = [<?php echo $data5; ?>];
      data.labels = [<?php echo $data4; ?>];
      myChartData.update();
    });

    $("#btn33").click(function() {
      var chart_data = [<?php echo $data6; ?>];
      var data = myChartData.config.data;
      data.datasets[0].data = chart_data;
      data.datasets[0].data2 = [<?php echo $data9; ?>];
      data.labels = [<?php echo $data6; ?>];
      myChartData.update();
    });

    $("#btn44").click(function() {
      var chart_data = [<?php echo $data7; ?>];
      var data = myChartData.config.data;
      data.datasets[0].data = chart_data;
      data.datasets[0].data2 = [<?php echo $data10; ?>];
      data.labels = [<?php echo $data7; ?>];
      myChartData.update();
    });

    $("#btn55").click(function() {
      var chart_data = [<?php echo $data8; ?>];
      var data = myChartData.config.data;
      data.datasets[0].data = chart_data;
      data.datasets[0].data2 = [<?php echo $data11; ?>];
      data.labels = [<?php echo $data8; ?>];
      myChartData.update();
    });
  },

  initGoogleMaps: function() {
    var myLatlng = new google.maps.LatLng(40.748817, -73.985428);
    var mapOptions = {
      zoom: 13,
      center: myLatlng,
      scrollwheel: false, //we disable de scroll over the map, it is a really annoing when you scroll through page
      styles: [{
          "elementType": "geometry",
          "stylers": [{
            "color": "#1d2c4d"
          }]
        },
        {
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#8ec3b9"
          }]
        },
        {
          "elementType": "labels.text.stroke",
          "stylers": [{
            "color": "#1a3646"
          }]
        },
        {
          "featureType": "administrative.country",
          "elementType": "geometry.stroke",
          "stylers": [{
            "color": "#4b6878"
          }]
        },
        {
          "featureType": "administrative.land_parcel",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#64779e"
          }]
        },
        {
          "featureType": "administrative.province",
          "elementType": "geometry.stroke",
          "stylers": [{
            "color": "#4b6878"
          }]
        },
        {
          "featureType": "landscape.man_made",
          "elementType": "geometry.stroke",
          "stylers": [{
            "color": "#334e87"
          }]
        },
        {
          "featureType": "landscape.natural",
          "elementType": "geometry",
          "stylers": [{
            "color": "#023e58"
          }]
        },
        {
          "featureType": "poi",
          "elementType": "geometry",
          "stylers": [{
            "color": "#283d6a"
          }]
        },
        {
          "featureType": "poi",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#6f9ba5"
          }]
        },
        {
          "featureType": "poi",
          "elementType": "labels.text.stroke",
          "stylers": [{
            "color": "#1d2c4d"
          }]
        },
        {
          "featureType": "poi.park",
          "elementType": "geometry.fill",
          "stylers": [{
            "color": "#023e58"
          }]
        },
        {
          "featureType": "poi.park",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#3C7680"
          }]
        },
        {
          "featureType": "road",
          "elementType": "geometry",
          "stylers": [{
            "color": "#304a7d"
          }]
        },
        {
          "featureType": "road",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#98a5be"
          }]
        },
        {
          "featureType": "road",
          "elementType": "labels.text.stroke",
          "stylers": [{
            "color": "#1d2c4d"
          }]
        },
        {
          "featureType": "road.highway",
          "elementType": "geometry",
          "stylers": [{
            "color": "#2c6675"
          }]
        },
        {
          "featureType": "road.highway",
          "elementType": "geometry.fill",
          "stylers": [{
            "color": "#9d2a80"
          }]
        },
        {
          "featureType": "road.highway",
          "elementType": "geometry.stroke",
          "stylers": [{
            "color": "#9d2a80"
          }]
        },
        {
          "featureType": "road.highway",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#b0d5ce"
          }]
        },
        {
          "featureType": "road.highway",
          "elementType": "labels.text.stroke",
          "stylers": [{
            "color": "#023e58"
          }]
        },
        {
          "featureType": "transit",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#98a5be"
          }]
        },
        {
          "featureType": "transit",
          "elementType": "labels.text.stroke",
          "stylers": [{
            "color": "#1d2c4d"
          }]
        },
        {
          "featureType": "transit.line",
          "elementType": "geometry.fill",
          "stylers": [{
            "color": "#283d6a"
          }]
        },
        {
          "featureType": "transit.station",
          "elementType": "geometry",
          "stylers": [{
            "color": "#3a4762"
          }]
        },
        {
          "featureType": "water",
          "elementType": "geometry",
          "stylers": [{
            "color": "#0e1626"
          }]
        },
        {
          "featureType": "water",
          "elementType": "labels.text.fill",
          "stylers": [{
            "color": "#4e6d70"
          }]
        }
      ]
    };

    var map = new google.maps.Map(document.getElementById("map"), mapOptions);

    var marker = new google.maps.Marker({
      position: myLatlng,
      title: "Hello World!"
    });

    // To add the marker to the map, call setMap();
    marker.setMap(map);
  },

  showNotification: function(from, align) {
    color = Math.floor((Math.random() * 4) + 1);

    $.notify({
      icon: "tim-icons icon-bell-55",
      message: "Welcome to <b>Black Dashboard</b> - a beautiful freebie for every web developer."

    }, {
      type: type[color],
      timer: 8000,
      placement: {
        from: from,
        align: align
      }
    });
  }

};
