<?php include('header.php'); ?> 

<style>
.table-scroll {
    width: 100%;
    overflow-x: auto;
    padding-bottom: 10px;
}

.admin-booking-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; 
    min-width: 1850px !important; 
}

.admin-booking-table th {
    background: #222;
    color: #fff;
    padding: 12px;
    text-align: left;
}

.admin-booking-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    vertical-align: middle;
    word-wrap: break-word;
}

.admin-booking-table th:nth-child(1), .admin-booking-table td:nth-child(1) { width: 150px; }
.admin-booking-table th:nth-child(2), .admin-booking-table td:nth-child(2) { width: 110px; }
.admin-booking-table th:nth-child(3), .admin-booking-table td:nth-child(3) { width: 100px; }
.admin-booking-table th:nth-child(4), .admin-booking-table td:nth-child(4) { width: 200px; }
.admin-booking-table th:nth-child(5), .admin-booking-table td:nth-child(5) { width: 80px; }
.admin-booking-table th:nth-child(6), .admin-booking-table td:nth-child(6) { width: 120px; }
.admin-booking-table th:nth-child(7), .admin-booking-table td:nth-child(7) { width: 150px; }
.admin-booking-table th:nth-child(8), .admin-booking-table td:nth-child(8) { width: 220px; }
.admin-booking-table th:nth-child(9), .admin-booking-table td:nth-child(9) { width: 220px; }
.admin-booking-table th:nth-child(10), .admin-booking-table td:nth-child(10) { width: 180px; }

.actions-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.btn-complete {
    background: #28a745;
    color: white !important;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.btn-disabled {
    background: #bbb;
    color: #555 !important;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: not-allowed;
    font-weight: bold;
}
</style>

<div class="dashboard-container">

<h1>All Bookings (Admin)</h1>

<p><a href="../controller/admin.php?action=dashboard">← Back to Admin Dashboard</a></p>

<div class="table-scroll">

<table class="table admin-booking-table">
    <tr>
        <th>Customer</th>
        <th>Date</th>
        <th>Time</th>
        <th>Location</th>
        <th>Guests</th>
        <th>Status</th>
        <th>Payment</th>
        <th>Payment Actions</th>
        <th>Staff Actions</th>
        <th>Completion</th>
    </tr>

    <?php foreach ($bookings as $b): ?>

    <?php
        $eventDT = strtotime($b['eventDate'] . " " . $b['eventTime']);
        $now = time();

        $canComplete = (
            $b['paymentStatus'] === 'paid' &&
            $eventDT < $now &&
            $b['status'] !== 'completed'
        );
    ?>

    <tr>
        <td><?php echo htmlspecialchars($b['fullName']); ?></td>
        <td><?php echo $b['eventDate']; ?></td>
        <td><?php echo $b['eventTime']; ?></td>
        <td><?php echo htmlspecialchars($b['location']); ?></td>
        <td><?php echo $b['guests']; ?></td>

        <td>
            <?php if ($b['status'] === 'pending'): ?>
                <span class="status pending">Pending</span>
            <?php elseif ($b['status'] === 'confirmed'): ?>
                <span class="status confirmed">Confirmed</span>
            <?php elseif ($b['status'] === 'completed'): ?>
                <span class="status confirmed">Completed</span>
            <?php else: ?>
                <span class="status cancelled">Cancelled</span>
            <?php endif; ?>
        </td>

        <td>
            <?php if ($b['paymentStatus'] === 'paid'): ?>
                <span class="status confirmed">
                    Paid ($<?php echo number_format($b['paymentAmount'], 2); ?>)
                </span>
                <br><small><?php echo $b['paymentDate']; ?></small>
            <?php else: ?>
                <span class="status pending">Unpaid</span>
            <?php endif; ?>
        </td>

        <!-- PAYMENT ACTIONS -->
        <td>
            <div class="actions-group">
                <a class="btn-blue" 
                   href="../controller/invoice.php?action=view&bookingID=<?php echo $b['bookingID']; ?>">
                    View Invoice
                </a>

                <?php if ($b['paymentStatus'] !== 'paid'): ?>
                    <a class="btn-green"
                       href="../controller/admin.php?action=payment_form&bookingID=<?php echo $b['bookingID']; ?>">
                        Mark Paid
                    </a>
                <?php endif; ?>
            </div>
        </td>

        <!-- STAFF ACTIONS -->
        <td>
            <div class="actions-group">
                <a class="btn-blue"
                   href="staff_tasks.php?action=view&bookingID=<?php echo $b['bookingID']; ?>">
                    Assign Tasks
                </a>

                <?php if ($b['status'] === 'pending'): ?>
                    <a class="btn-green"
                       href="../controller/admin.php?action=approve_booking&bookingID=<?php echo $b['bookingID']; ?>">
                        Approve
                    </a>

                    <a class="btn-red"
                       href="../controller/admin.php?action=reject_booking&bookingID=<?php echo $b['bookingID']; ?>">
                        Reject
                    </a>
                <?php endif; ?>
            </div>
        </td>

        <!-- COMPLETION -->
        <td>
            <?php if ($canComplete): ?>
                <a class="btn-complete"
                   href="../controller/admin.php?action=complete_booking&bookingID=<?php echo $b['bookingID']; ?>">
                    Complete Booking
                </a>
            <?php else: ?>
                <button class="btn-disabled"
                    title="Booking must be paid & event must have passed to complete.">
                    Complete Booking
                </button>
            <?php endif; ?>
        </td>

    </tr>
    <?php endforeach; ?>

</table>
</div>
</div>

<?php include('footer.php'); ?>
