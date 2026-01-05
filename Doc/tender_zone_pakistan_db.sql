-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2025 at 07:57 AM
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
-- Database: `tender_zone_pakistan_db`
--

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
  `slug` varchar(255) NOT NULL,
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

INSERT INTO `tbl_tenders` (`id`, `title`, `slug`, `type`, `status`, `image`, `link`, `category`, `excerpt`, `description`, `bid_date`, `expiry_date`, `created_date`) VALUES
(1, 'EPADS E-Tender Notice', '', 'Tender Notice', 'enabled', '', 'EPADS E-Tender-0801202502333457658877224367.pdf', '', 'Public Health Engineering Division, Kasur', 'Public Health Engineering Division, Kasur', '2025-01-23 02:30:00', '2025-01-26 03:13:00', '2025-01-08 15:13:53'),
(2, 'Pre-qualification / Walk-in Registration of Vendors for Local Purchase of Medicines/Surgical Disposables etc., on Day to Day basis through online PITB Portal in Faisalabad Institute of Cardiology, Fa', '', 'Prequalification Notice (Goods)', 'enabled', '', 'Walk-in-0801202510183425226653224368.pdf', '', 'Faisalabad Institute of Cardiology, Faisalabad', 'Pre-qualification / Walk-in Registration of Vendors for Local Purchase of Medicines/Surgical Disposables etc., on Day to Day basis through online PITB Portal in Faisalabad Institute of Cardiology, Fa...\r\nFaisalabad Institute of Cardiology, Faisalabad', '2025-01-27 11:00:00', '2025-01-28 03:17:00', '2025-01-08 15:17:43'),
(3, 'Procurement of Furniture and Fixture for University Campus I (Bulk Purchase ) ', 'procurement-of-furniture-and-fixture-for-university-campus-i-bulk-purchase-', 'Tender Notice for Goods', 'enabled', '', 'jinnah-0801202510235985075188224369.pdf', '', 'Fatima Jinnah Women University, Rawalpindi', 'Procurement of Furniture and Fixture for University Campus I (Bulk Purchase )\r\nFatima Jinnah Women University, Rawalpindi', '2025-01-24 11:30:00', '2025-01-25 12:20:00', '2025-01-08 15:21:09'),
(4, 'Procurement of IT Equipment ', 'procurement-of-it-equipment', 'Tender Notice for Goods', 'enabled', '', 'it-0801202510525674413746224370.pdf', '', 'Children Library Complex, Lahore	', 'Procurement of IT Equipment\r\nChildren Library Complex, Lahore	', '2025-01-27 11:30:00', '2025-01-28 03:23:00', '2025-01-08 15:24:15'),
(6, 'Procurement of Rabies Kits (TENDER NO. 0035/2024-25) ', 'procurement-of-rabies-kits-tender-no-00352024-25', 'Tender Notice for Goods', 'enabled', '', 'rabieskit0801202511164647461266224371.pdf', '', 'University of Veterinary and Animal Sciences, Lahore.', 'Procurement of Rabies Kits (TENDER NO. 0035/2024-25)\r\nUniversity of Veterinary and Animal Sciences, Lahore.', '2025-01-23 11:30:00', '2025-01-24 03:30:00', '2025-01-08 15:30:37'),
(7, 'Executive Engineer Buildings Divsiion No.01 Bahawalpur ', 'executive-engineer-buildings-divsiion-no01-bahawalpur', 'Tender Notice for Work', 'enabled', '', 'Executive-0801202512014152262802224372.pdf', '', 'Executive Engineer, Buildings Division, Rahim Yar Khan', 'Executive Engineer Buildings Divsiion No.01 Bahawalpur\r\nExecutive Engineer, Buildings Division, Rahim Yar Khan', '2025-01-23 11:00:00', '2025-01-24 03:40:00', '2025-01-08 15:40:18'),
(8, 'WASA LDA LAHORE XEN (O&M-I) NISHTER TOWN ', 'wasa-lda-lahore-xen-om-i-nishter-town', 'Tender Notice for Work', 'enabled', '', 'wasa-0801202512243204546564224373.pdf', '', 'Water and Sanitation Agency Lahore', 'WASA LDA LAHORE XEN (O&M-I) NISHTER TOWN\r\nWater and Sanitation Agency Lahore', '2025-01-23 03:41:00', '2025-01-24 03:42:00', '2025-01-08 15:42:34'),
(9, 'Corrigendum Providing and Installation of HP Plotter (Design JET T790 44-Inch Division T.T. Singh ', 'corrigendum-providing-and-installation-of-hp-plotter-design-jet-t790-44-inch-division-tt-singh', 'Corrigendum', 'enabled', '', 'cor-0801202512482614632177224374.pdf', '', 'Public Health Engineering Division, South Zone', 'Corrigendum Providing and Installation of HP Plotter (Design JET T790 44-Inch Division T.T. Singh\r\nPublic Health Engineering Division, South Zone', '2025-01-11 12:00:00', '2025-01-12 03:44:00', '2025-01-08 15:45:29'),
(10, 'E-PAD Tender Notice', '', 'Tender Notice for Goods', 'enabled', '', 'epad-0801202512494306607170224375.pdf', '', 'Municipal Committee, Jalalpur Pirwala, Multan	', 'E-PAD Tender Notice\r\nMunicipal Committee, Jalalpur Pirwala, Multan	', '2025-01-28 01:00:00', '2025-01-29 03:47:00', '2025-01-08 15:47:48'),
(11, 'Procurement of Training Material for Tile Fixer, Steel Fixer And Shuttering & Scaffolding Trade & Procurement of Training Material for Mason Building Painter Trade (Construction Short Courses)', '', 'Tender Notice for Goods', 'enabled', '', 'pro-0801202512554754746024224376.pdf', '', 'Govt. College of Technology Gujranwala', 'Procurement of Training Material for Tile Fixer, Steel Fixer And Shuttering & Scaffolding Trade & Procurement of Training Material for Mason Building Painter Trade (Construction Short Courses)\r\nGovt. College of Technology Gujranwala', '2025-01-23 01:00:00', '2025-01-24 03:49:00', '2025-01-08 15:50:37'),
(12, 'PROCUREMENT OF LAPTOPS AND SERVER SOLUTION FOR DATA INTEGRATION PLATFORM & BI SOLUTION PROJECT ITOPS- 07 ', 'procurement-of-laptops-and-server-solution-for-data-integration-platform--bi-solution-project-itops--07', 'Corrigendum', 'enabled', '', 'pro07-0801202501123483560043224377.pdf', '', 'Punjab Information Technology Board	', 'PROCUREMENT OF LAPTOPS AND SERVER SOLUTION FOR DATA INTEGRATION PLATFORM & BI SOLUTION PROJECT ITOPS- 07\r\nPunjab Information Technology Board	\r\n', '2025-01-15 01:00:00', '2025-01-16 03:52:00', '2025-01-08 15:53:15'),
(13, 'PROCUREMENT OF LAPTOPS AND SERVER SOLUTION FOR DATA INTEGRATION PLATFORM & BI SOLUTION PROJECT ITOPS- 07', 'procurement-of-laptops-and-server-solution-for-data-integration-platform--bi-solution-project-itops--07', 'Corrigendum', 'enabled', '', '', '', 'Punjab Information Technology Board	', 'PROCUREMENT OF LAPTOPS AND SERVER SOLUTION FOR DATA INTEGRATION PLATFORM & BI SOLUTION PROJECT ITOPS- 07\r\nPunjab Information Technology Board	\r\n', '2025-01-15 01:00:00', '2025-01-16 03:52:00', '2025-01-08 15:58:43');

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
(29, 'Jalal Khan', 'admin', 'jalalkhan121@gmail.com', '554e221ea5d5a0163f402095b232edff01fecaa7', '03027549807', 1, 0, '2024-12-17 10:34:01', '2024-12-17 10:34:01'),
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
(70, 'Makrem', 'makrem', 'makrem@gmail.com', 'adef7009a84a71c226ddf68671e929d68a707762', '42551771', 3, 0, '2020-12-19 15:16:59', '2020-12-19 15:16:59'),
(71, 'Jalal Khan', 'JalalKhan', 'jalalkhan122@gmail.com', '554e221ea5d5a0163f402095b232edff01fecaa7', '03027549807', 3, 0, '2024-12-22 09:41:51', '2024-12-22 09:41:51'),
(72, 'Demo user', 'DemoUser', 'demo@example.com', '532c1cbe25de3f60c605dbdf65aca0a514eb8252', '0300074321', 3, 0, '2024-12-22 09:43:22', '2024-12-22 09:43:22');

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
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
