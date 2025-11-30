<?php include('header.php'); ?>

<div class="dashboard-container">

    <h1>Tasks for Booking #<?php echo htmlspecialchars($_GET['bookingID']); ?></h1>

    <p>
        <a class="btn-back" href="../controller/staff.php?action=dashboard">
            ⬅ Back to Staff Dashboard
        </a>
    </p>

    <h2>Existing Tasks</h2>

    <table class="table">
        <tr>
            <th>Staff</th>
            <th>Description</th>
            <th>Due Date</th>
            <th>Status</th>
            <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Edit</th>
            <?php endif; ?>
            <th>Complete</th>
        </tr>

        <?php if (empty($tasks)): ?>
            <tr>
                <td colspan="<?php echo (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin') ? '6' : '5'; ?>">
                    No tasks assigned yet.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($tasks as $t): ?>
                <?php $taskStatus = $t['status'] ?? 'Pending'; ?>
                <tr>
                    <td><?php echo htmlspecialchars($t['fullName']); ?></td>
                    <td><?php echo htmlspecialchars($t['taskDesc']); ?></td>
                    <td><?php echo htmlspecialchars($t['dueDate']); ?></td>

                    <td>
                        <?php if ($taskStatus === 'Pending'): ?>
                            <span class="badge pending">Pending</span>
                        <?php elseif ($taskStatus === 'Completed'): ?>
                            <span class="badge confirmed">Completed</span>
                        <?php else: ?>
                            <span class="badge cancelled">
                                <?php echo htmlspecialchars($taskStatus); ?>
                            </span>
                        <?php endif; ?>
                    </td>


                    <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <td>
                            <a class="btn-edit"
                               href="staff_tasks.php?action=edit_task&taskID=<?php echo $t['taskID']; ?>">
                                Edit
                            </a>
                        </td>
                    <?php endif; ?>

                    <td>
                        <?php if ($taskStatus !== 'Completed'): ?>
                            <a class="btn-green"
                               href="staff_tasks.php?action=complete_task&taskID=<?php echo $t['taskID']; ?>&bookingID=<?php echo $t['bookingID']; ?>">
                                Mark Done
                            </a>
                        <?php else: ?>
                            <span class="badge confirmed">✔</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <hr>

    <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <h2>Assign New Task</h2>

        <form action="staff_tasks.php" method="post">
            <input type="hidden" name="action" value="add_task">
            <input type="hidden" name="bookingID"
                   value="<?php echo htmlspecialchars($_GET['bookingID']); ?>">

            <label>Assign To:</label><br>
            <select name="staffID" required>
                <?php foreach ($staff_list as $s): ?>
                    <option value="<?php echo $s['staffID']; ?>">
                        <?php echo htmlspecialchars($s['fullName']); ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Task Description:</label><br>
            <input type="text" name="taskDesc" required><br><br>

            <label>Due Date:</label><br>
            <input type="date" name="dueDate" required><br><br>

            <input type="submit" class="btn-submit" value="Assign Task">
        </form>
    <?php endif; ?>

</div>

<?php include('footer.php'); ?>
