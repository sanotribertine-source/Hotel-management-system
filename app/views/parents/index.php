<?php
require_once __DIR__ . "/../../controllers/ParentController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Management - SANO Daycare</title>
    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
    <p>Parent Management</p>
</header>

<main>

    <h2>Register a New Parent</h2>

    <?php if (!empty($error)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET["updated"])): ?>
        <p style="color: green;">
            Parent information updated successfully!
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" minlength="8" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Address</label>
        <input type="text" name="address">

        <button type="submit">Register Parent</button>

    </form>

    <hr>

    <h2>Registered Parents</h2>
    <?php if (isset($_GET["deleted"])): ?>
    <p style="color: green;">
        Parent deleted successfully!
    </p>
<?php endif; ?>

<?php if (isset($_GET["delete_error"])): ?>
    <p style="color: red;">
        This parent cannot be deleted because they have registered children.
    </p>
<?php endif; ?>

    <table>

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php foreach ($parents as $parent): ?>

            <tr>
                <td><?= htmlspecialchars($parent["parent_id"]) ?></td>

                <td><?= htmlspecialchars($parent["full_name"]) ?></td>

                <td><?= htmlspecialchars($parent["email"]) ?></td>

                <td><?= htmlspecialchars($parent["phone"]) ?></td>

                <td><?= htmlspecialchars($parent["address"] ?? "") ?></td>

                <td>

    <a href="edit.php?id=<?= (int)$parent["parent_id"] ?>">
        Edit
    </a>

    <form method="POST" action="delete.php"
          onsubmit="return confirm('Are you sure you want to delete this parent?');">

        <input type="hidden" name="parent_id"
               value="<?= (int)$parent["parent_id"] ?>">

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