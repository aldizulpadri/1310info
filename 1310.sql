-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 10:46 AM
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
-- Database: `1310`
--

-- --------------------------------------------------------

--
-- Table structure for table `agenda`
--

CREATE TABLE `agenda` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `jam` time DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agenda`
--

INSERT INTO `agenda` (`id`, `title`, `description`, `event_date`, `jam`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Open House 2025', 'Acara tahunan open house untuk masyarakat', '2025-11-20', '11:36:20', 'Gedung Utama', '2025-11-19 20:18:16', '2025-11-20 10:36:43'),
(2, 'Pelatihan Karyawan', 'Pelatihan pengembangan skill karyawan', '2025-11-30', '19:44:34', 'Ruang Training', '2025-11-19 20:18:16', '2025-11-20 10:44:43'),
(3, 'Company Gathering', 'Acara silaturahmi seluruh karyawan', '2025-12-20', NULL, 'Hotel Grand Ballroom', '2025-11-19 20:18:16', NULL),
(4, 'Rapat Kita', '                         merapat                                           ', '2025-11-21', '00:00:00', 'Aula', '2025-11-20 10:50:52', NULL),
(5, 'Kunjungan DPR RI', '                                ya                                    ', '2025-11-21', '00:00:00', 'Aula', '2025-11-20 11:00:43', NULL),
(6, 'Kunjungan DPR RI', '                                ya                                    ', '2025-11-21', '00:00:00', 'Aula', '2025-11-20 11:00:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `antrian`
--

CREATE TABLE `antrian` (
  `id` int(11) NOT NULL,
  `nomor_antrian` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `status` enum('waiting','processing','completed') DEFAULT 'waiting',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `antrian`
--

INSERT INTO `antrian` (`id`, `nomor_antrian`, `name`, `purpose`, `status`, `created_at`, `updated_at`) VALUES
(2, 'A002', 'anton', 'khusus', 'completed', '2025-06-04 00:31:56', '2025-07-03 09:03:07'),
(3, 'A003', 'hendra', 'prioritas', 'completed', '2025-06-04 07:57:28', '2025-07-03 09:03:07'),
(4, 'A004', 'mirna', 'umum', 'completed', '2025-06-04 08:50:56', '2025-07-03 09:03:07'),
(5, 'A005', 'wahyu', 'prioritas', 'completed', '2025-06-04 10:51:57', '2025-07-03 09:03:08'),
(6, 'A006', 'andre', 'Permintaan Data', 'completed', '2025-06-05 15:15:44', '2025-06-05 15:17:03'),
(7, 'A007', 'aldi zulpadri', 'Konsultasi', 'completed', '2025-07-03 08:26:54', '2025-07-03 09:03:08'),
(8, 'A008', 'maya', 'Konsultasi', 'completed', '2025-07-03 08:38:10', '2025-07-03 09:03:08'),
(9, 'A009', 'budian', 'Konsultasi', 'completed', '2025-07-03 08:53:06', '2025-07-04 14:58:48'),
(10, 'A010', 'julian', 'khusus', 'completed', '2025-07-03 09:04:34', '2025-07-04 15:00:35'),
(11, 'A011', 'rena', 'Konsultasi', 'completed', '2025-07-08 08:24:25', '2025-10-30 15:25:09'),
(18, 'A013', 'budi', 'Konsultasi', 'completed', '2025-07-10 16:34:56', '2025-07-10 16:35:27'),
(20, 'A014', 'wahyu', 'Konsultasi', 'completed', '2025-10-30 13:56:59', '2025-10-31 09:48:18'),
(24, 'A018', 'adekdoang', 'Permintaan Data', 'completed', '2025-10-30 15:24:45', '2025-10-30 15:25:18'),
(0, 'A019', 'aldi zulpadri', 'Permintaan Data', 'completed', '2025-11-19 21:39:54', '2025-11-19 21:41:37');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image_path`, `description`, `created_at`, `updated_at`) VALUES
(4, 'Maklumat Pelayanan', 'assets/images/gallery/1763559842_img10.jpeg', 'xx', '2025-11-19 20:44:02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `value` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'featured_image_1', '1', '2025-11-19 20:18:16', '2025-11-19 20:37:52'),
(2, 'featured_image_2', '2', '2025-11-19 20:18:16', '2025-11-19 20:37:52'),
(3, 'featured_image_3', '3', '2025-11-19 20:18:16', '2025-11-19 20:37:52');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `url` varchar(500) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `url`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Company Profile', 'https://www.youtube.com/embed/sample1', 'Video profil perusahaan kami', '2025-11-19 20:18:16', NULL),
(2, 'Proses Produksi', 'https://www.youtube.com/embed/sample2', 'Proses produksi di pabrik kami', '2025-11-19 20:18:16', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
