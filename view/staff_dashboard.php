<?php include('header.php'); ?>

<div class="dashboard-container">

    <h1>Welcome, <?php echo $_SESSION['staffName']; ?> (staff)</h1>

    <div class="pending-box">
        <strong>Pending Tasks:</strong>
        <span class="pending-count"><?php echo $pendingTasks; ?></span>
    </div>

    <h2>All Bookings</h2>

    <table class="table">
        <tr>
            <th>Customer</th>
            <th>Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Guests</th>
            <th>Status</th>
            <th>Tasks</th>
        </tr>

        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?php echo $b['fullName']; ?></td>
            <td><?php echo $b['eventDate']; ?></td>
            <td><?php echo $b['eventTime']; ?></td>
            <td><?php echo $b['location']; ?></td>
            <td><?php echo $b['guests']; ?></td>

            <td>
                <?php if ($b['status'] == 'pending'): ?>
                    <span class="status pending">Pending</span>
                <?php elseif ($b['status'] == 'confirmed'): ?>
                    <span class="status confirmed">Confirmed</span>
                <?php elseif ($b['status'] == 'cancelled'): ?>
                    <span class="status cancelled">Cancelled</span>
                <?php endif; ?>
            </td>

            <td>
                <a class="btn-blue" 
                   href="staff_tasks.php?action=view&bookingID=<?php echo $b['bookingID']; ?>">
                   View / Assign Tasks
                </a>

                <?php if ($b['status'] == 'pending'): ?>
                    <a class="btn-green" 
                       href="../controller/staff.php?action=approve_booking&bookingID=<?php echo $b['bookingID']; ?>">
                       Approve
                    </a>

                    <a class="btn-red" 
                       href="../controller/staff.php?action=reject_booking&bookingID=<?php echo $b['bookingID']; ?>">
                       Reject
                    </a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

<?php include('footer.php'); ?>
