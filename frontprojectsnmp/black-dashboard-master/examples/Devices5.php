<?php

session_start();
$host="localhost:3306";//host name
$username="root"; //database username
$word="12345678";//database word
$db_name="Device_Information";//database name
$tbl_name="Devices"; //table name
$con=mysqli_connect("$host", "$username", "$word","$db_name")or die("cannot connect");//connection string


$checkbox = $_POST['checkbox'];
$input = $_POST['input'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (isset($_POST['checkbox'], $_POST['input'])) {
$IP = $_SESSION["IP"];
$chk="";
$chk2="";

foreach ($checkbox as $ifname){

	 $chk .= $ifname.",";
}

foreach ($input as $ifspeed){

if(is_numeric($ifspeed) && $ifspeed != "" && $ifspeed > 0 && $ifspeed <= 1000 && $ifspeed == round($ifspeed, 0) && htmlentities(htmlspecialchars($ifspeed, ENT_QUOTES)) && mysqli_real_escape_string($con,$ifspeed) && strip_tags(trim($ifspeed))){

         $chk2 .= $ifspeed.",";
}
}

$in_ch=mysqli_query($con,"UPDATE Devices SET ChoiceIfName='$chk', ChoiceIfspeed='$chk2' WHERE IP='$IP';");

if($in_ch==1)
   {
      echo"Inserted Successfully";
      header( "refresh:1; url=./Devices6.php" );
   }
else
   {
      exit("Failed To Insert");
   }

shell_exec("./Devices2.sh $IP");
}

else {

exit("Please Select at least 1 Checkbox");

}
}
$conn->close();
session_unset($_SESSION["IP"]);

?>
