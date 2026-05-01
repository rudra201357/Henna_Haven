<?php
include('db.php');
// echo "I am here";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = strtoupper(trim($_POST['name']));
    $email = strtolower(trim($_POST['email']));
    $mobile = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $message = trim($_POST['message']);
    $booking_date = $_POST['booking-date'];
    $booking_time = $_POST['booking-time'];
    $booking_for = $_POST['booking-for'];

    $booking_datetime = $booking_date . ' ' . $booking_time . ':00';

    try {
        $stmt = $pdo->prepare("
            INSERT INTO bookings 
            (name, gmail, mobile, location, about, date, booking_for) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $email,
            $mobile,
            $location,
            $message,
            $booking_datetime,
            $booking_for
        ]);

        include('success.php');

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

} else {
    header('HTTP/1.1 405 Method Not Allowed');
}
?>