-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2026 at 06:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` enum('Present','Absent','Leave') DEFAULT 'Present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `attendance_date`, `status`) VALUES
(1, 2, '2026-12-04', 'Absent'),
(2, 3, '2026-12-04', 'Present'),
(5, 3, '2026-12-13', 'Present'),
(6, 4, '2026-12-13', 'Present'),
(7, 5, '2026-12-13', 'Absent'),
(8, 6, '2026-12-13', 'Present'),
(9, 7, '2026-12-13', 'Present'),
(10, 8, '2026-12-13', 'Present'),
(11, 9, '2026-12-13', 'Present'),
(12, 10, '2026-12-13', 'Absent'),
(13, 11, '2026-12-13', 'Present'),
(14, 12, '2026-12-13', 'Present'),
(15, 13, '2026-12-13', 'Present'),
(16, 14, '2026-12-13', 'Present'),
(17, 15, '2026-12-13', 'Absent'),
(18, 13, '2026-12-17', 'Present'),
(19, 14, '2026-12-17', 'Present'),
(20, 15, '2026-12-17', 'Present'),
(21, 4, '2026-12-18', 'Present'),
(22, 5, '2026-12-18', 'Present'),
(23, 6, '2026-12-18', 'Leave');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `month` varchar(30) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `status` enum('Paid','Unpaid') DEFAULT 'Unpaid',
  `paid_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `month`, `amount`, `status`, `paid_date`, `created_at`) VALUES
(1, 2, 'january', 4900, 'Paid', '2026-12-07', '2026-12-07 10:00:52'),
(3, 3, 'january', 4000, 'Paid', '2026-12-13', '2026-12-13 11:32:23'),
(4, 4, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(5, 5, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(6, 6, 'January 2027', 1500, 'Unpaid', NULL, '2026-12-13 12:02:04'),
(7, 7, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(8, 8, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(9, 9, 'January 2027', 1500, 'Unpaid', NULL, '2026-12-13 12:02:04'),
(10, 10, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(11, 11, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(12, 12, 'January 2027', 1500, 'Unpaid', NULL, '2026-12-13 12:02:04'),
(13, 13, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(14, 14, 'January 2027', 1500, 'Paid', '2026-12-13', '2026-12-13 12:02:04'),
(15, 15, 'January 2027', 1500, 'Unpaid', NULL, '2026-12-13 12:02:04'),
(16, 5, 'january', 7000, 'Paid', '2026-12-17', '2026-12-17 17:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `message`, `created_at`) VALUES
(2, 'parent meeting', 'Parent-teacher meeting will be held on Saturday at 9 AM. All parents are requested to attend.', '2026-12-13 11:30:19'),
(3, 'Parents meetings', 'Parent- teacher meeting is cancel.', '2026-12-18 09:36:09');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `exam_name` varchar(50) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `marks` int(11) DEFAULT NULL,
  `total_marks` int(11) DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `exam_name`, `subject`, `marks`, `total_marks`, `created_at`) VALUES
(1, 2, 'Mid Term', 'English', 78, 100, '2026-12-04 19:13:19'),
(2, 3, 'Mid Term', 'English', 80, 100, '2026-12-04 19:13:56'),
(3, 4, 'Mid Term', 'Maths', 63, 100, '2026-12-13 12:02:04'),
(4, 5, 'Mid Term', 'Maths', 70, 100, '2026-12-13 12:02:04'),
(5, 6, 'Mid Term', 'Maths', 77, 100, '2026-12-13 12:02:04'),
(6, 7, 'Mid Term', 'Maths', 84, 100, '2026-12-13 12:02:04'),
(7, 8, 'Mid Term', 'Maths', 91, 100, '2026-12-13 12:02:04'),
(8, 9, 'Mid Term', 'Maths', 37, 100, '2026-12-13 12:02:04'),
(9, 10, 'Mid Term', 'Maths', 44, 100, '2026-12-13 12:02:04'),
(10, 11, 'Mid Term', 'Maths', 51, 100, '2026-12-13 12:02:04'),
(11, 12, 'Mid Term', 'Maths', 58, 100, '2026-12-13 12:02:04'),
(12, 13, 'Mid Term', 'Maths', 65, 100, '2026-12-13 12:02:04'),
(13, 14, 'Mid Term', 'Maths', 72, 100, '2026-12-13 12:02:04'),
(14, 15, 'Mid Term', 'Maths', 79, 100, '2026-12-13 12:02:04'),
(18, 4, 'Mid Term', 'English', 84, 100, '2026-12-13 12:02:04'),
(19, 5, 'Mid Term', 'English', 95, 100, '2026-12-13 12:02:04'),
(20, 6, 'Mid Term', 'English', 50, 100, '2026-12-13 12:02:04'),
(21, 7, 'Mid Term', 'English', 61, 100, '2026-12-13 12:02:04'),
(22, 8, 'Mid Term', 'English', 72, 100, '2026-12-13 12:02:04'),
(23, 9, 'Mid Term', 'English', 83, 100, '2026-12-13 12:02:04'),
(24, 10, 'Mid Term', 'English', 94, 100, '2026-12-13 12:02:04'),
(25, 11, 'Mid Term', 'English', 49, 100, '2026-12-13 12:02:04'),
(26, 12, 'Mid Term', 'English', 60, 100, '2026-12-13 12:02:04'),
(27, 13, 'Mid Term', 'English', 71, 100, '2026-12-13 12:02:04'),
(28, 14, 'Mid Term', 'English', 82, 100, '2026-12-13 12:02:04'),
(29, 15, 'Mid Term', 'English', 93, 100, '2026-12-13 12:02:04');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `gr_no` varchar(20) NOT NULL,
  `roll_no` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `class` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `gr_no`, `roll_no`, `name`, `class`, `phone`, `address`, `created_at`) VALUES
(3, 'GR-1003', '	101', 'Ali khan', 'Class 7', '03001234567', 'Islamabd', '2026-12-04 18:51:34'),
(4, 'GR-1004', '201', 'Ahmed Raza', 'Class 5', '03001110001', 'Islamabad', '2026-12-13 12:02:04'),
(5, 'GR-1005', '202', 'Fatima Noor', 'Class 5', '03001110002', 'Rawalpindi', '2026-12-13 12:02:04'),
(6, 'GR-1006', '203', 'Hamza Ali', 'Class 5', '03001110003', 'Islamabad', '2026-12-13 12:02:04'),
(7, 'GR-1007', '204', 'Ayesha Khan', 'Class 6', '03001110004', 'Rawalpindi', '2026-12-13 12:02:04'),
(8, 'GR-1008', '205', 'Usman Tariq', 'Class 6', '03001110005', 'Islamabad', '2026-12-13 12:02:04'),
(9, 'GR-1009', '206', 'Zainab Malik', 'Class 6', '03001110006', 'Islamabad', '2026-12-13 12:02:04'),
(10, 'GR-1010', '207', 'Bilal Ahmed', 'Class 7', '03001110007', 'Rawalpindi', '2026-12-13 12:02:04'),
(11, 'GR-1011', '208', 'Hira Saeed', 'Class 7', '03001110008', 'Islamabad', '2026-12-13 12:02:04'),
(12, 'GR-1012', '209', 'Omar Farooq', 'Class 7', '03001110009', 'Islamabad', '2026-12-13 12:02:04'),
(13, 'GR-1013', '210', 'Maryam Iqbal', 'Class 8', '03001110010', 'Rawalpindi', '2026-12-13 12:02:04'),
(14, 'GR-1014', '211', 'Daniyal Shah', 'Class 8', '03001110011', 'Islamabad', '2026-12-13 12:02:04'),
(15, 'GR-1015', '212', 'Sana Yousuf', 'Class 8', '03001110012', 'Islamabad', '2026-12-13 12:02:04'),
(16, 'GR-1016', '222', '222', 'Class 3', '', '', '2026-12-14 13:28:31');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `subject`, `phone`, `email`, `created_at`) VALUES
(1, 'Sir Ahmed', '	Maths', '	03001234567', 'ahmed@school.com', '2026-12-04 19:04:26'),
(2, 'Mis salma', 'English', '03001234567', 'Sara@school.com', '2026-12-04 19:05:26'),
(3, 'Miss Hina', 'Science', '03002220001', 'hina@school.com', '2026-12-13 12:02:04'),
(4, 'Sir Kamran', 'Urdu', '03002220002', 'kamran@school.com', '2026-12-13 12:02:04'),
(5, 'Miss Nadia', 'Computer', '03002220003', 'nadia@school.com', '2026-12-13 12:02:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','teacher','student') DEFAULT 'admin',
  `student_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `student_id`) VALUES
(1, 'Admin', 'admin@school.com', '$2y$10$jC3d9Elbj/PioIK5NNy15uu7hFxmmXxWp8EX0tMAvvrN/xfdHVqJq', 'admin', NULL),
(12, 'Ali khan', 'student@school.com', '$2y$10$Guqknx3eN9.aL/fXceWQ9.76X51Z5qZELyP0Y.I5jfP5SB4UPZ0TS', 'student', 4),
(16, 'Maryam Iqbal', 'Maryam.Iqal@schol.com', '$2y$10$rWbxACZBQ1n8eyVDd0SZA.VCoGoJfJiutxNDyEonrwV1MGdj8drD6', 'student', 13);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_att` (`student_id`,`attendance_date`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gr_no` (`gr_no`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
