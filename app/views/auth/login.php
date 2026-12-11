<?php
require_once __DIR__ . "/../../controllers/AuthController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SANO Daycare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="login-container">
        <h1>SANO Daycare</h1>
        <h2>Welcome Back!</h2>
        <p>Please log in to your account.</p>
        
        <?php if (!empty($error)): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
            <div>
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit">Login</button>
        </form>

        <p>Forgot your password? Contact the administrator.</p>
    </div>

</body>
</html>