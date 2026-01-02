<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("config.php");

if ($_SERVER['REQUEST_METHOD'] != 'POST') die("INVALID REQUEST");

$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if (empty($name) || empty($email)) die("NAME OR EMAIL EMPTY");

$sql = "INSERT INTO users_login (name, email) VALUES ('$name', '$email')";

if (mysqli_query($conn, $sql)) echo "User Registered Successfully";
else echo "SQL ERROR: " . mysqli_error($conn);
?>
