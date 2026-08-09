-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2026 at 08:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_attendance`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `marked_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('present','absent','late') DEFAULT 'present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `faculty` varchar(100) NOT NULL,
  `program` varchar(150) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `section` varchar(50) DEFAULT NULL,
  `otp_code` varchar(6) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `class_time` varchar(100) DEFAULT NULL,
  `class_ends_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_sessions`
--

INSERT INTO `attendance_sessions` (`id`, `teacher_id`, `subject_name`, `faculty`, `program`, `semester`, `section`, `otp_code`, `created_at`, `expires_at`, `is_active`, `class_time`, `class_ends_at`) VALUES
(618, 409, 'English I', 'cs', 'bachelor_in_information_technology_bit', '1', 'A', '734825', '2026-06-12 09:08:53', '2026-06-12 14:59:06', 0, '10:00 AM - 11:30 AM', '2026-06-13 11:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `faculty` varchar(100) DEFAULT NULL,
  `program` varchar(150) DEFAULT NULL,
  `section` varchar(50) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `full_name`, `email`, `username`, `phone`, `dob`, `gender`, `password_hash`, `faculty`, `program`, `section`, `semester`, `profile_photo`, `created_at`) VALUES
(1, 'admin', 'System Admin', 'admin@college.edu', 'admin', NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, NULL, NULL, '2026-05-20 06:05:13'),
(368, 'teacher', 'tilak tmanag', 'rooney@college.edu', 'teacher_rooney', '9801110001', '2000-06-03', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', NULL, NULL, NULL, 'uploads/profiles/368.png', '2026-06-03 14:21:07'),
(370, 'student', 'Aarav Sharma', 'aarav.sharma@college.edu', 'st_s1a_1', '9832299516', '2006-03-12', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/370.png', '2026-06-03 14:21:10'),
(371, 'student', 'Aditi Patel', 'aditi.patel@college.edu', 'st_s1a_2', '9885909492', '2006-07-22', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/371.png', '2026-06-03 14:21:10'),
(372, 'student', 'Aryan Gupta', 'aryan.gupta@college.edu', 'st_s1a_3', '9822438747', '2006-01-08', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/372.png', '2026-06-03 14:21:12'),
(373, 'student', 'Ananya Das', 'ananya.das@college.edu', 'st_s1a_4', '9894119861', '2006-11-30', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/373.png', '2026-06-03 14:21:13'),
(374, 'student', 'Amit Verma', 'amit.verma@college.edu', 'st_s1a_5', '9826578852', '2006-05-17', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/374.png', '2026-06-03 14:21:14'),
(375, 'student', 'Binod Thapa', 'binod.thapa@college.edu', 'st_s1b_1', '9877515260', '2006-09-03', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/375.png', '2026-06-03 14:21:15'),
(376, 'student', 'Bhawana Bhatta', 'bhawana.bhatta@college.edu', 'st_s1b_2', '9890938470', '2006-04-14', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/376.png', '2026-06-03 14:21:16'),
(377, 'student', 'Bibek Shrestha', 'bibek.shrestha@college.edu', 'st_s1b_3', '9864525066', '2006-12-01', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/377.png', '2026-06-03 14:21:17'),
(378, 'student', 'Bina Rai', 'bina.rai@college.edu', 'st_s1b_4', '9812254929', '2006-08-19', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/378.png', '2026-06-03 14:21:18'),
(379, 'student', 'Bishal Karki', 'bishal.karki@college.edu', 'st_s1b_5', '9886256229', '2006-02-25', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/379.png', '2026-06-03 14:21:19'),
(380, 'student', 'Chitra Bahadur', 'chitra.b@college.edu', 'st_s2a_1', '9886073631', '2005-06-11', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '2', 'uploads/profiles/380.png', '2026-06-03 14:21:20'),
(381, 'student', 'Chandra Kala', 'chandra.k@college.edu', 'st_s2a_2', '9833693886', '2005-10-07', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '2', 'uploads/profiles/381.png', '2026-06-03 14:21:21'),
(382, 'student', 'Chetan Oli', 'chetan.oli@college.edu', 'st_s2a_3', '9846891740', '2005-03-28', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '2', 'uploads/profiles/382.png', '2026-06-03 14:21:22'),
(383, 'student', 'Charu Acharya', 'charu.a@college.edu', 'st_s2a_4', '9823536902', '2005-07-15', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '2', 'uploads/profiles/383.png', '2026-06-03 14:21:23'),
(384, 'student', 'Chabilal Paudel', 'chabilal.p@college.edu', 'st_s2a_5', '9814974474', '2005-01-02', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '2', 'uploads/profiles/384.png', '2026-06-03 14:21:24'),
(385, 'student', 'Dipesh Kunwar', 'dipesh.k@college.edu', 'st_s2b_1', '9889330849', '2005-11-09', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '2', 'uploads/profiles/385.png', '2026-06-03 14:21:26'),
(386, 'student', 'Divya Rana', 'divya.r@college.edu', 'st_s2b_2', '9817333385', '2005-04-21', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '2', 'uploads/profiles/386.png', '2026-06-03 14:21:27'),
(387, 'student', 'Dinesh Bhandari', 'dinesh.b@college.edu', 'st_s2b_3', '9834433351', '2005-08-30', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '2', 'uploads/profiles/387.png', '2026-06-03 14:21:28'),
(388, 'student', 'Deepa Joshi', 'deepa.j@college.edu', 'st_s2b_4', '9868713047', '2005-12-18', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '2', 'uploads/profiles/388.png', '2026-06-03 14:21:29'),
(389, 'student', 'Deepak Giri', 'deepak.g@college.edu', 'st_s2b_5', '9832537404', '2005-05-05', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '2', 'uploads/profiles/389.png', '2026-06-03 14:21:30'),
(390, 'student', 'Elina KC', 'elina.kc@college.edu', 'st_s3a_1', '9874354557', '2004-02-14', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '3', 'uploads/profiles/390.png', '2026-06-03 14:21:31'),
(391, 'student', 'Eshwar Mahato', 'eshwar.m@college.edu', 'st_s3a_2', '9833674620', '2004-06-27', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '3', 'uploads/profiles/391.png', '2026-06-03 14:21:32'),
(392, 'student', 'Erica Thapa', 'erica.t@college.edu', 'st_s3a_3', '9847107187', '2004-09-10', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '3', 'uploads/profiles/392.png', '2026-06-03 14:21:33'),
(393, 'student', 'Eliza Tamang', 'eliza.t@college.edu', 'st_s3a_4', '9872290346', '2004-11-03', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '3', 'uploads/profiles/393.png', '2026-06-03 14:21:34'),
(394, 'student', 'Eashan Adhikari', 'eashan.a@college.edu', 'st_s3a_5', '9861991105', '2004-04-18', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'A', '3', 'uploads/profiles/394.png', '2026-06-03 14:21:34'),
(395, 'student', 'Firoj Alam', 'firoj.a@college.edu', 'st_s3b_1', '9817989963', '2004-07-06', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '3', 'uploads/profiles/395.png', '2026-06-03 14:21:36'),
(396, 'student', 'Farhana Begum', 'farhana.b@college.edu', 'st_s3b_2', '9854801563', '2004-01-29', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '3', 'uploads/profiles/396.png', '2026-06-03 14:21:37'),
(397, 'student', 'Fatteh Bahadur', 'fatteh.b@college.edu', 'st_s3b_3', '9849768522', '2004-10-22', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '3', 'uploads/profiles/397.png', '2026-06-03 14:21:38'),
(398, 'student', 'Faiza Khan', 'faiza.k@college.edu', 'st_s3b_4', '9887360115', '2004-03-11', 'female', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '3', 'uploads/profiles/398.png', '2026-06-03 14:21:39'),
(399, 'student', 'Farid Ansari', 'farid.a@college.edu', 'st_s3b_5', '9841916718', '2004-08-08', 'male', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cs', 'bachelor_in_information_technology_bit', 'B', '3', 'uploads/profiles/399.png', '2026-06-03 14:21:40'),
(400, 'teacher', 'Tilak Tmg', 'tilaktmg987@gmail.com', 'tilaktmg98', '9749722138', '2000-06-09', 'male', '$2y$10$crcxC3fQhI1U3.6XdCvGxOS2vGvGWH8PtnwCXIrCOmh3wT3TRfk8i', 'cs', NULL, NULL, NULL, 'uploads/profiles/400.png', '2026-06-06 07:15:32'),
(401, 'student', 'Cassidy Bryant', 'pygor@mailinator.com', 'gukebuni', '+1 (362) 662-7829', '1970-03-15', 'male', '$2y$10$gbpA.jLLuHGhiTEVKfkjxeQdB1XVPrTAALULjNHb.PEulAt8SHV5.', 'cs', 'bachelor_in_information_technology_bit', 'B', '1', 'uploads/profiles/401.png', '2026-06-06 07:20:49'),
(409, 'teacher', 'Sir kumar', 'sir1@gmail.com', 'sir1', '9749722138', '2000-06-11', 'male', '$2y$10$QOPu1tsK9DGsMdUImDhguO/m359ryZ1SkAMVuzU05uaK6mDCC/50e', 'cs', NULL, NULL, NULL, 'uploads/profiles/409.png', '2026-06-12 07:33:22'),
(412, 'student', 'Tilak Tmg', 'tilaktmg1@gmail.com', 'tilaktmg1', '9749722138', '2000-06-10', 'male', '$2y$10$s8eRf8uPg6rUnW1H.rBSxeybI1V2sOKbkVgllsykr1Yj74u3HHyii', 'cs', 'bachelor_in_information_technology_bit', 'A', '1', 'uploads/profiles/412.png', '2026-06-12 09:10:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`session_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=358;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=619;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=413;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
