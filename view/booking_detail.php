<?php include('header.php'); ?>

<div class="dashboard-container">

<h1>Booking Details</h1>

<p><a href="../controller/customer.php?action=dashboard">⬅ Back to Dashboard</a></p>

<h2>Event Information</h2>

<p><strong>Date:</strong> <?php echo $booking['eventDate']; ?></p>
<p><strong>Time:</strong> <?php echo $booking['eventTime']; ?></p>
<p><strong>Location:</strong> <?php echo htmlspecialchars($booking['location']); ?></p>
<p><strong>Guests:</strong> <?php echo $booking['guests']; ?></p>

<p>
    <strong>Status:</strong>
    <?php if ($booking['status'] === "pending") : ?>
        <span class="badge pending">Pending</span>
    <?php elseif ($booking['status'] === "confirmed") : ?>
        <span class="badge confirmed">Confirmed</span>
    <?php elseif ($booking['status'] === "completed") : ?>
        <span class="badge confirmed">Completed</span>
    <?php else: ?>
        <span class="badge cancelled">Cancelled</span>
    <?php endif; ?>
</p>

<hr>

<h2>Task Progress</h2>

<?php
$query = "SELECT st.*, s.fullName
          FROM staff_tasks st
          JOIN staff s ON st.staffID = s.staffID
          WHERE st.bookingID = :bookingID";
$st = $db->prepare($query);
$st->bindValue(':bookingID', $booking['bookingID']);
$st->execute();
$tasks = $st->fetchAll();
$st->closeCursor();
?>

<?php if (empty($tasks)) : ?>
    <p>No tasks assigned yet.</p>
<?php else: ?>

<table class="table">
    <tr>
        <th>Staff</th>
        <th>Description</th>
        <th>Due Date</th>
        <th>Status</th>
    </tr>

    <?php foreach ($tasks as $t): ?>
    <tr>
        <td><?php echo htmlspecialchars($t['fullName']); ?></td>
        <td><?php echo htmlspecialchars($t['taskDesc']); ?></td>
        <td><?php echo $t['dueDate']; ?></td>
        <td><?php echo $t['status']; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>

<hr>

<h2>Invoice</h2>

<p>
    <a class="btn-blue" 
       href="../controller/invoice.php?action=view&bookingID=<?php echo $booking['bookingID']; ?>">
        View Invoice
    </a>
</p>

<p>
    <a class="btn-green"
       href="../controller/invoice.php?action=pdf&bookingID=<?php echo $booking['bookingID']; ?>">
        Download PDF Invoice
    </a>
</p>

</div>

<?php include('footer.php'); ?>
