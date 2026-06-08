<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: /speedotech/login.php');
    exit();
}

$role = strtolower($_SESSION['role'] ?? '');
$isAdmin = $role === 'admin';
$search = trim($_GET['search'] ?? '');

$query = "SELECT s.salary_id, e.employee_name, e.salary_rate, s.month, s.amount, s.payment_date
          FROM salaries s
          LEFT JOIN employees e ON s.employee_id = e.employee_id";
$params = [];

if($isAdmin){
    if($search !== ''){
        $query .= " WHERE e.employee_name LIKE ? OR s.month LIKE ? OR s.payment_date LIKE ?";
        $searchParam = "%{$search}%";
        $params = [$searchParam, $searchParam, $searchParam];
    }
} else {
    $employeeId = (int)($_SESSION['employee_id'] ?? 0);
    $query .= " WHERE s.employee_id = ?";
    $params[] = $employeeId;
    if($search !== ''){
        $query .= " AND (s.month LIKE ? OR s.payment_date LIKE ?)";
        $searchParam = "%{$search}%";
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
}
$query .= ' ORDER BY s.payment_date DESC';

$stmt = mysqli_prepare($conn, $query);
if($params){
    $types = $isAdmin ? str_repeat('s', count($params)) : 'i' . str_repeat('s', count($params) - 1);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php
$status = $_GET['status'] ?? '';
if($status === 'added'){
    echo '<div class="alert alert-success">Salary record added successfully.</div>';
} elseif($status === 'updated'){
    echo '<div class="alert alert-success">Salary record updated successfully.</div>';
} elseif($status === 'deleted'){
    echo '<div class="alert alert-success">Salary record deleted successfully.</div>';
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Salaries</h2>
        <p class="text-muted">View and manage salary records.</p>
    </div>
    <?php if($isAdmin): ?>
        <a href="/speedotech/salaries/add.php" class="btn btn-primary">Add Salary</a>
    <?php endif; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-sm-8">
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search salaries by employee, month, or payment date">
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
                    <th>Employee</th>
                    <th>Salary Rate</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <?php if($isAdmin): ?><th class="text-center">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) === 0): ?>
                    <tr>
                        <td colspan="<?php echo $isAdmin ? 7 : 6; ?>" class="text-center py-4">No salary records found.</td>
                    </tr>
                <?php else: ?>
                    <?php while($salary = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo (int)$salary['salary_id']; ?></td>
                            <td><?php echo htmlspecialchars($salary['employee_name']); ?></td>
                            <td><?php echo htmlspecialchars(number_format((float)$salary['salary_rate'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($salary['month']); ?></td>
                            <td><?php echo htmlspecialchars(number_format((float)$salary['amount'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($salary['payment_date']); ?></td>
                            <?php if($isAdmin): ?>
                                <td class="text-center">
                                    <a href="/speedotech/salaries/edit.php?id=<?php echo (int)$salary['salary_id']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="/speedotech/salaries/delete.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this salary record?');">
                                        <input type="hidden" name="salary_id" value="<?php echo (int)$salary['salary_id']; ?>">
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
