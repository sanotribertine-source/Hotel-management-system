<?php

require_once __DIR__ . "/../../controllers/EditPaymentController.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payment - SANO Daycare</title>

    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
</header>

<main>

    <h2>Edit Payment</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Child</label>

        <select name="child_id" required>

            <?php foreach ($children as $child): ?>

                <option value="<?= $child["child_id"] ?>"
                    <?= $payment["child_id"] == $child["child_id"] ? "selected" : "" ?>>

                    <?= htmlspecialchars($child["full_name"]) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Amount</label>

        <input type="number" name="amount" step="0.01"
               min="0.01"
               value="<?= htmlspecialchars($payment["amount"]) ?>" required>

        <br><br>

        <label>Payment Date</label>

        <input type="date" name="payment_date"
               value="<?= htmlspecialchars($payment["payment_date"]) ?>" required>

        <br><br>

        <label>Payment Method</label>

        <select name="payment_method" required>

            <option value="Mobile Money" <?= $payment["payment_method"] == "Mobile Money" ? "selected" : "" ?>>Mobile Money</option>

            <option value="Cash" <?= $payment["payment_method"] == "Cash" ? "selected" : "" ?>>Cash</option>

            <option value="Bank Transfer" <?= $payment["payment_method"] == "Bank Transfer" ? "selected" : "" ?>>Bank Transfer</option>

        </select>

        <br><br>

        <label>Status</label>

        <select name="status" required>

            <option value="Paid" <?= $payment["status"] == "Paid" ? "selected" : "" ?>>Paid</option>

            <option value="Pending" <?= $payment["status"] == "Pending" ? "selected" : "" ?>>Pending</option>

            <option value="Overdue" <?= $payment["status"] == "Overdue" ? "selected" : "" ?>>Overdue</option>

        </select>

        <br><br>

        <button type="submit">Update Payment</button>

    </form>

    <br>

    <a href="index.php">Back to Payments</a>

</main>

</body>
</html>