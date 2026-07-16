<?php
// Start session for admin login status
session_start();

// Include configuration file
require "../config/config.php";
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <!-- Load main stylesheet with cache buster -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<!-- Navigation bar -->
<div class="navbar">
  <a href="<?= BASE_URL ?>/index.php">Home</a>
  <a href="<?= BASE_URL ?>/apply.php">Apply</a>

  <?php if (isset($_SESSION["admin"])): ?>
    <!-- Links for logged-in admin -->
    <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
    <a href="<?= BASE_URL ?>/admin/logout.php">Logout</a>
  <?php else: ?>
    <!-- Links for public users -->
    <a href="<?= BASE_URL ?>/admin/login.php">Admin Login</a>
    <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
  <?php endif; ?>
</div>

<!-- Admin login form -->
<?php if ($error): ?>
  <div class="message" style="max-width: 380px; margin: 30px auto 0;">
    <div class="error-box">
      ❌ <?= htmlspecialchars($error) ?>
    </div>
  </div>
<?php endif; ?>
<form action="<?= BASE_URL ?>/admin/login_process.php" method="POST" style="max-width: 380px; margin: 20px auto 40px; display: block;">
  <fieldset style="padding: 28px; border: 1px solid var(--border-color); border-radius: 12px; background: #ffffff;">
    <legend>Admin Login</legend>

    <!-- Username input -->
    <label style="display:block; text-align:left; font-size:13px; font-weight:600; margin-bottom:4px; color:#334155;">Username</label>
    <input type="text" name="username" placeholder="Username" required>

    <!-- Password input -->
    <label style="display:block; text-align:left; font-size:13px; font-weight:600; margin-bottom:4px; color:#334155;">Password</label>
    <input type="password" name="password" placeholder="Password" required>

    <!-- Submit button -->
    <input type="submit" class="center-btn" value="Login" style="width:100%; margin-top:8px;">
  </fieldset>
</form>

</body>
</html>
