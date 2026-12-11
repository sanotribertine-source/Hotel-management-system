<?php

session_start();

require_once __DIR__ . "/../db.php";

// Check administrator access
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

// Register payment
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $child_id = filter_var($_POST["child_id"] ?? "", FILTER_VALIDATE_INT);
        $amount = $_POST["amount"] ?? "";
        $payment_date = $_POST["payment_date"] ?? "";
        $payment_method = $_POST["payment_method"] ?? "";
        $status = $_POST["status"] ?? "";

        if (
            !$child_id ||
            $amount === "" ||
            $payment_date === "" ||
            $payment_method === "" ||
            $status === ""
        ) {
            $error = "Please fill in all required fields.";

        } elseif (!is_numeric($amount) || $amount <= 0) {
            $error = "Please enter a valid payment amount.";

        } elseif (!in_array($payment_method, [
            "Mobile Money", "Cash", "Bank Transfer"
        ], true)) {
            $error = "Invalid payment method.";

        } elseif (!in_array($status, [
            "Paid", "Pending", "Overdue"
        ], true)) {
            $error = "Invalid payment status.";

        } else {

            $date = DateTime::createFromFormat("!Y-m-d", $payment_date);

            if (
                !$date ||
                $date->format("Y-m-d") !== $payment_date ||
                $payment_date > date("Y-m-d")
            ) {
                $error = "Please enter a valid payment date.";

            } else {

                $check = $pdo->prepare("
                    SELECT child_id
                    FROM children
                    WHERE child_id = :id
                ");

                $check->execute([":id" => $child_id]);

                if (!$check->fetch()) {
                    $error = "Selected child does not exist.";

                } else {

                    $stmt = $pdo->prepare("
                        INSERT INTO payments
                        (child_id, amount, payment_date, payment_method, status)
                        VALUES
                        (:child_id, :amount, :payment_date, :payment_method, :status)
                    ");

                    $stmt->execute([
                        ":child_id" => $child_id,
                        ":amount" => $amount,
                        ":payment_date" => $payment_date,
                        ":payment_method" => $payment_method,
                        ":status" => $status
                    ]);

                    $success = "Payment registered successfully!";
                }
            }
        }
    }
}

// Get registered children
$stmt = $pdo->prepare("
    SELECT child_id, full_name
    FROM children
    ORDER BY full_name
");

$stmt->execute();

$children = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get payment records
$stmt = $pdo->prepare("
    SELECT
        payments.payment_id,
        children.full_name,
        payments.amount,
        payments.payment_date,
        payments.payment_method,
        payments.status
    FROM payments
    INNER JOIN children
        ON payments.child_id = children.child_id
    ORDER BY payments.payment_id DESC
");

$stmt->execute();

$payment_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>