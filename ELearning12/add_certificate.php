<?php
include("config.php");
header('Content-Type: application/json');

$user_id = $_POST['user_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;
$certificate_name = $_POST['certificate_name'] ?? null;

if (!$user_id || !$course_id || !$certificate_name) {
    echo json_encode(['status'=>'error','message'=>'Missing data']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO user_certificates (user_id, course_id, certificate_name) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $course_id, $certificate_name);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
