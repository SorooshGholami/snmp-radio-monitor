<?php
session_start();

$DATABASE_HOST = 'localhost:3306';
$DATABASE_USER = 'username';
$DATABASE_PASS = '12345678';
$DATABASE_NAME = 'User_Information';
// Try and connect using the info above.
$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
if ( mysqli_connect_errno() ) {
	// If there is an error with the connection, stop the script and display the error.
	exit('Failed to connect to MySQL: ' . mysqli_connect_error());
}
//if input values are empty exit. else continue.//
    if ($_POST['previouspassword'] == "" || $_POST['newpassword'] == "" ||  $_POST['confirmnewpassword'] == "") {
	// Could not get the data that should have been sent.
	exit('Please fill the Current Password and New Password and Confirm New Password fields!');
}

//this section is for csrf token
    if (hash_equals($_SESSION['token'], $_POST['token'])) {
  // (B1) EXPIRED
  if (time() >= $_SESSION['token-expire']) {
    exit("Token expired. Please reload form.");
  }
  // (B2) OK - PROCEED
  else {
    // DO YOUR PROCESSING
    unset($_SESSION['token']);
    unset($_SESSION['token-expire']);
  }
}

// (C) INVALID TOKEN
else { exit("INVALID TOKEN"); }
//end of csrf token section

//Escaping string helps in removing special characters for use in SQL statements. It also takes into account current charset of the connection.
$_POST['previouspassword'] = mysqli_real_escape_string($conn,$_POST["previouspassword"]);
$_POST['newpassword'] = mysqli_real_escape_string($conn,$_POST["newpassword"]);
$_POST['confirmnewpassword'] = mysqli_real_escape_string($conn,$_POST["confirmnewpassword"]);

//use strip tags for prevention from sql enjection and xss attack.(striptags() remove php html xml tags.)
$_POST['previouspassword'] = strip_tags(trim($_POST["previouspassword"]));
$_POST['newpassword'] = strip_tags(trim($_POST["newpassword"]));
$_POST['confirmnewpassword'] = strip_tags(trim($_POST["confirmnewpassword"]));

//this section is for xss prevention
$_POST['previouspassword'] = htmlentities(htmlspecialchars($_POST['previouspassword'], ENT_QUOTES));
$_POST['newpassword'] = htmlentities(htmlspecialchars($_POST['newpassword'], ENT_QUOTES));
$_POST['confirmnewpassword'] = htmlentities(htmlspecialchars($_POST['confirmnewpassword'], ENT_QUOTES));
//end of xss prevention section


$errors = array();
if (strlen($_POST['previouspassword']) < 8 || strlen($_POST['previouspassword']) > 15) {
    $errors[] = "Current Password field should be min 8 characters and max 15 characters";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['previouspassword'])) {
    $errors[] = "Current Password field should not contain any special characters except @ or _";
}
if (preg_match("/\s/", $_POST['previouspassword'])) {
    $errors[] = "Current Password field should not contain any white space";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

$errors = array();
if (strlen($_POST['newpassword']) < 8 || strlen($_POST['newpassword']) > 15) {
    $errors[] = "New Password field should be min 8 characters and max 15 characters";
}
if (!preg_match("/\d/", $_POST['newpassword'])) {
    $errors[] = "New Password field should contain at least one digit";
}
if (!preg_match("/[A-Z]/", $_POST['newpassword'])) {
    $errors[] = "New Password field should contain at least one Capital Letter";
}
if (!preg_match("/[a-z]/", $_POST['newpassword'])) {
    $errors[] = "New Password field should contain at least one small Letter";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['newpassword'])) {
    $errors[] = "New Password field should not contain any special characters except @ or _";
}
if (!preg_match("/[@_]/", $_POST['newpassword'])) {
    $errors[] = "New Password field should contain at least @ or _ special character";
}
if (preg_match("/\s/", $_POST['newpassword'])) {
    $errors[] = "New Password field should not contain any white space";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

$errors = array();
if (strlen($_POST['confirmnewpassword']) < 8 || strlen($_POST['confirmnewpassword']) > 15) {
    $errors[] = "Confirm New Password field should be min 8 characters and max 15 characters";
}
if (!preg_match("/\d/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should contain at least one digit";
}
if (!preg_match("/[A-Z]/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should contain at least one Capital Letter";
}
if (!preg_match("/[a-z]/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should contain at least one small Letter";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should not contain any special characters except @ or _";
}
if (!preg_match("/[@_]/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should contain at least @ or _ special character";
}
if (preg_match("/\s/", $_POST['confirmnewpassword'])) {
    $errors[] = "Confirm New Password field should not contain any white space";
}
 if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
}

else {

$username = hash('sha512',$_SESSION['name']);
$previouspassword = $_POST['previouspassword'];
$newpassword = $_POST['newpassword'];
$confirmnewpassword = $_POST['confirmnewpassword'];

$sql = "SELECT password FROM accounts WHERE username='$username'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
 // output data of each row
 while($row = $result->fetch_assoc()) {
  $checkrow = $row['password'];
 }
}

$hashpassword = hash('sha512',$previouspassword);
$hashpassword1 = hash('sha512',$newpassword);
$passwordarg = escapeshellarg($hashpassword1);
$usernamearg = escapeshellarg($username);

if($hashpassword == $checkrow && $newpassword == $confirmnewpassword ) {
shell_exec("./updatephp.sh $passwordarg $usernamearg");

echo "Password Changed Sucessfully";
header('Location: /frontprojectsnmp/index.php');

} else{
 echo 'Invalid Current Password or New Password or Confirm New Password';
}


$conn->close();
session_unset();
session_destroy();

}
?>
