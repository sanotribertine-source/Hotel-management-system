<?php

require_once __DIR__ . "/../../controllers/PaymentController.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payments Management - SANO Daycare</title>

    <link rel="stylesheet" href="/online_daycare/public/assets/style.css">
</head>

<body>

<header>
    <h1>SANO Daycare Management System</h1>
    <p>Payments Management</p>
</header>

<main>

    <h2>Register Child Payment</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p style="color:green;">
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

        <br><br>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" min="0.01" required>

        <br><br>

        <label>Payment Date</label>
        <input type="date" name="payment_date"
               value="<?= date("Y-m-d") ?>" required>

        <br><br>

        <label>Payment Method</label>

        <select name="payment_method" required>
            <option value="">-- Select Method --</option>
            <option value="Mobile Money">Mobile Money</option>
            <option value="Cash">Cash</option>
            <option value="Bank Transfer">Bank Transfer</option>
        </select>

        <br><br>

        <label>Status</label>

        <select name="status" required>
            <option value="">-- Select Status --</option>
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
            <option value="Overdue">Overdue</option>
        </select>

        <br><br>

        <button type="submit">Register Payment</button>

    </form>

    <hr>

    <h2>Payment Records</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Child Name</th>
            <th>Amount</th>
            <th>Payment Date</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($payment_records as $record): ?>

            <tr>

                <td><?= (int)$record["payment_id"] ?></td>

                <td><?= htmlspecialchars($record["full_name"]) ?></td>

                <td><?= htmlspecialchars($record["amount"]) ?></td>

                <td><?= htmlspecialchars($record["payment_date"]) ?></td>

                <td><?= htmlspecialchars($record["payment_method"]) ?></td>

                <td><?= htmlspecialchars($record["status"]) ?></td>

                <td>

                    <a href="edit.php?id=<?= (int)$record["payment_id"] ?>">
                        Edit
                    </a>

                    <form method="POST" action="delete.php"
                          style="display:inline;">

                        <input type="hidden" name="payment_id"
                               value="<?= (int)$record["payment_id"] ?>">

                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this payment?')">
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
