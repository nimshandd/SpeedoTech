<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}

$role = strtolower($_SESSION['role'] ?? '');
if($role === 'admin'){
    header('Location: admin_dashboard.php');
    exit();
}
if($role === 'employee'){
    header('Location: employee_dashboard.php');
    exit();
}

header('Location: login.php');
exit();