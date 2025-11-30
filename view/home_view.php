<?php include('header.php'); ?>

<h1>Welcome to the Catering Management System</h1>

<?php if (empty($_SESSION['customerID']) && empty($_SESSION['staffID'])): ?>

    <p><a class="button" href="index.php?action=login">Login</a></p>
    <p><a class="button" href="controller/register.php?action=show_form">Create Account</a></p>

<?php else: ?>
    <?php if (!empty($_SESSION['customerID'])): ?>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['fullName']); ?>!</p>
        <p><a class="button" href="controller/customer.php?action=dashboard">Go to Dashboard</a></p>
        <p><a class="button" href="index.php?action=logout">Logout</a></p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['staffID'])): ?>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['staffName']); ?>!</p>

        <p><a class="button" href="controller/staff.php?action=dashboard">Staff Panel</a></p>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <p><a class="button" href="controller/admin.php?action=dashboard">Admin Dashboard</a></p>
        <?php endif; ?>

        <p><a class="button" href="controller/login.php?action=logout">Logout</a></p>
    <?php endif; ?>

<?php endif; ?>

<?php include('footer.php'); ?>
