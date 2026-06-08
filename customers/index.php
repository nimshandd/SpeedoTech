<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: /speedotech/login.php');
    exit();
}

$isAdmin = strtolower($_SESSION['role'] ?? '') === 'admin';
$search = trim($_GET['search'] ?? '');

if($search !== ''){
    $searchParam = "%{$search}%";
    $stmt = mysqli_prepare($conn, "SELECT customer_id, customer_name, phone, vehicle_number, vehicle_type FROM customers WHERE customer_name LIKE ? OR phone LIKE ? OR vehicle_number LIKE ? OR vehicle_type LIKE ? ORDER BY customer_name ASC");
    mysqli_stmt_bind_param($stmt, 'ssss', $searchParam, $searchParam, $searchParam, $searchParam);
} else {
    $stmt = mysqli_prepare($conn, "SELECT customer_id, customer_name, phone, vehicle_number, vehicle_type FROM customers ORDER BY customer_name ASC");
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php
$status = $_GET['status'] ?? '';
if($status === 'added'){
    echo '<div class="alert alert-success">Customer added successfully.</div>';
} elseif($status === 'updated'){
    echo '<div class="alert alert-success">Customer updated successfully.</div>';
} elseif($status === 'deleted'){
    echo '<div class="alert alert-success">Customer deleted successfully.</div>';
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Customers</h2>
        <p class="text-muted">Manage customer records for Speedotech.</p>
    </div>
    <?php if($isAdmin): ?>
        <a href="/speedotech/customers/add.php" class="btn btn-primary">Add Customer</a>
    <?php endif; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-sm-8">
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search customers by name, phone, vehicle number, or type">
            </div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-outline-secondary w-100">Search</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Vehicle Number</th>
                        <th>Vehicle Type</th>
                        <?php if($isAdmin): ?><th class="text-center">Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) === 0): ?>
                        <tr>
                            <td colspan="<?php echo $isAdmin ? 6 : 5; ?>" class="text-center py-4">No customers found.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($customer = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo (int)$customer['customer_id']; ?></td>
                                <td><?php echo htmlspecialchars($customer['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                                <td><?php echo htmlspecialchars($customer['vehicle_number']); ?></td>
                                <td><?php echo htmlspecialchars($customer['vehicle_type']); ?></td>
                                <?php if($isAdmin): ?>
                                    <td class="text-center">
                                        <a href="/speedotech/customers/edit.php?id=<?php echo (int)$customer['customer_id']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                        <form action="/speedotech/customers/delete.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this customer?');">
                                            <input type="hidden" name="customer_id" value="<?php echo (int)$customer['customer_id']; ?>">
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
</div>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
