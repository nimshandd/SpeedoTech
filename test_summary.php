<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

require_once __DIR__ . '/config/db.php';

$summarySql = "SELECT 
    (SELECT COUNT(*) FROM customers) AS customers,
    (SELECT COUNT(*) FROM bookings) AS bookings,
    (SELECT COUNT(*) FROM employees) AS employees,
    (SELECT COUNT(*) FROM spare_parts) AS spare_parts,
    (SELECT COUNT(*) FROM salaries) AS salaries";

echo "Running query...\n";
$summaryResult = mysqli_query($conn, $summarySql);

if (!$summaryResult) {
    echo "ERROR: Query failed: " . mysqli_error($conn) . "\n";
    exit;
}

$summary = mysqli_fetch_assoc($summaryResult);
echo "Summary: " . json_encode($summary) . "\n";

echo "\n=== Dashboard HTML Output ===\n";
echo "<!doctype html>\n";
echo "<html>\n<head><title>Test</title></head>\n<body>\n";
echo "<h2>Reports Dashboard</h2>\n";
echo "<div>Customers: " . ($summary['customers'] ?? 0) . "</div>\n";
echo "</body>\n</html>\n";
