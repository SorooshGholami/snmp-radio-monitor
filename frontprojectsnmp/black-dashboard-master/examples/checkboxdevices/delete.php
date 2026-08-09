<?php
//delete.php
$connect = mysqli_connect("localhost:3306", "root", "12345678", "Device_Information");
if(isset($_POST["id"]))
{
 foreach($_POST["id"] as $id)
 {
  $query = "DELETE FROM Devices WHERE id = '".$id."'";
  mysqli_query($connect, $query);
 }
}
?>
