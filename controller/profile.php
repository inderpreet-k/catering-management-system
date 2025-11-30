<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once('../model/database.php');

if (!isset($_SESSION['customerID'])) {
    header("Location: ../index.php?action=login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if (!$action) $action = 'view';

switch ($action) {

    case 'view':
        $customerID = $_SESSION['customerID'];

        $query = "SELECT * FROM customers WHERE customerID = :id";
        $st = $db->prepare($query);
        $st->bindValue(':id', $customerID);
        $st->execute();
        $customer = $st->fetch();
        $st->closeCursor();

        include('../view/profile_view.php');
        break;


    case 'update':
        $customerID = $_SESSION['customerID'];

        $fullName = filter_input(INPUT_POST, 'fullName');
        $email = filter_input(INPUT_POST, 'email');
        $phone = filter_input(INPUT_POST, 'phone');
        $address = filter_input(INPUT_POST, 'address');

        $query = "UPDATE customers
                  SET fullName = :fullName, email = :email,
                      phone = :phone, address = :address
                  WHERE customerID = :id";

        $st = $db->prepare($query);
        $st->bindValue(':fullName', $fullName);
        $st->bindValue(':email', $email);
        $st->bindValue(':phone', $phone);
        $st->bindValue(':address', $address);
        $st->bindValue(':id', $customerID);
        $st->execute();
        $st->closeCursor();

        header("Location: profile.php?action=view&updated=1");
        break;
}
?>
