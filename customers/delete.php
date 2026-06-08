<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
if($customer_id > 0){
    $stmt = mysqli_prepare($conn, 'DELETE FROM customers WHERE customer_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);
}

header('Location: /speedotech/customers/index.php?status=deleted');
exit();
?>