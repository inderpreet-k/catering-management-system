<?php
include('header.php');
?>

<h1>Customer Registration</h1>

<?php if (!empty($error_message)) : ?>
    <p style="color:red;"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form action="../controller/register.php" method="post">
    <input type="hidden" name="action" value="process_registration">

    <label>Full Name: *</label><br>
    <input type="text" name="fullName" required><br><br>

    <label>Email: *</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone"><br><br>

    <label>Address:</label><br>
    <input type="text" name="address"><br><br>

    <label>Password: *</label><br>
    <input type="password" name="password" required><br>
    <small>
        Password must be at least 8 characters and include at least one letter and one number.
    </small>
    <br><br>

    <input type="submit" value="Register">
</form>

<p><a href="../controller/login.php?action=show_login">Already have an account? Login</a></p>

<?php
include('footer.php');
?>
