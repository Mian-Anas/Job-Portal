<?php
require 'db.php'; // db.php connects to job_application_db
$username = 'admin';
$password = 'admin123'; // change if you want a different admin password
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("UPDATE admin_users SET password_hash = ? WHERE username = ?");
$stmt->bind_param('ss', $hash, $username);
$stmt->execute();

echo "Admin password set for user 'admin'. Delete this file after running.";
?>