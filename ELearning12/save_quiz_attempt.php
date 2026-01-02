<?php
session_start();
include("config.php");

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$course_id = intval($data['course_id'] ?? 0);
$score = intval($data['score'] ?? 0);
$total_questions = intval($data['total_questions'] ?? 0);
$answers = json_encode($data['answers'] ?? []);
$percentage = round(($score / $total_questions) * 100);

if ($course_id <= 0 || $total_questions <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Get attempt number
    $sql = "SELECT COALESCE(MAX(attempt_number), 0) + 1 as next_attempt 
            FROM quiz_attempts 
            WHERE user_id = ? AND course_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $attempt_number = $row['next_attempt'];

    // Save quiz attempt
    $sql = "INSERT INTO quiz_attempts (user_id, course_id, attempt_number, score, total_questions, answers) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiiids", $user_id, $course_id, $attempt_number, $score, $total_questions, $answers);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Failed to save quiz attempt");
    }
    
    $quiz_attempt_id = mysqli_insert_id($conn);
    
    // Also save as progress
    $progress_sql = "INSERT INTO user_progress (user_id, course_id, module_type, module_id, completed, score, completed_at) 
                    VALUES (?, ?, 'quiz', ?, 1, ?, NOW())
                    ON DUPLICATE KEY UPDATE 
                    completed = 1,
                    score = VALUES(score),
                    completed_at = NOW()";
    
    $stmt = mysqli_prepare($conn, $progress_sql);
    $module_id = $quiz_attempt_id; // Use quiz attempt ID as module ID
    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $course_id, $module_id, $score);
    mysqli_stmt_execute($stmt);
    
    // Update enrollment progress
    $update_sql = "UPDATE enrollments 
                  SET progress_percentage = ?, last_accessed = NOW()
                  WHERE user_id = ? AND course_id = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "iii", $percentage, $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    
    // Check for achievements
    checkQuizAchievements($conn, $user_id, $course_id, $score, $total_questions, $percentage);
    
    mysqli_commit($conn);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Quiz attempt saved',
        'attempt_number' => $attempt_number,
        'percentage' => $percentage,
        'quiz_id' => $quiz_attempt_id
    ]);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);

// Function to check quiz achievements
function checkQuizAchievements($conn, $user_id, $course_id, $score, $total_questions, $percentage) {
    
    // Perfect Score Achievement
    if ($score == $total_questions) {
        $check_sql = "SELECT id FROM user_achievements 
                     WHERE user_id = ? AND achievement_type = 'perfect_score' 
                     AND JSON_EXTRACT(achievement_data, '$.course_id') = ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 0) {
            $achievement_data = json_encode([
                'course_id' => $course_id, 
                'score' => $score,
                'total_questions' => $total_questions,
                'percentage' => $percentage,
                'earned_at' => date('Y-m-d H:i:s')
            ]);
            $insert_sql = "INSERT INTO user_achievements (user_id, achievement_type, achievement_data) 
                          VALUES (?, 'perfect_score', ?)";
            $stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($stmt, "is", $user_id, $achievement_data);
            mysqli_stmt_execute($stmt);
        }
    }
    
    // Fast Learner Achievement (completed quiz quickly)
    $enrollment_sql = "SELECT enrolled_at FROM enrollments 
                      WHERE user_id = ? AND course_id = ?";
    $stmt = mysqli_prepare($conn, $enrollment_sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $enrollment = mysqli_fetch_assoc($result);
    
    if ($enrollment) {
        $enrolled_time = strtotime($enrollment['enrolled_at']);
        $current_time = time();
        $hours_since_enrollment = ($current_time - $enrolled_time) / 3600;
        
        if ($hours_since_enrollment < 24 && $percentage >= 80) { // Completed within 24 hours with good score
            $check_sql = "SELECT id FROM user_achievements 
                         WHERE user_id = ? AND achievement_type = 'fast_learner' 
                         AND JSON_EXTRACT(achievement_data, '$.course_id') = ?";
            $stmt = mysqli_prepare($conn, $check_sql);
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 0) {
                $achievement_data = json_encode([
                    'course_id' => $course_id,
                    'hours_taken' => round($hours_since_enrollment, 2),
                    'score' => $percentage,
                    'earned_at' => date('Y-m-d H:i:s')
                ]);
                $insert_sql = "INSERT INTO user_achievements (user_id, achievement_type, achievement_data) 
                              VALUES (?, 'fast_learner', ?)";
                $stmt = mysqli_prepare($conn, $insert_sql);
                mysqli_stmt_bind_param($stmt, "is", $user_id, $achievement_data);
                mysqli_stmt_execute($stmt);
            }
        }
    }
    
    // Check for course completion
    checkCourseCompletion($conn, $user_id, $course_id);
}

// Function to check course completion
function checkCourseCompletion($conn, $user_id, $course_id) {
    // Get course videos count
    $video_sql = "SELECT COUNT(*) as total_videos FROM user_progress 
                 WHERE user_id = ? AND course_id = ? AND module_type = 'video' AND completed = 1";
    $stmt = mysqli_prepare($conn, $video_sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $videos_completed = mysqli_fetch_assoc($result);
    
    // Get quiz completion
    $quiz_sql = "SELECT COUNT(*) as total_quizzes FROM user_progress 
                WHERE user_id = ? AND course_id = ? AND module_type = 'quiz' AND completed = 1";
    $stmt = mysqli_prepare($conn, $quiz_sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $quizzes_completed = mysqli_fetch_assoc($result);
    
    // Assuming course is completed if all videos and at least one quiz is done
    if ($videos_completed['total_videos'] > 0 && $quizzes_completed['total_quizzes'] > 0) {
        $check_sql = "SELECT id FROM user_achievements 
                     WHERE user_id = ? AND achievement_type = 'course_completion' 
                     AND JSON_EXTRACT(achievement_data, '$.course_id') = ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) == 0) {
            $achievement_data = json_encode([
                'course_id' => $course_id,
                'completed_at' => date('Y-m-d H:i:s'),
                'videos_completed' => $videos_completed['total_videos'],
                'quizzes_completed' => $quizzes_completed['total_quizzes']
            ]);
            $insert_sql = "INSERT INTO user_achievements (user_id, achievement_type, achievement_data) 
                          VALUES (?, 'course_completion', ?)";
            $stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($stmt, "is", $user_id, $achievement_data);
            mysqli_stmt_execute($stmt);
            
            // Update enrollment status to completed
            $update_sql = "UPDATE enrollments 
                          SET completed = 1, progress_percentage = 100
                          WHERE user_id = ? AND course_id = ?";
            $stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $course_id);
            mysqli_stmt_execute($stmt);
        }
    }
}
?>