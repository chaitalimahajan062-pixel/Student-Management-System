<?php
session_start();
require_once "config/db.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT adminid, email, password FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    // Supports the faculty SQL's existing plain-text demo passwords and
    // securely upgrades the password to a PHP hash after a successful login.
    $valid = $admin && (
        password_verify($password, $admin["password"]) ||
        hash_equals((string)$admin["password"], (string)$password)
    );

    if ($valid) {
        if (!password_get_info($admin["password"])["algo"]) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upgrade = $pdo->prepare("UPDATE admin SET password = ? WHERE adminid = ?");
            $upgrade->execute([$newHash, $admin["adminid"]]);
        }
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["adminid"];
        $_SESSION["admin_name"] = $admin["email"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Invalid email or password.";
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><div class="brand-mark">SMS</div><h1>Student Management</h1><p class="muted">Admin Portal</p>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><label>Admin Email</label><input type="email" name="email" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="btn full" type="submit">Sign in</button></form>
<p class="hint">Use an admin email and password from your imported <strong>admin</strong> table.</p></main></body></html>
