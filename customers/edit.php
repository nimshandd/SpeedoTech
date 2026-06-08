<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($customer_id <= 0){
    header('Location: /speedotech/customers/index.php');
    exit();
}

$stmt = mysqli_prepare($conn, 'SELECT customer_name, phone, vehicle_number, vehicle_type FROM customers WHERE customer_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $customer_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $customer_name, $phone, $vehicle_number, $vehicle_type);
if(!mysqli_stmt_fetch($stmt)){
    header('Location: /speedotech/customers/index.php');
    exit();
}
mysqli_stmt_close($stmt);

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $vehicle_number = trim($_POST['vehicle_number'] ?? '');
    $vehicle_type = trim($_POST['vehicle_type'] ?? '');

    if($customer_name === ''){
        $error = 'Customer name is required.';
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE customers SET customer_name = ?, phone = ?, vehicle_number = ?, vehicle_type = ? WHERE customer_id = ?');
        mysqli_stmt_bind_param($stmt, 'ssssi', $customer_name, $phone, $vehicle_number, $vehicle_type, $customer_id);
        if(mysqli_stmt_execute($stmt)){
            header('Location: /speedotech/customers/index.php?status=updated');
            exit();
        }
        $error = 'Unable to update customer. Please try again.';
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Edit Customer</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Customer Name</label>
        <input type="text" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($customer_name); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Vehicle Number</label>
        <input type="text" name="vehicle_number" class="form-control" value="<?php echo htmlspecialchars($vehicle_number); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Vehicle Type</label>
        <input type="text" name="vehicle_type" class="form-control" value="<?php echo htmlspecialchars($vehicle_type); ?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="/speedotech/customers/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>