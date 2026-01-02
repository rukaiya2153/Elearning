


<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e-learning_db";
$port = 3307;


$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    // Do NOT echo anything. Stop execution and exit JSON.
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
    exit;
}
?>




