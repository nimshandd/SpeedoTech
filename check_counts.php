<?php
require_once __DIR__ . '/config/db.php';
$tables = ['customers','employees','spare_parts','bookings','salaries'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS c FROM $table");
    $row = mysqli_fetch_assoc($result);
    echo "$table = " . ($row['c'] ?? 0) . "\n";
}
mysqli_close($conn);
