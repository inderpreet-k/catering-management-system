<?php
include('header.php');
?>

<h1>Staff Members</h1>

<p><a href="../controller/admin.php?action=dashboard">← Back to Admin Dashboard</a></p>
<p><a href="../controller/admin.php?action=staff_add_form">Add New Staff</a></p>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php foreach ($staff as $s): ?>
<tr>
    <td><?php echo $s['fullName']; ?></td>
    <td><?php echo $s['email']; ?></td>
    <td><?php echo $s['role']; ?></td>
    <td><a href="admin.php?action=staff_edit_form&staffID=<?php echo $s['staffID']; ?>">Edit</a></td>
    <td><a href="admin.php?action=staff_delete&staffID=<?php echo $s['staffID']; ?>">Delete</a></td>
</tr>
<?php endforeach; ?>

</table>

<?php
include('footer.php');
?>