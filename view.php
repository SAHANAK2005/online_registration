<?php require 'db.php'; $res=$conn->query("SELECT * FROM applications ORDER BY id DESC"); ?>
<!DOCTYPE html>
<html>
<head>
<title>Records</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container table-wrap">
<h2>Student Records</h2>
<a href="index.php" class="btn back">+ Add New</a>

<table>
<tr>
<th>ID</th><th>Name</th><th>Phone</th><th>Course</th><th>Skills</th><th>Actions</th>
</tr>

<?php while($r=$res->fetch_assoc()){ ?>
<tr>
<td><?=$r['id']?></td>
<td><?=$r['first_name']." ".$r['last_name']?></td>
<td><?=$r['phone']?></td>
<td><?=$r['course']?></td>
<td><?=$r['skills']?></td>
<td>
<a class="btn edit" href="edit.php?id=<?=$r['id']?>">Edit</a>
<a class="btn del" href="delete.php?id=<?=$r['id']?>" onclick="return confirm('Delete?')">Delete</a>
<a class="btn print" href="print.php?id=<?=$r['id']?>" target="_blank">Print</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
