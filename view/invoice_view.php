<?php include('header.php'); ?>

<style>
.invoice-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    max-width: 800px;
    margin: 30px auto;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

.invoice-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.invoice-header img {
    height: 80px;
    background: white;
    padding: 5px;
}

.invoice-title {
    font-size: 32px;
    margin: 0;
    color: #b22222;
}

.invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.invoice-table th {
    background: #b22222;
    color: white;
    padding: 10px;
    text-align: left;
}

.invoice-table td {
    padding: 10px;
    border-bottom: 1px solid #ccc;
}

.total-box {
    text-align: right;
    font-size: 22px;
    margin-top: 20px;
    font-weight: bold;
}

.download-btn {
    background: green;
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 20px;
    display: inline-block;
    cursor: pointer;
}

@media print {
    .download-btn,
    header,
    footer,
    a {
        display: none !important;
    }

    body {
        background: white;
        margin: 0;
        padding: 0;
    }

    .invoice-container {
        box-shadow: none !important;
        margin: 0;
        padding: 0;
    }
}
</style>

<div class="invoice-container">

    <div class="invoice-header">
        <img src="/catering_ms/images/logo-transparent-png.png">
        <h1 class="invoice-title">Invoice</h1>
    </div>

    <p><strong>Customer:</strong> <?php echo htmlspecialchars($booking['fullName']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
    <p><strong>Event Date:</strong> <?php echo htmlspecialchars($booking['eventDate']); ?></p>
    <p><strong>Event Time:</strong> <?php echo htmlspecialchars($booking['eventTime']); ?></p>
    <p><strong>Location:</strong> <?php echo htmlspecialchars($booking['location']); ?></p>

    <table class="invoice-table">
        <tr>
            <th>Dish</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($dishes as $d): ?>
        <tr>
            <td><?php echo htmlspecialchars($d['dishName']); ?></td>
            <td>$<?php echo number_format($d['price'], 2); ?></td>
            <td><?php echo $d['quantity']; ?></td>
            <td>$<?php echo number_format($d['price'] * $d['quantity'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p class="total-box">
        Total: $<?php echo number_format($total, 2); ?>
    </p>

    <hr>

    <h2>Payment Status</h2>

    <?php if ($booking['paymentStatus'] === 'paid'): ?>
        <p><strong>Status:</strong> <span class="status confirmed">Paid</span></p>
        <p><strong>Amount Paid:</strong> $<?php echo number_format($booking['paymentAmount'], 2); ?></p>
        <p><strong>Date Paid:</strong> <?php echo $booking['paymentDate']; ?></p>
    <?php else: ?>
        <p><strong>Status:</strong> <span class="status pending">Unpaid</span></p>
        <p><strong>Total Due:</strong> $<?php echo number_format($total, 2); ?></p>
        <p><em>Please contact admin to make payment.</em></p>
    <?php endif; ?>
    <a class="download-btn"
       href="../controller/invoice.php?action=pdf&bookingID=<?php echo $booking['bookingID']; ?>">
        Download PDF
    </a>

</div>

<?php include('footer.php'); ?>
