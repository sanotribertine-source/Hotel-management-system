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

// Record attendance
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $child_id = filter_var($_POST["child_id"] ?? "", FILTER_VALIDATE_INT);
        $attendance_date = $_POST["attendance_date"] ?? "";
        $status = $_POST["status"] ?? "";

        if (!$child_id || $attendance_date === "" || $status === "") {
            $error = "Please fill in all required fields.";

        } elseif (!in_array($status, ["Present", "Absent", "Late"], true)) {
            $error = "Invalid attendance status.";

        } else {

            $date = DateTime::createFromFormat("!Y-m-d", $attendance_date);

            if (
                !$date ||
                $date->format("Y-m-d") !== $attendance_date ||
                $attendance_date > date("Y-m-d")
            ) {
                $error = "Please enter a valid attendance date.";

            } else {

                $check = $pdo->prepare(
                    "SELECT child_id FROM children WHERE child_id = :id"
                );

                $check->execute([":id" => $child_id]);

                if (!$check->fetch()) {
                    $error = "Selected child does not exist.";

                } else {

                    try {

                        $stmt = $pdo->prepare("
                            INSERT INTO attendance
                            (child_id, attendance_date, status)
                            VALUES
                            (:child_id, :attendance_date, :status)
                        ");

                        $stmt->execute([
                            ":child_id" => $child_id,
                            ":attendance_date" => $attendance_date,
                            ":status" => $status
                        ]);

                        $success = "Attendance recorded successfully!";

                    } catch (PDOException $e) {

                        if ($e->getCode() == "23000") {
                            $error = "Attendance has already been recorded for this child on this date.";
                        } else {
                            $error = "Attendance recording failed.";
                        }
                    }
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

// Get attendance records
$stmt = $pdo->prepare("
    SELECT
        attendance.attendance_id,
        children.full_name,
        attendance.attendance_date,
        attendance.status
    FROM attendance
    INNER JOIN children
        ON attendance.child_id = children.child_id
    ORDER BY attendance.attendance_date DESC
");

$stmt->execute();

$attendance_records = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>