<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    die("LOGIN REQUIRED");
}

$user_id = $_SESSION['user_id'];
$course_id = $_POST['course_id'] ?? 0;

if($course_id <= 0) die("INVALID COURSE ID");

// Check enrollment
$check = mysqli_query($conn, "SELECT id FROM enrollments WHERE user_id=$user_id AND course_id=$course_id");
if(mysqli_num_rows($check) == 0) die("NOT ENROLLED IN THIS COURSE");

// Insert certificate
$sql = "INSERT INTO certificates (user_id, course_id, issued_at) VALUES ($user_id, $course_id, NOW())";
if(mysqli_query($conn,$sql)) echo "Certificate Issued Successfully";
else echo "SQL ERROR: ".mysqli_error($conn);
?>
