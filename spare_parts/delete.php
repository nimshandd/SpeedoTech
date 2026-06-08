<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$part_id = isset($_POST['part_id']) ? (int)$_POST['part_id'] : 0;
if($part_id > 0){
    $stmt = mysqli_prepare($conn, 'DELETE FROM spare_parts WHERE part_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $part_id);
    mysqli_stmt_execute($stmt);
}

header('Location: /speedotech/spare_parts/index.php?status=deleted');
exit();
?>