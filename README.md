# Job Portal System

A responsive, secure, and modern PHP & MySQL web application designed for recruitment cells in small-to-medium enterprises. The system allows candidates to apply for job positions by uploading resumes (PDF) and photos (JPG/PNG), while providing administrators with a dashboard to track, search, filter, and progress candidates through hiring stages.

---

## 🚀 Features

### 📋 Candidate Application Interface
- **Comprehensive Form**: Collects contact information, qualification details, professional experience, CTC data, preferred locations, and skills.
- **File Uploads**: Handles secure uploads of Resume PDFs and Candidate Photos.
- **Robust Validations**: Enforces client-side validation and server-side validation rules (e.g. Gmail-only addresses, numeric-only phone numbers, four-digit passing year, file format verification).
- **Admin Overrides**: Allows logged-in admins to bypass form constraints when adding applications manually.

### 🛡️ Admin Dashboard & Portal
- **Visual Analytics**: Interactive dashboard showing total applications count and count of new, unprocessed profiles.
- **Candidate Processing**: Review all submitted details, view uploaded resumes/photos, and filter by status or search by candidate name.
- **Application Workflow**: Manage hiring pipelines by promoting applications through statuses (`new`, `screened`, `rejected`, `shortlisted`, `interview`, `hired`), logging interviewer details, schedule dates, and administrative remarks.
- **Secure Authentication**: Session-based admin login with custom bcrypt hashed passwords.

---

## 📁 Directory Structure

```text
Job Portal/
├── .gitignore                   # Excludes uploaded assets, cache, and OS files
├── README.md                    # Project documentation (this file)
└── companyProject/              # Main web project folder
    ├── admin/                   # Administrative files
    │   ├── dashboard.php        # Admin landing page with statistics
    │   ├── login.php            # Admin authentication form
    │   ├── login_process.php    # Handles login verification
    │   ├── logout.php           # Ends session and redirects
    │   └── view_applications.php# Detailed list, search, and edit forms
    ├── assets/                  # CSS styles and JavaScript logic
    │   ├── css/
    │   │   └── style.css        # Custom CSS rules and variables
    │   └── js/
    │       └── app.js           # Client-side validation scripts
    ├── config/                  # Core configurations
    │   ├── config.php           # Base URL and path constant setup
    │   ├── db.php               # Database connection script
    │   └── setup_admin.php      # Utility script to initialize admin credentials
    ├── uploads/                 # Storage for candidate documents (ignored in Git)
    │   ├── photos/              # Uploaded profile photos
    │   └── resumes/             # Uploaded PDF resumes
    ├── apply.php                # Candidate-facing job application page
    ├── index.php                # Public homepage and navigation
    ├── insert_application.php   # Processes and validates candidate uploads/inserts
    └── Create Database.docx     # Reference document containing database schema
```

---

## ⚙️ Installation & Setup

### Prerequisites
- **Web Server**: Apache or Nginx (e.g., XAMPP, WAMP, or Local by Flywheel)
- **PHP**: Version 7.4 or higher
- **Database**: MySQL/MariaDB

### Step 1: Clone or Place the Project
Clone or move the project folder (specifically the `companyProject` subdirectory) into your web server's document root (e.g., `htdocs` for XAMPP or `www` for WAMP).

### Step 2: Set Up the Database
1. Open your database administration tool (e.g. **phpMyAdmin**).
2. Go to the **SQL** tab.
3. Paste and execute the following SQL script to create the database and tables:

```sql
-- Create database
CREATE DATABASE IF NOT EXISTS job_application_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE job_application_db;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  fullname VARCHAR(100),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Job applications table
CREATE TABLE IF NOT EXISTS job_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_id VARCHAR(50) UNIQUE,
  candidate_name VARCHAR(200) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(50) NOT NULL,
  alternate_phone VARCHAR(50),
  date_of_birth DATE,
  gender ENUM('Male','Female','Other') DEFAULT 'Other',
  current_location VARCHAR(150),
  preferred_location VARCHAR(150),
  position_applied VARCHAR(100),
  experience_years DECIMAL(3,1),
  current_ctc VARCHAR(50),
  expected_ctc VARCHAR(50),
  notice_period VARCHAR(50),
  current_company VARCHAR(150),
  highest_qualification VARCHAR(150),
  year_of_passing YEAR,
  university VARCHAR(200),
  skills TEXT,
  resume_path VARCHAR(255),
  photo_path VARCHAR(255),
  application_date DATE DEFAULT (CURRENT_DATE),
  interview_round INT DEFAULT 0,
  interview_date DATE,
  interviewer_name VARCHAR(150),
  status ENUM('new','screened','rejected','shortlisted','interview','hired') DEFAULT 'new',
  remarks TEXT
);

-- Insert a default placeholder admin account
INSERT INTO admin_users (username, password_hash, fullname)
VALUES ('admin', '$2y$10$replace_this_with_real_hash_using_setup_script', 'Project Admin');
```

### Step 3: Configure Database Credentials
Open `companyProject/config/db.php` and verify or edit your database credentials:
```php
$conn = mysqli_connect("localhost", "root", "", "job_application_db");
```
*Change `"localhost"`, `"root"`, and `""` to match your local database host, username, and password if they differ.*

### Step 4: Seed the Admin Account
1. Open your browser and navigate to the admin setup file (e.g., `http://localhost/Job%20Portal/companyProject/config/setup_admin.php`).
2. This script automatically computes a secure BCrypt hash for the default password `admin123` and updates the `admin` user database record.
3. You should see a confirmation message: `"Admin password set for user 'admin'. Delete this file after running."`
4. ⚠️ **Security Warning**: Delete the `companyProject/config/setup_admin.php` file from your server immediately to prevent unauthorized access.

### Step 5: Test the Portal
- **Candidate Submission**: Visit `http://localhost/Job%20Portal/companyProject/apply.php` to fill and submit a mock application form. Check that validation catches incorrect inputs.
- **Admin Verification**: Go to `http://localhost/Job%20Portal/companyProject/admin/login.php`. Log in with:
  - **Username**: `admin`
  - **Password**: `admin123`
- Confirm that the candidate profile appears in the dashboard under **View Applications** and can be updated successfully.
