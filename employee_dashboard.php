<?php
session_start();
if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'employee'){
    header('Location: login.php');
    exit();
}
require_once 'config/db.php';

$employee_id = (int)($_SESSION['employee_id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT employee_name, position, salary_rate FROM employees WHERE employee_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $employee_id);
mysqli_stmt_execute($stmt);
$employee = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: [];

$stmt = mysqli_prepare($conn, 'SELECT COUNT(*) AS payments, COALESCE(SUM(amount), 0) AS total_paid, MAX(payment_date) AS last_payment FROM salaries WHERE employee_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $employee_id);
mysqli_stmt_execute($stmt);
$salarySummary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: ['payments' => 0, 'total_paid' => 0, 'last_payment' => null];
include 'includes/header.php';
?>
<div class="row">
    <div class="col-md-3">
        <?php include 'includes/employee_sidebar.php'; ?>
    </div>
    <div class="col-md-9">
        <h2>Employee Dashboard</h2>
        <p class="text-muted mb-4">Welcome, <?php echo htmlspecialchars($employee['employee_name'] ?? $_SESSION['name']); ?>. View your employee and salary information.</p>
        <div class="row g-4">
            <div class="col-md-4"><div class="card summary-card h-100"><div class="card-body"><i class="fas fa-coins text-red mb-3 fs-3"></i><h6>Salary Rate</h6><div class="display-6"><?php echo number_format((float)($employee['salary_rate'] ?? 0), 2); ?></div><small class="text-muted"><?php echo htmlspecialchars($employee['position'] ?? 'Employee'); ?></small></div></div></div>
            <div class="col-md-4"><div class="card summary-card h-100"><div class="card-body"><i class="fas fa-receipt text-red mb-3 fs-3"></i><h6>Salary Payments</h6><div class="display-6"><?php echo (int)$salarySummary['payments']; ?></div><small class="text-muted">Recorded payments</small></div></div></div>
            <div class="col-md-4"><div class="card summary-card h-100"><div class="card-body"><i class="fas fa-wallet text-red mb-3 fs-3"></i><h6>Total Paid</h6><div class="display-6"><?php echo number_format((float)$salarySummary['total_paid'], 2); ?></div><small class="text-muted">All-time salary total</small></div></div></div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php';
