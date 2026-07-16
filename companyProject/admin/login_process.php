<?php
// Start session to store admin login
session_start();

// Include configuration and database connection
require "../config/config.php";
require "../config/db.php";

// Helper function to redirect back with error
function backWithError(string $msg): void
{
    header("Location: " . BASE_URL . "/admin/login.php?error=" . urlencode($msg));
    exit();
}

// Get submitted username and password
$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

// Validate empty fields
if ($username === "" || $password === "") {
    backWithError("Please enter username and password.");
}

// Prepare SQL to fetch admin user
$stmt = mysqli_prepare($conn, "SELECT * FROM admin_users WHERE username = ?");
if (!$stmt) {
    backWithError("Something went wrong. Try again.");
}

// Bind and execute query
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

// Fetch result
$result = mysqli_stmt_get_result($stmt);
if (!$result || mysqli_num_rows($result) !== 1) {
    backWithError("Invalid username or password.");
}

// Get admin row
$admin = mysqli_fetch_assoc($result);

// Verify hashed password first
$hash = $admin["password_hash"] ?? "";
if ($hash !== "" && password_verify($password, $hash)) {
    $_SESSION["admin"] = $admin["username"];
    header("Location: " . BASE_URL . "/admin/dashboard.php");
    exit();
}
// Fallback: verify plain password (legacy support)
$plain = $admin["password"] ?? "";
if ($plain !== "" && hash_equals($plain, $password)) {
    $_SESSION["admin"] = $admin["username"];
    header("Location: " . BASE_URL . "/admin/dashboard.php");
    exit();
}
// If both checks fail, redirect with error
backWithError("Invalid username or password.");
