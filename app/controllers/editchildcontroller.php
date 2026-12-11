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

$child_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$child_id) {
    die("Invalid child ID.");
}

// Get child information
$stmt = $pdo->prepare("
    SELECT *
    FROM children
    WHERE child_id = :id
");

$stmt->execute([":id" => $child_id]);

$child = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$child) {
    die("Child not found.");
}

// Get registered parents
$stmt = $pdo->prepare("
    SELECT
        parents.parent_id,
        COALESCE(users.full_name, CONCAT('Parent #', parents.parent_id)) AS full_name
    FROM parents
    LEFT JOIN users ON parents.user_id = users.user_id
    ORDER BY parents.parent_id
");

$stmt->execute();

$registered_parents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Update child information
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
            $enrollment_date === "" ||
            $gender === ""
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
            $enrollment_date > date("Y-m-d") ||
            $date_of_birth > $enrollment_date
        ) {
            $error = "Please check the child's dates.";

        } else {

            $check = $pdo->prepare("
                SELECT parent_id
                FROM parents
                WHERE parent_id = :id
            ");

            $check->execute([":id" => $parent_id]);

            if (!$check->fetch()) {
                $error = "Selected parent does not exist.";

            } else {

                $stmt = $pdo->prepare("
                    UPDATE children
                    SET
                        parent_id = :parent_id,
                        full_name = :full_name,
                        date_of_birth = :dob,
                        gender = :gender,
                        enrollment_date = :enrollment_date
                    WHERE child_id = :id
                ");

                $stmt->execute([
                    ":parent_id" => $parent_id,
                    ":full_name" => $full_name,
                    ":dob" => $date_of_birth,
                    ":gender" => $gender,
                    ":enrollment_date" => $enrollment_date,
                    ":id" => $child_id
                ]);

                header("Location: index.php?updated=1");
                exit();
            }
        }
    }

    // Keep submitted values in the form if validation fails
    $child["full_name"] = $full_name;
    $child["parent_id"] = $parent_id ?: $child["parent_id"];
    $child["date_of_birth"] = $date_of_birth;
    $child["gender"] = $gender;
    $child["enrollment_date"] = $enrollment_date;
}

?>