-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 02:24 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `attack_apparel`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `account_id` varchar(100) NOT NULL,
  `name` varchar(30) NOT NULL,
  `password` varchar(30) DEFAULT NULL,
  `privilege` char(1) NOT NULL COMMENT 'A = Admin\r\nU = User\r\nG = Guest'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`account_id`, `name`, `password`, `privilege`) VALUES
('0', 'Xande', 'password', 'A'),
('1', 'xande2', 'password', 'U'),
('2', 'DarrenKaw', 'password', 'U'),
('3', 'TanYogene', 'password', 'U'),
('G0', 'Guest#0', NULL, 'G'),
('G10', 'Guest#10', NULL, 'G'),
('G11', 'Guest#11', NULL, 'G'),
('G12', 'Guest#12', NULL, 'G'),
('G2', 'Guest#2', NULL, 'G'),
('G3', 'Guest#3', NULL, 'G'),
('G7', 'Guest#7', NULL, 'G'),
('G8', 'Guest#8', NULL, 'G'),
('G9', 'Guest#9', NULL, 'G');

-- --------------------------------------------------------

--
-- Table structure for table `goods`
--

CREATE TABLE `goods` (
  `goods_id` int(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `stock` int(10) NOT NULL,
  `price` int(10) NOT NULL,
  `description` varchar(50) NOT NULL,
  `img` varchar(100) NOT NULL,
  `status` char(1) DEFAULT 'S' COMMENT 'S = Show, H = Hide'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `goods`
--

INSERT INTO `goods` (`goods_id`, `name`, `stock`, `price`, `description`, `img`, `status`) VALUES
(1, 'Skull Bus Tee', 10, 20, 'Black T-Shirt', 'img/cloth-busflag.jpg', 'S'),
(2, 'Death Skull Tee', 30, 30, 'Black T-Shirt', 'img/cloth-death.jpg', 'S'),
(3, 'Badass Lady Tee', 0, 30, 'Black T-Shirt', 'img/cloth-lady.jpg', 'S'),
(4, 'Zombie Tee', 5, 20, 'Black T-Shirt', 'img/cloth-zombie.jpg', 'S'),
(5, 'Mummy Tee', 60, 20, 'Black T-Shirt', 'img/cloth-mummy.jpg', 'S'),
(6, 'ATTACK Tee', 70, 25, 'Black T-Shirt', 'img/cloth-attack.jpg', 'S'),
(7, 'Baseball Tee', 16, 25, 'Black T-Shirt', 'img/cloth-baseball.jpg', 'S'),
(8, 'HustleHard Tee', 32, 25, 'Black T-Shirt', 'img/cloth-hustlehard.jpg', 'S'),
(9, 'Prison Weapon Tee', 50, 50, 'Grey T-Shirt', 'img/cloth-knife-grey.jpg', 'S'),
(10, 'Prison Weapon Long Sleeve', 100, 100, 'White Long Sleeve Shirt', 'img/cloth-knife-white.jpg', 'S'),
(11, 'Moon Tee', 22, 70, 'Black T-Shirt', 'img/cloth-moon.jpg', 'S'),
(12, 'test112431234sadfasdfasdf', 123, 3213, 'Test1', 'img/cloth-lady.jpg', 'H'),
(13, 'asd', 123, 123, 'asd', 'asdasd', 'H');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `order_id` int(100) NOT NULL,
  `goods_id` int(100) NOT NULL,
  `quantity` int(3) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`order_id`, `goods_id`, `quantity`) VALUES
(16, 2, 1),
(16, 3, 4),
(16, 10, 6),
(18, 1, 99),
(18, 2, 1),
(18, 3, 1),
(19, 1, 1),
(19, 3, 1),
(20, 2, 99),
(20, 3, 99),
(20, 4, 27),
(22, 2, 2),
(22, 3, 6),
(22, 10, 5),
(23, 4, 1),
(23, 9, 1),
(23, 10, 1),
(24, 3, 1),
(24, 4, 1),
(25, 1, 1),
(25, 3, 1),
(26, 1, 1),
(26, 3, 1),
(27, 4, 1),
(27, 8, 1),
(28, 7, 1),
(28, 8, 1),
(28, 10, 1),
(29, 1, 3),
(29, 8, 1),
(29, 10, 1),
(46, 1, 3),
(49, 3, 3),
(49, 4, 4),
(49, 8, 1),
(49, 9, 4),
(49, 10, 1),
(49, 11, 4),
(50, 3, 99),
(51, 3, 99),
(52, 3, 15),
(55, 10, 18);

-- --------------------------------------------------------

--
-- Table structure for table `order_list`
--

CREATE TABLE `order_list` (
  `order_id` int(100) NOT NULL,
  `total_price` int(100) DEFAULT NULL,
  `order_status` char(1) DEFAULT NULL COMMENT 'A = Active\r\nP = Pending\r\nS = Success\r\nC = Canceled',
  `address` varchar(100) DEFAULT NULL,
  `account_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_list`
--

INSERT INTO `order_list` (`order_id`, `total_price`, `order_status`, `address`, `account_id`) VALUES
(15, 0, 'A', NULL, 'G0'),
(16, 750, 'P', 'asdasd', '0'),
(17, 0, 'A', NULL, 'G2'),
(18, 2040, 'P', ' ', 'G3'),
(19, 50, 'S', 'asd', 'G3'),
(20, 0, 'A', NULL, 'G3'),
(22, 740, 'P', 'anything will do\r\n', '0'),
(23, 170, 'P', 'sdfadf', '0'),
(24, 50, 'S', 'sfsdf', '0'),
(25, 50, 'S', 'asdasd', '0'),
(26, 50, 'S', 'adasd', '0'),
(27, 45, 'P', 'sdfasdf', '0'),
(28, 150, 'P', 'testing agn\r\n', '0'),
(29, 185, 'P', 'qwerqwr', '0'),
(31, 0, 'A', NULL, '1'),
(33, 0, 'A', NULL, '2'),
(35, 0, 'A', NULL, '3'),
(43, 0, 'S', NULL, '0'),
(44, 0, 'A', NULL, 'G7'),
(45, 0, 'A', NULL, 'G8'),
(46, 0, 'A', NULL, 'G9'),
(49, 775, 'P', 'asdfqwervzxcv vasdf', 'G10'),
(50, 2970, 'P', 'tfgsdfg', 'G10'),
(51, 2970, 'P', 'asdfasdf', 'G10'),
(52, 450, 'S', 'afasdfasd', 'G10'),
(53, 0, 'A', NULL, 'G10'),
(54, 0, 'A', NULL, 'G11'),
(55, 0, 'A', NULL, 'G12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`account_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `goods`
--
ALTER TABLE `goods`
  ADD PRIMARY KEY (`goods_id`),
  ADD UNIQUE KEY `UNIQUE` (`name`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`order_id`,`goods_id`),
  ADD KEY `order_detail_ibfk_2` (`goods_id`);

--
-- Indexes for table `order_list`
--
ALTER TABLE `order_list`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `order_list_ibfk_1` (`account_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `goods`
--
ALTER TABLE `goods`
  MODIFY `goods_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_list`
--
ALTER TABLE `order_list`
  MODIFY `order_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_list` (`order_id`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`goods_id`) REFERENCES `goods` (`goods_id`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Constraints for table `order_list`
--
ALTER TABLE `order_list`
  ADD CONSTRAINT `order_list_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `account` (`account_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
