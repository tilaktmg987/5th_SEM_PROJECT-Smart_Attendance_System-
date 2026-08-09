# Full Stack Design Project Run Instructions

This workspace contains two distinct PHP/MySQL web applications:
1. **Smart Attendance System (AttendX)** — A modern proxy-free OTP-based attendance portal with static frontend dashboards and PHP APIs.
2. **Student Information Form (CRUD)** — A standard PHP page for registering students, uploading profile photos, and managing records.

Below are the step-by-step instructions to set up and run both applications on your local Windows machine.

---

## 🛠️ Prerequisites

Before you start, make sure you have the following installed:
*   **PHP** (v7.4 or higher recommended)
*   **MySQL Database Server** (standard port `3306`)
*   **Local Web Server Environment** (Choose **Option A** or **Option B** below):
    *   **Option A (Recommended):** [XAMPP](https://www.apachefriends.org/index.html) or [WAMP](https://www.wampserver.com/en/) or [Laragon](https://laragon.org/). This bundle includes PHP, Apache, and MySQL (MariaDB) pre-configured.
    *   **Option B (CLI):** Standalone PHP CLI and MySQL installed on Windows.

---

## 💾 Database Setup

You need to set up two databases in your MySQL server.

### 1. Smart Attendance System Database (`smart_attendance`)
*   Open your MySQL client (e.g., **phpMyAdmin** at `http://localhost/phpmyadmin` or command line).
*   Create a new database named `smart_attendance`:
    ```sql
    CREATE DATABASE smart_attendance;
    ```
*   Select the database and import the schema script located at [setup.sql](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/backend/setup.sql):
    ```sql
    USE smart_attendance;
    -- (Execute the contents of backend/setup.sql here)
    ```
    *   *Note: This script will automatically create the `users`, `attendance_sessions`, and `attendance_records` tables, and insert a default administrator account: `username: admin`, `password: password`.*

### 2. Student CRUD Form Database (`phpclass`)
*   Create a database named `phpclass`:
    ```sql
    CREATE DATABASE phpclass;
    ```
*   Select the database and create the `students` table:
    ```sql
    USE phpclass;

    CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        class VARCHAR(100),
        phone VARCHAR(50),
        address TEXT,
        roll_no VARCHAR(50),
        photo VARCHAR(255),
        gender VARCHAR(50)
    );
    ```

### 🔑 Connection Configuration
Ensure the connection credentials match your environment:
*   **Smart Attendance System:** View configuration at [config.php](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/backend/config.php).
*   **Student CRUD Form:** Configured inline at [index.php](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/php/index.php#L6), [process.php](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/php/process.php#L3), [update.php](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/php/update.php#L3), and [delete.php](file:///c:/Users/LENOVO/Desktop/smart%20attendancesystem/Full%20stack%20design/php/delete.php#L3).
*   *Default settings assume: Server `localhost`, Username `root`, Password `` (empty).*

---

## 🚀 How to Run the Project

### Option A: Using XAMPP / WAMP (Recommended)

1.  **Move Code to Web Directory:**
    *   Copy the entire `Full stack design` directory to your web server's root folder:
        *   **XAMPP:** `C:\xampp\htdocs\smart-attendance`
        *   **WAMP:** `C:\wamp64\www\smart-attendance`
2.  **Start Services:**
    *   Open XAMPP/WAMP Control Panel and start **Apache** and **MySQL** services.
3.  **Access the Applications:**
    *   **Smart Attendance System Frontend:**
        *   Open your browser and visit: `http://localhost/smart-attendance/frontend/index.html`
        *   You can also view individual portals:
            *   Student Portal: `http://localhost/smart-attendance/frontend/student_panel.html`
            *   Teacher Portal: `http://localhost/smart-attendance/frontend/teacher_panel.html`
            *   *Demo Account Details are provided on the login page tabs (e.g. `admin` / `admin123` or `student1` / `pass123`).*
    *   **Student CRUD Form:**
        *   Open your browser and visit: `http://localhost/smart-attendance/php/index.php`

---

### Option B: Using PHP Built-in Development Server (CLI)

If you have PHP in your Windows environment path and standard MySQL running, you can run them directly from the command line:

1.  **Run Smart Attendance Backend APIs:**
    *   Open terminal in `backend/` directory and run:
        ```bash
        php -S localhost:8000
        ```
2.  **Run Student CRUD Form:**
    *   Open terminal in `php/` directory and run:
        ```bash
        php -S localhost:8080
        ```
    *   Access the Student CRUD form in your browser at `http://localhost:8080/index.php`.
3.  **Accessing the Smart Attendance Frontend:**
    *   Simply double-click/open `frontend/index.html` in your web browser. Note that the frontend contains a mock/simulation mode. If you decide to connect the actual APIs, you can edit the URLs in `frontend/script.js` to point to `http://localhost:8000/`.
