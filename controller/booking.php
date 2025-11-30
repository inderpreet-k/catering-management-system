<?php
session_start();
require_once('../model/database.php');
require_once('../model/mailer.php');  


if (!isset($_SESSION['customerID'])) {
    header("Location: login.php?action=show_login");
    exit();
}

$action = filter_input(INPUT_GET, 'action');
if ($action === null) {
    $action = filter_input(INPUT_POST, 'action');
}
if ($action === null) {
    $action = 'show_add_form';
}


function checkDuplicateBooking($db, $customerID, $eventDate, $eventTime) {
    $query = "SELECT bookingID FROM bookings
              WHERE customerID = :customerID
              AND eventDate = :eventDate
              AND eventTime = :eventTime
              LIMIT 1";

    $stmt = $db->prepare($query);
    $stmt->bindValue(':customerID', $customerID);
    $stmt->bindValue(':eventDate', $eventDate);
    $stmt->bindValue(':eventTime', $eventTime);
    $stmt->execute();

    return $stmt->fetch();
}

switch ($action) {

    case 'show_add_form':
        $query = "SELECT * FROM dishes ORDER BY dishName";
        $statement = $db->prepare($query);
        $statement->execute();
        $dishes = $statement->fetchAll();
        $statement->closeCursor();

        $error = filter_input(INPUT_GET, 'error'); 
        include('../view/booking_add.php');
        break;


    case 'preview_quote':

        $customerID = $_SESSION['customerID'];
        $eventDate = $_POST['eventDate'];
        $eventTime = $_POST['eventTime'];


        if (checkDuplicateBooking($db, $customerID, $eventDate, $eventTime)) {
            $msg = urlencode("You already have a booking at this date and time.");
            header("Location: ../controller/booking.php?action=show_add_form&error=$msg");
            exit();
        }

        $location  = $_POST['location'];
        $guests    = $_POST['guests'];
        $dishInput = $_POST['dish'];

        $selectedDishes = [];
        $total = 0;

        foreach ($dishInput as $dishID => $qty) {
            if ($qty > 0) {
                $q = $db->prepare("SELECT * FROM dishes WHERE dishID = :id");
                $q->bindValue(':id', $dishID);
                $q->execute();
                $dish = $q->fetch();
                $q->closeCursor();

                $subtotal = $dish['price'] * $qty;
                $total += $subtotal;

                $selectedDishes[] = [
                    'dishName' => $dish['dishName'],
                    'price' => $dish['price'],
                    'qty' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        include('../view/booking_quote.php');
        break;


    case 'add_booking':

        $customerID = $_SESSION['customerID'];
        $eventDate  = filter_input(INPUT_POST, 'eventDate');
        $eventTime  = filter_input(INPUT_POST, 'eventTime');
        $location   = filter_input(INPUT_POST, 'location');
        $guests     = filter_input(INPUT_POST, 'guests');

   
        if (checkDuplicateBooking($db, $customerID, $eventDate, $eventTime)) {
            $msg = urlencode("You already have a booking at this date and time.");
            header("Location: ../controller/booking.php?action=show_add_form&error=$msg");
            exit();
        }

    
        $query = "INSERT INTO bookings (customerID, eventDate, eventTime, location, guests, status)
                  VALUES (:customerID, :eventDate, :eventTime, :location, :guests, 'pending')";
        $statement = $db->prepare($query);
        $statement->bindValue(':customerID', $customerID);
        $statement->bindValue(':eventDate', $eventDate);
        $statement->bindValue(':eventTime', $eventTime);
        $statement->bindValue(':location', $location);
        $statement->bindValue(':guests', $guests);
        $statement->execute();
        $statement->closeCursor();

        $bookingID = $db->lastInsertId();

        if (!empty($_POST['dish'])) {
            foreach ($_POST['dish'] as $dishID => $quantity) {
                if ($quantity > 0) {
                    $query = "INSERT INTO booking_dishes (bookingID, dishID, quantity)
                              VALUES (:bookingID, :dishID, :quantity)";
                    $statement = $db->prepare($query);
                    $statement->bindValue(':bookingID', $bookingID);
                    $statement->bindValue(':dishID', $dishID);
                    $statement->bindValue(':quantity', $quantity);
                    $statement->execute();
                    $statement->closeCursor();
                }
            }
        }


        $custQuery = "SELECT fullName, email FROM customers WHERE customerID = :cid";
        $custStmt  = $db->prepare($custQuery);
        $custStmt->bindValue(':cid', $customerID, PDO::PARAM_INT);
        $custStmt->execute();
        $customer = $custStmt->fetch();
        $custStmt->closeCursor();

        if ($customer) {

            $sql = "SELECT d.dishName, d.price, bd.quantity
                    FROM booking_dishes bd
                    JOIN dishes d ON bd.dishID = d.dishID
                    WHERE bd.bookingID = :bid";
            $st = $db->prepare($sql);
            $st->bindValue(':bid', $bookingID, PDO::PARAM_INT);
            $st->execute();
            $items = $st->fetchAll();
            $st->closeCursor();

            $totalAmount = 0;
            $rowsHtml = '';
            foreach ($items as $item) {
                $lineTotal   = $item['price'] * $item['quantity'];
                $totalAmount += $lineTotal;

                $rowsHtml .= sprintf(
                    '<tr>
                        <td>%s</td>
                        <td>$%0.2f</td>
                        <td>%d</td>
                        <td>$%0.2f</td>
                     </tr>',
                    htmlspecialchars($item['dishName']),
                    $item['price'],
                    $item['quantity'],
                    $lineTotal
                );
            }

            $subject = "Booking Request Received (Booking #{$bookingID})";

            $body = "
                Hi " . htmlspecialchars($customer['fullName']) . ",<br><br>
                Thank you for submitting a catering booking request. Here are your details:<br><br>
                <strong>Event Date:</strong> " . htmlspecialchars($eventDate) . "<br>
                <strong>Event Time:</strong> " . htmlspecialchars($eventTime) . "<br>
                <strong>Location:</strong> " . htmlspecialchars($location) . "<br>
                <strong>Guests:</strong> " . htmlspecialchars($guests) . "<br><br>

                <strong>Selected Dishes:</strong><br>
                <table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>
                    <tr>
                        <th>Dish</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                    {$rowsHtml}
                </table>
                <br>
                <strong>Estimated Total:</strong> $" . number_format($totalAmount, 2) . "<br><br>

                Your booking status is currently <strong>Pending</strong>. 
                Our staff will review and confirm your booking shortly.<br><br>

                Regards,<br>
                Catering Management System
            ";

            cms_send_email(
                $customer['email'],
                $customer['fullName'],
                $subject,
                $body
            );


            cms_send_admin_email(
                "New Booking Request #{$bookingID}",
                "A new booking has been submitted by " . htmlspecialchars($customer['fullName']) .
                " (Customer ID: {$customerID}).<br>Booking ID: {$bookingID}."
            );
        }

        header("Location: customer.php?action=dashboard");
        break;


    case 'view_booking':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);
        $customerID = $_SESSION['customerID'];

        if ($bookingID === null || $bookingID === false) {
            header("Location: customer.php?action=dashboard");
            exit();
        }

        $query = "SELECT * FROM bookings 
                  WHERE bookingID = :bookingID AND customerID = :customerID";
        $statement = $db->prepare($query);
        $statement->bindValue(':bookingID', $bookingID);
        $statement->bindValue(':customerID', $customerID);
        $statement->execute();
        $booking = $statement->fetch();
        $statement->closeCursor();

        if (!$booking) {
            header("Location: customer.php?action=dashboard");
            exit();
        }

        $query = "SELECT d.dishName, d.price, bd.quantity
                  FROM booking_dishes bd
                  JOIN dishes d ON bd.dishID = d.dishID
                  WHERE bd.bookingID = :bookingID";
        $statement = $db->prepare($query);
        $statement->bindValue(':bookingID', $bookingID);
        $statement->execute();
        $booking_dishes = $statement->fetchAll();
        $statement->closeCursor();

        include('../view/booking_detail.php');
        break;


    case 'edit_form':

        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);
        $customerID = $_SESSION['customerID'];

        $query = "SELECT * FROM bookings WHERE bookingID = :bookingID AND customerID = :customerID";
        $statement = $db->prepare($query);
        $statement->bindValue(':bookingID', $bookingID);
        $statement->bindValue(':customerID', $customerID);
        $statement->execute();
        $booking = $statement->fetch();
        $statement->closeCursor();

        if (!$booking) {
            header("Location: customer.php?action=dashboard");
            exit();
        }

        include('../view/booking_edit.php');
        break;


    case 'update_booking':

        $bookingID = filter_input(INPUT_POST, 'bookingID', FILTER_VALIDATE_INT);
        $eventDate = filter_input(INPUT_POST, 'eventDate');
        $eventTime = filter_input(INPUT_POST, 'eventTime');
        $location  = filter_input(INPUT_POST, 'location');
        $guests    = filter_input(INPUT_POST, 'guests');

        $query = "UPDATE bookings 
                  SET eventDate = :eventDate,
                      eventTime = :eventTime,
                      location = :location,
                      guests = :guests
                  WHERE bookingID = :bookingID";
        $statement = $db->prepare($query);
        $statement->bindValue(':eventDate', $eventDate);
        $statement->bindValue(':eventTime', $eventTime);
        $statement->bindValue(':location', $location);
        $statement->bindValue(':guests', $guests);
        $statement->bindValue(':bookingID', $bookingID);
        $statement->execute();
        $statement->closeCursor();

        header("Location: customer.php?action=dashboard");
        break;


    case 'cancel_booking':

        $bookingID  = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);
        $customerID = $_SESSION['customerID'];

        $query = "UPDATE bookings 
                  SET status = 'cancelled'
                  WHERE bookingID = :bookingID AND customerID = :customerID";
        $statement = $db->prepare($query);
        $statement->bindValue(':bookingID', $bookingID);
        $statement->bindValue(':customerID', $customerID);
        $statement->execute();
        $statement->closeCursor();

        header("Location: customer.php?action=dashboard");
        break;
}
?>
