<?php
require_once "config/db.php";
$pdo->exec("CREATE TABLE IF NOT EXISTS admin (
    adminid INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci");

$check = $pdo->prepare("SELECT adminid FROM admin WHERE email = ?");
$check->execute(["admin1@gmail.com"]);
if (!$check->fetch()) {
    $hash = password_hash("12345", PASSWORD_DEFAULT);
    $insert = $pdo->prepare("INSERT INTO admin (email, password) VALUES (?, ?)");
    $insert->execute(["admin1@gmail.com", $hash]);
    echo "Demo admin account created.<br>Email: admin1@gmail.com<br>Password: 12345";
} else {
    echo "Admin account already exists. You can go to login.php.";
}
echo '<br><a href="login.php">Go to Login</a>';
