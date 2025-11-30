<?php include('header.php'); ?>

<h1>Add New Booking</h1>

<p><a href="../controller/customer.php?action=dashboard">⬅ Back to Dashboard</a></p>

<?php if (!empty($error)) : ?>
    <div style="color:red; font-weight:bold; margin-bottom:10px;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form action="../controller/booking.php" method="post">
    <input type="hidden" name="action" value="preview_quote">

    <label>Event Date:</label><br>
    <input type="date" name="eventDate" required><br><br>

    <label>Event Time:</label><br>
    <input type="time" name="eventTime" required><br><br>

    <label>Location:</label><br>
    <input type="text" name="location" required><br><br>

    <label>Guests:</label><br>
    <input type="number" name="guests" required><br><br>

    <h3>Select Dishes</h3>
    <p>Enter quantity (leave blank or 0 to skip):</p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Dish</th>
            <th>Price</th>
            <th>Qty</th>
        </tr>

        <?php foreach ($dishes as $dish) : ?>
        <tr>
            <td><?php echo $dish['dishName']; ?></td>
            <td>$<?php echo number_format($dish['price'], 2); ?></td>
            <td><input type="number" name="dish[<?php echo $dish['dishID']; ?>]" min="0" max="500"></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <input type="submit" value="Preview Quote">
</form>

<?php include('footer.php'); ?>
