<?php
session_start();
require 'dbconnect.php';
if (isset($_POST['bulk_delete_submit'])) {
    $idArr = $_POST['checked_id'];
    foreach($idArr as $id){
          $rowarg = escapeshellarg("$id");
          shell_exec("../deletephp.sh $rowarg");
    }
    $_SESSION['success_msg'] = 'Users have been deleted successfully.';
    header('Location: ../dashboard.php');
}
?>
