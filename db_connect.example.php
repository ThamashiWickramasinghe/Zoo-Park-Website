<?php
$conn = new mysqli(
    "localhost",
    "YOUR_DATABASE_USERNAME",
    "YOUR_DATABASE_PASSWORD",
    "zoo_parc"
);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>