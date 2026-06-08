<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$employee_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($employee_id <= 0){
    header('Location: /speedotech/employees/index.php');
    exit();
}

$stmt = mysqli_prepare($conn, 'SELECT e.user_id, e.employee_name, e.position, e.contact_no, e.salary_rate, u.username FROM employees e LEFT JOIN users u ON e.user_id = u.user_id WHERE e.employee_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $employee_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $user_id, $employee_name, $position, $contact_no, $salary_rate, $username);
if(!mysqli_stmt_fetch($stmt)){
    header('Location: /speedotech/employees/index.php');
    exit();
}
mysqli_stmt_close($stmt);

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $employee_name = trim($_POST['employee_name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $salary_rate = trim($_POST['salary_rate'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($employee_name === '' || $salary_rate === '' || $username === ''){
        $error = 'Employee name, salary rate, and username are required.';
    } elseif(!is_numeric($salary_rate) || (float)$salary_rate <= 0){
        $error = 'Salary rate must be greater than zero.';
    } elseif($password !== '' && strlen($password) < 6){
        $error = 'New password must contain at least 6 characters.';
    } else {
        $salary_value = $salary_rate === '' ? null : number_format((float)$salary_rate, 2, '.', '');
        mysqli_begin_transaction($conn);

        if($user_id){
            if($password !== ''){
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $userStmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, username = ?, password = ?, role = 'EMPLOYEE' WHERE user_id = ?");
                mysqli_stmt_bind_param($userStmt, 'sssi', $employee_name, $username, $password_hash, $user_id);
            } else {
                $userStmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, username = ?, role = 'EMPLOYEE' WHERE user_id = ?");
                mysqli_stmt_bind_param($userStmt, 'ssi', $employee_name, $username, $user_id);
            }
            $userSaved = mysqli_stmt_execute($userStmt);
            $saveError = mysqli_stmt_errno($userStmt);
        } elseif($password !== ''){
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $userStmt = mysqli_prepare($conn, "INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, 'EMPLOYEE')");
            mysqli_stmt_bind_param($userStmt, 'sss', $employee_name, $username, $password_hash);
            $userSaved = mysqli_stmt_execute($userStmt);
            $saveError = mysqli_stmt_errno($userStmt);
            $user_id = $userSaved ? mysqli_insert_id($conn) : null;
        } else {
            $userSaved = false;
            $error = 'This employee has no login account. Enter a password to create one.';
        }

        if($userSaved){
            $stmt = mysqli_prepare($conn, 'UPDATE employees SET user_id = ?, employee_name = ?, position = ?, contact_no = ?, salary_rate = ? WHERE employee_id = ?');
            mysqli_stmt_bind_param($stmt, 'isssdi', $user_id, $employee_name, $position, $contact_no, $salary_value, $employee_id);
            if(mysqli_stmt_execute($stmt)){
                mysqli_commit($conn);
                header('Location: /speedotech/employees/index.php?status=updated');
                exit();
            }
        }

        mysqli_rollback($conn);
        if($error === ''){
            $error = ($saveError ?? 0) === 1062 ? 'That username is already in use.' : 'Unable to update employee and login account. Please try again.';
        }
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Edit Employee</h2>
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
        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username ?? ''); ?>" required autocomplete="off">
    </div>
    <div class="col-md-6">
        <label class="form-label">New Login Password</label>
        <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password">
        <div class="form-text">Leave blank to keep the current password.</div>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="/speedotech/employees/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
