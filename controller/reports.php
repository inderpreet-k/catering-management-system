<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once('../model/database.php');

if (!isset($_SESSION['staffID']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?action=show_login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if (!$action) { 
    $action = 'view'; 
}

switch ($action) {

    case 'view':

        $query = "SELECT COUNT(*) AS totalBookings FROM bookings";
        $st = $db->prepare($query);
        $st->execute();
        $totalBookings = $st->fetch()['totalBookings'];



        $query = " SELECT SUM(paymentAmount) AS revenue
                FROM bookings
                WHERE paymentStatus = 'paid'
        ";
        $st = $db->prepare($query);
        $st->execute();
        $revenue = $st->fetch()['revenue'] ?? 0;


        $query = "
            SELECT DATE_FORMAT(eventDate, '%Y-%m') AS month,
                   COUNT(*) AS count
            FROM bookings
            GROUP BY month
            ORDER BY month DESC
        ";
        $st = $db->prepare($query);
        $st->execute();
        $bookingsMonthly = $st->fetchAll();



        $query = "
            SELECT d.dishName,
                   SUM(bd.quantity) AS totalOrdered
            FROM booking_dishes bd
            JOIN dishes d ON bd.dishID = d.dishID
            GROUP BY bd.dishID
            ORDER BY totalOrdered DESC
            LIMIT 5
        ";
        $st = $db->prepare($query);
        $st->execute();
        $popularDishes = $st->fetchAll();



        include(__DIR__ . '/../view/reports_view.php');
        break;

}
?>
