<?php
session_start();
require_once('../model/database.php');


if (!isset($_SESSION['staffID'])) {
    header("Location: login.php?action=show_login");
    exit();
}

$loggedInStaffID = $_SESSION['staffID'];
$role            = $_SESSION['role'] ?? 'staff';

$action = filter_input(INPUT_GET, 'action');
if ($action === null) {
    $action = filter_input(INPUT_POST, 'action');
}
if ($action === null) {
    $action = 'view';
}

switch ($action) {
    case 'view':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);
        if (!$bookingID) {
            $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        }

        if (!$bookingID) {

            header("Location: staff.php?action=dashboard");
            exit();
        }


        $sql = "SELECT st.*, s.fullName
                FROM staff_tasks st
                JOIN staff s ON st.staffID = s.staffID
                WHERE st.bookingID = :bookingID
                ORDER BY st.dueDate ASC, st.taskID ASC";

        $st = $db->prepare($sql);
        $st->bindValue(':bookingID', $bookingID, PDO::PARAM_INT);
        $st->execute();
        $tasks = $st->fetchAll();
        $st->closeCursor();


        if ($role === 'admin') {
            $sql = "SELECT staffID, fullName FROM staff ORDER BY fullName";
            $st = $db->prepare($sql);
            $st->execute();
            $staff_list = $st->fetchAll();
            $st->closeCursor();
        } else {
            $staff_list = [];
        }

        include('../view/staff_tasks_view.php');
        break;


    case 'add_task':

        if ($role !== 'admin') {

            $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
            header("Location: staff_tasks.php?action=view&bookingID=" . $bookingID);
            exit();
        }

        $staffID   = filter_input(INPUT_POST, 'staffID', FILTER_VALIDATE_INT);
        $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        $taskDesc  = filter_input(INPUT_POST, 'taskDesc');
        $dueDate   = filter_input(INPUT_POST, 'dueDate');

        if ($staffID && $bookingID && $taskDesc && $dueDate) {
            $sql = "INSERT INTO staff_tasks (staffID, bookingID, taskDesc, dueDate)
                    VALUES (:staffID, :bookingID, :taskDesc, :dueDate)";
            $st = $db->prepare($sql);
            $st->bindValue(':staffID', $staffID, PDO::PARAM_INT);
            $st->bindValue(':bookingID', $bookingID, PDO::PARAM_INT);
            $st->bindValue(':taskDesc', $taskDesc);
            $st->bindValue(':dueDate', $dueDate);
            $st->execute();
            $st->closeCursor();
        }

        header("Location: staff_tasks.php?action=view&bookingID=" . $bookingID);
        exit();

    case 'edit_task':

        if ($role !== 'admin') {
            header("Location: staff.php?action=dashboard");
            exit();
        }

        $taskID = filter_input(INPUT_GET, 'taskID', FILTER_VALIDATE_INT);

        if (!$taskID) {
            header("Location: staff.php?action=dashboard");
            exit();
        }


        $sql = "SELECT * FROM staff_tasks WHERE taskID = :taskID";
        $st = $db->prepare($sql);
        $st->bindValue(':taskID', $taskID, PDO::PARAM_INT);
        $st->execute();
        $task = $st->fetch();
        $st->closeCursor();

        if (!$task) {
            header("Location: staff.php?action=dashboard");
            exit();
        }


        $sql = "SELECT staffID, fullName FROM staff ORDER BY fullName";
        $st = $db->prepare($sql);
        $st->execute();
        $staff_list = $st->fetchAll();
        $st->closeCursor();

        include('../view/staff_task_edit.php');
        break;


    case 'update_task':

        if ($role !== 'admin') {
            header("Location: staff.php?action=dashboard");
            exit();
        }

        $taskID    = filter_input(INPUT_POST, 'taskID', FILTER_VALIDATE_INT);
        $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        $staffID   = filter_input(INPUT_POST, 'staffID', FILTER_VALIDATE_INT);
        $taskDesc  = filter_input(INPUT_POST, 'taskDesc');
        $dueDate   = filter_input(INPUT_POST, 'dueDate');

        if ($taskID && $bookingID && $staffID && $taskDesc && $dueDate) {
            $sql = "UPDATE staff_tasks
                    SET staffID = :staffID,
                        taskDesc = :taskDesc,
                        dueDate = :dueDate
                    WHERE taskID = :taskID";

            $st = $db->prepare($sql);
            $st->bindValue(':staffID', $staffID, PDO::PARAM_INT);
            $st->bindValue(':taskDesc', $taskDesc);
            $st->bindValue(':dueDate', $dueDate);
            $st->bindValue(':taskID', $taskID, PDO::PARAM_INT);
            $st->execute();
            $st->closeCursor();
        }

        header("Location: staff_tasks.php?action=view&bookingID=" . $bookingID);
        exit();


    case 'complete_task':

        $taskID    = filter_input(INPUT_GET, 'taskID', FILTER_VALIDATE_INT);
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        if (!$taskID) {
            header("Location: staff.php?action=dashboard");
            exit();
        }

        if ($role === 'admin') {

            $sql = "UPDATE staff_tasks SET status = 'Completed' WHERE taskID = :taskID";
            $st = $db->prepare($sql);
            $st->bindValue(':taskID', $taskID, PDO::PARAM_INT);
        } else {

            $sql = "UPDATE staff_tasks
                    SET status = 'Completed'
                    WHERE taskID = :taskID AND staffID = :staffID";
            $st = $db->prepare($sql);
            $st->bindValue(':taskID', $taskID, PDO::PARAM_INT);
            $st->bindValue(':staffID', $loggedInStaffID, PDO::PARAM_INT);
        }

        $st->execute();
        $st->closeCursor();

        if (!$bookingID) {
            $sql = "SELECT bookingID FROM staff_tasks WHERE taskID = :taskID";
            $st = $db->prepare($sql);
            $st->bindValue(':taskID', $taskID, PDO::PARAM_INT);
            $st->execute();
            $row = $st->fetch();
            $st->closeCursor();
            $bookingID = $row['bookingID'] ?? null;
        }

        if ($bookingID) {
            header("Location: staff_tasks.php?action=view&bookingID=" . $bookingID);
        } else {
            header("Location: staff.php?action=dashboard");
        }
        exit();



    default:
        header("Location: staff.php?action=dashboard");
        exit();
}
