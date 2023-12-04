-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2023 at 04:49 AM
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
-- Table structure for table `tbl_amenities`
--

CREATE TABLE `tbl_amenities` (
  `amenities_id` int(11) NOT NULL,
  `amenities_name` varchar(100) NOT NULL,
  `amenities_price` double NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_amenities`
--

INSERT INTO `tbl_amenities` (`amenities_id`, `amenities_name`, `amenities_price`, `status`) VALUES
(1, 'Swimming', 99, 'Unavailable'),
(2, 'Swimming', 70, 'Available'),
(3, 'Hiking', 10001, 'Available');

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
  `c_out_date` date NOT NULL,
  `room_id` bigint(100) NOT NULL,
  `amenities` varchar(100) NOT NULL,
  `foods` varchar(100) NOT NULL,
  `items` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `name`, `address`, `cp`, `guest_count`, `c_in_date`, `c_out_date`, `room_id`, `amenities`, `foods`, `items`, `category`) VALUES
(1, 'Jim', 'Libas', '0929', 3, '2023-10-24', '2023-10-30', 0, '', '', '', ''),
(2, 'Jimboy', 'Sample City', '09000000000', 3, '2023-11-02', '2023-11-16', 2, 'Swimming', 'Adobo', 'Pillow', ''),
(3, 'Jim Tresballes', 'Banga', '090909', 2, '2023-11-03', '2023-11-03', 3, 'Swimming', 'Adobo', 'Pillow', ''),
(4, 'Rumyl', 'Kalibo', '0999', 3, '2023-11-20', '2023-11-22', 2, '', 'Adobo', '', ''),
(5, 'Jim', 'sadsa', 'dasda', 0, '2023-11-22', '2023-11-25', 1, 'Please Choose an Activity', 'hatdog', 'Please Choose an Item', 'Walk-In'),
(6, 'Jim Tresballes', 'Libas', '090909', 2, '2023-11-22', '2023-12-01', 6, 'Please Choose an Activity', 'Adobo', 'Please Choose an Item', 'Walk-In');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_foods`
--

CREATE TABLE `tbl_foods` (
  `food_id` bigint(20) NOT NULL,
  `food_name` varchar(100) NOT NULL,
  `food_price` double NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_foods`
--

INSERT INTO `tbl_foods` (`food_id`, `food_name`, `food_price`, `status`) VALUES
(1, 'Adobo', 150, 'Unavailable'),
(2, 'Adadsa', 21212, 'Unavailable'),
(3, '', 0, 'Unavailable'),
(4, 'cdawc', 200, 'Unavailable'),
(5, 'hatdog', 100, 'Available'),
(6, 'hatdog', 100, 'Unavailable'),
(7, '', 0, 'Unavailable'),
(8, 'hatdog', 1000, 'Available'),
(9, 'Isda', 160, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_items`
--

CREATE TABLE `tbl_items` (
  `item_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_items`
--

INSERT INTO `tbl_items` (`item_id`, `name`, `price`, `status`) VALUES
(1, 'Pillow', 100, 'Unavailable'),
(2, 'Tv', 500, 'Unavailable'),
(3, 'Pillows', 2000, 'Available'),
(4, '', 0, 'Unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_room`
--

CREATE TABLE `tbl_room` (
  `room_id` bigint(20) NOT NULL,
  `room_category` varchar(100) NOT NULL,
  `room_num` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL COMMENT '0 - available\r\n1 - occupied\r\n2 - reserved'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_room`
--

INSERT INTO `tbl_room` (`room_id`, `room_category`, `room_num`, `status`) VALUES
(1, 'Gold', '501', 'Unavailable'),
(2, 'Silver', '508', 'Occupied'),
(3, 'Deluxe', '555', 'Occupied'),
(4, 'Gold', '305', 'Occupied'),
(5, 'Standard', '111', 'Unavailable'),
(6, 'Standard', '1001', 'Available'),
(7, 'VIP', '100', 'Available'),
(8, 'Standard', '101', 'Unavailable'),
(9, 'Silver', '1111', 'Unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_services`
--

CREATE TABLE `tbl_services` (
  `services_id` int(11) NOT NULL,
  `services_name` varchar(100) NOT NULL,
  `services_price` double NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_services`
--

INSERT INTO `tbl_services` (`services_id`, `services_name`, `services_price`, `status`) VALUES
(1, 'Cooking Fee', 50, 'Unavailable'),
(2, 'dsada', 0, 'Unavailable'),
(3, 'Cooking', 100, 'Available'),
(4, 'Massage', 1002, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`user_id`, `username`, `password`) VALUES
(1, 'jim', 'jim');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_amenities`
--
ALTER TABLE `tbl_amenities`
  ADD PRIMARY KEY (`amenities_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_foods`
--
ALTER TABLE `tbl_foods`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `tbl_items`
--
ALTER TABLE `tbl_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `tbl_room`
--
ALTER TABLE `tbl_room`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `tbl_services`
--
ALTER TABLE `tbl_services`
  ADD PRIMARY KEY (`services_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_amenities`
--
ALTER TABLE `tbl_amenities`
  MODIFY `amenities_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_foods`
--
ALTER TABLE `tbl_foods`
  MODIFY `food_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_items`
--
ALTER TABLE `tbl_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_room`
--
ALTER TABLE `tbl_room`
  MODIFY `room_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_services`
--
ALTER TABLE `tbl_services`
  MODIFY `services_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
