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
<html>
<head>
<meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    Black Dashboard
  </title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>

<style>

@import url('https://fonts.googleapis.com/css?family=Exo:400,700');

body {
      background: linear-gradient(to right, Sienna, Chocolate); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    font-family: 'Exo', sans-serif;
    font-weight: bold;
}

.text {
position:absolute;
top:0px;
left:865px;
font-size:40px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:60px;
left:830px;
color:NavajoWhite;
}

</style>
<body>

<div class="context">
<h1 class="text">Port Speed</h1>
<h2 class="text1">Always full of creativity!</h2>
</div>

</body>
</html>

<?php
include "Devices4.php";
?>
