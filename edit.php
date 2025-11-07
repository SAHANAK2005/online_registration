<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){ die("Invalid ID"); }

// Fetch record
$stmt = $conn->prepare("SELECT * FROM applications WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if(!$r){ die("Record not found"); }

// Handle update
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
$fields = ['first_name','last_name','dob','gender','email','phone','alt_phone','aadhaar',
'father_name','mother_name','nationality','religion','category','address1','address2',
'city','state','pincode','qualification','year_pass','percentage','course','skills','comments'];

$vals = [];
foreach($fields as $f){ $vals[] = $_POST[$f]; }

$bindTypes = str_repeat("s", count($fields)) . "i"; // all string + id integer
$sql = "UPDATE applications SET " . implode("=?,", $fields) . "=? WHERE id=?";

$stmt2 = $conn->prepare($sql);

// add id at end
$vals[] = $id;

$stmt2->bind_param($bindTypes, ...$vals);
$stmt2->execute();

echo "<script>alert('✅ Updated Successfully'); window.location='view.php';</script>";
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Application</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Edit Student Application</h2>

<form method="POST">

<label>First Name</label>
<input name="first_name" value="<?=$r['first_name']?>" required oninput="onlyLetters(this)">

<label>Last Name</label>
<input name="last_name" value="<?=$r['last_name']?>" required oninput="onlyLetters(this)">

<label>Date of Birth</label>
<input type="date" name="dob" value="<?=$r['dob']?>" required>

<label>Gender</label>
<select name="gender">
<option><?=$r['gender']?></option><option>Male</option><option>Female</option><option>Other</option>
</select>

<label>Email</label>
<input type="email" name="email" value="<?=$r['email']?>" required>

<label>Phone</label>
<input name="phone" maxlength="10" value="<?=$r['phone']?>" required oninput="onlyDigits(this)">

<label>Alt Phone</label>
<input name="alt_phone" maxlength="10" value="<?=$r['alt_phone']?>" oninput="onlyDigits(this)">

<label>Aadhaar</label>
<input name="aadhaar" maxlength="12" value="<?=$r['aadhaar']?>" required oninput="onlyDigits(this)">

<label>Father Name</label>
<input name="father_name" value="<?=$r['father_name']?>" required oninput="onlyLetters(this)">

<label>Mother Name</label>
<input name="mother_name" value="<?=$r['mother_name']?>" required oninput="onlyLetters(this)">

<label>Nationality</label>
<input name="nationality" value="<?=$r['nationality']?>" required oninput="onlyLetters(this)">

<label>Religion</label>
<input name="religion" value="<?=$r['religion']?>" oninput="onlyLetters(this)">

<label>Category</label>
<select name="category">
<option><?=$r['category']?></option><option>General</option><option>OBC</option><option>SC</option><option>ST</option>
</select>

<label>Address Line 1</label>
<input name="address1" value="<?=$r['address1']?>" required>

<label>Address Line 2</label>
<input name="address2" value="<?=$r['address2']?>">

<label>City</label>
<input name="city" value="<?=$r['city']?>" required oninput="onlyLetters(this)">

<label>State</label>
<input name="state" value="<?=$r['state']?>" required oninput="onlyLetters(this)">

<label>Pincode</label>
<input name="pincode" maxlength="6" value="<?=$r['pincode']?>" required oninput="onlyDigits(this)">

<label>Qualification</label>
<input name="qualification" value="<?=$r['qualification']?>" required>

<label>Passing Year</label>
<input type="number" name="year_pass" value="<?=$r['year_pass']?>" required>

<label>Percentage</label>
<input name="percentage" value="<?=$r['percentage']?>" required>

<label>Course</label>
<select name="course">
<option><?=$r['course']?></option><option>BCA</option><option>B.Sc IT</option><option>B.Com</option><option>MCA</option><option>M.Tech</option><option>B.Tech CSE</option>
</select>

<label>Skills</label>
<select name="skills">
<option><?=$r['skills']?></option><option>HTML</option><option>CSS</option><option>PHP</option><option>JavaScript</option><option>Python</option><option>MySQL</option>
</select>

<label>Comments</label>
<input name="comments" value="<?=$r['comments']?>">

<button type="submit">Update</button>
<a href="view.php" class="btn back">Back</a>

</form>
</div>

<script>
function onlyLetters(x){ x.value=x.value.replace(/[^A-Za-z ]/g,''); }
function onlyDigits(x){ x.value=x.value.replace(/[^0-9]/g,''); }
</script>

</body>
</html>
