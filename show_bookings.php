<?php
require_once __DIR__ . '/config/db.php';
$result = mysqli_query($conn, 'SELECT * FROM bookings');
while ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row) . "\n";
}
mysqli_close($conn);
