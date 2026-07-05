-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2026 at 03:57 PM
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
-- Database: `barangay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `date_posted` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Active','Archived') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `date_posted`, `status`) VALUES
(1, 'Barangay General Assembly', 'Magkakaroon po ng pagpupulong ang ating barangay ngayong dumarating na Sabado ukol sa mga bagong proyekto sa kaligtasan.', '2026-06-29 13:34:16', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `created_at`) VALUES
(1, 2, 'Login', 'User successfully logged into the system.', '::1', '2026-06-29 04:23:33'),
(2, 2, 'Logout', 'User logged out from the system.', '::1', '2026-06-29 06:23:29'),
(3, 2, 'Login', 'User successfully logged into the system.', '::1', '2026-06-29 06:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `blotters`
--

CREATE TABLE `blotters` (
  `id` int(11) NOT NULL,
  `case_number` varchar(50) NOT NULL,
  `complainant_name` varchar(255) NOT NULL,
  `respondent_name` varchar(255) NOT NULL,
  `incident_type` varchar(100) NOT NULL,
  `incident_date` date NOT NULL,
  `incident_time` time NOT NULL,
  `location` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `status` enum('Pending','Settled','Referred to Court','Dismissed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blotters`
--

INSERT INTO `blotters` (`id`, `case_number`, `complainant_name`, `respondent_name`, `incident_type`, `incident_date`, `incident_time`, `location`, `details`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CASE-2026-00001', 'Jeralyn Mondijar', 'Knickosh Federis', 'Theft / Robbery (Pagnanakaw)', '2026-05-01', '12:10:00', '98a Pineapple rd.', 'ninakawan nya ako ng selpon pati puso ko ninakaw nya kaya mahal ko na sya mwhehe', 'Pending', '2026-06-29 11:04:15', '2026-07-02 09:30:35');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `certificate_no` varchar(50) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `certificate_type` enum('Barangay Clearance','Certificate of Residency','Certificate of Indigency','Business Clearance','Good Moral') NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `or_number` varchar(50) DEFAULT NULL,
  `issued_by` varchar(100) NOT NULL,
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `certificate_no`, `resident_id`, `certificate_type`, `purpose`, `amount_paid`, `or_number`, `issued_by`, `issued_at`) VALUES
(1, 'CERT-2026-00001', 1, 'Certificate of Residency', 'job application', 50.00, '00001', 'admin2', '2026-06-29 10:37:44'),
(2, 'CERT-2026-00002', 4, 'Business Clearance', 'permit for business', 50.00, 'OR-2026-10002', 'admin2', '2026-06-29 14:56:46');

-- --------------------------------------------------------

--
-- Table structure for table `certificate_history`
--

CREATE TABLE `certificate_history` (
  `id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `certificate_type` varchar(100) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `reference_number` varchar(100) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `or_number` varchar(100) DEFAULT NULL,
  `issued_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificate_history`
--

INSERT INTO `certificate_history` (`id`, `resident_id`, `certificate_type`, `purpose`, `reference_number`, `amount_paid`, `or_number`, `issued_by`, `created_at`) VALUES
(1, 1, 'Barangay Clearance', 'financial assistance', 'BRGY-2026-00001', 0.00, NULL, 2, '2026-06-29 16:42:48'),
(2, 4, 'Barangay Clearance', 'Employment', 'BRGY-2026-00004', 0.00, NULL, 2, '2026-06-30 17:38:37'),
(3, 3, 'Certificate of Residency', 'scholarship', 'RES-2026-00003', 0.00, NULL, 2, '2026-06-30 18:42:31'),
(4, 1, 'Certificate of Indigency', 'scholar', 'IND-2026-00001', 0.00, NULL, 2, '2026-07-02 09:13:03'),
(5, 1, 'Certificate of Residency', 'scholar', 'RES-2026-00001', 0.00, NULL, 2, '2026-07-02 09:31:04'),
(6, 5, 'Barangay Clearance', 'medical', 'BRGY-2026-00005', 0.00, NULL, 2, '2026-07-05 13:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `households`
--

CREATE TABLE `households` (
  `id` int(11) NOT NULL,
  `household_number` varchar(50) NOT NULL,
  `head_id` int(11) DEFAULT NULL,
  `address` text NOT NULL,
  `purok` varchar(50) NOT NULL,
  `income` decimal(10,2) DEFAULT 0.00,
  `house_type` varchar(100) DEFAULT NULL,
  `water_source` varchar(100) DEFAULT NULL,
  `electricity` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `households`
--

INSERT INTO `households` (`id`, `household_number`, `head_id`, `address`, `purok`, `income`, `house_type`, `water_source`, `electricity`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 'HH-2026-67622', 1, '98-a Pineapple rd.', 'n/a', 15000.00, 'Semi-Concrete', 'Pipe Connected (Maynilad/Manila Water)', 'Legal Meter Connection', '', '2026-06-29 10:36:34', '2026-06-29 10:36:34'),
(2, 'HH-2026-22957', 5, '11 tonsuya st.', 'n/a', 20000.00, 'Concrete', 'maynilad', 'meralco', '', '2026-07-01 18:08:09', '2026-07-01 18:08:09'),
(3, 'HH-2026-99566', 1, '98-a Pineapple rd.', 'n/a', 10000.00, 'Concrete', 'maynilad', 'meralco', '', '2026-07-05 13:37:03', '2026-07-05 13:37:03');

-- --------------------------------------------------------

--
-- Table structure for table `household_members`
--

CREATE TABLE `household_members` (
  `id` int(11) NOT NULL,
  `household_id` int(11) NOT NULL,
  `resident_id` int(11) NOT NULL,
  `relationship` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `household_members`
--

INSERT INTO `household_members` (`id`, `household_id`, `resident_id`, `relationship`) VALUES
(1, 3, 1, 'Head of the Family');

-- --------------------------------------------------------

--
-- Table structure for table `officials`
--

CREATE TABLE `officials` (
  `id` int(11) NOT NULL,
  `fullname` varchar(150) NOT NULL,
  `position` varchar(100) NOT NULL,
  `committee` varchar(100) DEFAULT 'N/A',
  `contact` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default-user.png',
  `term_start` date NOT NULL,
  `term_end` date NOT NULL,
  `status` enum('Active','Archived') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officials`
--

INSERT INTO `officials` (`id`, `fullname`, `position`, `committee`, `contact`, `email`, `photo`, `term_start`, `term_end`, `status`, `created_at`) VALUES
(1, 'KNICKOSH FEDERIS', 'SK Chairman', 'Committee on Finance', '09672145533', 'knickoshfederis11@gmail.com', 'OFFICIAL_1782733403.jpg', '2020-09-11', '2029-09-11', 'Active', '2026-06-29 11:43:23');

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` int(11) NOT NULL,
  `resident_number` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `birth_date` date NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `civil_status` varchar(50) NOT NULL,
  `religion` varchar(100) DEFAULT NULL,
  `nationality` varchar(100) DEFAULT 'Filipino',
  `occupation` varchar(100) DEFAULT 'Unemployed',
  `contact_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `house_number` varchar(50) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `purok` varchar(50) NOT NULL,
  `citizenship` varchar(100) NOT NULL DEFAULT 'Filipino',
  `barangay` varchar(100) DEFAULT 'Barangay Central',
  `municipality` varchar(100) DEFAULT 'City',
  `province` varchar(100) DEFAULT 'Metro Manila',
  `zipcode` varchar(10) DEFAULT '1400',
  `voter_status` enum('Registered','Not Registered') DEFAULT 'Not Registered',
  `pwd_status` enum('Yes','No') DEFAULT 'No',
  `senior_status` enum('Yes','No') DEFAULT 'No',
  `solo_parent` enum('Yes','No') DEFAULT 'No',
  `status` enum('Active','Inactive','Deceased') DEFAULT 'Active',
  `photo` varchar(255) DEFAULT 'default-user.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `resident_number`, `first_name`, `middle_name`, `last_name`, `suffix`, `birth_date`, `gender`, `civil_status`, `religion`, `nationality`, `occupation`, `contact_number`, `email`, `house_number`, `street`, `purok`, `citizenship`, `barangay`, `municipality`, `province`, `zipcode`, `voter_status`, `pwd_status`, `senior_status`, `solo_parent`, `status`, `photo`, `created_at`, `updated_at`) VALUES
(1, '', 'KNICKOSH', '', 'FEDERIS', NULL, '2003-09-11', 'Male', 'Single', NULL, 'Filipino', 'Unemployed', NULL, NULL, NULL, NULL, '98-a Pineapple rd.', 'Filipino', 'Potrero', 'City', 'Metro Manila', '1400', 'Registered', 'No', 'No', 'No', 'Active', 'default-user.png', '2026-06-29 10:05:36', '2026-06-29 10:14:27'),
(3, 'RES-2026-0002', 'lorens', '', 'briones', NULL, '1980-12-25', 'Female', 'Legally Separated', NULL, 'Filipino', 'Unemployed', NULL, NULL, NULL, NULL, 'purok 2', 'Filipino', 'North Fairview', 'City', 'Metro Manila', '1400', '', 'Yes', 'No', 'Yes', 'Active', 'default-user.png', '2026-06-29 14:51:06', '2026-06-29 14:51:06'),
(4, 'RES-2026-0004', 'Jeralyn', '', 'Mondijar', NULL, '1954-08-15', 'Female', 'Married', NULL, 'Filipino', 'Unemployed', NULL, NULL, NULL, NULL, '-', 'Filipino', 'Balantay', 'City', 'Metro Manila', '1400', 'Registered', 'No', 'No', 'Yes', 'Active', 'default-user.png', '2026-06-29 14:55:06', '2026-06-29 14:55:06'),
(5, 'RES-2026-0005', 'Johnwilly', '', 'Montinola', NULL, '1989-06-20', 'Female', 'Single', NULL, 'Filipino', 'Unemployed', NULL, NULL, NULL, NULL, 'n/a', 'Filipino', 'Tonsuya', 'City', 'Metro Manila', '1400', 'Registered', 'Yes', 'No', 'No', 'Active', 'default-user.png', '2026-07-01 18:06:48', '2026-07-01 18:06:48');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `created_at`) VALUES
(1, 'Admin', 'Full Access to all modules and user management.', '2026-06-29 04:07:19'),
(2, 'Secretary', 'Manage residents, certificates, blotters, and reports.', '2026-06-29 04:07:19'),
(3, 'Encoder', 'Add and edit resident details. No deletion privileges.', '2026-06-29 04:07:19');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `barangay_name` varchar(150) NOT NULL,
  `municipality` varchar(150) NOT NULL,
  `province` varchar(150) NOT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `email_address` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Error reading data for table barangay_db.system_settings: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `barangay_db`.`system_settings`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `username`, `password`, `first_name`, `last_name`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', '$2y$10$mR1WvB7FvIepO4.ePj/K/.2RzM79G77KIDKqSOnN9FWh4U26PZg3G', 'Juan', 'Dela Cruz', 'admin@barangay.gov.ph', 'active', '2026-06-29 04:07:19', '2026-06-29 04:07:19'),
(2, 1, 'admin2', '$2y$10$gKwCERcG/w53tfDeGWNDbuHiGgz.uM0PFv.X/Sra8UHnvkxTBIhS6', 'Developer', 'Admin', 'dev@barangay.gov.ph', 'active', '2026-06-29 04:22:54', '2026-06-29 13:21:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `blotters`
--
ALTER TABLE `blotters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `case_number` (`case_number`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_no` (`certificate_no`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `certificate_history`
--
ALTER TABLE `certificate_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference_number` (`reference_number`),
  ADD KEY `resident_id` (`resident_id`);

--
-- Indexes for table `households`
--
ALTER TABLE `households`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `household_number` (`household_number`),
  ADD KEY `fk_household_head` (`head_id`);

--
-- Indexes for table `household_members`
--
ALTER TABLE `household_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resident_id` (`resident_id`),
  ADD KEY `household_id` (`household_id`);

--
-- Indexes for table `officials`
--
ALTER TABLE `officials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resident_number` (`resident_number`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blotters`
--
ALTER TABLE `blotters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `certificate_history`
--
ALTER TABLE `certificate_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `households`
--
ALTER TABLE `households`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `household_members`
--
ALTER TABLE `household_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `officials`
--
ALTER TABLE `officials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `certificate_history`
--
ALTER TABLE `certificate_history`
  ADD CONSTRAINT `certificate_history_ibfk_1` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`);

--
-- Constraints for table `households`
--
ALTER TABLE `households`
  ADD CONSTRAINT `fk_household_head` FOREIGN KEY (`head_id`) REFERENCES `residents` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `household_members`
--
ALTER TABLE `household_members`
  ADD CONSTRAINT `household_members_ibfk_1` FOREIGN KEY (`household_id`) REFERENCES `households` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `household_members_ibfk_2` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
