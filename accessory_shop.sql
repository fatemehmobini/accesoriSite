-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 29, 2026 at 11:00 AM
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
-- Database: `accessory_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `name`, `email`, `comment`) VALUES
(3, '', '', 'عالی'),
(4, '', '', 'عالی');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_code` int(11) DEFAULT NULL,
  `product_name` varchar(50) DEFAULT NULL,
  `product_price` varchar(50) DEFAULT NULL,
  `product_count` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_code`, `product_name`, `product_price`, `product_count`) VALUES
(1, 'پاندورا زنانه طرح پاپیون و قلب ترند', '۶۹۸,۰۰۰', 200),
(3, 'بنگل زنانه طرح پروانه دو لاین ', '۴۹۸,۰۰۰', 200),
(3, 'بنگل زنانه طرح پروانه دو لاین ', '۴۹۸,۰۰۰', 200),
(4, 'دستبند مردانه مدل پیچی سه لاین ', '۵۹۸,۰۰۰', 200),
(5, 'دستبند زنجیری طرح دولاین حلقه دار ', '۴۹۸,۰۰۰', 200),
(6, 'دستبند زنانه مدل ونکلیف ', '۲۵۰,۰۰۰', 200),
(7, 'دستبند مردانه بنگل طرح دو لاین خطی ', '۶۰۰,۰۰۰', 200),
(8, 'دستبند زنجیری مدل دولاین ستاره ', '۳۸۰,۰۰۰', 200),
(9, 'پاندورا زنانه طرح ونکلیف و قلب ', '۶۹۸,۰۰۰', 200),
(10, 'بنگل زنانه مدل بافت سیمی ', '۴۹۸,۰۰۰', 200),
(11, 'گردنبند دخترانه مدل چنل نگین دار ', '۴۹۸,۰۰۰', 100),
(12, 'گردنبند دخترانه مدل چشم بیضی', '۴۹۸,۰۰۰', 100),
(13, 'گردنبند دخترانه مدل LV آویز دار ', '۴۹۸,۰۰۰', 100),
(14, 'گردنبند دخترانه مدل YSL نگین دار', '۴۹۸,۰۰۰', 100),
(15, 'گردنبند مدل مربعی نگین دار', '۶۰۰,۰۰۰', 100),
(16, 'گردنبند دخترانه مدل ماهی مرواریدی', '۴۹۸,۰۰۰', 100),
(17, 'گردنبند دخترانه مدل صدف و مهره', '۳۹۸,۰۰۰', 100),
(18, 'گردنبند مدل دلفین و ستاره دریایی', '۴۹۸,۰۰۰', 100),
(19, 'گردنبند مدل طوق دو لاین گوی دار', '۶۸۰,۰۰۰ ', 100),
(20, 'گردنبند مدل ستاره دریایی و صدف', '۳۹۸,۰۰۰ ', 100),
(21, 'گوشواره مدل گل سه بعدی', '۴۹۸,۰۰۰ ', 30),
(22, 'گوشواره مدل سنگی سه پله', '۷۸۰,۰۰۰ ', 30),
(23, 'گوشواره مدل پاپیون کریستالی', '۴۹۸,۰۰۰ ', 30),
(24, 'گوشواره زنانه مدل مخمل مربعی', '۱,۲۹۸,۰۰۰', 30),
(25, 'گوشواره مدل مربع میخی', '۱,۴۹۸,۰۰۰', 30),
(26, 'گوشواره ژوپینگ مدل ضربدری', '۴۹۸,۰۰۰', 30),
(27, 'گوشواره مدل دایره میناکاری', '۵۹۸,۰۰۰', 30),
(28, 'گوشواره زنانه مدل پاپیون نگینی', '۴۹۸,۰۰۰', 30),
(29, 'گوشواره زنانه مدل اشکی میخی', '۷۹۸,۰۰۰', 30),
(30, 'گوشواره زنانه مدل پاپیونی میخی', '۳۹۸,۰۰۰', 30),
(31, 'کلیپس زنانه پشمی طرح تاج', '۲۹۸,۰۰۰', 150),
(32, 'کلیپس زنانه طرح پروانه آبرنگی', '۱۲۹,۰۰۰', 150),
(33, 'کلیپس دخترانه مدل قلبی', '۳۹۸,۰۰۰', 150),
(34, 'کلیپس دخترانه پاپیون کوچک', '۱۲۰,۰۰۰', 150),
(35, 'کلیپس دخترانه مستطیلی', '۱۴۹,۰۰۰', 150),
(36, 'کلیپس دخترانه مدل صدف دریا', '۱۲۸,۰۰۰', 150),
(37, 'کلیپس زنانه فانتزی پلومری', '۱۹۸,۰۰۰', 150),
(38, 'کلیپس زنانه مدل فلزی گل', '۲۵۰,۰۰۰', 150),
(39, 'کلیپس زنانه مدل ربان طرح دار', '۲۹۸,۰۰۰', 150),
(40, 'کلیپس زنانه مدل مرواریدی', '۳۹۸,۰۰۰', 150),
(41, 'گیره مو دخترانه پک سه عددی', '۲۹۸,۰۰۰', 70),
(42, ' برس مو زنانه مدل دسته چوبی', '۴۹۸,۰۰۰', 70),
(43, 'تل دخترانه مدل بافت مو', '۴۹۸,۰۰۰', 70),
(44, 'کانزاشی فلزی مدل مرواریدی ', '۵۰۰,۰۰۰', 70),
(45, 'کش مو دخترانه مدل پاپیونی', '۵۰۰,۰۰۰', 70),
(46, 'کانزاشی طرح قلب قلبی ', '۳۵۰,۰۰۰', 70),
(47, 'هدبند ساده دخترانه', '۹۸,۰۰۰', 70),
(48, 'گیره مو دخترانه مدل پک 4 عددی', '۲۹۸,۰۰۰', 70),
(49, 'کش مو دخترانه مدل شکوفه گیلاس', '۹۸,۰۰۰', 70),
(50, 'گیره مو دخترانه مدل گلی', '۹۸,۰۰۰', 70);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(10) DEFAULT NULL,
  `password` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`first_name`, `last_name`, `phone_number`, `email`, `password`) VALUES
('admin', NULL, NULL, NULL, 'admin'),
('زهرا', 'حسینی', '09024521582', 'zahra@gmai', '123'),
('زهرا', 'حسینی', '09024521582', 'zahra@gmai', '123'),
('زهرا', 'حسینی', '03258412847', 'zahra@gmai', '123'),
('زهرا', 'حسینی', '03258412847', 'zahra@gmai', '123'),
('زهرا', 'حسینی', '03258412847', 'zahra@gmai', '123'),
('زهرا', 'حسینی', '0905123648', 'zahra@gmai', '$2y$10$hpkTJq5Lyp2dQ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
