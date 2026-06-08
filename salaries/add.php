<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$employee_id = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
$month = date('Y-m');
$amount = '';
$payment_date = date('Y-m-d');
$error = '';

$employees = [];
$employeeStmt = mysqli_prepare($conn, 'SELECT employee_id, employee_name, salary_rate FROM employees ORDER BY employee_name ASC');
mysqli_stmt_execute($employeeStmt);
$employeeResult = mysqli_stmt_get_result($employeeStmt);
while($row = mysqli_fetch_assoc($employeeResult)){
    $employees[] = $row;
    if($_SERVER['REQUEST_METHOD'] !== 'POST' && $employee_id === (int)$row['employee_id']){
        $amount = $row['salary_rate'];
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $employee_id = (int)($_POST['employee_id'] ?? 0);
    $month = trim($_POST['month'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    $payment_date = trim($_POST['payment_date'] ?? '');

    if($employee_id <= 0 || $month === '' || $amount === '' || $payment_date === ''){
        $error = 'All fields are required.';
    } elseif(!preg_match('/^\d{4}-\d{2}$/', $month)){
        $error = 'Please select a valid salary month.';
    } elseif(!is_numeric($amount) || (float)$amount <= 0){
        $error = 'Amount must be greater than zero.';
    } else {
        $checkStmt = mysqli_prepare($conn, 'SELECT salary_id FROM salaries WHERE employee_id = ? AND month = ? LIMIT 1');
        mysqli_stmt_bind_param($checkStmt, 'is', $employee_id, $month);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);
        if(mysqli_stmt_num_rows($checkStmt) > 0){
            $error = 'A salary record already exists for this employee and month.';
        } else {
            $amountValue = number_format((float)$amount, 2, '.', '');
            $stmt = mysqli_prepare($conn, 'INSERT INTO salaries (employee_id, month, amount, payment_date) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'isds', $employee_id, $month, $amountValue, $payment_date);
            if(mysqli_stmt_execute($stmt)){
                header('Location: /speedotech/salaries/index.php?status=added');
                exit();
            }
            $error = 'Unable to save salary record. Please try again.';
        }
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Add Salary Record</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Employee</label>
        <select name="employee_id" id="employee_id" class="form-select" required>
            <option value="">Select employee</option>
            <?php foreach($employees as $employee): ?>
                <option value="<?php echo (int)$employee['employee_id']; ?>" data-rate="<?php echo htmlspecialchars($employee['salary_rate'] ?? ''); ?>" <?php if($employee_id === (int)$employee['employee_id']) echo 'selected'; ?>><?php echo htmlspecialchars($employee['employee_name']); ?> (Rate: <?php echo number_format((float)$employee['salary_rate'], 2); ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Month</label>
        <input type="month" name="month" class="form-control" value="<?php echo htmlspecialchars($month); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Amount</label>
        <input type="number" id="amount" name="amount" class="form-control" value="<?php echo htmlspecialchars($amount); ?>" min="0.01" step="0.01" required>
        <div class="form-text">Defaults to the selected employee's salary rate.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Payment Date</label>
        <input type="date" name="payment_date" class="form-control" value="<?php echo htmlspecialchars($payment_date); ?>" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Salary</button>
        <a href="/speedotech/salaries/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<script>
document.getElementById('employee_id').addEventListener('change', function () {
    const option = this.options[this.selectedIndex];
    document.getElementById('amount').value = option.dataset.rate || '';
});
</script>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
