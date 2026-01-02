<?php
include("config.php");
header('Content-Type: application/json');

$user_id = $_POST['user_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;

if(!$user_id || !$course_id){
    echo json_encode(['status'=>'error','message'=>'Missing data']);
    exit;
}

// For simplicity, certificate file name
$filename = "certificates/cert_".$user_id."_".$course_id.".pdf";

// Insert into DB
$stmt = $conn->prepare("INSERT INTO certificates (user_id, course_id, certificate_name) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $user_id, $course_id, $filename);
$stmt->execute();
$stmt->close();

echo json_encode(['status'=>'success','certificate_file'=>$filename]);
$conn->close();
?>
