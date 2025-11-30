<?php
include('header.php');
?>

<h1>Login</h1>

<?php if (!empty($error)) : ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form action="../controller/login.php" method="post">
    <input type="hidden" name="action" value="do_login">

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Login As:</label><br>
    <select name="role" required>
        <option value="customer">Customer</option>
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
    </select>
    <br><br>

    <input type="submit" value="Login">
</form>

<?php
include('footer.php');
?>