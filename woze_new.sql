-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 07:59 AM
-- Server version: 8.0.40
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `woze_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int NOT NULL,
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `body`, `created_by`, `created_at`) VALUES
(1, 'Welcome to WCU Online Clearance', 'Students can submit and track their clearance requests through this system.', 1, '2026-10-03 07:00:44'),
(2, 'Clearance starting date announcements', 'Dear wachemo university students, your clearance management registration will be on October 08,2018', 1, '2026-10-06 12:10:25'),
(3, 'Hello', 'Hello everyone....................................', 1, '2026-12-21 21:49:13'),
(4, 'clearance', '15 to 20', 1, '2026-12-23 07:02:14'),
(5, 'clearabn', '12 to56', 1, '2026-12-23 12:24:19');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint NOT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity`, `entity_id`, `details`, `ip_address`, `created_at`) VALUES
(1, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:05:24'),
(2, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:07:22'),
(3, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:07:47'),
(4, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:08:08'),
(5, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:08:58'),
(6, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:11:23'),
(7, 4, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:11:48'),
(8, 4, 'SUBMIT_CLEARANCE', 'clearance', '1', 'Student submitted clearance request', '::1', '2026-10-03 07:12:49'),
(9, 4, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:14:17'),
(10, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:14:45'),
(11, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:15:34'),
(12, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:15:57'),
(13, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '2', 'APPROVED ', '::1', '2026-10-03 07:16:27'),
(14, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:16:41'),
(15, 4, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:17:06'),
(16, 4, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:18:08'),
(17, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:18:21'),
(18, 1, 'CREATE_STUDENT', 'student', '1501122', NULL, '::1', '2026-10-03 07:19:58'),
(19, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:32:48'),
(20, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:36:21'),
(21, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:37:13'),
(22, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:54:27'),
(23, 3, 'CHANGE_PASSWORD', 'users', '3', NULL, '::1', '2026-10-03 07:56:01'),
(24, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 07:56:29'),
(25, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 07:56:49'),
(26, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 08:07:50'),
(27, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 11:36:42'),
(28, 3, 'LEND_MATERIAL', 'lend', '0', NULL, '::1', '2026-10-03 11:41:23'),
(29, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-03 11:43:00'),
(30, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 11:43:22'),
(31, 1, 'CREATE_STUDENT', 'student', '1501133', NULL, '::1', '2026-10-03 11:48:20'),
(32, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-03 12:24:43'),
(33, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-04 07:27:03'),
(34, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-04 07:31:13'),
(35, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-04 07:31:47'),
(36, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-04 07:34:43'),
(37, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-04 07:40:04'),
(38, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-04 07:41:25'),
(39, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-04 14:09:56'),
(40, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 13:25:54'),
(41, 2, 'UPDATE_STUDENT', 'student', 'WCU/IS/001/17', 'Registrar updated student academic information', '::1', '2026-10-05 13:27:12'),
(42, 2, 'UPDATE_STUDENT', 'student', '1501133', 'Registrar updated student academic information', '::1', '2026-10-05 13:28:24'),
(43, 2, 'UPDATE_STUDENT', 'student', '1501122', 'Registrar updated student academic information', '::1', '2026-10-05 13:29:15'),
(44, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 13:30:10'),
(45, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 13:30:19'),
(46, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 14:57:32'),
(47, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 14:59:50'),
(48, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 14:59:57'),
(49, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 15:00:35'),
(50, 4, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 15:01:56'),
(51, 4, 'CHANGE_PASSWORD', 'users', '4', NULL, '::1', '2026-10-05 15:05:00'),
(52, 4, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 15:05:19'),
(53, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 15:05:42'),
(54, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 15:22:37'),
(55, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 15:49:47'),
(56, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 15:53:46'),
(57, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 15:53:53'),
(58, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 15:57:49'),
(59, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 15:59:28'),
(60, 3, 'LEND_MATERIAL', 'lend', '0', NULL, '::1', '2026-10-05 16:01:36'),
(61, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 16:02:06'),
(62, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:04:47'),
(63, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:09:24'),
(64, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:09:40'),
(65, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:09:43'),
(66, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:12:05'),
(67, 3, 'LEND_MATERIAL', 'lend', '0', NULL, '::1', '2026-10-05 18:14:17'),
(68, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:16:13'),
(69, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:17:05'),
(70, 1, 'UPDATE_STUDENT', 'student', 'WCU/IS/001/17', 'Registrar updated student academic information', '::1', '2026-10-05 18:18:49'),
(71, 1, 'CREATE_USER', 'user', '0', 'role=OFFICER', '::1', '2026-10-05 18:21:22'),
(72, 1, 'TOGGLE_OFFICE', 'office', '11', NULL, '::1', '2026-10-05 18:30:07'),
(73, 1, 'TOGGLE_OFFICE', 'office', '11', NULL, '::1', '2026-10-05 18:30:18'),
(74, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:32:57'),
(75, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:40:14'),
(76, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:40:23'),
(77, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:41:08'),
(78, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:41:48'),
(79, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:42:04'),
(80, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:42:12'),
(81, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:43:10'),
(82, 5, 'SUBMIT_CLEARANCE', 'clearance', '2', 'Student submitted clearance request', '::1', '2026-10-05 18:49:53'),
(83, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:59:01'),
(84, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:59:16'),
(85, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 18:59:33'),
(86, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 18:59:41'),
(87, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '13', 'APPROVED ', '::1', '2026-10-05 19:00:23'),
(88, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 19:00:39'),
(89, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 19:00:47'),
(90, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 19:01:10'),
(91, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 19:01:18'),
(92, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 19:03:27'),
(93, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 19:03:36'),
(94, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 19:05:20'),
(95, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-05 19:05:32'),
(96, 2, 'EXPORT_CLEARANCE_REPORT', 'report', NULL, 'CSV export', '::1', '2026-10-05 19:05:59'),
(97, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-05 19:07:18'),
(98, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:28:25'),
(99, 2, 'CHANGE_PASSWORD', 'users', '2', NULL, '::1', '2026-10-06 06:29:28'),
(100, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 06:31:39'),
(101, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:31:58'),
(102, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 06:34:28'),
(103, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:34:39'),
(104, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 06:36:56'),
(105, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:37:17'),
(106, 1, 'CREATE_USER', 'user', '8', 'role=OFFICER', '::1', '2026-10-06 06:41:55'),
(107, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 06:42:48'),
(108, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:43:08'),
(109, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 06:49:28'),
(110, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 06:58:21'),
(111, 8, 'CREATE_MATERIAL', 'material', '0', 'Football', '::1', '2026-10-06 06:59:56'),
(112, 8, 'CREATE_MATERIAL', 'material', '0', 'Basket ball', '::1', '2026-10-06 07:01:38'),
(113, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 07:02:34'),
(114, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 07:02:50'),
(115, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 07:06:07'),
(116, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 07:06:12'),
(117, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 07:26:32'),
(118, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 07:26:41'),
(119, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:08:19'),
(120, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 08:16:50'),
(121, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:25:10'),
(122, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 08:38:52'),
(123, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:41:58'),
(124, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 08:42:04'),
(125, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:42:53'),
(126, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 08:43:00'),
(127, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:43:25'),
(128, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 08:43:33'),
(129, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 08:43:57'),
(130, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 11:35:37'),
(131, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 11:51:28'),
(132, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 11:51:34'),
(133, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 11:52:00'),
(134, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 11:52:17'),
(135, 1, 'CREATE_ANNOUNCEMENT', 'announcement', '2', NULL, '::1', '2026-10-06 12:10:25'),
(136, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 12:12:43'),
(137, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 12:13:13'),
(138, 5, 'CREATE_SUPPORT_MESSAGE', 'support', '2', 'User submitted a system support request', '::1', '2026-10-06 12:14:25'),
(139, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 12:14:31'),
(140, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-06 12:14:47'),
(141, 1, 'UPDATE_SUPPORT_MESSAGE', 'support', '2', 'Administrator updated support message', '::1', '2026-10-06 12:16:24'),
(142, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-06 12:26:20'),
(143, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 06:05:07'),
(144, 1, 'TOGGLE_OFFICE', 'office', '1', NULL, '::1', '2026-10-07 06:08:35'),
(145, 1, 'TOGGLE_OFFICE', 'office', '1', NULL, '::1', '2026-10-07 06:08:46'),
(146, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 06:10:14'),
(147, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 06:10:25'),
(148, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 06:15:09'),
(149, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 06:15:18'),
(150, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 06:23:18'),
(151, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 06:46:40'),
(152, 8, 'CREATE_MATERIAL', 'material', '0', 'Football', '::1', '2026-10-07 06:47:49'),
(153, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 06:48:02'),
(154, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 06:52:38'),
(155, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 06:53:34'),
(156, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 11:55:25'),
(157, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 11:57:13'),
(158, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 11:57:31'),
(159, 3, 'CREATE_MATERIAL', 'material', '0', 'Reference books', '::1', '2026-10-07 11:59:31'),
(160, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 12:00:36'),
(161, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 12:00:47'),
(162, 1, 'CREATE_USER', 'user', '9', 'role=OFFICER', '::1', '2026-10-07 12:04:05'),
(163, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 12:04:43'),
(164, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 12:05:05'),
(165, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 12:06:15'),
(166, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 12:06:30'),
(167, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 12:06:48'),
(168, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 12:06:54'),
(169, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:00:16'),
(170, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:33:51'),
(171, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:41:29'),
(172, 1, 'UPDATE_USER', 'user', '6', 'role=STUDENT', '::1', '2026-10-07 13:43:23'),
(173, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:49:25'),
(174, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:49:31'),
(175, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:50:51'),
(176, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:50:58'),
(177, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:52:31'),
(178, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:52:38'),
(179, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:54:28'),
(180, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:54:38'),
(181, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:54:58'),
(182, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:55:03'),
(183, 1, 'UPDATE_OFFICE', 'office', '5', 'Sports', '::1', '2026-10-07 13:55:52'),
(184, 1, 'UPDATE_USER', 'user', '8', 'role=OFFICER', '::1', '2026-10-07 13:56:50'),
(185, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-07 13:59:03'),
(186, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 13:59:15'),
(187, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 13:59:21'),
(188, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:01:39'),
(189, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:01:46'),
(190, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:02:06'),
(191, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:28:22'),
(192, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:29:27'),
(193, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:30:00'),
(194, 1, 'UPDATE_USER', 'user', '4', 'role=STUDENT', '::1', '2026-10-07 14:32:55'),
(195, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:41:36'),
(196, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:41:43'),
(197, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:43:29'),
(198, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:43:38'),
(199, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:45:47'),
(200, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:45:54'),
(201, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:46:12'),
(202, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:46:24'),
(203, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:53:23'),
(204, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:53:37'),
(205, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:54:57'),
(206, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:55:06'),
(207, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:55:21'),
(208, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:55:35'),
(209, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 14:56:54'),
(210, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 14:57:09'),
(211, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 15:06:51'),
(212, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 15:08:51'),
(213, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 15:11:06'),
(214, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 18:52:46'),
(215, 6, 'SUBMIT_CLEARANCE', 'clearance', '3', 'Student submitted clearance request', '::1', '2026-10-07 18:54:02'),
(216, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 18:54:31'),
(217, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 18:54:44'),
(218, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '26', 'APPROVED ', '::1', '2026-10-07 18:55:23'),
(219, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '5', 'APPROVED ', '::1', '2026-10-07 18:55:57'),
(220, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 18:56:06'),
(221, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 18:56:15'),
(222, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 18:56:38'),
(223, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 18:56:47'),
(224, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 18:57:45'),
(225, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-07 19:03:39'),
(226, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-07 19:07:28'),
(227, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 05:53:33'),
(228, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 05:54:08'),
(229, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 05:54:16'),
(230, 1, 'CREATE_OFFICE', 'office', '12', 'Student SSD', '::1', '2026-10-08 05:56:50'),
(231, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-08 05:59:23'),
(232, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 06:12:36'),
(233, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 06:15:45'),
(234, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 06:20:06'),
(235, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 06:48:34'),
(236, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 06:49:12'),
(237, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 14:45:08'),
(238, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 14:46:37'),
(239, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 14:46:43'),
(240, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 14:48:37'),
(241, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 14:51:01'),
(242, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 14:52:06'),
(243, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 14:52:18'),
(244, 1, 'UPDATE_USER', 'user', '4', 'role=STUDENT', '::1', '2026-10-08 14:55:32'),
(245, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 15:01:57'),
(246, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 15:02:15'),
(247, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 15:03:31'),
(248, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 15:03:40'),
(249, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-08 15:04:28'),
(250, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 15:14:09'),
(251, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 15:47:15'),
(252, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 15:47:19'),
(253, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 19:42:10'),
(254, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 19:43:00'),
(255, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 19:44:32'),
(256, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 19:54:03'),
(257, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 19:54:33'),
(258, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 20:01:49'),
(259, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 20:02:01'),
(260, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 20:04:07'),
(261, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-08 20:04:16'),
(262, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '16', 'APPROVED ', '::1', '2026-10-08 20:05:13'),
(263, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-08 20:07:36'),
(264, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:00:53'),
(265, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:02:08'),
(266, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:02:21'),
(267, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '27', 'APPROVED ', '::1', '2026-10-10 18:07:30'),
(268, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '18', 'APPROVED ', '::1', '2026-10-10 18:07:49'),
(269, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:07:53'),
(270, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:08:05'),
(271, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:12:32'),
(272, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:13:01'),
(273, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:22:23'),
(274, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:22:34'),
(275, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:24:01'),
(276, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:24:08'),
(277, 1, 'UPDATE_OFFICE', 'office', '8', 'Dormitory', '::1', '2026-10-10 18:24:58'),
(278, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:26:30'),
(279, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-10 18:26:38'),
(280, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-10 18:29:53'),
(281, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:13:32'),
(282, 2, 'CREATE_STUDENT', 'student', '1501199', 'Registrar created student account', '::1', '2026-10-16 18:17:52'),
(283, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:18:24'),
(284, 10, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:18:46'),
(285, 10, 'SUBMIT_CLEARANCE', 'clearance', '4', 'Student submitted clearance request', '::1', '2026-10-16 18:19:41'),
(286, 10, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:19:47'),
(287, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:19:53'),
(288, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '32', 'APPROVED ', '::1', '2026-10-16 18:20:07'),
(289, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:20:25'),
(290, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:20:34'),
(291, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '35', 'APPROVED ', '::1', '2026-10-16 18:20:43'),
(292, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:20:47'),
(293, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:21:13'),
(294, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:21:34'),
(295, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:21:40'),
(296, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '36', 'APPROVED ', '::1', '2026-10-16 18:21:49'),
(297, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:21:54'),
(298, 10, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:22:03'),
(299, 10, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:22:25'),
(300, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:22:36'),
(301, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:23:50'),
(302, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:24:00'),
(303, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:24:16'),
(304, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:24:22'),
(305, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:24:39'),
(306, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:24:53'),
(307, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:25:08'),
(308, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-16 18:25:24'),
(309, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-16 18:25:45'),
(310, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:02:41'),
(311, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:13:01'),
(312, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:13:07'),
(313, 1, 'UPDATE_OFFICE', 'office', '5', 'Sport Officer', '::1', '2026-10-21 06:13:52'),
(314, 1, 'UPDATE_USER', 'user', '8', 'role=OFFICER', '::1', '2026-10-21 06:16:05'),
(315, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:16:30'),
(316, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:16:38'),
(317, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:22:07'),
(318, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:22:17'),
(319, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-21 06:23:56'),
(320, 1, 'REMOVE_OFFICER_ASSIGNMENT', 'officer', '8', NULL, '::1', '2026-10-21 06:24:52'),
(321, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-21 06:25:32'),
(322, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:26:11'),
(323, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:26:19'),
(324, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:42:17'),
(325, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:42:24'),
(326, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-21 06:42:54'),
(327, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-21 06:42:59'),
(328, 1, 'ASSIGN_OFFICER', 'officer', '8', 'office_id=5', '::1', '2026-10-21 06:43:50'),
(329, 10, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-22 06:16:26'),
(330, 10, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-22 06:16:40'),
(331, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-22 06:16:48'),
(332, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-22 06:23:31'),
(333, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-10-22 06:23:35'),
(334, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-10-22 06:23:56'),
(335, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:21:26'),
(336, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 20:21:35'),
(337, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:21:40'),
(338, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 20:42:40'),
(339, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:42:45'),
(340, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '8', 'office_id=5; office=Sports', '::1', '2026-11-04 20:44:21'),
(341, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 20:46:16'),
(342, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:46:28'),
(343, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 20:54:36'),
(344, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:54:48'),
(345, 8, 'LEND_MATERIAL', 'lend', '4', 'office_id=5 quantity=1', '::1', '2026-11-04 20:55:48'),
(346, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 20:56:36'),
(347, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 20:56:41'),
(348, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '7', 'APPROVED ', '::1', '2026-11-04 20:57:38'),
(349, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:23:37'),
(350, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 21:23:44'),
(351, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:26:42'),
(352, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 21:30:08'),
(353, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:35:53'),
(354, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 21:35:57'),
(355, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:38:21'),
(356, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 21:38:27'),
(357, 2, 'EXPORT_CLEARANCE_REPORT', 'report', NULL, 'CSV export', '::1', '2026-11-04 21:39:10'),
(358, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:39:45'),
(359, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-04 21:39:57'),
(360, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-04 21:40:10'),
(361, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 16:43:48'),
(362, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '24', 'APPROVED ', '::1', '2026-11-10 16:44:08'),
(363, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 16:44:34'),
(364, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 16:44:43'),
(365, 1, 'CREATE_USER', 'user', '11', 'role=OFFICER', '::1', '2026-11-10 17:04:57'),
(366, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:05:22'),
(367, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:06:05'),
(368, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:06:32'),
(369, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:06:38'),
(370, 1, 'UPDATE_USER', 'user', '11', 'role=OFFICER', '::1', '2026-11-10 17:07:52'),
(371, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '11', 'office_id=4; office=Faculty Dean', '::1', '2026-11-10 17:08:20'),
(372, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:08:28'),
(373, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:08:33'),
(374, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '33', 'APPROVED ', '::1', '2026-11-10 17:08:44'),
(375, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '25', 'APPROVED ', '::1', '2026-11-10 17:08:46'),
(376, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '4', 'APPROVED ', '::1', '2026-11-10 17:08:52'),
(377, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '15', 'APPROVED ', '::1', '2026-11-10 17:08:53'),
(378, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:09:00'),
(379, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:09:06'),
(380, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:16:50'),
(381, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:16:56'),
(382, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:17:35'),
(383, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:17:41'),
(384, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '9', 'office_id=7; office=Cafeteria', '::1', '2026-11-10 17:17:55'),
(385, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:18:02'),
(386, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 17:18:07'),
(387, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 17:18:45'),
(388, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:07:24'),
(389, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:15:20'),
(390, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:15:24'),
(391, 1, 'CREATE_USER', 'user', '12', 'role=OFFICER', '::1', '2026-11-10 18:18:03'),
(392, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '12', 'office_id=8; office=Dormitory', '::1', '2026-11-10 18:18:30'),
(393, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:18:34'),
(394, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:18:59'),
(395, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '37', 'APPROVED ', '::1', '2026-11-10 18:20:45'),
(396, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '28', 'APPROVED ', '::1', '2026-11-10 18:20:47'),
(397, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '19', 'APPROVED ', '::1', '2026-11-10 18:20:49'),
(398, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '8', 'APPROVED ', '::1', '2026-11-10 18:20:50'),
(399, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:49:02'),
(400, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:49:10'),
(401, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:51:05'),
(402, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:51:12'),
(403, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:56:38'),
(404, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:56:44'),
(405, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-10 18:57:10'),
(406, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-10 18:57:16'),
(407, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-15 13:47:17'),
(408, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-15 13:47:43'),
(409, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-15 13:47:51'),
(410, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-15 13:48:19'),
(411, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-15 13:48:26'),
(412, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 12:30:34'),
(413, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 12:39:08'),
(414, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 12:39:13'),
(415, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:13:29'),
(416, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 17:13:47'),
(417, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:13:55'),
(418, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:13:55'),
(419, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 17:29:32'),
(420, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:29:39'),
(421, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 17:30:50'),
(422, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:30:55'),
(423, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 17:35:55'),
(424, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 17:36:02'),
(425, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 18:58:57'),
(426, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 18:58:58'),
(427, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 18:59:23'),
(428, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 18:59:28'),
(429, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 19:00:52'),
(430, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 19:01:00'),
(431, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 19:01:00'),
(432, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 19:05:41'),
(433, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 19:05:52'),
(434, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 19:06:54'),
(435, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-16 19:07:00'),
(436, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-16 19:08:19'),
(437, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:16:16'),
(438, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:18:01'),
(439, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:18:08'),
(440, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:18:34'),
(441, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:19:10'),
(442, 1, 'CREATE_USER', 'user', '13', 'role=OFFICER', '::1', '2026-11-17 17:20:34'),
(443, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '13', 'office_id=1; office=Bookstore', '::1', '2026-11-17 17:21:02'),
(444, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:21:11'),
(445, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:21:37'),
(446, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '1', 'APPROVED ', '::1', '2026-11-17 17:22:01'),
(447, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '31', 'APPROVED ', '::1', '2026-11-17 17:22:03'),
(448, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '23', 'APPROVED ', '::1', '2026-11-17 17:22:04'),
(449, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '12', 'APPROVED ', '::1', '2026-11-17 17:22:13'),
(450, 13, 'CREATE_MATERIAL', 'material', '8', 'Reference books', '::1', '2026-11-17 17:23:15'),
(451, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:23:41'),
(452, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:23:53'),
(453, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:24:23'),
(454, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:24:32'),
(455, 1, 'CREATE_USER', 'user', '14', 'role=OFFICER', '::1', '2026-11-17 17:31:00'),
(456, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '14', 'office_id=12; office=Student SSD', '::1', '2026-11-17 17:32:29'),
(457, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:32:40'),
(458, 14, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:33:17'),
(459, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '34', 'APPROVED ', '::1', '2026-11-17 17:33:35'),
(460, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '17', 'APPROVED ', '::1', '2026-11-17 17:33:37'),
(461, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '6', 'APPROVED ', '::1', '2026-11-17 17:33:39'),
(462, 14, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:33:55'),
(463, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:34:06'),
(464, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:34:49'),
(465, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:34:57'),
(466, 1, 'CREATE_USER', 'user', '15', 'role=OFFICER', '::1', '2026-11-17 17:36:41'),
(467, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '15', 'office_id=10; office=Department', '::1', '2026-11-17 17:37:10'),
(468, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:38:21'),
(469, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:38:44'),
(470, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '10', 'APPROVED ', '::1', '2026-11-17 17:38:56'),
(471, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '38', 'APPROVED ', '::1', '2026-11-17 17:38:58'),
(472, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '29', 'APPROVED ', '::1', '2026-11-17 17:38:59'),
(473, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '21', 'APPROVED ', '::1', '2026-11-17 17:39:00'),
(474, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:39:18'),
(475, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:39:28'),
(476, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:40:30'),
(477, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:40:44'),
(478, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:43:00'),
(479, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:43:09'),
(480, 1, 'UPDATE_USER', 'user', '2', 'role=REGISTRAR', '::1', '2026-11-17 17:46:59'),
(481, 1, 'UPDATE_USER', 'user', '2', 'role=REGISTRAR', '::1', '2026-11-17 17:50:06'),
(482, 1, 'UPDATE_USER', 'user', '2', 'role=REGISTRAR', '::1', '2026-11-17 17:51:47'),
(483, 1, 'CREATE_USER', 'user', '0', 'role=REGISTRAR', '::1', '2026-11-17 17:52:46'),
(484, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:53:49'),
(485, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:54:07'),
(486, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:56:35'),
(487, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:56:43'),
(488, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 17:58:55'),
(489, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-17 17:59:09'),
(490, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-17 18:07:56'),
(491, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:00:39'),
(492, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:00:47'),
(493, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:01:03'),
(494, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:05:48'),
(495, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:05:54'),
(496, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:05:54'),
(497, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:13:47'),
(498, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:13:56'),
(499, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:14:24'),
(500, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:14:35'),
(501, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:15:36'),
(502, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:15:45'),
(503, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 16:16:10'),
(504, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 16:16:16'),
(505, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:08:58'),
(506, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:09:24'),
(507, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:09:31'),
(508, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '2', 'office_id=11; office=Registrar', '::1', '2026-11-19 17:10:16'),
(509, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:10:46'),
(510, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:10:51'),
(511, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:10:55'),
(512, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:11:01'),
(513, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '39', 'Registrar: APPROVED', '::1', '2026-11-19 17:11:33'),
(514, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '30', 'Registrar: APPROVED', '::1', '2026-11-19 17:11:36'),
(515, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '11', 'Registrar: APPROVED', '::1', '2026-11-19 17:11:53'),
(516, 2, 'REGISTRAR_FINAL_APPROVED', 'clearance', '4', 'Final approval granted', '::1', '2026-11-19 17:13:24'),
(517, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:14:03'),
(518, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:14:09'),
(519, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:14:26'),
(520, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:14:36'),
(521, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:36:30'),
(522, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:36:36'),
(523, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:37:03'),
(524, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:37:07'),
(525, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:37:51'),
(526, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:38:04'),
(527, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:38:23'),
(528, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:38:26'),
(529, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:56:37'),
(530, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:56:44'),
(531, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:57:23'),
(532, 6, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:57:32'),
(533, 6, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:57:55'),
(534, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:58:48'),
(535, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:58:59'),
(536, 10, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:59:05'),
(537, 10, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:59:10'),
(538, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:59:18'),
(539, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 17:59:25'),
(540, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 17:59:36'),
(541, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:00:07'),
(542, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:00:12'),
(543, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:00:18'),
(544, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:00:31'),
(545, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:00:37'),
(546, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:00:49'),
(547, 2, 'CREATE_STUDENT', 'student', '1501680', 'Registrar created student account', '::1', '2026-11-19 18:04:52'),
(548, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:05:04'),
(549, 17, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:05:19'),
(550, 17, 'SUBMIT_CLEARANCE', 'clearance', '5', 'Student submitted clearance request', '::1', '2026-11-19 18:05:46'),
(551, 17, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:05:59'),
(552, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:06:07'),
(553, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '40', 'Bookstore: APPROVED', '::1', '2026-11-19 18:06:17'),
(554, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:06:20'),
(555, 17, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:06:30'),
(556, 17, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:06:51'),
(557, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:07:02'),
(558, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:07:12'),
(559, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:23:25'),
(560, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:23:30'),
(561, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-19 18:23:38'),
(562, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-19 18:23:56'),
(563, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-20 18:49:13'),
(564, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '22', 'Registrar: APPROVED', '::1', '2026-11-20 18:49:51'),
(565, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-20 18:51:19'),
(566, 10, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-20 18:51:25'),
(567, 10, 'GENERATE_CERTIFICATE', 'clearance_request', '4', 'Official certificate generated without an internet requirement', '::1', '2026-11-20 18:53:55'),
(568, 10, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-20 19:04:21'),
(569, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-20 19:04:35'),
(570, 2, 'REGISTRAR_FINAL_APPROVED', 'clearance', '3', 'Final approval granted', '::1', '2026-11-20 19:06:08'),
(571, 2, 'REGISTRAR_FINAL_APPROVED', 'clearance', '1', 'Final approval granted', '::1', '2026-11-20 19:06:21'),
(572, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-20 19:32:48'),
(573, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-20 19:42:34'),
(574, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-20 19:42:57'),
(575, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-20 19:43:15'),
(576, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-20 19:43:30'),
(577, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-22 18:27:26'),
(578, 1, 'UPDATE_SUPPORT_MESSAGE', 'support', '3', 'Administrator updated support message', '::1', '2026-11-22 18:29:41'),
(579, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-11-22 18:38:07'),
(580, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-11-22 18:38:15'),
(581, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-12 12:29:01'),
(582, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-12 12:30:02'),
(583, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-12 12:30:18'),
(584, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-12 12:31:31'),
(585, 14, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-12 12:31:41'),
(586, 14, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-12 12:32:17'),
(587, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-17 09:28:16'),
(588, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-17 09:29:04'),
(589, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-18 14:43:11'),
(590, 1, 'CREATE_OFFICE', 'office', '13', 'abeba', '::1', '2026-12-18 14:49:56'),
(591, 1, 'TOGGLE_OFFICE', 'office', '13', NULL, '::1', '2026-12-18 14:50:33'),
(592, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-18 14:58:15'),
(593, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-18 14:58:38'),
(594, 2, 'REGISTRAR_FINAL_APPROVED', 'clearance', '2', 'Final approval granted', '::1', '2026-12-18 15:04:05'),
(595, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-18 15:04:57'),
(596, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-18 15:05:10'),
(597, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-18 15:05:33'),
(598, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-18 15:05:44'),
(599, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-18 15:07:00'),
(600, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-18 15:07:38'),
(601, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-18 15:10:56'),
(602, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-20 16:44:42'),
(603, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-20 16:49:17'),
(604, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-20 16:50:44'),
(605, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-20 16:50:58'),
(606, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-20 16:51:30'),
(607, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-20 16:52:45'),
(608, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-20 16:52:51'),
(609, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-20 16:54:30'),
(610, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:22:25'),
(611, 1, 'CREATE_USER', 'user', '18', 'role=STUDENT', '::1', '2026-12-21 20:23:34'),
(612, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 20:24:09'),
(613, NULL, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:24:37'),
(614, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 20:31:08'),
(615, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:31:29'),
(616, 2, 'CREATE_STUDENT', 'student', '1501199', 'Registrar created student account', '::1', '2026-12-21 20:33:44'),
(617, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 20:34:47'),
(618, NULL, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:34:57'),
(619, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 20:35:30'),
(620, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:35:53'),
(621, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 20:47:35'),
(622, NULL, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 20:47:50'),
(623, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:22:22'),
(624, NULL, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:22:59'),
(625, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:31:17'),
(626, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:31:26'),
(627, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:35:02'),
(628, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:35:10'),
(629, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:37:03'),
(630, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:37:20'),
(631, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:37:49'),
(632, NULL, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:37:55'),
(633, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:40:57'),
(634, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:41:05'),
(635, 1, 'DELETE_USER', 'user', '18', 'role=STUDENT', '::1', '2026-12-21 21:41:20'),
(636, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:42:15'),
(637, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:42:27'),
(638, 2, 'CREATE_STUDENT', 'student', '1501145', 'Registrar created student account and academic record', '::1', '2026-12-21 21:44:11'),
(639, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:45:03'),
(640, 22, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:45:14'),
(641, 22, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:48:16'),
(642, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:48:22'),
(643, 1, 'CREATE_ANNOUNCEMENT', 'announcement', '3', NULL, '::1', '2026-12-21 21:49:13'),
(644, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:49:31'),
(645, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:49:45'),
(646, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:50:53'),
(647, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:51:00'),
(648, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:51:10'),
(649, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:51:14'),
(650, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:51:53'),
(651, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-21 21:52:02'),
(652, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-21 21:52:15'),
(653, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 04:35:04'),
(654, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 04:35:51'),
(655, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 04:36:00'),
(656, 2, 'CREATE_STUDENT', 'student', '1345667', 'Registrar created student account and academic record', '::1', '2026-12-22 04:38:19'),
(657, 2, 'UPDATE_STUDENT', 'student', '1345667', 'Registrar updated student academic information', '::1', '2026-12-22 04:39:19'),
(658, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 04:40:47'),
(659, 23, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 04:41:02'),
(660, 23, 'SUBMIT_CLEARANCE', 'clearance', '6', 'Student submitted clearance request', '::1', '2026-12-22 04:42:54'),
(661, 23, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 04:43:24'),
(662, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 04:43:37'),
(663, 1, 'CREATE_USER', 'user', '24', 'role=OFFICER', '::1', '2026-12-22 04:45:49'),
(664, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 04:46:38'),
(665, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 06:24:35'),
(666, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '49', 'Bookstore: APPROVED', '::1', '2026-12-22 06:24:56'),
(667, 13, 'CREATE_MATERIAL', 'material', '9', 'Freshman course module', '::1', '2026-12-22 06:26:03'),
(668, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 06:26:23'),
(669, 22, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 06:27:25'),
(670, 22, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 06:27:59'),
(671, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 12:54:21'),
(672, 2, 'CREATE_STUDENT', 'student', '1501177', 'Registrar created student account and academic record', '::1', '2026-12-22 12:56:01'),
(673, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 12:56:52'),
(674, 25, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 12:57:10'),
(675, 25, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 12:58:33'),
(676, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 12:59:18'),
(677, 2, 'CREATE_STUDENT', 'student', '1501151', 'Registrar created student account and academic record', '::1', '2026-12-22 13:00:59'),
(678, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:01:39'),
(679, 26, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:01:54'),
(680, 26, 'SUBMIT_CLEARANCE', 'clearance', '7', 'Student submitted clearance request', '::1', '2026-12-22 13:03:15'),
(681, 26, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:03:55'),
(682, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:04:12'),
(683, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '64', 'Dormitory: APPROVED', '::1', '2026-12-22 13:05:11'),
(684, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:05:55'),
(685, 26, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:06:05'),
(686, 26, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:07:33'),
(687, 5, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:09:17'),
(688, 5, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:11:19'),
(689, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:11:31'),
(690, 1, 'UPDATE_USER', 'user', '26', 'role=STUDENT', '::1', '2026-12-22 13:12:08'),
(691, 1, 'TOGGLE_USER', 'user', '26', NULL, '::1', '2026-12-22 13:16:09'),
(692, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:16:48'),
(693, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:16:56'),
(694, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:17:01');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity`, `entity_id`, `details`, `ip_address`, `created_at`) VALUES
(695, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:18:41'),
(696, 1, 'TOGGLE_USER', 'user', '26', NULL, '::1', '2026-12-22 13:18:54'),
(697, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:19:15'),
(698, 26, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 13:19:30'),
(699, 26, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 13:19:49'),
(700, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 18:50:21'),
(701, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 18:58:02'),
(702, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 18:58:42'),
(703, 2, 'CREATE_STUDENT', 'student', '1501435', 'Registrar created student account', '::1', '2026-12-22 19:02:29'),
(704, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:03:10'),
(705, 27, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:03:31'),
(706, 27, 'SUBMIT_CLEARANCE', 'clearance', '8', 'Student submitted clearance request', '::1', '2026-12-22 19:04:33'),
(707, 27, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:04:54'),
(708, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:06:41'),
(709, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '73', 'Dormitory: APPROVED', '::1', '2026-12-22 19:14:15'),
(710, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:14:32'),
(711, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:14:43'),
(712, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '72', 'Cafeteria: APPROVED', '::1', '2026-12-22 19:15:08'),
(713, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:16:42'),
(714, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:16:52'),
(715, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '67', 'Bookstore: APPROVED', '::1', '2026-12-22 19:17:08'),
(716, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:17:30'),
(717, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:17:42'),
(718, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '74', 'Department: APPROVED', '::1', '2026-12-22 19:17:54'),
(719, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:18:08'),
(720, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:18:23'),
(721, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '69', 'Faculty Dean: APPROVED', '::1', '2026-12-22 19:18:59'),
(722, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:19:18'),
(723, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:19:31'),
(724, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '68', 'Library: APPROVED', '::1', '2026-12-22 19:19:45'),
(725, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:19:56'),
(726, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:20:19'),
(727, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '71', 'Sports: APPROVED', '::1', '2026-12-22 19:20:31'),
(728, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:20:43'),
(729, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:21:04'),
(730, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:21:22'),
(731, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:21:46'),
(732, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '75', 'Registrar: APPROVED', '::1', '2026-12-22 19:22:12'),
(733, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:22:38'),
(734, 27, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:22:53'),
(735, 27, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:23:16'),
(736, 14, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:23:38'),
(737, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '70', 'Student SSD: APPROVED', '::1', '2026-12-22 19:23:51'),
(738, 14, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:24:17'),
(739, 27, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-22 19:24:31'),
(740, 27, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-22 19:30:06'),
(741, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 06:42:15'),
(742, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 06:42:27'),
(743, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:00:31'),
(744, 1, 'CREATE_ANNOUNCEMENT', 'announcement', '4', NULL, '::1', '2026-12-23 07:02:14'),
(745, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:05:25'),
(746, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:05:38'),
(747, 2, 'CREATE_STUDENT', 'student', '1501654', 'Registrar created student account and academic record', '::1', '2026-12-23 07:11:17'),
(748, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:11:46'),
(749, 28, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:12:11'),
(750, 28, 'SUBMIT_CLEARANCE', 'clearance', '9', 'Student submitted clearance request', '::1', '2026-12-23 07:12:58'),
(751, 28, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:13:11'),
(752, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:13:25'),
(753, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '76', 'Bookstore: APPROVED', '::1', '2026-12-23 07:14:04'),
(754, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:14:42'),
(755, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:14:52'),
(756, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '81', 'Cafeteria: APPROVED', '::1', '2026-12-23 07:15:08'),
(757, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:15:31'),
(758, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:15:42'),
(759, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '83', 'Department: APPROVED', '::1', '2026-12-23 07:15:56'),
(760, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:16:09'),
(761, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:16:21'),
(762, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '78', 'Faculty Dean: APPROVED', '::1', '2026-12-23 07:16:35'),
(763, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:16:44'),
(764, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:16:57'),
(765, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '77', 'Library: APPROVED', '::1', '2026-12-23 07:17:08'),
(766, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:17:17'),
(767, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:17:35'),
(768, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '80', 'Sports: APPROVED', '::1', '2026-12-23 07:17:46'),
(769, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:17:58'),
(770, 14, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:18:07'),
(771, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '79', 'Student SSD: APPROVED', '::1', '2026-12-23 07:18:21'),
(772, 14, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:18:29'),
(773, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:18:39'),
(774, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '84', 'Registrar: APPROVED', '::1', '2026-12-23 07:18:55'),
(775, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:19:18'),
(776, 28, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:19:29'),
(777, 28, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:19:45'),
(778, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:19:53'),
(779, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '82', 'Dormitory: APPROVED', '::1', '2026-12-23 07:20:07'),
(780, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:20:35'),
(781, 28, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 07:20:49'),
(782, 28, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 07:38:54'),
(783, 28, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 11:37:48'),
(784, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 11:54:54'),
(785, 2, 'CREATE_STUDENT', 'student', '12344', 'Registrar created student account and academic record', '::1', '2026-12-23 11:58:39'),
(786, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 11:59:05'),
(787, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 11:59:36'),
(788, 29, 'SUBMIT_CLEARANCE', 'clearance', '10', 'Student submitted clearance request', '::1', '2026-12-23 12:00:25'),
(789, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:00:52'),
(790, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:01:02'),
(791, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:01:08'),
(792, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:01:18'),
(793, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '92', 'Department: APPROVED', '::1', '2026-12-23 12:01:50'),
(794, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:02:01'),
(795, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:02:11'),
(796, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:02:14'),
(797, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:02:22'),
(798, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '87', 'Faculty Dean: APPROVED', '::1', '2026-12-23 12:02:36'),
(799, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:02:50'),
(800, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:08:40'),
(801, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '86', 'Library: APPROVED', '::1', '2026-12-23 12:09:00'),
(802, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:09:21'),
(803, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:09:31'),
(804, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '91', 'Dormitory: REJECTED — gfghbhjhh', '::1', '2026-12-23 12:10:05'),
(805, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:10:19'),
(806, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:10:27'),
(807, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:11:58'),
(808, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:12:15'),
(809, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:13:23'),
(810, 28, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:13:40'),
(811, 28, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:14:45'),
(812, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:15:25'),
(813, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:17:08'),
(814, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:17:16'),
(815, 29, 'CREATE_SUPPORT_MESSAGE', 'support', '4', 'User submitted a system support request', '::1', '2026-12-23 12:22:45'),
(816, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:23:04'),
(817, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:23:12'),
(818, 1, 'CREATE_ANNOUNCEMENT', 'announcement', '5', NULL, '::1', '2026-12-23 12:24:19'),
(819, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:26:00'),
(820, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:26:52'),
(821, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-23 12:27:26'),
(822, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-23 12:34:14'),
(823, 1, 'TOGGLE_USER', 'user', '22', NULL, '::1', '2026-12-23 12:34:27'),
(824, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:09:46'),
(825, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:10:00'),
(826, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:10:44'),
(827, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:10:57'),
(828, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '93', 'Registrar: APPROVED', '::1', '2026-12-24 04:11:43'),
(829, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:15:19'),
(830, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:15:33'),
(831, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:15:46'),
(832, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:15:59'),
(833, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '46', 'Dormitory: REJECTED — key not returned', '::1', '2026-12-24 04:17:01'),
(834, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:21:49'),
(835, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:25:46'),
(836, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:26:01'),
(837, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:26:47'),
(838, 2, 'APPROVE_STUDENT_APPLICATION', 'student_application', '1', NULL, '::1', '2026-12-24 04:27:06'),
(839, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:27:30'),
(840, 30, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:27:45'),
(841, 30, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:27:59'),
(842, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:29:32'),
(843, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:31:00'),
(844, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:31:09'),
(845, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:33:39'),
(846, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:33:49'),
(847, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:34:25'),
(848, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:34:29'),
(849, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:57:12'),
(850, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:57:20'),
(851, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '91', 'Dormitory: APPROVED', '::1', '2026-12-24 04:57:48'),
(852, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:57:57'),
(853, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 04:58:03'),
(854, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:58:13'),
(855, NULL, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 04:58:42'),
(856, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:04:26'),
(857, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:06:00'),
(858, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:07:04'),
(859, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:07:50'),
(860, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:08:32'),
(861, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:09:06'),
(862, 29, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:09:46'),
(863, 29, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:11:03'),
(864, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:15:59'),
(865, 2, 'APPROVE_STUDENT_APPLICATION', 'student_application', '2', NULL, '::1', '2026-12-24 05:16:15'),
(866, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:16:26'),
(867, 31, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:16:39'),
(868, 31, 'SUBMIT_CLEARANCE', 'clearance', '11', 'Student submitted clearance request', '::1', '2026-12-24 05:17:13'),
(869, 31, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:17:29'),
(870, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:17:41'),
(871, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '94', 'Bookstore: APPROVED', '::1', '2026-12-24 05:17:53'),
(872, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:18:08'),
(873, 15, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:18:23'),
(874, 15, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '101', 'Department: APPROVED', '::1', '2026-12-24 05:18:40'),
(875, 15, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:18:49'),
(876, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:19:00'),
(877, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '99', 'Cafeteria: REJECTED — havebook', '::1', '2026-12-24 05:19:35'),
(878, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:19:49'),
(879, 31, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:20:10'),
(880, 31, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:21:55'),
(881, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:22:22'),
(882, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '99', 'Cafeteria: APPROVED', '::1', '2026-12-24 05:22:42'),
(883, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:23:11'),
(884, 12, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:23:21'),
(885, 12, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '100', 'Dormitory: APPROVED', '::1', '2026-12-24 05:23:40'),
(886, 12, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:23:57'),
(887, 11, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:24:12'),
(888, 11, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '96', 'Faculty Dean: APPROVED', '::1', '2026-12-24 05:24:36'),
(889, 11, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:25:35'),
(890, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:25:54'),
(891, 3, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '95', 'Library: APPROVED', '::1', '2026-12-24 05:26:22'),
(892, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:26:38'),
(893, 8, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:27:17'),
(894, 8, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '98', 'Sports: APPROVED', '::1', '2026-12-24 05:27:31'),
(895, 8, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:28:13'),
(896, 14, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:28:32'),
(897, 14, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '97', 'Student SSD: APPROVED', '::1', '2026-12-24 05:28:46'),
(898, 14, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:29:22'),
(899, 3, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:29:43'),
(900, 3, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:29:59'),
(901, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:33:15'),
(902, 2, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '102', 'Registrar: APPROVED', '::1', '2026-12-24 05:33:59'),
(903, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:34:38'),
(904, 31, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:34:55'),
(905, 31, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 05:39:53'),
(906, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 05:40:12'),
(907, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:03:18'),
(908, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:03:26'),
(909, 1, 'TOGGLE_USER', 'user', '27', NULL, '::1', '2026-12-24 06:03:51'),
(910, 1, 'TOGGLE_USER', 'user', '27', NULL, '::1', '2026-12-24 06:04:19'),
(911, 1, 'REMOVE_OFFICER_ASSIGNMENT', 'officer', '13', NULL, '::1', '2026-12-24 06:04:57'),
(912, 1, 'ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', '13', 'office_id=1; office=Bookstore', '::1', '2026-12-24 06:05:30'),
(913, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:06:00'),
(914, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:09:25'),
(915, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:09:48'),
(916, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:12:52'),
(917, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:13:08'),
(918, 2, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:13:55'),
(919, 2, 'APPROVE_STUDENT_APPLICATION', 'student_application', '3', NULL, '::1', '2026-12-24 06:14:04'),
(920, 2, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:14:14'),
(921, 32, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:14:20'),
(922, 32, 'SUBMIT_CLEARANCE', 'clearance', '12', 'Student submitted clearance request', '::1', '2026-12-24 06:14:44'),
(923, 32, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:15:36'),
(924, 9, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:15:46'),
(925, 9, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '108', 'Cafeteria: APPROVED', '::1', '2026-12-24 06:15:58'),
(926, 9, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:16:07'),
(927, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:16:18'),
(928, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '103', 'Bookstore: REJECTED — gdhjujj', '::1', '2026-12-24 06:16:29'),
(929, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:16:44'),
(930, 32, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:16:52'),
(931, 32, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:17:43'),
(932, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:17:52'),
(933, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '103', 'Bookstore: APPROVED', '::1', '2026-12-24 06:18:05'),
(934, 13, 'REVIEW_CLEARANCE_ITEM', 'clearance_item', '85', 'Bookstore: APPROVED', '::1', '2026-12-24 06:18:33'),
(935, 13, 'CREATE_SUPPORT_MESSAGE', 'support', '5', 'User submitted a system support request', '::1', '2026-12-24 06:23:19'),
(936, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:23:27'),
(937, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:23:36'),
(938, 1, 'UPDATE_SUPPORT_MESSAGE', 'support', '5', 'Administrator updated support message', '::1', '2026-12-24 06:25:56'),
(939, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:26:13'),
(940, 13, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:26:31'),
(941, 13, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:28:56'),
(942, 32, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:29:03'),
(943, 32, 'CREATE_SUPPORT_MESSAGE', 'support', '6', 'User submitted a system support request', '::1', '2026-12-24 06:31:04'),
(944, 32, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:31:13'),
(945, 1, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:31:21'),
(946, 1, 'UPDATE_SUPPORT_MESSAGE', 'support', '6', 'Administrator updated support message', '::1', '2026-12-24 06:32:11'),
(947, 1, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:32:39'),
(948, 32, 'LOGIN', NULL, NULL, NULL, '::1', '2026-12-24 06:32:50'),
(949, 32, 'LOGOUT', NULL, NULL, NULL, '::1', '2026-12-24 06:38:25');

-- --------------------------------------------------------

--
-- Table structure for table `cafeteria_checks`
--

CREATE TABLE `cafeteria_checks` (
  `id` int NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `meal_card_status` enum('PENDING','CLEARED','NOT_CLEARED') NOT NULL DEFAULT 'PENDING',
  `card_received` tinyint(1) NOT NULL DEFAULT '0',
  `card_received_at` datetime DEFAULT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `checked_by` int DEFAULT NULL,
  `checked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clearance_delay_logs`
--

CREATE TABLE `clearance_delay_logs` (
  `id` int NOT NULL,
  `clearance_item_id` int NOT NULL,
  `stage_days` int NOT NULL,
  `notified_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clearance_items`
--

CREATE TABLE `clearance_items` (
  `id` int NOT NULL,
  `clearance_id` int NOT NULL,
  `office_id` int NOT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `remark` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_by` int DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `pending_since` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clearance_items`
--

INSERT INTO `clearance_items` (`id`, `clearance_id`, `office_id`, `status`, `remark`, `reviewed_by`, `reviewed_at`, `pending_since`) VALUES
(1, 1, 1, 'APPROVED', '', 13, '2026-11-17 20:22:01', '2026-12-24 07:00:17'),
(2, 1, 2, 'APPROVED', '', 3, '2026-10-03 10:16:27', '2026-12-24 07:00:17'),
(4, 1, 4, 'APPROVED', '', 11, '2026-11-10 20:08:52', '2026-12-24 07:00:17'),
(5, 1, 5, 'APPROVED', '', 8, '2026-10-07 21:55:57', '2026-12-24 07:00:17'),
(6, 1, 12, 'APPROVED', '', 14, '2026-11-17 20:33:39', '2026-12-24 07:00:17'),
(7, 1, 7, 'APPROVED', '', 9, '2026-11-04 23:57:38', '2026-12-24 07:00:17'),
(8, 1, 8, 'APPROVED', '', 12, '2026-11-10 21:20:50', '2026-12-24 07:00:17'),
(10, 1, 10, 'APPROVED', '', 15, '2026-11-17 20:38:56', '2026-12-24 07:00:17'),
(11, 1, 11, 'APPROVED', '', 2, '2026-11-19 20:11:53', '2026-12-24 07:00:17'),
(12, 2, 1, 'APPROVED', '', 13, '2026-11-17 20:22:13', '2026-12-24 07:00:17'),
(13, 2, 2, 'APPROVED', '', 3, '2026-10-05 22:00:23', '2026-12-24 07:00:17'),
(15, 2, 4, 'APPROVED', '', 11, '2026-11-10 20:08:53', '2026-12-24 07:00:17'),
(16, 2, 5, 'APPROVED', '', 8, '2026-10-08 23:05:13', '2026-12-24 07:00:17'),
(17, 2, 12, 'APPROVED', '', 14, '2026-11-17 20:33:37', '2026-12-24 07:00:17'),
(18, 2, 7, 'APPROVED', '', 9, '2026-10-10 21:07:49', '2026-12-24 07:00:17'),
(19, 2, 8, 'APPROVED', '', 12, '2026-11-10 21:20:49', '2026-12-24 07:00:17'),
(21, 2, 10, 'APPROVED', '', 15, '2026-11-17 20:39:00', '2026-12-24 07:00:17'),
(22, 2, 11, 'APPROVED', '', 2, '2026-11-20 21:49:51', '2026-12-24 07:00:17'),
(23, 3, 1, 'APPROVED', '', 13, '2026-11-17 20:22:04', '2026-12-24 07:00:17'),
(24, 3, 2, 'APPROVED', '', 3, '2026-11-10 19:44:08', '2026-12-24 07:00:17'),
(25, 3, 4, 'APPROVED', '', 11, '2026-11-10 20:08:46', '2026-12-24 07:00:17'),
(26, 3, 5, 'APPROVED', '', 8, '2026-10-07 21:55:23', '2026-12-24 07:00:17'),
(27, 3, 7, 'APPROVED', '', 9, '2026-10-10 21:07:30', '2026-12-24 07:00:17'),
(28, 3, 8, 'APPROVED', '', 12, '2026-11-10 21:20:47', '2026-12-24 07:00:17'),
(29, 3, 10, 'APPROVED', '', 15, '2026-11-17 20:38:59', '2026-12-24 07:00:17'),
(30, 3, 11, 'APPROVED', '', 2, '2026-11-19 20:11:36', '2026-12-24 07:00:17'),
(31, 4, 1, 'APPROVED', '', 13, '2026-11-17 20:22:03', '2026-12-24 07:00:17'),
(32, 4, 2, 'APPROVED', '', 3, '2026-10-16 21:20:07', '2026-12-24 07:00:17'),
(33, 4, 4, 'APPROVED', '', 11, '2026-11-10 20:08:44', '2026-12-24 07:00:17'),
(34, 4, 12, 'APPROVED', '', 14, '2026-11-17 20:33:35', '2026-12-24 07:00:17'),
(35, 4, 5, 'APPROVED', '', 8, '2026-10-16 21:20:43', '2026-12-24 07:00:17'),
(36, 4, 7, 'APPROVED', '', 9, '2026-10-16 21:21:49', '2026-12-24 07:00:17'),
(37, 4, 8, 'APPROVED', '', 12, '2026-11-10 21:20:45', '2026-12-24 07:00:17'),
(38, 4, 10, 'APPROVED', '', 15, '2026-11-17 20:38:58', '2026-12-24 07:00:17'),
(39, 4, 11, 'APPROVED', '', 2, '2026-11-19 20:11:33', '2026-12-24 07:00:17'),
(40, 5, 1, 'APPROVED', '', 13, '2026-11-19 21:06:17', '2026-12-24 07:00:17'),
(41, 5, 2, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(42, 5, 4, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(43, 5, 12, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(44, 5, 5, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(45, 5, 7, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(46, 5, 8, 'REJECTED', 'key not returned', 12, '2026-12-24 07:17:01', '2026-12-24 07:00:17'),
(47, 5, 10, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(48, 5, 11, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(49, 6, 1, 'APPROVED', '', 13, '2026-12-22 09:24:56', '2026-12-24 07:00:17'),
(50, 6, 2, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(51, 6, 4, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(52, 6, 12, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(53, 6, 5, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(54, 6, 7, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(55, 6, 8, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(56, 6, 10, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(57, 6, 11, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(58, 7, 1, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(59, 7, 2, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(60, 7, 4, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(61, 7, 12, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(62, 7, 5, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(63, 7, 7, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(64, 7, 8, 'APPROVED', '', 12, '2026-12-22 16:05:11', '2026-12-24 07:00:17'),
(65, 7, 10, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(66, 7, 11, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(67, 8, 1, 'APPROVED', '', 13, '2026-12-22 22:17:08', '2026-12-24 07:00:17'),
(68, 8, 2, 'APPROVED', '', 3, '2026-12-22 22:19:45', '2026-12-24 07:00:17'),
(69, 8, 4, 'APPROVED', '', 11, '2026-12-22 22:18:59', '2026-12-24 07:00:17'),
(70, 8, 12, 'APPROVED', '', 14, '2026-12-22 22:23:51', '2026-12-24 07:00:17'),
(71, 8, 5, 'APPROVED', '', 8, '2026-12-22 22:20:31', '2026-12-24 07:00:17'),
(72, 8, 7, 'APPROVED', '', 9, '2026-12-22 22:15:08', '2026-12-24 07:00:17'),
(73, 8, 8, 'APPROVED', '', 12, '2026-12-22 22:14:15', '2026-12-24 07:00:17'),
(74, 8, 10, 'APPROVED', '', 15, '2026-12-22 22:17:54', '2026-12-24 07:00:17'),
(75, 8, 11, 'APPROVED', '', 2, '2026-12-22 22:22:12', '2026-12-24 07:00:17'),
(76, 9, 1, 'APPROVED', '', 13, '2026-12-23 10:14:04', '2026-12-24 07:00:17'),
(77, 9, 2, 'APPROVED', '', 3, '2026-12-23 10:17:08', '2026-12-24 07:00:17'),
(78, 9, 4, 'APPROVED', '', 11, '2026-12-23 10:16:35', '2026-12-24 07:00:17'),
(79, 9, 12, 'APPROVED', '', 14, '2026-12-23 10:18:21', '2026-12-24 07:00:17'),
(80, 9, 5, 'APPROVED', '', 8, '2026-12-23 10:17:46', '2026-12-24 07:00:17'),
(81, 9, 7, 'APPROVED', '', 9, '2026-12-23 10:15:08', '2026-12-24 07:00:17'),
(82, 9, 8, 'APPROVED', '', 12, '2026-12-23 10:20:06', '2026-12-24 07:00:17'),
(83, 9, 10, 'APPROVED', '', 15, '2026-12-23 10:15:56', '2026-12-24 07:00:17'),
(84, 9, 11, 'APPROVED', '', 2, '2026-12-23 10:18:55', '2026-12-24 07:00:17'),
(85, 10, 1, 'APPROVED', '', 13, '2026-12-24 09:18:33', '2026-12-24 07:00:17'),
(86, 10, 2, 'APPROVED', '', 3, '2026-12-23 15:09:00', '2026-12-24 07:00:17'),
(87, 10, 4, 'APPROVED', '', 11, '2026-12-23 15:02:36', '2026-12-24 07:00:17'),
(88, 10, 12, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(89, 10, 5, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(90, 10, 7, 'PENDING', NULL, NULL, NULL, '2026-12-24 07:00:17'),
(91, 10, 8, 'APPROVED', '', 12, '2026-12-24 07:57:48', '2026-12-24 07:30:22'),
(92, 10, 10, 'APPROVED', '', 15, '2026-12-23 15:01:50', '2026-12-24 07:00:17'),
(93, 10, 11, 'APPROVED', '', 2, '2026-12-24 07:11:43', '2026-12-24 07:00:17'),
(94, 11, 1, 'APPROVED', '', 13, '2026-12-24 08:17:53', '2026-12-24 08:17:13'),
(95, 11, 2, 'APPROVED', '', 3, '2026-12-24 08:26:22', '2026-12-24 08:17:13'),
(96, 11, 4, 'APPROVED', '', 11, '2026-12-24 08:24:36', '2026-12-24 08:17:13'),
(97, 11, 12, 'APPROVED', '', 14, '2026-12-24 08:28:46', '2026-12-24 08:17:13'),
(98, 11, 5, 'APPROVED', '', 8, '2026-12-24 08:27:31', '2026-12-24 08:17:13'),
(99, 11, 7, 'APPROVED', '', 9, '2026-12-24 08:22:42', '2026-12-24 08:21:01'),
(100, 11, 8, 'APPROVED', '', 12, '2026-12-24 08:23:40', '2026-12-24 08:17:13'),
(101, 11, 10, 'APPROVED', '', 15, '2026-12-24 08:18:40', '2026-12-24 08:17:13'),
(102, 11, 11, 'APPROVED', '', 2, '2026-12-24 08:33:59', '2026-12-24 08:17:13'),
(103, 12, 1, 'APPROVED', '', 13, '2026-12-24 09:18:05', '2026-12-24 09:17:23'),
(104, 12, 2, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(105, 12, 4, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(106, 12, 12, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(107, 12, 5, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(108, 12, 7, 'APPROVED', '', 9, '2026-12-24 09:15:58', '2026-12-24 09:14:44'),
(109, 12, 8, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(110, 12, 10, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44'),
(111, 12, 11, 'PENDING', NULL, NULL, NULL, '2026-12-24 09:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `clearance_item_history`
--

CREATE TABLE `clearance_item_history` (
  `id` int NOT NULL,
  `clearance_item_id` int NOT NULL,
  `old_status` varchar(20) NOT NULL,
  `new_status` varchar(20) NOT NULL,
  `remark` varchar(500) DEFAULT NULL,
  `changed_by` int DEFAULT NULL,
  `change_note` varchar(500) DEFAULT NULL,
  `changed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `clearance_item_history`
--

INSERT INTO `clearance_item_history` (`id`, `clearance_item_id`, `old_status`, `new_status`, `remark`, `changed_by`, `change_note`, `changed_at`) VALUES
(1, 93, 'PENDING', 'APPROVED', '', 2, 'Officer decision', '2026-12-24 04:11:43'),
(2, 46, 'PENDING', 'REJECTED', 'key not returned', 12, 'Officer decision', '2026-12-24 04:17:01'),
(3, 91, 'REJECTED', 'PENDING', 'gfghbhjhh', 29, 'Fixed', '2026-12-24 04:30:22'),
(4, 91, 'PENDING', 'APPROVED', '', 12, 'Officer decision', '2026-12-24 04:57:48'),
(5, 94, 'PENDING', 'APPROVED', '', 13, 'Officer decision', '2026-12-24 05:17:53'),
(6, 101, 'PENDING', 'APPROVED', '', 15, 'Officer decision', '2026-12-24 05:18:40'),
(7, 99, 'PENDING', 'REJECTED', 'havebook', 9, 'Officer decision', '2026-12-24 05:19:35'),
(8, 99, 'REJECTED', 'PENDING', 'havebook', 31, 'correct', '2026-12-24 05:21:01'),
(9, 99, 'PENDING', 'APPROVED', '', 9, 'Officer decision', '2026-12-24 05:22:42'),
(10, 100, 'PENDING', 'APPROVED', '', 12, 'Officer decision', '2026-12-24 05:23:40'),
(11, 96, 'PENDING', 'APPROVED', '', 11, 'Officer decision', '2026-12-24 05:24:36'),
(12, 95, 'PENDING', 'APPROVED', '', 3, 'Officer decision', '2026-12-24 05:26:22'),
(13, 98, 'PENDING', 'APPROVED', '', 8, 'Officer decision', '2026-12-24 05:27:31'),
(14, 97, 'PENDING', 'APPROVED', '', 14, 'Officer decision', '2026-12-24 05:28:45'),
(15, 102, 'PENDING', 'APPROVED', '', 2, 'Officer decision', '2026-12-24 05:33:59'),
(16, 108, 'PENDING', 'APPROVED', '', 9, 'Officer decision', '2026-12-24 06:15:58'),
(17, 103, 'PENDING', 'REJECTED', 'gdhjujj', 13, 'Officer decision', '2026-12-24 06:16:29'),
(18, 103, 'REJECTED', 'PENDING', 'gdhjujj', 32, 'reuhbjjj', '2026-12-24 06:17:23'),
(19, 103, 'PENDING', 'APPROVED', '', 13, 'Officer decision', '2026-12-24 06:18:05'),
(20, 85, 'PENDING', 'APPROVED', '', 13, 'Officer decision', '2026-12-24 06:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `clearance_requests`
--

CREATE TABLE `clearance_requests` (
  `id` int NOT NULL,
  `student_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year_snapshot` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year_of_study_snapshot` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('PENDING','IN_PROGRESS','COMPLETED','REJECTED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `final_approved_by` int DEFAULT NULL,
  `final_approved_at` datetime DEFAULT NULL,
  `final_decision` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `final_remark` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_issued_at` datetime DEFAULT NULL,
  `certificate_number` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_status` enum('NOT_ISSUED','CURRENT','REVOKED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NOT_ISSUED',
  `certificate_revoked_at` datetime DEFAULT NULL,
  `certificate_revoked_by` int DEFAULT NULL,
  `certificate_revoke_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clearance_requests`
--

INSERT INTO `clearance_requests` (`id`, `student_id`, `reason`, `semester`, `academic_year_snapshot`, `year_of_study_snapshot`, `requested_at`, `status`, `final_approved_by`, `final_approved_at`, `final_decision`, `final_remark`, `certificate_token`, `certificate_issued_at`, `certificate_number`, `certificate_status`, `certificate_revoked_at`, `certificate_revoked_by`, `certificate_revoke_reason`) VALUES
(1, 'WCU/IS/001/17', 'withdraw', 'II', '2026/27', '4th Year', '2026-10-03 10:12:49', 'COMPLETED', 2, '2026-11-20 22:06:21', 'APPROVED', '', NULL, NULL, NULL, 'NOT_ISSUED', NULL, NULL, NULL),
(2, '1501122', 'Graduation', 'II', '2026/27', '1st Year', '2026-10-05 21:49:53', 'COMPLETED', 2, '2026-12-18 18:04:05', 'APPROVED', '', '3fc32691564a1868b0861e9e1a5ddc208be08c68b13611d8', NULL, 'WCU-CLR-2026-000002', 'NOT_ISSUED', NULL, NULL, NULL),
(3, '1501133', 'Completion', 'II', '2026/27', '1st Year', '2026-10-07 21:54:02', 'COMPLETED', 2, '2026-11-20 22:06:08', 'APPROVED', '', '0ef64ec82a3827a567322479223bc3cf6e7e182a98a4498f', NULL, 'WCU-CLR-2026-000003', 'NOT_ISSUED', NULL, NULL, NULL),
(4, '1501199', 'Family visit', 'II', '2026/27', '3rd Year', '2026-10-16 21:19:41', 'COMPLETED', 2, '2026-11-19 20:13:24', 'APPROVED', '', '236c4a790fc06ae58dbe5e2dbdce378af543ea8f61e4f1ff', '2026-11-20 21:53:55', 'WCU-CLR-2026-000004', 'CURRENT', NULL, NULL, NULL),
(5, '1501680', 'Graduation', 'II', '2026/27', '4th Year', '2026-11-19 21:05:46', 'REJECTED', NULL, NULL, 'PENDING', NULL, NULL, NULL, NULL, 'NOT_ISSUED', NULL, NULL, NULL),
(6, '1345667', 'completion', 'I', '2024/25', '4th Year', '2026-12-22 07:42:54', 'IN_PROGRESS', NULL, NULL, 'PENDING', NULL, NULL, NULL, NULL, 'NOT_ISSUED', NULL, NULL, NULL),
(7, '1501151', 'completed', 'I', '2026/27', '3rd Year', '2026-12-22 16:03:15', 'IN_PROGRESS', NULL, NULL, 'PENDING', NULL, NULL, NULL, NULL, 'NOT_ISSUED', NULL, NULL, NULL),
(8, '1501435', 'graduation', 'II', '2025/26', '4th Year', '2026-12-22 22:04:33', 'COMPLETED', NULL, NULL, 'PENDING', NULL, 'e251c49ee5a7623bfc71e0bf39d65699fb483723f2c0b0ef', NULL, 'WCU-CLR-2026-000008', 'NOT_ISSUED', NULL, NULL, NULL),
(9, '1501654', 'graduation', 'II', '2026/27', '4th Year', '2026-12-23 10:12:58', 'COMPLETED', NULL, NULL, 'PENDING', NULL, '6e2bedc7ac540a31595151a2f26a2e6a8f61d5b03955d9bf', NULL, 'WCU-CLR-2026-000009', 'NOT_ISSUED', NULL, NULL, NULL),
(10, '12344', 'graduation', 'II', '2025/26', '4th Year', '2026-12-23 15:00:25', 'IN_PROGRESS', NULL, NULL, 'PENDING', NULL, NULL, NULL, NULL, 'NOT_ISSUED', NULL, NULL, NULL),
(11, 'wcu 1501293', 'break', 'I', '2024/25', '4th Year', '2026-12-24 08:17:13', 'COMPLETED', NULL, NULL, 'PENDING', NULL, '7f8ea0cb03c225e09b47a0d5003bfebd090be567983f1dbd', NULL, 'WCU-CLR-2026-000011', 'NOT_ISSUED', NULL, NULL, NULL),
(12, '1504567', 'breake', 'II', '2024/25', '4th Year', '2026-12-24 09:14:44', 'IN_PROGRESS', NULL, NULL, 'PENDING', NULL, 'b9f2dcc3b51db723c06740bce9ea2ae7dcbc37a4eaf3f11a', NULL, 'WCU-CLR-2026-000012', 'NOT_ISSUED', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lends`
--

CREATE TABLE `lends` (
  `id` int NOT NULL,
  `student_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `material_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `borrowed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `returned_at` datetime DEFAULT NULL,
  `status` enum('BORROWED','RETURNED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BORROWED',
  `recorded_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lends`
--

INSERT INTO `lends` (`id`, `student_id`, `material_id`, `quantity`, `borrowed_at`, `returned_at`, `status`, `recorded_by`) VALUES
(1, '1501122', 1, 1, '2026-10-03 14:41:23', '2026-10-04 10:34:06', 'RETURNED', 3),
(2, '1501122', 3, 1, '2026-10-05 19:01:36', '2026-10-05 19:01:57', 'RETURNED', 3),
(3, '1501122', 1, 2, '2026-10-05 21:14:17', '2026-10-05 21:14:52', 'RETURNED', 3),
(4, '1501122', 2, 1, '2026-11-04 23:55:48', NULL, 'BORROWED', 8);

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` int NOT NULL,
  `office_id` int NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `available_quantity` int NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `office_id`, `name`, `description`, `quantity`, `available_quantity`, `created_by`, `created_at`) VALUES
(1, 2, 'Library Book', 'Sample book record', 5, 5, 3, '2026-10-03 07:00:44'),
(2, 5, 'Football', 'football borrowed from sport science department', 4, 3, 8, '2026-10-03 11:39:19'),
(3, 2, 'Freshman course module', 'must be returned in this month', 1, 1, 3, '2026-10-04 07:33:45'),
(8, 1, 'Reference books', 'Different freshman reference books', 10, 10, 13, '2026-11-17 17:23:15'),
(9, 1, 'Freshman course module', 'Fresh man course modules revised', 10, 10, 13, '2026-12-22 06:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-03 07:16:27'),
(2, 5, 'Clearance update', 'Your clearance was approved by the office. ', 1, '2026-10-05 19:00:23'),
(3, 4, 'New university announcement', 'Clearance starting date announcements', 0, '2026-10-06 12:10:25'),
(4, 5, 'New university announcement', 'Clearance starting date announcements', 1, '2026-10-06 12:10:25'),
(5, 6, 'New university announcement', 'Clearance starting date announcements', 0, '2026-10-06 12:10:25'),
(6, 3, 'New university announcement', 'Clearance starting date announcements', 1, '2026-10-06 12:10:25'),
(7, 8, 'New university announcement', 'Clearance starting date announcements', 0, '2026-10-06 12:10:25'),
(8, 2, 'New university announcement', 'Clearance starting date announcements', 1, '2026-10-06 12:10:25'),
(9, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-07 18:55:23'),
(10, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-07 18:55:57'),
(11, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-08 20:05:13'),
(12, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-10 18:07:30'),
(13, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-10 18:07:49'),
(14, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-16 18:20:07'),
(15, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-16 18:20:43'),
(16, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-10-16 18:21:49'),
(17, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-04 20:57:38'),
(18, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 16:44:08'),
(19, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 17:08:44'),
(20, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 17:08:46'),
(21, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 17:08:52'),
(22, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 17:08:53'),
(23, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 18:20:45'),
(24, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 18:20:47'),
(25, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 18:20:49'),
(26, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-10 18:20:50'),
(27, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:22:01'),
(28, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:22:03'),
(29, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:22:04'),
(30, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:22:13'),
(31, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:33:35'),
(32, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:33:37'),
(33, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:33:39'),
(34, 4, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:38:56'),
(35, 10, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:38:58'),
(36, 6, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:38:59'),
(37, 5, 'Clearance update', 'Your clearance was approved by the office. ', 0, '2026-11-17 17:39:00'),
(38, 10, 'Clearance update: Registrar', 'Your Registrar clearance was approved. ', 0, '2026-11-19 17:11:33'),
(39, 6, 'Clearance update: Registrar', 'Your Registrar clearance was approved. ', 0, '2026-11-19 17:11:36'),
(40, 4, 'Clearance update: Registrar', 'Your Registrar clearance was approved. ', 0, '2026-11-19 17:11:53'),
(41, 10, 'Final clearance approved', 'Your clearance request #4 has been finally approved by the Registrar.', 0, '2026-11-19 17:13:24'),
(42, 17, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-11-19 19:06:17.', 0, '2026-11-19 18:06:17'),
(43, 5, 'Registrar APPROVED your clearance', 'Your clearance was APPROVED by Registrar Officer from the Registrar. Decision date: 2026-11-20 19:49:51.', 0, '2026-11-20 18:49:51'),
(44, 6, 'Final clearance approved', 'Your clearance request #3 has been finally approved by the Registrar.', 0, '2026-11-20 19:06:08'),
(45, 4, 'Final clearance approved', 'Your clearance request #1 has been finally approved by the Registrar.', 0, '2026-11-20 19:06:21'),
(46, 5, 'Final clearance approved', 'Your clearance request #2 has been finally approved by the Registrar.', 0, '2026-12-18 15:04:05'),
(47, 4, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(48, 5, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(49, 6, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(50, 10, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(51, 17, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(52, 22, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(53, 3, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(54, 8, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(55, 9, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(56, 11, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(57, 12, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(58, 13, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(59, 14, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(60, 15, 'New university announcement', 'Hello', 0, '2026-12-21 21:49:13'),
(61, 2, 'New university announcement', 'Hello', 1, '2026-12-21 21:49:13'),
(62, 23, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-22 07:24:56.', 0, '2026-12-22 06:24:56'),
(63, 26, 'Dormitory APPROVED your clearance', 'Your clearance was APPROVED by Dormitory officer from the Dormitory. Decision date: 2026-12-22 14:05:11.', 0, '2026-12-22 13:05:11'),
(64, 27, 'Dormitory APPROVED your clearance', 'Your clearance was APPROVED by Dormitory officer from the Dormitory. Decision date: 2026-12-22 20:14:15.', 0, '2026-12-22 19:14:15'),
(65, 27, 'Cafeteria APPROVED your clearance', 'Your clearance was APPROVED by Student Cafeteria from the Cafeteria. Decision date: 2026-12-22 20:15:08.', 0, '2026-12-22 19:15:08'),
(66, 27, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-22 20:17:08.', 0, '2026-12-22 19:17:08'),
(67, 27, 'Department APPROVED your clearance', 'Your clearance was APPROVED by Department Head from the Department. Decision date: 2026-12-22 20:17:54.', 0, '2026-12-22 19:17:54'),
(68, 27, 'Faculty Dean APPROVED your clearance', 'Your clearance was APPROVED by Faculty Dean from the Faculty Dean. Decision date: 2026-12-22 20:18:59.', 0, '2026-12-22 19:18:59'),
(69, 27, 'Library APPROVED your clearance', 'Your clearance was APPROVED by Library Officer from the Library. Decision date: 2026-12-22 20:19:45.', 0, '2026-12-22 19:19:45'),
(70, 27, 'Sports APPROVED your clearance', 'Your clearance was APPROVED by Sport Officer from the Sports. Decision date: 2026-12-22 20:20:31.', 0, '2026-12-22 19:20:31'),
(71, 27, 'Registrar APPROVED your clearance', 'Your clearance was APPROVED by Registrar Officer from the Registrar. Decision date: 2026-12-22 20:22:12.', 0, '2026-12-22 19:22:12'),
(72, 27, 'Student SSD APPROVED your clearance', 'Your clearance was APPROVED by STUDENT SSD from the Student SSD. Decision date: 2026-12-22 20:23:51.', 0, '2026-12-22 19:23:51'),
(73, 4, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(74, 5, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(75, 6, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(76, 10, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(77, 17, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(78, 22, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(79, 23, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(80, 25, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(81, 26, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(82, 27, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(83, 3, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(84, 8, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(85, 9, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(86, 11, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(87, 12, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(88, 13, 'New university announcement', 'clearance', 1, '2026-12-23 07:02:14'),
(89, 14, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(90, 15, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(91, 24, 'New university announcement', 'clearance', 0, '2026-12-23 07:02:14'),
(92, 2, 'New university announcement', 'clearance', 1, '2026-12-23 07:02:14'),
(93, 28, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-23 08:14:04.', 0, '2026-12-23 07:14:04'),
(94, 28, 'Cafeteria APPROVED your clearance', 'Your clearance was APPROVED by Student Cafeteria from the Cafeteria. Decision date: 2026-12-23 08:15:08.', 0, '2026-12-23 07:15:08'),
(95, 28, 'Department APPROVED your clearance', 'Your clearance was APPROVED by Department Head from the Department. Decision date: 2026-12-23 08:15:56.', 0, '2026-12-23 07:15:56'),
(96, 28, 'Faculty Dean APPROVED your clearance', 'Your clearance was APPROVED by Faculty Dean from the Faculty Dean. Decision date: 2026-12-23 08:16:35.', 0, '2026-12-23 07:16:35'),
(97, 28, 'Library APPROVED your clearance', 'Your clearance was APPROVED by Library Officer from the Library. Decision date: 2026-12-23 08:17:08.', 0, '2026-12-23 07:17:08'),
(98, 28, 'Sports APPROVED your clearance', 'Your clearance was APPROVED by Sport Officer from the Sports. Decision date: 2026-12-23 08:17:46.', 0, '2026-12-23 07:17:46'),
(99, 28, 'Student SSD APPROVED your clearance', 'Your clearance was APPROVED by STUDENT SSD from the Student SSD. Decision date: 2026-12-23 08:18:21.', 0, '2026-12-23 07:18:21'),
(100, 28, 'Registrar APPROVED your clearance', 'Your clearance was APPROVED by Registrar Officer from the Registrar. Decision date: 2026-12-23 08:18:55.', 0, '2026-12-23 07:18:55'),
(101, 28, 'Dormitory APPROVED your clearance', 'Your clearance was APPROVED by Dormitory officer from the Dormitory. Decision date: 2026-12-23 08:20:07.', 0, '2026-12-23 07:20:07'),
(102, 29, 'Department APPROVED your clearance', 'Your clearance was APPROVED by Department Head from the Department. Decision date: 2026-12-23 13:01:50.', 0, '2026-12-23 12:01:50'),
(103, 29, 'Faculty Dean APPROVED your clearance', 'Your clearance was APPROVED by Faculty Dean from the Faculty Dean. Decision date: 2026-12-23 13:02:36.', 0, '2026-12-23 12:02:36'),
(104, 29, 'Library APPROVED your clearance', 'Your clearance was APPROVED by Library Officer from the Library. Decision date: 2026-12-23 13:09:00.', 0, '2026-12-23 12:09:00'),
(105, 29, 'Dormitory REJECTED your clearance', 'Your clearance was REJECTED by Dormitory officer from the Dormitory. Reason/remark: gfghbhjhh. Decision date: 2026-12-23 13:10:05.', 1, '2026-12-23 12:10:05'),
(106, 4, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(107, 5, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(108, 6, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(109, 10, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(110, 17, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(111, 22, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(112, 23, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(113, 25, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(114, 26, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(115, 27, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(116, 28, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(117, 29, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(118, 3, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(119, 8, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(120, 9, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(121, 11, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(122, 12, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(123, 13, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(124, 14, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(125, 15, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(126, 24, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(127, 2, 'New university announcement', 'clearabn', 0, '2026-12-23 12:24:19'),
(128, 29, 'Registrar APPROVED your clearance', 'Your clearance was APPROVED by Registrar Officer from the Registrar. Decision date: 2026-12-24 05:11:43.', 0, '2026-12-24 04:11:43'),
(129, 17, 'Dormitory REJECTED your clearance', 'Your clearance was REJECTED by Dormitory officer from the Dormitory. Reason/remark: key not returned. Decision date: 2026-12-24 05:17:01.', 0, '2026-12-24 04:17:01'),
(130, 2, 'New student application', 'A student account application is waiting for Registrar review.', 0, '2026-12-24 04:25:30'),
(131, 30, 'Student portal activated', 'Your registration has been approved. You can now sign in and submit a clearance request.', 0, '2026-12-24 04:27:06'),
(132, 12, 'Clearance resubmitted', 'Student 12344 corrected the issue and resubmitted clearance item for Dormitory.', 0, '2026-12-24 04:30:22'),
(133, 29, 'Clearance resubmitted', 'Your corrected clearance items have been sent back to the responsible offices for review.', 0, '2026-12-24 04:30:22'),
(134, 29, 'Dormitory APPROVED your clearance', 'Your clearance was APPROVED by Dormitory officer from the Dormitory. Decision date: 2026-12-24 05:57:48.', 0, '2026-12-24 04:57:48'),
(135, 2, 'New student application', 'A student portal registration application is waiting for verification.', 0, '2026-12-24 05:15:36'),
(136, 31, 'Student portal activated', 'Your registration has been approved. You can now sign in and submit a clearance request.', 0, '2026-12-24 05:16:15'),
(137, 31, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-24 06:17:53.', 0, '2026-12-24 05:17:53'),
(138, 31, 'Department APPROVED your clearance', 'Your clearance was APPROVED by Department Head from the Department. Decision date: 2026-12-24 06:18:40.', 0, '2026-12-24 05:18:40'),
(139, 31, 'Cafeteria REJECTED your clearance', 'Your clearance was REJECTED by Student Cafeteria from the Cafeteria. Reason/remark: havebook. Decision date: 2026-12-24 06:19:35.', 0, '2026-12-24 05:19:35'),
(140, 9, 'Clearance resubmitted', 'Student wcu 1501293 corrected the issue and resubmitted clearance item for Cafeteria.', 0, '2026-12-24 05:21:01'),
(141, 31, 'Clearance resubmitted', 'Your corrected clearance items have been sent back to the responsible offices for review.', 0, '2026-12-24 05:21:01'),
(142, 31, 'Cafeteria APPROVED your clearance', 'Your clearance was APPROVED by Student Cafeteria from the Cafeteria. Decision date: 2026-12-24 06:22:42.', 0, '2026-12-24 05:22:42'),
(143, 31, 'Dormitory APPROVED your clearance', 'Your clearance was APPROVED by Dormitory officer from the Dormitory. Decision date: 2026-12-24 06:23:40.', 0, '2026-12-24 05:23:40'),
(144, 31, 'Faculty Dean APPROVED your clearance', 'Your clearance was APPROVED by Faculty Dean from the Faculty Dean. Decision date: 2026-12-24 06:24:36.', 0, '2026-12-24 05:24:36'),
(145, 31, 'Library APPROVED your clearance', 'Your clearance was APPROVED by Library Officer from the Library. Decision date: 2026-12-24 06:26:22.', 0, '2026-12-24 05:26:22'),
(146, 31, 'Sports APPROVED your clearance', 'Your clearance was APPROVED by Sport Officer from the Sports. Decision date: 2026-12-24 06:27:31.', 0, '2026-12-24 05:27:31'),
(147, 31, 'Student SSD APPROVED your clearance', 'Your clearance was APPROVED by STUDENT SSD from the Student SSD. Decision date: 2026-12-24 06:28:46.', 0, '2026-12-24 05:28:46'),
(148, 31, 'Registrar APPROVED your clearance', 'Your clearance was APPROVED by Registrar Officer from the Registrar. Decision date: 2026-12-24 06:33:59.', 0, '2026-12-24 05:33:59'),
(149, 2, 'New student application', 'A student portal registration application is waiting for verification.', 0, '2026-12-24 06:12:25'),
(150, 32, 'Student portal activated', 'Your registration has been approved. You can now sign in and submit a clearance request.', 1, '2026-12-24 06:14:04'),
(151, 32, 'Cafeteria APPROVED your clearance', 'Your clearance was APPROVED by Student Cafeteria from the Cafeteria. Decision date: 2026-12-24 07:15:58.', 1, '2026-12-24 06:15:58'),
(152, 32, 'Bookstore REJECTED your clearance', 'Your clearance was REJECTED by Bookstore officer from the Bookstore. Reason/remark: gdhjujj. Decision date: 2026-12-24 07:16:29.', 1, '2026-12-24 06:16:29'),
(153, 13, 'Clearance resubmitted', 'Student 1504567 corrected the issue and resubmitted clearance item for Bookstore.', 1, '2026-12-24 06:17:23'),
(154, 32, 'Clearance resubmitted', 'Your corrected clearance items have been sent back to the responsible offices for review.', 1, '2026-12-24 06:17:23'),
(155, 32, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-24 07:18:05.', 1, '2026-12-24 06:18:05'),
(156, 29, 'Bookstore APPROVED your clearance', 'Your clearance was APPROVED by Bookstore officer from the Bookstore. Decision date: 2026-12-24 07:18:33.', 0, '2026-12-24 06:18:33');

-- --------------------------------------------------------

--
-- Table structure for table `officers`
--

CREATE TABLE `officers` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `office_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `officers`
--

INSERT INTO `officers` (`id`, `user_id`, `office_id`) VALUES
(1, 3, 2),
(3, 9, 7),
(8, 8, 5),
(11, 11, 4),
(13, 12, 8),
(15, 14, 12),
(16, 15, 10),
(17, 2, 11),
(18, 13, 1);

-- --------------------------------------------------------

--
-- Table structure for table `offices`
--

CREATE TABLE `offices` (
  `id` int NOT NULL,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offices`
--

INSERT INTO `offices` (`id`, `name`, `description`, `active`, `sort_order`) VALUES
(1, 'Bookstore', 'Bookstore/property obligations', 1, 1),
(2, 'Library', 'Library books and materials', 1, 2),
(4, 'Faculty Dean', 'College/faculty verification', 1, 4),
(5, 'Sports', 'Sports equipment and obligations', 1, 5),
(7, 'Cafeteria', 'Cafeteria obligations', 1, 7),
(8, 'Dormitory', 'Dormitory', 1, 8),
(10, 'Department', 'Department verification', 1, 10),
(11, 'Registrar', 'Final academic/registrar verification', 1, 11),
(12, 'Student SSD', 'Student special service directorate', 1, 4),
(13, 'abeba', 'ffhghjehe5hh', 0, 11);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int NOT NULL,
  `first_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `middle_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sex` enum('Male','Female','Other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int DEFAULT NULL,
  `department` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `faculty` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `year_of_study` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1st Year',
  `academic_year` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gpa` decimal(3,2) DEFAULT NULL,
  `phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `block_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `first_name`, `middle_name`, `last_name`, `sex`, `age`, `department`, `faculty`, `year_of_study`, `academic_year`, `semester`, `gpa`, `phone`, `image`, `block_number`, `room_number`) VALUES
('12344', 29, 'fekade', 'chane', 'abele', 'Male', 55, 'nursing', 'health', '4th Year', '2025/26', 'II', 3.40, '886898788', NULL, NULL, NULL),
('1345667', 23, 'solomnim', 'bek', 'Kebede', 'Male', 23, 'IS', 'College of Engineering and Technology', '4th Year', '2024/25', 'I', 3.20, '098776655', NULL, NULL, NULL),
('1402434', 30, 'Gemechis', 'Mache', 'Abayneh', 'Male', 16, 'IS', '0', '3', '2025/26', 'II', NULL, '098765432', NULL, NULL, NULL),
('1501122', 5, 'Abebayehu', 'Mesfin', 'Gemechu', 'Male', 23, 'IT', 'CET', '1st Year', '2026/27', 'II', 3.54, '0945678765', NULL, NULL, NULL),
('1501133', 6, 'Demoze', 'Dawit', 'Yemaneh', 'Male', 22, 'IS', 'CET', '1st Year', '2026/27', 'II', 3.56, '0987654433', NULL, NULL, NULL),
('1501145', 22, 'Abebayew', 'Mesfin', 'Million', 'Male', 23, 'cs', 'CET', '3rd Year', '2024/25', 'II', 3.67, '09876543', NULL, NULL, NULL),
('1501151', 26, 'Mamed', 'Mustefa', 'Ali', 'Male', 22, 'IS', 'CET', '3rd Year', '2026/27', 'I', 3.70, '0987653333', NULL, NULL, NULL),
('1501177', 25, 'Nebiy', 'Kebede', 'chala', 'Male', 23, 'IS', 'CET', '4th Year', '2025/26', 'II', 3.57, '098765432', NULL, NULL, NULL),
('1501199', 10, 'Bekele', 'Abayeh', 'kaba', 'Male', 23, 'IT', 'cet', '3rd Year', '2026/27', 'II', 3.45, '09754321456', NULL, NULL, NULL),
('1501435', 27, 'melese', 'matiwos', 'jago', 'Male', 34, 'Information Systems', 'College of Engineering and Technology', '4th Year', '2025/26', 'II', 3.82, '098765432', NULL, NULL, NULL),
('1501654', 28, 'amanuel', 'belete', 'dafurisa', 'Male', 23, 'Information Systems', 'College of Engineering and Technology', '4th Year', '2026/27', 'II', 3.90, '56789979', NULL, NULL, NULL),
('1501680', 17, 'Abreham', 'Mathewos', 'kabato', 'Male', 25, 'IS', 'CET', '4th Year', '2026/27', 'II', 3.54, '0987776655', NULL, NULL, NULL),
('1504567', 32, 'adugna', 'abebera', 'agote', 'Male', 43, 'is', '0', '4th Year', '2024/25', 'II', NULL, '03456788', NULL, NULL, NULL),
('wcu 1501293', 31, 'samuel', 'dawako', 'surafel', 'Male', 23, 'it', '0', '4th Year', '2024/25', 'I', NULL, '09876543', NULL, NULL, NULL),
('WCU/IS/001/17', 4, 'Solomon', 'Letimo', 'Gonsamo', 'Male', 23, 'Information Systems', 'College of Engineering and Technology', '4th Year', '2026/27', 'I', 3.52, '0911654332', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_applications`
--

CREATE TABLE `student_applications` (
  `id` int NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `sex` enum('Male','Female','Other') NOT NULL,
  `age` int DEFAULT NULL,
  `department` varchar(100) NOT NULL,
  `faculty` varchar(120) NOT NULL,
  `year_of_study` varchar(20) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `rejection_reason` varchar(500) DEFAULT NULL,
  `reviewed_by` int DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `linked_user_id` int DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `student_applications`
--

INSERT INTO `student_applications` (`id`, `student_id`, `first_name`, `middle_name`, `last_name`, `sex`, `age`, `department`, `faculty`, `year_of_study`, `academic_year`, `semester`, `phone`, `email`, `username`, `password_hash`, `status`, `rejection_reason`, `reviewed_by`, `reviewed_at`, `linked_user_id`, `submitted_at`) VALUES
(1, '1402434', 'Gemechis', 'Mache', 'Abayneh', 'Male', 16, 'IS', '0', '3', '2025/26', 'II', '098765432', 'gemechis@gmail.com', 'geme', '$2y$10$7tmUf5BWQjpNGrt.BEip6O2YS.r8jgBnMXLwb1VFy5Wgw7mkOO07i', 'APPROVED', NULL, 2, '2026-12-24 07:27:06', 30, '2026-12-24 04:25:30'),
(2, 'wcu 1501293', 'samuel', 'dawako', 'surafel', 'Male', 23, 'it', '0', '4th Year', '2024/25', 'I', '09876543', 'samuel@gmail.com', 'sam', '$2y$10$IMLNG.Pc.WmLvYJsugWGYuvaPf1wmMWY81EXXky3MJtj.OxxIEWQq', 'APPROVED', NULL, 2, '2026-12-24 08:16:15', 31, '2026-12-24 05:15:36'),
(3, '1504567', 'adugna', 'abebera', 'agote', 'Male', 43, 'is', '0', '4th Year', '2024/25', 'II', '03456788', 'adugna@gmail.com', 'ate', '$2y$10$kgrQL2RB4qzARMUEH.YN2OFMjWYNwzdeTzpBKXqveaLWKlTaIKQC.', 'APPROVED', NULL, 2, '2026-12-24 09:14:04', 32, '2026-12-24 06:12:25');

-- --------------------------------------------------------

--
-- Table structure for table `support_messages`
--

CREATE TABLE `support_messages` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` enum('LOW','MEDIUM','HIGH','URGENT') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'MEDIUM',
  `subject` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('UNREAD','IN_PROGRESS','RESOLVED') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'UNREAD',
  `admin_reply` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `replied_by` int DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_messages`
--

INSERT INTO `support_messages` (`id`, `user_id`, `name`, `email`, `phone`, `role`, `category`, `priority`, `subject`, `message`, `status`, `admin_reply`, `replied_by`, `replied_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'selemon yante', 'solomon976@gmail.com', '097613556', 'VISITOR', 'Missing Information', 'LOW', 'admin', 'I lost my login info', 'UNREAD', NULL, NULL, NULL, '2026-10-06 08:30:13', '2026-10-06 08:30:13'),
(2, 5, 'Selemon Yante Geda', 'sol@gmail.com', '', 'STUDENT', 'Officer/Office Problem', 'MEDIUM', 'ffhgjj', 'rrtyuyuyy', 'IN_PROGRESS', 'i will fix it soon. wait patiently', 1, '2026-10-06 15:16:24', '2026-10-06 12:14:25', '2026-10-06 12:16:24'),
(3, NULL, 'sol', 'sol@gmail.com', '09876543445566', 'VISITOR', 'Login Problem', 'HIGH', 'admin', 'fghjgohjh;lkfgtnthjtfggntnb', 'RESOLVED', 'thank you for your feedback.', 1, '2026-11-22 21:29:41', '2026-10-08 19:44:08', '2026-11-22 18:29:41'),
(4, 29, 'fekade chane abele', 'feke@gmail.com', '', 'STUDENT', 'Clearance Problem', 'HIGH', 'admin', 'ghhghjhjjj', 'UNREAD', NULL, NULL, NULL, '2026-12-23 12:22:45', '2026-12-23 12:22:45'),
(5, 13, 'Bookstore officer', 'gghhhhh@gmail.com', '', 'OFFICER', 'Officer/Office Problem', 'HIGH', 'admin', 'book', 'RESOLVED', 'jdjkkdnjkjkj', 1, '2026-12-24 09:25:56', '2026-12-24 06:23:19', '2026-12-24 06:25:56'),
(6, 32, 'adugna abebera agote', 'adugna@gmail.com', '', 'STUDENT', 'Missing Information', 'URGENT', 'student', 'missing password', 'RESOLVED', '12345678', 1, '2026-12-24 09:32:11', '2026-12-24 06:31:04', '2026-12-24 06:32:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('STUDENT','OFFICER','REGISTRAR','ADMIN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `full_name`, `email`, `active`, `created_at`) VALUES
(1, 'admin', '$2y$12$ppZ/rD6gL7VCH9mBIIgL2esl.P.8xJ00JdBHll.3bhkxAT6xX9ItO', 'ADMIN', 'System Administrator', 'admin@wcu.edu.et', 1, '2026-10-03 07:00:44'),
(2, 'registrar', '$2y$10$OwMsRwxyDd9oGyPcTk9OIeyCgisZeWTz8hs3ymzMBYBle2MS0bYWq', 'REGISTRAR', 'Registrar Officer', 'registrar@wcu.edu.et', 1, '2026-10-03 07:00:44'),
(3, 'library', '$2y$10$cuMWYmLvePCrz2cTrQSWW.Ll1W/lPpPRwGPL2eA3Ba2SeqPOkDAUW', 'OFFICER', 'Library Officer', 'library@wcu.edu.et', 1, '2026-10-03 07:00:44'),
(4, 'student01', '$2y$10$MwPLBBFxiXMEqy2MJoNElOIbsVJ767NvlgX//.9QCcdDV1stc3QNS', 'STUDENT', 'Solomon Letimo', 'sol@wcu.edu.et', 1, '2026-10-03 07:00:44'),
(5, 'sol', '$2y$10$sbb306EWruIzG0E32QZcgeKJjlj.4XHNpW.mCiqbPHN/0dNoSSd/G', 'STUDENT', 'Selemon Yante Geda', 'aba@gmail.com', 1, '2026-10-03 07:19:58'),
(6, 'woze', '$2y$10$KsUDNo2PXQEKNhPCxWuXYObOQ1fAsIhaTb.203mmc8Gqw6BQrSCqC', 'STUDENT', 'Demoze Dawit Yemaneh', 'woze@gmail.com', 1, '2026-10-03 11:48:20'),
(8, 'sport', '$2y$10$e.GfJwCGG2AoRhMDGIU4Le1u/tEfMs1s6Nk62Ht3kqtkaWnkKDXc.', 'OFFICER', 'Sport Officer', 'beke@gmail.com', 1, '2026-10-06 06:41:55'),
(9, 'cafeteria', '$2y$10$X/tO.hT8CDliGroRPRbgIu7j2ng7Nk5A3EeFVcTrFcdnVKo36E61O', 'OFFICER', 'Student Cafeteria', 'melkamu@gmail.com', 1, '2026-10-07 12:04:05'),
(10, 'beke', '$2y$10$Jkx1UYnmz6MStjbdgTJ97.pd9vVwjT9me0o8819FKt8bZSYROLTLC', 'STUDENT', 'Bekele Abayeh kaba', 'bekele@gmail.com', 1, '2026-10-16 18:17:52'),
(11, 'faculty', '$2y$10$MnYF1yXNlsdFx2SAX41g5O1BwsnOl.ZVfTs9BCDnk8A4RZt1A4uG.', 'OFFICER', 'Faculty Dean', 'faculty@gmail.com', 1, '2026-11-10 17:04:57'),
(12, 'dormitory', '$2y$10$cZm3ndqcSwlmCdnbJ5/76.ZZujOpPR.0pHABIImrHEDZj6qmIdRBy', 'OFFICER', 'Dormitory officer', 'dormitory@gmail.com', 1, '2026-11-10 18:18:03'),
(13, 'bookstore', '$2y$10$8QZIkJpYKQI/phLy.7jhpeOKBBFqngN7c1c4Yn8SJ7OOIZ0j9tFFC', 'OFFICER', 'Bookstore officer', 'bookstore@gmail.com', 1, '2026-11-17 17:20:34'),
(14, 'studentssd', '$2y$10$aSlWtP.8Msi4QG1fLnvKfu3.Ka3pPplmTxNRFz3.FTR1gJFW5Y7x2', 'OFFICER', 'STUDENT SSD', 'ssd@gmail.com', 1, '2026-11-17 17:31:00'),
(15, 'department', '$2y$10$TuSXaoljlObK1L8zBBFi..B45Ci6C86UmZtwnI0QlLg8x0UdUIO9a', 'OFFICER', 'Department Head', 'department@gmail.com', 1, '2026-11-17 17:36:41'),
(17, 'abrish', '$2y$10$kYiYTXcXE0miwppc2x8O2uvbuIRpJSzOFqDsNbsz3s4Aj5f.OJav2', 'STUDENT', 'Abreham Mathewos kabato', 'abrish@gmail.com', 1, '2026-11-19 18:04:52'),
(22, 'abebayew', '$2y$10$PfDZ8xO9fWwzDUdKuTSnd.ERNcTd.AQUPrFNSwUeB/XsJux0QkdMG', 'STUDENT', 'Abebayew Mesfin Million', 'abeba@gmail.com', 0, '2026-12-21 21:44:11'),
(23, 'solaa', '$2y$10$Z1eacnKuc0RR7YeSc3lrWe/81r.MFY6oleqQLXNeoWZ74cTKprqYG', 'STUDENT', 'solouhj bek ytgdfgh', 'sola@gmail.com', 1, '2026-12-22 04:38:19'),
(24, 'teme', '$2y$10$WyCkCeHGWW4AVOXqW1zDnOqYZPfUuJMM3VEL195CC6wNtKyTZV6l6', 'OFFICER', 'temesgem', 'teme@gmail.com', 1, '2026-12-22 04:45:49'),
(25, 'nebiyu', '$2y$10$G/uY7k10Zc8yVo4fCHr9Cu3tJ2QJvG.aehu0jl5icu82vXqPQ0Mui', 'STUDENT', 'Nebiy Kebede chala', 'nebiyu@gmail.com', 1, '2026-12-22 12:56:01'),
(26, 'mame', '$2y$10$oBoT2SjefnM0ds6dNA4yUOm7TbWOMnqJNzL/qPXVuDjJ.kUl7S952', 'STUDENT', 'Mamed Mustefa  Gadiso', 'mame@gmail.com', 1, '2026-12-22 13:00:59'),
(27, 'melese', '$2y$10$eaVBPnCzLoolDTfjcags1.5KHior3TxJd9rAco00hulzp4WgM.Zf6', 'STUDENT', 'melese matiwos jago', 'mele@gmail.com', 1, '2026-12-22 19:02:29'),
(28, 'ame', '$2y$10$2fnX2h5bzeFIW2eLREsk5.vX0YYaA3sTuQTltdYb28h0kGSNeyXQa', 'STUDENT', 'amanuel belete dafurisa', 'ame@gmail.com', 1, '2026-12-23 07:11:17'),
(29, 'feke', '$2y$10$.3PFVsXFozQS4bGmCc2IROMLjaeqoeme/SfTwsLp661bvHYn/bATy', 'STUDENT', 'fekade chane abele', 'feke@gmail.com', 1, '2026-12-23 11:58:39'),
(30, 'geme', '$2y$10$7tmUf5BWQjpNGrt.BEip6O2YS.r8jgBnMXLwb1VFy5Wgw7mkOO07i', 'STUDENT', 'Gemechis Mache Abayneh', 'gemechis@gmail.com', 1, '2026-12-24 04:27:06'),
(31, 'sam', '$2y$10$IMLNG.Pc.WmLvYJsugWGYuvaPf1wmMWY81EXXky3MJtj.OxxIEWQq', 'STUDENT', 'samuel dawako surafel', 'samuel@gmail.com', 1, '2026-12-24 05:16:15'),
(32, 'ate', '$2y$10$kgrQL2RB4qzARMUEH.YN2OFMjWYNwzdeTzpBKXqveaLWKlTaIKQC.', 'STUDENT', 'adugna abebera agote', 'adugna@gmail.com', 1, '2026-12-24 06:14:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cafeteria_checks`
--
ALTER TABLE `cafeteria_checks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_cafeteria_student` (`student_id`),
  ADD KEY `checked_by` (`checked_by`);

--
-- Indexes for table `clearance_delay_logs`
--
ALTER TABLE `clearance_delay_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_delay_stage` (`clearance_item_id`,`stage_days`);

--
-- Indexes for table `clearance_items`
--
ALTER TABLE `clearance_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_clearance_office` (`clearance_id`,`office_id`),
  ADD KEY `office_id` (`office_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `clearance_item_history`
--
ALTER TABLE `clearance_item_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_item_history` (`clearance_item_id`);

--
-- Indexes for table `clearance_requests`
--
ALTER TABLE `clearance_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `certificate_token` (`certificate_token`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `final_approved_by` (`final_approved_by`);

--
-- Indexes for table `lends`
--
ALTER TABLE `lends`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `material_id` (`material_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `office_id` (`office_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `officers`
--
ALTER TABLE `officers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `office_id` (`office_id`);

--
-- Indexes for table `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `student_applications`
--
ALTER TABLE `student_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_app_username` (`username`),
  ADD KEY `idx_app_status` (`status`),
  ADD KEY `idx_app_student` (`student_id`);

--
-- Indexes for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=950;

--
-- AUTO_INCREMENT for table `cafeteria_checks`
--
ALTER TABLE `cafeteria_checks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clearance_delay_logs`
--
ALTER TABLE `clearance_delay_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clearance_items`
--
ALTER TABLE `clearance_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `clearance_item_history`
--
ALTER TABLE `clearance_item_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `clearance_requests`
--
ALTER TABLE `clearance_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `lends`
--
ALTER TABLE `lends`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=157;

--
-- AUTO_INCREMENT for table `officers`
--
ALTER TABLE `officers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `offices`
--
ALTER TABLE `offices`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `student_applications`
--
ALTER TABLE `student_applications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `clearance_items`
--
ALTER TABLE `clearance_items`
  ADD CONSTRAINT `clearance_items_ibfk_1` FOREIGN KEY (`clearance_id`) REFERENCES `clearance_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clearance_items_ibfk_2` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`),
  ADD CONSTRAINT `clearance_items_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `clearance_requests`
--
ALTER TABLE `clearance_requests`
  ADD CONSTRAINT `clearance_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clearance_requests_ibfk_2` FOREIGN KEY (`final_approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lends`
--
ALTER TABLE `lends`
  ADD CONSTRAINT `lends_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lends_ibfk_2` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `lends_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `materials`
--
ALTER TABLE `materials`
  ADD CONSTRAINT `materials_ibfk_1` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`),
  ADD CONSTRAINT `materials_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `officers`
--
ALTER TABLE `officers`
  ADD CONSTRAINT `officers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `officers_ibfk_2` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
