-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2023 at 07:02 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `regina_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_addons`
--

CREATE TABLE `tbl_addons` (
  `addon_id` int(11) NOT NULL,
  `addon_name` varchar(100) NOT NULL,
  `addon_price` double NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `addon_desc` varchar(200) NOT NULL,
  `category` varchar(100) NOT NULL COMMENT 'beverage, foods, amenities, services, items',
  `addon_img` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_addons`
--

INSERT INTO `tbl_addons` (`addon_id`, `addon_name`, `addon_price`, `quantity`, `status`, `addon_desc`, `category`, `addon_img`) VALUES
(2, 'Hotdogs', 20, 99, 'Available', 'Jimbo', 'Foods', 'uploads/image_657afd7b2c575.png'),
(3, 'Tanduay Light', 200, 100, 'Available', 'Makaeheilong', 'Beverage', 'uploads/image_657c40b55b120.png'),
(4, 'Fishball', 30, 101, 'Available', 'Lami', 'Foods', 'uploads/image_657b41e915acd.gif');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `cp` varchar(100) NOT NULL,
  `guest_count` int(11) NOT NULL,
  `c_in_date` date NOT NULL,
  `c_in_time` time NOT NULL,
  `c_out_date` date NOT NULL,
  `c_out_time` time NOT NULL,
  `room_id` bigint(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL,
  `reference_num` varchar(100) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `name`, `address`, `cp`, `guest_count`, `c_in_date`, `c_in_time`, `c_out_date`, `c_out_time`, `room_id`, `category`, `email`, `status`, `reference_num`, `total_price`) VALUES
(1, 'Jimboy', 'Sample City', '09000000000', 3, '2023-12-16', '00:50:00', '2023-12-17', '02:09:15', 1, 'Full Payment', 'guest@example.com', 'Checked Out', '78788', 100.00),
(2, 'Jimboy', 'Sample City', '09000000000', 3, '2023-12-16', '21:54:00', '2023-12-17', '01:50:28', 23, 'Walk-In', '', 'Checked Out', '', 392.00),
(3, 'Jimboy', 'Sample City', '09000000000', 3, '2023-12-16', '22:27:00', '2023-12-17', '00:00:00', 9, 'Full Payment', 'guest@example.com', 'Confirmed', '31313131', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase`
--

CREATE TABLE `tbl_purchase` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `addon_id` int(11) NOT NULL,
  `addon_name` varchar(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(11,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase`
--

INSERT INTO `tbl_purchase` (`id`, `room_id`, `addon_id`, `addon_name`, `quantity`, `price`) VALUES
(1, 1, 3, 'Tanduay Light', 2, 200.00),
(2, 1, 2, 'Hotdogs', 3, 20.00),
(3, 1, 2, 'Hotdogs', 2, 20.00),
(4, 1, 3, 'Tanduay Light', 3, 200.00),
(5, 1, 4, 'Fishball', 3, 30.00),
(9, 23, 2, 'Hotdogs', 1, 20.00),
(10, 23, 3, 'Tanduay Light', 1, 200.00),
(11, 23, 4, 'Fishball', 1, 30.00),
(12, 9, 2, 'Hotdogs', 1, 20.00),
(13, 9, 3, 'Tanduay Light', 1, 200.00),
(14, 9, 4, 'Fishball', 1, 30.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_room`
--

CREATE TABLE `tbl_room` (
  `room_id` bigint(20) NOT NULL,
  `room_category` varchar(100) NOT NULL,
  `room_num` varchar(100) NOT NULL,
  `room_price` int(11) NOT NULL,
  `room_guestcount` int(11) NOT NULL,
  `status` varchar(100) NOT NULL COMMENT '0 - available\r\n1 - occupied\r\n2 - reserved',
  `room_desc` varchar(100) NOT NULL,
  `room_image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_room`
--

INSERT INTO `tbl_room` (`room_id`, `room_category`, `room_num`, `room_price`, `room_guestcount`, `status`, `room_desc`, `room_image`) VALUES
(1, 'Standard', '501', 300, 3, 'Available', 'Malamig', 'uploads/image_657c94191da97.png'),
(3, 'Deluxe', '555', 0, 0, 'Confirmed', '', ''),
(4, 'Gold', '305', 0, 0, 'Occupied', '', ''),
(5, 'Standard', '111', 0, 0, 'Unavailable', '', ''),
(6, 'Standard', '1001', 0, 0, 'Occupied', '', ''),
(7, 'VIP', '100', 0, 0, 'Occupied', '', ''),
(8, 'Standard', '101', 0, 0, 'Occupied', '', ''),
(9, 'Silver', '1111', 0, 0, 'Occupied', '', ''),
(23, 'Standard', '508', 1000, 3, 'Occupied', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'password_hash() output, never plain text',
  `role` varchar(20) NOT NULL DEFAULT 'client' COMMENT 'admin | client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

-- Demo accounts only (see README): demo_admin / DemoAdmin123, demo_client / DemoClient123
INSERT INTO `tbl_users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'demo_admin', '$2y$10$fVNSYjm0CMViOAYgh3rio.PzXDOTFEFSIg.Dk5UjXbwCxIv9sVocK', 'admin'),
(2, 'demo_client', '$2y$10$4Nm8jUkh8fw.yE9P3j/DheHlXTjRRcBiSnRYGEH29lCfZri04Pr/m', 'client');

-- --------------------------------------------------------

--
-- Table structure for table `temp_purchase`
--

CREATE TABLE `temp_purchase` (
  `temp_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `addon_id` int(11) NOT NULL,
  `addon_name` varchar(20) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(11,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_addons`
--
ALTER TABLE `tbl_addons`
  ADD PRIMARY KEY (`addon_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_purchase`
--
ALTER TABLE `tbl_purchase`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_room`
--
ALTER TABLE `tbl_room`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uniq_username` (`username`);

--
-- Indexes for table `temp_purchase`
--
ALTER TABLE `temp_purchase`
  ADD PRIMARY KEY (`temp_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_addons`
--
ALTER TABLE `tbl_addons`
  MODIFY `addon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_purchase`
--
ALTER TABLE `tbl_purchase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_room`
--
ALTER TABLE `tbl_room`
  MODIFY `room_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `temp_purchase`
--
ALTER TABLE `temp_purchase`
  MODIFY `temp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
