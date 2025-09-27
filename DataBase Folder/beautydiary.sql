-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2024 at 07:06 AM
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
-- Database: `beautydiary`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `AdminID` int(11) NOT NULL,
  `Name` varchar(30) DEFAULT NULL,
  `Phone` varchar(30) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `Password` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`AdminID`, `Name`, `Phone`, `Email`, `Password`) VALUES
(1, 'susu', '2038390', 'su@gmail.com', 'su123'),
(3, 'ayeko', '993239', 'ayeko@gmail.com', 'ayeko123'),
(4, 'mgmg', '987777', 'mg@gmail.com', 'mgmg123'),
(5, 'admin3', '99999', 'admin3@gmail.com', 'admin122');

-- --------------------------------------------------------

--
-- Table structure for table `tblcustomer`
--

CREATE TABLE `tblcustomer` (
  `customer_id` varchar(30) NOT NULL,
  `Name` varchar(30) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `password` varchar(30) DEFAULT NULL,
  `address` varchar(30) DEFAULT NULL,
  `City` varchar(50) DEFAULT NULL,
  `State` varchar(2) DEFAULT NULL,
  `ZipCode` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcustomer`
--

INSERT INTO `tblcustomer` (`customer_id`, `Name`, `phone`, `email`, `password`, `address`, `City`, `State`, `ZipCode`) VALUES
('C-001', 'susu', '3938384', 'su@gmail.com', 'su123', 'asdfkjaskfjsadfjlas', 'ygn', 'yg', 33),
('C-002', 'U Ba Ko', '2837438', 'Bako@gmail.com', 'bako1234', 'askfjsakjfaskl', 'ygn', 'yg', 11),
('C-003', 'Aye Mg', '03382828', 'mgmg@gmail.com', 'mg123', 'askdfjaskf', 'askdfj', 'as', 333);

-- --------------------------------------------------------

--
-- Table structure for table `tblitem`
--

CREATE TABLE `tblitem` (
  `itemid` int(30) NOT NULL,
  `itemname` varchar(20) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblitem`
--

INSERT INTO `tblitem` (`itemid`, `itemname`, `price`, `qty`, `image`, `description`) VALUES
(2, 'Fluid-foundation', 300, 20, 'UpImg/Fluid-foundation_Fluid-foundation.jpg', 'alsiekdi lorem alsle a'),
(3, 'Perfect-gaze-dark-ci', 250, 20, 'UpImg/Perfect-gaze-dark-circle-concealer-biscuit-_Perfect-gaze-dark-circle-concealer-biscuit-2.jpg', 'Perfect-gaze-dark-circle-concealer-biscuit-2'),
(4, 'Waterproof-eyeliner', 200, 30, 'UpImg/Waterproof-eyeliner_Waterproof-eyeliner-.jpg', 'werwerwerwerwere'),
(10, 'asfdsafsd', 266, 43, 'UpImg/asfdsafsd_Fluid-foundation.jpg', 'asfs'),
(12, 'asfasdfdas', 222, 22, 'UpImg/asfasdfdas_Volumizing-eyebrow-mascara.jpg', 'safdasdasdfadsfdsaf'),
(13, 'efadsfasfsdaf', 2333, 23, 'UpImg/efadsfasfsdaf_Waterproof-vinyl-eyeliner-prune-1-400x400 (1).jpg', 'afsfdasfsadf'),
(16, 'ewrerwer', 222, 22, 'UpImg/ewrerwer_Eye-reviving-dark-circle-concealer-beige-chair.jpg', 'ereafasdfs');

-- --------------------------------------------------------

--
-- Table structure for table `tblsale`
--

CREATE TABLE `tblsale` (
  `saleid` varchar(30) NOT NULL,
  `date` varchar(30) DEFAULT NULL,
  `customer_id` varchar(30) DEFAULT NULL,
  `totalamt` varchar(30) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblsale`
--

INSERT INTO `tblsale` (`saleid`, `date`, `customer_id`, `totalamt`, `status`) VALUES
('S-00001', '2024-10-29', 'C-001', ' 3700', 'Sold');

-- --------------------------------------------------------

--
-- Table structure for table `tblsaledetail`
--

CREATE TABLE `tblsaledetail` (
  `saleid` varchar(30) NOT NULL,
  `itemid` int(11) NOT NULL,
  `qty` int(11) DEFAULT NULL,
  `amt` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblsaledetail`
--

INSERT INTO `tblsaledetail` (`saleid`, `itemid`, `qty`, `amt`) VALUES
('S-00001', 2, 9, 300),
('S-00001', 3, 4, 250);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`AdminID`);

--
-- Indexes for table `tblcustomer`
--
ALTER TABLE `tblcustomer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `tblitem`
--
ALTER TABLE `tblitem`
  ADD PRIMARY KEY (`itemid`);

--
-- Indexes for table `tblsale`
--
ALTER TABLE `tblsale`
  ADD PRIMARY KEY (`saleid`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `tblsaledetail`
--
ALTER TABLE `tblsaledetail`
  ADD KEY `saleid` (`saleid`),
  ADD KEY `itemid` (`itemid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblitem`
--
ALTER TABLE `tblitem`
  MODIFY `itemid` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tblsaledetail`
--
ALTER TABLE `tblsaledetail`
  MODIFY `itemid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblsale`
--
ALTER TABLE `tblsale`
  ADD CONSTRAINT `tblsale_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `tblcustomer` (`customer_id`);

--
-- Constraints for table `tblsaledetail`
--
ALTER TABLE `tblsaledetail`
  ADD CONSTRAINT `tblsaledetail_ibfk_1` FOREIGN KEY (`saleid`) REFERENCES `tblsale` (`saleid`),
  ADD CONSTRAINT `tblsaledetail_ibfk_2` FOREIGN KEY (`itemid`) REFERENCES `tblitem` (`itemid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
