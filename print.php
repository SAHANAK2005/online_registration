<?php
require 'db.php';
$id=$_GET['id'];
$q=$conn->prepare("SELECT * FROM applications WHERE id=?");
$q->bind_param("i",$id);
$q->execute();
$r=$q->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Print</title>
<style>
body{font-family:Arial;padding:20px}
table{width:100%;border-collapse:collapse}
td{padding:6px;border-bottom:1px solid #ccc}
h2{text-align:center}
</style>
</head>
<body onload="window.print()">

<h2>Student Application</h2>
<table>
<?php foreach($r as $k=>$v){ if($k=='id') continue; ?>
<tr><td><b><?=ucwords(str_replace("_"," ",$k))?></b></td><td><?=$v?></td></tr>
<?php } ?>
</table>

</body>
</html>
