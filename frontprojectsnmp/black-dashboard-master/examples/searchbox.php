<?php

$con = new PDO("mysql:host=localhost:3306;dbname=Device_Information",'username','12345678');

$con->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

if (isset($_POST["submit"])) {

$str = $_POST["search"];

//use strip tags for prevention from sql enjection and xss attack.(striptags() remove php html xml tags.)
$str = strip_tags(trim($str));

//this section is for xss prevention
$str = htmlentities(htmlspecialchars($str, ENT_QUOTES));


//checking whitespace and special character
if (preg_match("/\s/", $_POST['search'])) {

die();

}

if(preg_match("/[\'^£$%&*()}{#~?><>,|=+!]/", $_POST['search'])) {

    die();
}

	$sth = $con->prepare("SELECT * FROM `Information` WHERE IP='$str' OR Identity='$str' OR DATE(LastUpdate) = DATE('$str')");

	$sth->setFetchMode(PDO:: FETCH_OBJ);

	$sth -> execute();

if($row = $sth->rowCount())
	foreach( $sth as $row ) {

		?>

    <!-- this is side navigation bar section with its java script code -->
<!-- my sidenavbar styles is on dashboard.css file. and i include it on this file. -->
<link rel="stylesheet" href="CSS/dashboard.css" type="text/css">
  <div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
<!-- this is for showing tabel content on sidebar**** -->
<table class="table" id="table12" style="color:red;text-align:center;width:auto;border-collapse:separate;border-spacing:0.5em;font-family: small-caps bold 24px/1 sans-serif; font-weight: bold;">
                        <tr>
                                <th>IP</th>
                                <th>Identity</th>
                                <th>SignalStrength</th> 
                                <th>PortSpeed</th>
                                <th>LastUpdate</th>
                        </tr>
                        <tr style="color:red;">
                                <td><?php echo $row->IP; ?></td>
                                <td><?php echo $row->Identity;?></td>
                                <td><?php echo $row->SignalStrength;?></td>
                                <td><?php echo $row->PortSpeed;?></td>
                                <td><?php echo $row->LastUpdate;?></td>

                        </tr>

</div>


<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "100%";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}
</script>

<script>openNav();</script>
		

<?php
 }
		else{
echo '<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-danger alert-with-icon" role="alert" data-notify-position="top-center" style="display: inline-block; margin: 0px auto; position: fixed; transition: all 0.5s ease-in-out 0s; z-index: 1060; top: 20px; left: 0px; right: 0px;">
                  <span data-notify="icon" class="tim-icons icon-bell-55"></span>
                  <span data-notify="message">Value doesn,t exist.</span>
                </div>';


		}
}
?>
