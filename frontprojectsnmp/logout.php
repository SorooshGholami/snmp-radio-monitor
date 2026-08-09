<?php
session_start();
//for Preventing From Session hijaking and Session fixation use sesion unset and session destroy together.
session_unset();
session_destroy();
// Redirect to the login page:
header('Location: ./index.php');
?>
