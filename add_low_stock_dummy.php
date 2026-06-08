<?php
require_once __DIR__ . '/config/db.php';
$sql = "INSERT INTO spare_parts (part_name, make, quantity, price, supplier) VALUES ('Headlight Bulb', 'Universal', 2, 15.00, 'Speedy Supplies')";
if (mysqli_query($conn, $sql)) {
    echo "Inserted low-stock spare part.\n";
} else {
    echo "Insert failed: " . mysqli_error($conn) . "\n";
}
mysqli_close($conn);
