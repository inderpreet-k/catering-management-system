<?php
session_start();
require_once('../model/database.php');


if (!isset($_SESSION['staffID']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?action=show_login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if (!$action) $action = 'list';


if ($action === 'list') {

    $query = "SELECT * FROM dishes ORDER BY dishID DESC";
    $st = $db->prepare($query);
    $st->execute();
    $dishes = $st->fetchAll();
    $st->closeCursor();

    include('../view/dish_list.php');
    exit();
}


if ($action === 'add_form') {
    include('../view/dish_add.php');
    exit();
}

if ($action === 'add') {
    $name = filter_input(INPUT_POST, 'dishName');
    $price = filter_input(INPUT_POST, 'price');

    if ($name && $price) {
        $query = "INSERT INTO dishes (dishName, price) VALUES (:name, :price)";
        $st = $db->prepare($query);
        $st->bindValue(':name', $name);
        $st->bindValue(':price', $price);
        $st->execute();
        $st->closeCursor();
    }

    header("Location: dishes.php?action=list");
    exit();
}


if ($action === 'edit_form') {

    $dishID = filter_input(INPUT_GET, 'dishID');

    $query = "SELECT * FROM dishes WHERE dishID = :id";
    $st = $db->prepare($query);
    $st->bindValue(':id', $dishID);
    $st->execute();
    $dish = $st->fetch();
    $st->closeCursor();

    include('../view/dish_edit.php');
    exit();
}


if ($action === 'update') {

    $dishID = filter_input(INPUT_POST, 'dishID');
    $name = filter_input(INPUT_POST, 'dishName');
    $price = filter_input(INPUT_POST, 'price');

    $query = "UPDATE dishes
              SET dishName = :name, price = :price
              WHERE dishID = :id";

    $st = $db->prepare($query);
    $st->bindValue(':name', $name);
    $st->bindValue(':price', $price);
    $st->bindValue(':id', $dishID);
    $st->execute();
    $st->closeCursor();

    header("Location: dishes.php?action=list");
    exit();
}


if ($action === 'delete') {

    $dishID = filter_input(INPUT_GET, 'dishID');

    $query = "DELETE FROM dishes WHERE dishID = :id";
    $st = $db->prepare($query);
    $st->bindValue(':id', $dishID);
    $st->execute();
    $st->closeCursor();

    header("Location: dishes.php?action=list");
    exit();
}

?>
