<?php
include("config.php");
$studentId = $_GET['id'];

// Retrieve the student image for deletion
$sql = "SELECT * FROM students WHERE id='$studentId'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_array($result);

if ($row) {
    $img = $row["image"];
    // Delete the image file from the server
    @unlink('students/' . $img);
}

// SQL query to delete the student record
$sql = "DELETE FROM students WHERE id = {$studentId}";
$result = mysqli_query($con, $sql);

$msg = "";
if ($result) {
    $msg = "<p class='alert alert-success'>Student Deleted</p>";
    header("Location:studentview.php?msg=$msg");
} else {
    $msg = "<p class='alert alert-warning'>Student not Deleted</p>";
    header("Location:studentview.php?msg=$msg");
}

// Close the database connection
mysqli_close($con);
?>
