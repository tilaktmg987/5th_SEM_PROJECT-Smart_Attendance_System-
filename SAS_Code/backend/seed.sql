-- SQL Seed Script for Smart Attendance System
-- Run this in your MySQL database to pre-populate attendance history.

USE smart_attendance;

-- 1. Ensure test users exist, are aligned to identical classrooms, and set passwords to 'password'
DELETE FROM users WHERE id IN (3, 4, 5, 6, 7, 8) OR username IN ('kyzuw', 'cahow', 'tilaktmg987', 'ravioli123', 'alexb', 'samb') OR id >= 301;

INSERT INTO users (id, role, full_name, email, username, password_hash, faculty, program, semester, section)
VALUES 
(3, 'student', 'Jordan Wynn (Student)', 'jordan@college.edu', 'kyzuw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bsc_computer_science', '3', 'A'),
(4, 'teacher', 'Rooney Velazquez (Teacher)', 'rooney@college.edu', 'cahow', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', NULL, NULL, NULL),
(5, 'student', 'Tilak Tmg (Student)', 'tilaktmg987@gmail.com', 'tilaktmg987', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bsc_computer_science', '3', 'A'),
(6, 'teacher', 'Ravioli Tmg (Teacher)', 'ravi987@gmail.com', 'ravioli123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', NULL, NULL, NULL),
(7, 'student', 'Alex Section B', 'alex.b@college.edu', 'alexb', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bsc_computer_science', '3', 'B'),
(8, 'student', 'Sam Section B', 'sam.b@college.edu', 'samb', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bsc_computer_science', '3', 'B');

-- Add 30 dummy student records for BIT (Bachelor in Information Technology)
-- Faculty: 'cs', Program: 'bachelor_in_information_technology_bit'
-- Semesters 1 to 3, Sections A and B, 5 students each.
INSERT INTO users (id, role, full_name, email, username, password_hash, faculty, program, semester, section)
VALUES
-- Semester 1, Section A
(301, 'student', 'Aarav Sharma', 'aarav.sharma@college.edu', 'bit_s1a_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'A'),
(302, 'student', 'Aditi Patel', 'aditi.patel@college.edu', 'bit_s1a_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'A'),
(303, 'student', 'Aryan Gupta', 'aryan.gupta@college.edu', 'bit_s1a_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'A'),
(304, 'student', 'Ananya Das', 'ananya.das@college.edu', 'bit_s1a_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'A'),
(305, 'student', 'Amit Verma', 'amit.verma@college.edu', 'bit_s1a_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'A'),

-- Semester 1, Section B
(306, 'student', 'Binod Thapa', 'binod.thapa@college.edu', 'bit_s1b_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'B'),
(307, 'student', 'Bhawana Bhatta', 'bhawana.bhatta@college.edu', 'bit_s1b_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'B'),
(308, 'student', 'Bibek Shrestha', 'bibek.shrestha@college.edu', 'bit_s1b_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'B'),
(309, 'student', 'Bina Rai', 'bina.rai@college.edu', 'bit_s1b_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'B'),
(310, 'student', 'Bishal Karki', 'bishal.karki@college.edu', 'bit_s1b_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '1', 'B'),

-- Semester 2, Section A
(311, 'student', 'Chitra Bahadur', 'chitra.b@college.edu', 'bit_s2a_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'A'),
(312, 'student', 'Chandra Kala', 'chandra.k@college.edu', 'bit_s2a_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'A'),
(313, 'student', 'Chetan Oli', 'chetan.oli@college.edu', 'bit_s2a_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'A'),
(314, 'student', 'Charu Acharya', 'charu.a@college.edu', 'bit_s2a_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'A'),
(315, 'student', 'Chabilal Paudel', 'chabilal.p@college.edu', 'bit_s2a_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'A'),

-- Semester 2, Section B
(316, 'student', 'Dipesh Kunwar', 'dipesh.k@college.edu', 'bit_s2b_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'B'),
(317, 'student', 'Divya Rana', 'divya.r@college.edu', 'bit_s2b_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'B'),
(318, 'student', 'Dinesh Bhandari', 'dinesh.b@college.edu', 'bit_s2b_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'B'),
(319, 'student', 'Deepa Joshi', 'deepa.j@college.edu', 'bit_s2b_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'B'),
(320, 'student', 'Deepak Giri', 'deepak.g@college.edu', 'bit_s2b_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '2', 'B'),

-- Semester 3, Section A
(321, 'student', 'Elina KC', 'elina.kc@college.edu', 'bit_s3a_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'A'),
(322, 'student', 'Eshwar Mahato', 'eshwar.m@college.edu', 'bit_s3a_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'A'),
(323, 'student', 'Erica Thapa', 'erica.t@college.edu', 'bit_s3a_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'A'),
(324, 'student', 'Eliza Tamang', 'eliza.t@college.edu', 'bit_s3a_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'A'),
(325, 'student', 'Eashan Adhikari', 'eashan.a@college.edu', 'bit_s3a_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'A'),

-- Semester 3, Section B
(326, 'student', 'Firoj Alam', 'firoj.a@college.edu', 'bit_s3b_1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'B'),
(327, 'student', 'Farhana Begum', 'farhana.b@college.edu', 'bit_s3b_2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'B'),
(328, 'student', 'Fatteh Bahadur', 'fatteh.b@college.edu', 'bit_s3b_3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'B'),
(329, 'student', 'Faiza Khan', 'faiza.k@college.edu', 'bit_s3b_4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'B'),
(330, 'student', 'Farid Ansari', 'farid.a@college.edu', 'bit_s3b_5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', '3', 'B');

-- 2. Clear out any previous attendance logs & sessions to prevent key duplicates
DELETE FROM attendance_records;
DELETE FROM attendance_sessions;

-- 3. Conduct 10 historical sessions for Rooney Velazquez (teacher_id = 4)
-- We map these to curriculum subjects for bsc_computer_science semester 3:
-- Subject 1: Data Structures and Algorithms (4 sessions)
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES 
(101, 4, 'Data Structures and Algorithms', 'cs', 'bsc_computer_science', '3', 'A', '881290', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), 0),
(102, 4, 'Data Structures and Algorithms', 'cs', 'bsc_computer_science', '3', 'A', '412903', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), 0),
(103, 4, 'Data Structures and Algorithms', 'cs', 'bsc_computer_science', '3', 'A', '723901', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY), 0),
(104, 4, 'Data Structures and Algorithms', 'cs', 'bsc_computer_science', '3', 'A', '912384', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), 0);

-- Subject 2: Probability and Statistics (3 sessions)
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES 
(201, 4, 'Probability and Statistics', 'cs', 'bsc_computer_science', '3', 'A', '129402', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), 0),
(202, 4, 'Probability and Statistics', 'cs', 'bsc_computer_science', '3', 'A', '671239', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY), 0),
(203, 4, 'Probability and Statistics', 'cs', 'bsc_computer_science', '3', 'A', '904512', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 0);

-- Subject 3: Database Management System (3 sessions)
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES 
(301, 4, 'Database Management System', 'cs', 'bsc_computer_science', '3', 'A', '459102', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), 0),
(302, 4, 'Database Management System', 'cs', 'bsc_computer_science', '3', 'A', '302481', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), 0),
(303, 4, 'Database Management System', 'cs', 'bsc_computer_science', '3', 'A', '109283', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 0);


-- 4. Conduct historical sessions for BIT program (teacher_id = 4)
-- Subject 1: Data Structures and Algorithms (4 sessions) for BIT Semester 3 Section A
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES
(401, 4, 'Data Structures and Algorithms', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '123456', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), 0),
(402, 4, 'Data Structures and Algorithms', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '234567', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), 0),
(403, 4, 'Data Structures and Algorithms', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '345678', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY), 0),
(404, 4, 'Data Structures and Algorithms', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '456789', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), 0);

-- Subject 2: Database Management System (3 sessions) for BIT Semester 3 Section A
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES
(501, 4, 'Database Management System', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '567890', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), 0),
(502, 4, 'Database Management System', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '678901', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), 0),
(503, 4, 'Database Management System', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '789012', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 0);

-- Subject 3: Probability and Statistics (3 sessions) for BIT Semester 3 Section A
INSERT INTO attendance_sessions (id, teacher_id, subject_name, faculty, program, semester, section, otp_code, created_at, expires_at, is_active)
VALUES
(601, 4, 'Probability and Statistics', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '890123', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), 0),
(602, 4, 'Probability and Statistics', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '901234', DATE_SUB(NOW(), INTERVAL 3 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY), 0),
(603, 4, 'Probability and Statistics', 'cs', 'bachelor_in_information_technology_bit', '3', 'A', '012345', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 0);


-- 5. Insert attendance records for students

-- Jordan Wynn (student_id = 3, BSc CS, 90% attendance)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(101, 3, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(102, 3, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(103, 3, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
-- absent in 104
(201, 3, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(202, 3, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
(203, 3, DATE_SUB(NOW(), INTERVAL 1 DAY), 'present'),
(301, 3, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(302, 3, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present'),
(303, 3, DATE_SUB(NOW(), INTERVAL 1 DAY), 'late');

-- Tilak Tmg (student_id = 5, BSc CS, 70% attendance)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(101, 5, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(102, 5, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(103, 5, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
(104, 5, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present'),
(201, 5, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
-- absent in 202
(203, 5, DATE_SUB(NOW(), INTERVAL 1 DAY), 'present'),
-- absent in 301
(302, 5, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present');
-- absent in 303

-- BIT student: Elina KC (student_id = 321, BIT Semester 3 Section A, 80% attendance)
-- Total 10 classes, present in 8
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(401, 321, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(402, 321, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(403, 321, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
-- absent in 404
(501, 321, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(502, 321, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present'),
(503, 321, DATE_SUB(NOW(), INTERVAL 1 DAY), 'present'),
(601, 321, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
-- absent in 602
(603, 321, DATE_SUB(NOW(), INTERVAL 1 DAY), 'late');

-- Seed a few records for the other 4 students in BIT Semester 3 Section A to populate live stats
-- student_id = 322 (Eshwar Mahato)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(401, 322, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(402, 322, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(501, 322, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(601, 322, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present');

-- student_id = 323 (Erica Thapa)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(401, 323, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(403, 323, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
(502, 323, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present'),
(603, 323, DATE_SUB(NOW(), INTERVAL 1 DAY), 'present');

-- student_id = 324 (Eliza Tamang)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(402, 324, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(403, 324, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present'),
(501, 324, DATE_SUB(NOW(), INTERVAL 4 DAY), 'present'),
(601, 324, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present');

-- student_id = 325 (Eashan Adhikari)
INSERT INTO attendance_records (session_id, student_id, marked_at, status)
VALUES
(401, 325, DATE_SUB(NOW(), INTERVAL 5 DAY), 'present'),
(404, 325, DATE_SUB(NOW(), INTERVAL 2 DAY), 'present'),
(503, 325, DATE_SUB(NOW(), INTERVAL 1 DAY), 'present'),
(602, 325, DATE_SUB(NOW(), INTERVAL 3 DAY), 'present');
