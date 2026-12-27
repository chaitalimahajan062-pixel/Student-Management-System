<?php
require_once "auth.php"; require_once "config/db.php"; require_once "student_form.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name=trim($_POST["name"]??""); $course=trim($_POST["course"]??""); $gender=trim($_POST["gender"]??""); $email=trim($_POST["email"]??""); $password=$_POST["password"]??"";
    if ($name==="" || $course==="" || $email==="" || strlen($password)<6) { $error="Complete all required fields. Password must contain at least 6 characters."; }
    else {
        try {
            $stmt=$pdo->prepare("INSERT INTO students_data (name,course,gender,email,password) VALUES (?,?,?,?,?)");
            $stmt->execute([$name,$course,$gender,$email,password_hash($password,PASSWORD_DEFAULT)]);
            header("Location: students.php"); exit;
        } catch (PDOException $e) { $error="Could not save the record. Check whether this email is already used or review the database."; }
    }
}
if ($error) echo '<div class="alert">'.htmlspecialchars($error).'</div>';
student_form("Add New Student");
