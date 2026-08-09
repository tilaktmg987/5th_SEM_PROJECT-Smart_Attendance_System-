-- MySQL Database Setup for Smart Attendance System

CREATE DATABASE IF NOT EXISTS smart_attendance;
USE smart_attendance;

-- Table for all system users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(50),
    dob DATE,
    gender ENUM('male', 'female', 'other'),
    password_hash VARCHAR(255) NOT NULL,
    faculty VARCHAR(100),
    program VARCHAR(150),
    section VARCHAR(50),
    semester VARCHAR(50),
    profile_photo VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for active OTP sessions created by teachers
CREATE TABLE IF NOT EXISTS attendance_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject_name VARCHAR(255) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    program VARCHAR(150),
    semester VARCHAR(50),
    section VARCHAR(50),
    otp_code VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    class_time VARCHAR(100),
    class_ends_at DATETIME,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table to record when a student successfully verifies an OTP
CREATE TABLE IF NOT EXISTS attendance_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    student_id INT NOT NULL,
    marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('present', 'absent', 'late') DEFAULT 'present',
    FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    -- Ensure a student can only be marked once per session
    UNIQUE KEY unique_attendance (session_id, student_id)
);

-- Insert a default admin for testing
INSERT INTO users (role, full_name, email, username, password_hash)
VALUES ('admin', 'System Admin', 'admin@college.edu', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') 
ON DUPLICATE KEY UPDATE id=id; 
-- Password is 'password' (standard Laravel/PHP dummy hash)
