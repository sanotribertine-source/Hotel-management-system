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
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Invalid request. Please try again.");
}

// Get attendance ID
$attendance_id = filter_var(
    $_POST["attendance_id"] ?? "",
    FILTER_VALIDATE_INT
);

if (!$attendance_id) {
    die("Invalid attendance ID.");
}

// Delete attendance record
$stmt = $pdo->prepare("
    DELETE FROM attendance
    WHERE attendance_id = :id
");

$stmt->execute([
    ":id" => $attendance_id
]);

// Return to attendance records
header("Location: /online_daycare/app/views/attendance/index.php?deleted=1");
exit();

?>