<?php
include("config.php");

// Define courses array in PHP (same as your JS array)
$courses = [
    ["title" => "Web Development", "price" => 5000],
    ["title" => "Python Programming", "price" => 4500],
    ["title" => "Data Science", "price" => 6000],
    ["title" => "Critical Thinking", "price" => 3000],
    ["title" => "Digital Marketing", "price" => 3500],
    ["title" => "Figma", "price" => 3200],
    ["title" => "Finance", "price" => 4000],
    ["title" => "Machine Learning", "price" => 6500],
    ["title" => "Mobile Development", "price" => 5500]
];

// Insert each course into courses_user table
foreach($courses as $c) {
    $title = mysqli_real_escape_string($conn, $c['title']);
    $price = $c['price'];

    // Check if course already exists to avoid duplicates
    $check = mysqli_query($conn, "SELECT id FROM courses_user WHERE title='$title'");
    if(mysqli_num_rows($check) == 0){
        $sql = "INSERT INTO courses_user (title, price) VALUES ('$title', $price)";
        if(mysqli_query($conn, $sql)){
            echo "Inserted: $title <br>";
        } else {
            echo "Error inserting $title: " . mysqli_error($conn) . "<br>";
        }
    } else {
        echo "Already exists: $title <br>";
    }
}
?>
