<?php require "auth.php"; $conn=new mysqli("localhost","root","","online_registration");

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=applications.csv");

$out=fopen("php://output","w");
$res=$conn->query("SELECT * FROM applications");
while($row=$res->fetch_assoc()){ fputcsv($out,$row); }
