<?php include('header.php'); ?>

<div class="dashboard-container">

    <h1>Welcome, <?php echo htmlspecialchars($customer['fullName']); ?>!</h1>

    <a href="../controller/booking.php?action=show_add_form" class="add-link">➕ Add New Booking</a>
    <a href="../controller/customer.php?action=profile" class="add-link">My Profile</a>

    <h2>Your Bookings</h2>

    <table class="table">
        <tr>
            <th>Event Date</th>
            <th>Event Time</th>
            <th>Location</th>
            <th>Guests</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?php echo $b['eventDate']; ?></td>
            <td><?php echo $b['eventTime']; ?></td>
            <td><?php echo htmlspecialchars($b['location']); ?></td>
            <td><?php echo $b['guests']; ?></td>

            <td><?php echo ucfirst($b['status']); ?></td>

            <td>
                <a href="../controller/booking.php?action=view_booking&bookingID=<?php echo $b['bookingID']; ?>" class="btn-blue">View</a>

                <?php if ($b['status'] === 'pending'): ?>
                    <a href="../controller/booking.php?action=edit_form&bookingID=<?php echo $b['bookingID']; ?>" class="btn-green">Edit</a>
                    <a href="../controller/booking.php?action=cancel_booking&bookingID=<?php echo $b['bookingID']; ?>" class="btn-red">Cancel</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

<?php include('footer.php'); ?>
