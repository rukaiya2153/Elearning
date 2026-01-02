<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
include("config.php");
header('Content-Type: application/json');

$user_id   = $_POST['user_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;
$amount    = $_POST['amount'] ?? null;

if (!$user_id || !$course_id || !$amount) {
    echo json_encode(['status' => 'error', 'message' => 'Missing data']);
    exit;
}

/* ---------- SAVE PAYMENT ---------- */
$stmt = $conn->prepare("
    INSERT INTO payments (user_id, course_id, amount)
    VALUES (?, ?, ?)
");

$stmt->bind_param("iid", $user_id, $course_id, $amount);

if ($stmt->execute()) {

    /* ---------- ADD PROGRESS ENTRY (INITIAL ONLY) ---------- */
    $pstmt = $conn->prepare("
        INSERT INTO user_progress
        (user_id, course_id, module_type, module_id, completed, score, time_spent, created_at)
        VALUES (?, ?, 'video', 0, 0, 0, 0, NOW())
    ");

    if ($pstmt) {
        $pstmt->bind_param("ii", $user_id, $course_id);
        $pstmt->execute();
        $pstmt->close();
    }

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
