<?php
$dsn = 'mysql:host=localhost;dbname=catering_ms';
$username = 'root';
$password = '';

try {
    $db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include('../view/db_error.php');
    exit();
}
?>
