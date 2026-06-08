<?php
function buildQueryString(array $params): string
{
    $filtered = [];
    foreach ($params as $key => $value) {
        if ($value !== '' && $value !== null) {
            $filtered[$key] = $value;
        }
    }
    return http_build_query($filtered);
}

function getReportFilters(): array
{
    return [
        'booking_from' => trim($_GET['booking_from'] ?? ''),
        'booking_to' => trim($_GET['booking_to'] ?? ''),
        'booking_status' => trim($_GET['booking_status'] ?? ''),
        'booking_service' => trim($_GET['booking_service'] ?? ''),
        'booking_customer' => trim($_GET['booking_customer'] ?? ''),
        'part_name' => trim($_GET['part_name'] ?? ''),
        'part_make' => trim($_GET['part_make'] ?? ''),
        'part_supplier' => trim($_GET['part_supplier'] ?? ''),
        'stock_threshold' => trim($_GET['stock_threshold'] ?? ''),
        'employee_name' => trim($_GET['employee_name'] ?? ''),
        'employee_position' => trim($_GET['employee_position'] ?? ''),
        'salary_employee' => trim($_GET['salary_employee'] ?? ''),
        'salary_month' => trim($_GET['salary_month'] ?? ''),
        'salary_min_amount' => trim($_GET['salary_min_amount'] ?? ''),
        'salary_max_amount' => trim($_GET['salary_max_amount'] ?? ''),
    ];
}

function buildBookingConditions(array $filters): array
{
    $conditions = [];
    $params = [];

    if ($filters['booking_from'] !== '') {
        $conditions[] = 'b.booking_date >= ?';
        $params[] = $filters['booking_from'];
    }
    if ($filters['booking_to'] !== '') {
        $conditions[] = 'b.booking_date <= ?';
        $params[] = $filters['booking_to'];
    }
    if ($filters['booking_status'] !== '') {
        $conditions[] = 'b.status = ?';
        $params[] = $filters['booking_status'];
    }
    if ($filters['booking_service'] !== '') {
        $conditions[] = 'b.service_type LIKE ?';
        $params[] = '%' . $filters['booking_service'] . '%';
    }
    if ($filters['booking_customer'] !== '') {
        $conditions[] = 'c.customer_name LIKE ?';
        $params[] = '%' . $filters['booking_customer'] . '%';
    }

    return [$conditions, $params];
}

function buildBookingQuery(array $filters, int $limit = 10): array
{
    [$conditions, $params] = buildBookingConditions($filters);

    $sql = "SELECT b.booking_id, COALESCE(c.customer_name, 'Unknown') AS customer_name, b.service_type, b.booking_date, b.booking_time, b.status
        FROM bookings b
        LEFT JOIN customers c ON b.customer_id = c.customer_id";

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY b.booking_date DESC, b.booking_time DESC, b.booking_id DESC';
    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    return [$sql, $params];
}

function buildMonthlyBookingQuery(array $filters): array
{
    [$conditions, $params] = buildBookingConditions($filters);

    $sql = "SELECT YEAR(b.booking_date) AS year, MONTH(b.booking_date) AS month, COUNT(*) AS total
        FROM bookings b";

    if ($conditions) {
        $sql .= ' LEFT JOIN customers c ON b.customer_id = c.customer_id WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' GROUP BY year, month ORDER BY year DESC, month DESC LIMIT 6';
    return [$sql, $params];
}

function buildLowStockQuery(array $filters, int $limit = 10): array
{
    $conditions = [];
    $params = [];

    if ($filters['part_name'] !== '') {
        $conditions[] = 'part_name LIKE ?';
        $params[] = '%' . $filters['part_name'] . '%';
    }
    if ($filters['part_make'] !== '') {
        $conditions[] = 'make = ?';
        $params[] = $filters['part_make'];
    }
    if ($filters['part_supplier'] !== '') {
        $conditions[] = 'supplier LIKE ?';
        $params[] = '%' . $filters['part_supplier'] . '%';
    }
    if ($filters['stock_threshold'] !== '' && is_numeric($filters['stock_threshold'])) {
        $conditions[] = 'quantity <= ?';
        $params[] = $filters['stock_threshold'];
    }

    $sql = 'SELECT part_id, part_name, make, quantity, price, supplier FROM spare_parts';
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY quantity ASC, make ASC, part_name ASC';
    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    return [$sql, $params];
}

function buildSalaryQuery(array $filters, int $limit = 10): array
{
    $conditions = [];
    $params = [];

    if ($filters['salary_employee'] !== '') {
        $conditions[] = 'e.employee_name LIKE ?';
        $params[] = '%' . $filters['salary_employee'] . '%';
    }
    if ($filters['salary_month'] !== '') {
        $conditions[] = 's.month LIKE ?';
        $params[] = '%' . $filters['salary_month'] . '%';
    }
    if ($filters['salary_min_amount'] !== '' && is_numeric($filters['salary_min_amount'])) {
        $conditions[] = 's.amount >= ?';
        $params[] = $filters['salary_min_amount'];
    }
    if ($filters['salary_max_amount'] !== '' && is_numeric($filters['salary_max_amount'])) {
        $conditions[] = 's.amount <= ?';
        $params[] = $filters['salary_max_amount'];
    }

    $sql = "SELECT s.salary_id, COALESCE(e.employee_name, 'Unknown') AS employee_name, e.salary_rate, s.month, s.amount, s.payment_date
        FROM salaries s
        LEFT JOIN employees e ON s.employee_id = e.employee_id";

    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY s.payment_date DESC, s.salary_id DESC';
    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    return [$sql, $params];
}

function buildEmployeeQuery(array $filters, int $limit = 10): array
{
    $conditions = [];
    $params = [];

    if ($filters['employee_name'] !== '') {
        $conditions[] = 'employee_name LIKE ?';
        $params[] = '%' . $filters['employee_name'] . '%';
    }
    if ($filters['employee_position'] !== '') {
        $conditions[] = 'position LIKE ?';
        $params[] = '%' . $filters['employee_position'] . '%';
    }

    $sql = 'SELECT employee_id, employee_name, position, contact_no, salary_rate FROM employees';
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY employee_name ASC';
    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int)$limit;
    }

    return [$sql, $params];
}

function buildReportUrl(array $filters, string $report): string
{
    $params = $filters;
    $params['report'] = $report;
    return '/speedotech/reports/export.php?' . buildQueryString($params);
}

function buildPrintUrl(array $filters): string
{
    return '/speedotech/reports/print.php?' . buildQueryString($filters);
}
