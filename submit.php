<?php
require 'db.php';

$fields = ['first_name','last_name','dob','gender','email','phone','alt_phone','aadhaar',
'father_name','mother_name','nationality','religion','category','address1','address2',
'city','state','pincode','qualification','year_pass','percentage','course','skills','comments'];

$vals=[];
foreach($fields as $f){ $vals[$f] = $_POST[$f]; }

$sql="INSERT INTO applications(".implode(",", $fields).") VALUES(".str_repeat("?,",count($fields)-1)."?)";
$stmt=$conn->prepare($sql);
$stmt->bind_param(str_repeat("s",count($fields)), ...array_values($vals));
$stmt->execute();

echo "<script>alert('Registered');window.location='view.php';</script>";
