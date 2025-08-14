<?php
// Database Configuration
$host = 'localhost';
$port = '3306';  // MySQL port mặc định
$dbname = 'fooddelivery';
$username = 'root';
$password = '';

// Kết nối database
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Kết nối database thất bại: " . $e->getMessage());
}
?>