-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 05:53 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `temples`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'chan', 'chan@gmail.com', '$2y$10$8FKALHkukI7jwA3pDjjw2eoEi8EdatrHVzmxp3iumg8CfQYXtzbz2', '2025-05-25 09:23:52', '2025-05-25 09:23:52');

-- --------------------------------------------------------

--
-- Table structure for table `temples`
--

CREATE TABLE `temples` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `village` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `map_embed` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `temples`
--

INSERT INTO `temples` (`id`, `name`, `village`, `district`, `province`, `phone`, `description`, `image`, `map_embed`, `created_at`, `updated_at`) VALUES
(16, 'ວັດໂນນສະຫງ່າ', 'ໂນນສະຫງ່າ', 'ໄຊເສດຖາ', 'ນະຄອນຫລວງວຽງຈັນ', '020 9642 4789', ' ສ້າງຂື້ນໃນປີ1925ໂດຍການນຳພາຂອງພຣະອາຈານສະຫລອງ', '1749984076_95703644_245051500170318_6058685845051801600_n.jpg', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4007.1905099616984!2d102.6548239108939!3d17.99150758504982!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3124679a1fe75341%3A0x93a07f3f73952e9b!2sWat%20Nonsangar!5e1!3m2!1sth!2sla!4v1749979734786!5m2!1sth!2sla\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2025-06-15 09:59:24', '2025-06-15 11:51:48'),
(17, 'ວັດໂພນປ່າເປົ້າ', 'ໂພນປ່າເປົ້າ', 'ສີສັດຕະນາກ', 'ນະຄອນຫລວງວຽງຈັນ', '020 7622 7418', 'ສ້າງເມື່ອປີ ພສ 2525 ໂດຍການນຳພາສ້າງຂອງພຣະອາຈານໂຈມ ອິດທິທັມໂມ ', '1749982475_2c39338d-5765-48e5-9129-0ebd6b937fcb.jpg', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3795.7039972737925!2d102.63546886089316!3d17.945954836403004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3124663c05bd2aaf%3A0x3d7f32a009c32e75!2sWJWQ%2B864%20Phonpapao%20Temple%2C%20Vientiane!5e0!3m2!1sth!2sla!4v1749982006630!5m2!1sth!2sla\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2025-06-15 10:14:35', '2025-06-15 11:51:26'),
(18, 'ວັດສະພັງຫມໍ້', 'ສະພັງຫມໍ້', 'ໄຊເສດຖາ', 'ນະຄອນຫລວງວຽງຈັນ', '020 789 20 999', 'ສ້າງຂື້ນໃນປີ ພສ 2546 ໂດຍການນຳພາສ້າງໂດຍ ພຣະອາຈານບຸນຊູ ພຸດທະທັມໂມ 1623', '1749982811_490133044_1323602095945582_7487586764212836440_n.jpg', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3795.3306521299455!2d102.63267066089351!3d17.963347135886686!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x312467ee9895655d%3A0xf1eb8bcbf2de20df!2z4Lqn4Lqx4LqUIOC6quC6sOC6nuC6seC6h-C7neC7jeC7iSDgu4Tguorguo3gurDguqPgurLguqEuIOC7gOC6oeC6t-C6reC6hyDgu4Tguorgu4DguqrgupTgupbgurI!5e0!3m2!1sth!2sla!4v1749983567472!5m2!1sth!2sla\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2025-06-15 10:20:11', '2025-06-24 05:48:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `temples`
--
ALTER TABLE `temples`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `temples`
--
ALTER TABLE `temples`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
