<?php
$host="localhost";
$user="root";
$pass="";
$db="online_registration";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    die("DB failed: ".$conn->connect_error);
}
?>
