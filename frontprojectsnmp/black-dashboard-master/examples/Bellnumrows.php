 <?php
$con=mysqli_connect("localhost:3306","username","12345678","Device_Information");
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }

$sql="SELECT * FROM Alert where BellCount='1'";
$result = $con->query($sql);

echo $result->num_rows;



mysqli_close($con);
?> 
