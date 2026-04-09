<?php
session_start();

$conn = mysqli_connect("localhost","root","","hostel");

if(!$conn){
    die("Connection Failed");
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM student WHERE student_id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name = $_POST['name'];
$gender = $_POST['gender'];
$course = $_POST['course'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$sql = "UPDATE student 
SET name='$name',
gender='$gender',
course='$course',
phone='$phone',
email='$email'
WHERE student_id='$id'";

mysqli_query($conn,$sql);

header("Location: view_students.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main">
<h1>Edit Student</h1>

<form method="POST" class="form-box">

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>">

<label>Gender</label>
<input type="text" name="gender" value="<?php echo $row['gender']; ?>">

<label>Course</label>
<input type="text" name="course" value="<?php echo $row['course']; ?>">

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<label>Email</label>
<input type="text" name="email" value="<?php echo $row['email']; ?>">

<button type="submit" name="update">Update Student</button>

</form>
</div>

</body>
</html>