<?php require 'db.php';
$id=(int)$_GET['id'];
$conn->query("DELETE FROM applications WHERE id=$id");
header("Location: view.php");
