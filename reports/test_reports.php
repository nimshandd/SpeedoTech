<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

function printReportSummary(mysqli $conn, string $category, string $report)
{
    $filters = getReportFilters($category);
    $data = fetchReportData($conn, $category, $report, $filters);
    $rows = count($data['rows']);
    echo "[$category][$report] columns=" . count($data['columns']) . " rows=$rows";
    if (!empty($data['message'])) {
        echo " message=" . $data['message'];
    }
    if (!empty($data['note'])) {
        echo " note=" . $data['note'];
    }
    echo "\n";
}

$tests = [
    ['customers', 'customer_list'],
    ['customers', 'customer_activity'],
    ['bookings', 'all_bookings'],
    ['bookings', 'completed_bookings'],
    ['employees', 'employee_list'],
    ['employees', 'performance_report'],
    ['salaries', 'salary_history'],
    ['inventory', 'inventory_stock'],
    ['inventory', 'low_stock'],
    ['suppliers', 'supplier_list'],
];

echo "Running report smoke tests...\n";
foreach ($tests as [$category, $report]) {
    printReportSummary($conn, $category, $report);
}

mysqli_close($conn);
