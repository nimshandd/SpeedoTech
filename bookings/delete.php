<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
if($booking_id > 0){
    $stmt = mysqli_prepare($conn, 'DELETE FROM bookings WHERE booking_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $booking_id);
    mysqli_stmt_execute($stmt);
}

header('Location: /speedotech/bookings/index.php?status=deleted');
exit();
?>