<?php
include 'config.php'; // Ensure your database connection is included

// 1. Get the ID from the URL
if (isset($_GET['id'])) {
    $course_id = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. Fetch only this specific course
    $query = "SELECT * FROM courses WHERE id = '$course_id'";
    $result = mysqli_query($conn, $query);
    $course = mysqli_fetch_assoc($result);

    if (!$course) {
        die("Course not found!");
    }
} else {
    header("Location: guest_index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $course['title']; ?> Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container" style="padding: 50px 0;">
        <div class="details-wrapper" style="display: flex; gap: 40px; align-items: start;">

            <div class="details-image" style="flex: 1;">
                <img src="admin/<?php echo $course['image']; ?>" style="width: 100%; border-radius: 8px;">
            </div>

            <div class="details-content" style="flex: 1;">
                <h1><?php echo strtoupper($course['title']); ?></h1>
                <p class="category">Category: <strong><?php echo $course['category']; ?></strong></p>
                <hr>
                <p><?php echo $course['description']; ?></p>

                <div class="meta-info" style="background: #f4f4f4; padding: 15px; border-radius: 5px; margin: 20px 0;">
                    <p><strong>Price:</strong> ₹<?php echo $course['price']; ?></p>
                    <p><strong>Duration:</strong> <?php echo $course['duration']; ?></p>
                    <p><strong>Added on:</strong> <?php echo date('M d, Y', strtotime($course['created_at'])); ?></p>
                </div>

                <a href="login_form.php?enroll_id=<?php echo $course['id']; ?>" class="btn-primary enroll-btn" style="text-decoration:none;">
                    Enroll Now
                </a>
                <br><br>
                <a href="guest_index.php">← Back to Courses</a>
            </div>

        </div>
    </div>
</body>

</html>