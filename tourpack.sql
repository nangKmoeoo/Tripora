-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 04:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tourpack`
--

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `locationID` int(11) NOT NULL,
  `locationName` varchar(50) NOT NULL,
  `partitionOfCountry` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`locationID`, `locationName`, `partitionOfCountry`) VALUES
(1, 'Myitkyina', 'Northern Myanmar'),
(2, 'Putao', 'Northern Myanmar'),
(3, 'Bhamo', 'Northern Myanmar'),
(4, 'Machanbaw', 'Northern Myanmar'),
(5, 'Naungmung', 'Northern Myanmar'),
(6, 'Katha', 'Northern Myanmar'),
(7, 'Tagaung', 'Northern Myanmar'),
(8, 'Kale', 'Northern Myanmar'),
(9, 'Sagaing', 'Central Myanmar'),
(10, 'Monywa', 'Central Myanmar'),
(11, 'Shwe Bo', 'Central Myanmar'),
(12, 'Mgway', 'Central Myanmar'),
(13, 'Minbu', 'Central Myanmar'),
(14, 'Pakokku', 'Central Myanmar'),
(15, 'Mandalay', 'Central Myanmar'),
(16, 'Amarapura', 'Central Myanmar'),
(17, 'Pyin Oo Lwin', 'Central Myanmar'),
(18, 'Bagan', 'Central Myanmar'),
(19, 'Mogok', 'Central Myanmar'),
(20, 'Meiktila', 'Central Myanmar'),
(21, 'Kyaukse', 'Central Myanmar'),
(22, 'Nyaung Oo', 'Central Myanmar'),
(23, 'Kyauk Pa Daung', 'Central Myanmar'),
(24, 'Nyaung Shwe', 'Eastern Myanmar'),
(25, 'Taunggyi', 'Eastern Myanmar'),
(26, 'Kalaw', 'Eastern Myanmar'),
(27, 'Pindaya', 'Eastern Myanmar'),
(28, 'Keng Tung', 'Eastern Myanmar'),
(29, 'Lashio', 'Eastern Myanmar'),
(30, 'Panglong', 'Eastern Myanmar'),
(31, 'Aungban', 'Eastern Myanmar'),
(32, 'Muse', 'Eastern Myanmar'),
(33, 'Pinlaung', 'Eastern Myanmar'),
(34, 'Loikaw', 'Eastern Myanmar'),
(35, 'Demoso', 'Eastern Myanmar'),
(36, 'Hpa-an', 'Southern Myanmar'),
(37, 'Thandaunggyi', 'Southern Myanmar'),
(38, 'Myawady', 'Southern Myanmar'),
(39, 'Papun', 'Southern Myanmar'),
(40, 'Mawlamyine', 'Southern Myanmar'),
(41, 'Thanbyuzayat', 'Southern Myanmar'),
(42, 'Kyaikto', 'Southern Myanmar'),
(43, 'Mottama', 'Southern Myanmar'),
(44, 'Thaton', 'Southern Myanmar'),
(45, 'Dawei', 'Southern Myanmar'),
(46, 'Myeik', 'Southern Myanmar'),
(47, 'Koh Thaung', 'Southern Myanmar'),
(48, 'Thandwe', 'Western Myanmar'),
(49, 'Sittwe', 'Western Myanmar'),
(50, 'Hakha', 'Western Myanmar'),
(51, 'Falam', 'Western Myanmar'),
(52, 'Mindat', 'Western Myanmar'),
(53, 'Kanpetlet', 'Western Myanmar'),
(54, 'Mrauk U', 'Western Myanmar'),
(55, 'Tedim', 'Western Myanmar'),
(56, 'Bago', 'Lower Myanmar'),
(57, 'Pyay', 'Lower Myanmar'),
(58, 'Yangon', 'Lower Myanmar'),
(59, 'Pathein', 'Lower Myanmar'),
(61, 'Bogale', 'Lower Myanmar');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` enum('booking','message','payment','user','package','hotel') NOT NULL,
  `reference_id` int(11) NOT NULL,
  `is_seen` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `reference_id`, `is_seen`, `created_at`) VALUES
(1, 'message', 13, 1, '2025-08-26 17:45:34'),
(2, 'message', 14, 1, '2025-08-26 18:10:56'),
(4, 'message', 15, 1, '2025-08-26 18:16:50'),
(5, 'message', 16, 1, '2025-08-26 18:17:28'),
(6, 'message', 17, 1, '2025-08-26 18:36:25'),
(7, 'message', 18, 1, '2025-08-27 12:22:52'),
(8, 'message', 19, 1, '2025-08-27 12:30:11'),
(9, 'booking', 6, 1, '2025-08-27 14:01:26'),
(10, 'booking', 7, 1, '2025-08-27 14:04:58'),
(11, 'message', 20, 1, '2025-08-27 14:16:12'),
(12, 'message', 21, 1, '2025-08-27 14:50:24'),
(13, 'message', 22, 1, '2025-08-27 14:53:48'),
(14, 'message', 23, 1, '2025-08-27 15:01:18'),
(15, 'message', 24, 1, '2025-08-27 15:06:09'),
(16, 'message', 25, 1, '2025-08-27 15:07:52'),
(17, 'message', 26, 1, '2025-08-27 15:08:27'),
(19, 'booking', 9, 1, '2025-08-27 15:12:01'),
(21, 'booking', 11, 1, '2025-08-27 15:32:48'),
(22, 'booking', 12, 1, '2025-08-27 16:08:22'),
(23, 'booking', 13, 1, '2025-08-27 16:09:35'),
(24, 'booking', 14, 1, '2025-08-28 13:20:03'),
(25, 'booking', 15, 1, '2025-08-28 14:36:57'),
(26, 'booking', 16, 1, '2025-08-28 14:42:53'),
(28, 'booking', 18, 1, '2025-08-28 15:31:17'),
(29, 'booking', 19, 1, '2025-08-28 15:37:11'),
(30, 'payment', 1, 1, '2025-08-28 15:39:39'),
(31, 'booking', 20, 1, '2025-08-28 15:41:34'),
(32, 'payment', 2, 1, '2025-08-28 15:41:50'),
(33, 'booking', 21, 1, '2025-08-28 15:44:59'),
(34, 'payment', 3, 1, '2025-08-28 15:45:10'),
(35, 'booking', 22, 1, '2025-08-28 15:53:39'),
(36, 'payment', 4, 1, '2025-08-28 15:54:01'),
(37, 'booking', 23, 1, '2025-08-28 16:20:09'),
(38, 'payment', 5, 1, '2025-08-28 16:20:23'),
(39, 'booking', 24, 1, '2025-08-28 16:21:26'),
(40, 'payment', 6, 1, '2025-08-28 16:21:35'),
(41, 'booking', 25, 1, '2025-08-28 17:23:28'),
(42, 'payment', 7, 1, '2025-08-28 17:23:40'),
(43, 'booking', 26, 1, '2025-08-28 17:27:08'),
(44, 'payment', 8, 1, '2025-08-28 17:27:17'),
(45, 'booking', 27, 1, '2025-08-28 18:01:39'),
(46, 'payment', 9, 1, '2025-08-28 18:01:58'),
(47, 'payment', 9, 1, '2025-08-28 18:01:58'),
(48, 'message', 27, 1, '2025-08-28 18:05:40'),
(49, 'message', 28, 1, '2025-08-28 18:06:14'),
(50, 'booking', 28, 1, '2025-08-28 18:07:29'),
(51, 'payment', 10, 1, '2025-08-28 18:07:37'),
(52, 'payment', 10, 1, '2025-08-28 18:07:37'),
(53, 'message', 29, 1, '2025-08-28 18:09:19'),
(54, 'booking', 29, 1, '2025-08-29 07:01:19'),
(55, 'payment', 11, 1, '2025-08-29 07:01:40'),
(56, 'payment', 11, 1, '2025-08-29 07:01:40'),
(57, 'booking', 30, 1, '2025-08-30 13:12:18'),
(58, 'payment', 12, 1, '2025-08-30 13:12:39'),
(59, 'payment', 12, 1, '2025-08-30 13:12:39'),
(60, 'booking', 31, 1, '2025-08-30 16:27:24'),
(61, 'payment', 13, 1, '2025-08-30 16:27:31'),
(62, 'booking', 32, 1, '2025-08-30 16:28:42'),
(63, 'payment', 14, 1, '2025-08-30 16:28:49'),
(64, 'message', 30, 1, '2025-08-30 16:31:56'),
(65, 'message', 31, 1, '2025-08-30 16:32:20'),
(66, 'user', 12, 1, '2025-08-30 16:49:12'),
(67, 'user', 13, 1, '2025-08-30 16:50:06'),
(68, 'user', 14, 1, '2025-08-30 17:11:38'),
(69, 'booking', 33, 1, '2025-08-30 17:42:43'),
(70, 'payment', 15, 1, '2025-08-30 17:42:50'),
(71, 'package', 1, 1, '2025-08-30 17:59:56'),
(72, 'package', 3, 1, '2025-08-30 18:01:10'),
(73, 'user', 15, 1, '2025-08-30 18:11:12'),
(74, 'user', 16, 1, '2025-08-30 18:22:04'),
(75, 'user', 17, 1, '2025-08-30 18:28:04'),
(76, 'user', 18, 1, '2025-08-30 18:32:01'),
(77, 'user', 19, 1, '2025-08-30 18:38:01'),
(79, 'user', 21, 1, '2025-08-30 18:44:18'),
(80, 'user', 22, 1, '2025-08-30 18:45:49'),
(81, 'user', 23, 1, '2025-08-30 18:47:29'),
(82, 'user', 24, 1, '2025-08-31 03:32:05'),
(83, 'user', 25, 1, '2025-08-31 03:34:51'),
(84, 'user', 26, 1, '2025-08-31 03:53:29'),
(85, 'user', 27, 1, '2025-08-31 03:56:34'),
(86, 'user', 28, 1, '2025-08-31 04:02:53'),
(87, 'user', 29, 1, '2025-08-31 04:04:13'),
(88, 'hotel', 4, 1, '2025-08-31 04:26:05'),
(89, 'hotel', 4, 1, '2025-08-31 04:40:00'),
(90, 'hotel', 4, 1, '2025-08-31 04:41:46'),
(91, 'hotel', 5, 1, '2025-08-31 04:41:59'),
(92, 'hotel', 5, 1, '2025-08-31 04:43:42'),
(93, 'message', 32, 1, '2025-08-31 04:47:34'),
(94, 'hotel', 12, 1, '2025-08-31 04:50:17'),
(95, 'hotel', 8, 1, '2025-08-31 04:50:38'),
(96, 'package', 1, 1, '2025-08-31 04:58:49'),
(97, 'package', 4, 1, '2025-08-31 04:59:06'),
(98, 'package', 1, 1, '2025-08-31 05:00:02'),
(99, 'hotel', 9, 1, '2025-08-31 05:08:03'),
(100, 'hotel', 23, 1, '2025-08-31 05:11:16'),
(101, 'hotel', 22, 1, '2025-08-31 05:11:36'),
(102, 'package', 3, 1, '2025-08-31 05:16:52'),
(103, 'package', 22, 1, '2025-08-31 05:17:23'),
(105, 'hotel', 6, 1, '2025-08-31 05:42:42'),
(106, 'hotel', 4, 1, '2025-08-31 05:42:56'),
(107, 'hotel', 5, 1, '2025-08-31 05:43:13'),
(108, 'hotel', 6, 1, '2025-08-31 05:43:23'),
(109, 'hotel', 4, 1, '2025-08-31 05:43:58'),
(110, 'hotel', 4, 1, '2025-08-31 05:44:46'),
(111, 'hotel', 6, 1, '2025-08-31 05:44:58'),
(112, 'hotel', 4, 1, '2025-08-31 05:45:59'),
(113, 'hotel', 5, 1, '2025-08-31 05:46:06'),
(114, 'package', 5, 1, '2025-08-31 06:02:13'),
(115, 'package', 6, 1, '2025-08-31 06:02:24'),
(116, 'package', 7, 1, '2025-08-31 06:03:09'),
(117, 'package', 5, 1, '2025-08-31 06:03:18'),
(118, 'package', 4, 1, '2025-08-31 06:03:36'),
(119, 'package', 8, 1, '2025-08-31 06:03:49'),
(120, 'hotel', 4, 1, '2025-08-31 06:05:27'),
(121, 'hotel', 6, 1, '2025-08-31 06:05:41'),
(122, 'hotel', 8, 1, '2025-08-31 06:06:55'),
(123, 'hotel', 9, 1, '2025-08-31 06:07:05'),
(124, 'package', 4, 1, '2025-08-31 06:10:28'),
(125, 'package', 1, 1, '2025-08-31 06:10:39'),
(126, 'hotel', 4, 1, '2025-08-31 06:10:54'),
(127, 'hotel', 5, 1, '2025-08-31 06:11:22'),
(128, 'hotel', 4, 1, '2025-08-31 06:11:36'),
(129, 'package', 1, 1, '2025-08-31 06:13:26'),
(130, 'package', 1, 1, '2025-08-31 06:30:32'),
(131, 'package', 1, 1, '2025-08-31 06:31:24'),
(132, 'package', 3, 1, '2025-08-31 06:54:18'),
(133, 'package', 3, 1, '2025-08-31 06:55:16'),
(134, 'package', 3, 1, '2025-08-31 06:56:14'),
(135, 'package', 3, 1, '2025-08-31 06:57:02'),
(136, 'package', 3, 1, '2025-08-31 06:59:38'),
(137, 'package', 4, 1, '2025-08-31 07:27:45'),
(138, 'package', 6, 1, '2025-08-31 07:51:05'),
(140, 'user', 31, 1, '2025-08-31 08:50:22'),
(142, 'hotel', 15, 0, '2025-08-31 09:53:26'),
(143, 'booking', 34, 1, '2025-08-31 09:59:32'),
(144, 'payment', 16, 1, '2025-08-31 09:59:42'),
(145, 'booking', 35, 1, '2025-08-31 10:18:38'),
(146, 'booking', 36, 1, '2025-08-31 12:37:34'),
(147, 'payment', 17, 1, '2025-08-31 12:37:40'),
(148, 'user', 33, 1, '2025-08-31 12:59:06'),
(149, 'hotel', 5, 0, '2025-08-31 13:01:47'),
(151, 'booking', 37, 1, '2025-08-31 16:33:46'),
(152, 'payment', 18, 1, '2025-08-31 16:34:10'),
(153, 'booking', 38, 1, '2025-09-01 10:18:09'),
(154, 'payment', 19, 1, '2025-09-01 10:18:23'),
(155, 'user', 35, 1, '2025-09-01 10:23:46'),
(156, 'booking', 39, 1, '2025-09-01 10:24:47'),
(157, 'payment', 20, 1, '2025-09-01 10:24:58'),
(158, 'booking', 40, 1, '2025-09-01 10:56:51'),
(159, 'payment', 21, 1, '2025-09-01 10:56:59'),
(160, 'booking', 41, 1, '2025-09-01 13:03:11'),
(161, 'package', 16, 1, '2025-09-01 14:41:22'),
(162, 'payment', 22, 1, '2025-09-01 15:39:45'),
(163, 'booking', 42, 1, '2025-09-01 15:41:38'),
(164, 'payment', 23, 1, '2025-09-01 15:41:48'),
(165, 'booking', 43, 1, '2025-09-01 15:42:59'),
(166, 'payment', 24, 1, '2025-09-01 15:43:41'),
(167, 'booking', 44, 1, '2025-09-01 15:54:58'),
(168, 'payment', 25, 1, '2025-09-01 15:55:05'),
(169, 'booking', 45, 1, '2025-09-01 15:57:31'),
(170, 'payment', 26, 1, '2025-09-01 15:57:57'),
(171, 'booking', 46, 1, '2025-09-01 15:59:08'),
(172, 'payment', 27, 1, '2025-09-01 15:59:19'),
(173, 'booking', 47, 1, '2025-09-01 16:11:40'),
(174, 'payment', 28, 1, '2025-09-01 16:11:45'),
(175, 'payment', 29, 1, '2025-09-01 16:12:46'),
(176, 'payment', 30, 1, '2025-09-01 16:13:29'),
(177, 'payment', 30, 1, '2025-09-01 16:13:29'),
(178, 'booking', 48, 1, '2025-09-01 16:14:36'),
(179, 'payment', 31, 1, '2025-09-01 16:14:42'),
(180, 'payment', 31, 1, '2025-09-01 16:14:42'),
(181, 'package', 28, 1, '2025-09-02 10:49:19'),
(184, 'booking', 49, 1, '2025-09-02 14:34:58'),
(185, 'package', 3, 1, '2025-09-02 15:19:41'),
(186, 'booking', 50, 1, '2025-09-02 15:20:45'),
(187, 'package', 7, 1, '2025-09-02 16:51:28'),
(188, 'user', 36, 1, '2025-09-02 17:03:59'),
(189, 'booking', 51, 1, '2025-09-02 17:05:09'),
(190, 'payment', 32, 1, '2025-09-02 17:06:40'),
(191, 'payment', 32, 1, '2025-09-02 17:06:40'),
(192, 'booking', 52, 1, '2025-09-02 17:14:47'),
(193, 'package', 7, 1, '2025-09-03 13:50:35'),
(194, 'package', 5, 1, '2025-09-03 14:01:52'),
(195, 'package', 5, 1, '2025-09-03 14:02:23'),
(196, 'package', 5, 1, '2025-09-03 14:07:08'),
(197, 'package', 5, 1, '2025-09-03 14:07:48'),
(198, 'package', 5, 1, '2025-09-03 14:08:12'),
(199, 'package', 5, 1, '2025-09-03 14:14:39'),
(200, 'package', 7, 1, '2025-09-03 14:29:14'),
(201, 'package', 7, 1, '2025-09-03 14:31:21'),
(202, 'package', 8, 1, '2025-09-03 14:47:50'),
(203, 'package', 9, 1, '2025-09-03 15:02:55'),
(204, 'package', 14, 1, '2025-09-03 15:04:34'),
(205, 'package', 15, 1, '2025-09-03 15:18:10'),
(206, 'package', 27, 1, '2025-09-03 15:26:07'),
(207, 'package', 18, 1, '2025-09-03 15:26:41'),
(208, 'package', 18, 1, '2025-09-03 15:31:05'),
(209, 'package', 16, 1, '2025-09-03 15:37:44'),
(210, 'package', 16, 1, '2025-09-03 15:39:00'),
(211, 'package', 17, 1, '2025-09-03 15:40:08'),
(212, 'booking', 53, 1, '2025-09-03 16:09:31'),
(213, 'package', 30, 1, '2025-09-03 17:19:40'),
(214, 'user', 37, 1, '2025-09-04 11:54:06'),
(215, 'booking', 54, 1, '2025-09-04 11:56:06'),
(216, 'booking', 55, 1, '2025-09-04 13:06:22'),
(217, 'message', 35, 1, '2025-09-04 13:26:58'),
(218, 'user', 38, 1, '2025-09-04 13:28:01'),
(219, 'message', 36, 1, '2025-09-04 13:28:54'),
(220, 'message', 37, 1, '2025-09-04 13:29:21'),
(221, 'booking', 56, 1, '2025-09-04 14:20:53'),
(222, 'payment', 33, 1, '2025-09-04 14:21:34'),
(223, 'payment', 33, 1, '2025-09-04 14:21:34'),
(224, 'package', 32, 1, '2025-09-05 10:51:43'),
(225, 'package', 32, 1, '2025-09-05 10:52:55'),
(226, 'booking', 57, 1, '2025-09-05 12:49:20'),
(227, 'user', 39, 1, '2025-09-05 13:22:24'),
(228, 'message', 38, 1, '2025-09-05 13:23:02'),
(229, 'hotel', 24, 0, '2025-09-05 15:35:04'),
(230, 'hotel', 25, 0, '2025-09-05 15:35:16'),
(231, 'hotel', 37, 0, '2025-09-05 16:02:21'),
(232, 'user', 40, 1, '2025-09-10 12:57:22'),
(233, 'booking', 58, 1, '2025-09-10 13:03:47'),
(234, 'payment', 34, 1, '2025-09-10 13:05:23'),
(235, 'payment', 34, 1, '2025-09-10 13:05:23'),
(236, 'booking', 59, 1, '2025-09-10 13:10:11'),
(237, 'payment', 35, 1, '2025-09-10 13:11:46'),
(238, 'payment', 35, 1, '2025-09-10 13:11:46'),
(239, 'booking', 60, 1, '2025-09-10 13:27:32'),
(240, 'payment', 36, 1, '2025-09-10 13:27:47'),
(241, 'payment', 36, 1, '2025-09-10 13:27:47'),
(242, 'booking', 61, 1, '2025-09-10 13:51:50'),
(243, 'message', 39, 1, '2025-09-10 13:55:57'),
(244, 'user', 41, 1, '2025-09-10 14:22:54'),
(245, 'booking', 62, 1, '2025-09-10 14:26:00'),
(246, 'payment', 37, 1, '2025-09-10 14:26:18'),
(247, 'payment', 37, 1, '2025-09-10 14:26:18'),
(248, 'message', 40, 1, '2025-09-10 14:33:13'),
(249, 'message', 41, 1, '2025-09-10 14:33:46'),
(250, 'booking', 63, 1, '2025-11-10 08:09:46'),
(251, 'payment', 38, 1, '2025-11-10 08:10:36'),
(252, 'payment', 38, 1, '2025-11-10 08:10:36'),
(253, 'booking', 64, 1, '2025-11-10 09:22:37'),
(254, 'payment', 39, 1, '2025-11-10 09:22:48'),
(255, 'payment', 39, 1, '2025-11-10 09:22:48'),
(256, 'hotel', 46, 0, '2025-11-10 13:09:00'),
(257, 'booking', 65, 1, '2025-11-11 14:54:30'),
(258, 'payment', 40, 1, '2025-11-11 14:54:43'),
(259, 'payment', 40, 1, '2025-11-11 14:54:43'),
(260, 'payment', 41, 1, '2025-11-11 14:57:15'),
(261, 'payment', 41, 1, '2025-11-11 14:57:15'),
(263, 'user', 42, 1, '2025-11-22 09:39:21'),
(264, 'user', 43, 1, '2025-11-22 10:40:56'),
(265, 'user', 44, 1, '2025-11-22 10:45:20'),
(266, 'user', 45, 1, '2025-11-22 10:51:40'),
(267, 'booking', 67, 1, '2025-11-22 11:07:18'),
(268, 'payment', 42, 1, '2025-11-22 11:07:50'),
(269, 'payment', 42, 1, '2025-11-22 11:07:50'),
(270, 'user', 46, 1, '2025-11-26 16:24:15'),
(271, 'user', 47, 1, '2025-11-26 16:25:35'),
(272, 'user', 48, 1, '2025-11-26 17:11:37'),
(273, 'user', 49, 1, '2025-11-26 18:04:26'),
(274, 'user', 50, 1, '2025-11-26 18:18:52'),
(275, 'user', 51, 1, '2025-11-26 18:26:15'),
(276, 'user', 52, 1, '2025-11-26 18:32:01'),
(277, 'user', 53, 1, '2025-11-26 18:36:55'),
(278, 'user', 54, 1, '2025-11-26 18:47:16'),
(279, 'user', 55, 1, '2025-12-28 15:51:28'),
(280, 'hotel', 53, 0, '2025-12-28 16:07:17'),
(281, 'booking', 68, 1, '2025-12-28 16:07:54'),
(282, 'payment', 43, 1, '2025-12-28 16:08:07'),
(283, 'payment', 43, 1, '2025-12-28 16:08:07'),
(284, 'booking', 69, 1, '2025-12-28 16:11:26'),
(285, 'payment', 44, 1, '2025-12-28 16:11:39'),
(286, 'payment', 44, 1, '2025-12-28 16:11:39'),
(288, 'payment', 45, 1, '2025-12-28 16:13:59'),
(289, 'payment', 45, 1, '2025-12-28 16:13:59'),
(290, 'user', 56, 1, '2025-12-28 16:19:34'),
(291, 'user', 57, 1, '2025-12-28 16:37:09'),
(292, 'user', 58, 1, '2025-12-28 17:16:16'),
(293, 'user', 59, 0, '2025-12-30 16:22:55'),
(294, 'booking', 71, 1, '2025-12-30 16:49:44'),
(295, 'payment', 46, 1, '2025-12-30 16:50:31'),
(296, 'payment', 46, 1, '2025-12-30 16:50:31'),
(297, 'booking', 72, 0, '2025-12-30 18:04:53'),
(298, 'payment', 47, 1, '2025-12-30 18:05:04'),
(299, 'payment', 47, 1, '2025-12-30 18:05:04'),
(300, 'booking', 73, 0, '2026-01-07 14:54:55'),
(301, 'payment', 48, 0, '2026-01-07 14:55:08'),
(302, 'payment', 48, 0, '2026-01-07 14:55:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbbooking`
--

CREATE TABLE `tbbooking` (
  `bookingID` int(11) NOT NULL,
  `uID` int(11) NOT NULL,
  `packID` int(11) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `phNo` varchar(20) DEFAULT NULL,
  `nationality` varchar(11) NOT NULL,
  `touristEmail` varchar(50) NOT NULL,
  `gender` varchar(11) NOT NULL,
  `age` int(11) NOT NULL,
  `traveldate` date NOT NULL,
  `noOfPerson` int(5) NOT NULL,
  `hotelType` int(11) NOT NULL,
  `bookingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `TotalPrice` int(50) NOT NULL,
  `status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbbooking`
--

INSERT INTO `tbbooking` (`bookingID`, `uID`, `packID`, `fullName`, `phNo`, `nationality`, `touristEmail`, `gender`, `age`, `traveldate`, `noOfPerson`, `hotelType`, `bookingDate`, `TotalPrice`, `status`) VALUES
(2, 2, 1, 'Et', '987654', 'Local', 'e@gmail.com', 'Male', 24, '2027-09-25', 2, 4, '2025-08-19 16:12:40', 630, 'Paid'),
(7, 2, 10, 'Ei Thwel', '987654111', 'Local', 'ei@gmail.com', 'Female', 23, '2029-09-25', 4, 3, '2025-08-27 14:04:58', 600, 'Paid'),
(9, 3, 25, 'Ook', '987654241', 'Local', 'ook@gmail.com', 'Female', 23, '2030-09-25', 2, 4, '2025-08-27 15:12:01', 500, 'Paid'),
(11, 4, 21, 'Rosie', '98765400', 'Local', 'ry@gmail.com', 'Female', 27, '2020-10-25', 2, 1, '2025-08-27 15:32:48', 170, 'Paid'),
(12, 4, 3, 'Ta', '98765412', 'Local', 't@gmail.com', 'Male', 27, '2010-10-25', 3, 4, '2025-08-27 16:08:22', 290, 'Paid'),
(13, 2, 1, 'Angel', '98765423', 'Local', 'ook@gmail.com', 'Female', 23, '2020-10-25', 3, 2, '2025-08-27 16:09:35', 350, 'Paid'),
(19, 2, 6, 'Myo', '2147483647', 'local', 'Ch2@gmail.com', 'female', 28, '2025-09-02', 2, 3, '2025-08-28 15:37:11', 660, 'Paid'),
(20, 2, 1, 'Xann', '2147483647', 'foreigner', 'Xann@gmail.com', 'male', 23, '2025-10-10', 16, 3, '2025-08-28 15:41:34', 4960, 'Paid'),
(21, 2, 25, 'Her', '424730020', 'foreigner', 'her@gmail.com', 'female', 25, '2025-09-06', 4, 5, '2025-08-28 15:44:59', 1700, 'Paid'),
(22, 3, 6, 'Zo', '424730028', 'local', 'z@gmail.com', 'male', 26, '2025-09-06', 4, 4, '2025-08-28 15:53:39', 1560, 'Paid'),
(23, 3, 6, 'Dd', '42473002', 'foreigner', 'dd@gmail.com', 'male', 26, '2025-09-06', 1, 5, '2025-08-28 16:20:09', 450, 'Paid'),
(24, 3, 1, 'Navy', '2147483647', 'foreigner', 'n@gmail.com', 'female', 27, '2025-09-05', 2, 3, '2025-08-28 16:21:26', 620, 'Paid'),
(25, 3, 23, 'ook', '424730025', 'local', 'kmo@gmail.com', 'female', 24, '2025-09-06', 4, 4, '2025-08-28 17:23:28', 516, 'Paid'),
(26, 3, 24, 'Saw', '424730023', 'foreigner', 's@gmail.com', 'male', 29, '2025-09-03', 1, 4, '2025-08-28 17:27:08', 340, 'Paid'),
(27, 3, 24, 'Wy', '424730029', 'local', 'wy@gmailcom', 'group', 25, '2025-09-04', 3, 3, '2025-08-28 18:01:39', 840, 'Paid'),
(28, 3, 23, 'Van', '424730026', 'foreigner', 'v@gmail.com', 'male', 40, '2025-09-01', 2, 4, '2025-08-28 18:07:29', 258, 'Paid'),
(29, 2, 23, 'Nang', '42473002', 'local', 'n@gmail.com', 'group', 21, '2025-08-28', 5, 2, '2025-08-29 07:01:19', 565, 'Paid'),
(30, 3, 6, 'Oo', '42473002', 'foreigner', 'n@gmail.com', 'female', 24, '2025-08-27', 8, 3, '2025-08-30 13:12:18', 2640, 'Paid'),
(31, 1, 6, 'Cherry Wy', '424730021', 'local', 'Ch1@gmail.com', 'female', 25, '2025-09-05', 3, 3, '2025-08-30 16:27:24', 990, 'Paid'),
(32, 1, 24, 'Van', '42473002', 'foreigner', 'Ban@gmail.com', 'group', 50, '2025-09-01', 4, 3, '2025-08-30 16:28:42', 1480, 'Paid'),
(33, 3, 6, 'uu', '42473002', 'local', 'Xann@gmail.com', 'group', 25, '2025-09-04', 2, 2, '2025-08-30 17:42:43', 540, 'Paid'),
(34, 31, 4, 'Lemon', '42473002', 'local', 'kmo1@gmail.com', 'female', 23, '2025-09-21', 2, 2, '2025-08-31 09:59:32', 610, 'Paid'),
(35, 31, 1, 'Herry', '42473002', 'foreigner', 'Ch2@gmail.com', 'group', 30, '2025-09-03', 3, 3, '2025-08-31 10:18:38', 780, 'Pending'),
(36, 31, 3, 'Nang', '42473002', 'foreigner', 'n@gmail.com', 'group', 24, '2025-09-09', 2, 3, '2025-08-31 12:37:34', 730, 'Pending'),
(38, 1, 4, 'LoiKham', '42473002', 'local', 'n@gmail.com', 'group', 24, '2025-09-18', 2, 5, '2025-09-01 10:18:09', 1150, 'Pending'),
(39, 35, 19, 'True vyy', '2147483647', 'foreigner', 'true@gmail.com', 'female', 35, '2025-09-03', 1, 3, '2025-09-01 10:24:47', 300, 'Pending'),
(40, 35, 4, 'Boo', '42473002', 'foreigner', 'noo@gmail.com', 'male', 27, '2025-09-06', 1, 1, '2025-09-01 10:56:51', 215, 'Paid'),
(41, 35, 6, 'Van', '42473002', 'local', 'Ban@gmail.com', 'male', 37, '2025-09-18', 1, 1, '2025-09-01 13:03:11', 200, 'Paid'),
(42, 29, 22, 'Ella', '42473002', 'local', 'ella@gmail.com', 'female', 25, '2025-09-24', 1, 1, '2025-09-01 15:41:38', 140, 'Paid'),
(43, 29, 3, 'Myo', '42473002', 'local', 'myo@gmail.com', 'male', 30, '2025-09-24', 1, 3, '2025-09-01 15:42:59', 365, 'Paid'),
(44, 29, 4, 'Ww', '42473002', 'local', 'n@gmail.com', 'female', 32, '2025-09-04', 1, 1, '2025-09-01 15:54:58', 215, 'Paid'),
(45, 29, 6, 'Cherry Tattoo', '42473002', 'foreigner', 'Ch1@gmail.com', 'group', 39, '2025-09-19', 3, 1, '2025-09-01 15:57:31', 600, 'Paid'),
(46, 29, 25, 'BanBoo', '42473002', 'local', 'n@gmail.com', 'male', 32, '2025-09-22', 1, 2, '2025-09-01 15:59:08', 245, 'Paid'),
(47, 29, 21, 'Nang', '42473002', 'local', 'n@gmail.com', 'male', 34, '2025-09-09', 1, 1, '2025-09-01 16:11:40', 280, 'Paid'),
(48, 29, 5, 'Van', '42473002', 'local', 'n@gmail.com', 'male', 19, '2025-09-04', 1, 1, '2025-09-01 16:14:36', 105, 'Paid'),
(49, 1, 1, 'Eaint', '2147483647', 'local', 'eaint@gmail.com', 'female', 23, '2025-09-06', 1, 3, '2025-09-02 14:34:58', 260, 'Pending'),
(50, 1, 3, 'Cherry Tattoo', '42473002', 'local', 'Ch1@gmail.com', 'female', 22, '2025-09-06', 2, 3, '2025-09-02 15:20:45', 730, 'Pending'),
(51, 36, 3, 'Aye ', '42473002', 'local', 'aye1@gmail.com', 'female', 23, '2025-09-19', 3, 3, '2025-09-02 17:05:09', 1095, 'Paid'),
(52, 36, 6, 'Q', '42473002', 'local', 'her@gmail.com', 'female', 24, '2025-09-06', 1, 1, '2025-09-02 17:14:47', 200, 'Pending'),
(53, 3, 5, 'Van', '42473002', 'local', 'n@gmail.com', 'group', 25, '2025-09-06', 1, 2, '2025-09-03 16:09:31', 460, 'Pending'),
(54, 37, 30, 'Petty', '42473002', 'local', 'petty@gmail.com', 'female', 30, '2025-09-12', 2, 1, '2025-09-04 11:56:06', 240, 'Pending'),
(55, 37, 6, 'Kham Moe Oo', '2147483647', 'local', 'n@gmail.com', 'female', 23, '2025-09-25', 2, 2, '2025-09-04 13:06:22', 700, 'Pending'),
(56, 38, 5, 'Kham Moe Oo', '2147483647', 'local', 'n@gmail.com', 'female', 23, '2025-09-17', 2, 1, '2025-09-04 14:20:53', 680, 'Paid'),
(57, 2, 3, 'Eaint', '2147483647', 'local', 'eaint@gmail.com', 'female', 23, '2025-09-20', 1, 1, '2025-09-05 12:49:20', 185, 'Pending'),
(58, 40, 32, 'Daisy', '2147483647', 'local', 'daisy@gmail.com', 'female', 23, '2025-09-25', 2, 2, '2025-09-10 13:03:47', 610, 'Paid'),
(59, 40, 4, 'Henny', '2147483647', 'local', 'daisy@gmail.com', 'female', 23, '2025-09-18', 3, 1, '2025-09-10 13:10:11', 645, 'Paid'),
(60, 40, 25, 'Daisy', '2147483647', 'local', 'daisy@gmail.com', 'group', 23, '2025-10-07', 3, 3, '2025-09-10 13:27:32', 915, 'Paid'),
(61, 3, 3, 'Cherry Tattoo', '692140433', 'local', 'n@gmail.com', 'female', 23, '2025-09-26', 1, 2, '2025-09-10 13:51:50', 143, 'Pending'),
(62, 41, 21, 'Wyii', '956789065', 'local', 'wy@gmailcom', 'female', 24, '2025-10-02', 2, 4, '2025-09-10 14:26:00', 1100, 'Paid'),
(63, 3, 7, 'Nang Kham Moe Oo', '692140433', 'foreigner', 'n@gmail.com', 'group', 25, '2025-11-07', 3, 3, '2025-11-10 08:09:46', 1050, 'Paid'),
(64, 3, 6, 'Nang Kham Moe Oo', '755585600', 'local', 'n@gmail.com', 'male', 23, '2025-12-29', 2, 4, '2025-11-10 09:22:37', 1300, 'Paid'),
(65, 2, 33, 'Eaint Eaint', '9886767', 'local', 'n@gmail.com', 'group', 23, '2025-12-02', 5, 3, '2025-11-11 14:54:30', 6800, 'Paid'),
(67, 43, 31, 'Qri', '9889000', 'foreigner', 'n@gmail.com', 'female', 26, '2025-12-06', 1, 3, '2025-11-22 11:07:18', 185, 'Paid'),
(68, 55, 16, 'Wonderry', '2147483647', 'foreigner', 'wonder@gmail.com', 'female', 18, '2026-01-16', 2, 4, '2025-12-28 16:07:54', 420, 'Paid'),
(69, 55, 16, 'Wonderry', '912308971', 'foreigner', 'wonder@gmail.com', 'female', 18, '2026-01-16', 1, 3, '2025-12-28 16:11:26', 180, 'Paid'),
(71, 59, 17, 'Nang Khammoeoo', '09755585600', 'local', 'nang@gmail.com', 'group', 23, '2026-01-01', 2, 3, '2025-12-30 16:49:44', 440, 'Paid'),
(72, 59, 4, 'Nang Khammoeoo', '09451452433', 'local', 'nang@gmail.com', 'group', 24, '2026-03-19', 2, 5, '2025-12-30 18:04:53', 1150, 'Paid'),
(73, 59, 8, 'Nang Khammoeoo', '09453362432', 'local', 'nang@gmail.com', 'female', 24, '2026-01-23', 2, 3, '2026-01-07 14:54:55', 640, 'Paid');

--
-- Triggers `tbbooking`
--
DELIMITER $$
CREATE TRIGGER `after_booking_insert` AFTER INSERT ON `tbbooking` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, is_seen)
    VALUES ('booking', NEW.bookingID, 0);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbdestinaton`
--

CREATE TABLE `tbdestinaton` (
  `destinationID` int(11) NOT NULL,
  `locationID` int(11) NOT NULL,
  `destinationName` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbdestinaton`
--

INSERT INTO `tbdestinaton` (`destinationID`, `locationID`, `destinationName`) VALUES
(18, 15, 'Mandalay Palace'),
(19, 15, 'Shwenandaw Monastery'),
(20, 15, 'Kuthodaw Pagoda'),
(21, 15, 'U Bein Bridge'),
(22, 15, 'Mandalay Hill'),
(42, 54, 'Shittaung'),
(43, 54, 'Htokekanthein'),
(44, 54, 'Laymyetnha Pagoda'),
(45, 54, 'Koethaung Pagoda'),
(46, 56, 'Kanbawzathadi Palace'),
(47, 56, 'Shwethalyaung Reclining Buddha'),
(48, 56, 'Shwemawdaw Pagoda'),
(49, 56, 'Hintha Gon Pagoda'),
(82, 58, 'Shwedagon Pagoda'),
(83, 58, 'Bogyoke Aung San Market (Scott Market)'),
(84, 58, 'St. Mary’s Cathedral'),
(85, 58, 'Street Food & Night Markets'),
(86, 58, 'Colonial Heritage Buildings'),
(114, 36, 'Kyaiktiyo Pagoda'),
(115, 36, 'KyaikPawLaw Buddha Statue'),
(116, 36, 'Three Pagodas Mount'),
(119, 48, 'Tilo Kaza Yamu Buddha Statue'),
(120, 48, 'Pearl Island'),
(121, 48, 'Navi Beach'),
(123, 59, 'Chaung Thar Beach'),
(124, 59, 'Gaw Yan Gyi Island'),
(125, 59, 'Ngwesaung Beach'),
(131, 24, 'Phaung Daw Oo Pagoda'),
(132, 24, 'Alodaw Pauk Pagoda'),
(133, 24, 'He Ya Ywama Villege'),
(134, 42, 'Kyaiktiyo Pagoda'),
(135, 42, 'KyaikPawLaw Buddha Statue'),
(136, 42, 'Three Pagodas Mount'),
(137, 42, 'Kyaik Paw Law Buddha Statue'),
(138, 50, 'Mount Victoria'),
(139, 50, 'Rih Lake'),
(140, 50, 'British Soldier Cemetery'),
(141, 50, 'Taung Pu Lu Monastery'),
(176, 25, 'Innle Lake'),
(177, 25, 'Shwe Phone Pwint Pagoda'),
(178, 25, 'Sulamani Pagoda'),
(179, 25, 'Kakku Pagoda'),
(180, 25, 'Taung Chun'),
(181, 44, 'Yathaypyan Cave'),
(182, 44, 'Kawgun Cave'),
(183, 44, 'Bat Cave'),
(184, 44, 'Kyaiktiyo Pagoda'),
(185, 20, 'Mount Popa'),
(186, 20, 'Meiktila Lake'),
(187, 20, 'Shwe Kyaung'),
(188, 18, 'Ananda Temple'),
(189, 18, 'Dhammayangyi Temple'),
(190, 18, 'Shwesigong Pagoda'),
(191, 18, 'Mount Popa'),
(192, 18, 'Shwesandaw Pagoda'),
(193, 26, 'Myin Ma Hti Cave'),
(194, 26, 'Yay Yaung Ma'),
(195, 26, 'Hnee Pagoda'),
(196, 26, 'Kalaw View Point'),
(197, 40, 'Set Sae Beach'),
(198, 40, 'The Death Railway'),
(199, 40, 'Win Sein Taw Ya'),
(200, 40, 'Kyaikkhami Ye Le Pagoda'),
(205, 57, 'Shwesandaw Pagoda (Pyay)'),
(206, 57, 'Irrawaddy riverside sunset'),
(207, 57, 'Pyay night market'),
(208, 57, 'Akauk Taung cliff carvings'),
(212, 13, 'Shwesettaw Pagoda'),
(213, 13, 'Myathalun Pagoda'),
(214, 13, 'Mud Volcano (Nagarpwattaung)'),
(215, 12, 'Myar Tha Lun'),
(221, 34, 'Taung Kwe Pagoda'),
(222, 34, 'Naung Yar Lake'),
(223, 34, 'Kayan Villages'),
(224, 34, 'Htee  Pwint Kan Lake'),
(225, 34, 'Kyet Cave'),
(226, 49, 'Sittwe Harbor'),
(227, 49, 'Cultural Museum'),
(228, 49, 'Viewpoint at Bay of Bengal'),
(229, 2, 'Malikha River'),
(230, 2, 'Mount Khakaborazi National Park'),
(231, 2, 'Indawgyi Lake'),
(234, 1, 'Malikha River'),
(235, 1, 'Indawgyi Lake'),
(236, 1, 'Putao'),
(237, 1, 'Machanbaw'),
(238, 2, 'Mt. Hkakabo Razi'),
(239, 4, 'Rope bridges'),
(240, 4, 'Rainforest'),
(241, 4, 'Mt. Khakaborazi'),
(242, 4, 'Malikha River'),
(243, 46, 'Nyaung Oo Phee Island'),
(244, 46, 'Harris Island'),
(245, 46, 'Thamee Hla Island'),
(246, 46, 'Lampi Marine National Park'),
(247, 61, 'Meinmahla Kyun Wildlife Sanctuary');

-- --------------------------------------------------------

--
-- Table structure for table `tbhotel`
--

CREATE TABLE `tbhotel` (
  `hotelID` int(11) NOT NULL,
  `locationID` int(11) NOT NULL,
  `hotelName` varchar(100) NOT NULL,
  `hotelType` int(11) NOT NULL,
  `pricePerNight` int(11) NOT NULL,
  `hotelAddress` varchar(200) NOT NULL,
  `contactNumber` int(20) NOT NULL,
  `hotelEmail` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbhotel`
--

INSERT INTO `tbhotel` (`hotelID`, `locationID`, `hotelName`, `hotelType`, `pricePerNight`, `hotelAddress`, `contactNumber`, `hotelEmail`) VALUES
(4, 58, 'Okinawa Guest House', 1, 10, 'Yangon, Bahan, C-12 127', 2147483647, 'OkinawaGuestHouse@gmail.com'),
(5, 58, 'HOOD Hotel', 2, 10, '36th Street, Upper Block, Kyauktada Township, Yangon, Myanmar, Downtown Yangon, Yangon, Myanmar, 11182', 1377312, 'hoodhostel@gmail.com'),
(6, 58, 'Hotel Grand United 21st Downtown', 3, 15, 'No. 66-70, 21st Street (Enter from Strand Road), Latha Township, Downtown Yangon, Yangon, Myanmar, 11131', 1378200, 'grandunited.21@gmail.com'),
(7, 58, 'Hotel G Yangon', 4, 29, 'No. 5 Alan Pya Pagoda St, Dagon, Yangon, Myanmar, 11182', 1243639, 'rsvn@hotelgyangon.com'),
(8, 58, 'Chatrium Hotel Royal Lake Yangon', 5, 50, '40 Natmauk Road, Tamwe Township, Kandawgyi, Yangon, Myanmar, 11211', 19544500, 'fboutletmgr.chry@chatrium.com'),
(9, 1, 'T2 Hotel Myikyina', 5, 80, 'Shwe Lan Ma, Myikyina 01011', 758719599, 't2hotelmyikyina@gmail.com'),
(10, 1, 'Hotel Nan Thida Myitkyina', 1, 15, 'Corner of Zaw Gyun Road and Stran Road, Near Su Taung Pyae Pagoda, Thida Quarter, Myitkyina, Myitkyina, Myanmar, 11101', 448011111, 'myitkyinariverview@gmail.com'),
(11, 1, 'Hotel Madira', 2, 65, 'Yuzuna Road, Myitkyina, Myitkyina, Myanmar', 790179235, 'madira.hotel.mka@gmail.com'),
(12, 1, 'Myitkyina Plam Spring Resort Hotel', 3, 80, 'No.(7-8), Thida Aye Quarter, Sitapu, (in front of Myitkyina University), Myitkyina, Myanmar', 70422828, 'myitkyinaplamspring@gmail.com'),
(13, 1, 'Hotel Hukaung', 4, 90, 'No. 252 Shwe Road, Htoi San Quarter Tatt Kone, Myikyina', 425555958, 'hotelhukaung@gmail.com'),
(14, 2, 'Hotel Putao', 4, 90, 'Putao Airport Quarter 1, Putao Airport Market Street Putao Township', 30733892, 'hotelputao@gmail.com'),
(15, 2, 'Malikha Lodge Hotel', 5, 90, 'Mulashidi Village, Putao Township', 8600659, 'malikhalodge@gmail.com'),
(16, 2, 'Snowland Hotel', 3, 75, '7CJF+V33, Putao', 789505081, 'snowland@gmail.com'),
(17, 2, 'Putao Trekking House', 2, 50, '424 425 Htwe San Lane Kaung Kahtaung', 1656905, 'putaotrekkinghouse2002@gmail.com'),
(18, 2, 'One Myanmar Resort Putao', 1, 30, '7C4J+QHC, Mulashide', 880593248, 'onemyanmarresort@gmail.com'),
(19, 3, 'Friendship Hotel', 3, 10, '28 Bawde Street, Mingone Quarter, Bhamo', 7450095, 'friendship@gmail.com'),
(20, 3, 'Grand Hotel', 4, 20, 'Post Office Road, Mingone Quarter, Bhamo', 7450317, 'grand@gmail.com'),
(21, 3, 'Hotel Paradise', 5, 50, 'Shwe Kyaung Kone Street, Bhamo', 7450136, 'paradisebhamo@gmail.com'),
(22, 3, 'Winlight Hotel', 2, 10, 'Min Gone Yard, Bochaoe street', 263338051, 'winlight@gmail.com'),
(23, 3, 'Shwe Eain San', 1, 40, 'No-5,Cherry Street', 765890454, 'shweeainsan@gmail.com'),
(24, 18, 'Bagan	Golden Myanmar Guest House', 1, 16, 'Lanmadaw, Bagan-Nyaung U Main Road, Nyaung U, Bagan, Myanmar', 612460901, 'gmgInfo@gmail.com'),
(25, 18, 'Bagan	Kyaw Hotel Bagan', 2, 43, 'Nwe Ni Street, New Bagan, Bagan, Mandalay, Myanmar', 402630634, 'nu2aung@gmail.com'),
(26, 18, 'Bagan Hotel Yadanarbon Bagan', 3, 55, 'Myat Lay Road, New Bagan, Bagan, Myanmar, 11111', 940001143, 'yadanarbon@gmail.com'),
(27, 18, 'Bagan The Hotel @ Tharabar Gate', 4, 62, 'Near Tharabar Gate, 05232,Old Bagan, Nyaung-U, Bagan, Myanmar, 05232', 423656213, 'info@thabarbarhotel.com'),
(28, 18, 'Aureum Palace Hotel & Resort Bagan', 5, 74, 'Bagan Nan Myint Tower, Near, Min Nanthu Village, Nyaung-U 05231', 880593248, 'sales@htoohospitality.com.mm'),
(29, 24, 'Gypsy Inn', 1, 9, 'No. 82, Kan Nar Road Win Quarter, Nyaung Shwe, Inle Lake, Myanmar, 11221', 428365689, 'GypsyInn@gmail.com'),
(30, 24, 'Inle Apex Hotel', 2, 16, '54, Win Quarter, Phaung Daw Site Road, Nyaung Shwe, Southern Shan State, Nyaung Shwe, Inle Lake, Myanmar, 11221', 960143460, 'inleapexhotel.reservation.ns@gmail.com'),
(31, 24, 'Mingalar Inn', 3, 87, 'Phaung Daw Pyan Road, Mingalar Quarter, Nyaung Shwe, Inle Lake, Myanmar', 960052407, 'mingalarinn@gmail.com'),
(32, 24, 'ViewPoint Ecolodge', 4, 96, 'Corner of Heaven Road and Yone Gyi Street. Taik Nan Bridge &amp; Canal , Nyaung Shwe, Inle Lake, Myanmar, 11101', 450006601, 'info@inleviewpoint.com'),
(33, 24, 'Sanctum Inle Resort', 5, 157, 'Maing Thauk Village, Inle Lake, Nyaung Shwe Township, Shan State, Myanmar, Eastern Inle Lake, Inle Lake, Myanmar, 959985', 252818800, 'reservation@sanctum-inle-resort.com'),
(34, 40, 'Pinlon Pann Motel', 1, 116, 'No 22/B,Myoeshoung Road,Near Mawlamyine Highway,Hlaing Qt, Mon State., Mawlamyine, Mawlamyine, Myanmar', 43116355, 'pretty.angle.00@gmail.com'),
(35, 40, 'Royal Hinthar Hotel', 2, 120, 'No. 3-B, Myo Shaung Road, Myae No Gone Block 11221, Mawlamyine', 455559810, 'sales.royalhintharhotel@gmail.com'),
(36, 40, 'Ngwe Moe Hotel', 3, 130, 'Corner of Kyaikthoke Pagoda Rd & Strand Rd, Mawlamyine, Mawlamyine, Myanmar, 11111', 255719976, 'ngwemoehotel@gmail.com'),
(37, 40, 'Mawlamyine Strand Hotel', 4, 140, 'Strand Road, Mawlamyine, Mawlamyine, Myanmar, 11221', 449534284, 'mawlamyaingstrandfo@gmail.com'),
(38, 40, 'Hotel Suggati', 5, 155, 'Strand Road, 11111, Mawlamyine, Mon, Myanmar', 258882020, 'reservation-mlm@hotelsuggati.com'),
(39, 15, 'Sein Payit Phoo', 1, 26, 'Corner of 113 and 72nd Street, Southern Mandalay, Mandalay, Myanmar, 05051', 777219718, 'SeinPayitPhoo@gmail.com'),
(40, 15, 'Hotel My World', 2, 55, 'No(70), 30th Street, Between 73 x 74 Street, Chan Aye Tharzan Township, Central Mandalay, Mandalay, Myanmar, 11332', 754718091, 'rev@hotelmyworld.com'),
(41, 15, 'Pacific Hotel', 3, 64, 'Corner of 30th & 78th Street, Across from Mandalay Railway Station, Central Mandalay, Mandalay, Myanma', 454425599, 'pacifichotel@mandalay.net.mm'),
(42, 15, 'Hotel by the Red Canal Mandalay', 4, 118, 'No 417.Junction 22 & 63 streets. Aung Myae Thar Zan Township. Mandalay District. Mandalay, Northern Mandalay, Mandalay, Myanmar, 00952', 4068543, 'info@hotelredcanal.com'),
(43, 15, 'Hotel Apex', 5, 130, '35th Street, Between 58th &amp; 59th Streets, Chan Aye Thar Zan Township, Mandalay, Eastern Mandalay, Mandalay, Myanmar, 05022', 777505777, 'reservation@hotelapexmandalay.com'),
(44, 26, 'Hillock Villa', 1, 32, '10 Quarter, Damasatkyar Road, Kalaw, Kalaw, Myanmar, 01000', 788538741, 'hillockVilla@gmail.com'),
(46, 59, 'Gracy Stars Hotel', 2, 25, 'Inn Thein, Pagoda, Patein', 978954345, 'gracyhotel@gmail.com'),
(47, 59, 'Shwe Eain Si', 1, 19, 'Gabala, Pagoda, Patein', 343023889, 'ses@gmail.com'),
(48, 59, 'Bella', 3, 30, 'Ayawady street, Shwe', 78493509, 'bellahotel@gmail.com'),
(49, 59, 'Villa Poe', 4, 35, 'GantGaw, InnKyin', 98845393, 'villapoe@gmail.com'),
(50, 59, 'Nincy Lar Hotel', 5, 47, 'Nyaung Thone, Myinn Oo', 89494033, 'nincy@gmail.com'),
(51, 13, 'ShweYi Hnin', 1, 20, 'MinBu,After River, v-12', 938648490, 'shweyihnin@gmail.com'),
(52, 13, 'UTC', 2, 28, 'Shwe Kant Kaw Road, K-10', 938648496, 'utc@gmail.com'),
(53, 13, '282 ', 3, 32, 'Minbu, m-3', 98790000, 'two@gmail.com'),
(54, 13, 'Sit Mham', 4, 35, 'West Magway, n-23', 94736899, 'sitmham@gmail.com');

--
-- Triggers `tbhotel`
--
DELIMITER $$
CREATE TRIGGER `after_tbhotel_update` AFTER UPDATE ON `tbhotel` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, created_at)
    VALUES ('hotel', NEW.hotelID, NOW());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbpayment`
--

CREATE TABLE `tbpayment` (
  `paymentID` int(11) NOT NULL,
  `bookingID` int(11) NOT NULL,
  `uID` int(11) NOT NULL,
  `paymentDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `amount` int(11) NOT NULL,
  `paymentMethod` varchar(100) NOT NULL,
  `transactionID` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbpayment`
--

INSERT INTO `tbpayment` (`paymentID`, `bookingID`, `uID`, `paymentDate`, `amount`, `paymentMethod`, `transactionID`) VALUES
(1, 19, 2, '2025-08-28 15:39:39', 660, 'aya', 'gjflkgjsljglsfjg'),
(2, 20, 2, '2025-08-28 15:41:50', 4960, 'aya', 'ksdffjlkgjlggfjdojf'),
(3, 21, 2, '2025-08-28 15:45:10', 1700, 'kbz', 'jkskjgskjfsjdgjsriwgf'),
(4, 22, 3, '2025-08-28 15:54:01', 1560, 'kbz', '01003892030300502083'),
(5, 23, 3, '2025-08-28 16:20:23', 450, 'kbz', 'alksdjfajoerjqwoejal'),
(6, 24, 3, '2025-08-28 16:21:35', 620, 'wave', 'wtoiruipur4i59'),
(7, 25, 3, '2025-08-28 17:23:40', 516, 'aya', 'iqwoeurq9080998'),
(8, 26, 3, '2025-08-28 17:27:17', 340, 'aya', '94205930556'),
(9, 27, 3, '2025-08-28 18:01:58', 840, 'kbz', 'gjflkgjsljglsfjg11'),
(10, 28, 3, '2025-08-28 18:07:37', 258, 'aya', 'ksdffjlkgjlggfjdojf7'),
(11, 29, 2, '2025-08-29 07:01:40', 565, 'wave', '01003892030300502083'),
(12, 30, 3, '2025-08-30 13:12:39', 2640, 'aya', 'fgsdfglsjgs123'),
(13, 31, 1, '2025-08-30 16:27:31', 990, 'kbz', 'gjflkgjsljglsfjg'),
(14, 32, 1, '2025-08-30 16:28:49', 1480, 'wave', '01003892030300502083'),
(15, 33, 3, '2025-08-30 17:42:50', 540, 'wave', 'fjdkgjoritjoerjirgkfjjgo1233'),
(16, 34, 31, '2025-08-31 09:59:42', 610, 'kbz', '01003892030300502456'),
(17, 36, 31, '2025-08-31 12:37:40', 730, 'AYA', '01003892030300502083'),
(18, 37, 34, '2025-08-31 16:34:10', 1090, 'KBZ', '566677788899867543'),
(19, 38, 1, '2025-09-01 10:18:23', 1150, 'AYA', '010038920303502080'),
(20, 39, 35, '2025-09-01 10:24:58', 300, 'Credit', '0100389203030050'),
(21, 40, 35, '2025-09-01 10:56:59', 215, 'AYA', '01003892030300502083'),
(22, 41, 35, '2025-09-01 15:39:45', 200, 'Wave', '01003892030300502083'),
(23, 42, 29, '2025-09-01 15:41:48', 140, 'KBZ', '01003892030300502083'),
(24, 43, 29, '2025-09-01 15:43:41', 365, 'KBZ', '01003892030300502083'),
(25, 44, 29, '2025-09-01 15:55:05', 215, 'Wave', '01003892030300502083'),
(26, 45, 29, '2025-09-01 15:57:57', 600, 'Wave', '01003892030300502083'),
(27, 46, 29, '2025-09-01 15:59:19', 245, 'Wave', 'oigpofdpogsd'),
(28, 47, 29, '2025-09-01 16:11:45', 280, 'Wave', '01003892030300502083'),
(29, 47, 29, '2025-09-01 16:12:46', 280, 'Wave', '01003892030300502083'),
(30, 47, 29, '2025-09-01 16:13:29', 280, 'Wave', '01003892030300502083'),
(31, 48, 29, '2025-09-01 16:14:42', 105, 'Wave', '01003892030300502083'),
(32, 51, 1, '2025-09-02 17:06:40', 1095, 'aYA', '01003892030300502083'),
(33, 56, 38, '2025-09-04 14:21:34', 680, 'KBZ', '01003892030300502083'),
(34, 58, 40, '2025-09-10 13:05:23', 610, 'KBZ', '01003892030300502083'),
(35, 59, 40, '2025-09-10 13:11:46', 645, 'AYA', 'oigpofdpogsd'),
(36, 60, 40, '2025-09-10 13:27:47', 915, 'AYA', 'fjdkgjoritjoerjirgkfjjgo1233'),
(37, 62, 41, '2025-09-10 14:26:18', 1100, 'AYA', '01003892030300502083'),
(38, 63, 3, '2025-11-10 08:10:36', 1050, 'KBZ', 'kfisdhfieoqero'),
(39, 64, 3, '2025-11-10 09:22:48', 1300, 'WAVE', 'dfiweoirwjeokflsddfd'),
(40, 65, 2, '2025-11-11 14:54:43', 6800, 'WAVE', 'uiiuouo09yyi'),
(41, 65, 2, '2025-11-11 14:57:15', 6800, 'WAVE', 'uiiuouo09yyi'),
(42, 67, 43, '2025-11-22 11:07:50', 185, 'AYA', 'iuiioouo778'),
(43, 68, 55, '2025-12-28 16:08:07', 420, 'KBZ', '89iuoiuo87675640o'),
(44, 69, 55, '2025-12-28 16:11:39', 180, 'KBZ', 'khuioiuouyuivjhbkj'),
(45, 70, 55, '2025-12-28 16:13:59', 150, 'WAVE', 'hhjkjkhoiyuiug'),
(46, 71, 59, '2025-12-30 16:50:31', 440, 'KBZ', 'glp5tp5op6eo36o'),
(47, 72, 59, '2025-12-30 18:05:04', 1150, 'KBZ', '45456565tyrtyrty'),
(48, 73, 59, '2026-01-07 14:55:08', 640, 'AYA', 'iohihhut78yuy989');

--
-- Triggers `tbpayment`
--
DELIMITER $$
CREATE TRIGGER `after_payment_insert` AFTER INSERT ON `tbpayment` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, is_seen) VALUES ('payment', NEW.paymentID, 0);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_payment_after_insert` AFTER INSERT ON `tbpayment` FOR EACH ROW BEGIN
    UPDATE tbbooking
    SET status = 'Paid'
    WHERE bookingID = NEW.bookingID;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbtourpackages`
--

CREATE TABLE `tbtourpackages` (
  `packID` int(11) NOT NULL,
  `locationID` int(11) NOT NULL,
  `packTitle` varchar(100) NOT NULL,
  `packType` varchar(100) NOT NULL,
  `activityType` varchar(200) NOT NULL,
  `pricePerPerson` int(11) NOT NULL,
  `packDuration` int(11) NOT NULL,
  `packfeatures` varchar(250) NOT NULL,
  `packImage` varchar(100) NOT NULL,
  `topLeftImage` varchar(100) NOT NULL,
  `buttomLeftImage` varchar(100) NOT NULL,
  `packDetails` varchar(250) NOT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbtourpackages`
--

INSERT INTO `tbtourpackages` (`packID`, `locationID`, `packTitle`, `packType`, `activityType`, `pricePerPerson`, `packDuration`, `packfeatures`, `packImage`, `topLeftImage`, `buttomLeftImage`, `packDetails`, `creationDate`, `updationDate`) VALUES
(1, 36, 'Mountain Spirit Trek', 'Group', 'Hiking', 80, 2, 'Picnic lunch on the summit', 'uploads/1756621832_kyarr inn taung.jpg', 'uploads/1756621832_Kyauk Kalat Pagoda.jpg', 'uploads/1756621832_hpa ann.jpg', 'Hpa-An, the capital of Kayin (Karen) State in southeastern Myanmar, is a town embraced by limestone mountains and winding rivers. Known for its mystical caves, spiritual sites, and rich Karen culture, it has long been a meeting', '2025-08-19 14:36:29', '2025-08-31 06:31:24'),
(3, 24, 'Floating Wonders of Inle Lake', 'Private', 'Boat Trip', 95, 3, 'Pick-up from Yangon city center and provide by private air-conditioned car.', 'uploads/1756623422_mine thauk.jpg', 'uploads/1756623258_Innle 2.jpg', 'uploads/1756623374_download.jpg', 'The Inlay Phaung Daw Oo Pagoda Festival is a major Buddhist festival held annually on Inle Lake in Myanmar, typically in September or October.This 18-day event attracts thousands of pilgrims and tourists, featuring unique leg-rowing boat races.', '2025-08-21 12:32:44', '2025-09-02 15:19:41'),
(4, 48, 'Wellness by the Waves', 'Honeymoon', 'Snorkeling, Horse Riding', 125, 3, 'Beachfront spa treatments & aromatherapy, Organic seafood & vegetarian meals, Free time to relax by the sea', 'uploads/1756625265_ngapali4.jpg', 'uploads/1756625265_ngapali1.jpg', 'uploads/1756625265_ngapali2.jpg', 'Inspired by the natural serenity of Ngapali, this wellness retreat is designed for travelers seeking rejuvenation of mind, body, and soul. Ideal for couples or solo travelers who want balance, calm, and luxury in a serene beach setting.', '2025-08-21 13:10:48', '2025-08-31 07:27:45'),
(5, 18, 'Bagan Sunrise & Balloon Experience', 'Honeymoon', 'Adventure', 220, 4, 'Hot air balloon flight at sunrise, champagne breakfast, private temple tour, romantic riverside dinner.', 'uploads/1756908879_bg1.jpg', 'uploads/1756908879_Thatbyinnyu.jpg', 'uploads/1756908112_anada.jpg', 'ise before dawn for a magical balloon ride over the Bagan plains, watching the sun illuminate thousands of temples below. Afterwards, explore the most significant monuments with your guide and finish the day with a candlelit riverside dinner. Ideal f', '2025-08-21 13:14:11', '2025-09-03 14:14:39'),
(6, 59, 'Golden Pagoda & Umbrella Craft', 'Group', 'Cultural', 50, 5, 'Transportation included, Hotel and breakfast and motorbike provided to tour around the city. Cultural Handicraft.', 'uploads/1756626665_pathein umbrella2.jpg', 'uploads/1756626665_chaungtha.jpg', 'uploads/1756626665_gawYanGyi.jpg', 'Start your journey with a visit to Shwemokhtaw Pagoda, one of the oldest and most sacred sites in Pathein, glowing with golden stupa spires. After exploring the peaceful temple grounds, you’ll move to a traditional umbrella workshop where the iconic ', '2025-08-21 13:17:23', '2025-08-31 07:51:05'),
(7, 25, 'Tazaungdaing Festival & Fire Balloon Spectacle', 'Group', 'Festival', 80, 3, 'Taunggyi sightseeing, full-day boat trip on Inle Lake (leg-rowing fishermen, floating gardens, Phaung Daw Oo Pagoda, village crafts).', 'uploads/1756909754_dazaungdaing.jpg', 'uploads/1756909754_shan.jpg', 'uploads/1756909754_Inle.jpg', 'Combine with Tazaungdaing Festival is also known as Festival of Lights, it takes place during new moon on the 8th month of the Buddhist calendar, marking the end of the rainy season. It also marks the end of the Kathina (Kahtein in Burmese) period. V', '2025-08-21 13:20:34', '2025-09-03 14:31:21'),
(8, 44, 'Thaton Ancient Kingdom Discovery', 'Family', 'Cultural', 50, 3, 'Visit Thaton highlights', 'uploads/1756910870_Yathaypyan Cave.jpg', 'uploads/1756910870_bat-cave.jpg', 'uploads/1756910870_Kawgun Cave.jpg', 'Step back into the legacy of the Mon Kingdom. Explore Thaton’s ancient pagodas and visit Shwezayan Pagoda, believed to date back to the 6th century. Wander through historical sites, learn about Mon traditions, and experience Buddhist devotion in this', '2025-08-21 13:26:30', '2025-09-03 14:47:50'),
(9, 20, 'Meiktila + Mount Popa Side Trip', 'Group', 'Hiking', 90, 2, 'Day trip to Mount Popa (volcano + Nat shrine), return to Meiktila via rural villages.', 'uploads/1756911775_popa.jpg', 'uploads/1756911775_meiktilaLake.jpg', 'uploads/1756911775_shew kyaung.jpg', 'Combine Meiktila’s lakeside charm with an adventurous day trip to Mount Popa. Climb the 777 steps to the golden monastery atop a volcanic plug, learn about Nat spirit traditions, and return via rural landscapes dotted with toddy palm trees.', '2025-08-22 05:57:58', '2025-09-03 15:02:55'),
(14, 18, 'Magical Bagan Sunrise & Sunset', 'Group', 'Cultural', 180, 2, 'Pick-up from Bagan/Nyaung-U hotels or airport with private air-conditioned car/van, hot-air balloon ride at sunrise, guided sightseeing around temples, and sunset experience at Shwesandaw Pagoda.', 'uploads/1756911874_bg3.jpg', 'uploads/1756911874_bg4.jpg', 'uploads/1756911874_bg1.jpg', 'Explore the UNESCO World Heritage site of Bagan with breathtaking sunrise and sunset views over ancient temples. Enjoy a hot-air balloon ride at sunrise, temple explorations, and an authentic visit to Nyaung-U village to experience traditional life.', '2025-08-22 11:33:55', '2025-09-03 15:04:34'),
(15, 26, 'Kalaw Hill Station Escape', 'Couple', 'Relaxation', 150, 2, 'St. Joseph’s Catholic Church, Kalaw Market, colonial-era buildings, sunset at Thein Taung Pagoda Hill.. Visit through villages of Pa’O, Danu, Taung Yoe; scenic farmland, rolling hills, forest trails; homestay with local families; arrival by boat acro', 'uploads/1756912690_kalaw.jpg', 'uploads/1756912690_yay yaung ma.jpg', 'uploads/1756912690_kalaw2.jpg', 'Discover Kalaw’s colonial charm and fresh mountain air. Wander through the colorful market with ethnic traders, admire pine-covered hills, visit colonial churches and pagodas, and end the day with sunset views from Thein Taung Hill. A gentle introduc', '2025-08-22 11:36:55', '2025-09-03 15:18:10'),
(16, 13, 'Minbu Shwesettaw Pagoda Pilgrimage', 'Religious', 'Spiritual', 90, 1, 'Pick-up from Magway or nearby city hotels with private air-conditioned car/van, guided visit to Shwesettaw Pagoda, meditation experience at a local monastery, and cultural orientation from local guides.', 'uploads/1756913864_man shwe set daw.jpg', 'uploads/1756913864_myathalon.jpg', 'uploads/1755883077_sql2.png', 'A spiritual pilgrimage to one of the most revered pagodas in Myanmar. Participate in meditation sessions with local monks and gain insight into the region’s deep-rooted Buddhist traditions.', '2025-08-22 11:39:10', '2025-09-03 15:39:00'),
(17, 12, 'Mya Tha Lun Pagoda & Historical Trek', 'Historical & Scenic', 'Cultural Trek', 130, 1, 'Pick-up from Magway city hotels with private air-conditioned car/van, guided village trek, handicraft workshop visit, and cultural orientation provided by local experts.', 'uploads/1756914008_myathalon.jpg', '', '', 'Explore the lesser-known gems of Magway with a visit to the serene Mya Tha Lun Pagoda. Enjoy guided treks through nearby villages and experience traditional artisan crafts at local workshops.', '2025-08-22 11:41:21', '2025-09-03 15:40:08'),
(18, 57, 'Pyay Honeymoon Riverside Retreat', 'Honeymoon / Couple', 'Romantic & Scenic Retreat', 160, 2, 'Pick-up from Yangon or Pyay hotels with private air-conditioned car/van, romantic riverside dinner experience, guided sightseeing, and boat excursion to Akauk Taung.', 'uploads/1756913201_a kount taung.jpg', 'uploads/1756913465_pyay shwesandaw.jpg', 'uploads/1755951598_camera.jpg', 'A romantic getaway for couples in the charming riverside city of Pyay. Visit the sacred Shwesandaw Pagoda, enjoy a sunset by the Irrawaddy River, explore the vibrant night market, and take a boat trip to see the unique cliff carvings of Akauk Taung.', '2025-08-23 12:19:58', '2025-09-03 15:31:05'),
(19, 24, 'Shan Heritage & Culture Trail', 'Group', 'Cultural, Historical', 120, 2, 'Pick-up from Heho Airport, hotel and breakfast provided, visit to Nyaung Shwe Monastery, explore Mingalar Market (local handicrafts)', 'uploads/1756015640_Innle 2.jpg', 'uploads/1756015640_mine thauk.jpg', 'uploads/1756015640_Innle 3.jpg', 'Dive into Shan culture and traditions with family-friendly activities. Learn cooking, explore local markets, and discover the township’s Buddhist heritage.', '2025-08-24 06:07:20', '2025-08-24 06:07:20'),
(20, 15, 'Royal Mandalay Heritage Walk', 'Group', 'Historical', 120, 2, 'Mandalay Airport free pick-up, hotel and breakfast provided', 'uploads/1756016573_oopaing.jpg', 'uploads/1756016573_ku tho daw.jpg', 'uploads/1756016573_Mandalay hill.jpg', 'Perfect days to explore the royal past of Mandalay and its golden pagodas. Suitable for families and groups wanting to see the city’s main heritage highlights.', '2025-08-24 06:22:53', '2025-08-24 06:22:53'),
(21, 36, 'Romantic Hillside Retreat', 'Couple', 'Relaxation', 190, 3, 'Stay in riverside boutique hotel, sunset dinner at hilltop pagoda', 'uploads/1756018527_hpa ann.jpg', 'uploads/1756018527_Kyauk Kalat Pagoda.jpg', 'uploads/1756018527_kyarr inn taung.jpg', 'Hpa-An is a hiker haven. Long flat dirt roads lead to towering limestone peaks where you can get a birds-eye view of the gold & green valley.Relaxing and romantic package perfect for newlyweds and couples wanting nature and intimacy.', '2025-08-24 06:55:27', '2025-08-24 06:55:27'),
(22, 58, 'Flavors of the City Yangon', 'Group', 'City Tour', 120, 2, 'International airport pick-up free, hotel and breakfast provided, transportation provided', 'uploads/1756019732_shwe da gone.jpg', 'uploads/1756019732_high court colonical building.jpg', 'uploads/1756019732_ka ya weik.jpg', 'A unique way to see everyday life in Yangon while mixing with locals and shopping for traditional souvenirs. A culinary adventure through Yangon’s night markets. Great for foodies who want to eat like locals. Dive into Yangon’s colonial past and vibr', '2025-08-24 07:15:32', '2025-08-31 05:17:23'),
(23, 58, 'Romantic Evening by the Lake', 'Honeymoon', 'Scenic', 100, 1, 'Sunset walk along the lakeside, Romantic dinner at Karaweik Palace cultural restaurant, Lake side hotel and city view', 'uploads/1756020496_ka ya weik.jpg', 'uploads/1756020496_ygn city view.jpg', 'uploads/1756020496_innya lake view.jpg', 'A romantic evening escape with beautiful lake views, cultural shows, and a candlelit dinner experience.', '2025-08-24 07:28:16', '2025-08-24 07:28:16'),
(24, 56, 'Palace & Mon Heritage Trail', 'Group', 'Historical', 100, 3, 'Visit to Kanbawzathadi Palace ruins and other well known places with provided transportation, hotel and breakfast', 'uploads/1756021121_bago kmztd palace.jpg', 'uploads/1756021121_shwe tgar lyaung pagoda.jpg', 'uploads/1756021121_shew maw daw.jpg', 'A perfect day for history lovers, showcasing the power and glory of the Mon Kingdom and its cultural legacy.', '2025-08-24 07:38:41', '2025-08-29 07:04:49'),
(25, 54, 'Mystical Kingdom Experience', 'Group', 'Historical', 125, 2, 'Transportation included, Hotel and breakfast and motorbike provided to tour around the ancient city of western Myanmar. Evening sunset viewpoint over temple ruins.', 'uploads/1756021992_mrauk u1.jpg', 'uploads/1756021992_koe thuagn temple  - mrauk u.jpg', 'uploads/1756021992_mrauk u3.jpg', 'A perfect cultural immersion into the ancient Rakhine kingdom with its most important temples and pagodas. For adventurers who love ancient ruins, hidden temples, and historical mysteries away from the crowds.', '2025-08-24 07:53:12', '2025-08-25 15:53:39'),
(26, 42, 'Kyaikhto Trek & Nature', 'Adventure', 'Trekking', 90, 2, 'Pick-up from Yangon city center and provide by private air-conditioned car.', 'uploads/1756622879_kyaiktiyo pagoda.jpg', 'uploads/1756622879_Kyaik Paw Law Buddha Statue.jpg', 'uploads/1756622879_yathetaung.jpg', 'Perfect for nature lovers and trekkers. A journey through dense forests and stunning landscapes, with a stop at refreshing hot springs. Riding cables from Yathetaung to Kyaiktiyo.', '2025-08-31 06:47:59', '2025-08-31 06:47:59'),
(27, 40, 'Mawlamyine Coastal Adventure', 'Family', 'Beach', 65, 2, 'Pick-up from Yangon city center and provide by private air-conditioned car .', 'uploads/1756624868_win sein taw ya.jpg', 'uploads/1756624868_mawlamyine bridge.jpg', 'uploads/1756913167_mawlamyine.jpg', 'A relaxing beach holiday with stunning coastlines, local seafood experiences, and leisurely strolls through Mawlamyine’s best spots.', '2025-08-31 07:21:08', '2025-09-03 15:26:07'),
(28, 40, 'Setse Beach & Kyaikkhami Escape', 'Family', 'Relaxation', 50, 2, 'Pick-up from Mawlamyine city hotels and provide by private air-conditioned car/van with driver for beach transfer and local sightseeing.', 'uploads/1756810159_setse beach.jpg', 'uploads/1756626283_kyaikkhami pagoda.jpg', 'uploads/1756810159_death railway.jpg', 'A perfect getaway for beach lovers. Soak in the sun on Setse Beach, visit the Kyaikkhami Pagoda, and enjoy a peaceful evening with stunning sunsets.', '2025-08-31 07:44:43', '2025-09-02 10:49:19'),
(29, 50, 'Chin State Explorer', 'Group', 'Trekking', 150, 6, 'Combination of Hakha viewpoint & museum, Falam colonial town, Mindat village trek, local markets and textile/handcraft shopping. Good variety of easy walks and one moderate trek.', 'uploads/1756905870_Rih.jpg', 'uploads/1756905870_chin cultural.jpg', 'uploads/1756905870_mountVictoria.jpg', 'A well-rounded 6 days itinerary that connects the highlights: start in Hakha (culture, weaving & views), continue to Falam (heritage architecture), then head south to Mindat for a 2-day trek and village homestay. Includes comfortable guesthouses, exp', '2025-09-03 13:24:30', '2025-09-03 13:24:30'),
(30, 34, 'Stunning views in Loikaw', 'Family', 'Relaxation', 60, 2, 'Pick-up from Loikaw airport or bus station. Local English-speaking or Burmese guide,', 'uploads/1756919897_Loikaw1.jpg', 'uploads/1756919897_Loikaw.jpg', 'uploads/1756919897_Loikaw2.jpg', 'Discover the hidden gem of Kayah State — Loikaw, a city of breathtaking pagodas on limestone hills, tranquil lakes, refreshing waterfalls, and unique cultural experiences with the famous Padaung (long-neck) women. Perfect for travelers who want both', '2025-09-03 17:18:17', '2025-09-03 17:19:40'),
(31, 49, 'Rakhine Coastal Life & Sunset Harbor Tour', 'Group', 'Cultural & Scenic', 95, 1, 'Start from Sittwe town center, tuk-tuk / private car, harbor boat ride, museum visit , seaside sunset viewpoint', 'uploads/1757008925_sittwe1.jpg', 'uploads/1757008925_sittwe2.jpg', 'uploads/1757008925_sittwe3.jpg', 'Experience the charm of Sittwe’s coastal life with a harbor tour, museum visit, and golden sunset by the sea', '2025-09-04 18:02:05', '2025-09-04 18:02:05'),
(32, 1, 'Manau Festival Experience', 'Group', 'Festival', 110, 3, 'Attend the Manau Festival (January), where Kachin communities gather for days of dancing, traditional costumes, and music. Guided immersion into Kachin traditions.', 'uploads/1757069503_maNaw.jpg', 'uploads/1757069503_MyitSone.jpg', 'uploads/1757069340_Indawgyi1.jpg', 'The Manau Festival is the most colorful celebration of the Kachin. Join the circle dances, enjoy traditional music, and taste ethnic dishes in a festival that unites Kachin people worldwide. A once-in-a-lifetime cultural immersion.', '2025-09-05 10:49:00', '2025-09-05 10:52:55'),
(33, 2, 'Expedition to Mt. Hkakabo Razi Base Camp', 'Adventure', 'Trekking', 100, 14, '2–3 week expedition to base camp of Southeast Asia’s highest mountain; jungle trekking, river crossings, camping, Rawang and Lisu villages.', 'uploads/1757069732_mountKhakaborazi.jpg', 'uploads/1757069732_putao.jpg', 'uploads/1757069732_putao1.jpg', 'This is Myanmar’s ultimate trekking challenge. Journey into untouched forests, cross rivers by bamboo rafts, and trek through remote villages to reach the base camp of Mt. Hkakabo Razi. Best for seasoned adventurers.', '2025-09-05 10:55:32', '2025-09-05 10:55:32'),
(34, 4, 'Machanbaw Scenic Escape', 'Family', 'Relaxation', 90, 2, 'Cross the colonial suspension bridge, explore Machanbaw town, rice fields, local market, sunset at Malikha riverside.', 'uploads/1757070345_ropeBridge.jpg', 'uploads/1757070345_malikha.jpg', 'uploads/1757070345_orchid.jpg', 'A short getaway to Machanbaw for travelers who want calm scenery and cultural discovery without extreme trekking. The suspension bridge and river views are perfect highlights.', '2025-09-05 11:05:45', '2025-09-05 11:05:45'),
(35, 46, 'Luxury Mergui Yacht Adventure', 'Honeymoon', 'Sailing', 2000, 7, 'Private yacht charter, diving/snorkeling in remote reefs, gourmet meals onboard, deserted island picnics.', 'uploads/1757072186_Myeik3.jpg', 'uploads/1757072186_NyaungOoPheeIsland.jpg', 'uploads/1757072186_myeik1.jpg', 'For honeymooners or luxury seekers, this package offers an exclusive yacht charter through the Myeik Archipelago. Swim with tropical fish, sip wine on deck, and sleep under the stars in secluded bays.', '2025-09-05 11:36:26', '2025-09-05 11:36:26'),
(36, 61, 'Wildlife & Crocodile Adventure', 'Group', 'Adventure', 200, 3, 'Crocodile breeding center, boat safari to spot crocodiles in the wild, night walk for nocturnal wildlife, mangrove camping experience.', 'uploads/1757073003_mainMaHla island.jpg', 'uploads/1757073003_mainMaHla island2.jpg', 'uploads/1757073003_Bogale2.jpg', 'For adventurous travelers! Stay overnight near the sanctuary and join guided crocodile-spotting tours. Learn about crocodile conservation projects and explore mangrove habitats by day and night.', '2025-09-05 11:50:03', '2025-09-05 11:50:03');

--
-- Triggers `tbtourpackages`
--
DELIMITER $$
CREATE TRIGGER `after_tbtourpackages_update` AFTER UPDATE ON `tbtourpackages` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, created_at)
    VALUES ('package', NEW.packID, NOW());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tbusermessages`
--

CREATE TABLE `tbusermessages` (
  `msgID` int(11) NOT NULL,
  `uID` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `msgemail` varchar(50) NOT NULL,
  `phNo` varchar(50) NOT NULL,
  `message` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbusermessages`
--

INSERT INTO `tbusermessages` (`msgID`, `uID`, `name`, `msgemail`, `phNo`, `message`) VALUES
(1, 0, 'kmo', 'nkmo901@gmail.com', '098765432', ' hekhsdfhroiewjoierjt'),
(3, 0, 'ShweYi', 'y@gmail.com', '0923456700', ' kdrhgiuwroeqp7889'),
(5, 5, 'Hlaing', 'h@gmail.com', '09234567001', ' fwjeorqoperquroieuoifjs'),
(6, 5, 'H', 'h@gmail.com', '09234567001', 'I love you so.'),
(7, 3, 'Lavu', 'kmo0@gmail.com', '09876789', ' We success!'),
(8, 3, 'Oo', 'nkmo901@gmail.com', '0912378900', ' Ha heee'),
(9, 3, 'Oo', 'nkmo901@gmail.com', '0912378900', 'I want to no more pls'),
(13, 3, 'Jenny', 'Jen@gmail.com', '0424730020', ' I appreciate for this loveeeeeeeee'),
(14, 3, 'Fav', 'fav@gmail.com', '0424730021', ' Hey Plssssssssssssss'),
(15, 3, 'Hanne', 'hn@gmail.com', '042473007', ' I appreciate for this love ittt'),
(16, 3, 'Grace', 'gr@gmail.com', '890083943', ' yolo he'),
(17, 3, 'Khun', 'fav@gmail.com', '0424730021', ' Hey Plssssssssssssss'),
(23, 3, 'Bech', 'bech@gmail.com', '0967501010', 'moving forward'),
(25, 3, 'Hily', 'Hi@gmail.com', '096750777', 'moving forward okie haaha'),
(26, 3, 'Vanboo', 'vanb@gmail.com', '09675077702', 'I love yo'),
(27, 3, 'Ookk', 'nkmo901@gmail.com', '0424730021', ' ahdiahoieowq'),
(28, 3, 'IOO', 'nkmo901@gmail.com', '0424730021', ' ahdiahoieowq'),
(29, 3, 'LynnO', 'nkmo901@gmail.com', '0424730021', ' ahdiahoieowq'),
(30, 1, 'Ei Ei', 'eaint@gmail.com', '042473002', ' dfadjfj'),
(31, 1, 'kmo', 'eaint@gmail.com', '042473002', ' dfadjfjodjfoisd'),
(32, 3, 'Ook', 'hello', '042473002', ' afkjdoiaiw'),
(35, 31, 'Shon lae', 'sh@gmail.com', '09042473002', 'It is so comfortable. Thank you for making daily life easily.'),
(36, 38, 'zan ', 'zan@gmail.com', '090424730024', ' Hee hee, I like it!'),
(37, 38, 'zan ', 'zan@gmail.com', '090424730024', 'Ok Thank you'),
(38, 39, 'Kham', 'k24@gmail.com', '042473002', 'I got cha '),
(39, 3, 'Ei Ei', 'nkmo901@gmail.com', '962473002', 'uiyuikhkhkuigtyu'),
(40, 41, 'Wutyi Htet Oo', 'wyi@gmail.com', '987654321', 'Your system is very good.'),
(41, 41, 'Wutyi Htet Oo', 'wyi@gmail.com', '987654321', 'Your system is very good.');

--
-- Triggers `tbusermessages`
--
DELIMITER $$
CREATE TRIGGER `after_message_insert` AFTER INSERT ON `tbusermessages` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, is_seen)
    VALUES ('message', NEW.msgID, 0);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uID` int(11) NOT NULL,
  `userType` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `uname` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uID`, `userType`, `email`, `uname`, `password`) VALUES
(1, 'admin', 'admin1@trripora.com', 'admin1', '@dmin12025'),
(2, 'user', 'eaint@gmail.com', 'eaint', 'e1234'),
(3, 'user', 'nkmo901@gmail.com', 'kmo', '123'),
(5, 'user', 'w@gmail.com', 'wutyi', 'hello9'),
(6, 'user', 'b@gmail.com', 'Bella', 'bb789'),
(7, 'user', 'dd@gmail.com', 'Jdam', 'dam00'),
(9, 'user', 'yu@gmail.com', 'Yuri', '$2y$10$rcHLI145QTY4P'),
(11, 'user', 'wf@gmail.com', 'Wise Fy', '$2y$10$fXjmd/kt5iDuk'),
(12, 'user', 'july@gmail.com', 'Julie', '$2y$10$Bvbf4exF6ZAIT'),
(13, 'user', 'mom@gmail.com', 'mom', '$2y$10$PfMc32yDl8wjH'),
(14, 'user', 'Quri@gmail.com', 'Quri', '$2y$10$PBAf1iLmlZAB4'),
(15, 'user', 'po@gmail.com', 'Po', '$2y$10$3Vk10tUP8irQn'),
(16, 'user', 'han1@gmail.com', 'Han', '$2y$10$j/O7O9yQUCfu2'),
(17, 'user', 'Go@gmail.com', 'Go', '$2y$10$Un3h5ZvFm9t7Y'),
(18, 'user', 'hi@gmail.com', 'Hi', '$2y$10$QHdE/PLpeEnZB'),
(19, 'user', 'rl@gmail.com', 'Rola', '$2y$10$Ch8EhpqmOUgT4'),
(21, 'user', 'yan1@gmail.com', 'yan', '$2y$10$eYkqnbMhkki.T'),
(22, 'user', 'su@gmail.com', 'Su', '$2y$10$Ij4b6ksBQ.lc/'),
(23, 'user', 'n1@gmail.com', 'Nancy', '$2y$10$4wj5wTG7U//NE'),
(24, 'user', 't1@gmail.com', 'Tun', '$2y$10$jVvP.gapW9aNS'),
(25, 'user', 'g1@gmail.com', 'Grazy', '$2y$10$l8/tb21f8crdT'),
(26, 'user', 'foli@gmail.com', 'Foli', '$2y$10$qBXQzk9Y2EI/d'),
(27, 'user', 'boo@gmail.com', 'Boo', '$2y$10$eDQWWIJqX/rhL'),
(28, 'user', 'co@gmail.com', 'Coco', '$2y$10$65NDdHN6Gjtgd'),
(29, 'user', 'ella@gmail.com', 'Ella', '$2y$10$6nChGeGIPMn5V'),
(31, 'user', 'kmo1@gmail.com', 'Kham Moe Oo', '$2y$10$4Ki7h0rsySqnn'),
(33, 'user', 'wyoo@gmail.com', 'Wutyi Htet Oo', '$2y$10$imA6qw/eBJ0ZD'),
(35, 'user', 'True@gmail.com', 'True vyy', '$2y$10$rnOVyW6DmkrXV'),
(36, 'user', 'aye1@gmail.com', 'Aye Thuzar', '$2y$10$83xH3yAnu9Ukp'),
(37, 'user', 'petty@gmail.com', 'Petty', '$2y$10$7TAJiMrq4UlJg'),
(38, 'user', 'zan@gmail.com', 'Zan Zan', '$2y$10$w7y1nJSCNwwMV'),
(39, 'user', 'k24@gmail.com', 'Kham', '$2y$10$KzKGZ72I6gGQ3'),
(40, 'user', 'daisy@gmail.com', 'Daisy', '$2y$10$uVSk7OIONY4wP'),
(41, 'user', 'wyi@gmail.com', 'Wyii', '$2y$10$Vj7caqVD2GTRl'),
(42, 'user', 'xam@gmail.com', 'Xam', '$2y$10$vYxo8Gv/EgH2h'),
(43, 'user', 'qri@gmail.com', 'Qri', '$2y$10$/xdwVhUlQWWf4LQm9UUnq.qHVRI2FYghtaHxQnqMoLKXNNdtX6z0.'),
(44, 'user', 'flower@gmail.com', 'flower', '$2y$10$A5AJwrrZVxrGkPefUqOh0.ujFgVv7wMXZ8t82Cj4HVJKqs7AFVkSu'),
(45, 'admin', 'admin1@tripora.com', 'Admin1', '$2y$10$VkuFnd/FAniyIucJwKLb/ue/xAuz6QYBaJjTR8LFKRoSif7qgNKIO'),
(46, 'user', 'yiq@gmail.com', 'Yi Qing', '$2y$10$hDg27vY0TqMi50ZZU6OW.ul4bwUNu/7tvEMD7rc22DmoO8z9TcGry'),
(47, 'user', 'joyy@gmail.com', 'Joyy', '$2y$10$gn24hNTegE7aqRvEk5vY/e7u1GzgEyuY6TlaYnESc.d0N.LVDwi5i'),
(48, 'user', 'kagura@gmail.com', 'Kagura', '$2y$10$uOgVCbWIHWG1tXvAf9tLNu2zSPC2nBm5LXglYzdObBzHkzNiALWde'),
(49, '', 'wan@gmail.com', 'Wan Wan', '$2y$10$n0aAVipBmck4U7VqAPpxjebS7AQO3WC4Wwws8soR2BpD0WwBDyI0S'),
(50, '', 'miya@gmail.com', 'Miya', '$2y$10$U8X0luXZqBg8109CEZGtXe5cIO0THNldBlj0JQuv7/O6gW1IuswZi'),
(51, '', 'rit@gmail.com', 'Rit', '$2y$10$akeUqhLWUpkaQxjZF9Wvrem6aXw2fl8xLfcX2l.tfRH99dcu3L53q'),
(52, '', 'yuri@gmail.com', 'Yuri', '$2y$10$rlYPPpMb8DPfueoKHoNNmeo1ak7HuANWKBqaXagRi33.g0uhhK1WW'),
(53, 'user', 'loli@gmail.com', 'Lolipop', '$2y$10$rKLo9z/LZGJ66Uinva4fJOMx6P.fkjPsB7juWYLcJfS36plCTfYfK'),
(54, 'user', 'jk@gmail.com', 'Jk Sophia', '$2y$10$qkv/wnQSg3I83HoGynpRcuX7loPrBwqq5fmZzfbHdKsWMSH.n0TNW'),
(55, 'user', 'wonder@gmail.com', 'Wonderry', '$2y$10$DLcBK1HpUobVYrIZPX4Z1eF2Jk.ViZkfZygq1sZ/PSIli/09ZxTGy'),
(56, 'user', 'art@gmail.com', 'ArTy', '$2y$10$p2zfYP/JXJy7MrY2H9c2luc1BNAeFBR4nqJunLME9HYKEjRvP0lsK'),
(57, 'user', 'poopoo@gmail.com', 'PooPoo', '$2y$10$b5Wn/ukoMdXsq0QXTjwsBODMnirIbvxR9kOiXFYfxIENPE9Ch29oa'),
(58, 'user', 'thwalthar@gmail.com', 'Thwal Thar', '$2y$10$wWzkIv8Rf/dpI4yQH1NJAO97ZgYBerjsQhgtgnHZK1pkMLLof/f2G'),
(59, 'user', 'nangkham@gmail.com', 'NangKham', '$2y$10$0Bzl6LIErZRSSuFF9J3Y.uzZ42PQw3ifBseCiGFX0nJklW6A2ogW6');

--
-- Triggers `user`
--
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `user` FOR EACH ROW BEGIN
    INSERT INTO notifications (type, reference_id, is_seen) VALUES ('user', NEW.uID, 0);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `delete_user_bookings` AFTER DELETE ON `user` FOR EACH ROW BEGIN
    DELETE FROM tbbooking WHERE uID = OLD.uID;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`locationID`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbbooking`
--
ALTER TABLE `tbbooking`
  ADD PRIMARY KEY (`bookingID`);

--
-- Indexes for table `tbdestinaton`
--
ALTER TABLE `tbdestinaton`
  ADD PRIMARY KEY (`destinationID`,`locationID`);

--
-- Indexes for table `tbhotel`
--
ALTER TABLE `tbhotel`
  ADD PRIMARY KEY (`hotelID`);

--
-- Indexes for table `tbpayment`
--
ALTER TABLE `tbpayment`
  ADD PRIMARY KEY (`paymentID`);

--
-- Indexes for table `tbtourpackages`
--
ALTER TABLE `tbtourpackages`
  ADD PRIMARY KEY (`packID`);

--
-- Indexes for table `tbusermessages`
--
ALTER TABLE `tbusermessages`
  ADD PRIMARY KEY (`msgID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `locationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=303;

--
-- AUTO_INCREMENT for table `tbbooking`
--
ALTER TABLE `tbbooking`
  MODIFY `bookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `tbdestinaton`
--
ALTER TABLE `tbdestinaton`
  MODIFY `destinationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=248;

--
-- AUTO_INCREMENT for table `tbhotel`
--
ALTER TABLE `tbhotel`
  MODIFY `hotelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `tbpayment`
--
ALTER TABLE `tbpayment`
  MODIFY `paymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `tbtourpackages`
--
ALTER TABLE `tbtourpackages`
  MODIFY `packID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tbusermessages`
--
ALTER TABLE `tbusermessages`
  MODIFY `msgID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
