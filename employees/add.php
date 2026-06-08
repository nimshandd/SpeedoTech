<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$employee_name = '';
$position = '';
$contact_no = '';
$salary_rate = '';
$username = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $employee_name = trim($_POST['employee_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $salary_rate = trim($_POST['salary_rate'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($employee_name === '' || $salary_rate === '' || $username === '' || $password === ''){
        $error = 'Employee name, salary rate, username, and password are required.';
    } elseif(!is_numeric($salary_rate) || (float)$salary_rate <= 0){
        $error = 'Salary rate must be greater than zero.';
    } elseif(strlen($password) < 6){
        $error = 'Password must contain at least 6 characters.';
    } else {
        $salary_value = $salary_rate === '' ? null : number_format((float)$salary_rate, 2, '.', '');
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_begin_transaction($conn);
        $userStmt = mysqli_prepare($conn, "INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, 'EMPLOYEE')");
        mysqli_stmt_bind_param($userStmt, 'sss', $employee_name, $username, $password_hash);

        $userSaved = mysqli_stmt_execute($userStmt);
        $saveError = mysqli_stmt_errno($userStmt);
        if($userSaved){
            $user_id = mysqli_insert_id($conn);
            $stmt = mysqli_prepare($conn, 'INSERT INTO employees (user_id, employee_name, position, contact_no, salary_rate) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'isssd', $user_id, $employee_name, $position, $contact_no, $salary_value);
            if(mysqli_stmt_execute($stmt)){
                mysqli_commit($conn);
                header('Location: /speedotech/employees/index.php?status=added');
                exit();
            }
        }

        mysqli_rollback($conn);
        $error = $saveError === 1062 ? 'That username is already in use.' : 'Unable to save employee and login account. Please try again.';
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Add Employee</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Employee Name</label>
        <input type="text" name="employee_name" class="form-control" value="<?php echo htmlspecialchars($employee_name); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Position</label>
        <input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($position); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact No</label>
        <input type="text" name="contact_no" class="form-control" value="<?php echo htmlspecialchars($contact_no); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Salary Rate</label>
        <input type="number" name="salary_rate" class="form-control" value="<?php echo htmlspecialchars($salary_rate); ?>" min="0.01" step="0.01" placeholder="e.g. 3500.00" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Login Username</label>
        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required autocomplete="off">
    </div>
    <div class="col-md-6">
        <label class="form-label">Login Password</label>
        <input type="password" name="password" class="form-control" minlength="6" required autocomplete="new-password">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Employee</button>
        <a href="/speedotech/employees/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
