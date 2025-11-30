<?php
include('header.php');
?>
<h1>Edit Task</h1>

<form action="staff_tasks.php" method="post">
    <input type="hidden" name="action" value="update_task">
    <input type="hidden" name="taskID" value="<?php echo $task['taskID']; ?>">
    <input type="hidden" name="bookingID" value="<?php echo $task['bookingID']; ?>">

    <label>Assign To:</label><br>
    <select name="staffID" required>
        <?php foreach ($staff_list as $s) : ?>
            <option value="<?php echo $s['staffID']; ?>" 
                <?php if ($s['staffID'] == $task['staffID']) echo 'selected'; ?>>
                <?php echo $s['fullName']; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Description:</label><br>
    <input type="text" name="taskDesc" value="<?php echo $task['taskDesc']; ?>" required><br><br>

    <label>Due Date:</label><br>
    <input type="date" name="dueDate" value="<?php echo $task['dueDate']; ?>" required><br><br>

    <input type="submit" value="Save Changes">
</form>

<?php
include('footer.php');
?>