<?php
session_start();
include "db_connect.php";

$result = mysqli_query($conn,"SELECT * FROM visitor");
?>

<link rel="stylesheet" href="style.css">

<div class="sidebar">
<h2>Hostel Admin</h2>
<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="add_student.php">Add Student</a></li>
<li><a href="view_students.php">View Students</a></li>
<li><a href="fees.php">Fees</a></li>
<li><a href="visitors.php">Visitors</a></li>
<li><a href="complaints.php">Complaints</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>

<div class="main">

<h1>Visitor Records</h1>

<table border="1">
<tr>
<th>Visitor ID</th>
<th>Student ID</th>
<th>Visitor Name</th>
<th>Visit Date</th>
<th>Relation</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
echo "<tr>";
echo "<td>".$row['visitor_id']."</td>";
echo "<td>".$row['student_id']."</td>";
echo "<td>".$row['visitor_name']."</td>";
echo "<td>".$row['visit_date']."</td>";
echo "<td>".$row['relation']."</td>";
echo "</tr>";
}
?>

</table>
</div>