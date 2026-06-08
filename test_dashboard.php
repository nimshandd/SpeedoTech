<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fake session
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

ob_start();

try {
    require_once __DIR__ . '/reports/index.php';
    $output = ob_get_clean();
    if (empty(trim($output))) {
        echo "ERROR: Dashboard output is empty\n";
    } else {
        echo "SUCCESS: Dashboard loaded (" . strlen($output) . " bytes)\n";
        echo substr($output, 0, 500) . "...\n";
    }
} catch (Exception $e) {
    ob_end_clean();
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
