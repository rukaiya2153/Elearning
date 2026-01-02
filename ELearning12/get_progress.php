<?php
include("config.php");
header('Content-Type: application/json');

$user_id   = $_GET['user_id'] ?? 0;
$course_id = $_GET['course_id'] ?? 0;

if (!$user_id || !$course_id) {
    echo json_encode(['progress' => 0]);
    exit;
}

/*
 RULE:
 If at least ONE quiz attempt exists for this user & course
 → progress is 100%
*/

$sql = "
    SELECT COUNT(*) AS quiz_done
    FROM quiz_attempts
    WHERE user_id = ? AND course_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$progress = ($row['quiz_done'] > 0) ? 100 : 0;

echo json_encode([
    'progress' => $progress
]);

$stmt->close();
$conn->close();