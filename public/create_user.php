<?php

require_once "../app/db.php";

$email = "admin@sanodaycare.com";
$new_password = "Admin@12345";

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = :password WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":password" => $hashed_password,
    ":email" => $email
]);

echo "Administrator password updated successfully!";

?>