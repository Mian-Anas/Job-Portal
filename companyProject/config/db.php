<?php
// Include base configuration file
require_once __DIR__ . '/config.php';

// Create MySQL database connection
$conn = mysqli_connect("localhost", "root", "", "job_application_db");
if (!$conn) {
    // Stop execution if connection fails
    die("Database connection failed");
}
// Set UTF-8 charset for proper encoding
mysqli_set_charset($conn, "utf8mb4");
