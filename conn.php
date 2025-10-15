<?php

$host = 'localhost';   // Host name
$db   = 'bank';        // Database name
$user = 'root';        // MySQL username
$pass = '';            // MySQL password
$charset = 'utf8mb4';  // Character set

$dsn = "mysql:host=$host;dbname=$db;charset=$charset"; // DSN string

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Connected successfully"; // Optional: enable during development
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
