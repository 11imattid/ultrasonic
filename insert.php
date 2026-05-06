<?php
include 'db.php';
if (isset($_GET['distance']) && isset($_GET['zone'])){
    $distance = $_GET['distance'];
    $zone = $_GET['zone'];
    $sql = "insert into readings (distance,zone) values('$distance','$zone')";
    if ($conn->query($sql) === TRUE){
        echo " New record created successfully";
    }
    else {
        echo "error:" .$conn->error;
    }
    } 
$conn->close();

?>