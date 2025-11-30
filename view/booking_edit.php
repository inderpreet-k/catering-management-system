<?php
include('header.php');
?>

<h1>Edit Booking</h1>

<p><a href="../controller/customer.php?action=dashboard">⬅ Back to Dashboard</a></p>

<form action="../controller/booking.php" method="post">
    <input type="hidden" name="action" value="update_booking">
    <input type="hidden" name="bookingID" value="<?php echo $booking['bookingID']; ?>">

    <label>Event Date:</label><br>
    <input type="date" name="eventDate" value="<?php echo $booking['eventDate']; ?>" required><br><br>

    <label>Event Time:</label><br>
    <input type="time" name="eventTime" value="<?php echo $booking['eventTime']; ?>" required><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" value="<?php echo $booking['location']; ?>" required><br><br>

    <label>Guests:</label><br>
    <input type="number" name="guests" value="<?php echo $booking['guests']; ?>" required><br><br>

    <input type="submit" value="Save Changes">
</form>

<?php
include('footer.php');
?>