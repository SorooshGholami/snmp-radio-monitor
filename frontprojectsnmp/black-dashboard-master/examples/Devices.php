<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();

// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
        header('Location: /frontprojectsnmp/index.php');
        exit;
}

?>

<!DOCTYPE html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Black Dashboard
  </title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <link href="./Devices.css" rel="stylesheet" />
</head>
<html>
<body>

<div class="background">
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
  <span></span>
</div>

<div class="context">
<h1 class="text">Add Your Devices To Start</h1>
<h2 class="text1">We are always ahead!</h2>
<h2 class="text2"> Brand:</h2>
<form class="needs-validation" id="form1" action="Devices2.php" method="post">
  <input id="checkbox" type="checkbox" name="Mikrotik" value="Mikrotik" />
  <label for="checkbox" id="label">Mikrotik</label>
  <input id="checkbox2" type="checkbox" name="Mimosa" value="Mimosa" />
  <label for="checkbox2" id="label2">Mimosa</label>
<h2 class="text3"> Device:</h2>
    </div>
<label for="inp" class="inp" id="inp1">
  <input type="text" id="inp" placeholder="&nbsp;" name="input1">
  <span class="label">IP Address</span>
  <span class="focus-bg"></span>
</label>
<label for="inp" class="inp" id="inp2">
  <input type="text" id="inp" placeholder="&nbsp;" name="input2">
  <span class="label">SNMP Version</span>
  <span class="focus-bg"></span>
</label>
<label for="inp" class="inp" id="inp3">
  <input type="text" id="inp" placeholder="&nbsp;" name="input3">
  <span class="label">SNMP Community</span>
  <span class="focus-bg"></span>
</label>
<div class="wrapper">
  <a id="button1" href="javascript:;" onclick="document.getElementById('form1').submit();">Continue</a>
</div>
</form>
</body>
</html>

<script>
$(document).ready(function(){
$('input[type="checkbox"]').on('change', function() {
   $('input[type="checkbox"]').not(this).prop('checked', false);
});
});
</script>
