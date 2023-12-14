-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2023 at 07:04 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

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
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_addons`
--

INSERT INTO `tbl_addons` (`addon_id`, `addon_name`, `addon_price`, `quantity`, `status`, `addon_desc`, `category`, `image`) VALUES
(2, 'Hotdogs', 20, 0, 'Available', 'Jambo', 'Food', ''),
(3, 'Tanduay Light', 200, 0, '1', 'Makaeheilong', 'Beverage', '');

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
(1, 'Swimming', 99, 'Available'),
(3, 'Hiking', 10001, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_beverages`
--

CREATE TABLE `tbl_beverages` (
  `id` int(11) NOT NULL,
  `beverage_name` varchar(100) NOT NULL,
  `beverage_price` int(100) NOT NULL,
  `beverage_desc` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `amenities` varchar(100) NOT NULL,
  `foods` varchar(100) NOT NULL,
  `items` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL,
  `additional_foods` varchar(100) NOT NULL,
  `additional_amenities` varchar(100) NOT NULL,
  `additional_items` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `name`, `address`, `cp`, `guest_count`, `c_in_date`, `c_in_time`, `c_out_date`, `c_out_time`, `room_id`, `amenities`, `foods`, `items`, `category`, `email`, `status`, `additional_foods`, `additional_amenities`, `additional_items`) VALUES
(1, 'JUAN', 'BANGA', '09300943275', 2, '2023-12-12', '16:37:00', '2023-12-13', '04:41:31', 8, 'Swimming', 'Isda', 'Pillow', 'Full Payment', 'jmacabante27@gmail.com', 'Checked Out', 'Water', '', ''),
(2, 'JUAN', 'BANGA', '09300943275', 2, '2023-12-11', '16:42:00', '2023-12-13', '00:00:00', 2, 'Swimming', 'Isda', 'Pillow', 'Full Payment', 'jestergumban28@gmail.com', 'Confirmed', 'Isda', 'Swimming', 'Tv');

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
(9, 'Isda', 160, 'Available'),
(10, 'Water', 50, 'Available');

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
(1, 'Pillow', 100, 'Available'),
(2, 'Tv', 500, 'Available'),
(3, 'Pillows', 2000, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_products`
--

CREATE TABLE `tbl_products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_price` decimal(10,0) NOT NULL,
  `product_desc` varchar(100) NOT NULL,
  `product_qty` int(11) NOT NULL,
  `product_category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_products`
--

INSERT INTO `tbl_products` (`product_id`, `product_name`, `product_price`, `product_desc`, `product_qty`, `product_category`) VALUES
(1, 'Water', 10, '', 100, 'Beverage');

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
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase`
--

INSERT INTO `tbl_purchase` (`id`, `room_id`, `addon_id`, `addon_name`, `quantity`, `price`) VALUES
(1, 0, 3, 'Tanduay Light', 1, 200),
(2, 0, 3, 'Tanduay Light', 1, 200),
(3, 0, 2, 'Hotdogs', 5, 20),
(4, 0, 2, 'Hotdogs', 3, 20),
(5, 0, 3, 'Tanduay Light', 4, 200),
(6, 0, 2, 'Hotdogs', 1, 20),
(7, 0, 3, 'Tanduay Light', 2, 200),
(8, 0, 2, 'Hotdogs', 3, 20),
(9, 0, 2, 'Hotdogs', 1, 20),
(10, 0, 3, 'Tanduay Light', 1, 200),
(11, 0, 2, 'Hotdogs', 1, 20),
(12, 0, 3, 'Tanduay Light', 1, 200),
(13, 0, 2, 'Hotdogs', 1, 20),
(14, 0, 3, 'Tanduay Light', 1, 200);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_room`
--

CREATE TABLE `tbl_room` (
  `room_id` bigint(20) NOT NULL,
  `room_category` varchar(100) NOT NULL,
  `room_num` varchar(100) NOT NULL,
  `room_price` int(11) NOT NULL,
  `status` varchar(100) NOT NULL COMMENT '0 - available\r\n1 - occupied\r\n2 - reserved'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_room`
--

INSERT INTO `tbl_room` (`room_id`, `room_category`, `room_num`, `room_price`, `status`) VALUES
(1, 'Standard', '501', 100, 'Occupied'),
(2, 'Standard', '508', 0, 'Available'),
(3, 'Deluxe', '555', 0, 'Confirmed'),
(4, 'Gold', '305', 0, 'Occupied'),
(5, 'Standard', '111', 0, 'Unavailable'),
(6, 'Standard', '1001', 0, 'Occupied'),
(7, 'VIP', '100', 0, 'Occupied'),
(8, 'Standard', '101', 0, 'Available'),
(9, 'Silver', '1111', 0, 'Available');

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
(1, 'Cooking Fee', 50, 'Available'),
(2, 'dsada', 0, 'Available'),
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
  `price` int(11) NOT NULL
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
-- Indexes for table `tbl_amenities`
--
ALTER TABLE `tbl_amenities`
  ADD PRIMARY KEY (`amenities_id`);

--
-- Indexes for table `tbl_beverages`
--
ALTER TABLE `tbl_beverages`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `tbl_products`
--
ALTER TABLE `tbl_products`
  ADD PRIMARY KEY (`product_id`);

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
  MODIFY `addon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_amenities`
--
ALTER TABLE `tbl_amenities`
  MODIFY `amenities_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_beverages`
--
ALTER TABLE `tbl_beverages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_foods`
--
ALTER TABLE `tbl_foods`
  MODIFY `food_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_items`
--
ALTER TABLE `tbl_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_products`
--
ALTER TABLE `tbl_products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_purchase`
--
ALTER TABLE `tbl_purchase`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_room`
--
ALTER TABLE `tbl_room`
  MODIFY `room_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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

--
-- AUTO_INCREMENT for table `temp_purchase`
--
ALTER TABLE `temp_purchase`
  MODIFY `temp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
