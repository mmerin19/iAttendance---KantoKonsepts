-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 03:05 PM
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
-- Database: `kantokonsepts_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `attendance_id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `attendance_date` date NOT NULL,
  `time_in` timestamp NULL DEFAULT NULL,
  `time_out` timestamp NULL DEFAULT NULL,
  `status_in_id` int(11) DEFAULT NULL,
  `status_out_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`attendance_id`, `employee_id`, `attendance_date`, `time_in`, `time_out`, `status_in_id`, `status_out_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-03-31', '2026-06-02 14:34:23', '2026-06-02 14:35:47', 2, 1, '2026-03-31 14:34:23', '2026-03-31 14:35:47'),
(3, 1, '2026-04-01', '2026-06-01 22:33:15', '2026-06-01 22:33:29', 1, 1, '2026-03-31 22:33:15', '2026-03-31 22:33:29'),
(4, 1, '2026-04-01', '2026-06-02 00:32:39', '2026-06-02 00:32:52', 1, 1, '2026-04-01 00:32:39', '2026-04-01 00:32:52'),
(5, 1, '2026-04-01', '2026-06-02 00:32:57', '2026-06-02 00:33:07', 1, 1, '2026-04-01 00:32:57', '2026-04-01 00:33:07'),
(6, 1, '2026-04-01', '2026-06-02 03:37:27', '2026-06-02 03:37:28', 1, 1, '2026-04-01 03:37:27', '2026-04-01 03:37:28'),
(7, 1, '2026-04-01', '2026-06-02 03:37:29', NULL, 1, NULL, '2026-04-01 03:37:29', '2026-04-01 03:37:29'),
(9, 2, '2026-04-01', '2026-06-02 04:48:10', '2026-06-02 04:48:11', 5, NULL, '2026-04-01 04:48:10', '2026-04-01 04:48:11'),
(10, 2, '2026-04-27', '2026-06-02 05:39:04', '2026-06-02 05:52:44', 1, 1, '2026-04-27 05:39:04', '2026-04-27 05:52:44'),
(11, 1, '2026-04-27', '2026-06-02 05:40:12', NULL, 1, NULL, '2026-04-27 05:40:12', '2026-04-27 05:40:12'),
(12, 2, '2026-04-29', '2026-06-02 13:13:16', '2026-06-02 13:47:50', 4, NULL, '2026-04-29 13:13:16', '2026-04-29 13:47:50'),
(13, 1, '2026-04-29', '2026-06-02 13:18:03', '2026-06-02 13:47:19', 4, NULL, '2026-04-29 13:18:03', '2026-04-29 13:47:19'),
(14, 2, '2026-04-30', '2026-06-02 00:48:03', '2026-06-02 03:03:46', 4, NULL, '2026-04-30 00:48:03', '2026-04-30 03:03:46'),
(15, 1, '2026-04-30', '2026-06-02 01:37:50', '2026-06-02 03:03:04', 4, NULL, '2026-04-30 01:37:50', '2026-04-30 03:03:04'),
(16, 2, '2026-05-11', '2026-06-02 15:26:31', '2026-06-02 15:26:38', 4, NULL, '2026-05-11 15:26:31', '2026-05-11 15:26:38'),
(17, 1, '2026-05-12', '2026-06-02 08:21:44', NULL, 4, NULL, '2026-05-12 08:21:44', '2026-05-12 08:21:44'),
(18, 2, '2026-05-19', '2026-06-02 03:39:56', NULL, 4, NULL, '2026-05-19 03:39:56', '2026-05-19 03:39:56'),
(19, 1, '2026-05-19', '2026-06-02 07:27:41', NULL, 4, NULL, '2026-05-19 07:27:41', '2026-05-19 07:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `dashboard_labels`
--

CREATE TABLE `dashboard_labels` (
  `label_key` varchar(50) NOT NULL,
  `label_text` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dashboard_labels`
--

INSERT INTO `dashboard_labels` (`label_key`, `label_text`, `created_at`, `updated_at`) VALUES
('on_duty_today', 'ON-DUTY TODAY', '2026-06-02 11:05:52', '2026-06-02 11:05:52'),
('regular_staff', 'REGULAR STAFF', '2026-06-02 11:05:52', '2026-06-02 11:05:52'),
('system_admins', 'SYSTEM ADMINS', '2026-06-02 11:05:52', '2026-06-02 11:05:52'),
('total_personnel', 'TOTAL PERSONNEL', '2026-06-02 11:05:52', '2026-06-02 11:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(45) DEFAULT NULL,
  `last_name` varchar(45) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  `gender_id` int(11) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  `account_status_id` int(11) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'Staff',
  `date_hired` date DEFAULT NULL,
  `shift_start` time DEFAULT '08:00:00',
  `shift_end` time DEFAULT '17:00:00',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `username`, `password`, `first_name`, `last_name`, `email`, `gender_id`, `birthdate`, `address`, `position_id`, `account_status_id`, `role`, `date_hired`, `shift_start`, `shift_end`, `created_at`, `updated_at`) VALUES
(1, 'melvin_merin', '$2y$10$qUHLWfwRFJsdi0YkZzeb4OxC.9/bjvSIiMCHQ2.EHyqAM6hn7kr16', 'Melvin', 'Merin', NULL, 1, '2005-12-19', '123 Kanto St., Manila', 1, 1, 'Staff', '2026-01-15', '08:00:00', '17:00:00', '2026-03-31 08:24:09', '2026-06-02 10:45:11'),
(2, 'hspecter', '$2y$10$jF18DCw3c2SkbosV24WN4uXBHFxDocrKpmnlrSi0rJs0AaJuoEs1i', 'Harveyy', 'Specter', NULL, 1, '1970-04-18', 'Pearson Hardman Tower, NYC', 6, 1, 'Admin', '2026-02-01', '08:00:00', '17:00:00', '2026-03-31 09:59:58', '2026-06-02 10:45:11'),
(42, 'admin', '$2y$10$asYWjV/8ko4xjnYvScjzi.iOvIts/ItwgPbK4BfDFOQDJMfd9Bce.', 'Admin', 'User', NULL, NULL, NULL, NULL, 6, 1, 'Admin', NULL, '08:00:00', '17:00:00', '2026-04-20 15:03:51', '2026-04-23 03:20:57'),
(47, 'mmerin', '$2y$10$4gPOyoPbxvolgi1/Tb/EYOy0OM/21cNwMUCT4ldnlASh9vq8bHAcy', 'melvin', 'merin', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 4, 1, 'Admin', '2023-12-12', '08:34:00', '20:34:00', '2026-04-30 00:37:04', '2026-06-02 10:45:11'),
(67, 'acer lenovo', '2c1743a391305fbf367df8e4f069f9f9', 'irene', 'merin', 'melvinmerin121905@gmail.com', 2, '2026-04-06', 'pembo', 6, 1, 'Admin', '2026-04-11', '11:45:00', '23:45:00', '2026-04-30 03:45:44', '2026-06-02 10:45:11'),
(69, 'mm', 'db5498b36e1009f078144ff218de820e', 'manuel', 'merin', 'melvinmerin121905@gmail.com', 1, '2026-04-08', 'pembo', 4, 1, 'Admin', '2026-04-18', '00:11:00', '00:11:00', '2026-04-30 04:11:44', '2026-06-02 10:45:11'),
(70, 'marvin.merin', '5ebe2294ecd0e0f08eab7690d2a6ee69', 'marvin', 'merin', 'melvinmerin121905@gmail.com', 1, '2026-04-08', 'pembo', 6, 1, 'Admin', '2026-04-18', '12:14:00', '00:14:00', '2026-04-30 04:14:49', '2026-06-02 10:45:11'),
(74, 'merin.marvin', '21232f297a57a5a743894a0e4a801fc3', 'Marvin', 'Merin', 'mamerin.work@gmail.com', 1, '2026-04-15', 'pembo', 6, 1, 'Admin', '2026-04-16', '06:42:00', '18:42:00', '2026-04-30 10:43:17', '2026-06-02 10:45:11'),
(77, 'legion', '$argon2id$v=19$m=65536,t=4,p=1$NWJnZDRuWEx3NUI4TWs4Tw$nZZ8400JFpW0zcKLxAjgiQ0nIka5M8u+tVcl2kbHYm0', 'Marvin', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 6, 1, 'Admin', '2026-05-10', '11:35:00', '19:35:00', '2026-05-12 03:36:56', '2026-06-02 10:45:11'),
(79, 'juan dlcaaa', '$argon2id$v=19$m=65536,t=4,p=1$QnhFNWxxM2ZuaWVFTmtMQQ$AxgHG+q5btsvAfsxa8JaJOIIwmJ05kru9yYFYql4UXE', 'juans', 'dela cruzz', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 6, 1, 'Admin', '2026-05-12', '11:55:00', '19:55:00', '2026-05-12 03:55:29', '2026-06-02 10:45:11'),
(80, 'acer tuf', '$argon2id$v=19$m=65536,t=4,p=1$eFUzZjE0Q1gvVnpPS3ROZQ$o1bqr42hYQiA/9p0ekt5vk6zeyvS8IN56J5dAnF/pac', 'Marvin', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 6, 1, 'Admin', '2025-06-20', '10:12:00', '18:12:00', '2026-05-14 02:13:45', '2026-06-02 10:45:11'),
(82, 'acer tuffff', '$argon2id$v=19$m=65536,t=4,p=1$Z1dGL2dBR2dsZGtRbS80cA$YhS99cO9B4tr1HwS9dqknFEGMK66lx2uus4U0yE1aMU', 'Marvin', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 4, 1, 'Admin', '2025-06-20', '11:51:00', '19:51:00', '2026-05-14 03:52:46', '2026-06-02 10:45:11'),
(83, 'acer tufffffffdd', '$argon2id$v=19$m=65536,t=4,p=1$RHQ5bkY3enBFdm5HMnZ4cQ$s0Y5EwkzACtI1RDpskvKkJfOQSW4qeDPeqyAuiR67vw', 'Marvin', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 6, 1, 'Admin', '2025-06-20', '21:04:00', '05:04:00', '2026-05-17 13:04:29', '2026-06-02 10:45:11'),
(85, 'acer tufffffffddn', '$argon2id$v=19$m=65536,t=4,p=1$NmhFb095RzJKOUl1bG4yeg$4TJkZctdJTARdy+tI34qVZMYctI/j5QLOvzU+Bzfx6g', 'Marvin', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 6, 1, 'Admin', '2023-07-18', '12:00:00', '20:00:00', '2026-05-18 04:02:03', '2026-06-02 10:45:11'),
(86, 'acer tufffffffddkj', '$argon2id$v=19$m=65536,t=4,p=1$RWdNcGNOZVp2aHo3Nzd4UA$l79k36rrPtkLFS0IvIuIKexvh7E+w9iIMQTiSCJx9K8', 'Mike', 'Rosss', 'melvinmerin121905@gmail.com', 1, '2008-06-10', 'pembo', 6, 1, 'Admin', '2024-06-12', '12:22:00', '20:22:00', '2026-05-18 04:23:48', '2026-06-02 10:45:11'),
(87, 'acer tufffffffddkjK', '$argon2id$v=19$m=65536,t=4,p=1$ZnBGM0RIREFrRVBYTmp4VQ$+CFFXZqRuiJoNXjTMjipHQnsUpJAeOxwmTBAttxCH90', 'Mike', 'Rosss', 'melvinmerin121905@gmail.com', 1, '2008-06-10', 'pembo', 4, 1, 'Admin', '2024-06-12', '12:47:00', '20:47:00', '2026-05-18 04:47:11', '2026-06-02 10:45:11'),
(88, 'acer tufffffffddkjKaa', '$argon2id$v=19$m=65536,t=4,p=1$VXh2WDdDdXlVN1ZYM1VVUA$Kb5D7Fdls9dIK/l4wZa7BoX35r9RWY4TXDWKO9CN9uM', 'Mike', 'Rosss', 'melvinmerin121905@gmail.com', 1, '2008-06-10', 'pembo', 4, 1, 'Admin', '2024-06-12', '11:37:00', '19:37:00', '2026-05-19 03:37:19', '2026-06-02 10:45:11'),
(89, 'enjnirem', '$argon2id$v=19$m=65536,t=4,p=1$LmJpeXhWeXZqUnEvMXloMA$D3dp0rXIakh47LLIw+ucWDC3tkXwcf6vJIz/uVC/3Ds', 'Jenylyn', 'Roma', 'jenylynroma@gmail.com', 2, '2005-11-26', 'Dominga, Malate, Manila', 2, 1, 'Staff', '2026-05-19', '15:24:00', '23:24:00', '2026-05-19 07:25:36', '2026-06-02 10:45:11'),
(91, 'acer tufffffffdda', '$argon2id$v=19$m=65536,t=4,p=1$WldGSktmcEpSOElKNTdxTw$IOnprNELlPWHb/RrrgPVVHfKbXk8I17yghWl9i6l3xc', 'spencer', 'Specter', 'melvinmerin121905@gmail.com', 1, '2005-12-19', '', 6, 1, 'Admin', '2026-06-02', '18:38:00', '02:38:00', '2026-06-02 10:39:12', '2026-06-02 12:24:53'),
(92, 'acer tufffffffddaa', '$argon2id$v=19$m=65536,t=4,p=1$L3diWG1QRk43ejdJWGJ5Rw$FZtjWFyh8j5uQNdaMkBgCiseVK3uVnaaK/1nm0JqzGE', 'Marvinns', 'Specters', 'melvinmerin121905@gmail.com', 1, '2005-12-19', 'pembo', 4, 1, 'Admin', '2026-06-02', '20:25:00', '04:25:00', '2026-06-02 12:25:50', '2026-06-02 12:25:50');

-- --------------------------------------------------------

--
-- Table structure for table `genders`
--

CREATE TABLE `genders` (
  `gender_id` int(11) NOT NULL,
  `gender_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genders`
--

INSERT INTO `genders` (`gender_id`, `gender_name`) VALUES
(1, 'Male'),
(2, 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `position_id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`position_id`, `position_name`, `created_at`, `updated_at`) VALUES
(1, 'Software Engineer', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(2, 'Senior Full Stack Developer', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(3, 'UI/UX Designer', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(4, 'Product Manager', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(5, 'QA Engineer', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(6, 'System Administrator', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(7, 'IT Support Specialist', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(8, 'Data Analyst', '2026-03-31 08:24:08', '2026-03-31 08:24:08');

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `status_id` int(11) NOT NULL,
  `status_name` varchar(50) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`status_id`, `status_name`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Active', 1, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(2, 'Inactive', 1, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(3, 'On-Time', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(4, 'Late', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(5, 'Early Out', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(6, 'Overtime', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(7, 'Complete', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(8, 'Undertime', 2, '2026-03-31 08:24:08', '2026-03-31 08:24:08');

-- --------------------------------------------------------

--
-- Table structure for table `status_categories`
--

CREATE TABLE `status_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status_categories`
--

INSERT INTO `status_categories` (`category_id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'account', '2026-03-31 08:24:08', '2026-03-31 08:24:08'),
(2, 'attendance', '2026-03-31 08:24:08', '2026-03-31 08:24:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `status_in_id` (`status_in_id`),
  ADD KEY `status_out_id` (`status_out_id`),
  ADD KEY `attendance_ibfk_1` (`employee_id`);

--
-- Indexes for table `dashboard_labels`
--
ALTER TABLE `dashboard_labels`
  ADD PRIMARY KEY (`label_key`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `position_id` (`position_id`),
  ADD KEY `account_status_id` (`account_status_id`),
  ADD KEY `fk_employees_genders` (`gender_id`);

--
-- Indexes for table `genders`
--
ALTER TABLE `genders`
  ADD PRIMARY KEY (`gender_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`position_id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`status_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `status_categories`
--
ALTER TABLE `status_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `genders`
--
ALTER TABLE `genders`
  MODIFY `gender_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `status_categories`
--
ALTER TABLE `status_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_ibfk_2` FOREIGN KEY (`status_in_id`) REFERENCES `statuses` (`status_id`),
  ADD CONSTRAINT `attendances_ibfk_3` FOREIGN KEY (`status_out_id`) REFERENCES `statuses` (`status_id`);

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`position_id`) REFERENCES `positions` (`position_id`),
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`account_status_id`) REFERENCES `statuses` (`status_id`),
  ADD CONSTRAINT `fk_employees_genders` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`gender_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `statuses`
--
ALTER TABLE `statuses`
  ADD CONSTRAINT `statuses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `status_categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
