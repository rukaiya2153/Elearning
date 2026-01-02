<?php
$host = 'localhost';
$db   = 'e-learning_db'; // or whatever your DB name is in phpMyAdmin
$user = 'root';
$pass = '';
$port = 3307;

try {
  $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8",$user,$pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("DB Connection failed: " . $e->getMessage());
}
?>
