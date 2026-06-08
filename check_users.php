<?php
require_once __DIR__ . '/config/db.php';

$result = mysqli_query($conn, 'SELECT user_id, username, role FROM users LIMIT 10');
if (!$result) {
    echo "ERROR: " . mysqli_error($conn) . "\n";
    exit;
}

if (mysqli_num_rows($result) === 0) {
    echo "No users found in database\n";
} else {
    echo "Users in database:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "  ID: {$row['user_id']}, Username: {$row['username']}, Role: {$row['role']}\n";
    }
}
