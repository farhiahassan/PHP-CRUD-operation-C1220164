<?php
$conn = new mysqli("localhost", "root", "", "customerdb");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>

