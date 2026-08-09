<?php
$dbHost = 'localhost:3306' ;
$dbUser = 'username' ;
$dbPass = '12345678' ;
$dbName = 'Device_Information' ;
$con = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName) ;
if(!$con){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
