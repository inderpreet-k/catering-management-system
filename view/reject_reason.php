<?php include('header.php'); ?>

<div class="dashboard-container">
    <h1>Reject Booking</h1>

    <form action="../controller/staff.php" method="post">
        <input type="hidden" name="action" value="reject">
        <input type="hidden" name="bookingID" value="<?php echo $bookingID; ?>">

        <label>Reason for Rejection:</label>
        <textarea name="reason" required style="width:100%;height:120px;"></textarea>

        <br><br>
        <button class="btn-reject" type="submit">Submit Rejection</button>
    </form>
</div>

<?php include('footer.php'); ?>
