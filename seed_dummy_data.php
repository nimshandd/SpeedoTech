<?php
require_once __DIR__ . '/config/db.php';

function tableCount($conn, string $table): int
{
    $result = mysqli_query($conn, "SELECT COUNT(*) AS count FROM `$table`");
    if (!$result) {
        return 0;
    }
    $row = mysqli_fetch_assoc($result);
    return (int) ($row['count'] ?? 0);
}

function insertRows(mysqli $conn, string $sql, array $paramsList): int
{
    $inserted = 0;
    foreach ($paramsList as $params) {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            continue;
        }
        $types = str_repeat('s', count($params));
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        if (mysqli_stmt_execute($stmt)) {
            $inserted++;
        }
        mysqli_stmt_close($stmt);
    }
    return $inserted;
}

$tables = [
    'customers',
    'employees',
    'spare_parts',
    'bookings',
    'salaries',
];

$counts = [];
foreach ($tables as $table) {
    $counts[$table] = tableCount($conn, $table);
}

echo "Current row counts:\n";
foreach ($counts as $table => $count) {
    echo " - $table: $count\n";
}

echo "\nInserting dummy rows only into empty tables...\n";

$inserted = 0;

if ($counts['customers'] === 0) {
    $sql = 'INSERT INTO customers (customer_name, phone, vehicle_number, vehicle_type) VALUES (?, ?, ?, ?)';
    $inserted += insertRows($conn, $sql, [
        ['John Doe', '555-0123', 'AB-1234', 'Sedan'],
        ['Jane Smith', '555-0456', 'XY-9876', 'SUV'],
        ['Carlos Vega', '555-0789', 'RT-2468', 'Truck'],
    ]);
}

if ($counts['employees'] === 0) {
    $employeeData = [
        ['Alice Johnson', 'alice', 'Technician', '555-1001', '18.50'],
        ['Bob Williams', 'bob', 'Manager', '555-1002', '22.00'],
        ['Nina Patel', 'nina', 'Service Advisor', '555-1003', '20.00'],
    ];
    foreach ($employeeData as [$name, $username, $position, $contact, $rate]) {
        $password = password_hash('employee123', PASSWORD_DEFAULT);
        $userStmt = mysqli_prepare($conn, "INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, 'EMPLOYEE')");
        mysqli_stmt_bind_param($userStmt, 'sss', $name, $username, $password);
        if (!mysqli_stmt_execute($userStmt)) {
            continue;
        }
        $userId = mysqli_insert_id($conn);
        $employeeStmt = mysqli_prepare($conn, 'INSERT INTO employees (user_id, employee_name, position, contact_no, salary_rate) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($employeeStmt, 'isssd', $userId, $name, $position, $contact, $rate);
        if (mysqli_stmt_execute($employeeStmt)) {
            $inserted++;
        }
    }
}

if ($counts['spare_parts'] === 0) {
    $sql = 'INSERT INTO spare_parts (part_name, make, quantity, price, supplier) VALUES (?, ?, ?, ?, ?)';
    $inserted += insertRows($conn, $sql, [
        ['Brake Pad', 'Toyota', '42', '35.00', 'Speedy Supplies'],
        ['Oil Filter', 'Honda', '85', '12.00', 'Auto Parts Co'],
        ['Battery', 'Universal', '23', '95.00', 'PowerParts'],
    ]);
}

$customerIds = [];
$result = mysqli_query($conn, 'SELECT customer_id FROM customers LIMIT 3');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $customerIds[] = $row['customer_id'];
    }
}

$employeeIds = [];
$result = mysqli_query($conn, 'SELECT employee_id FROM employees LIMIT 3');
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $employeeIds[] = $row['employee_id'];
    }
}

if ($counts['bookings'] === 0 && count($customerIds) > 0) {
    $sql = 'INSERT INTO bookings (customer_id, service_type, booking_date, booking_time, status) VALUES (?, ?, ?, ?, ?)';
    $entryData = [];
    foreach ($customerIds as $index => $customerId) {
        $entryData[] = [
            (string) $customerId,
            $index === 0 ? 'Oil Change' : ($index === 1 ? 'Brake Repair' : 'Battery Replacement'),
            date('Y-m-d', strtotime("-" . ($index * 5 + 2) . " days")),
            sprintf('%02d:00:00', 9 + $index),
            $index === 2 ? 'Completed' : 'Confirmed',
        ];
    }
    $inserted += insertRows($conn, $sql, $entryData);
}

if ($counts['salaries'] === 0 && count($employeeIds) > 0) {
    $sql = 'INSERT INTO salaries (employee_id, month, amount, payment_date) VALUES (?, ?, ?, ?)';
    $entryData = [];
    foreach ($employeeIds as $index => $employeeId) {
        $entryData[] = [
            (string) $employeeId,
            date('Y-m', strtotime("-" . ($index + 1) . " month")),
            (string) (1800 + $index * 150),
            date('Y-m-d', strtotime("-" . ($index * 10 + 7) . " days")),
        ];
    }
    $inserted += insertRows($conn, $sql, $entryData);
}

echo "Dummy insert completed: $inserted rows added.\n";

$countsAfter = [];
foreach ($tables as $table) {
    $countsAfter[$table] = tableCount($conn, $table);
}

echo "\nUpdated row counts:\n";
foreach ($countsAfter as $table => $count) {
    echo " - $table: $count\n";
}

mysqli_close($conn);
