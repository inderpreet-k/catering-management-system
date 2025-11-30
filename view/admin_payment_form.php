<?php include('header.php'); ?>

<div class="dashboard-container">

    <h1>Record Payment for Booking #<?php echo $booking['bookingID']; ?></h1>

    <p><a href="../controller/admin.php?action=booking_list">← Back to Bookings</a></p>

    <h3>Booking Summary</h3>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($booking['fullName']); ?></p>
    <p><strong>Event Date:</strong> <?php echo $booking['eventDate']; ?></p>
    <p><strong>Event Time:</strong> <?php echo $booking['eventTime']; ?></p>
    <p><strong>Current Payment Status:</strong> <?php echo $booking['paymentStatus']; ?></p>
    <p><strong>Total Amount Due:</strong> $<?php echo number_format($total, 2); ?></p>

    <hr>

    <form action="../controller/admin.php" method="post">
        <input type="hidden" name="action" value="record_payment">
        <input type="hidden" name="bookingID" value="<?php echo $booking['bookingID']; ?>">

        <label>Amount Received:</label><br>
        <input type="number" step="0.01"
               name="paymentAmount"
               value="<?php echo number_format($total, 2, '.', ''); ?>"
               required><br><br>

        <label>Date Paid:</label><br>
        <input type="date" name="paymentDate" required><br><br>

        <input type="submit" class="btn-green" value="Save Payment">
    </form>

</div>

<?php include('footer.php'); ?>
