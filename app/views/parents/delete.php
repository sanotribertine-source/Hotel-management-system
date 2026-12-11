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

$parent_id = filter_input(INPUT_POST, "parent_id", FILTER_VALIDATE_INT);

if (!$parent_id) {
    die("Invalid parent ID.");
}

try {

    $pdo->beginTransaction();

    // Find the parent account
    $stmt = $pdo->prepare(
        "SELECT user_id FROM parents WHERE parent_id = :id"
    );

    $stmt->execute([":id" => $parent_id]);

    $parent = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$parent) {
        $pdo->rollBack();
        die("Parent not found.");
    }

    // Check whether the parent has registered children
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM children WHERE parent_id = :id"
    );

    $stmt->execute([":id" => $parent_id]);

    $children_count = $stmt->fetchColumn();

    if ($children_count > 0) {
        $pdo->rollBack();

        header("Location: index.php?delete_error=children");
        exit();
    }

    // Delete parent details
    $stmt = $pdo->prepare(
        "DELETE FROM parents WHERE parent_id = :id"
    );

    $stmt->execute([":id" => $parent_id]);

    // Delete associated user account, if one exists
    if (!empty($parent["user_id"])) {

        $stmt = $pdo->prepare(
            "DELETE FROM users WHERE user_id = :id"
        );

        $stmt->execute([":id" => $parent["user_id"]]);
    }

    $pdo->commit();

    header("Location: index.php?deleted=1");
    exit();

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Unable to delete parent. Please try again.");
}

?>