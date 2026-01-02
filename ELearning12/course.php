<?php
session_start();
include("config.php");

// Guest session
if (!isset($_SESSION['guest_id'])) {
    $_SESSION['guest_id'] = uniqid('guest_', true);
}

// Get course ID and amount
$course_id = $_GET['course_id'] ?? null;
$amount    = $_GET['amount'] ?? null;

if (!$course_id) {
    header("Location: homepage.php");
    exit;
}

// Fetch course from DB
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

// ---------- ADD START (FETCH PROGRESS ONLY) ----------

$user_id = $_SESSION['user_id'] ?? 1;

$progressPercent = 0;

if ($user_id) {
    $pstmt = $conn->prepare("
        SELECT score 
        FROM user_progress 
        WHERE user_id = ? AND course_id = ?
        ORDER BY id DESC LIMIT 1
    ");
    $pstmt->bind_param("ii", $user_id, $course_id);
    $pstmt->execute();
    $res = $pstmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $progressPercent = (int)$row['score'];
    }

    $pstmt->close();
}


// ---------- ADD END ----------

// Fetch MCQ quizzes for this course
$qna = [];
$qstmt = $conn->prepare("SELECT * FROM qna WHERE course_id = ?");
$qstmt->bind_param("i", $course_id);
$qstmt->execute();
$qresult = $qstmt->get_result();
while ($row = $qresult->fetch_assoc()) {
    $qna[] = $row;
}
$qstmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>

<head>
    <title><?= htmlspecialchars($course['title']) ?> - E-Learn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="homepage.php">E-Learn</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="guest_index.php">Logout</a></li>


                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5" id="course-content"></div>

    <div class="container mt-5 pt-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2">Course Progress</h5>

                <div class="progress" style="height: 22px;">
                    <div
                        id="progressBar"
                        class="progress-bar bg-success"
                        role="progressbar"
                        style="width: <?= $progressPercent ?>%;">
                        <?= $progressPercent ?>%
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        const courseData = <?= json_encode($course); ?>;
        const user = {
            id: 1,
            name: "Diya"
        }; // replace with logged-in user
        const quizData = <?= json_encode($qna); ?>;
        const amount = <?= json_encode($amount); ?>;
    </script>

    <script src="main.js"></script>
</body>

</html>