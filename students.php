<?php
require_once "auth.php";
require_once "config/db.php";
$q = trim($_GET["q"] ?? "");
if ($q !== "") {
    $stmt = $pdo->prepare("SELECT * FROM students_data WHERE name LIKE ? OR course LIKE ? OR email LIKE ? ORDER BY id DESC");
    $like = "%$q%"; $stmt->execute([$like, $like, $like]); $students = $stmt->fetchAll();
} else {
    $students = $pdo->query("SELECT * FROM students_data ORDER BY id DESC")->fetchAll();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Students</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header class="topbar"><a class="logo" href="dashboard.php">SMS</a><nav><a href="dashboard.php">Dashboard</a><a class="active" href="students.php">Students</a><a href="add_student.php">Add Student</a><a href="logout.php">Logout</a></nav></header>
<main class="container"><div class="page-heading"><div><p class="eyebrow">RECORD MANAGEMENT</p><h1>Students</h1><p class="muted">Search, update or remove student records.</p></div><a class="btn" href="add_student.php">+ Add Student</a></div>
<form class="search-form" method="get"><input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search name, course or email"><button class="btn" type="submit">Search</button><?php if ($q !== ""): ?><a class="btn secondary" href="students.php">Clear</a><?php endif; ?></form>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Gender</th><th>Email</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($students as $s): ?><tr><td><?= (int)$s["id"] ?></td><td><?= htmlspecialchars($s["name"]) ?></td><td><?= htmlspecialchars($s["course"]) ?></td><td><?= htmlspecialchars($s["gender"]) ?></td><td><?= htmlspecialchars($s["email"]) ?></td><td class="actions"><a href="edit_student.php?id=<?= (int)$s["id"] ?>">Edit</a><a class="danger-link" href="delete_student.php?id=<?= (int)$s["id"] ?>" onclick="return confirm('Delete this student record?')">Delete</a></td></tr><?php endforeach; ?>
<?php if (!$students): ?><tr><td colspan="6" class="empty">No matching students found.</td></tr><?php endif; ?>
</tbody></table></div></section></main></body></html>
