<?php

require_once __DIR__ . "/../../controllers/EditParentController.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Parent - SANO Daycare</title>

    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
</header>

<main>

    <h2>Edit Parent Information</h2>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
        >

        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            value="<?= htmlspecialchars($parent["full_name"]) ?>"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($parent["email"]) ?>"
            required
        >

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($parent["phone"]) ?>"
            required
        >

        <label>Address</label>
        <input
            type="text"
            name="address"
            value="<?= htmlspecialchars($parent["address"] ?? "") ?>"
        >

        <button type="submit">Save Changes</button>

    </form>

    <br>

    <a href="index.php">Back to Parents</a>

</main>

</body>
</html>