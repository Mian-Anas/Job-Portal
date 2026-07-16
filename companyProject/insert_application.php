<?php
// Start session to track admin login
session_start();

// Include configuration and database connection
require "config/config.php";
require "config/db.php";

// Function to redirect back with error message
function redirectErr(string $msg): void
{
    header("Location: " . BASE_URL . "/apply.php?error=" . urlencode($msg));
    exit();
}

// Check if admin is logged in
$isAdmin = isset($_SESSION["admin"]);

// Allow admin to override validation
$adminOverride = $isAdmin && (($_POST["admin_override"] ?? "0") === "1");

// Collect candidate personal information
$name            = trim($_POST["candidate_name"] ?? "");
$email           = trim($_POST["email"] ?? "");
$phone           = trim($_POST["phone"] ?? "");
$altPhone        = trim($_POST["alternate_phone"] ?? "");
$dob             = $_POST["date_of_birth"] ?? null;

// Collect job related information
$position        = trim($_POST["position_applied"] ?? "");
$currentCity     = trim($_POST["current_location"] ?? "");
$preferredCity   = trim($_POST["preferred_location"] ?? "");

// Collect salary and company details
$currentCtc      = trim($_POST["current_ctc"] ?? "");
$expectedCtc     = trim($_POST["expected_ctc"] ?? "");
$noticePeriod    = trim($_POST["notice_period"] ?? "");
$currentCompany  = trim($_POST["current_company"] ?? "");

// Collect education and skills
$qualification   = trim($_POST["highest_qualification"] ?? "");
$passingYear     = trim($_POST["year_of_passing"] ?? "");
$university      = trim($_POST["university"] ?? "");
$skills          = trim($_POST["skills"] ?? "");

if (!$adminOverride) {
    // 1. Required fields presence check
    $required = [
        "candidate_name" => $name,
        "email" => $email,
        "phone" => $phone,
        "alternate_phone" => $altPhone,
        "date_of_birth" => $dob,
        "gender" => trim($_POST["gender"] ?? ""),
        "position_applied" => $position,
        "experience_years" => trim($_POST["experience_years"] ?? ""),
        "current_location" => $currentCity,
        "preferred_location" => $preferredCity,
        "current_ctc" => $currentCtc,
        "expected_ctc" => $expectedCtc,
        "notice_period" => $noticePeriod,
        "current_company" => $currentCompany,
        "highest_qualification" => $qualification,
        "year_of_passing" => $passingYear,
        "university" => $university,
        "skills" => $skills
    ];
    foreach ($required as $field => $val) {
        if ($val === "" || $val === null) {
            redirectErr("Please fill all required fields (" . ucwords(str_replace('_', ' ', $field)) . " is missing).");
        }
    }

    // 2. Full Name validation (letters and spaces only)
    if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        redirectErr("Name can only contain letters and spaces.");
    }

    // 3. Email validation (Gmail only)
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email)) {
        redirectErr("Please enter a valid Gmail address (e.g. name@gmail.com).");
    }

    // 4. Phone validation (numbers only)
    if (!preg_match('/^\d+$/', $phone)) {
        redirectErr("Phone number must contain numbers only.");
    }

    // 5. Alternate Phone validation (numbers only)
    if (!preg_match('/^\d+$/', $altPhone)) {
        redirectErr("Alternate phone number must contain numbers only.");
    }

    // 6. Experience validation (must be valid number/decimal)
    if (!preg_match('/^[0-9]+(\.[0-9]+)?$/', $required["experience_years"])) {
        redirectErr("Experience must be a valid number (e.g. 2 or 2.5).");
    }

    // 7. Year of passing validation (must be 4 digits)
    if (!preg_match('/^\d{4}$/', $passingYear)) {
        redirectErr("Year of passing must be a valid 4-digit year (e.g. 2023).");
    }

    // 8. File presence checks
    if (empty($_FILES["resume"]["name"])) {
        redirectErr("Please upload your resume (PDF).");
    }
    if (empty($_FILES["photo"]["name"])) {
        redirectErr("Please upload your photo (JPG/PNG).");
    }
}

// Generate unique application ID
$applicationId = "APP-" . str_pad((string)rand(1, 9999), 4, "0", STR_PAD_LEFT);

// Initialize file paths
$resumePath = "";
$photoPath  = "";

// Handle resume upload
if (!empty($_FILES["resume"]["name"])) {
    $ext = strtolower(pathinfo($_FILES["resume"]["name"], PATHINFO_EXTENSION));
    if ($ext !== "pdf") redirectErr("Resume must be PDF.");

    $resumePath = "uploads/resumes/" . uniqid("res_") . ".pdf";
    if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $resumePath)) {
        redirectErr("Resume upload failed.");
    }
}
// Handle photo upload
if (!empty($_FILES["photo"]["name"])) {
    $ext = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png"], true)) redirectErr("Photo must be JPG/PNG.");

    $photoPath = "uploads/photos/" . uniqid("photo_") . "." . $ext;
    if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath)) {
        redirectErr("Photo upload failed.");
    }
}

// SQL query to insert application record
$sql = "INSERT INTO job_applications
(application_id, candidate_name, email, phone, alternate_phone, date_of_birth,
 current_location, preferred_location, position_applied, current_ctc, expected_ctc,
 notice_period, current_company, highest_qualification, year_of_passing, university,
 skills, resume_path, photo_path, status, application_date)
VALUES
(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'new', CURDATE())";

// Prepare SQL statement
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) redirectErr("DB error: prepare failed.");

// Bind values to SQL query
mysqli_stmt_bind_param(
    $stmt,
    "sssssssssssssssssss",
    $applicationId,
    $name,
    $email,
    $phone,
    $altPhone,
    $dob,
    $currentCity,
    $preferredCity,
    $position,
    $currentCtc,
    $expectedCtc,
    $noticePeriod,
    $currentCompany,
    $qualification,
    $passingYear,
    $university,
    $skills,
    $resumePath,
    $photoPath
);

// Execute insert query
if (!mysqli_stmt_execute($stmt)) {
    redirectErr("DB insert failed.");
}

// Redirect to success page with application ID
header("Location: " . BASE_URL . "/apply.php?success=1&app_id=" . urlencode($applicationId));
exit();
