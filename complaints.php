<?php
session_start();
include "db_connect.php";

$result = mysqli_query($conn, "
    SELECT c.complaint_id, s.name AS student_name, c.description, c.complaint_date, c.status
    FROM complaint c
    JOIN student s ON c.student_id = s.student_id
    ORDER BY c.complaint_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main { margin-left:240px; padding:30px; font-family:Arial; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:12px; border:1px solid #ddd; text-align:center; }
        th { background:#001f4d; color:#fff; }
        tr:nth-child(even){ background:#f2f2f2; }
        h1 { margin-bottom:20px; color:#001f4d; }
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
    <h1>Complaints</h1>
    <table>
        <tr>
            <th>ID</th><th>Student Name</th><th>Description</th><th>Date</th><th>Status</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['complaint_id']; ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo $row['complaint_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>