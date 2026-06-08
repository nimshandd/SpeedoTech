<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: /speedotech/login.php');
    exit();
}

$isAdmin = strtolower($_SESSION['role'] ?? '') === 'admin';
$search = trim($_GET['search'] ?? '');

$query = "SELECT b.booking_id, c.customer_name, b.service_type, b.booking_date, b.booking_time, b.status
          FROM bookings b
          LEFT JOIN customers c ON b.customer_id = c.customer_id";
$params = [];

if($search !== ''){
    $query .= " WHERE c.customer_name LIKE ? OR b.service_type LIKE ? OR b.booking_date LIKE ? OR b.booking_time LIKE ? OR b.status LIKE ?";
    $searchParam = "%{$search}%";
    $params = [$searchParam, $searchParam, $searchParam, $searchParam, $searchParam];
}
$query .= " ORDER BY b.booking_date DESC, b.booking_time DESC";

$stmt = mysqli_prepare($conn, $query);
if($params){
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Bookings</h2>
        <p class="text-muted">Manage service bookings for customers.</p>
    </div>
    <?php if($isAdmin): ?>
        <a href="/speedotech/bookings/add.php" class="btn btn-primary">Add Booking</a>
    <?php endif; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-sm-8">
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search bookings by customer, service, date, time, or status">
            </div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-outline-secondary w-100">Search</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Service Type</th>
                    <th>Booking Date</th>
                    <th>Booking Time</th>
                    <th>Status</th>
                    <?php if($isAdmin): ?><th class="text-center">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) === 0): ?>
                    <tr>
                        <td colspan="<?php echo $isAdmin ? 7 : 6; ?>" class="text-center py-4">No bookings found.</td>
                    </tr>
                <?php else: ?>
                    <?php while($booking = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo (int)$booking['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($booking['customer_name'] ?? 'Unknown'); ?></td>
                            <td><?php echo htmlspecialchars($booking['service_type']); ?></td>
                            <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                            <td><?php echo $booking['booking_time'] ? htmlspecialchars(date('g:i A', strtotime($booking['booking_time']))) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($booking['status']); ?></td>
                            <?php if($isAdmin): ?>
                                <td class="text-center">
                                    <a href="/speedotech/bookings/edit.php?id=<?php echo (int)$booking['booking_id']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="/speedotech/bookings/delete.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this booking?');">
                                        <input type="hidden" name="booking_id" value="<?php echo (int)$booking['booking_id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
