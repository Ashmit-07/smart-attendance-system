-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2026 at 07:52 PM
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
-- Database: `attendance_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `total_classes` int(11) DEFAULT NULL,
  `classes_attended` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `subject`, `total_classes`, `classes_attended`) VALUES
(1, 201, 'Physics', 40, 32),
(2, 201, 'Chemistry', 42, 31),
(3, 201, 'Mathematics', 38, 28),
(4, 201, 'English', 35, 30),
(5, 201, 'Computer Science', 44, 38),
(6, 202, 'Physics', 40, 36),
(7, 202, 'Chemistry', 42, 39),
(8, 202, 'Mathematics', 38, 35),
(9, 202, 'English', 35, 33),
(10, 202, 'Computer Science', 44, 41),
(11, 203, 'Physics', 40, 25),
(12, 203, 'Chemistry', 42, 27),
(13, 203, 'Mathematics', 38, 24),
(14, 203, 'English', 35, 28),
(15, 203, 'Computer Science', 44, 30),
(16, 204, 'Physics', 40, 30),
(17, 204, 'Chemistry', 42, 34),
(18, 204, 'Mathematics', 38, 29),
(19, 204, 'English', 35, 32),
(20, 204, 'Computer Science', 44, 37),
(21, 205, 'Physics', 20, 19),
(22, 205, 'Chemistry', 25, 20),
(23, 205, 'Mathematics', 22, 21),
(24, 205, 'English', 25, 22),
(25, 205, 'Computer Science', 18, 15);

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `leave_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `leave_days` int(11) DEFAULT NULL,
  `reason_type` varchar(50) DEFAULT NULL,
  `urgency` varchar(20) DEFAULT NULL,
  `proof` varchar(10) DEFAULT NULL,
  `priority_score` int(11) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `proof_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_applications`
--

INSERT INTO `leave_applications` (`leave_id`, `student_id`, `subject`, `leave_days`, `reason_type`, `urgency`, `proof`, `priority_score`, `status`, `proof_file`) VALUES
(1, 201, 'Physics', 2, 'Medical', 'High', 'Yes', 9, 'Approved', 'medical_ashmit.pdf'),
(2, 201, 'Mathematics', 1, 'Personal', 'Medium', 'No', 5, 'Conditional', ''),
(3, 202, 'Chemistry', 1, 'Family', 'Low', 'No', 4, 'Absent', ''),
(4, 203, 'Physics', 3, 'Medical', 'High', 'Yes', 9, 'Approved', 'medical_anjani.pdf'),
(5, 203, 'Mathematics', 2, 'Personal', 'Medium', 'No', 5, 'Conditional', ''),
(6, 204, 'English', 1, 'Personal', 'Medium', 'No', 5, 'Conditional', ''),
(7, 204, 'Computer Science', 2, 'Family', 'Medium', 'Yes', 7, 'Conditional', 'proof_bhabadeep.pdf'),
(9, 201, 'Computer Science', 1, 'Family', 'Low', 'No', 4, 'Absent', ''),
(10, 201, 'Mathematics', 1, 'Medical', 'Low', 'No', 5, 'Conditional', ''),
(11, 201, 'Mathematics', 1, 'Medical', 'Low', 'No', 5, 'Conditional', ''),
(12, 201, 'Mathematics', 1, 'Medical', 'Low', 'No', 5, 'Conditional', ''),
(13, 201, 'Physics', 1, 'Medical', 'Low', 'No', 5, 'Conditional', '');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `department` varchar(50) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `password`, `department`, `semester`) VALUES
(201, 'Ashmit Pradhan', '1234', 'CSE', 3),
(202, 'Jestin Jaison', '1234', 'CSE', 3),
(203, 'Anjani Kumar', '1234', 'CSE', 3),
(204, 'Bhabadeep Behera', '1234', 'CSE', 3),
(205, 'test', '1234', 'CSE', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leave_applications`
--
ALTER TABLE `leave_applications`
  ADD PRIMARY KEY (`leave_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `leave_applications`
--
ALTER TABLE `leave_applications`
  MODIFY `leave_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
