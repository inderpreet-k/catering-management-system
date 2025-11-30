<?php
session_start();
require_once('../model/database.php');

if (!isset($_SESSION['staffID'])) {
    header("Location: login.php?action=show_login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if ($action === null) $action = 'dashboard';

switch ($action) {


    case 'dashboard':

        $sql = "SELECT COUNT(*) AS pendingCount 
                FROM staff_tasks 
                WHERE staffID = :sid AND status = 'pending'";
        $st = $db->prepare($sql);
        $st->bindValue(':sid', $_SESSION['staffID']);
        $st->execute();
        $pendingTasks = $st->fetch()['pendingCount'];
        $st->closeCursor();


        if ($_SESSION['role'] === 'admin') {
            $sql = "SELECT b.*, c.fullName
                    FROM bookings b
                    JOIN customers c ON b.customerID = c.customerID
                    ORDER BY b.eventDate ASC, b.eventTime ASC";
            $st = $db->prepare($sql);
            $st->execute();
            $bookings = $st->fetchAll();
            $st->closeCursor();
        }


        else {
            $sql = "SELECT DISTINCT b.*, c.fullName
                    FROM staff_tasks st
                    JOIN bookings b ON st.bookingID = b.bookingID
                    JOIN customers c ON b.customerID = c.customerID
                    WHERE st.staffID = :sid
                    ORDER BY b.eventDate ASC, b.eventTime ASC";

            $st = $db->prepare($sql);
            $st->bindValue(':sid', $_SESSION['staffID']);
            $st->execute();
            $bookings = $st->fetchAll();
            $st->closeCursor();
        }

        include('../view/staff_dashboard.php');
        break;


    case 'approve':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            $query = "UPDATE bookings SET status = 'confirmed' WHERE bookingID = :id";
            $st = $db->prepare($query);
            $st->bindValue(':id', $bookingID);
            $st->execute();
            $st->closeCursor();
        }

        header("Location: staff.php?action=dashboard");
        exit();


    case 'reject_form':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);
        include('../view/reject_reason.php');
        break;


    case 'reject':
        $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_STRING);

        $query = "UPDATE bookings 
                  SET status = 'cancelled' 
                  WHERE bookingID = :id";
        $st = $db->prepare($query);
        $st->bindValue(':id', $bookingID);
        $st->execute();
        $st->closeCursor();

        header("Location: staff.php?action=dashboard");
        exit();

    case 'tasks':
        header("Location: staff_tasks.php?action=view&bookingID=" . $_GET['bookingID']);
        break;

    case 'approve_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            $query = "UPDATE bookings SET status = 'confirmed' WHERE bookingID = :id";
            $st = $db->prepare($query);
            $st->bindValue(':id', $bookingID);
            $st->execute();
        }

        header("Location: staff.php?action=dashboard");
        exit();

    case 'reject_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if ($bookingID) {
            $query = "UPDATE bookings SET status = 'cancelled' WHERE bookingID = :id";
            $st = $db->prepare($query);
            $st->bindValue(':id', $bookingID);
            $st->execute();
        }

        header("Location: staff.php?action=dashboard");
        exit();

}
?>
