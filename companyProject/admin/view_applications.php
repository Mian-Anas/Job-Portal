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

// Get job search keyword
$job = trim($_GET["job"] ?? "");

// Build SQL query
$sql = "SELECT * FROM job_applications";
if ($job !== "") {
    $jobSafe = mysqli_real_escape_string($conn, $job);
    $sql .= " WHERE position_applied LIKE '%$jobSafe%'";
}
$sql .= " ORDER BY id DESC";

// Execute query
$res = mysqli_query($conn, $sql);

// Helper function to verify file existence safely
function file_ok(string $path): bool
{
    if ($path === "") return false;

    $path = ltrim($path, "/");
    $abs = realpath(__DIR__ . "/../" . $path);

    return $abs && file_exists($abs);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Applications</title>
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

<!-- Search form -->
<form method="GET" action="" style="max-width: 500px; margin: 20px auto 10px; display: block;">
  <fieldset style="padding: 24px; border: 1px solid var(--border-color); border-radius: 12px; background: #ffffff;">
    <legend>Search By Job</legend>
    <input type="text" name="job" placeholder="Enter Job Title" value="<?= htmlspecialchars($job) ?>" style="margin-bottom: 12px;">
    <input class="center-btn" type="submit" value="Search" style="width: 100%; margin: 0;">
  </fieldset>
</form>

<!-- Applications table -->
<table class="app-table">
  <thead>
    <tr>
      <th>#</th>
      <th>App ID</th>
      <th>Name</th>
      <th>Position</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Date</th>
      <th>Status</th>
      <th>Resume</th>
      <th>Photo</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($res && mysqli_num_rows($res) > 0): ?>
      <?php while ($r = mysqli_fetch_assoc($res)): ?>
        <?php
          // Get stored file paths
          $resumePath = $r["resume_path"] ?? "";
          $photoPath  = $r["photo_path"] ?? "";
          // Check if files exist
          $resumeOk = file_ok($resumePath);
          $photoOk  = file_ok($photoPath);
          // Escape candidate name
          $name = htmlspecialchars($r["candidate_name"] ?? "");
        ?>
        <tr>
          <td><?= (int)($r["id"] ?? 0) ?></td>
          <td><?= htmlspecialchars($r["application_id"] ?? "") ?></td>
          <td><?= $name ?></td>
          <td><?= htmlspecialchars($r["position_applied"] ?? "") ?></td>
          <td><?= htmlspecialchars($r["phone"] ?? "") ?></td>
          <td><?= htmlspecialchars($r["email"] ?? "") ?></td>
          <td><?= htmlspecialchars($r["application_date"] ?? "") ?></td>
          <td><?= htmlspecialchars($r["status"] ?? "") ?></td>
          <td>
            <?php if ($resumeOk): ?>
              <a href="<?= BASE_URL . "/" . ltrim($resumePath, "/") ?>" target="_blank">Download</a>
            <?php else: ?>
              <a href="#" class="no-file" data-msg="No resume found for <?= $name ?>. (missing file / old path)">Download</a>
            <?php endif; ?>
          </td>

          <td>
            <?php if ($photoOk): ?>
              <a href="<?= BASE_URL . "/" . ltrim($photoPath, "/") ?>" target="_blank">View</a>
            <?php else: ?>
              <a href="#" class="no-file" data-msg="No photo found for <?= $name ?>. (missing file / old path)">View</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="10">No applications found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<!-- Modal for missing file -->
<div id="modalNoFile" class="modal-backdrop">
  <div class="modal">
    <h3>Oops 😅</h3>
    <p class="modal-msg">File not attached.</p>
    <button class="btn-primary" data-close="modalNoFile">Close</button>
  </div>
</div>

<!-- Load JavaScript with cache buster -->
<script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= time() ?>"></script>
</body>
</html>
