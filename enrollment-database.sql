-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2024 at 05:04 PM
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
-- Database: `enrollment`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'main admin',
  `status` varchar(50) NOT NULL,
  `last_online` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`, `name`, `role`, `status`, `last_online`) VALUES
(12, 'admin@admin', '$2y$10$frUAgRg6qVwWSaWLK/nzjuz8g/h3jel.o7OtOi/OpbpP3.rqc6dEm', 'balot', 'main admin', 'Offline', '2024-04-25 10:44:56'),
(17, 'sad12@gmail.com', '$2y$10$.ibSyL5ToQI0ksT3azULEOhhEwmSqWV9tKGeEKnAedG98JjuAyPri', 'balotpenoy', 'admin', 'Offline', '2024-04-28 02:56:42');

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `log_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`) VALUES
(1, 'Science, Technology, Engineering and Mathematics'),
(2, 'Humanities and Social Science'),
(3, 'General Academic Strand'),
(4, 'Accountancy, Business and Management'),
(5, 'Information Communication and Technology'),
(6, 'Home Economics');

-- --------------------------------------------------------

--
-- Table structure for table `official_enrolled`
--

CREATE TABLE `official_enrolled` (
  `student_id` int(11) NOT NULL,
  `lrn` varchar(255) DEFAULT NULL,
  `fn` varchar(255) DEFAULT NULL,
  `mn` varchar(255) DEFAULT NULL,
  `ln` varchar(255) DEFAULT NULL,
  `cs` varchar(255) DEFAULT NULL,
  `mobilenum` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `gen` varchar(10) DEFAULT NULL,
  `ny` varchar(255) DEFAULT NULL,
  `rn` varchar(255) DEFAULT NULL,
  `pb` varchar(255) DEFAULT NULL,
  `resadd` varchar(255) DEFAULT NULL,
  `bd` date DEFAULT NULL,
  `fathername` varchar(255) DEFAULT NULL,
  `fatheroccu` varchar(255) DEFAULT NULL,
  `mothername` varchar(255) DEFAULT NULL,
  `motheroccu` varchar(255) DEFAULT NULL,
  `ng` varchar(255) DEFAULT NULL,
  `contactnum` varchar(20) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `submission_time` datetime NOT NULL,
  `status` varchar(20) NOT NULL,
  `schadd` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `gradeLevel` varchar(50) NOT NULL,
  `mfe` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `official_enrolled`
--

INSERT INTO `official_enrolled` (`student_id`, `lrn`, `fn`, `mn`, `ln`, `cs`, `mobilenum`, `email`, `gen`, `ny`, `rn`, `pb`, `resadd`, `bd`, `fathername`, `fatheroccu`, `mothername`, `motheroccu`, `ng`, `contactnum`, `admission_date`, `course_id`, `submission_time`, `status`, `schadd`, `image_url`, `gradeLevel`, `mfe`) VALUES
(21, '123957338821', 'ASD', 'ASSD', 'ASD', 'Married', 'N/A', 'dogcat@gmail.com', 'Male', 'Male', 'asds', 'asd', 'asd', '1993-12-01', 'N/A', 'N/A', 'SDAS', 'ASD', 'SAD', 'SAD', '2024-04-09', 2, '2024-04-09 15:55:38', 'Enrolled', 'N/A', 'IMG-6615650ab43605.09748466.jpg', '12', 'PURE ONLINE'),
(26, '105367110051', 'sad', 'sad', 'asd', 'Single', 'na', 'sad@gmail.com', 'Male', 'Male', 'as', 'as', 'sa', '2001-12-03', 'na', 'na', 'na', 'na', 'na', 'na', '2024-04-10', 3, '2024-04-10 08:58:25', 'Enrolled', 'na', 'IMG-661654c8c71226.60793992.jpg', '11', 'BLENDED LEARNING'),
(39, '136551140209', 'sad', 'saad', 'sad', 'Single', 'sad', 'secret@gmail.com', 'Male', 'sad', 'sad', 'sad', 'asd', '2005-12-06', 'sad', 'sad', 'sad', 'sad', 'asd', 'sad', '2024-04-12', 3, '2024-04-12 10:16:29', 'Enrolled', 'sad', 'IMG-66190a4ae1f9d4.05477554.jpg', '11', 'MODULAR');

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `student_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `grade_level` varchar(255) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `ln` varchar(255) DEFAULT NULL,
  `fn` varchar(255) DEFAULT NULL,
  `mn` varchar(255) DEFAULT NULL,
  `bd` date DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gen` varchar(10) DEFAULT NULL,
  `cs` varchar(255) DEFAULT NULL,
  `pb` varchar(255) DEFAULT NULL,
  `ny` varchar(255) DEFAULT NULL,
  `rn` varchar(255) DEFAULT NULL,
  `mobilenum` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `resadd` varchar(255) DEFAULT NULL,
  `schadd` varchar(255) DEFAULT NULL,
  `fathername` varchar(255) DEFAULT NULL,
  `fatheroccu` varchar(255) DEFAULT NULL,
  `mothername` varchar(255) DEFAULT NULL,
  `motheroccu` varchar(255) DEFAULT NULL,
  `ng` varchar(255) DEFAULT NULL,
  `contactnum` varchar(20) DEFAULT NULL,
  `lrn` bigint(255) NOT NULL,
  `submission_time` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `mfe` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `official_enrolled`
--
ALTER TABLE `official_enrolled`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD PRIMARY KEY (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `official_enrolled`
--
ALTER TABLE `official_enrolled`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `student_info`
--
ALTER TABLE `student_info`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `official_enrolled`
--
ALTER TABLE `official_enrolled`
  ADD CONSTRAINT `official_enrolled_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
