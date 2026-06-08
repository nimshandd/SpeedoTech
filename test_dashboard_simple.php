<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: Starting test\n";

$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

echo "Step 2: Session set\n";

if (!file_exists(__DIR__ . '/config/db.php')) {
    echo "ERROR: db.php not found\n";
    exit;
}

echo "Step 3: db.php exists\n";

if (!file_exists(__DIR__ . '/reports/report_helpers.php')) {
    echo "ERROR: report_helpers.php not found\n";
    exit;
}

echo "Step 4: report_helpers.php exists\n";

require_once __DIR__ . '/config/db.php';

echo "Step 5: db.php loaded\n";

if (!$conn) {
    echo "ERROR: Database connection failed\n";
    exit;
}

echo "Step 6: Database connected\n";

$summaryResult = mysqli_query($conn, "SELECT 1");
if (!$summaryResult) {
    echo "ERROR: Test query failed: " . mysqli_error($conn) . "\n";
    exit;
}

echo "SUCCESS: All checks passed\n";
