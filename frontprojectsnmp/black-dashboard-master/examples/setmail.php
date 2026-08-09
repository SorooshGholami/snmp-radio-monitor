<?php
 
$mail = $_POST["email"];

//use strip tags for prevention from sql enjection and xss attack.(striptags() remove php html xml tags.)
$mail = strip_tags(trim($mail));

//this section is for xss prevention
$mail = htmlentities(htmlspecialchars($mail, ENT_QUOTES));


if (filter_var($mail, FILTER_VALIDATE_EMAIL)) {

$myfile = fopen("email.txt", "w") or die("Unable to open file!");
fwrite($myfile, $mail);
fclose($myfile);
echo '<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-success alert-with-icon" role="alert" data-notify-position="top-center" style="display: inline-block; margin: 0px auto; position: fixed; transition: all 0.5s ease-in-out 0s; z-index: 1060; top: 20px; left: 0px; right: 0px;">
                  <span data-notify="icon" class="tim-icons icon-bell-55"></span>
                  <span data-notify="message">Email Upload Successfully.</span>
                </div>';

}
else { 
echo '<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-danger alert-with-icon" role="alert" data-notify-position="top-center" style="display: inline-block; margin: 0px auto; position: fixed; transition: all 0.5s ease-in-out 0s; z-index: 1060; top: 20px; left: 0px; right: 0px;">
                  <span data-notify="icon" class="tim-icons icon-bell-55"></span>
                  <span data-notify="message">Please Enter Valid Email Address.</span>
                </div>';
 
} 

?> 
