<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if(!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin'){
    header('Location: /speedotech/login.php');
    exit();
}

$part_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($part_id <= 0){
    header('Location: /speedotech/spare_parts/index.php');
    exit();
}

$stmt = mysqli_prepare($conn, 'SELECT part_name, make, quantity, price, supplier FROM spare_parts WHERE part_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $part_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $part_name, $make, $quantity, $price, $supplier);
if(!mysqli_stmt_fetch($stmt)){
    header('Location: /speedotech/spare_parts/index.php');
    exit();
}
mysqli_stmt_close($stmt);

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $part_name = trim($_POST['part_name'] ?? '');
    $make = trim($_POST['make'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $supplier = trim($_POST['supplier'] ?? '');

    if($part_name === '' || $make === ''){
        $error = 'Part name and vehicle make are required.';
    } elseif($quantity === '' || !ctype_digit($quantity)){
        $error = 'Quantity must be a valid whole number.';
    } elseif($price === '' || !is_numeric($price)){
        $error = 'Price must be a valid number.';
    } else {
        $quantityValue = (int)$quantity;
        $priceValue = number_format((float)$price, 2, '.', '');
        $stmt = mysqli_prepare($conn, 'UPDATE spare_parts SET part_name = ?, make = ?, quantity = ?, price = ?, supplier = ? WHERE part_id = ?');
        mysqli_stmt_bind_param($stmt, 'ssidsi', $part_name, $make, $quantityValue, $priceValue, $supplier, $part_id);
        if(mysqli_stmt_execute($stmt)){
            header('Location: /speedotech/spare_parts/index.php?status=updated');
            exit();
        }
        $error = 'Unable to update spare part. Please try again.';
    }
}
?>
<?php include_once __DIR__ . '/../includes/header.php'; ?>
<h2>Edit Spare Part</h2>
<?php if($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Part Name</label>
        <input type="text" name="part_name" class="form-control" value="<?php echo htmlspecialchars($part_name); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Vehicle Make</label>
        <input type="text" name="make" class="form-control" value="<?php echo htmlspecialchars($make); ?>" list="vehicle-makes" required>
        <datalist id="vehicle-makes">
            <?php foreach(['Universal','Honda','Toyota','Nissan','Suzuki','Mitsubishi','Mazda','Hyundai','Kia','BMW','Mercedes-Benz'] as $makeOption): ?>
                <option value="<?php echo htmlspecialchars($makeOption); ?>">
            <?php endforeach; ?>
        </datalist>
    </div>
    <div class="col-md-6">
        <label class="form-label">Supplier</label>
        <input type="text" name="supplier" class="form-control" value="<?php echo htmlspecialchars($supplier); ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" value="<?php echo htmlspecialchars($quantity); ?>" min="0" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>" min="0" step="0.01" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="/speedotech/spare_parts/index.php" class="btn btn-secondary ms-2">Cancel</a>
    </div>
</form>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
