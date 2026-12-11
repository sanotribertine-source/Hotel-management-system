<?php

require_once __DIR__ . "/../../controllers/ChildController.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Children Management - SANO Daycare</title>

    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">

</head>
<script src="/online_daycare/public/assets/script.js" defer></script>

<body>

    <header>
        <h1>SANO Daycare Management System</h1>
        <p>Children Management</p>
    </header>

    <main>

    <h2>Search Children</h2>

<input
    type="text"
    id="childSearch"
    placeholder="Type a child's name..."
>

<div id="searchResults"></div>

        <h2>Register a New Child</h2>
        <?php if (isset($_GET["deleted"])): ?>
    <p style="color: green;">
        Child deleted successfully!
    </p>
<?php endif; ?>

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

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
            >

            <label>Child's Full Name</label>
            <input type="text" name="full_name" required>

            <label>Select Parent</label>

            <select name="parent_id" required>
                <option value="">-- Select Parent --</option>

                <?php foreach ($registered_parents as $parent): ?>

                    <option value="<?= (int)$parent["parent_id"] ?>">
                        <?= htmlspecialchars($parent["full_name"]) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Date of Birth</label>
            <input type="date" name="date_of_birth" required>

            <label>Gender</label>

            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>Enrollment Date</label>
            <input type="date" name="enrollment_date" required>

            <button type="submit">Register Child</button>

        </form>

        <hr>

        <h2>Registered Children</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Child's Name</th>
                <th>Parent's Name</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Enrollment Date</th>
                <th>Action</th>
            </tr>

            <?php foreach ($children as $child): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($child["child_id"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($child["full_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($child["parent_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($child["date_of_birth"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($child["gender"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($child["enrollment_date"]) ?>
                    </td>

                   <td>
    <a href="edit.php?id=<?= (int)$child["child_id"] ?>">
        Edit
    </a>

    <form method="POST" action="delete.php"
          onsubmit="return confirm('Are you sure you want to delete this child?');">

        <input type="hidden" name="child_id"
               value="<?= (int)$child["child_id"] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <button type="submit">Delete</button>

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