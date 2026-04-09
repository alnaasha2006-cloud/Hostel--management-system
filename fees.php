<?php
session_start();
include "db_connect.php";

// Default conditions
$condition = "";
$order = "ORDER BY f.payment_date DESC";

// Filter by status
if(isset($_GET['status']) && $_GET['status'] != ""){
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $condition = "WHERE f.status = '$status'";
}

// Sort pending first
if(isset($_GET['sort']) && $_GET['sort'] == "pending_first"){
    $order = "ORDER BY (f.status='Pending') DESC";
}

// Query
$query = "
    SELECT f.payment_id, s.name AS student_name, f.amount, f.payment_date, f.status
    FROM fees f
    JOIN student s ON f.student_id = s.student_id
    $condition
    $order
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Fees</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { margin:0; }
        .main { margin-left:240px; padding:30px; font-family:Arial; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:12px; border:1px solid #ddd; text-align:center; }
        th { background:#001f4d; color:#fff; }
        tr:nth-child(even){ background:#f2f2f2; }
        h1 { margin-bottom:20px; color:#001f4d; }

        .filter-box {
            margin-bottom:20px;
            padding:10px;
            background:#f9f9f9;
            border-radius:8px;
        }

        select, button {
            padding:8px;
            margin-right:10px;
        }

        button {
            background:#001f4d;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover {
            background:#003399;
        }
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
    <h1>Student Fee Records</h1>

    <!-- Filter + Sort -->
    <div class="filter-box">
        <form method="GET">
            <label>Filter:</label>
            <select name="status">
                <option value="">All</option>
                <option value="Pending" <?php if(isset($_GET['status']) && $_GET['status']=="Pending") echo "selected"; ?>>Pending</option>
                <option value="Paid" <?php if(isset($_GET['status']) && $_GET['status']=="Paid") echo "selected"; ?>>Paid</option>
            </select>

            <label>Sort:</label>
            <select name="sort">
                <option value="">Default</option>
                <option value="pending_first" <?php if(isset($_GET['sort']) && $_GET['sort']=="pending_first") echo "selected"; ?>>Pending First</option>
            </select>

            <button type="submit">Apply</button>
        </form>
    </div>

    <!-- Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Amount</th>
            <th>Payment Date</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr style="background-color: <?php echo ($row['status']=='Pending') ? '#ffcccc' : ''; ?>">
            <td><?php echo $row['payment_id']; ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo $row['amount']; ?></td>
            <td><?php echo $row['payment_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>