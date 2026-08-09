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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$checkbox1=$_POST['Mikrotik'];
$checkbox2=$_POST['Mimosa'];
$input1=$_POST['input1'];
$input2=$_POST['input2'];
$input3=$_POST['input3'];

//this section is for that if no checkboxes selected exit and if 2 checkbox selected exit too.we use front validation, means that user cannot check 2 checkbox at same time.but this is for if front validation bypass.
$my_count2 = count($_POST['Mikrotik']);
$my_count3 = count($_POST['Mimosa']);

$my_count = $my_count2 + $my_count3;

if($my_count == 2 || $my_count == 0) {

exit("Select at least 1 checkboxes");
}

if(isset($_POST['Mikrotik'])){

 if ($_POST['input1'] == "" || $_POST['input2'] == "" || $_POST['input3'] == "") {
        // Could not get the data that should have been sent.
        exit('Please fill IP Address, SNMP Version And SNMP Community fields!');
}


if(!filter_var($input1, FILTER_VALIDATE_IP)) {

exit("'$input1' Not a valid IP address!");

}

$input1 = mysqli_real_escape_string($conn,$input1);
$input2 = mysqli_real_escape_string($conn,$input2);
$input3 = mysqli_real_escape_string($conn,$input3);

$input1 = strip_tags(trim($input1));
$input2 = strip_tags(trim($input2));
$input3 = strip_tags(trim($input3));

$input1 = htmlentities(htmlspecialchars($input1, ENT_QUOTES));
$input2 = htmlentities(htmlspecialchars($input2, ENT_QUOTES));
$input3 = htmlentities(htmlspecialchars($input3, ENT_QUOTES));

$errors = array();
if (strlen($input2) < 1 || strlen($input2) > 5) {
    $errors[] = "snmp version field should be min 1 characters and max 5 characters";
}
if (preg_match("/\s/", $input2)) {
    $errors[] = "snmp version field should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!@_-]/", $input2)) {
    $errors[] = "snmp version field should not contain any special characters";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

$errors = array();
if (strlen($input3) < 1 || strlen($input3) > 20) {
    $errors[] = "snmp community field should be min 20 characters and max 5 characters";
}
if (preg_match("/\s/", $input3)) {
    $errors[] = "snmp community field should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!]/", $input3)) {
    $errors[] = "snmp community field should not contain any special characters except '@_-.'";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

//this section is for if data exist in database donot insert it.
$sql="select count(*) as data1 from Devices where IP='$input1'";
$result=mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($result);

$a = $data['data1'];

if ($a >= 1) {

exit("Device Exist");

}

else {

$sql = "INSERT INTO Devices (IP, Brand, snmp_version, snmp_community)
VALUES ('$input1', '$checkbox1', '$input2', '$input3')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";

} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
}

}


elseif(isset($_POST['Mimosa'])){
 if ($_POST['input1'] == "" || $_POST['input2'] == "" || $_POST['input3'] == "") {
      // Could not get the data that should have been sent.
       exit('Please fill IP Address, SNMP Version And SNMP Community fields!');
}

if(!filter_var($input1, FILTER_VALIDATE_IP)) {

exit("'$input1' Not a valid IP address!");

}

$input1 = mysqli_real_escape_string($conn,$input1);
$input2 = mysqli_real_escape_string($conn,$input2);
$input3 = mysqli_real_escape_string($conn,$input3);

$input1 = strip_tags(trim($input1));
$input2 = strip_tags(trim($input2));
$input3 = strip_tags(trim($input3));

$input1 = htmlentities(htmlspecialchars($input1, ENT_QUOTES));
$input2 = htmlentities(htmlspecialchars($input2, ENT_QUOTES));
$input3 = htmlentities(htmlspecialchars($input3, ENT_QUOTES));

$errors = array();
if (strlen($input2) < 1 || strlen($input2) > 5) {
    $errors[] = "snmp version field should be min 1 characters and max 5 characters";
}
if (preg_match("/\s/", $input2)) {
    $errors[] = "snmp version field should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!@_-]/", $input2)) {
    $errors[] = "snmp version field should not contain any special characters";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

$errors = array();
if (strlen($input3) < 1 || strlen($input3) > 20) {
    $errors[] = "snmp community field should be min 20 characters and max 5 characters";
}
if (preg_match("/\s/", $input3)) {
    $errors[] = "snmp community field should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!]/", $input3)) {
    $errors[] = "snmp community field should not contain any special characters except '@_-.'";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

$sql="select count(*) as data2 from Devices where IP='$input1'";
$result=mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($result);

$b = $data['data2'];

if ($b >= 1) {

exit("Device Exist");

}

else {

$sql = "INSERT INTO Devices (IP, Brand, snmp_version, snmp_community)
VALUES ('$input1', '$checkbox2', '$input2', '$input3')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
}
}

header('Location: ./Devices3.php');


}

?>
