<?php
session_start();
require_once("../model/database.php");


if (!isset($_SESSION['customerID'])) {
    header("Location: ../view/login_view.php");
    exit();
}

$customerID = $_SESSION['customerID'];
$action = $_POST['action'] ?? $_GET['action'] ?? 'dashboard';


function getCustomer($customerID)
{
    global $db;
    $query = "SELECT * FROM customers WHERE customerID = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$customerID]);
    return $stmt->fetch();
}


function getBookingsByCustomer($customerID)
{
    global $db;
    $query = "SELECT bookingID, eventDate, eventTime, location, guests, status
              FROM bookings
              WHERE customerID = ?
              ORDER BY eventDate DESC, eventTime DESC";

    $stmt = $db->prepare($query);
    $stmt->execute([$customerID]);
    return $stmt->fetchAll();
}


if ($action === 'update_profile') {

    $fullName = $_POST['fullName'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];

    $query = "UPDATE customers SET fullName=?, email=?, phone=? WHERE customerID=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$fullName, $email, $phone, $customerID]);

    header("Location: ../controller/customer.php?action=profile");
    exit();
}


if ($action === 'profile') {
    $customer  = getCustomer($customerID);
    $bookings  = getBookingsByCustomer($customerID);

    include("../view/profile_view.php");
    exit();
}


if ($action === 'edit_profile') {
    $customer  = getCustomer($customerID);
    $bookings  = getBookingsByCustomer($customerID);

    include("../view/profile_edit.php");
    exit();
}


if ($action === 'dashboard') {
    $customer  = getCustomer($customerID);
    $bookings  = getBookingsByCustomer($customerID);

    include("../view/customer_dashboard.php");
    exit();
}
?>
