<?php

session_start();

require_once __DIR__ . "/../../db.php";

// Check administrator access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: /online_daycare/app/views/auth/login.php");
    exit();
}

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Verify CSRF token
if (
    !isset($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request.");
}

$child_id = filter_input(INPUT_POST, "child_id", FILTER_VALIDATE_INT);

if (!$child_id) {
    die("Invalid child ID.");
}

try {

    $pdo->beginTransaction();

    // Check whether the child exists
    $stmt = $pdo->prepare("
        SELECT child_id
        FROM children
        WHERE child_id = :id
    ");

    $stmt->execute([":id" => $child_id]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        die("Child not found.");
    }

    // Delete attendance records first
    $stmt = $pdo->prepare("
        DELETE FROM attendance
        WHERE child_id = :id
    ");

    $stmt->execute([":id" => $child_id]);

    // Delete payment records
    $stmt = $pdo->prepare("
        DELETE FROM payments
        WHERE child_id = :id
    ");

    $stmt->execute([":id" => $child_id]);

    // Delete child
    $stmt = $pdo->prepare("
        DELETE FROM children
        WHERE child_id = :id
    ");

    $stmt->execute([":id" => $child_id]);

    $pdo->commit();

    header("Location: index.php?deleted=1");
    exit();

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Unable to delete child. Please try again.");
}

?>