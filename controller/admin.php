<?php
session_start();
require_once('../model/database.php');
require_once('../model/mailer.php');   // email helper

// Only admins allowed
if (!isset($_SESSION['staffID']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?action=show_login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if (!$action) {
    $action = filter_input(INPUT_POST, 'action');
}
if (!$action) {
    $action = 'dashboard';
}

switch ($action) {

    /* ---------------------------------------------------------
       ADMIN DASHBOARD
    ----------------------------------------------------------- */
    case 'dashboard':
        include('../view/admin_dashboard.php');
        break;

    /* ---------------------------------------------------------
       VIEW ALL BOOKINGS (ADMIN)
    ----------------------------------------------------------- */
    case 'booking_list':
        $query = "SELECT b.*, c.fullName, c.email
                  FROM bookings b
                  JOIN customers c ON b.customerID = c.customerID
                  ORDER BY b.eventDate ASC, b.eventTime ASC";
        $st = $db->prepare($query);
        $st->execute();
        $bookings = $st->fetchAll();
        $st->closeCursor();

        include('../view/admin_booking_list.php');
        break;

    /* ---------------------------------------------------------
       PAYMENT FORM
    ----------------------------------------------------------- */
    case 'payment_form':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if (!$bookingID) {
            header("Location: admin.php?action=booking_list");
            exit();
        }

        // Load booking + customer
        $sql = "SELECT b.*, c.fullName, c.email
                FROM bookings b
                JOIN customers c ON b.customerID = c.customerID
                WHERE b.bookingID = :id";
        $st = $db->prepare($sql);
        $st->bindValue(':id', $bookingID);
        $st->execute();
        $booking = $st->fetch();
        $st->closeCursor();

        if (!$booking) {
            header("Location: admin.php?action=booking_list");
            exit();
        }

        // Calculate TOTAL for this booking from booking_dishes
        $total = 0.00;
        $qTotal = "SELECT SUM(d.price * bd.quantity) AS total
                   FROM booking_dishes bd
                   JOIN dishes d ON bd.dishID = d.dishID
                   WHERE bd.bookingID = :id";
        $st2 = $db->prepare($qTotal);
        $st2->bindValue(':id', $bookingID, PDO::PARAM_INT);
        $st2->execute();
        $rowTotal = $st2->fetch();
        $st2->closeCursor();

        if ($rowTotal && $rowTotal['total'] !== null) {
            $total = (float)$rowTotal['total'];
        }

        include('../view/admin_payment_form.php');
        break;

    /* ---------------------------------------------------------
       RECORD PAYMENT
    ----------------------------------------------------------- */
    case 'record_payment':
        $bookingID   = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        $amount      = filter_input(INPUT_POST, 'paymentAmount');
        $paymentDate = filter_input(INPUT_POST, 'paymentDate');

        if ($bookingID && $amount !== null && $paymentDate) {

            // Update booking payment fields
            $sql = "UPDATE bookings
                    SET paymentStatus = 'paid',
                        paymentAmount = :amount,
                        paymentDate   = :pdate
                    WHERE bookingID = :id";

            $st = $db->prepare($sql);
            $st->bindValue(':amount', $amount);
            $st->bindValue(':pdate', $paymentDate);
            $st->bindValue(':id', $bookingID);
            $st->execute();
            $st->closeCursor();

            // Load booking + customer for email
            $q = "SELECT b.*, c.fullName, c.email
                  FROM bookings b
                  JOIN customers c ON b.customerID = c.customerID
                  WHERE b.bookingID = :id";
            $st2 = $db->prepare($q);
            $st2->bindValue(':id', $bookingID, PDO::PARAM_INT);
            $st2->execute();
            $booking = $st2->fetch();
            $st2->closeCursor();

            if ($booking) {
                $custName  = $booking['fullName'];
                $custEmail = $booking['email'];

                $subject = "Payment Received - Booking #{$bookingID}";

                $body = "
                    Hi " . htmlspecialchars($custName) . ",<br><br>
                    This is a confirmation that we have received your payment for your catering booking.<br><br>

                    <strong>Booking ID:</strong> {$bookingID}<br>
                    <strong>Event Date:</strong> " . htmlspecialchars($booking['eventDate']) . "<br>
                    <strong>Event Time:</strong> " . htmlspecialchars($booking['eventTime']) . "<br>
                    <strong>Location:</strong> " . htmlspecialchars($booking['location']) . "<br><br>

                    <strong>Amount Paid:</strong> $" . number_format($amount, 2) . "<br>
                    <strong>Date Paid:</strong> " . htmlspecialchars($paymentDate) . "<br><br>

                    Thank you for choosing our catering services.<br><br>
                    Regards,<br>
                    Catering Management System
                ";

                cms_send_email(
                    $custEmail,
                    $custName,
                    $subject,
                    $body
                );
            }
        }

        header("Location: admin.php?action=booking_list");
        exit();

    /* ---------------------------------------------------------
       APPROVE / REJECT / COMPLETE BOOKING  (ADMIN ONLY)
    ----------------------------------------------------------- */

    case 'approve_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            $sql = "UPDATE bookings
                    SET status = 'confirmed',
                        approvedBy = :staffID
                    WHERE bookingID = :id";
            $st = $db->prepare($sql);
            $st->bindValue(':staffID', $_SESSION['staffID'], PDO::PARAM_INT);
            $st->bindValue(':id', $bookingID, PDO::PARAM_INT);
            $st->execute();
            $st->closeCursor();
        }

        header("Location: admin.php?action=booking_list");
        exit();

    case 'reject_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            $sql = "UPDATE bookings
                    SET status = 'cancelled'
                    WHERE bookingID = :id";
            $st = $db->prepare($sql);
            $st->bindValue(':id', $bookingID, PDO::PARAM_INT);
            $st->execute();
            $st->closeCursor();
        }

        header("Location: admin.php?action=booking_list");
        exit();

    case 'complete_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            // Only complete if paid & event date/time passed
            $q = "SELECT eventDate, eventTime, paymentStatus, status
                  FROM bookings
                  WHERE bookingID = :id";
            $st = $db->prepare($q);
            $st->bindValue(':id', $bookingID, PDO::PARAM_INT);
            $st->execute();
            $b = $st->fetch();
            $st->closeCursor();

            if ($b) {
                $eventDT = strtotime($b['eventDate'] . ' ' . $b['eventTime']);
                $now = time();

                if ($b['paymentStatus'] === 'paid' && $eventDT < $now && $b['status'] !== 'completed') {
                    $up = "UPDATE bookings
                           SET status = 'completed'
                           WHERE bookingID = :id";
                    $st2 = $db->prepare($up);
                    $st2->bindValue(':id', $bookingID, PDO::PARAM_INT);
                    $st2->execute();
                    $st2->closeCursor();
                }
            }
        }

        header("Location: admin.php?action=booking_list");
        exit();

    /* ---------------------------------------------------------
       STAFF MANAGEMENT
    ----------------------------------------------------------- */

    case 'staff_list':
        $query = "SELECT * FROM staff ORDER BY fullName ASC";
        $st = $db->prepare($query);
        $st->execute();
        $staff = $st->fetchAll();
        $st->closeCursor();

        include('../view/admin_staff_list.php');
        break;

    case 'staff_add_form':
        include('../view/admin_staff_add.php');
        break;

    case 'staff_add':
        $name  = filter_input(INPUT_POST, 'fullName');
        $email = filter_input(INPUT_POST, 'email');
        $role  = filter_input(INPUT_POST, 'role');

        // default password hash for "test123"
        $passwordHash = '$2y$10$gWtFPVcewNoSQoAvOj7L5.qTRsxKAQag8hy8mLPbZw3Nh15UBvJBC';

        $query = "INSERT INTO staff (fullName, email, role, passwordHash)
                  VALUES (:name, :email, :role, :hash)";
        $st = $db->prepare($query);
        $st->bindValue(':name', $name);
        $st->bindValue(':email', $email);
        $st->bindValue(':role', $role);
        $st->bindValue(':hash', $passwordHash);
        $st->execute();
        $st->closeCursor();

        header("Location: admin.php?action=staff_list");
        break;

    case 'staff_edit_form':
        $staffID = filter_input(INPUT_GET, 'staffID', FILTER_VALIDATE_INT);

        $query = "SELECT * FROM staff WHERE staffID = :staffID";
        $st = $db->prepare($query);
        $st->bindValue(':staffID', $staffID);
        $st->execute();
        $s = $st->fetch();
        $st->closeCursor();

        include('../view/admin_staff_edit.php');
        break;

    case 'staff_edit':
        $staffID = filter_input(INPUT_POST, 'staffID', FILTER_VALIDATE_INT);
        $name    = filter_input(INPUT_POST, 'fullName');
        $email   = filter_input(INPUT_POST, 'email');
        $role    = filter_input(INPUT_POST, 'role');

        $query = "UPDATE staff
                  SET fullName = :name,
                      email = :email,
                      role = :role
                  WHERE staffID = :staffID";
        $st = $db->prepare($query);
        $st->bindValue(':staffID', $staffID);
        $st->bindValue(':name', $name);
        $st->bindValue(':email', $email);
        $st->bindValue(':role', $role);
        $st->execute();
        $st->closeCursor();

        header("Location: admin.php?action=staff_list");
        break;

    case 'staff_delete':
        $staffID = filter_input(INPUT_GET, 'staffID', FILTER_VALIDATE_INT);

        $query = "DELETE FROM staff WHERE staffID = :id";
        $st = $db->prepare($query);
        $st->bindValue(':id', $staffID);
        $st->execute();
        $st->closeCursor();

        header("Location: admin.php?action=staff_list");
        break;
}
?>
