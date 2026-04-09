<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}

include "db_connect.php";

$result = mysqli_query($conn, "
    SELECT v.visitor_id, v.visitor_name, v.relation, v.visit_date, s.name AS student_name 
    FROM visitor v
    JOIN student s ON v.student_id = s.student_id
    ORDER BY v.visit_date DESC
") or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Records</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main { margin-left: 220px; padding: 30px; font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #001f4d; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        h1 { margin-bottom: 20px; color: #001f4d; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Hostel Admin</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="add_student.php">Add Student</a></li>
        <li><a href="view_students.php">View Students</a></li>
        <li><a href="fees.php">Fees</a></li>
        <li><a href="add_visitor.php">Add Visitor</a></li>
        <li><a href="view_visitors.php">Visitor Records</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="main">
    <h1>Visitor Records</h1>
    <table>
        <tr>
            <th>Visitor ID</th>
            <th>Visitor Name</th>
            <th>Relation</th>
            <th>Student Name</th>
            <th>Visit Date</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['visitor_id']; ?></td>
                <td><?php echo htmlspecialchars($row['visitor_name']); ?></td>
                <td><?php echo htmlspecialchars($row['relation']); ?></td>
                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                <td><?php echo $row['visit_date']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>