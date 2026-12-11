<?php

require_once "../app/db.php";

$email = "admin@sanodaycare.com";
$password = "Admin@12345";

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Administrator account not found.";
} elseif (password_verify($password, $user["password"])) {
    echo "SUCCESS: Email and password are correct.";
} else {
    echo "ERROR: Account exists, but password verification failed.";
}

?>