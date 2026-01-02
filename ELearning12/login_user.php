<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['status'=>'error','message'=>'Email and password required']);
    exit;
}

// Check user in DB
$sql = "SELECT * FROM users_login WHERE email='$email' AND password='$password' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    // Return user as JSON
    echo json_encode(['status'=>'success','user'=>[
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email']
    ]]);
} else {
    echo json_encode(['status'=>'error','message'=>'Invalid email or password']);
}
?>
