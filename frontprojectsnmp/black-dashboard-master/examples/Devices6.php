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
left:820px;
font-size:40px;
color:NavajoWhite;
}

.text1 {
position:absolute;
top:60px;
left:830px;
color:NavajoWhite;
}


* {
  box-sizing: border-box;
}

.inp {
  position: absolute;
  top:250px;
  left:825px;
  margin: auto;
  width: 100%;
  max-width: 280px;
  border-radius: 3px;
  overflow: hidden;
}
.inp .label {
  position: absolute;
  top: 20px;
  left: 12px;
  font-size: 16px;
  color: rgba(0, 0, 0, 0.5);
  font-weight: 500;
  transform-origin: 0 0;
  transform: translate3d(0, 0, 0);
  transition: all 0.2s ease;
  pointer-events: none;
}
.inp .focus-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.05);
  z-index: -1;
  transform: scaleX(0);
  transform-origin: left;
}
.inp input {
  -webkit-appearance: none;
  -moz-appearance: none;
       appearance: none;
  width: 100%;
  border: 0;
  font-family: inherit;
  padding: 16px 12px 0 12px;
  height: 56px;
  font-size: 16px;
  font-weight: 400;
  background: rgba(0, 0, 0, 0.02);
  box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.3);
  color: NavajoWhite;
  transition: all 0.15s ease;
}
.inp input:hover {
  background: rgba(0, 0, 0, 0.04);
  box-shadow: inset 0 -1px 0 rgba(0, 0, 0, 0.5);
}
.inp input:not(:-moz-placeholder-shown) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:not(:-ms-input-placeholder) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:not(:placeholder-shown) + .label {
  color: rgba(0, 0, 0, 0.5);
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:focus {
  background: rgba(0, 0, 0, 0.05);
  outline: none;
  box-shadow: inset 0 -2px 0 NavajoWhite;
}
.inp input:focus + .label {
  color: NavajoWhite;
  transform: translate3d(0, -12px, 0) scale(0.75);
}
.inp input:focus + .label + .focus-bg {
  transform: scaleX(1);
  transition: all 0.1s ease;
}

/* button style */
button {
  position: absolute;
  left:864px;
  top:340px;
  display: inline-block;
  cursor: pointer;
  outline: none;
  border: 0;
  vertical-align: middle;
  text-decoration: none;
  background: transparent;
  padding: 0;
  font-size: inherit;
  font-family: inherit;
}
button.learn-more {
  width: 12rem;
  height: auto;
}
button.learn-more .circle {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: relative;
  display: block;
  margin: 0;
  width: 3rem;
  height: 3rem;
  background: Sienna;
  border-radius: 1.625rem;
}
button.learn-more .circle .icon {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: absolute;
  top: 0;
  bottom: 0;
  margin: auto;
  background: SandyBrown;
}
button.learn-more .circle .icon.arrow {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  left: 0.625rem;
  width: 1.125rem;
  height: 0.125rem;
  background: none;
}
button.learn-more .circle .icon.arrow::before {
  position: absolute;
  content: "";
  top: -0.25rem;
  right: 0.0625rem;
  width: 0.625rem;
  height: 0.625rem;
  border-top: 0.125rem solid NavajoWhite;
  border-right: 0.125rem solid NavajoWhite;
  transform: rotate(45deg);
}
button.learn-more .button-text {
  transition: all 0.45s cubic-bezier(0.65, 0, 0.076, 1);
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  padding: 0.75rem 0;
  margin: 0 0 0 1.85rem;
  color: SandyBrown;
  font-weight: 700;
  line-height: 1.6;
  text-align: center;
  text-transform: uppercase;
}
button:hover .circle {
  width: 100%;
}
button:hover .circle .icon.arrow {
  background: NavajoWhite;
  transform: translate(1rem, 0);
}
button:hover .button-text {
  color: NavajoWhite;
}

@supports (display: grid) {
  body {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-gap: 0.625rem;
    grid-template-areas: ". main main ." ". main main .";
  }

  #container {
    grid-area: main;
    align-self: center;
    justify-self: center;
  }
}

#signal {
    color: NavajoWhite;
    position:absolute;
    top:161px;
    left:1070px;
    font-size:30px;
}

#signal2 {
    color: NavajoWhite;
    position:absolute;
    top:160px;
    left:830px;
    font-size:30px;
}

@media (min-width: 320px) and (max-width: 400px) {

.text {
top:0px;
left:90px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:60px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:260px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:70px;
font-size:24px;
}
.inp {
  top:190px;
  left:80px;
  width:200px;

}

.learn-more {
  top:280px;
  left:85px;
  width:200px;

}
}

@media (min-width: 401px) and (max-width: 480px) {

.text {
top:0px;
left:120px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:90px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:290px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:100px;
font-size:24px;
}
.inp {
  top:190px;
  left:110px;
  width:200px;

}

.learn-more {
  top:280px;
  left:115px;
  width:200px;

}
}

@media (min-width: 481px) and (max-width: 650px) and (orientation: landscape) {

.text {
top:0px;
left:230px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:200px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:400px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:210px;
font-size:24px;
}
.inp {
  top:190px;
  left:220px;
  width:200px;

}

.learn-more {
  top:280px;
  left:225px;
  width:200px;

}
}
@media (min-width: 651px) and (max-width: 700px) and (orientation: landscape) {

.text {
top:0px;
left:250px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:220px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:420px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:230px;
font-size:24px;
}
.inp {
  top:190px;
  left:240px;
  width:200px;

}

.learn-more {
  top:280px;
  left:245px;
  width:200px;

}
}

@media (min-width: 701px) and (max-width: 767px) and (orientation: landscape) {

.text {
top:0px;
left:280px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:250px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:450px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:260px;
font-size:24px;
}
.inp {
  top:190px;
  left:270px;
  width:200px;

}

.learn-more {
  top:280px;
  left:275px;
  width:200px;

}
}
@media (min-width: 768px) and (max-width: 790px) {


.text {
top:0px;
left:300px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:270px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:470px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:280px;
font-size:24px;
}
.inp {
  top:190px;
  left:290px;
  width:200px;

}

.learn-more {
  top:280px;
  left:295px;
  width:200px;

}
}

@media (min-width: 791px) and (max-width: 815px) {

.text {
top:0px;
left:310px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:280px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:480px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:290px;
font-size:24px;
}
.inp {
  top:190px;
  left:300px;
  width:200px;

}

.learn-more {
  top:280px;
  left:305px;
  width:200px;

}
}

@media (min-width: 816px) and (max-width: 880px) {

.text {
top:0px;
left:330px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:300px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:500px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:310px;
font-size:24px;
}
.inp {
  top:190px;
  left:320px;
  width:200px;

}

.learn-more {
  top:280px;
  left:325px;
  width:200px;

}
}

@media (min-width: 881px) and (max-width: 1024px) {

.text {
top:0px;
left:420px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:390px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:590px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:400px;
font-size:24px;
}
.inp {
  top:190px;
  left:410px;
  width:200px;

}

.learn-more {
  top:280px;
  left:415px;
  width:200px;

}
}

@media (min-width: 1024px) and (max-width: 1080px) and (orientation: landscape) {

.text {
top:0px;
left:420px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:390px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:590px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:400px;
font-size:24px;
}
.inp {
  top:190px;
  left:410px;
  width:200px;

}

.learn-more {
  top:280px;
  left:415px;
  width:200px;

}
}
@media (min-width: 1081px) and (max-width: 1199px) and (orientation: landscape) {

.text {
top:0px;
left:460px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:430px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:630px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:440px;
font-size:24px;
}
.inp {
  top:190px;
  left:450px;
  width:200px;

}

.learn-more {
  top:280px;
  left:465px;
  width:200px;

}
}

@media (min-width: 1200px) and (max-width: 1300px) and (orientation: landscape) {

.text {
top:0px;
left:530px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:500px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:700px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:510px;
font-size:24px;
}
.inp {
  top:190px;
  left:520px;
  width:200px;

}

.learn-more {
  top:280px;
  left:535px;
  width:200px;

}
}

@media (min-width: 1301px) and (max-width: 1800px) and (orientation: landscape) {

.text {
top:0px;
left:600px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:570px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:770px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:580px;
font-size:24px;
}
.inp {
  top:190px;
  left:590px;
  width:200px;

}

.learn-more {
  top:280px;
  left:605px;
  width:200px;

}
}

@media (min-width: 851px) and (max-width: 950px) and (orientation: landscape) {

.text {
top:0px;
left:360px;
font-size:25px;
color:NavajoWhite;
}

.text1 {
top:40px;
left:330px;
color:NavajoWhite;
font-size:22px;
}

#signal {
color: NavajoWhite;
top:121px;
left:530px;
font-size:24px;
}

#signal2 {
color: NavajoWhite;
top:120px;
left:340px;
font-size:24px;
}
.inp {
  top:190px;
  left:350px;
  width:200px;

}

.learn-more {
  top:280px;
  left:355px;
  width:200px;

}
}

</style>
<body>
<div class="context">
<h1 class="text">Signal Strength</h1>
<h2 class="text1">Feeling Calm And Safty!</h2>
</div>

<form action="Devices7.php" method="post">
<label for="inp" class="inp">
  <input type="text" id="inp" placeholder="&nbsp;" name="signal">
  <span class="label">Signal Strength</span>
  <span class="focus-bg"></span>
</label>

<div id="container">
  <button class="learn-more">
    <span class="circle" aria-hidden="true">
      <span class="icon arrow"></span>
    </span>
    <span class="button-text">Submit</span>
  </button>
</div>
</form>

</body>
</html>

<?php

$servername = "localhost:3306";
$username = "root";
$password = "12345678";
$dbname = "Device_Information";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$IP = $_SESSION["IP"];

//shell_exec("./Devices3.sh $IP");
shell_exec("./Devices3.sh $IP");

//sleep for 1 seconds
sleep(1);

$sql = "SELECT * from Devices WHERE IP='$IP' AND Signal_Strength IS NOT NULL";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "<p><strong id=\"signal2\">Signal Strength:</strong>&nbsp;<span id=\"signal\">".$row['Signal_Strength']."</span></p>"; //Works
  }
} else {
  echo "0 results";
}

$conn->close();
session_unset($_SESSION["IP"]);

?>
