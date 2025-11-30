<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Catering Management System</title>
    <link rel="stylesheet" href="/catering_ms/css/main.css">
</head>
<body>

<header class="site-header">

    <div class="logo-box">
        <img src="/catering_ms/images/logo-transparent-png.png" class="logo">
    </div>

    <div class="brand-title">Catering Management System</div>

    <?php if (!empty($_SESSION['customerID']) || !empty($_SESSION['staffID'])): ?>
        <nav class="top-nav">
            <?php if (!empty($_SESSION['customerID'])): ?>
                <a href="/catering_ms/controller/customer.php?action=dashboard">Dashboard</a>
                <a href="/catering_ms/index.php?action=logout">Logout</a>
            <?php endif; ?>

            <?php if (!empty($_SESSION['staffID'])): ?>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="/catering_ms/controller/admin.php?action=dashboard">Admin Panel</a>
                <?php else: ?>
                    <a href="/catering_ms/controller/staff.php?action=dashboard">Staff Panel</a>
                <?php endif; ?>

                <a href="/catering_ms/controller/login.php?action=logout">Logout</a>

            <?php endif; ?>

        </nav>
    <?php endif; ?>

</header>

<main>
