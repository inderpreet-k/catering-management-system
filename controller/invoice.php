<?php
session_start();
require_once('../model/database.php');


if (!isset($_SESSION['customerID']) && !isset($_SESSION['staffID'])) {
    header("Location: login.php?action=show_login");
    exit();
}


require_once '../libraries/dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$action = filter_input(INPUT_GET, 'action');
if ($action === null) {
    $action = filter_input(INPUT_POST, 'action');
}
if ($action === null) {
    $action = 'view';  
}


function load_booking_and_dishes($bookingID)
{
    global $db;

    if (!$bookingID) {
        die("Invalid booking.");
    }

    $query = "SELECT b.*, c.fullName, c.email
              FROM bookings b
              JOIN customers c ON b.customerID = c.customerID
              WHERE b.bookingID = :id";

    $params = [':id' => $bookingID];

    if (isset($_SESSION['customerID']) && !isset($_SESSION['staffID'])) {
        $query .= " AND b.customerID = :customerID";
        $params[':customerID'] = $_SESSION['customerID'];
    }

    $st = $db->prepare($query);
    foreach ($params as $k => $v) {
        $st->bindValue($k, $v);
    }
    $st->execute();
    $booking = $st->fetch();
    $st->closeCursor();

    if (!$booking) {
        die("Booking not found or access denied.");
    }

    $st = $db->prepare("
        SELECT d.dishName, d.price, bd.quantity
        FROM booking_dishes bd
        JOIN dishes d ON bd.dishID = d.dishID
        WHERE bd.bookingID = :id
    ");
    $st->bindValue(':id', $bookingID);
    $st->execute();
    $dishes = $st->fetchAll();
    $st->closeCursor();

    $total = 0;
    foreach ($dishes as $d) {
        $total += $d['price'] * $d['quantity'];
    }

    return [$booking, $dishes, $total];
}


function get_logo_path_for_pdf()
{
    return $_SERVER['DOCUMENT_ROOT'] . '/catering_ms/images/logo-transparent-jpg.jpg';
}


switch ($action) {


    case 'view':
        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        list($booking, $dishes, $total) = load_booking_and_dishes($bookingID);

        include('../view/invoice_view.php');
        break;


 
    case 'pdf':

        $bookingID = filter_input(INPUT_GET, 'bookingID', FILTER_VALIDATE_INT);

        list($booking, $dishes, $total) = load_booking_and_dishes($bookingID);

        $documentTitle = 'Invoice';
        $logoPath = get_logo_path_for_pdf();

        ob_start();
        include('../view/invoice_pdf_template.php');
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("invoice_{$bookingID}.pdf", ['Attachment' => true]);
        exit();



    case 'quote_pdf':

        if (!isset($_SESSION['customerID'])) {
            header("Location: login.php?action=show_login");
            exit();
        }

        $eventDate = $_POST['eventDate'];
        $eventTime = $_POST['eventTime'];
        $location  = $_POST['location'];
        $guests    = $_POST['guests'];
        $dishInput = $_POST['dish'] ?? [];

    
        $st = $db->prepare("SELECT fullName, email FROM customers WHERE customerID = :id");
        $st->bindValue(':id', $_SESSION['customerID']);
        $st->execute();
        $cust = $st->fetch();
        $st->closeCursor();

        $booking = [
            'fullName'  => $cust['fullName'],
            'email'     => $cust['email'],
            'eventDate' => $eventDate,
            'eventTime' => $eventTime,
            'location'  => $location
        ];

        $dishes = [];
        $total = 0;

        foreach ($dishInput as $dishID => $qty) {
            if ($qty <= 0) continue;

            $q = $db->prepare("SELECT dishName, price FROM dishes WHERE dishID = :id");
            $q->bindValue(':id', $dishID);
            $q->execute();
            $dish = $q->fetch();
            $q->closeCursor();

            $subtotal = $dish['price'] * $qty;
            $total += $subtotal;

            $dishes[] = [
                'dishName' => $dish['dishName'],
                'price'    => $dish['price'],
                'quantity' => $qty
            ];
        }

        $documentTitle = 'Quote';
        $logoPath = get_logo_path_for_pdf();

        ob_start();
        include('../view/invoice_pdf_template.php');
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("quote_preview.pdf", ['Attachment' => true]);
        exit();


    default:
        die("Unknown action.");
}
