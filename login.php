<?php
session_start();
if($_SERVER['REQUEST_METHOD']=="POST"){
 if($_POST['u']=="admin" && $_POST['p']=="admin123"){
  $_SESSION['admin']=1;
  header("Location: view.php");
  exit;
 }
 echo "<script>alert('Wrong Login');</script>";
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body><div class="container">
<h2>Admin Login</h2>
<form method="post">
<label>Username</label><input name="u">
<label>Password</label><input type="password" name="p">
<br><br><button>Login</button>
</form>
</div></body></html>
