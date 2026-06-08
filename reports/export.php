<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/report_helpers.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /speedotech/login.php');
    exit();
}

$category = trim($_GET['category'] ?? '');
$report = trim($_GET['report'] ?? '');
$format = trim($_GET['format'] ?? 'csv');

if ($category === '' || $report === '' || $format !== 'csv') {
    header('Location: /speedotech/reports/index.php');
    exit();
}

$filters = getReportFilters($category);
$data = fetchReportData($conn, $category, $report, $filters);
if (empty($data['columns'])) {
    header('Location: /speedotech/reports/index.php');
    exit();
}

$filename = sprintf('%s_%s.csv', $category, $report);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
if ($output) {
    fputcsv($output, $data['columns']);
    foreach ($data['rows'] as $row) {
        fputcsv($output, array_values($row));
    }
    fclose($output);
}
exit();