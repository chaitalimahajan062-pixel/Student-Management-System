<?php
require_once "auth.php"; require_once "config/db.php"; require_once "student_form.php";
$id=(int)($_GET["id"]??0); $stmt=$pdo->prepare("SELECT * FROM students_data WHERE id=?"); $stmt->execute([$id]); $student=$stmt->fetch();
if (!$student) { http_response_code(404); exit("Student not found. <a href='students.php'>Go back</a>"); }
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name=trim($_POST["name"]??""); $course=trim($_POST["course"]??""); $gender=trim($_POST["gender"]??""); $email=trim($_POST["email"]??""); $password=$_POST["password"]??"";
    if ($name==="" || $course==="" || $email==="") exit("Name, course and email are required.");
    if ($password!=="") {
        $stmt=$pdo->prepare("UPDATE students_data SET name=?,course=?,gender=?,email=?,password=? WHERE id=?");
        $stmt->execute([$name,$course,$gender,$email,password_hash($password,PASSWORD_DEFAULT),$id]);
    } else {
        $stmt=$pdo->prepare("UPDATE students_data SET name=?,course=?,gender=?,email=? WHERE id=?");
        $stmt->execute([$name,$course,$gender,$email,$id]);
    }
    header("Location: students.php"); exit;
}
student_form("Edit Student", $student, "edit_student.php?id=".$id);
