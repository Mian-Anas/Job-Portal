<?php
// Start session to access current admin session
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Include configuration for BASE_URL
require "../config/config.php";

// Redirect user back to home page after logout
header("Location: " . BASE_URL . "/index.php");
exit();
?>
