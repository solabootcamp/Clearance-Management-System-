# Wachemo University Clearance Management System

**A Web-Based Student Clearance Management System for Wachemo University (WCU)**

The Wachemo University Clearance Management System is a PHP/MySQL web application designed to digitize and simplify the university's student clearance process.

The system provides an online platform for students, clearance officers, the Registrar, and administrators to manage clearance requests, review approvals, track progress, manage student accounts, and generate reports.

It implements the core requirements of the Wachemo University Online Clearance project, including student authentication, office clearance workflows, material management, notifications, audit logs, and final clearance approval.

---

## 1. Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8+ | Backend development |
| MySQL / MariaDB | Database management |
| Apache | Web server |
| HTML5 | Page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side interactivity |
| XAMPP | Local development environment |

**Dependencies:** No PHP framework or Composer dependency is required.

---

## 2. Main System Features

### Student Management
- Student authentication and account management.
- Student self-registration and application submission.
- Registrar approval of new student applications.
- Student profile and password management.
- Academic information management.

### Online Clearance Management
- Online student clearance requests.
- Automatic creation of required office clearance items.
- Office-specific clearance reviews.
- Approval and rejection with remarks.
- Clearance progress and status tracking.
- Rejected clearance resubmission.

### Office Management
- Officer account management.
- Office-specific clearance responsibilities.
- Independent approval and rejection decisions.
- Re-review of previously rejected clearance items.
- Clearance decision history.

### Registrar Management
- Registrar Office clearance review.
- Independent Registrar Office approval or rejection.
- Final clearance approval and rejection.
- Free/Clear actions.
- Monitoring of student clearance progress.

### Material Management
- Material registration and management.
- Material lending and return tracking.

### Notifications and Monitoring
- Student clearance notifications.
- Office delay reminders.
- Registrar delay alerts.
- Clearance status updates.
- Audit logs and activity tracking.

### Reports
- Clearance progress reports.
- Student clearance records.
- Office approval monitoring.
- Final clearance status monitoring.

---

## 3. Installation and Configuration

### Requirements

Before installation, make sure you have:

- Windows operating system.
- XAMPP installed.
- PHP 8 or later.
- MySQL or MariaDB.
- A web browser.

### Step 1: Copy the Project

Copy the project folder into your XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\CMS-WCU
```

Use the actual folder name of your project when configuring the application URL.

### Step 2: Start XAMPP

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL**.

Make sure both services are running.

### Step 3: Create and Import the Database

1. Open your browser.
2. Visit:

   `http://localhost/phpmyadmin/`

3. Create or select the required database.
4. Import the project's `database.sql` file.

For an existing installation, follow the database upgrade instructions in Section 7 instead of importing the initial database again.

### Step 4: Configure Database Connection

Open:

```text
config/config.php
```

Check the database connection settings.

If your MySQL root account has a password, update `DB_PASS` with the correct password.

Make sure the database name, username, and password match your local MySQL configuration.

### Step 5: Open the Application

Open your browser and visit:

```text
http://localhost/CMS-WCU/
```

Replace `CMS-WCU` with your actual project folder name if different.

---

## 4. Demo Accounts

The following demo accounts are provided for testing:

| Role | Username | Password |
|---|---|---|
| Administrator | `admin` | `admin123` |
| Registrar | `registrar` | `registrar123` |
| Library Officer | `library` | `library123` |
| Student | `sol` | `sol@123` |

**Security Notice:** These are development/demo credentials. Change all default passwords before deployment or public use.

---

## 5. Main Clearance Workflow

The system follows this general workflow:

1. **Student Login:** The student logs into the system.
2. **Clearance Request:** The student submits an online clearance request.
3. **Office Assignment:** The system creates the required office clearance items.
4. **Office Review:** Each responsible office reviews the student's clearance.
5. **Approval or Rejection:** Officers approve or reject their assigned clearance items and provide remarks when necessary.
6. **Student Monitoring:** The student checks clearance progress and receives notifications.
7. **Resubmission:** If a clearance item is rejected, the student can address the issue and resubmit.
8. **Final Registrar Approval:** Once all required office items, including the Registrar Office item, are approved, the Registrar can perform the final approval.
9. **Completion:** The clearance process is completed and recorded.

---

## 6. Registrar Office Review and Final Authority

The Registrar has two separate responsibilities in the clearance workflow.

### 6.1 Registrar Office Review

- The Registrar must be assigned to **Registrar Office ID 11** by an administrator through Officer Management.
- The Registrar uses the **Registrar Office Review** page.
- The Registrar independently reviews the Registrar clearance item.
- The Registrar can approve or reject the item, just like other responsible offices.

### 6.2 Final Clearance Authority

The Registrar also has a separate **Final Approvals** page.

Available actions include:

- Final Approve.
- Reject.
- Free/Clear.

**Important:** Final Approve is available only after every required office, including the Registrar Office, has approved its clearance item.

---

## 7. Student Workflow Upgrade — December 2026

This upgrade introduces student self-registration, Registrar authorization, improved clearance resubmission, and automated delay notifications.

### 7.1 Database Upgrade

Before applying the upgrade:

1. Open phpMyAdmin.
2. Select the existing `woze_new` database.
3. Export a complete database backup.
4. Import `database_upgrade_student_workflow.sql` into the existing database.

The upgrade is additive and is designed to preserve existing student and clearance records.

**Do not import the initial database over an existing production database.**

### 7.2 Student Self-Registration

Students can submit a portal registration application through:

```text
student_register.php
```

Registration workflow:

1. Student opens the registration page.
2. Student completes the registration application.
3. The application is submitted for review.
4. The Registrar reviews the application through **Student Applications**.
5. The Registrar approves or rejects the application.
6. Approved students can access the student portal.

New student accounts remain unavailable until Registrar approval.

### 7.3 Existing Student Accounts

- Existing student accounts remain unchanged.
- Students do not need to register again for each semester or academic year.
- The Registrar updates the existing student's academic record when necessary.
- Each new clearance request stores a snapshot of the academic year and year of study.

### 7.4 Clearance Resubmission

Rejected clearance requests can be continued using **Resubmit Clearance**.

When a student resubmits:

- Previously rejected office items return to `PENDING`.
- The responsible office can review the item again.
- Previous decisions and remarks remain stored in `clearance_item_history`.

### 7.5 Clearance Delay Notifications

The system uses:

```text
cron_clearance_delays.php
```

The scheduled task creates:

| Delay | Notification |
|---|---|
| 3 days | Student reminder |
| 5 days | Student reminder |
| 7 days | Student reminder and Registrar alert |

Configure the script to execute once daily.

Test the scheduled task using a staging database before deploying it to a live environment.

---

## 8. Windows Task Scheduler Configuration

To automate clearance delay notifications using Windows Task Scheduler:

**Program/script:**

```text
C:\xampp\php\php.exe
```

**Arguments:**

```text
C:\xampp\htdocs\CMS-WCU\cron_clearance_delays.php
```

**Trigger:**

```text
Daily
```

Adjust the project path to match your actual XAMPP installation directory.

The task should execute once per day.

---

## 9. Reapproval and Registration UI Update — December 24, 2026

This update improves rejected clearance item handling and the student registration experience.

### 9.1 Office Reapproval

When a student resubmits a rejected office clearance item:

- The item returns to `PENDING`.
- The responsible office can identify it as a re-review.
- The previous rejection reason is displayed from `clearance_item_history`.
- The officer can make a new approval or rejection decision.

When the officer approves the item again, its current status changes from `REJECTED` to `APPROVED`.

Earlier decisions remain available in the history table.

### 9.2 Improved Student Registration Interface

The `student_register.php` page now includes:

- Responsive and professional design.
- Sectioned registration form.
- Personal information section.
- Academic information section.
- Login information section.
- Registration approval instructions.
- Input validation.
- Password confirmation.

### 9.3 Deployment Requirement

Before deploying this update:

1. Back up the existing database.
2. Make sure `database_upgrade_student_workflow.sql` has been imported into the target database.
3. Verify that the required application and history tables and columns exist.
4. Test student registration and Registrar approval.
5. Test clearance resubmission and office reapproval.
6. Test scheduled delay notifications.

---

## 10. Project Directory Overview

The main project structure includes:

```text
WCU_Clearance_System/
│
├── admin/
├── assets/
├── config/
├── includes/
├── officer/
├── registrar/
├── student/
│
├── index.php
├── login.php
├── logout.php
├── dashboard.php
├── student_register.php
├── notifications.php
├── change_password.php
├── contact.php
├── help.php
├── verify_certificate.php
│
├── cron_clearance_delays.php
├── database.sql
├── database_upgrade_student_workflow.sql
└── README.md
```

The directory structure may differ slightly depending on the project version.

---

## 11. Important Security and Backup Recommendations

Before deploying the application:

- Change all default demo passwords.
- Protect database credentials.
- Do not commit `.env` files or other secret credentials to GitHub.
- Restrict access to database backup files.
- Validate user inputs on the server side.
- Use HTTPS in production.
- Back up the database regularly.
- Test database upgrades before applying them to a live system.
- Test role permissions and approval workflows before deployment.

---

## 12. Project Information

**Project Name:** Wachemo University Clearance Management System

**Institution:** Wachemo University (WCU)

**Application Type:** Web-Based Clearance Management System

**Backend:** PHP

**Database:** MySQL / MariaDB

**Development Environment:** XAMPP

**Project Status:** Enhanced development version

---

*Wachemo University Clearance Management System — Digitizing and improving the student clearance process.*
