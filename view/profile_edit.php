<?php include('header.php'); ?>

<div class="dashboard-container">

    <h1>My Profile</h1>

    <h2>Your Information</h2>

    <form action="../controller/customer.php" method="post">
        <input type="hidden" name="action" value="update_profile">

        <label>Name:</label><br>
        <input type="text" name="fullName" value="<?php echo $customer['fullName']; ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $customer['email']; ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?php echo $customer['phone']; ?>" required><br><br>

        <button type="submit" class="btn-green">Save Changes</button>
    </form>

    <hr>

    <h2>Your Booking History</h2>

    <table class="table">
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Status</th>
        </tr>

        <?php if (!empty($bookings)) : ?>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?php echo $b['eventDate']; ?></td>
                <td><?php echo $b['eventTime']; ?></td>
                <td><?php echo htmlspecialchars($b['location']); ?></td>
                <td><?php echo ucfirst($b['status']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">You have no past bookings.</td></tr>
        <?php endif; ?>
    </table>

</div>

<?php include('footer.php'); ?>
