<?php
session_start();
require "config.php"; // IMPORTANT

// 🔐 Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

$user_id   = (int) $_SESSION['user_id'];
$course_id = (int) ($_POST['course_id'] ?? 0);
$amount    = (float) ($_POST['amount'] ?? 0);

if ($course_id <= 0) {
    die("INVALID COURSE ID");
}

// ✅ 1. Check if course exists (FIXED TABLE NAME)
$stmt = $pdo->prepare("SELECT id FROM courses WHERE id = ?");
$stmt->execute([$course_id]);

if ($stmt->rowCount() === 0) {
    die("COURSE NOT FOUND");
}

// ✅ 2. Check if already enrolled
$stmt = $pdo->prepare("
    SELECT id FROM enrollments 
    WHERE user_id = ? AND course_id = ?
");
$stmt->execute([$user_id, $course_id]);

if ($stmt->rowCount() > 0) {
    die("ALREADY ENROLLED");
}

// ✅ 3. Insert enrollment
$stmt = $pdo->prepare("
    INSERT INTO enrollments 
    (user_id, course_id, payment_status, completed, score, enrolled_at)
    VALUES (?, ?, 'paid', 0, 0, NOW())
");

if ($stmt->execute([$user_id, $course_id])) {
    echo "Enrollment Successful";
} else {
    echo "Enrollment Failed";
}
