<?php

session_start();

require_once __DIR__ . "/../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: /online_daycare/app/views/auth/login.php");
    exit();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

$parent_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$parent_id) {
    die("Invalid parent ID.");
}

// Get the parent's information
$stmt = $pdo->prepare("
    SELECT parents.parent_id, parents.phone, parents.address,
           users.full_name, users.email
    FROM parents
    INNER JOIN users ON parents.user_id = users.user_id
    WHERE parents.parent_id = :id
");

$stmt->execute([":id" => $parent_id]);

$parent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$parent) {
    die("Parent not found.");
}

// Update parent information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $full_name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");

        if ($full_name === "" || $email === "" || $phone === "") {
            $error = "Please fill in all required fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Enter a valid email address.";

        } else {

            try {

                $pdo->beginTransaction();

                $stmt = $pdo->prepare("
                    UPDATE users
                    SET full_name = :name, email = :email
                    WHERE user_id = (
                        SELECT user_id FROM parents
                        WHERE parent_id = :id
                    )
                ");

                $stmt->execute([
                    ":name" => $full_name,
                    ":email" => $email,
                    ":id" => $parent_id
                ]);

                $stmt = $pdo->prepare("
                    UPDATE parents
                    SET phone = :phone, address = :address
                    WHERE parent_id = :id
                ");

                $stmt->execute([
                    ":phone" => $phone,
                    ":address" => $address,
                    ":id" => $parent_id
                ]);

                $pdo->commit();

                header("Location: index.php?updated=1");
                exit();

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = "Update failed. The email may already be in use.";
            }
        }
    }
}

?>