<?php

//you can use init_set() instead of editing php.ini file.

// **PREVENTING SESSION HIJACKING**
// Prevents javascript XSS attacks aimed to steal the session ID
ini_set('session.cookie_httponly', 1);

// **PREVENTING SESSION FIXATION**
// Session ID cannot be passed through URLs
ini_set('session.use_only_cookies', 1);

// **PREVENTING SESSION FIXATION**
ini_set( 'session.use_trans_sid', FALSE );

// disable error display
ini_set('display_errors', 0);

session_start();
// Change this to your connection info.
$DATABASE_HOST = 'localhost:3306';
$DATABASE_USER = 'username';
$DATABASE_PASS = '12345678';
$DATABASE_NAME = 'User_Information';
// Try and connect using the info above.
$con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
if ( mysqli_connect_errno() ) {
	// If there is an error with the connection, stop the script and display the error.
	exit('Failed to connect to MySQL: ' . mysqli_connect_error());
}

// If Sent Request is Post Then Continue.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

// Now we check if the data from the login form was submitted, isset() will check if the data exists.
   if ($_POST['username'] == "" || $_POST['password'] == "") {
        // Could not get the data that should have been sent.
        exit('Please fill both the username and password fields!');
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
$_POST['username'] = mysqli_real_escape_string($con,$_POST["username"]);
$_POST['password'] = mysqli_real_escape_string($con,$_POST["password"]);

//use strip tags for prevention from sql enjection and xss attack.(striptags() remove php html xml tags.)
$_POST['username'] = strip_tags(trim($_POST["username"]));
$_POST['password'] = strip_tags(trim($_POST["password"]));

//this section is for xss prevention
$_POST['username'] = htmlentities(htmlspecialchars($_POST['username'], ENT_QUOTES));
$_POST['password'] = htmlentities(htmlspecialchars($_POST['password'], ENT_QUOTES));
//end of xss prevention section

//this section is for if user try 3 time incorrect login, access disable for 5 minutes.
$ip = $_SERVER["REMOTE_ADDR"];
mysqli_set_charset($con, "utf8");
$iparg = escapeshellarg("$ip");
shell_exec("./insert.sh $iparg");
$result = mysqli_query($con, "SELECT COUNT(*) FROM `ip` WHERE `address` LIKE '$ip' AND `timestamp` > (now() - interval 5 minute)");
$count = mysqli_fetch_array($result, MYSQLI_NUM);

if($count[0] >= 3){

  echo "Your are allowed 3 attempts in 5 minutes";

}
else {


$errors = array();
if (strlen($_POST['username']) < 8 || strlen($_POST['username']) > 15) {
    $errors[] = "Username should be min 8 characters and max 15 characters";
}
if (preg_match("/\s/", $_POST['username'])) {
    $errors[] = "Username should not contain any white space";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['username'])) {
    $errors[] = "Username should not contain any special characters except @ or _";
}
if (!preg_match("/[@_]/", $_POST['username'])) {
    $errors[] = "Username should contain at least @ or _ special character";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
} 


$errors = array();
if (strlen($_POST['password']) < 8 || strlen($_POST['password']) > 15) {
    $errors[] = "Password should be min 8 characters and max 15 characters";
}
if (!preg_match("/\d/", $_POST['password'])) {
    $errors[] = "Password should contain at least one digit";
}
if (!preg_match("/[A-Z]/", $_POST['password'])) {
    $errors[] = "Password should contain at least one Capital Letter";
}
if (!preg_match("/[a-z]/", $_POST['password'])) {
    $errors[] = "Password should contain at least one small Letter";
}
if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!-]/", $_POST['password'])) {
    $errors[] = "Password should not contain any special characters except @ or _";
}
if (!preg_match("/[@_]/", $_POST['password'])) {
    $errors[] = "Password should contain at least @ or _ special character";
}
if (preg_match("/\s/", $_POST['password'])) {
    $errors[] = "Password should not contain any white space";
}

if ($errors) {
    foreach ($errors as $error) {
        echo $error . "\n";
    }
    die();
} 

// Prepare our SQL, preparing the SQL statement will prevent SQL injection.
if ($stmt = $con->prepare('SELECT id, password, firstLogin FROM accounts WHERE username = ?')) {
	// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
	$stmt->bind_param('s', hash('sha512',$_POST['username']));
	$stmt->execute();
	// Store the result so we can check if the account exists in the database.
	$stmt->store_result();
if ($stmt->num_rows > 0) {
	$stmt->bind_result($id, $password, $firstLogin);
	$stmt->fetch();

	$checkdbpassword = $password;
	$checkinputpassword = hash('sha512',$_POST['password']);
	// Account exists, now we verify the password.
	// Note: remember to use password_hash in your registration file to store the hashed passwords.
	if ($checkinputpassword === $checkdbpassword) {
		// Verification success! User has loggedin!
		// Create sessions so we know the user is logged in, they basically act like cookies but remember the data on the server.
		session_regenerate_id();
		$_SESSION['loggedin'] = TRUE;
		$_SESSION['name'] = $_POST['username'];
		$_SESSION['id'] = $id;
		$_SESSION['firstLogin'] = $firstLogin;

header('Location: /frontprojectsnmp/black-dashboard-master/examples/dashboard.php');

//if user(ip) successfully login delete his trys from database(from now to 5 minutes ago.)
if ($_SESSION['loggedin'] == 'TRUE')
{

shell_exec("./delete.sh $iparg");

}

//if user loggin for first time head to reset password page.
if ($_SESSION['firstLogin'] == 1)
		{

			header('Location: /frontprojectsnmp/reset-password.php');

					}
	} else {
		// Incorrect password

		echo 'Incorrect username or password!';

	}
} else {
	// Incorrect username


		echo 'Incorrect username or password';
}

	$stmt->close();
}
}
}
?>
