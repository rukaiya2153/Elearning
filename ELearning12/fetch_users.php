<?php
include("config.php");
$result = mysqli_query($conn, "SELECT id, name FROM user_login");
$data = [];
while($row = mysqli_fetch_assoc($result)) $data[] = $row;
echo json_encode($data);
?>
