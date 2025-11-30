<?php
include('header.php');
?>

<h1>Add Staff Member</h1>

<form action="../controller/admin.php" method="post">
    <input type="hidden" name="action" value="staff_add">

    <label>Name:</label><br>
    <input type="text" name="fullName" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Role:</label><br>
    <select name="role">
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <input type="submit" value="Add Staff">
</form>

<?php
include('footer.php');
?>