<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}

include "db_connect.php";

$result = mysqli_query($conn, "SELECT * FROM student ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; }
        .sidebar {
            width: 220px; background: #001f4d; color: #fff;
            position: fixed; top:0; left:0; height:100%; padding-top:30px;
        }
        .sidebar h2 { text-align:center; margin-bottom:30px; }
        .sidebar ul { list-style:none; padding:0; }
        .sidebar ul li { padding:15px 20px; }
        .sidebar ul li a { color:#fff; text-decoration:none; display:block; }
        .sidebar ul li a:hover { background:#003366; border-radius:6px; }

        .main { margin-left:240px; padding:30px; }
        h1 { color:#001f4d; margin-bottom:20px; }

        table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 6px 15px rgba(0,0,0,0.1); }
        th, td { padding:12px; text-align:center; border:1px solid #ddd; }
        th { background:#001f4d; color:#fff; }
        tr:nth-child(even){ background:#f2f2f2; }
        tr:hover{ background:#dbe3f2; }

        .edit-btn {
            background:#1e88e5; color:white; padding:6px 12px;
            text-decoration:none; border-radius:5px; margin-right:5px;
        }
        .edit-btn:hover { background:#1565c0; }

        .delete-btn {
            background:#e53935; color:white; padding:6px 12px;
            text-decoration:none; border-radius:5px;
        }
        .delete-btn:hover { background:#b71c1c; }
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
    <h1>Student Records</h1>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Gender</th><th>Course</th>
            <th>Phone</th><th>Email</th><th>Actions</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['gender']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td>
                <a class="edit-btn" href="edit_student.php?id=<?php echo $row['student_id']; ?>">Edit</a>
                <a class="delete-btn" href="delete_student.php?id=<?php echo $row['student_id']; ?>" 
                   onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>