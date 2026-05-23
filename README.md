# Attendance Management System

---

> **Course Name:** Advanced Internet Programming
> **Course Code:** INSY3082
> **Department:** Information Science
> **Section:** 2

### Group Members

| Full Name      | ID          |
| -------------- | ----------- |
| Natnael Abebe  | UGR/8142/16 |
| Rediet Jenberu | UGR/3945/16 |
| Sawsan Amir    | UGR/0184/16 |

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Features](#features)
3. [Tech Stack](#tech-stack)
4. [Project Structure](#project-structure)
5. [Database Schema](#database-schema)
6. [Installation & Setup](#installation--setup)
7. [Usage Guide](#usage-guide)
8. [File Descriptions](#file-descriptions)
9. [Security Considerations](#security-considerations)
10. [Screenshots](#screenshots)
11. [License](#license)

---

## Project Overview

The **Attendance Management System** is a web-based application built to automate and streamline the attendance tracking process for educational institutions. It provides a digital alternative to paper-based roll calls, giving teachers a fast and organised way to record student presence and giving students instant visibility into their own attendance history.

The system is designed with scalability and code reusability in mind. It follows Object-Oriented Programming (OOP) principles and a modular MVC-inspired architecture, making it straightforward to extend with new features without disrupting existing functionality. The same core logic can be adapted to different institutions by adjusting a small set of configuration constants.

---

## Features

### For Teachers

- Secure account registration and login
- Create, update, and delete class entries
- Take attendance for any registered class with a single click per student
- View class-level attendance statistics and charts
- Manage personal profile (name, email, phone number)

### For Students

- No login required — students access records by entering their roll number and class details
- View individual attendance percentage in real time
- Browse a visual timeline of present/absent days per class
- Interactive charts powered by Highcharts and jQuery Knob

### System-Wide

- Session-based authentication for all teacher operations
- JSON REST-style AJAX communication between frontend and backend
- Responsive UI built with Bootstrap 3
- BCrypt password hashing for secure credential storage
- Input validation using server-side regex patterns

---

## Tech Stack

| Layer     | Technology                        |
| --------- | --------------------------------- |
| Frontend  | HTML5, CSS3, Bootstrap 3          |
| Scripting | JavaScript (jQuery)               |
| Charts    | Highcharts, jQuery Knob           |
| Backend   | PHP (OOP, procedural helpers)     |
| Database  | MySQL                             |
| Server    | Apache (XAMPP / WAMP recommended) |

---

## Project Structure

```
Attendance-System-master/
│
├── index.php               # Landing page — login & sign-up for teachers
├── teacher.php             # Teacher dashboard
├── class.php               # Class management (edit class details)
├── take.php                # Take attendance for a class
├── student.php             # Student attendance portal
├── statistics.php          # Attendance statistics and charts
├── profile.php             # Teacher profile management
├── about.php               # About page
├── logout.php              # Session destroy and redirect
├── session.php             # Session debug utility
├── attendance.sql          # Database schema and setup script
│
├── php/
│   ├── defines.php         # DB constants, utility functions, OOP helpers
│   ├── node_class.php      # Core Node class (ORM-like class handler)
│   ├── process_login.php   # AJAX endpoint — authenticate teacher
│   ├── process_signup.php  # AJAX endpoint — register new teacher
│   ├── add_class.php       # AJAX endpoint — create a new class
│   ├── update_class.php    # AJAX endpoint — update class details
│   ├── delete_class.php    # AJAX endpoint — remove a class
│   ├── delete_roll.php     # AJAX endpoint — remove a student roll
│   ├── mark_attendance.php # AJAX endpoint — save attendance for a session
│   ├── get_attendance.php  # AJAX endpoint — fetch student attendance data
│   └── update_profile.php  # AJAX endpoint — update teacher profile
│
├── js/
│   ├── jquery.min.js       # jQuery library
│   ├── bootstrap.min.js    # Bootstrap JS components
│   ├── highcharts.js       # Highcharts core charting library
│   ├── highcharts-exporting.js  # Highcharts export module
│   ├── jquery.knob.js      # Circular dial/gauge component
│   ├── login.js            # Login and sign-up form handling
│   ├── teacher.js          # Teacher dashboard interactions
│   ├── class.js            # Class creation and editing logic
│   ├── take.js             # Attendance marking interactions
│   ├── student.js          # Student portal data fetching and rendering
│   ├── statistics.js       # Statistics chart rendering
│   └── profile.js          # Profile update form handling
│
├── css/
│   ├── bootstrap.min.css         # Bootstrap base styles
│   ├── bootstrap.theme.min.css   # Bootstrap theme
│   ├── c3.css                    # C3 chart styles
│   └── style.css                 # Custom application styles
│
├── fonts/
│   └── glyphicons-halflings-regular.*   # Bootstrap Glyphicons icon font
│
├── img/
│   └── loading.gif         # Loading spinner
│
└── README.md               # Project documentation (this file)
```

---

## Database Schema

The application uses a MySQL database named `attendance`. It consists of four tables:

### `teacher`

Stores registered teacher accounts.

| Column     | Type         | Description            |
| ---------- | ------------ | ---------------------- |
| `uid`      | INT (PK, AI) | Unique teacher ID      |
| `name`     | VARCHAR(100) | Full name              |
| `email`    | VARCHAR(100) | Login email (unique)   |
| `phone`    | VARCHAR(25)  | Contact number         |
| `password` | VARCHAR(255) | BCrypt-hashed password |

### `classes`

Stores classes created by teachers.

| Column        | Type         | Description                     |
| ------------- | ------------ | ------------------------------- |
| `uid`         | INT (PK, AI) | Unique class ID                 |
| `teacher_uid` | INT (FK)     | References `teacher.uid`        |
| `code`        | VARCHAR(50)  | Subject code (e.g. `INSY-3082`) |
| `year`        | VARCHAR(10)  | Academic year                   |
| `section`     | VARCHAR(50)  | Section identifier              |
| `semester`    | VARCHAR(10)  | Semester number                 |
| `start_roll`  | VARCHAR(25)  | First student roll number       |
| `end_roll`    | VARCHAR(25)  | Last student roll number        |
| `days`        | INT          | Total attendance days taken     |

### `class_students`

Tracks individual students within a class.

| Column          | Type         | Description              |
| --------------- | ------------ | ------------------------ |
| `uid`           | INT (PK, AI) | Record ID                |
| `class_uid`     | INT (FK)     | References `classes.uid` |
| `roll`          | VARCHAR(50)  | Student roll number      |
| `present_count` | INT          | Cumulative present count |

### `attendance_events`

Logs every individual attendance event.

| Column      | Type         | Description                 |
| ----------- | ------------ | --------------------------- |
| `uid`       | INT (PK, AI) | Event ID                    |
| `class_uid` | INT (FK)     | References `classes.uid`    |
| `roll`      | VARCHAR(50)  | Student roll number         |
| `timestamp` | INT          | Unix timestamp of the event |
| `present`   | TINYINT(1)   | `1` = Present, `0` = Absent |

---

## Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.6 or higher
- Apache server (XAMPP or WAMP recommended for local development)

### Steps

1. **Clone or extract the project** into your server's web root directory:

   ```
   /xampp/htdocs/Attendance-System-master/
   ```

2. **Import the database schema**:
   - Open phpMyAdmin or your preferred MySQL client.
   - Create a new database (or let the script create it automatically).
   - Import the `attendance.sql` file found in the project root.

3. **Configure database credentials**:
   - Open `php/defines.php`.
   - Update the following constants to match your MySQL setup:
     ```php
     DEFINE('DB_USER', 'root');
     DEFINE('DB_PASS', '');
     DEFINE('DB_HOST', 'localhost');
     DEFINE('DB_DB',   'attendance');
     ```

4. **Start your server** (Apache + MySQL) and navigate to:

   ```
   http://localhost/Attendance-System-master/
   ```

5. **Register a teacher account** using the Sign Up form on the landing page, then log in.

---

## Usage Guide

### Teacher Workflow

1. Navigate to `index.php` and sign up for a new teacher account or log in.
2. From the **Teacher Dashboard** (`teacher.php`), create a new class by entering the subject code, year, section, semester, and the roll number range for enrolled students.
3. Go to **Take Attendance** (`take.php`) and select a class to mark each student as present or absent.
4. Visit **Statistics** (`statistics.php`) to view charts showing attendance percentages per class.
5. Edit class details any time from **Class Management** (`class.php`).
6. Update your name, email, or phone from the **Profile** page (`profile.php`).

### Student Workflow

1. Navigate to `student.php` (no login required).
2. Enter your roll number, subject code, section, and academic year.
3. View your attendance percentage and a detailed day-by-day timeline.

---

## File Descriptions

| File                      | Purpose                                                                                                                                    |
| ------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `php/defines.php`         | Central configuration: DB constants, `connectTo()`, `hashPass()`, `verifyPass()`, `respond()`, `updateSession()`, and `verify()` functions |
| `php/node_class.php`      | The `Node` class — the ORM-like core of the system. Handles all class and student data retrieval, attendance saving, and record management |
| `php/process_login.php`   | Validates credentials, verifies the BCrypt hash, sets session variables                                                                    |
| `php/process_signup.php`  | Validates all registration inputs, checks for duplicate email, creates new teacher record                                                  |
| `php/mark_attendance.php` | Receives a POST payload of present/absent flags per student and writes `attendance_events` records                                         |
| `php/get_attendance.php`  | Returns a JSON object with a student's attendance timeline, percentage, and class info                                                     |
| `js/login.js`             | Intercepts the login and signup forms, submits via AJAX, handles response alerts                                                           |
| `js/take.js`              | Renders the student list and sends the marked attendance to the server on save                                                             |
| `js/student.js`           | Fetches and renders attendance data for the student portal, including Highcharts graphs                                                    |
| `js/statistics.js`        | Fetches per-class data and renders summary bar charts using Highcharts                                                                     |

---

## Security Considerations

- All passwords are hashed using **BCrypt** (`PASSWORD_BCRYPT`) via PHP's `password_hash()` function.
- Database queries use **prepared statements** with parameterised bindings throughout, preventing SQL injection.
- All user inputs are validated server-side using regex before being processed.
- Teacher-facing pages check for a valid session on every request and redirect unauthenticated users to the login page.
- Output rendered to HTML is escaped using `htmlspecialchars()` with `ENT_QUOTES` to prevent XSS.

---

## License

This project was developed as an academic submission for the **Advanced Internet Programming** course (INSY3082) at the Department of Information Science. It is intended for educational purposes.
