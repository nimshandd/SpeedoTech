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

function getFilterValue(string $key): string
{
    return trim($_GET[$key] ?? '');
}

function renderBreadcrumbs(array $crumbs): void
{
    echo '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    $lastKey = array_key_last($crumbs);
    foreach ($crumbs as $label => $url) {
        if ($label === $lastKey) {
            echo '<li class="breadcrumb-item active" aria-current="page">'.htmlspecialchars($label).'</li>';
        } else {
            echo '<li class="breadcrumb-item"><a href="'.htmlspecialchars($url).'">'.htmlspecialchars($label).'</a></li>';
        }
    }
    echo '</ol></nav>';
}

function renderExportButtons(string $category, string $report, array $filters): void
{
    $baseParams = array_merge($filters, [
        'category' => $category,
        'report' => $report,
    ]);
    $csvUrl = '/speedotech/reports/export.php?' . buildQueryString(array_merge($baseParams, ['format' => 'csv']));
    $printUrl = '/speedotech/reports/print.php?' . buildQueryString(array_merge($baseParams, ['format' => 'print']));
    $pdfUrl = '/speedotech/reports/print.php?' . buildQueryString(array_merge($baseParams, ['format' => 'pdf']));

    echo '<div class="btn-group" role="group">';
    echo '<a href="'.htmlspecialchars($csvUrl).'" class="btn btn-outline-secondary">CSV</a>';
    echo '<a href="'.htmlspecialchars($pdfUrl).'" class="btn btn-outline-secondary">PDF</a>';
    echo '<button type="button" class="btn btn-outline-secondary" onclick="window.print();">Print</button>';
    echo '</div>';
}

function renderReportTabs(array $reports, string $activeReport, string $category, array $filters): void
{
    echo '<ul class="nav nav-pills mb-3 flex-wrap">';
    foreach ($reports as $reportKey => $reportLabel) {
        $url = '/speedotech/reports/'. $category .'.php?' . buildQueryString(array_merge($filters, ['report' => $reportKey]));
        $active = $reportKey === $activeReport ? ' active' : '';
        echo '<li class="nav-item me-2 mb-2" role="presentation">';
        echo '<a class="nav-link'.$active.'" href="'.htmlspecialchars($url).'">'.htmlspecialchars($reportLabel).'</a>';
        echo '</li>';
    }
    echo '</ul>';
}

function renderReportSelectionCards(string $category): void
{
    $cards = [
        'customers' => ['title' => 'Customer Reports', 'description' => 'View customer lists, new customers, and activity reports.', 'url' => '/speedotech/reports/customers.php'],
        'bookings' => ['title' => 'Booking Reports', 'description' => 'Track bookings, statuses, and revenue trends.', 'url' => '/speedotech/reports/bookings.php'],
        'employees' => ['title' => 'Employee Reports', 'description' => 'Review staff performance, workload, and assignments.', 'url' => '/speedotech/reports/employees.php'],
        'salaries' => ['title' => 'Salary Reports', 'description' => 'Analyze payroll, salary history, and employee pay summaries.', 'url' => '/speedotech/reports/salaries.php'],
        'inventory' => ['title' => 'Inventory Reports', 'description' => 'Monitor stock levels, low stock items, and inventory health.', 'url' => '/speedotech/reports/inventory.php'],
        'suppliers' => ['title' => 'Supplier Reports', 'description' => 'Review supplier performance and procurement details.', 'url' => '/speedotech/reports/suppliers.php'],
    ];

    echo '<div class="row row-cols-1 row-cols-md-3 g-3">';
    foreach ($cards as $key => $card) {
        echo '<div class="col">';
        echo '<div class="card h-100 shadow-sm">';
        echo '<div class="card-body d-flex flex-column">';
        echo '<h5 class="card-title">'.htmlspecialchars($card['title']).'</h5>';
        echo '<p class="card-text text-muted mb-4">'.htmlspecialchars($card['description']).'</p>';
        echo '<a href="'.htmlspecialchars($card['url']).'" class="mt-auto btn btn-primary">Open</a>';
        echo '</div></div></div>';
    }
    echo '</div>';
}

function executeQuery(mysqli $conn, string $sql, array $params = []): array
{
    if (empty($params)) {
        $result = mysqli_query($conn, $sql);
    } else {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            return [];
        }
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
    if (!$result) {
        return [];
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getReportOptions(string $category): array
{
    switch ($category) {
        case 'customers':
            return [
                'customer_list' => 'Customer List',
                'new_customers' => 'New Customers',
                'customer_activity' => 'Customer Activity',
            ];
        case 'bookings':
            return [
                'all_bookings' => 'All Bookings',
                'pending_bookings' => 'Pending Bookings',
                'confirmed_bookings' => 'Confirmed Bookings',
                'completed_bookings' => 'Completed Bookings',
                'booking_revenue' => 'Booking Revenue',
            ];
        case 'employees':
            return [
                'employee_list' => 'Employee List',
                'performance_report' => 'Performance Report',
                'job_completion' => 'Job Completion',
                'workload_report' => 'Workload Report',
            ];
        case 'salaries':
            return [
                'monthly_salary' => 'Monthly Salary',
                'salary_history' => 'Salary History',
                'employee_summary' => 'Employee Salary Summary',
            ];
        case 'inventory':
            return [
                'inventory_stock' => 'Inventory Stock',
                'low_stock' => 'Low Stock',
                'stock_movement' => 'Stock Movement',
            ];
        case 'suppliers':
            return [
                'supplier_list' => 'Supplier List',
                'purchase_history' => 'Purchase History',
                'supplier_performance' => 'Supplier Performance',
            ];
        default:
            return [];
    }
}

function getReportFilters(string $category): array
{
    $filters = [];
    switch ($category) {
        case 'customers':
            $filters['customer_name'] = getFilterValue('customer_name');
            $filters['phone'] = getFilterValue('phone');
            break;
        case 'bookings':
            $filters['booking_from'] = getFilterValue('booking_from');
            $filters['booking_to'] = getFilterValue('booking_to');
            $filters['booking_status'] = getFilterValue('booking_status');
            $filters['customer_name'] = getFilterValue('customer_name');
            break;
        case 'employees':
            $filters['employee_name'] = getFilterValue('employee_name');
            $filters['position'] = getFilterValue('position');
            $filters['date_from'] = getFilterValue('date_from');
            $filters['date_to'] = getFilterValue('date_to');
            break;
        case 'salaries':
            $filters['salary_employee'] = getFilterValue('salary_employee');
            $filters['salary_month'] = getFilterValue('salary_month');
            $filters['min_salary'] = getFilterValue('min_salary');
            $filters['max_salary'] = getFilterValue('max_salary');
            break;
        case 'inventory':
            $filters['part_name'] = getFilterValue('part_name');
            $filters['part_make'] = getFilterValue('part_make');
            $filters['part_supplier'] = getFilterValue('part_supplier');
            $filters['low_stock_threshold'] = getFilterValue('low_stock_threshold');
            break;
        case 'suppliers':
            $filters['supplier_name'] = getFilterValue('supplier_name');
            $filters['supplied_part'] = getFilterValue('supplied_part');
            break;
    }
    return $filters;
}

function getReportPageTitle(string $category): string
{
    switch ($category) {
        case 'customers': return 'Customer Reports';
        case 'bookings': return 'Booking Reports';
        case 'employees': return 'Employee Reports';
        case 'salaries': return 'Salary Reports';
        case 'inventory': return 'Inventory Reports';
        case 'suppliers': return 'Supplier Reports';
        default: return 'Reports';
    }
}

function getReportTitle(string $category, string $report): string
{
    $options = getReportOptions($category);
    return $options[$report] ?? 'Report';
}

function fetchReportData(mysqli $conn, string $category, string $report, array $filters): array
{
    switch ($category) {
        case 'customers':
            return fetchCustomerData($conn, $report, $filters);
        case 'bookings':
            return fetchBookingData($conn, $report, $filters);
        case 'employees':
            return fetchEmployeeData($conn, $report, $filters);
        case 'salaries':
            return fetchSalaryData($conn, $report, $filters);
        case 'inventory':
            return fetchInventoryData($conn, $report, $filters);
        case 'suppliers':
            return fetchSupplierData($conn, $report, $filters);
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Unknown report category.'];
    }
}

function fetchCustomerData(mysqli $conn, string $report, array $filters): array
{
    $conditions = [];
    $params = [];

    if ($filters['customer_name'] !== '') {
        $conditions[] = 'c.customer_name LIKE ?';
        $params[] = '%' . $filters['customer_name'] . '%';
    }
    if ($filters['phone'] !== '') {
        $conditions[] = 'c.phone LIKE ?';
        $params[] = '%' . $filters['phone'] . '%';
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'customer_list':
            $sql = "SELECT c.customer_id, c.customer_name, c.phone, c.vehicle_number, c.vehicle_type FROM customers c" . $where . " ORDER BY c.customer_name ASC";
            return ['columns' => ['ID', 'Name', 'Phone', 'Vehicle', 'Type'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'new_customers':
            $sql = "SELECT c.customer_id, c.customer_name, c.phone, c.vehicle_number, c.vehicle_type FROM customers c" . $where . " ORDER BY c.customer_id DESC LIMIT 50";
            return ['columns' => ['ID', 'Name', 'Phone', 'Vehicle', 'Type'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'customer_activity':
            $sql = "SELECT c.customer_id, c.customer_name, c.phone, COUNT(b.booking_id) AS bookings, MAX(b.booking_date) AS last_booking
                FROM customers c
                LEFT JOIN bookings b ON c.customer_id = b.customer_id" . $where . " GROUP BY c.customer_id ORDER BY bookings DESC";
            return ['columns' => ['ID', 'Name', 'Phone', 'Total Bookings', 'Last Booking'], 'rows' => executeQuery($conn, $sql, $params)];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid customer report selected.'];
    }
}

function fetchBookingData(mysqli $conn, string $report, array $filters): array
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
        $conditions[] = 'b.status LIKE ?';
        $params[] = '%' . $filters['booking_status'] . '%';
    }
    if ($filters['customer_name'] !== '') {
        $conditions[] = 'c.customer_name LIKE ?';
        $params[] = '%' . $filters['customer_name'] . '%';
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'all_bookings':
            $sql = "SELECT b.booking_id, c.customer_name, b.service_type, b.booking_date, b.booking_time, b.status FROM bookings b LEFT JOIN customers c ON b.customer_id = c.customer_id" . $where . " ORDER BY b.booking_date DESC, b.booking_time DESC";
            return ['columns' => ['ID', 'Customer', 'Service', 'Date', 'Time', 'Status'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'pending_bookings':
            $where = $where ? $where . ' AND b.status = "Pending"' : ' WHERE b.status = "Pending"';
            $sql = "SELECT b.booking_id, c.customer_name, b.service_type, b.booking_date, b.booking_time, b.status FROM bookings b LEFT JOIN customers c ON b.customer_id = c.customer_id" . $where . " ORDER BY b.booking_date DESC, b.booking_time DESC";
            return ['columns' => ['ID', 'Customer', 'Service', 'Date', 'Time', 'Status'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'confirmed_bookings':
            $where = $where ? $where . ' AND b.status = "Confirmed"' : ' WHERE b.status = "Confirmed"';
            $sql = "SELECT b.booking_id, c.customer_name, b.service_type, b.booking_date, b.booking_time, b.status FROM bookings b LEFT JOIN customers c ON b.customer_id = c.customer_id" . $where . " ORDER BY b.booking_date DESC, b.booking_time DESC";
            return ['columns' => ['ID', 'Customer', 'Service', 'Date', 'Time', 'Status'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'completed_bookings':
            $where = $where ? $where . ' AND b.status = "Completed"' : ' WHERE b.status = "Completed"';
            $sql = "SELECT b.booking_id, c.customer_name, b.service_type, b.booking_date, b.booking_time, b.status FROM bookings b LEFT JOIN customers c ON b.customer_id = c.customer_id" . $where . " ORDER BY b.booking_date DESC, b.booking_time DESC";
            return ['columns' => ['ID', 'Customer', 'Service', 'Date', 'Time', 'Status'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'booking_revenue':
            $sql = "SELECT DATE_FORMAT(b.booking_date, '%Y-%m') AS period, COUNT(*) AS bookings, 0 AS revenue
                FROM bookings b LEFT JOIN customers c ON b.customer_id = c.customer_id" . $where . " GROUP BY period ORDER BY period DESC LIMIT 12";
            return ['columns' => ['Month', 'Bookings', 'Revenue'], 'rows' => executeQuery($conn, $sql, $params), 'note' => 'Revenue values are not available in the current schema and are shown as placeholders.'];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid booking report selected.'];
    }
}

function fetchEmployeeData(mysqli $conn, string $report, array $filters): array
{
    $conditions = [];
    $params = [];

    if ($filters['employee_name'] !== '') {
        $conditions[] = 'e.employee_name LIKE ?';
        $params[] = '%' . $filters['employee_name'] . '%';
    }
    if ($filters['position'] !== '') {
        $conditions[] = 'e.position LIKE ?';
        $params[] = '%' . $filters['position'] . '%';
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'employee_list':
            $sql = "SELECT e.employee_id, e.employee_name, e.position, e.contact_no, e.salary_rate FROM employees e" . $where . " ORDER BY e.employee_name ASC";
            return ['columns' => ['ID', 'Name', 'Position', 'Contact', 'Salary Rate'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'performance_report':
            $sql = "SELECT e.employee_id, e.employee_name, e.position, COALESCE(SUM(s.amount),0) AS total_salary_paid, COUNT(s.salary_id) AS payments
                FROM employees e
                LEFT JOIN salaries s ON e.employee_id = s.employee_id" . $where . " GROUP BY e.employee_id ORDER BY total_salary_paid DESC";
            return ['columns' => ['ID', 'Name', 'Position', 'Total Salary Paid', 'Payments'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'job_completion':
            return ['columns' => [], 'rows' => [], 'message' => 'Job assignment data is not available in the current schema.'];
        case 'workload_report':
            return ['columns' => [], 'rows' => [], 'message' => 'Workload and job completion data are not available in the current schema.'];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid employee report selected.'];
    }
}

function fetchSalaryData(mysqli $conn, string $report, array $filters): array
{
    $conditions = [];
    $params = [];

    if ($filters['salary_employee'] !== '') {
        $conditions[] = 'e.employee_name LIKE ?';
        $params[] = '%' . $filters['salary_employee'] . '%';
    }
    if ($filters['salary_month'] !== '') {
        $conditions[] = 's.month = ?';
        $params[] = $filters['salary_month'];
    }
    if ($filters['min_salary'] !== '' && is_numeric($filters['min_salary'])) {
        $conditions[] = 's.amount >= ?';
        $params[] = $filters['min_salary'];
    }
    if ($filters['max_salary'] !== '' && is_numeric($filters['max_salary'])) {
        $conditions[] = 's.amount <= ?';
        $params[] = $filters['max_salary'];
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'monthly_salary':
            $sql = "SELECT s.month, COUNT(*) AS payments, SUM(s.amount) AS total_paid, AVG(s.amount) AS average_salary
                FROM salaries s
                LEFT JOIN employees e ON s.employee_id = e.employee_id" . $where . " GROUP BY s.month ORDER BY s.month DESC";
            return ['columns' => ['Month', 'Payments', 'Total Paid', 'Average Salary'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'salary_history':
            $sql = "SELECT s.salary_id, e.employee_name, e.salary_rate, s.month, s.amount, s.payment_date
                FROM salaries s
                LEFT JOIN employees e ON s.employee_id = e.employee_id" . $where . " ORDER BY s.payment_date DESC";
            return ['columns' => ['ID', 'Employee', 'Salary Rate', 'Month', 'Amount', 'Payment Date'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'employee_summary':
            $sql = "SELECT e.employee_id, e.employee_name, COUNT(s.salary_id) AS payments, SUM(s.amount) AS total_paid, AVG(s.amount) AS average_salary
                FROM employees e
                LEFT JOIN salaries s ON e.employee_id = s.employee_id" . $where . " GROUP BY e.employee_id ORDER BY total_paid DESC";
            return ['columns' => ['ID', 'Employee', 'Payments', 'Total Paid', 'Average Salary'], 'rows' => executeQuery($conn, $sql, $params)];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid salary report selected.'];
    }
}

function fetchInventoryData(mysqli $conn, string $report, array $filters): array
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
    if ($filters['low_stock_threshold'] !== '' && is_numeric($filters['low_stock_threshold'])) {
        $conditions[] = 'quantity <= ?';
        $params[] = $filters['low_stock_threshold'];
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'inventory_stock':
            $sql = "SELECT part_id, part_name, make, quantity, price, (quantity * price) AS inventory_value, supplier FROM spare_parts" . $where . " ORDER BY make ASC, part_name ASC";
            return ['columns' => ['ID', 'Part', 'Make', 'Quantity', 'Price', 'Inventory Value', 'Supplier'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'low_stock':
            $threshold = is_numeric($filters['low_stock_threshold']) ? $filters['low_stock_threshold'] : 5;
            if (strpos($where, ' WHERE ') === false) {
                $where = " WHERE quantity <= ?";
                $params[] = $threshold;
            } else {
                $where .= " AND quantity <= ?";
                $params[] = $threshold;
            }
            $sql = "SELECT part_id, part_name, make, quantity, price, (quantity * price) AS inventory_value, supplier FROM spare_parts" . $where . " ORDER BY quantity ASC, make ASC, part_name ASC";
            return ['columns' => ['ID', 'Part', 'Make', 'Quantity', 'Price', 'Inventory Value', 'Supplier'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'stock_movement':
            return ['columns' => [], 'rows' => [], 'message' => 'Stock movement details are not available in the current schema.'];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid inventory report selected.'];
    }
}

function fetchSupplierData(mysqli $conn, string $report, array $filters): array
{
    $conditions = [];
    $params = [];

    if ($filters['supplier_name'] !== '') {
        $conditions[] = 'supplier LIKE ?';
        $params[] = '%' . $filters['supplier_name'] . '%';
    }
    if ($filters['supplied_part'] !== '') {
        $conditions[] = 'part_name LIKE ?';
        $params[] = '%' . $filters['supplied_part'] . '%';
    }

    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    switch ($report) {
        case 'supplier_list':
            $sql = "SELECT supplier, COUNT(*) AS parts_supplied, SUM(quantity) AS total_stock FROM spare_parts" . $where . " GROUP BY supplier ORDER BY supplier ASC";
            return ['columns' => ['Supplier', 'Parts Supplied', 'Total Stock'], 'rows' => executeQuery($conn, $sql, $params)];
        case 'purchase_history':
            return ['columns' => [], 'rows' => [], 'message' => 'Purchase history is not available in the current schema.'];
        case 'supplier_performance':
            $sql = "SELECT supplier, COUNT(*) AS products, SUM(quantity) AS total_stock FROM spare_parts" . $where . " GROUP BY supplier ORDER BY total_stock DESC";
            return ['columns' => ['Supplier', 'Products', 'Total Stock'], 'rows' => executeQuery($conn, $sql, $params)];
        default:
            return ['columns' => [], 'rows' => [], 'message' => 'Invalid supplier report selected.'];
    }
}
