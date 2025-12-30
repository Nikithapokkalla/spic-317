<?php
$conn = new mysqli("localhost", "root", "", "cytosense", 3307);

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
?>
