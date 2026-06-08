<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$salary_id = isset($_POST['salary_id']) ? (int)$_POST['salary_id'] : 0;
if($salary_id > 0){
    $stmt = mysqli_prepare($conn, 'DELETE FROM salaries WHERE salary_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $salary_id);
    mysqli_stmt_execute($stmt);
}

header('Location: /speedotech/salaries/index.php?status=deleted');
exit();
?>