<?php
session_start();
include("config.php");

header('Content-Type: application/json');

$user_id   = $_SESSION['user_id'] ?? 1; // adjust if needed
$course_id = (int)($_POST['course_id'] ?? 0);
$module_id = (int)($_POST['module_id'] ?? 0);
$module_type = $_POST['module_type'] ?? 'video';

if (!$course_id || !$module_id) {
    echo json_encode(['status' => 'error']);
    exit;
}

/* ✅ Mark module as completed */
$stmt = $conn->prepare(
    "UPDATE user_progress
     SET completed = 1, completed_at = NOW()
     WHERE user_id = ? AND course_id = ? 
       AND module_id = ? AND module_type = ?"
);
$stmt->bind_param("iiis", $user_id, $course_id, $module_id, $module_type);
$stmt->execute();

/* 🔢 TOTAL MODULES */
$totalStmt = $conn->prepare(
    "SELECT COUNT(*) AS total 
     FROM user_progress 
     WHERE course_id = ? AND user_id = ?"
);
$totalStmt->bind_param("ii", $course_id, $user_id);
$totalStmt->execute();
$total = $totalStmt->get_result()->fetch_assoc()['total'];

/* ✅ COMPLETED MODULES */
$doneStmt = $conn->prepare(
    "SELECT COUNT(*) AS done 
     FROM user_progress 
     WHERE course_id = ? AND user_id = ? AND completed = 1"
);
$doneStmt->bind_param("ii", $course_id, $user_id);
$doneStmt->execute();
$done = $doneStmt->get_result()->fetch_assoc()['done'];

/* 🎯 CALCULATE PROGRESS */
$progress = $total > 0 ? round(($done / $total) * 100) : 0;

echo json_encode([
    'status' => 'success',
    'progress' => $progress
]);
