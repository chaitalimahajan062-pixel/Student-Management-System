<?php
require_once "auth.php"; require_once "config/db.php";
$id=(int)($_GET["id"]??0);
if ($id>0) { $stmt=$pdo->prepare("DELETE FROM students_data WHERE id=?"); $stmt->execute([$id]); }
header("Location: students.php"); exit;
