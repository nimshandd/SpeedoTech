<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$employee_id = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : 0;
if($employee_id > 0){
    $userStmt = mysqli_prepare($conn, 'SELECT user_id FROM employees WHERE employee_id = ?');
    mysqli_stmt_bind_param($userStmt, 'i', $employee_id);
    mysqli_stmt_execute($userStmt);
    mysqli_stmt_bind_result($userStmt, $user_id);
    mysqli_stmt_fetch($userStmt);
    mysqli_stmt_close($userStmt);

    mysqli_begin_transaction($conn);
    $stmt = mysqli_prepare($conn, 'DELETE FROM employees WHERE employee_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $employee_id);
    if(mysqli_stmt_execute($stmt)){
        if($user_id){
            $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ? AND role = 'EMPLOYEE'");
            mysqli_stmt_bind_param($stmt, 'i', $user_id);
            mysqli_stmt_execute($stmt);
        }
        mysqli_commit($conn);
    } else {
        mysqli_rollback($conn);
        header('Location: /speedotech/employees/index.php?status=delete_failed');
        exit();
    }
}

header('Location: /speedotech/employees/index.php?status=deleted');
exit();
?>
