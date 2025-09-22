<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "credi_flow";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure UTF-8 for consistent encoding
$conn->set_charset("utf8mb4");
?>
