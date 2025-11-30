<?php include('header.php'); ?>

<div class="dashboard-container">

<h1>My Profile</h1>

<h2>Your Information</h2>

<p><strong>Name:</strong> <?php echo htmlspecialchars($customer['fullName']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></p>
<p><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?></p>

<hr>

<h2>Your Booking History</h2>

<?php if (empty($bookings)) : ?>
    <p>You have no past bookings.</p>
<?php else: ?>

<table class="table">
    <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Location</th>
        <th>Status</th>
    </tr>

    <?php foreach ($bookings as $b): ?>
    <tr>
        <td><?php echo $b['eventDate']; ?></td>
        <td><?php echo $b['eventTime']; ?></td>
        <td><?php echo htmlspecialchars($b['location']); ?></td>
        <td><?php echo ucfirst($b['status']); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

</div>

<?php include('footer.php'); ?>
