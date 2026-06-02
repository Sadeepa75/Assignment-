<?php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'Shaleena@2004');
define('DB_NAME', 'campus_management');
define('DB_PORT', 3306);

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Create database connection
$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME,
    DB_PORT
);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

?>