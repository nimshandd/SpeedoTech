<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "speedotech_db"
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>