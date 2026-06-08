<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$isAdmin = true;
$search = trim($_GET['search'] ?? '');
$query = "SELECT e.employee_id, e.employee_name, e.position, e.contact_no, e.salary_rate, u.username
          FROM employees e
          LEFT JOIN users u ON e.user_id = u.user_id";
$params = [];

if($search !== ''){
    $query .= " WHERE e.employee_name LIKE ? OR e.position LIKE ? OR e.contact_no LIKE ? OR u.username LIKE ?";
    $searchParam = "%{$search}%";
    $params = [$searchParam, $searchParam, $searchParam, $searchParam];
}
$query .= " ORDER BY e.employee_name ASC";

$stmt = mysqli_prepare($conn, $query);
if($params){
    mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<?php
$status = $_GET['status'] ?? '';
if($status === 'added'){
    echo '<div class="alert alert-success">Employee added successfully.</div>';
} elseif($status === 'updated'){
    echo '<div class="alert alert-success">Employee updated successfully.</div>';
} elseif($status === 'deleted'){
    echo '<div class="alert alert-success">Employee deleted successfully.</div>';
} elseif($status === 'delete_failed'){
    echo '<div class="alert alert-danger">Employee could not be deleted. Remove related records first.</div>';
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Employees</h2>
        <p class="text-muted">Manage employee records.</p>
    </div>
    <?php if($isAdmin): ?>
        <a href="/speedotech/employees/add.php" class="btn btn-primary">Add Employee</a>
    <?php endif; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-sm-8">
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search employees by name, position, or contact">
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
                    <th>Name</th>
                    <th>Position</th>
                    <th>Contact</th>
                    <th>Salary Rate</th>
                    <th>Username</th>
                    <?php if($isAdmin): ?><th class="text-center">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) === 0): ?>
                    <tr>
                        <td colspan="<?php echo $isAdmin ? 7 : 6; ?>" class="text-center py-4">No employees found.</td>
                    </tr>
                <?php else: ?>
                    <?php while($employee = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo (int)$employee['employee_id']; ?></td>
                            <td><?php echo htmlspecialchars($employee['employee_name']); ?></td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                            <td><?php echo htmlspecialchars($employee['contact_no']); ?></td>
                            <td><?php echo htmlspecialchars(number_format((float)$employee['salary_rate'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($employee['username'] ?? 'No login'); ?></td>
                            <?php if($isAdmin): ?>
                                <td class="text-center">
                                    <a href="/speedotech/salaries/add.php?employee_id=<?php echo (int)$employee['employee_id']; ?>" class="btn btn-sm btn-outline-success me-1">Pay Salary</a>
                                    <a href="/speedotech/employees/edit.php?id=<?php echo (int)$employee['employee_id']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="/speedotech/employees/delete.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        <input type="hidden" name="employee_id" value="<?php echo (int)$employee['employee_id']; ?>">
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
