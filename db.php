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

// Optional: PDO connection for scripts expecting $pdo (e.g., dashboard.php)
try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdoOptions = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, $username, $password, $pdoOptions);
} catch (Throwable $e) {
    // Fall back gracefully; some pages only use $conn
    // You can log $e->getMessage() in a real app
}
?>
