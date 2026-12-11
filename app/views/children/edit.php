<?php
require_once __DIR__ . "/../../controllers/EditChildController.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Child - SANO Daycare</title>
    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
    <p>Edit Child Information</p>
</header>

<main>

    <h2>Update Child Details</h2>

    <?php if ($error !== ""): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Child's Full Name</label>
        <input type="text" name="full_name"
               value="<?= htmlspecialchars($child["full_name"]) ?>" required>

        <label>Select Parent</label>

        <select name="parent_id" required>
            <?php foreach ($registered_parents as $parent): ?>
                <option value="<?= (int)$parent["parent_id"] ?>"
                    <?= $child["parent_id"] == $parent["parent_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($parent["full_name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth"
               value="<?= htmlspecialchars($child["date_of_birth"]) ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="Male" <?= $child["gender"] === "Male" ? "selected" : "" ?>>
                Male
            </option>
            <option value="Female" <?= $child["gender"] === "Female" ? "selected" : "" ?>>
                Female
            </option>
        </select>

        <label>Enrollment Date</label>
        <input type="date" name="enrollment_date"
               value="<?= htmlspecialchars($child["enrollment_date"]) ?>" required>

        <button type="submit">Save Changes</button>

    </form>

    <br>

    <a href="index.php">Back to Children</a>

</main>

</body>
</html>