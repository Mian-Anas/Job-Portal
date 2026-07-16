<?php
// Start session for admin authentication
session_start();

// Include configuration and database connection
require "../config/config.php";
require "../config/db.php";

// Redirect to login if admin is not logged in
if (!isset($_SESSION["admin"])) {
    header("Location: " . BASE_URL . "/admin/login.php");
    exit();
}

// Initialize counters
$total = 0;
$newCount = 0;

// Fetch total applications count
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM job_applications");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $total = (int)($row["total"] ?? 0);
}

// Fetch new applications count
$res = mysqli_query($conn, "SELECT COUNT(*) AS new_count FROM job_applications WHERE status='new'");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $newCount = (int)($row["new_count"] ?? 0);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <!-- Load main stylesheet with cache buster -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<!-- Navigation bar -->
<div class="navbar">
  <a href="<?= BASE_URL ?>/index.php">Home</a>
  <a href="<?= BASE_URL ?>/apply.php">Apply</a>
  <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
  <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
  <a href="<?= BASE_URL ?>/admin/logout.php">Logout</a>
</div>

<!-- Dashboard content form -->
<form style="max-width: 800px; margin: 40px auto; display: block;">
  <fieldset style="padding: 32px; border: 1px solid var(--border-color); border-radius: 16px; background: #ffffff;">
    <legend>Admin Dashboard</legend>

    <!-- Display logged-in admin name -->
    <h2 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 24px;">Welcome back, <?= htmlspecialchars($_SESSION["admin"]) ?> 👋</h2>

    <!-- Show statistics in nice cards -->
    <div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
      <div style="flex: 1; min-width: 200px; padding: 20px; background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; text-align: left;">
        <span style="font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Total Applications</span>
        <h3 style="font-size: 32px; font-weight: 800; color: var(--primary); margin-top: 8px;"><?= $total ?></h3>
      </div>
      <div style="flex: 1; min-width: 200px; padding: 20px; background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; text-align: left;">
        <span style="font-size: 13px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">New Applications</span>
        <h3 style="font-size: 32px; font-weight: 800; color: var(--success); margin-top: 8px;"><?= $newCount ?></h3>
      </div>
    </div>

    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
      <!-- Link to view applications -->
      <a
        href="<?= BASE_URL ?>/admin/view_applications.php"
        class="center-btn"
        style="display:inline-flex; text-decoration:none; margin: 0;"
      >
        View / Search Applications
      </a>
      <!-- Logout button -->
      <a
        href="<?= BASE_URL ?>/admin/logout.php"
        class="center-btn"
        style="display:inline-flex; text-decoration:none; background:#ef4444; margin: 0; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);"
      >
        Logout
      </a>
    </div>

  </fieldset>
</form>

</body>
</html>
