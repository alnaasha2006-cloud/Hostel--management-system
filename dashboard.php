<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}
include "db_connect.php";

// Stats
$total_students   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM student"))['total'] ?? 0;
$total_rooms      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM room"))['total'] ?? 0;
$available_rooms  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM room WHERE status='Available'"))['total'] ?? 0;
$total_visitors   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM visitor"))['total'] ?? 0;
$total_complaints = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaint"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Hostel Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; }
        .sidebar { width: 220px; background: #001f4d; color: #fff; position: fixed; top:0; left:0; height:100%; padding-top:30px; }
        .sidebar h2 { text-align:center; margin-bottom:30px; }
        .sidebar ul { list-style:none; padding:0; }
        .sidebar ul li { padding:15px; text-align:center; }
        .sidebar ul li a { color:#fff; text-decoration:none; display:block; }
        .sidebar ul li a:hover { background:#003366; border-radius:6px; }
        .main { margin-left: 240px; padding:30px; }
        .card { background:#fff; padding:20px; margin:15px; display:inline-block; width:220px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.2); text-align:center; }
        .card h3 { margin-bottom:15px; color:#001f4d; }
        .card p { font-size:24px; font-weight:bold; color:#001f4d; }
        .welcome { margin-bottom:30px; font-size:20px; color:#001f4d; }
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
    <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</div>
    <div class="card"><h3>Total Students</h3><p><?php echo $total_students; ?></p></div>
    <div class="card"><h3>Total Rooms</h3><p><?php echo $total_rooms; ?></p></div>
    <div class="card"><h3>Available Rooms</h3><p><?php echo $available_rooms; ?></p></div>
    <div class="card"><h3>Total Visitors</h3><p><?php echo $total_visitors; ?></p></div>
    <div class="card"><h3>Total Complaints</h3><p><?php echo $total_complaints; ?></p></div>
</div>

</body>
</html>