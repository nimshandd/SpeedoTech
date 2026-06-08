<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($booking_id <= 0){
    header('Location: /speedotech/bookings/index.php');
    exit();
}

$customers = [];
$customerStmt = mysqli_prepare($conn, 'SELECT customer_id, customer_name FROM customers ORDER BY customer_name ASC');
mysqli_stmt_execute($customerStmt);
$customerResult = mysqli_stmt_get_result($customerStmt);
while($row = mysqli_fetch_assoc($customerResult)){
    $customers[] = $row;
}

$stmt = mysqli_prepare($conn, 'SELECT customer_id, service_type, booking_date, booking_time, status FROM bookings WHERE booking_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $booking_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $customer_id, $service_type, $booking_date, $booking_time, $status);
if(!mysqli_stmt_fetch($stmt)){
    header('Location: /speedotech/bookings/index.php');
    exit();
}
mysqli_stmt_close($stmt);

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $customer_id = (int)($_POST['customer_id'] ?? 0);
    $service_type = trim($_POST['service_type'] ?? '');
    $booking_date = trim($_POST['booking_date'] ?? '');
    $booking_time = trim($_POST['booking_time'] ?? '');
    $status = trim($_POST['status'] ?? 'Pending');

    if($customer_id <= 0 || $service_type === '' || $booking_date === '' || $booking_time === ''){
        $error = 'Customer, service type, booking date, and booking time are required.';
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE bookings SET customer_id = ?, service_type = ?, booking_date = ?, booking_time = ?, status = ? WHERE booking_id = ?');
        mysqli_stmt_bind_param($stmt, 'issssi', $customer_id, $service_type, $booking_date, $booking_time, $status, $booking_id);
        if(mysqli_stmt_execute($stmt)){
            header('Location: /speedotech/bookings/index.php?status=updated');
            exit();
        }
        $error = 'Unable to update booking. Please try again.';
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Edit Booking</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select" required>
            <option value="">Select customer</option>
            <?php foreach($customers as $customer): ?>
                <option value="<?php echo (int)$customer['customer_id']; ?>" <?php if($customer_id === (int)$customer['customer_id']) echo 'selected'; ?>><?php echo htmlspecialchars($customer['customer_name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Service Type</label>
        <input type="text" name="service_type" class="form-control" value="<?php echo htmlspecialchars($service_type); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Booking Date</label>
        <input type="date" name="booking_date" class="form-control" value="<?php echo htmlspecialchars($booking_date); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Booking Time</label>
        <input type="time" name="booking_time" class="form-control" value="<?php echo htmlspecialchars($booking_time ?? ''); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <?php foreach(['Pending','In Progress','Completed'] as $option): ?>
                <option value="<?php echo $option; ?>" <?php if($status === $option) echo 'selected'; ?>><?php echo $option; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="/speedotech/bookings/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
