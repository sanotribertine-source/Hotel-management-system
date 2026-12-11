<?php

session_start();

require_once __DIR__ . "/../db.php";

// Check administrator login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: /online_daycare/app/views/auth/login.php");
    exit();
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

// Register a parent
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $full_name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");

        if (
            empty($full_name) ||
            empty($email) ||
            empty($password) ||
            empty($phone)
        ) {
            $error = "Please fill in all required fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";

        } elseif (strlen($password) < 8) {
            $error = "Password must contain at least 8 characters.";

        } else {

            try {

                $pdo->beginTransaction();

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert parent account into users table
                $sql = "INSERT INTO users
                        (full_name, email, password, role)
                        VALUES
                        (:full_name, :email, :password, 'parent')";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":full_name" => $full_name,
                    ":email" => $email,
                    ":password" => $hashed_password
                ]);

                $user_id = $pdo->lastInsertId();

                // Insert parent details into parents table
                $sql = "INSERT INTO parents
                        (user_id, phone, address)
                        VALUES
                        (:user_id, :phone, :address)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":user_id" => $user_id,
                    ":phone" => $phone,
                    ":address" => $address
                ]);

                $pdo->commit();

                $success = "Parent registered successfully!";

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                if ($e->getCode() == "23000") {
                    $error = "This email address is already registered.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }
}

// Get all registered parents
$sql = "SELECT
            parents.parent_id,
            users.full_name,
            users.email,
            parents.phone,
            parents.address
        FROM parents
        INNER JOIN users
        ON parents.user_id = users.user_id
        ORDER BY parents.parent_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$parents = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

