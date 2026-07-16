<?php
// Start the session for login handling
session_start();

// Include configuration file
require "config/config.php";

// Check if admin session exists
$isAdmin = isset($_SESSION["admin"]);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Home</title>
  <!-- Main stylesheet with cache buster -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<!-- Navigation bar -->
<div class="navbar">
  <a href="<?= BASE_URL ?>/index.php">Home</a>
  <a href="<?= BASE_URL ?>/apply.php">Apply</a>

  <?php if ($isAdmin): ?>
    <!-- Links visible only for admin -->
    <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
    <a href="<?= BASE_URL ?>/admin/logout.php">Logout</a>
  <?php else: ?>
    <!-- Links visible for non-admin users -->
    <a href="<?= BASE_URL ?>/admin/login.php">Admin Login</a>
    <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
  <?php endif; ?>
</div>

<!-- Hero section -->
<div class="hero">
  <div class="hero-inner">
    <h1 class="hero-title">
      Job Applications Open<span class="hero-exclaim">!</span>
    </h1>
    <p class="hero-sub">
      Small-medium company recruitment cell — apply for multiple roles and track applications in the admin panel.
    </p>

    <!-- Call to action button -->
    <a class="cta" href="<?= BASE_URL ?>/apply.php">Apply Now</a>
  </div>
</div>

<!-- Footer section -->
<footer class="site-footer">
  © 2026 Job Portal. All rights reserved.
</footer>

</body>
</html>
