<?php

session_start();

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

$signal = $_POST['signal'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

if ($_POST['signal'] == "") {
        // Could not get the data that should have been sent.
        exit('Please fill Signal Strength field!');

}

$signal = mysqli_real_escape_string($conn,$signal);

$signal = strip_tags(trim($signal));

$signal = htmlentities(htmlspecialchars($signal, ENT_QUOTES));

$errors = array();
if (strlen($signal) < 1 || strlen($signal) > 3) {
    $errors[] = "signal field should be min 1 characters and max 3 characters";
}
if (preg_match("/\s/", $signal)) {
    $errors[] = "signal field should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!@_-]/", $signal)) {
    $errors[] = "signal field should not contain any special characters";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}


$IP = $_SESSION["IP"];

$sql = "UPDATE Devices SET Choice_Signal_Strength='$signal' WHERE IP='$IP';";

if ($conn->query($sql) === TRUE) {
  echo "Inserted Successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

header( "refresh:1; url=./map.php" );

$conn->close();
session_unset($_SESSION["IP"]);

}
?>
