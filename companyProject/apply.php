<?php
// Start session for user/admin tracking
session_start();

// Include base configuration
require 'config/config.php';

// Check if admin is logged in
$isAdmin = isset($_SESSION['admin']);
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Apply</title>
  <!-- Load main stylesheet with cache buster -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
</head>

<body>

  <!-- Navigation bar -->
  <div class="navbar">
    <a href="<?= BASE_URL ?>/index.php">Home</a>
    <a href="<?= BASE_URL ?>/apply.php">Apply</a>

      <?php if ($isAdmin): ?>
      <!-- Admin navigation links -->
      <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
      <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
      <a href="<?= BASE_URL ?>/admin/logout.php">Logout</a>
      <?php else: ?>
      <!-- Public navigation links -->
      <a href="<?= BASE_URL ?>/admin/login.php">Admin Login</a>
      <a href="<?= BASE_URL ?>/admin/view_applications.php">View Applications</a>
      <?php endif; ?>
  </div>

  <!-- Application form -->
  <form id="applyForm" method="POST" action="<?= BASE_URL ?>/insert_application.php" enctype="multipart/form-data"
    novalidate>
    <fieldset>
      <legend>Job Application Form</legend>

      <div class="form-grid">

        <div class="fg-field">
          <label>Full Name *</label>
          <input type="text" name="candidate_name" placeholder="Full Name" pattern="[a-zA-Z\s]+"
            title="Name can only contain alphabets and spaces" required>
          <div class="invalid-feedback">Please enter your full name (letters and spaces only).</div>
        </div>

        <div class="fg-field">
          <label>Phone *</label>
          <input type="tel" inputmode="numeric" name="phone" placeholder="Phone" pattern="[0-9]+" title="Phone can only contain numbers"
            required>
          <div class="invalid-feedback">Please enter a valid phone number (only contain numbers).</div>
        </div>

        <div class="fg-field">
          <label>Alternate Phone *</label>
          <input type="tel" inputmode="numeric" name="alternate_phone" placeholder="Alternate Phone" pattern="[0-9]+"
            title="Alternate Phone can only contain numbers" required>
          <div class="invalid-feedback">Please enter a valid alternate phone number (only contain numbers).</div>
        </div>

        <div class="fg-field">
          <label>Email *</label>
          <input type="email" name="email" placeholder="Email" pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
            title="Please enter a valid Gmail address" required>
          <div class="invalid-feedback">Please enter a valid Gmail address (ending in @gmail.com).</div>
        </div>

        <div class="fg-field">
          <label>Birth Date *</label>
          <input type="date" name="date_of_birth" required>
          <div class="invalid-feedback">Please select your birth date.</div>
        </div>

        <div class="fg-field">
          <label>Gender *</label>
          <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other" selected>Other</option>
          </select>
          <div class="invalid-feedback">Please select a gender.</div>
        </div>

        <div class="fg-field">
          <label>Position Applied *</label>
          <select name="position_applied" required>
            <option value="">-- Select Position --</option>
            <option>Frontend Developer</option>
            <option>Backend Developer</option>
            <option>Full Stack Developer</option>
            <option>Mobile Developer</option>
            <option>UI/UX Designer</option>
            <option>QA Engineer</option>
            <option>DevOps Engineer</option>
            <option>Data Analyst</option>
            <option>Project Manager</option>
            <option>Product Manager</option>
            <option>HR Executive</option>
            <option>Content Writer</option>
            <option>Digital Marketer</option>
            <option>Sales Executive</option>
            <option>Intern - QA</option>
            <option>Other</option>
          </select>
          <div class="invalid-feedback">Please select a position.</div>
        </div>

        <div class="fg-field">
          <label>Experience (Years) *</label>
          <input type="text" name="experience_years" placeholder="e.g. 2.5" pattern="[0-9]+(\.[0-9]+)?"
            title="Experience must be a positive decimal or whole number" required>
          <div class="invalid-feedback">Experience must be a valid number (e.g. 2 or 2.5).</div>
        </div>

        <div class="fg-field">
          <label>Current City *</label>
          <select name="current_location" required>
            <option value="">-- Select City --</option>
            <option>Lahore</option>
            <option>Karachi</option>
            <option>Islamabad</option>
            <option>Rawalpindi</option>
            <option>Faisalabad</option>
            <option>Multan</option>
            <option>Peshawar</option>
            <option>Quetta</option>
            <option>Sialkot</option>
            <option>Gujranwala</option>
            <option>Hyderabad</option>
            <option>Bahawalpur</option>
            <option>Sukkur</option>
            <option>Abbottabad</option>
            <option>Dubai</option>
            <option>Abu Dhabi</option>
            <option>Sharjah</option>
            <option>Ajman</option>
            <option>Ras Al Khaimah</option>
            <option>Fujairah</option>
            <option>Remote</option>
            <option>Other</option>
          </select>
          <div class="invalid-feedback">Please select your current city.</div>
        </div>

        <div class="fg-field">
          <label>Preferred City *</label>
          <select name="preferred_location" required>
            <option value="">-- Select City --</option>
            <option>Lahore</option>
            <option>Karachi</option>
            <option>Islamabad</option>
            <option>Rawalpindi</option>
            <option>Faisalabad</option>
            <option>Multan</option>
            <option>Peshawar</option>
            <option>Quetta</option>
            <option>Sialkot</option>
            <option>Gujranwala</option>
            <option>Hyderabad</option>
            <option>Bahawalpur</option>
            <option>Sukkur</option>
            <option>Abbottabad</option>
            <option>Dubai</option>
            <option>Abu Dhabi</option>
            <option>Sharjah</option>
            <option>Ajman</option>
            <option>Ras Al Khaimah</option>
            <option>Fujairah</option>
            <option>Remote</option>
            <option>Other</option>
          </select>
          <div class="invalid-feedback">Please select your preferred city.</div>
        </div>

        <div class="fg-field">
          <label>Current CTC *</label>
          <input type="text" name="current_ctc" placeholder="e.g. 1.2 LPA" required>
          <div class="invalid-feedback">Please enter your current CTC (or 0 / N/A).</div>
        </div>

        <div class="fg-field">
          <label>Expected CTC *</label>
          <input type="text" name="expected_ctc" placeholder="e.g. 1.8 LPA" required>
          <div class="invalid-feedback">Please enter your expected CTC.</div>
        </div>

        <div class="fg-field">
          <label>Notice Period *</label>
          <input type="text" name="notice_period" placeholder="Immediate / 1 month / 2 months" required>
          <div class="invalid-feedback">Please enter your notice period.</div>
        </div>

        <div class="fg-field">
          <label>Current Company *</label>
          <input type="text" name="current_company" placeholder="Current Company (if any)" required>
          <div class="invalid-feedback">Please enter your current company (or N/A).</div>
        </div>

        <div class="fg-field">
          <label>Highest Qualification *</label>
          <input type="text" name="highest_qualification" placeholder="e.g. BSCS / MBA" required>
          <div class="invalid-feedback">Please enter your highest qualification.</div>
        </div>

        <div class="fg-field">
          <label>Year of Passing *</label>
          <input type="text" name="year_of_passing" placeholder="YYYY" pattern="\d{4}" title="Year must be 4 digits"
            required>
          <div class="invalid-feedback">Please enter a valid 4-digit year (e.g. 2023).</div>
        </div>

        <div class="fg-field span-2">
          <label>University / Institute *</label>
          <input type="text" name="university" placeholder="University / Institute" required>
          <div class="invalid-feedback">Please enter your university or institute.</div>
        </div>

        <div class="fg-field span-2">
          <label>Skills *</label>
          <textarea name="skills" placeholder="Skills (comma-separated)" required></textarea>
          <div class="invalid-feedback">Please list your skills.</div>
        </div>

        <div class="fg-field">
          <label>Upload Resume (PDF) *</label>
          <input type="file" name="resume" accept=".pdf" required>
          <div class="invalid-feedback">Please upload your resume (PDF only).</div>
        </div>

        <div class="fg-field">
          <label>Upload Photo (JPG/PNG) *</label>
          <input type="file" name="photo" accept="image/*" required>
          <div class="invalid-feedback">Please upload a valid profile photo (JPG/PNG only).</div>
        </div>

        <div class="fg-field span-2">
          <!-- Hidden admin override flag -->
          <input type="hidden" name="admin_override" id="admin_override" value="0">
          <input class="center-btn" type="submit" value="Submit Application">
        </div>

      </div>
    </fieldset>
  </form>

  <!-- Validation / error messages container -->
  <div id="message" class="message"></div>

  <!-- Admin apply warning modal -->
  <div id="modalAdminApply" class="modal-backdrop">
    <div class="modal">
      <h3>You're already an admin 😄</h3>
      <p class="modal-msg">No need to apply… you already have admin powers!</p>
      <button class="btn-secondary" onclick="window.location.href='<?= BASE_URL ?>/admin/dashboard.php'">Go
        Dashboard</button>
      <button class="btn-primary" data-close="modalAdminApply">Apply anyway</button>
    </div>
  </div>

  <!-- Admin superpowers modal -->
  <div id="modalSuper" class="modal-backdrop">
    <div class="modal">
      <h3>Admin Superpowers ⚡</h3>
      <p class="modal-msg">Some required/invalid fields are highlighted. Submit anyway?</p>
      <button class="btn-secondary" data-close="modalSuper">Cancel</button>
      <button class="btn-primary" id="btnSuperGo">Submit Anyway</button>
    </div>
  </div>

  <!-- Load application JavaScript with cache buster -->
  <script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= time() ?>"></script>
  <script>
    // Pass admin status to JavaScript
    const isAdmin = <?= $isAdmin ? 'true' : 'false' ?>;

    if (isAdmin) {
      showModal("modalAdminApply");
    }

    const form = document.getElementById("applyForm");

    form.addEventListener("submit", function (e) {
      // Validate form before submit
      const result = validateForm(form);

      if (result.ok) return; // all good

      // scroll/focus first invalid
      if (result.firstBad) {
        result.firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        result.firstBad.focus({ preventScroll: true });
      }

      if (!isAdmin) {
        // normal user: block submit + message
        e.preventDefault();
        document.getElementById("message").innerHTML =
          `<div class="error-box">❌ Please fill all required fields highlighted in red (and fix invalid inputs).</div>`;
        return;
      }

      // admin: Just For Fun override flow
      e.preventDefault();
      showModal("modalSuper");

      document.getElementById("btnSuperGo").onclick = () => {
        document.getElementById("admin_override").value = "1";

        // clear highlights when overriding
        document.querySelectorAll(".is-invalid").forEach(el => el.classList.remove("is-invalid"));

        hideModal("modalSuper");
        form.submit();
      };
    });
  </script>

</body>

</html>