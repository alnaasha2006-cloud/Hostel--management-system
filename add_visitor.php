<?php
session_start();
if(!isset($_SESSION['logged_in'])){
    header("Location: login.php");
    exit();
}

include "db_connect.php";

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit'])){
    $student_id   = $_POST['student_id'];
    $visitor_name = $_POST['visitor_name'];
    $relation     = $_POST['relation'];
    $visit_date   = $_POST['visit_date'];

    $query = "INSERT INTO visitor(student_id, visitor_name, visit_date, relation) 
              VALUES ('$student_id', '$visitor_name', '$visit_date', '$relation')";

    if(mysqli_query($conn, $query)){
        header("Location: view_visitors.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch students for dropdown
$students_result = mysqli_query($conn, "SELECT student_id, name FROM student ORDER BY name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Visitor</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main { margin-left: 220px; padding: 30px; font-family: Arial, sans-serif; }
        .form-container { background: #fff; padding: 30px; border-radius: 12px; max-width: 500px; margin: auto; box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
        .form-container label { display: block; margin-top: 15px; font-weight: bold; }
        .form-container input, .form-container select { width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #001f4d; }
        .form-container button { margin-top: 20px; width: 100%; padding: 12px; background: #001f4d; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .form-container button:hover { background: #003366; }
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
    <h1>Add New Visitor</h1>
    <div class="form-container">
        <form method="POST">
            <label>Student</label>
            <select name="student_id" required>
                <option value="">-- Select Student --</option>
                <?php while($student = mysqli_fetch_assoc($students_result)) { ?>
                    <option value="<?php echo $student['student_id']; ?>"><?php echo htmlspecialchars($student['name']); ?></option>
                <?php } ?>
            </select>

            <label>Visitor Name</label>
            <input type="text" name="visitor_name" placeholder="Enter visitor name" required>

            <label>Relation</label>
            <input type="text" name="relation" placeholder="Relation with student" required>

            <label>Visit Date</label>
            <input type="date" name="visit_date" required>

            <button type="submit" name="submit">Add Visitor</button>
        </form>
    </div>
</div>
</body>
</html>