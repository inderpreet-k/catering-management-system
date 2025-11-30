<?php
session_start();

$action = filter_input(INPUT_GET, 'action');
if ($action === null) { 
    $action = 'home'; 
}

switch ($action) {
    case 'home':
        include('view/home_view.php');
        break;

    case 'login':
        header('Location: controller/login.php?action=show_login');
        break;

    case 'logout':
        header('Location: controller/login.php?action=logout');
        break;

    default:
        include('view/home_view.php');
        break;
}
?>
