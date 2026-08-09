<?php
 $servername = "localhost:3306";
    $username = "username";
    $password = "12345678";
    try {
        $conn = new PDO("mysql:host=$servername;dbname=Device_Information", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        }
    catch(PDOException $e)
        {
        echo "Connection failed: " . $e->getMessage();
        }

$get_data = $conn->prepare("SELECT * FROM Chart where ramusagepercent is not null");
    $get_data->execute();
    if($get_data->rowCount()>0){
    while($value = $get_data->fetch(PDO::FETCH_OBJ)){
    $ramusagepercent = $value->ramusagepercent;
    $LastUpdate = $value->LastUpdate;
    $result_array[] = ['ramusagepercent'=>$ramusagepercent, 'LastUpdate'=>$LastUpdate];
    }
    echo json_encode($result_array);
    die();
    }

?>
