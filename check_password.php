<?php
require_once __DIR__ . '/config/db.php';

$result = mysqli_query($conn, 'SELECT username, password FROM users WHERE user_id = 1');
if (!$result) {
    echo "ERROR: " . mysqli_error($conn) . "\n";
    exit;
}

$row = mysqli_fetch_assoc($result);
echo "Username: {$row['username']}\n";
echo "Password (stored): {$row['password']}\n";
echo "Password length: " . strlen($row['password']) . "\n";

// Check if it looks like a hash (bcrypt starts with $2)
if (strpos($row['password'], '$2') === 0) {
    echo "Password appears to be bcrypt hashed\n";
} else {
    echo "Password appears to be plain text\n";
    echo "Try logging in with username 'admin' and password '{$row['password']}'\n";
}
