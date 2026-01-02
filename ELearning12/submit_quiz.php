<?php
header('Content-Type: application/json');
include("config.php");

$user_id   = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
$answers   = $_POST['answers'] ?? null;

if ($course_id === 0 || !$answers) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing course or answers'
    ]);
    exit;
}

// Decode answers JSON
$answersArr = json_decode($answers, true);
if (!is_array($answersArr)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid answers format'
    ]);
    exit;
}

$correctCount = 0;
$total = count($answersArr);

// Prepare statements ONCE (important for performance)
$getCorrectStmt = $conn->prepare(
    "SELECT correct_ans FROM qna WHERE id = ?"
);

$insertStmt = $conn->prepare(
    "INSERT INTO quiz_attempts (user_id, course_id, qna_id, selected_option)
     VALUES (?, ?, ?, ?)"
);

foreach ($answersArr as $ans) {

    if (!isset($ans['qna_id']) || $ans['answer'] === null) {
        continue;
    }

    $qna_id = intval($ans['qna_id']);
    $selected_option = intval($ans['answer']);

    // Fetch correct answer
    $getCorrectStmt->bind_param("i", $qna_id);
    $getCorrectStmt->execute();
    $res = $getCorrectStmt->get_result()->fetch_assoc();

    if ($res && intval($res['correct_ans']) === $selected_option) {
        $correctCount++;
    }

    // Store attempt
    $insertStmt->bind_param(
        "iiii",
        $user_id,
        $course_id,
        $qna_id,
        $selected_option
    );
    $insertStmt->execute();
}

// Close statements
$getCorrectStmt->close();
$insertStmt->close();
$conn->close();

// Success response
echo json_encode([
    'status' => 'success',
    'score'  => $correctCount,
    'total'  => $total
]);
