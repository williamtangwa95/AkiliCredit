-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2024 at 08:40 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `detsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `dept`
--

CREATE TABLE `dept` (
  `dept_id` int(11) NOT NULL,
  `dept_invoice` varchar(255) NOT NULL,
  `dept_cargo_transporter` varchar(255) NOT NULL,
  `dept_cargo_receiver` varchar(255) NOT NULL,
  `dept_desc` varchar(500) NOT NULL,
  `dept_invoice_date` date NOT NULL,
  `dept_deadline` date NOT NULL,
  `dept_amount` int(11) NOT NULL,
  `dept_remain` int(11) NOT NULL,
  `dept_posted_date` datetime NOT NULL,
  `dept_attachment` varchar(255) NOT NULL,
  `dept_current_date` date NOT NULL,
  `ID` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dept`
--

INSERT INTO `dept` (`dept_id`, `dept_invoice`, `dept_cargo_transporter`, `dept_cargo_receiver`, `dept_desc`, `dept_invoice_date`, `dept_deadline`, `dept_amount`, `dept_remain`, `dept_posted_date`, `dept_attachment`, `dept_current_date`, `ID`, `supplier_id`) VALUES
(33, 'SYS-INV-0199', 'William', 'Japhet', 'Supply computer', '2024-03-14', '2024-03-21', 650000, 0, '2024-03-14 11:01:38', 'fa4b788f40528541d74f3c7b4d34d1e1.pdf', '2024-03-15', 11, 7),
(34, 'GG-INV-0018', 'Zuhura', 'Japhet', 'Counter books, A4 ream paper, pen box', '2024-03-14', '2024-03-16', 25000, 0, '2024-03-14 11:13:57', 'ad31b219e41560ba0b338d041233888f.pdf', '2024-03-19', 11, 8),
(35, 'SYS-INV-0209', 'William', 'Japhet', 'Wireless mouse supplying', '2024-03-15', '2024-03-18', 25000, 0, '2024-03-15 09:52:08', 'a306b5e8e5a23f38da17722e46f277a3.pdf', '2024-03-19', 11, 7),
(38, 'GG-INV-0777', 'Zuhura', 'Japhet', 'Office stationeries', '2024-03-16', '2024-03-20', 330000, 0, '2024-03-16 17:31:49', '5739243845ecb6f295440a2eb53a2c51.pdf', '2024-03-22', 11, 8),
(44, 'GG-INV-0018', 'Samir', 'Japhet', 'Medical supply', '2024-03-08', '2024-03-16', 120000, 0, '2024-03-16 17:43:35', '0d91abfc89492315f9205f4d91a6fb54.pdf', '2024-03-16', 11, 9),
(45, 'GG-INV-0020', 'Zuhura', 'Japhet', 'ream', '2024-03-16', '2024-03-16', 12000, 0, '2024-03-16 17:49:04', '979a27452f0ec5525b7d095f813f19a0.pdf', '2024-03-19', 11, 8),
(48, 'SYS-INV-0255', 'William', 'Japhet', 'Power cable supply', '2024-03-16', '2024-03-16', 8000, 0, '2024-03-16 17:52:47', '1380777327b90f5be7b7b06ef387ba79.pdf', '2024-03-18', 11, 7),
(50, 'SYS-INV-0201', 'William', 'Japhet', 'Extension cable supply', '2024-03-16', '2024-03-18', 30000, 0, '2024-03-16 17:55:52', 'bb41ff20015bb8a0bc6d5ea6c250b7dc.pdf', '2024-03-19', 11, 7),
(51, 'GG-INV-0018', 'Zuhura', 'Japhet', 'Office conter book supply ', '2024-03-16', '2024-03-18', 5000, 0, '2024-03-16 17:57:34', '1cba8ec7fe89c74b8c1c2d101cb03a34.pdf', '2024-03-19', 11, 8),
(52, 'B4B-INV-0119', 'William', 'Japhet', 'training. Examples might be simplified to improve reading and basic understanding. Tutorials, references, and examples are constantly reviewed to avoid errors, but we cannot warrant full', '2024-03-16', '2024-03-17', 150000, 0, '2024-03-16 17:59:46', '717738942661e5a11e9ffd3d990da8b6.pdf', '2024-03-19', 11, 6),
(55, 'B4B-INV-0119', 'Zuhura', 'William', 'Medical supplier', '2024-03-18', '2024-03-23', 260000, 0, '2024-03-18 16:44:09', '0166a3c600b20c75fb1d7538d5aaf1c0.pdf', '2024-03-19', 11, 6),
(56, 'B4B-INV-01788', 'William', 'Japhet', 'Power cable', '2024-03-01', '2024-03-16', 10000, 0, '2024-03-18 18:58:39', '6ec5f06f885a4a2c1e162aa62b85a2e1.pdf', '2024-03-19', 11, 7),
(57, 'SYS-INV-0777', 'William', 'Japhet', 'computer maitenance', '2024-03-04', '2024-03-11', 120000, 0, '2024-03-18 19:04:40', 'bb832998b30152075438d071909b7f92.pdf', '2024-03-19', 11, 7),
(58, 'SYS-INV-0209', 'William', 'Japhet', '100 PATCH CODE', '2024-03-02', '2024-03-18', 135000, 0, '2024-03-18 19:11:08', 'f388f0519de33d3600d28c57716fe288.pdf', '2024-03-19', 11, 7),
(59, 'GG-INV-099', 'Zuhura', 'Japhet', 'Gharama za stationery', '2024-03-10', '2024-03-15', 27500, 0, '2024-03-19 09:57:56', '1809ebbe3d0a991853886dc781c9b010.pdf', '2024-03-18', 11, 8),
(62, 'SYS-INV-0800', 'William', 'Japhet', 'Power supply', '2024-03-19', '2024-03-30', 35000, 0, '2024-03-19 11:34:12', '516d27773b8d3f500205e1518639ff9f.pdf', '2024-03-19', 11, 7),
(65, 'GG-INV-0021', 'Zuhura', 'Mr. Yusuph', 'Supply pen box.', '2024-03-01', '2024-03-21', 180000, 0, '2024-03-19 13:10:28', 'fd3891c5b913b47362dadd7e89189847.pdf', '2024-03-20', 11, 8),
(66, 'SYS-INV-0288', 'William', 'Mr. Yusuph', 'Supply wireless mouse and wired keyboard', '2024-03-12', '2024-03-23', 55000, 0, '2024-03-19 13:14:04', '15c9370b8c8b721cf2646dbdb2004f48.pdf', '2024-03-19', 11, 7),
(67, 'B4B-INV-0204', 'Emmy', 'Mr. Yusuph', 'Medical supply', '2024-03-20', '2024-03-27', 270000, 0, '2024-03-20 07:29:46', '0d8a82870ecdd308203c11c1a200d59f.pdf', '2024-03-21', 11, 6),
(68, 'SYS-INV-0186', 'William', 'Japhet', 'UTP Cable supply', '2024-03-20', '2024-03-22', 8000, 0, '2024-03-20 07:32:37', '8f7e909e00dd841dcdcd60a6d1202b67.pdf', '2024-03-21', 11, 7),
(73, 'SYS-INV-0207', 'William', 'Japhet', 'Supply cable', '2024-03-22', '2024-03-23', 5000, 0, '2024-03-22 16:22:29', '895e36649fb027586cd18446792b7c25.pdf', '2024-03-22', 11, 7),
(75, 'B4B-INV-0119', 'William', 'Japhet', 'Testing one', '2024-03-22', '2024-03-28', 120000, 0, '2024-03-22 16:39:46', 'e710b4fca8d08f9e052d9ef7134919ad.pdf', '2024-03-26', 11, 6),
(76, 'B4B-INV-0899', 'Emmy', 'Japhet', 'Medical supplier', '2024-03-22', '2024-03-27', 200000, 0, '2024-03-22 16:44:58', '6509565b58736221feceeb8d2094df8b.pdf', '2024-03-26', 11, 6),
(77, 'SYS-INV-0198', 'William', 'Japhet', 'Mouse supply', '2024-03-20', '2024-03-23', 15000, 0, '2024-03-22 19:06:16', '7b369d73130cd4912fb4257a6898fc54.pdf', '2024-03-25', 11, 7),
(78, 'SYS-INV-0108', 'William', 'Japhet', 'Supply keyboard', '2024-03-19', '2024-03-21', 30000, 0, '2024-03-22 19:09:33', '39482f9880c4b3320fbf041c6ad71d94.pdf', '2024-03-25', 11, 7),
(80, 'GF-INV-0888', 'Emmy', 'Japhet', 'Medical supplier', '2024-03-25', '2024-04-25', 1600000, 45000, '2024-03-25 17:11:34', '0a1f647392711844f41d2ae4c96c1ee6.pdf', '2024-05-23', 11, 9),
(81, 'SYS-INV-0290', 'William', 'Japhet', 'Laptop supplying Dell pavilion', '2024-03-25', '2024-04-15', 750000, 750000, '2024-03-25 17:23:36', '3181566fe0b57211af213b6731e26dfa.pdf', '2024-05-23', 11, 7),
(82, 'B4B-INV-0239', 'William', 'Japhet', 'Supply UTP cable 20m', '2024-03-26', '2024-04-07', 30000, 0, '2024-03-26 19:47:04', 'e435e025e68a2547260dd3799a489441.pdf', '2024-04-22', 11, 7),
(83, 'B4B-INV-0991', 'Emmy', 'Japhet', 'Medical supplier', '2024-03-22', '2024-03-28', 850000, 100000, '2024-03-26 19:49:49', '89a676298be00a0a4b2f530cd3c6f3e9.pdf', '2024-05-23', 11, 6),
(84, 'B4B-INV-0667', 'William', 'Japhet', 'Medical supply', '2024-03-25', '2024-04-26', 12000000, 1800000, '2024-03-26 20:49:41', '8f19c8c69299ef8e583061ca44bb0aac.pdf', '2024-05-23', 11, 6),
(85, 'GPT-INV-001', 'William', 'Japhet', 'Computer supply del pc', '2024-04-06', '2024-04-27', 570000, 70000, '2024-04-06 13:14:51', '5155d487836a12839ef6562600ee31e0.pdf', '2024-05-23', 11, 13),
(86, 'GPT-INV-002', 'Alex', 'Japhet', 'Tunatest fomu ya kuedit debt kwa amara ya mara ya tatu.', '2024-04-08', '2024-04-30', 15000, 10000, '2024-04-08 10:57:16', 'f904bab07d2d3cbbd619a5a995059b88.pdf', '2024-05-23', 11, 13),
(87, 'SP-INV-001', 'Alex', 'Japhet', 'Deni la utp ct 6 cable 1 roller', '2024-04-19', '2024-05-20', 860000, 360000, '2024-04-19 21:35:10', '079b51657a0019dd5b9e4ee03c40fba1.pdf', '2024-05-23', 11, 14),
(90, 'B4B-INV-0119', 'William', 'Japhet', 'abc', '2024-04-24', '2024-04-23', 500, 500, '2024-04-24 10:31:23', '8a3ff4f2852e514942edc7ba959a432d.pdf', '2024-05-23', 11, 6);

-- --------------------------------------------------------

--
-- Table structure for table `pay`
--

CREATE TABLE `pay` (
  `pay_id` int(11) NOT NULL,
  `payer_name` varchar(255) NOT NULL,
  `pay_date` date NOT NULL,
  `pay_post_date` datetime NOT NULL,
  `pay_amount` int(11) NOT NULL,
  `pay_desc` varchar(500) NOT NULL,
  `pay_check` enum('Full','Partial') NOT NULL,
  `pay_attachment` varchar(255) NOT NULL,
  `dept_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pay`
--

INSERT INTO `pay` (`pay_id`, `payer_name`, `pay_date`, `pay_post_date`, `pay_amount`, `pay_desc`, `pay_check`, `pay_attachment`, `dept_id`) VALUES
(51, 'Japhet', '2024-03-14', '2024-03-14 11:04:06', 500000, 'Malipo ya awamu ya kwanza', 'Partial', '27a876f33a52c8267d2d6e1a2b8670c8.pdf', 33),
(52, 'Japhet', '2024-03-14', '2024-03-14 11:17:42', 10000, 'Malipo ya awamu ya pili', 'Partial', '9c826672bdd8d7deb879ed434dc89128.pdf', 34),
(53, 'Japhet', '2024-03-14', '2024-03-14 11:19:01', 15000, 'Maliza', 'Full', '624032e9f3c283f0b942aac7e68f8ff5.pdf', 34),
(54, 'Japhet', '2024-03-14', '2024-03-14 11:20:07', 130000, 'Malipo cont', 'Partial', '3bfa47b33e1e1c1b9832e84060d97b93.pdf', 33),
(55, 'Japhet', '2024-03-14', '2024-03-14 23:03:22', 10000, 'Malipo cont', 'Partial', 'd3e0c7b2394b4063846111332522cc1b.pdf', 33),
(56, 'Mr. Emmanuel', '2024-03-14', '2024-03-14 23:12:35', 10000, 'Malipo kamilifu', 'Full', 'bd7f422826a27176e12f0167de148129.pdf', 33),
(57, 'Japhet', '2024-03-15', '2024-03-15 09:52:54', 25000, 'Malipo yote', 'Full', '1e8731e3b55dda184f56aca2f8a75c57.pdf', 35),
(58, 'Japhet', '2024-03-16', '2024-03-16 18:01:27', 150000, 'awamu ya kwanza', 'Full', '189e43df52f80ba45b78fe2d22a23df3.pdf', 52),
(59, 'Japhet', '2024-03-16', '2024-03-16 18:02:18', 5000, 'Office conter book supply  ', 'Full', 'b43903bd926330695c3216be23eb571b.pdf', 51),
(60, 'Japhet', '2024-03-16', '2024-03-16 18:02:53', 120000, 'Medical supply ', 'Full', '8545f4055befab93e831699f85498a1d.pdf', 44),
(61, 'Japhet', '2024-03-16', '2024-03-16 18:03:30', 30000, 'Extension cable suppl', 'Full', '16b3c7ee69a267d5f76e9d4f71df8cd2.pdf', 50),
(62, 'Japhet', '2024-03-17', '2024-03-17 16:15:57', 8000, 'Power cable supply one.', 'Full', '7f250bbc80108b6c4289349561959fd5.pdf', 48),
(67, 'Japhet', '2024-03-18', '2024-03-18 12:51:34', 12000, 'Malipo ya ream', 'Full', '344944acb106221d12d954f6c96f2dcb.pdf', 45),
(69, 'Japhet', '2024-03-18', '2024-03-18 19:06:57', 120000, 'computer maitenance ', 'Full', 'c487eb44da09c923b0ecb0084f8ba9d2.pdf', 57),
(70, 'Mr Yusuphu', '2024-03-18', '2024-03-18 19:08:42', 10000, 'Power cable ', 'Full', '90076c44043e14bdbc8036443656379a.pdf', 56),
(71, 'Japhet', '2024-03-18', '2024-03-18 23:10:05', 135000, '100 PATCH CODE ', 'Full', 'bf630a90ab4d7f23a93732ccb0b324b3.pdf', 58),
(72, 'Japhet', '2024-03-16', '2024-03-18 23:10:48', 260000, 'Medical supplier bbbb', 'Full', '9b43d269c07738c0a3186abd08b39d3e.pdf', 55),
(74, 'Japhet', '2024-03-19', '2024-03-19 10:16:52', 25500, 'Gharama za stationery ', 'Partial', '4d650357a52a18deef4a57349143a171.pdf', 59),
(75, 'Japhet', '2024-03-19', '2024-03-19 17:27:15', 55000, 'Supply wireless mouse and wired keyboard ', 'Full', '89614eac3e3ea29ed4a25e79298119a9.pdf', 66),
(76, 'Japhet', '2024-03-19', '2024-03-19 17:29:53', 2000, 'Gharama za stationery', 'Full', '71ce62471bda8d30d4375048cc3e0a42.pdf', 59),
(77, 'Mr. Emmanuel', '2024-03-19', '2024-03-19 17:30:33', 35000, 'Power supply ', 'Full', 'd5a0d691e5bd554703075ff8d4e8225c.pdf', 62),
(78, 'Japhet', '2024-03-19', '2024-03-19 17:31:33', 100000, 'Power supply ', 'Partial', 'dd88b826f46dba5ba50226a723c0a14f.pdf', 65),
(79, 'Mr Yusuphu', '2024-03-19', '2024-03-19 17:57:20', 40000, 'Supply pen box. ', 'Partial', '5bf45164af0f0be8c0e98d8cf9bef1b2.pdf', 65),
(80, 'Japhet', '2024-03-19', '2024-03-19 20:31:08', 20000, 'Supply pen box. ', 'Partial', '6cf2b129e358dcf10932dd515ec09da7.pdf', 65),
(81, 'Japhet', '2024-03-19', '2024-03-19 20:31:51', 10000, 'supply box 3', 'Partial', '9028e6a772706f79d37b7e373138c527.pdf', 65),
(82, 'Japhet', '2024-03-20', '2024-03-20 10:25:17', 10000, 'sdfdsfdsfdsf', 'Full', 'a57c16a92d42c57e7a26bcf0365ae515.pdf', 65),
(84, 'Japhet', '2024-03-21', '2024-03-21 11:06:39', 8000, 'UTP Cable supply payment', 'Full', '285d0f15d7a4b8034e0472affdd59cd8.pdf', 68),
(85, 'Japhet', '2024-03-21', '2024-03-21 13:11:55', 230000, 'Malipo ya office stationeries', 'Partial', 'cbd02c2b53d0cc1b585e89a632495d84.pdf', 38),
(86, 'Japhet', '2024-03-21', '2024-03-21 15:51:02', 270000, 'Malipo yote', 'Full', '3cb4da43068663a0f6734405b51b4ca7.pdf', 67),
(99, 'Mr Yusuphu', '2024-03-22', '2024-03-22 10:35:55', 100000, 'Malipo ya pili', 'Full', '5d04441e97a97c194d6bb1cbdb9aaab7.pdf', 38),
(102, 'Japhet', '2024-03-22', '2024-03-22 16:23:07', 3000, 'Malipo ya kwanza', 'Partial', '916cbcd0c54d093e48a2b9766ce45454.pdf', 73),
(103, 'Japhet', '2024-03-22', '2024-03-22 16:32:45', 1000, 'Malipo ya awamu ya pili', 'Partial', '28f08a72d3085037b4201d85c9b2ccdc.pdf', 73),
(104, 'Mr Godwin', '2024-03-22', '2024-03-22 16:34:20', 1000, 'Malipo ya awamu ya tatu', 'Full', 'cf0dd5e79735c2a2902002285968c9ee.pdf', 73),
(105, 'Mr Yusuphu', '2024-03-23', '2024-03-23 21:25:34', 25000, 'Awamu ya kwanza', 'Partial', '67f8fb690199e287396406fbb5568878.pdf', 78),
(106, 'Japhet', '2024-03-25', '2024-03-25 13:14:15', 5000, 'Malipo ya keyboard', 'Full', '1ff8af7547d97804ffd121afb2830ed8.pdf', 78),
(107, 'Japhet', '2024-03-25', '2024-03-25 17:14:12', 100000, 'Malipo 1', 'Partial', '6a4ae17a6c0f95d2ab7f3c2b8b1e7596.pdf', 80),
(108, 'Japhet', '2024-03-25', '2024-03-25 17:19:29', 1000000, 'Malipo 2', 'Partial', '59533b8e732c492e2fe059915472776d.pdf', 80),
(109, 'Japhet', '2024-03-25', '2024-03-25 17:20:11', 300000, 'Malipo 3', 'Partial', 'efe89717a2858b1a0babce22914f0788.pdf', 80),
(111, 'Japhet', '2024-03-25', '2024-03-25 17:46:28', 10000, 'Malipo ya kwanza', 'Partial', '7a30a77e84b41f915c9bc2c3f6a29f7a.pdf', 77),
(112, 'Japhet', '2024-03-25', '2024-03-25 22:12:14', 5000, 'Final pay', 'Full', '25ab14d68167050c5ccd209022e13aef.pdf', 77),
(113, 'Mr Japhet', '2024-03-26', '2024-03-26 13:42:21', 100000, 'Malipo mwishoni', 'Partial', 'a03bb7ac0eb780232dca5470201093a1.pdf', 80),
(115, 'Japhet', '2024-03-26', '2024-03-26 14:36:37', 100000, 'Malipo kwanza', 'Partial', '3a07f747bf7bb4f15921bc0b1edd4e6a.pdf', 76),
(118, 'Japhet', '2024-03-26', '2024-03-26 14:47:10', 100000, 'Malipo3', 'Full', 'c535d35c6b514aab766ac57a93040160.pdf', 76),
(122, 'Mr Yusuphu', '2024-03-26', '2024-03-26 17:11:28', 70000, 'Malipo mengine', 'Partial', '9d4107c74816b61200ae3ff5a71f73d0.pdf', 75),
(123, 'Mr Japhet', '2024-03-26', '2024-03-26 17:13:09', 25000, 'Malipo ya tatu', 'Partial', '45eec1eeecff1b123cdbaa2cd2ca5ca4.pdf', 75),
(124, 'Japhet', '2024-03-26', '2024-03-26 17:27:56', 5000, 'malipo ya majaribio', 'Partial', 'aafdb925d3edb0fedb49a01df7596aff.pdf', 75),
(125, 'Japhet', '2024-03-26', '2024-03-26 17:29:39', 20000, 'Malipo ya mwisho.', 'Full', 'b13f2804fbe8f62950214b64887d51bd.pdf', 75),
(127, 'Mr Japhet', '2024-03-26', '2024-03-26 18:24:15', 50000, 'Majaribio', 'Partial', '24481f61cebf3400223a14c0aea3cd61.pdf', 80),
(128, 'Mr Japhet', '2024-03-26', '2024-03-26 18:53:48', 5000, 'Maelezo', 'Partial', 'a05b8a136518e11b182109ec013758e2.pdf', 80),
(129, 'Mr Japhet', '2024-03-27', '2024-03-27 11:50:37', 50000, 'Malipo ya awamu ya kwanza  kwa gharama za kusupply dawa.', 'Partial', 'af5883baa3b76e2ba499c8c3ac9f6a63.pdf', 83),
(130, 'Japhet', '2024-04-06', '2024-04-06 13:18:26', 300000, 'Malipo ya awamu ya kwanza', 'Partial', '3a7221df21ea742040245817b613cc99.pdf', 85),
(131, 'Mr Japhet', '2024-04-08', '2024-04-08 11:00:34', 5000, 'Malipo ya awamu ya kwanza', 'Partial', 'c768bf912f8e1533a6ea4a62ea72e571.pdf', 86),
(132, 'Yusuph', '2024-04-09', '2024-04-09 10:55:44', 700000, 'Malipo ya awamu ya pili', 'Partial', 'cd83a2d000c980c8604152a9050fa548.pdf', 83),
(133, 'Japhet', '2024-04-09', '2024-04-09 10:58:59', 200000, 'Malipo mengine', 'Partial', 'ef5c32e3392fbc4af35627e5fb5f1bdf.pdf', 85),
(134, 'Mr. Emmanuel', '2024-04-09', '2024-04-09 11:01:59', 8000000, 'Malipo tu', 'Partial', '1433fe8562380015a30734a68c93df48.pdf', 84),
(135, 'Japhet', '2024-04-09', '2024-04-09 11:02:46', 200000, 'Malipo tu', 'Partial', '516d2e0b3bbbd963f63d663c1bd677d9.pdf', 84),
(136, 'Mr Godwin', '2024-04-09', '2024-04-09 11:03:37', 2000000, 'Malipo mengine', 'Partial', 'e6faedd9cff75f4def599608a13ff09e.pdf', 84),
(137, 'Yusuph', '2024-04-22', '2024-04-22 15:55:03', 30000, 'Malipo ya muda mrefu', 'Full', '901204e9c2a51ba2d62231b90fa7255a.pdf', 82),
(138, 'Japhet', '2024-04-22', '2024-04-22 19:45:51', 500000, 'Malipo', 'Partial', '02991096a8f2549b1ff99d2d1242fe33.pdf', 87);

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy`
--

CREATE TABLE `pharmacy` (
  `pharmacy_id` int(11) NOT NULL,
  `pharmacy_name` varchar(255) NOT NULL,
  `pharmacy_reg` varchar(255) NOT NULL,
  `pharmacy_phone` varchar(255) NOT NULL,
  `pharmacy_email` varchar(255) NOT NULL,
  `pharmacy_address` varchar(255) NOT NULL,
  `pharmacy_description` varchar(500) NOT NULL,
  `notification_receiver` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pharmacy`
--

INSERT INTO `pharmacy` (`pharmacy_id`, `pharmacy_name`, `pharmacy_reg`, `pharmacy_phone`, `pharmacy_email`, `pharmacy_address`, `pharmacy_description`, `notification_receiver`) VALUES
(3, 'Medlife Pharmacy', '12345678', '0621462229', 'medlifepharmacymorogoro1@gmail.com', 'Soko kuu chifu kingalu, Morogoro', 'Duka la dawa jumla na rekareja Morogoro', 'williamtangwa95@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `reminder`
--

CREATE TABLE `reminder` (
  `paysent_id` int(11) NOT NULL,
  `paysent_name` varchar(255) NOT NULL,
  `paysent_desc` varchar(255) NOT NULL,
  `dept_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `reset`
--

CREATE TABLE `reset` (
  `reset_id` int(11) NOT NULL,
  `pin` int(11) NOT NULL,
  `generated_time` datetime NOT NULL,
  `expired_time` datetime NOT NULL,
  `ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reset`
--

INSERT INTO `reset` (`reset_id`, `pin`, `generated_time`, `expired_time`, `ID`) VALUES
(1, 149151, '2024-04-18 16:31:45', '2024-04-18 17:01:45', 11),
(2, 147387, '2024-04-18 16:43:30', '2024-04-18 17:13:30', 11),
(3, 273529, '2024-04-18 17:32:52', '2024-04-18 18:02:52', 11),
(4, 238939, '2024-04-18 17:46:05', '2024-04-18 18:16:05', 11),
(5, 756640, '2024-04-18 17:48:21', '2024-04-18 18:18:21', 11),
(6, 561117, '2024-04-18 17:53:36', '2024-04-18 18:23:36', 11),
(7, 700319, '2024-04-18 17:55:35', '2024-04-18 18:25:35', 11),
(8, 985872, '2024-04-18 17:57:10', '2024-04-18 18:27:10', 11),
(9, 127842, '2024-04-18 17:58:43', '2024-04-18 18:28:43', 11),
(10, 623714, '2024-04-18 18:15:52', '2024-04-18 18:45:52', 11),
(11, 925201, '2024-04-18 18:30:22', '2024-04-18 19:00:22', 11),
(12, 873537, '2024-04-18 18:35:08', '2024-04-18 19:05:08', 11),
(13, 191665, '2024-04-19 08:22:45', '2024-04-19 08:52:45', 11);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `supplier_company` varchar(255) NOT NULL,
  `supplier_companydesc` varchar(550) NOT NULL,
  `supplier_address` varchar(255) NOT NULL,
  `supplier_account` varchar(255) NOT NULL,
  `supplier_phone` varchar(255) NOT NULL,
  `supplier_email` varchar(255) NOT NULL,
  `supplier_tin` varchar(255) NOT NULL,
  `supplier_status` enum('Active','Not Active') NOT NULL,
  `supplier_regdate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`supplier_id`, `supplier_name`, `supplier_company`, `supplier_companydesc`, `supplier_address`, `supplier_account`, `supplier_phone`, `supplier_email`, `supplier_tin`, `supplier_status`, `supplier_regdate`) VALUES
(6, 'Mr Baraka', 'B4B Pharmacy', 'Medical supplier', 'Soko kuu Chifu kingalu, Morogoro.', 'CRDB A/C 10020098812', '0621500500', 'b4b@gmail.com', '123-222-678', 'Active', '2024-03-11 09:44:37'),
(7, 'Alex', 'SkyLink Solutions', 'System development, website development, Camera installations, Electrical fencing installations.', 'A115, SKYLINK SOLUTIONS, SOKO KUU CHIFU KINGALU.', 'NMB A/C 23210004915 ', '0762 725 725', 'skylinksolutions100@gmail.com', '123-114-110', 'Active', '2024-03-11 10:38:44'),
(8, 'Dorice GG', 'GG Supplier', 'Stationeries supplier', 'Morogoro chamwinoi', 'NMB A/C 232100049199', '0621500599', 'ggsupplier@gmail.com', '129-196-177', 'Not Active', '2024-03-13 19:18:18'),
(9, 'Mr Hakim', 'Global Pharmacy', 'Medical supplier', 'Morogoro, office za tigo zamani', 'KCB A/C 23210004760 ', '0780500501', 'globalpharmacy@gmail.com', '127-111-998', 'Active', '2024-03-14 11:23:02'),
(10, 'Grace', 'Grace Product', 'Suppliers of zoazoa products in tanzania', 'Masika Morogoro Tanzania', 'NMB A/C 18210004915 ', '0788500500', 'graceproducttz@hotmail.com', '180-123-119', 'Not Active', '2024-03-15 18:16:56'),
(13, 'William Tangwa', 'Godpeace Technology', 'ICT Company', 'Chamwino Morogoro', 'NMB A/C 23210004966', '0621462229', 'williamtangwa95@gmail.com', '12345678', 'Active', '2024-03-22 10:55:54'),
(14, 'Amor', 'Security point', 'CCTV supplier', 'Dar', 'CRDB A/C 10020098812', '0621500500', 'securitypoint@gmail.com', '123-123-123', 'Active', '2024-04-18 11:31:16');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `ID` int(10) NOT NULL,
  `FullName` varchar(150) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` varchar(25) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('director','supervisor') NOT NULL,
  `position` varchar(255) NOT NULL,
  `status` enum('Active','Not Active') NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`ID`, `FullName`, `Email`, `MobileNumber`, `Password`, `RegDate`, `role`, `position`, `status`, `profile`) VALUES
(11, 'William Tangwa', 'williamtangwa95@gmail.com', '0621462229', '85989fcb23d0ea98fd07d4caef8f95fc', '2024-03-01 09:10:23', 'director', 'Director', 'Active', '1a5771e5bece70fb9f8626a54ab52b99.jpeg'),
(15, 'Alex Kasele', 'kaselebration368@gmail.com', '0718917408', '804e6f162f76faadfdbe183d2616b8b5', '2024-03-07 20:51:12', 'director', 'Junior director', 'Active', '1f0df04c7929c89e3d0eedff71cdba86.png'),
(18, 'Amina Baleke', 'aminabaleke7@gmail.com', '0712800700', '2b08210d17735f8d070456f41cb344de', '2024-03-21 13:46:02', 'supervisor', 'Seller', 'Active', 'NULL'),
(19, 'Grace Juma', 'grace@gmail.com', '0627820275', 'dcc9d8d5b4a7da80fbe9ba694a1c2eef', '2024-03-22 19:25:33', 'supervisor', 'Seller', 'Active', '1015465e0ec5682d70b729ba1df82c77.jpeg'),
(20, 'Rashid Baruti', 'rashidbaruti@gmail.com', '0689100200', '827ccb0eea8a706c4c34a16891f84e7b', '2024-04-18 11:13:26', 'supervisor', 'Seller', 'Not Active', '548521252fce71c6f9c13b23175d851d.png'),
(21, 'Lilian Mwandibwa', 'lilianmwandi7@gmail.com', '0678100100', '827ccb0eea8a706c4c34a16891f84e7b', '2024-04-22 11:49:31', 'director', 'Manager', 'Active', '452998ef6e4e9e246ef504a1fd9cbaee.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dept`
--
ALTER TABLE `dept`
  ADD PRIMARY KEY (`dept_id`),
  ADD KEY `user_id` (`ID`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `pay`
--
ALTER TABLE `pay`
  ADD PRIMARY KEY (`pay_id`),
  ADD KEY `dept_id` (`dept_id`);

--
-- Indexes for table `pharmacy`
--
ALTER TABLE `pharmacy`
  ADD PRIMARY KEY (`pharmacy_id`);

--
-- Indexes for table `reminder`
--
ALTER TABLE `reminder`
  ADD PRIMARY KEY (`paysent_id`);

--
-- Indexes for table `reset`
--
ALTER TABLE `reset`
  ADD PRIMARY KEY (`reset_id`),
  ADD KEY `ID` (`ID`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dept`
--
ALTER TABLE `dept`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `pay`
--
ALTER TABLE `pay`
  MODIFY `pay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `pharmacy`
--
ALTER TABLE `pharmacy`
  MODIFY `pharmacy_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reminder`
--
ALTER TABLE `reminder`
  MODIFY `paysent_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reset`
--
ALTER TABLE `reset`
  MODIFY `reset_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dept`
--
ALTER TABLE `dept`
  ADD CONSTRAINT `dept_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`);

--
-- Constraints for table `pay`
--
ALTER TABLE `pay`
  ADD CONSTRAINT `pay_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `dept` (`dept_id`);

--
-- Constraints for table `reset`
--
ALTER TABLE `reset`
  ADD CONSTRAINT `reset_ibfk_1` FOREIGN KEY (`ID`) REFERENCES `tbluser` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
