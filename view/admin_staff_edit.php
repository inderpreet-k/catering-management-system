<?php
include('header.php');
?>

<h1>Edit Staff Member</h1>

<form action="../controller/admin.php" method="post">
    <input type="hidden" name="action" value="staff_edit">
    <input type="hidden" name="staffID" value="<?php echo $s['staffID']; ?>">

    <label>Name:</label><br>
    <input type="text" name="fullName" value="<?php echo $s['fullName']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $s['email']; ?>" required><br><br>

    <label>Role:</label><br>
    <select name="role">
        <option value="staff" <?php if ($s['role'] === 'staff') echo 'selected'; ?>>Staff</option>
        <option value="admin" <?php if ($s['role'] === 'admin') echo 'selected'; ?>>Admin</option>
    </select><br><br>

    <input type="submit" value="Save Changes">
</form>

<?php
include('footer.php');
?>