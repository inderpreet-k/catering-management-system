<?php
session_start();
require_once('../model/database.php');

$action = filter_input(INPUT_GET, 'action');
if (!$action) $action = filter_input(INPUT_POST, 'action');
if (!$action) $action = 'show_login';

switch ($action) {

    case 'show_login':
        $error = "";
        include('../view/login_view.php');
        break;


    case 'do_login':
        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');
        $role = filter_input(INPUT_POST, 'role'); 

        if ($role === 'customer') {

            $query = "SELECT * FROM customers WHERE email = :email";
            $st = $db->prepare($query);
            $st->bindValue(':email', $email);
            $st->execute();
            $user = $st->fetch();
            $st->closeCursor();

            if ($user && password_verify($password, $user['passwordHash'])) {
                $_SESSION['customerID'] = $user['customerID'];
                $_SESSION['fullName'] = $user['fullName'];
                header("Location: customer.php?action=dashboard");
                exit();
            }

        } else {

            $query = "SELECT * FROM staff WHERE email = :email";
            $st = $db->prepare($query);
            $st->bindValue(':email', $email);
            $st->execute();
            $staff = $st->fetch();
            $st->closeCursor();

            if ($staff && password_verify($password, $staff['passwordHash'])) {
                $_SESSION['staffID'] = $staff['staffID'];
                $_SESSION['staffName'] = $staff['fullName'];
                $_SESSION['role'] = $staff['role'];

                if ($staff['role'] === 'admin') {
                    header("Location: admin.php?action=dashboard");
                } else {
                    header("Location: staff.php?action=dashboard");
                }
                exit();
            }
        }

  
        $error = "Invalid email or password for selected role.";
        include('../view/login_view.php');
        break;


    case 'logout':
        session_destroy();
        header("Location: login.php?action=show_login");
        break;
}
?>
