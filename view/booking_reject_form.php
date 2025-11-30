<?php include('header.php'); ?>

<h1>Reject Booking</h1>

<p><strong>Booking ID:</strong> <?php echo $_GET['bookingID']; ?></p>

<form action="../controller/staff.php" method="post">
    <input type="hidden" name="action" value="reject_booking">
    <input type="hidden" name="bookingID" value="<?php echo $_GET['bookingID']; ?>">

    <label>Reason for Rejection:</label><br>
    <textarea name="reason" required rows="4" cols="50"></textarea><br><br>

    <button type="submit" class="btn btn-danger">Reject Booking</button>
</form>

<?php include('footer.php'); ?>
