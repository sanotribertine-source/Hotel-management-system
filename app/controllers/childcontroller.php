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

// Register a child
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please try again.";

    } else {

        $full_name = trim($_POST["full_name"] ?? "");
        $parent_id = filter_var(
            $_POST["parent_id"] ?? "",
            FILTER_VALIDATE_INT
        );
        $date_of_birth = $_POST["date_of_birth"] ?? "";
        $gender = $_POST["gender"] ?? "";
        $enrollment_date = $_POST["enrollment_date"] ?? "";

        if (
            $full_name === "" ||
            !$parent_id ||
            $date_of_birth === "" ||
            $gender === "" ||
            $enrollment_date === ""
        ) {
            $error = "Please fill in all required fields.";

        } elseif (!in_array($gender, ["Male", "Female"], true)) {
            $error = "Please select a valid gender.";

        } elseif (
            !strtotime($date_of_birth) ||
            !strtotime($enrollment_date)
        ) {
            $error = "Please enter valid dates.";

        } elseif (
            $date_of_birth > date("Y-m-d") ||
            $enrollment_date > date("Y-m-d")
        ) {
            $error = "Dates cannot be in the future.";

        } else {

            try {

                // Confirm that the parent exists
                $check = $pdo->prepare(
                    "SELECT parent_id FROM parents WHERE parent_id = :id"
                );

                $check->execute([":id" => $parent_id]);

                if (!$check->fetch()) {
                    $error = "The selected parent does not exist.";

                } else {

                    $sql = "INSERT INTO children
                            (parent_id, full_name, date_of_birth,
                             gender, enrollment_date)
                            VALUES
                            (:parent_id, :full_name, :dob,
                             :gender, :enrollment_date)";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        ":parent_id" => $parent_id,
                        ":full_name" => $full_name,
                        ":dob" => $date_of_birth,
                        ":gender" => $gender,
                        ":enrollment_date" => $enrollment_date
                    ]);

                    $success = "Child registered successfully!";
                }

            } catch (PDOException $e) {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

// Get registered parents for the form
$stmt = $pdo->prepare("
    SELECT parents.parent_id, users.full_name
    FROM parents
    INNER JOIN users ON parents.user_id = users.user_id
    ORDER BY users.full_name
");

$stmt->execute();
$registered_parents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all registered children
$stmt = $pdo->prepare("
    SELECT
        children.child_id,
        children.full_name,
        children.date_of_birth,
        children.gender,
        children.enrollment_date,
        users.full_name AS parent_name
    FROM children
    INNER JOIN parents
        ON children.parent_id = parents.parent_id
    INNER JOIN users
        ON parents.user_id = users.user_id
    ORDER BY children.child_id DESC
");

$stmt->execute();
$children = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>