<?php
require 'includes/db.php';
require 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $desc = trim($_POST['description']);
    $price = trim($_POST['price']);
    $duration = trim($_POST['duration']);
    $oldImage = $_POST['existing_image'] ?? null;

    // IMAGE REQUIRED (Your rule)
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
        echo "<script>alert('Image is required!'); history.back();</script>";
        exit;
    }

    // Delete old image if exists
    if ($oldImage && file_exists($oldImage)) {
        unlink($oldImage);
    }

    // Save new image
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $filename = time().rand(1000,9999).".".$ext;
    $imagePath = 'uploads/courses/'.$filename;

    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

    $stmt = $pdo->prepare("UPDATE courses 
        SET title=?, category=?, description=?, price=?, duration=?, image=? 
        WHERE id=?");
    $stmt->execute([$title,$category,$desc,$price,$duration,$imagePath,$id]);

    echo "<script>alert('Course Updated Successfully'); location.href='courses.php';</script>";
    exit;
}
?>
