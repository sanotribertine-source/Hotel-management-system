?variant="standard" title="Attendance Management Page" id="83621"

<?php

session_start();

require_once __DIR__ . "/../../db.php";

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
                            $error = "Attendance already exists for this child on this date.";
                        } else {
                            $error = "Attendance recording failed.";
                        }
                    }
                }
            }
        }
    }
}

// Get children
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

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - SANO Daycare</title>
    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
    <p>Attendance Management</p>
</header>

<main>
<h2>Record Child Attendance</h2>

<?php if ($error !== ""): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<?php if ($success !== ""): ?>
    <p style="color: green;">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <label>Select Child</label>

    <select name="child_id" required>
        <option value="">-- Select Child --</option>

        <?php foreach ($children as $child): ?>
            <option value="<?= (int)$child["child_id"] ?>">
                <?= htmlspecialchars($child["full_name"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Attendance Date</label>

    <input type="date" name="attendance_date"
           value="<?= date("Y-m-d") ?>" required>

    <label>Attendance Status</label>

    <select name="status" required>
        <option value="">-- Select Status --</option>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
        <option value="Late">Late</option>
    </select>

    <button type="submit">Record Attendance</button>

</form>

<hr>

<h2>Attendance Records</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Child Name</th>
        <th>Attendance Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($attendance_records as $record): ?>
        <tr>
            <td><?= (int)$record["attendance_id"] ?></td>

            <td><?= htmlspecialchars($record["full_name"]) ?></td>

            <td><?= htmlspecialchars($record["attendance_date"]) ?></td>

            <td><?= htmlspecialchars($record["status"]) ?></td>

            <td>
                <a href="edit.php?id=<?= (int)$record["attendance_id"] ?>">
                    Edit
                </a>

                <form method="POST" action="delete.php" style="display:inline;">
                    <input type="hidden" name="attendance_id"
                           value="<?= (int)$record["attendance_id"] ?>">

                    <input type="hidden" name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this attendance record?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<a href="../dashboard/index.php">Back to Dashboard</a>
</main>

</body>
</html>
