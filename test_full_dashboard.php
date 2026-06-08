<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mock session before anything else
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

// Mock the redirect
$redirectCalled = false;
$originalHeader = 'header';
if (!function_exists('header_mock')) {
    function header_mock($string, $replace = true, $http_response_code = null) {
        global $redirectCalled;
        echo "REDIRECT CALLED: $string\n";
        $redirectCalled = true;
    }
}

echo "=== Loading Dashboard ===\n";
ob_start();

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/reports/report_helpers.php';

// Check auth
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    echo "ERROR: Auth check failed\n";
    exit;
}
echo "Auth OK\n";

// Run query
$summarySql = "SELECT 
    (SELECT COUNT(*) FROM customers) AS customers,
    (SELECT COUNT(*) FROM bookings) AS bookings,
    (SELECT COUNT(*) FROM employees) AS employees,
    (SELECT COUNT(*) FROM spare_parts) AS spare_parts,
    (SELECT COUNT(*) FROM salaries) AS salaries";
$summaryResult = mysqli_query($conn, $summarySql);
$summary = $summaryResult ? mysqli_fetch_assoc($summaryResult) : [];
echo "Query OK, Summary: " . json_encode($summary) . "\n";

// Include header
include __DIR__ . '/includes/header.php';
echo "\nHeader included\n";

// Output content
?>
<div class="mb-4">
    <h2 class="mb-1">Reports Dashboard</h2>
    <p>Choose a report category.</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-2">
        <div class="card shadow-sm h-100 p-3">
            <h6>Customers</h6>
            <div class="display-6"><?php echo htmlspecialchars($summary['customers'] ?? 0); ?></div>
        </div>
    </div>
</div>
<?php
include __DIR__ . '/includes/footer.php';

$output = ob_get_clean();
echo "\nOutput generated, length: " . strlen($output) . "\n";
echo "First 500 chars:\n";
echo substr($output, 0, 500);
