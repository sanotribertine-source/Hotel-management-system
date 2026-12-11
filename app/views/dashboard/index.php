<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /online_daycare/app/views/auth/login.php");
    exit();
}

$full_name = $_SESSION["full_name"] ?? "User";
$role = $_SESSION["role"] ?? "parent";

?>

<!DOCTYPE html>

<html lang="en">

<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SANO Daycare Dashboard</title>

<link rel="stylesheet"
      href="/online_daycare/public/assets/style.css?v=4">
</head>

<body>
<!-- HEADER -->

<header>

    <div class="header-content">

        <div class="logo-area">

          <img src="/online_daycare/public/assets/images/sano-logo.png"
     alt="SANO Daycare Logo"
     class="logo-image">

            <div>
                <h1>SANO DAYCARE</h1>
                <p>Care, Learning and Happiness</p>
            </div>

        </div>

        <div class="user-info">

            <p>Welcome, <?= htmlspecialchars($full_name) ?></p>

            <p>
                Role: <?= htmlspecialchars(ucfirst($role)) ?>
            </p>

        </div>

    </div>

</header>


<!-- NAVIGATION -->

<nav class="navbar">

    <div class="navbar-content">

        <div>
            <a href="index.php">Dashboard</a>
        </div>

        <a class="logout-button" href="../auth/logout.php">
            Logout
        </a>

    </div>

</nav>


<!-- MAIN CONTENT -->

<main>

    <section class="welcome-section">

        <h2>Hello, <?= htmlspecialchars($full_name) ?>!</h2>

        <p>
            Welcome to SANO Daycare Management System.
            Manage daycare activities from one place.
        </p>

    </section>


    <?php if ($role === "admin" || $role === "staff"): ?>

        <h2 class="section-title">Management Dashboard</h2>

        <div class="dashboard-container">


            <!-- PARENTS CARD -->

            <div class="dashboard-card">

                <img src="/online_daycare/public/assets/images/parents.jpg"
                     alt="Parents with their children"
                     class="card-image">

                <h3>Parents</h3>

                <p>
                    Register, view and manage parent information.
                </p>

                <a href="../parents/index.php">
                    Manage Parents
                </a>

            </div>


            <!-- CHILDREN CARD -->

            <div class="dashboard-card">

                <img src="/online_daycare/public/assets/images/children.jpg"
                     alt="Children playing"
                     class="card-image">

                <h3>Children</h3>

                <p>
                    Register children and manage their information.
                </p>

                <a href="../children/index.php">
                    Manage Children
                </a>

            </div>


            <!-- ATTENDANCE CARD -->

            <div class="dashboard-card">

                <img src="/online_daycare/public/assets/images/attendance.jpg"
                     alt="Teacher checking children's attendance"
                     class="card-image">

                <h3>Attendance</h3>

                <p>
                    Record and monitor children's attendance.
                </p>

                <a href="../attendance/index.php">
                    Manage Attendance
                </a>

            </div>


            <!-- PAYMENTS CARD -->

            <div class="dashboard-card">

                <img src="/online_daycare/public/assets/images/payments.jpg"
                     alt="Daycare payment records"
                     class="card-image">

                <h3>Payments</h3>

                <p>
                    Manage daycare payments and payment records.
                </p>

                <a href="../payments/index.php">
                    Manage Payments
                </a>

            </div>


        </div>

    <?php else: ?>

        <h2 class="section-title">Parent Dashboard</h2>

        <div class="dashboard-card">

            <img src="/online_daycare/public/assets/images/parents.jpg"
                 alt="Parent with child"
                 class="card-image">

            <h3>Parent Account</h3>

            <p>
                Welcome to your parent account.
                Your personal child, attendance and payment
                information will be available here.
            </p>

        </div>

    <?php endif; ?>

</main>


<!-- FOOTER -->

<footer>

    <p>
        &copy; <?= date("Y") ?> SANO Daycare Management System.
        All Rights Reserved.
    </p>

</footer>
</body>

</html>