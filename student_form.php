<?php
function student_form($title, $student = [], $action = "") {
    $name = htmlspecialchars($student["name"] ?? "");
    $course = htmlspecialchars($student["course"] ?? "");
    $gender = $student["gender"] ?? "";
    $email = htmlspecialchars($student["email"] ?? "");
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.htmlspecialchars($title).'</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header class="topbar"><a class="logo" href="dashboard.php">SMS</a><nav><a href="dashboard.php">Dashboard</a><a href="students.php">Students</a><a class="active" href="add_student.php">Add Student</a><a href="logout.php">Logout</a></nav></header>';
    echo '<main class="container narrow"><p class="eyebrow">STUDENT RECORD</p><h1>'.htmlspecialchars($title).'</h1><section class="panel form-panel"><form method="post" action="'.htmlspecialchars($action).'">';
    echo '<label>Full name</label><input name="name" maxlength="100" value="'.$name.'" required>';
    echo '<label>Course</label><input name="course" maxlength="100" value="'.$course.'" placeholder="e.g. B.Tech CSE" required>';
    echo '<label>Gender</label><select name="gender"><option value="">Select gender</option><option '.($gender==="Male"?"selected":"").'>Male</option><option '.($gender==="Female"?"selected":"").'>Female</option><option '.($gender==="Other"?"selected":"").'>Other</option></select>';
    echo '<label>Email</label><input type="email" name="email" maxlength="255" value="'.$email.'" required>';
    echo '<label>Password</label><input type="password" name="password" minlength="6" placeholder="Enter password (leave blank when editing)">';
    echo '<div class="form-actions"><button class="btn" type="submit">Save Student</button><a class="btn secondary" href="students.php">Cancel</a></div></form></section></main></body></html>';
}
