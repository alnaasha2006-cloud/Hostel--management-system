<?php
session_start();

$conn = mysqli_connect("localhost","root","","hostel");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM student WHERE student_id='$id'";

    if(mysqli_query($conn,$sql)){
        header("Location: view_students.php?msg=deleted");
        exit();
    }else{
        echo "Error deleting record: " . mysqli_error($conn);
    }

}else{
    echo "No student ID received.";
}
?>