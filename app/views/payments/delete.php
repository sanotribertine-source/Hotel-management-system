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

// Get payment ID
$payment_id = filter_var(
    $_POST["payment_id"] ?? "",
    FILTER_VALIDATE_INT
);

if (!$payment_id) {
    die("Invalid payment ID.");
}

// Delete payment
$stmt = $pdo->prepare("
    DELETE FROM payments
    WHERE payment_id = :payment_id
");

$stmt->execute([
    ":payment_id" => $payment_id
]);

// Return to payment records
header("Location: /online_daycare/app/views/payments/index.php?deleted=1");
exit();

?>