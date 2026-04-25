-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 25, 2026 at 12:45 PM
-- Server version: 8.0.17
-- PHP Version: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `meeting_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `room_id` int(10) UNSIGNED NOT NULL COMMENT 'รหัสห้องประชุม',
  `booking_date` date NOT NULL COMMENT 'วันที่จอง',
  `start_time` time NOT NULL COMMENT 'เวลาเริ่มต้น (เช่น 08:00:00)',
  `end_time` time NOT NULL COMMENT 'เวลาสิ้นสุด (เช่น 16:00:00)',
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'วัตถุประสงค์การจอง',
  `booked_by` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'ชื่อผู้จอง',
  `people` int(10) UNSIGNED NOT NULL DEFAULT '1' COMMENT 'จำนวนผู้เข้าร่วม',
  `tel` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'เบอร์โทรติดต่อ',
  `status` enum('confirmed','cancelled','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed' COMMENT 'สถานะการจอง',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `room_id`, `booking_date`, `start_time`, `end_time`, `purpose`, `booked_by`, `people`, `tel`, `status`, `created_at`) VALUES
(8, 1, '2026-04-23', '19:00:00', '20:00:00', 'tutoring', 'chonldada', 300, '0959551111', 'confirmed', '2026-04-23 07:30:09'),
(9, 1, '2026-04-23', '10:30:00', '12:30:00', 'tutoring', 'chonldada', 300, '0959551111', 'confirmed', '2026-04-23 14:32:23'),
(10, 1, '2026-04-24', '18:30:00', '20:00:00', 'NetSat tutoring', 'chon', 87, '0458996666', 'confirmed', '2026-04-24 04:57:29'),
(14, 2, '2026-04-24', '07:00:00', '08:30:00', 'ประชุมกลุ่มงาน', 'Testcase1', 20, '7894561233', 'confirmed', '2026-04-24 07:31:40'),
(15, 1, '2026-04-28', '08:30:00', '09:30:00', 'จัดการอบรม', 'Testcase6', 500, '5555555554', 'confirmed', '2026-04-24 07:36:06'),
(16, 1, '2026-04-24', '17:30:00', '18:00:00', 'ประชุมนักเรียน', 'Testcase7', 500, '5555555554', 'confirmed', '2026-04-24 07:37:16'),
(17, 5, '2026-04-28', '09:30:00', '10:30:00', 'ประชุมกลุ่มสาระการเรียนรู้', 'Testcase7', 1, '5555555554', 'confirmed', '2026-04-24 07:38:05'),
(18, 1, '2026-04-24', '12:00:00', '12:30:00', 'tutoring', 'Testcase11', 1, '5555555554', 'confirmed', '2026-04-24 07:39:53'),
(19, 1, '2026-04-25', '07:30:00', '09:30:00', 'ใช้ในการประเมิน', 'Testcase6', 500, '5555555554', 'confirmed', '2026-04-24 07:55:41');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ชื่อห้องประชุม',
  `capacity` int(10) UNSIGNED NOT NULL DEFAULT '0' COMMENT 'จำนวนคนที่รองรับ',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'รายละเอียดเพิ่มเติม',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'สถานะห้อง (1=ใช้งาน, 0=ปิดใช้งาน)',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `capacity`, `description`, `is_active`, `created_at`) VALUES
(1, 'ห้องประชุมชมพูชานัย', 3500, 'ห้องประชุมใหญ่ ชั้น 1', 1, '2026-04-23 04:26:42'),
(2, 'ห้องประชุมบุญรักษา', 20, 'ห้องประชุมกลาง ชั้น 2', 1, '2026-04-23 04:26:42'),
(3, 'ห้องประชุมศรีพรหม', 35, 'ห้องประชุมกลาง ชั้น 3', 1, '2026-04-23 04:26:42'),
(4, 'ห้องโสตทัศนศึกษา', 150, 'ห้องโสตทัศนศึกษา ชั้น 1', 1, '2026-04-23 04:26:42'),
(5, 'ห้องต้นคูณ', 0, 'ห้องประชุมเล็ก ชั้น 2', 1, '2026-04-23 04:26:42');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int(6) NOT NULL,
  `fullname` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `fullname`, `username`, `password_hash`) VALUES
(1, 'Admin 1', 'Admin@booking_TUNE', '$2y$10$CSHonUmQcGldu83Jt3aVmekxhNwuQFQzWOQOG/77GAKRcNoX1vSyq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_room_date` (`room_id`,`booking_date`),
  ADD KEY `idx_booking_date` (`booking_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
