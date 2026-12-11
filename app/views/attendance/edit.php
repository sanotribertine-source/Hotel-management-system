<?php
require_once __DIR__ . "/../../controllers/EditAttendanceController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance - SANO Daycare</title>
    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
    <p>Edit Attendance Record</p>
</header>

<main>

    <h2>Update Attendance</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Select Child</label>

        <select name="child_id" required>
            <?php foreach ($children as $child): ?>
                <option value="<?= (int)$child["child_id"] ?>"
                    <?= $child["child_id"] == $attendance["child_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($child["full_name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Attendance Date</label>

        <input type="date" name="attendance_date"
               value="<?= htmlspecialchars($attendance["attendance_date"]) ?>"
               required>

        <br><br>

        <label>Status</label>

        <select name="status" required>
            <option value="Present" <?= $attendance["status"] === "Present" ? "selected" : "" ?>>Present</option>
            <option value="Absent" <?= $attendance["status"] === "Absent" ? "selected" : "" ?>>Absent</option>
            <option value="Late" <?= $attendance["status"] === "Late" ? "selected" : "" ?>>Late</option>
        </select>

        <br><br>

        <button type="submit">Update Attendance</button>

    </form>

    <br>

    <a href="index.php">Back to Attendance Records</a>

</main>

</body>
</html>
