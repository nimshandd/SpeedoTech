<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$isAdmin = true;
$search = trim($_GET['search'] ?? '');
$makeFilter = trim($_GET['make'] ?? '');
$supplierFilter = trim($_GET['supplier'] ?? '');
$stockFilter = trim($_GET['stock'] ?? '');

$makes = [];
$makeResult = mysqli_query($conn, "SELECT DISTINCT make FROM spare_parts WHERE make <> '' ORDER BY make");
while($row = mysqli_fetch_assoc($makeResult)){
    $makes[] = $row['make'];
}
$suppliers = [];
$supplierResult = mysqli_query($conn, "SELECT DISTINCT supplier FROM spare_parts WHERE supplier <> '' ORDER BY supplier");
while($row = mysqli_fetch_assoc($supplierResult)){
    $suppliers[] = $row['supplier'];
}

$query = "SELECT part_id, part_name, make, quantity, price, supplier, (quantity * price) AS inventory_value FROM spare_parts";
$conditions = [];
$params = [];
if($search !== ''){
    $conditions[] = "(part_name LIKE ? OR make LIKE ? OR supplier LIKE ?)";
    $searchParam = "%{$search}%";
    $params = [$searchParam, $searchParam, $searchParam];
}
if($makeFilter !== ''){
    $conditions[] = "make = ?";
    $params[] = $makeFilter;
}
if($supplierFilter !== ''){
    $conditions[] = "supplier = ?";
    $params[] = $supplierFilter;
}
if($stockFilter === 'out'){
    $conditions[] = "quantity = 0";
} elseif($stockFilter === 'low'){
    $conditions[] = "quantity BETWEEN 1 AND 5";
} elseif($stockFilter === 'available'){
    $conditions[] = "quantity > 5";
}
if($conditions){
    $query .= " WHERE " . implode(' AND ', $conditions);
}
$query .= " ORDER BY make ASC, part_name ASC";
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
    echo '<div class="alert alert-success">Part added successfully.</div>';
} elseif($status === 'updated'){
    echo '<div class="alert alert-success">Part updated successfully.</div>';
} elseif($status === 'deleted'){
    echo '<div class="alert alert-success">Part deleted successfully.</div>';
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Spare Parts</h2>
        <p class="text-muted">Manage spare parts inventory.</p>
    </div>
    <?php if($isAdmin): ?>
        <a href="/speedotech/spare_parts/add.php" class="btn btn-primary">Add Spare Part</a>
    <?php endif; ?>
</div>
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row gx-2 gy-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Part, make, or supplier">
            </div>
            <div class="col-md-2">
                <label class="form-label">Make</label>
                <select name="make" class="form-select">
                    <option value="">All makes</option>
                    <?php foreach($makes as $make): ?><option value="<?php echo htmlspecialchars($make); ?>" <?php echo $makeFilter === $make ? 'selected' : ''; ?>><?php echo htmlspecialchars($make); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Supplier</label>
                <select name="supplier" class="form-select">
                    <option value="">All suppliers</option>
                    <?php foreach($suppliers as $supplier): ?><option value="<?php echo htmlspecialchars($supplier); ?>" <?php echo $supplierFilter === $supplier ? 'selected' : ''; ?>><?php echo htmlspecialchars($supplier); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Stock</label>
                <select name="stock" class="form-select">
                    <option value="">All stock</option>
                    <option value="available" <?php echo $stockFilter === 'available' ? 'selected' : ''; ?>>Available</option>
                    <option value="low" <?php echo $stockFilter === 'low' ? 'selected' : ''; ?>>Low stock</option>
                    <option value="out" <?php echo $stockFilter === 'out' ? 'selected' : ''; ?>>Out of stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="/speedotech/spare_parts/index.php" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Part Name</th>
                    <th>Make</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Inventory Value</th>
                    <th>Supplier</th>
                    <?php if($isAdmin): ?><th class="text-center">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) === 0): ?>
                    <tr>
                        <td colspan="<?php echo $isAdmin ? 8 : 7; ?>" class="text-center py-4">No spare parts found.</td>
                    </tr>
                <?php else: ?>
                    <?php while($part = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo (int)$part['part_id']; ?></td>
                            <td><?php echo htmlspecialchars($part['part_name']); ?></td>
                            <td><?php echo htmlspecialchars($part['make']); ?></td>
                            <td>
                                <?php $stockClass = (int)$part['quantity'] === 0 ? 'danger' : ((int)$part['quantity'] <= 5 ? 'warning' : 'success'); ?>
                                <span class="badge text-bg-<?php echo $stockClass; ?>"><?php echo (int)$part['quantity']; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars(number_format((float)$part['price'], 2)); ?></td>
                            <td><?php echo htmlspecialchars(number_format((float)$part['inventory_value'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($part['supplier']); ?></td>
                            <?php if($isAdmin): ?>
                                <td class="text-center">
                                    <a href="/speedotech/spare_parts/edit.php?id=<?php echo (int)$part['part_id']; ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="/speedotech/spare_parts/delete.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this spare part?');">
                                        <input type="hidden" name="part_id" value="<?php echo (int)$part['part_id']; ?>">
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
