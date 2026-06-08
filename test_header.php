<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';

echo "=== Testing Header Include ===\n";
if (!file_exists(__DIR__ . '/includes/header.php')) {
    echo "ERROR: header.php not found\n";
    exit;
}

echo "Header file exists. Attempting include...\n";

ob_start();
include_once __DIR__ . '/includes/header.php';
$headerOutput = ob_get_clean();

echo "Header output length: " . strlen($headerOutput) . "\n";
if (strlen($headerOutput) > 0) {
    echo "First 300 chars:\n";
    echo substr($headerOutput, 0, 300) . "\n";
} else {
    echo "ERROR: Header output is empty\n";
}
