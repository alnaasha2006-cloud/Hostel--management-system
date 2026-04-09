<?php
session_start();
include "db_connect.php";

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $name       = $_POST['name'];
    $gender     = $_POST['gender'];
    $course     = $_POST['course'];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];

    $sql = "INSERT INTO student VALUES ('$student_id','$name','$gender','$course','$phone','$email')";
    mysqli_query($conn,$sql);
    header("Location: view_students.php"); exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="style.css">
<style>
    .main { margin-left:240px; padding:30px; font-family:Arial; }
    .form-container { background:#fff; padding:30px; border-radius:12px; max-width:500px; margin:auto; box-shadow:0 6px 15px rgba(0,0,0,0.2); }
    .form-container label { display:block; margin-top:15px; font-weight:bold; }
    .form-container input, .form-container select { width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #001f4d; }
    .form-container button { margin-top:20px; width:100%; padding:12px; background:#001f4d; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:16px; }
    .form-container button:hover { background:#003366; }
</style>
</head>
<body>

<div class="sidebar">
    <h2>Hostel Admin</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="add_student.php">Add Student</a></li>
        <li><a href="view_students.php">View Students</a></li>
        <li><a href="fees.php">Student Fees</a></li>
        <li><a href="add_visitor.php">Add Visitor</a></li>
        <li><a href="view_visitors.php">Visitor Records</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="main">
    <h1>Add New Student</h1>
    <div class="form-container">
        <form method="POST">
            <label>Student ID</label><input type="number" name="student_id" required>
            <label>Name</label><input type="text" name="name" required>
            <label>Gender</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <label>Course</label><input type="text" name="course" required>
            <label>Phone</label><input type="text" name="phone" required>
            <label>Email</label><input type="email" name="email" required>
            <button type="submit" name="submit">Add Student</button>
        </form>
    </div>
</div>
</body>
</html>