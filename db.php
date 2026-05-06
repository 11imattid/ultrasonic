<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "security_db";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){
    die("connection failed" .$conn->connect_error);
}
//else{
  //  die("connection successfully");
//}
?>