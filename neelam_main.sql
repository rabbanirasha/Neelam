-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 30, 2018 at 10:27 AM
-- Server version: 5.6.39-83.1
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `neelam_main`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `PID` int(10) NOT NULL,
  `ITEM` varchar(50) NOT NULL,
  `CATEGORY` text NOT NULL,
  `DESCRIPTION` varchar(1000) NOT NULL,
  `PRICE` decimal(20,0) NOT NULL,
  `REVIEW` tinyint(1) NOT NULL,
  `TIME_LEFT` int(11) NOT NULL,
  `ADDER` varchar(20) NOT NULL,
  `IMAGE` text NOT NULL,
  `QUANTITY` int(11) DEFAULT NULL,
  `CID` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`PID`, `ITEM`, `CATEGORY`, `DESCRIPTION`, `PRICE`, `REVIEW`, `TIME_LEFT`, `ADDER`, `IMAGE`, `QUANTITY`, `CID`) VALUES
(5, 'shoe', 'Accessories', 'my shoe is black. size is XXL ', '12', 0, 0, '', '11', 1, 0),
(6, 'something', 'Gadgets', 'picture', '150', 0, 0, '', '1535472102.PNG', 1, 0),
(7, 'belt', 'Accessories', 'its a belt', '100', 0, 0, '', '1535474910.jpg', 1, 25);

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `TID` int(100) NOT NULL,
  `PID` int(10) NOT NULL,
  `TIME` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `CUSTOMER` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `CID` int(30) NOT NULL,
  `NAME` varchar(30) NOT NULL,
  `CONTACT` text NOT NULL,
  `ADDRESS` varbinary(100) NOT NULL,
  `EMAIL` text NOT NULL,
  `PASSWORD` varchar(35) NOT NULL,
  `PID` varbinary(100) DEFAULT NULL,
  `CART_1` int(10) DEFAULT NULL,
  `CART_2` int(10) DEFAULT NULL,
  `CART_3` int(10) DEFAULT NULL,
  `CART_4` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`CID`, `NAME`, `CONTACT`, `ADDRESS`, `EMAIL`, `PASSWORD`, `PID`, `CART_1`, `CART_2`, `CART_3`, `CART_4`) VALUES
(25, 'password a', '1234', 0x6120726f616420312061, 'a@a.co', '0cc175b9c0f1b6a831c399e269772661', NULL, NULL, NULL, NULL, NULL),
(26, 'password b', '2222', 0x6220726f616420322062, 'b@b.co', '92eb5ffee6ae2fec3ad71c777531578f', NULL, NULL, NULL, NULL, NULL),
(27, 'password c', '3333', 0x6320726f616420332063, 'c@c.co', '4a8a08f09d37b73795649038408b5f33', NULL, NULL, NULL, NULL, NULL),
(28, 'M Fazle Rabby Khan', '012345678', 0x4d69726261672c204468616b61, 'admin@dev.com', '1a1dc91c907325c69271ddf0c944bc72', NULL, NULL, NULL, NULL, NULL),
(29, 'password  d', '12345', 0x6420726f616420342064, 'd@d.co', '8277e0910d750195b448797616e091ad', NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`PID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`CID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `PID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `CID` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
