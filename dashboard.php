<?php
require_once "auth.php";
require_once "config/db.php";
$total = (int)$pdo->query("SELECT COUNT(*) FROM students_data")->fetchColumn();
$latest = $pdo->query("SELECT id, name, course, email, mysqlTime FROM students_data ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="logo" href="dashboard.php">SMS</a><nav><a class="active" href="dashboard.php">Dashboard</a><a href="students.php">Students</a><a href="add_student.php">Add Student</a><a href="logout.php">Logout</a></nav></header>
<main class="container"><div class="welcome"><div><p class="eyebrow">ADMIN PANEL</p><h1>Welcome, <?= htmlspecialchars($_SESSION["admin_name"]) ?>!</h1><p class="muted">Manage student records from one place.</p></div><a class="btn" href="add_student.php">+ Add Student</a></div>
<section class="stats"><article class="stat-card"><span>Total Students</span><strong><?= $total ?></strong><small>Records in database</small></article><article class="stat-card"><span>Portal Status</span><strong class="status">Active</strong><small>Admin session signed in</small></article></section>
<section class="panel"><div class="panel-heading"><h2>Recently Added Students</h2><a href="students.php">View all →</a></div>
<?php if (!$latest): ?><p class="empty">No student records yet. Add your first student.</p><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Email</th><th>Created / Updated</th></tr></thead><tbody>
<?php foreach ($latest as $s): ?><tr><td><?= (int)$s["id"] ?></td><td><?= htmlspecialchars($s["name"]) ?></td><td><?= htmlspecialchars($s["course"]) ?></td><td><?= htmlspecialchars($s["email"]) ?></td><td><?= htmlspecialchars($s["mysqlTime"]) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section></main></body></html>
