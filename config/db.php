<?php
$host = "localhost";
$dbname = "student_mgm";
$username = "root";
$dbpassword = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $dbpassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit("Database connection failed. Start MySQL in XAMPP and import both supplied SQL files. Error: " .
         htmlspecialchars($e->getMessage()));
}
