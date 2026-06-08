<?php
$c = mysqli_connect('localhost','root','','speedotech_db');
if (!$c) {
    die('conn failed: '.mysqli_connect_error());
}
$tables = ['customers','bookings','employees','salaries','spare_parts'];
foreach ($tables as $t) {
    echo "TABLE=$t\n";
    $r = mysqli_query($c, "SHOW COLUMNS FROM $t");
    while ($row = mysqli_fetch_assoc($r)) {
        echo $row['Field'].':'.$row['Type']."\n";
    }
    echo "\n";
}
