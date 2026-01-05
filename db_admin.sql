-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 09:20 AM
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
-- Database: `db_admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `Name` varchar(50) NOT NULL,
  `Prix` int(11) NOT NULL,
  `Categorie` varchar(50) NOT NULL,
  `etat` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_roles`
--

CREATE TABLE `tbl_roles` (
  `id` int(11) NOT NULL COMMENT 'role_id',
  `role` varchar(255) DEFAULT NULL COMMENT 'role_text'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_roles`
--

INSERT INTO `tbl_roles` (`id`, `role`) VALUES
(1, 'Admin'),
(2, 'Editor'),
(3, 'User');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tenders`
--

CREATE TABLE `tbl_tenders` (
  `id` int(8) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `status` enum('enabled','disabled') NOT NULL DEFAULT 'enabled',
  `image` varchar(255) NOT NULL,
  `link` tinytext NOT NULL,
  `category` varchar(255) NOT NULL,
  `excerpt` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `bid_date` datetime NOT NULL DEFAULT current_timestamp(),
  `expiry_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_tenders`
--

INSERT INTO `tbl_tenders` (`id`, `title`, `type`, `status`, `image`, `link`, `category`, `excerpt`, `description`, `bid_date`, `expiry_date`, `created_date`) VALUES
(1, 'Road Construction', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(2, 'Road Construction 1', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(3, 'Road Construction 2', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(4, 'Road Construction 3', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(5, 'Road Construction 4', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(6, 'Road Construction 5', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(7, 'Road Construction 6', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(8, 'Road Construction 7', 'Tender  ', 'disabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(9, 'Road Construction 8', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(10, 'Road Construction 9', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(11, 'Road Construction 10', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(12, 'Road Construction 11', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(13, 'Road Construction 12', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(14, 'Road Construction 13', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(15, 'Road Construction 14', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23'),
(16, 'Road Construction 15', 'Tender  ', 'enabled', '', 'split-to-multi-page (6).pdf', 'NHA', 'Some text here ', 'Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here Some text here ', '2024-12-29 02:40:00', '2025-01-29 12:38:00', '2024-12-19 11:39:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `roleid` tinyint(4) DEFAULT NULL,
  `isActive` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `name`, `username`, `email`, `password`, `mobile`, `roleid`, `isActive`, `created_at`, `updated_at`) VALUES
(23, 'achref', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(24, 'ahmed', 'benahmed', 'achme@gmail.com', '7f0c9d56d40c3cc1e23e0113d5377779a4de86ff', '54277528', 3, 0, '2020-12-19 15:13:39', '2020-12-19 15:13:39'),
(25, 'Fathi', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(26, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(27, 'Sirin', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(29, 'Jalal Khan', 'admin', 'jalalkhan121@gmail.com', '554e221ea5d5a0163f402095b232edff01fecaa7', '03027549807', 3, 0, '2024-12-17 10:34:01', '2024-12-17 10:34:01'),
(30, 'Sirin', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(31, 'Sirin 3', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(32, 'Sirin 4', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(33, 'Sirin 5', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(34, 'Sirin 6', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(35, 'Sirin 7', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(36, 'Sirin 8', 'Sirin', 'Sirin@gmail.com', '03ee5fda2eae80be34c0142fe28ac6401e63324c', '23451671', 3, 0, '2020-12-19 15:17:34', '2020-12-19 15:17:34'),
(37, 'Fathi 1', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(38, 'Fathi 2', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(39, 'Fathi 3', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(40, 'Fathi 4', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(41, 'Fathi 5', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(42, 'Fathi 6', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(43, 'Fathi 7', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(44, 'Fathi 8', 'fathiA', 'fathianh@gmail.com', '0a859b9a4ebbde4f63383bca7e34890985782348', '54672828', 3, 0, '2020-12-19 15:15:52', '2020-12-19 15:15:52'),
(45, 'achref 1', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(46, 'achref 2', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(47, 'achref 3', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(48, 'achref 4', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(49, 'achref 5', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(50, 'achref 6', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(51, 'achref 7', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(52, 'achref 8', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(53, 'achref 9', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(54, 'achref 10', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(55, 'achref 11', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(56, 'achref 12', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(57, 'achref 13', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(58, 'achref 14', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(59, 'achref 15', 'achref', 'achref.nefzazoui@gmail.com', '3ea543d29ad3c1c09fcfbdda3f2f0617c50ab138', '54852852', 1, 0, '2020-12-19 14:35:56', '2020-12-19 14:35:56'),
(60, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(61, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(62, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(63, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(64, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(65, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(66, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(67, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(68, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(69, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(70, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_tenders`
--
ALTER TABLE `tbl_tenders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_roles`
--
ALTER TABLE `tbl_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'role_id', AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_tenders`
--
ALTER TABLE `tbl_tenders`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
