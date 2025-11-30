<?php
session_start();
require_once('../model/database.php');


$action = filter_input(INPUT_POST, 'action');
if ($action === null) {
    $action = filter_input(INPUT_GET, 'action');
}
if ($action === null) {
    $action = 'show_form';
}

switch ($action) {

    case 'show_form':
        $error_message = "";
        include('../view/register_view.php');
        break;

    case 'process_registration':
        $fullName = trim(filter_input(INPUT_POST, 'fullName'));
        $email    = trim(filter_input(INPUT_POST, 'email'));
        $phone    = trim(filter_input(INPUT_POST, 'phone'));
        $address  = trim(filter_input(INPUT_POST, 'address'));
        $password = filter_input(INPUT_POST, 'password');

        $error_message = "";


        if ($fullName === "" || $email === "" || $password === "") {
            $error_message = "Please fill all required fields (*).";
            include('../view/register_view.php');
            exit();
        }


        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Please enter a valid email address.";
            include('../view/register_view.php');
            exit();
        }


        if (strlen($password) < 8 ||
            !preg_match('/[A-Za-z]/', $password) ||
            !preg_match('/\d/', $password)) {

            $error_message = "Password must be at least 8 characters long and include at least one letter and one number.";
            include('../view/register_view.php');
            exit();
        }

  
        $query = "SELECT customerID FROM customers WHERE email = :email";
        $statement = $db->prepare($query);
        $statement->bindValue(':email', $email);
        $statement->execute();
        $existing = $statement->fetch();
        $statement->closeCursor();

        if ($existing) {
            $error_message = "This email is already registered.";
            include('../view/register_view.php');
            exit();
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);


        $query = "INSERT INTO customers (fullName, email, phone, address, passwordHash)
                  VALUES (:fullName, :email, :phone, :address, :passwordHash)";
        $statement = $db->prepare($query);
        $statement->bindValue(':fullName', $fullName);
        $statement->bindValue(':email', $email);
        $statement->bindValue(':phone', $phone);
        $statement->bindValue(':address', $address);
        $statement->bindValue(':passwordHash', $passwordHash);
        $statement->execute();
        $statement->closeCursor();


        header("Location: login.php?action=show_login&msg=RegisteredSuccessfully");
        break;
}
?>
