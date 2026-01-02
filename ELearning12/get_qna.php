<?php
include("config.php");
header('Content-Type: application/json');

$course_id = $_GET['course_id'] ?? null;
if (!$course_id) { echo json_encode([]); exit; }

$stmt = $conn->prepare("SELECT id, question, option1, option2, option3, option4 FROM qna WHERE course_id=?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

$qna = [];
while($row = $result->fetch_assoc()){
    $qna[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($qna);
