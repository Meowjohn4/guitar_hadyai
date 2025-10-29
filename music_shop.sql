-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 05:44 PM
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
-- Database: `music_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `collec_id` int(255) NOT NULL,
  `uid` int(255) NOT NULL,
  `price` int(255) NOT NULL,
  `amount` int(255) NOT NULL,
  `coupon` int(255) NOT NULL,
  `shipping_cost` int(255) NOT NULL,
  `cart_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `collec_id`, `uid`, `price`, `amount`, `coupon`, `shipping_cost`, `cart_create`) VALUES
(473, 2, 1, 0, 2, 0, 0, '2025-10-29 16:41:49');

-- --------------------------------------------------------

--
-- Table structure for table `check_out`
--

CREATE TABLE `check_out` (
  `check_out_id` int(11) NOT NULL,
  `collec_id` int(255) NOT NULL,
  `amount` int(255) NOT NULL,
  `price` int(255) NOT NULL,
  `uid` int(255) NOT NULL,
  `coupon` int(255) NOT NULL,
  `shipping_cost` int(255) NOT NULL,
  `check_out_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `check_out`
--

INSERT INTO `check_out` (`check_out_id`, `collec_id`, `amount`, `price`, `uid`, `coupon`, `shipping_cost`, `check_out_create`) VALUES
(101270, 2, 5, 0, 1, 0, 0, '2025-10-29 15:11:43'),
(101271, 1, 5, 0, 1, 0, 0, '2025-10-29 15:11:43'),
(101272, 1, 5, 0, 1, 0, 0, '2025-10-29 15:11:43'),
(101273, 2, 5, 0, 1, 0, 0, '2025-10-29 15:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `collection`
--

CREATE TABLE `collection` (
  `collec_id` int(11) NOT NULL,
  `collec_name` varchar(255) NOT NULL,
  `collec_detail` text NOT NULL,
  `collec_stock` int(255) NOT NULL,
  `collec_price` int(255) NOT NULL,
  `type_id` int(255) NOT NULL,
  `collec_img` varchar(255) NOT NULL,
  `collec_sale` int(1) NOT NULL,
  `collec_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `collection`
--

INSERT INTO `collection` (`collec_id`, `collec_name`, `collec_detail`, `collec_stock`, `collec_price`, `type_id`, `collec_img`, `collec_sale`, `collec_create`) VALUES
(1, 'aaa', 'aaa', 200, 2, 1, 'img/guitar.png', 1, '2025-10-29 11:35:34'),
(2, 'bbb', 'bbb', 2002, 343434, 2, 'img/guitar.png', 0, '2025-10-29 11:35:34');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `role_detail` text NOT NULL,
  `role_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `role_name`, `role_detail`, `role_create`) VALUES
(1, 'Admin', 'Admin', '2025-10-29 07:28:19'),
(2, 'User', 'User', '2025-10-29 07:28:25');

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(255) NOT NULL,
  `type_detail` text NOT NULL,
  `type_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`type_id`, `type_name`, `type_detail`, `type_create`) VALUES
(1, 'กีต้าร์', 'กีต้าร์', '2025-10-29 11:33:52'),
(2, 'กีต้าร์โปร่ง', 'กีต้าร์โปร่ง', '2025-10-29 11:33:59'),
(3, 'กีต้าร์ไฟฟ้า', 'กีต้าร์ไฟฟ้า', '2025-10-29 11:34:11');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `tel` varchar(10) NOT NULL,
  `role_id` int(255) NOT NULL,
  `user_create` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uid`, `username`, `password`, `fname`, `lname`, `tel`, `role_id`, `user_create`) VALUES
(1, 'phumin456', 'Bmbambo2550', 'ภูมินท์', 'ตระกูลประดิษฐ', '0987776665', 1, '2025-10-29 06:32:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `check_out`
--
ALTER TABLE `check_out`
  ADD PRIMARY KEY (`check_out_id`);

--
-- Indexes for table `collection`
--
ALTER TABLE `collection`
  ADD PRIMARY KEY (`collec_id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=474;

--
-- AUTO_INCREMENT for table `check_out`
--
ALTER TABLE `check_out`
  MODIFY `check_out_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101274;

--
-- AUTO_INCREMENT for table `collection`
--
ALTER TABLE `collection`
  MODIFY `collec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
