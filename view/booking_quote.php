<?php include('header.php'); ?>

<h1>Booking Quote Preview</h1>

<p><a href="../controller/booking.php?action=show_add_form">⬅ Modify Booking</a></p>

<div class="dashboard-container">
    <h2>Event Details</h2>
    <p><strong>Date:</strong> <?= htmlspecialchars($eventDate); ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($eventTime); ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($location); ?></p>
    <p><strong>Guests:</strong> <?= htmlspecialchars($guests); ?></p>

    <h2>Selected Dishes</h2>

    <table class="table">
        <tr>
            <th>Dish</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($selectedDishes as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['dishName']); ?></td>
            <td>$<?= number_format($d['price'], 2); ?></td>
            <td><?= (int)$d['qty']; ?></td>
            <td>$<?= number_format($d['subtotal'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Subtotal: $<?= number_format($total, 2); ?></h3>

    <form method="post" action="../controller/booking.php" style="margin-top:20px;">
        <input type="hidden" name="action" value="add_booking">

        <input type="hidden" name="eventDate" value="<?= htmlspecialchars($eventDate); ?>">
        <input type="hidden" name="eventTime" value="<?= htmlspecialchars($eventTime); ?>">
        <input type="hidden" name="location" value="<?= htmlspecialchars($location); ?>">
        <input type="hidden" name="guests" value="<?= htmlspecialchars($guests); ?>">

        <?php foreach ($_POST['dish'] as $dishID => $qty): ?>
            <input type="hidden" name="dish[<?= (int)$dishID; ?>]" value="<?= (int)$qty; ?>">
        <?php endforeach; ?>

        <button type="submit" class="button">Confirm Booking</button>
    </form>

    <form method="post" action="../controller/invoice.php" style="margin-top:10px;">
        <input type="hidden" name="action" value="quote_pdf">

        <input type="hidden" name="eventDate" value="<?= htmlspecialchars($eventDate); ?>">
        <input type="hidden" name="eventTime" value="<?= htmlspecialchars($eventTime); ?>">
        <input type="hidden" name="location" value="<?= htmlspecialchars($location); ?>">
        <input type="hidden" name="guests" value="<?= htmlspecialchars($guests); ?>">

        <?php foreach ($_POST['dish'] as $dishID => $qty): ?>
            <input type="hidden" name="dish[<?= (int)$dishID; ?>]" value="<?= (int)$qty; ?>">
        <?php endforeach; ?>

        <button type="submit" class="button">Download Quote as PDF</button>
    </form>

</div>

<?php include('footer.php'); ?>
