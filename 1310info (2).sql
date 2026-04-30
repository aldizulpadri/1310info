-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 10:24 AM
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
-- Database: `1310info`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `status` varchar(20) DEFAULT 'Hadir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `nip`, `nama`, `jabatan`, `tanggal`, `jam_masuk`, `status`, `created_at`) VALUES
(1, '198001012010011001', 'Aldi Zulpadri', 'Pranata Komputer', '2026-04-30', '09:36:08', 'Hadir', '2026-04-30 07:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','super_admin') DEFAULT 'admin',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `email`, `full_name`, `role`, `is_active`, `last_login`, `last_ip`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@demo.go.id', 'Super Administrator', 'super_admin', 1, NULL, NULL, '2026-04-26 14:38:56', '2026-04-26 14:48:20'),
(2, 'operator', '$2y$10$vCRM2Ve9vIVRMcAY1FspY.l4ZO8hme869fllLwpVTAyazzqPjHA4m', 'operator@demo.go.id', 'Operator', 'admin', 1, NULL, NULL, '2026-04-26 14:38:57', '2026-04-30 11:20:21');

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
(1, 'Open House 2025', 'Acara tahunan open house untuk masyarakat', '2026-04-30', '11:36:20', 'Gedung Utama', '2025-11-19 20:18:16', '2026-04-30 09:56:56'),
(2, 'Pelatihan Karyawan', 'Pelatihan pengembangan skill karyawan', '2026-04-29', '19:44:34', 'Ruang Training', '2025-11-19 20:18:16', '2026-04-29 11:39:18'),
(3, 'Company Gathering', 'Acara silaturahmi seluruh karyawan', '2025-12-20', NULL, 'Hotel Grand Ballroom', '2025-11-19 20:18:16', NULL),
(4, 'Rapat Kita', '                         merapat                                           ', '2025-11-21', '00:00:00', 'Aula', '2025-11-20 10:50:52', NULL),
(5, 'Kunjungan DPR RI kesini', 'ya', '2025-11-21', '00:00:00', 'Aula', '2025-11-20 11:00:43', '2026-04-21 10:02:25'),
(7, 'meeting room office 365', 'daring daringgg', '2026-04-29', '10:19:00', 'anywhere', '2026-04-20 09:20:08', '2026-04-29 11:39:29'),
(11, 'Sosialisasi BPS', 'Sosialisasi program BPS kepada masyarakat', '2026-04-21', '15:00:00', 'Aula BPS', '2026-04-21 10:00:41', NULL);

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

-- --------------------------------------------------------

--
-- Table structure for table `buku_tamu`
--

CREATE TABLE `buku_tamu` (
  `id` int(11) NOT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `asal_instansi` varchar(150) DEFAULT NULL,
  `tujuan_kunjungan` varchar(200) DEFAULT NULL,
  `nomor_telp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku_tamu`
--

INSERT INTO `buku_tamu` (`id`, `email_address`, `nama`, `alamat`, `pekerjaan`, `asal_instansi`, `tujuan_kunjungan`, `nomor_telp`, `created_at`) VALUES
(3, 'aldizulpadri@gmail.com', 'ALDI ZULPADRI', 'koto tinggi', 'asn', 'bps solok selatan', 'Koordinasi', '082384958627', '2026-04-29 02:38:53'),
(4, 'aldizulpadri@gmail.com', 'ALDI ZULPADRI', 'koto tinggi', 'asn', 'bps solok selatan', 'Pengaduan', '082384958627', '2026-04-29 02:58:11'),
(5, 'aldizulpadri@gmail.com', 'ALDI ZULPADRI', 'koto tinggi', 'asn', 'bps solok selatan', 'Permohonan Data', '082384958627', '2026-04-29 03:10:29'),
(6, 'ersaamoza@bps.go.id', 'Ersa Amoza Sita', 'Koto Tinggi Padang Aro', 'PNS', 'BPS Kabupaten Solok Selatan', 'Konsultasi Data', '089636084357', '2026-04-29 09:24:10'),
(7, 'ersaamoza@bps.go.id', 'Ersa Amoza Sita', 'Koto Tinggi Padang Aro', 'PNS', 'BPS Kabupaten Solok Selatan', 'Permohonan Data', '089636084357', '2026-04-29 09:24:23'),
(8, 'aldizulpadri@gmail.com', 'ALDI ZULPADRI', 'koto tinggi', 'asn', 'bps solok selatan', 'Konsultasi Data', '082384958627', '2026-04-30 06:52:50');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `qr_code` varchar(100) NOT NULL,
  `nomor_antrian` varchar(50) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `visitor_phone` varchar(20) DEFAULT NULL,
  `feedback_type` enum('senang','biasa','sedih') NOT NULL,
  `feedback_text` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `qr_code`, `nomor_antrian`, `visitor_name`, `visitor_phone`, `feedback_type`, `feedback_text`, `created_at`) VALUES
(3, 'TEST123456', '20240427-001', 'Test User', '08123456789', 'senang', '', '2026-04-27 10:27:06'),
(4, '20260426-069', '20260426-069', 'papainfo', '08123456789', 'senang', 'oke', '2026-04-27 11:43:56'),
(5, '20260427-070', '20260427-070', 'aldi', '6282384958627', 'senang', 'wow', '2026-04-27 15:40:02');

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
(6, 'jenis layanan', 'uploads/gallery/1776656889_69e5a1f9811ad.png', 'q', '2026-04-20 10:48:09', NULL),
(7, 'hasil skd', 'uploads/gallery/1776656949_69e5a235d7b3a.png', 'q', '2026-04-20 10:49:09', NULL),
(8, 'maklumat pelayanan', 'uploads/gallery/1776656988_69e5a25c878c4.png', 'q', '2026-04-20 10:49:48', NULL),
(9, 'perpustakaan', 'uploads/gallery/1776670043_69e5d55b88162.png', 'standar pelayanan', '2026-04-20 14:27:23', NULL),
(11, 'Layanan Pengaduan', 'uploads/gallery/1776763798_69e74396e67df.jpeg', '.', '2026-04-21 16:29:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pst_absensi`
--

CREATE TABLE `pst_absensi` (
  `id` int(11) NOT NULL,
  `petugas_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_keluar` time DEFAULT NULL,
  `status` enum('hadir','izin','sakit','alpha') DEFAULT 'hadir',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pst_dokumentasi`
--

CREATE TABLE `pst_dokumentasi` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `petugas_id` int(11) NOT NULL,
  `jenis` enum('foto','video') DEFAULT 'foto',
  `file_path` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pst_laporan_harian`
--

CREATE TABLE `pst_laporan_harian` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `petugas_id` int(11) NOT NULL,
  `jumlah_pelayanan` int(11) DEFAULT 0,
  `jumlah_keluhan` int(11) DEFAULT 0,
  `jumlah_selesai` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pst_petugas`
--

CREATE TABLE `pst_petugas` (
  `id` int(11) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pst_petugas`
--

INSERT INTO `pst_petugas` (`id`, `nip`, `nama`, `jabatan`, `foto`, `qr_code`, `created_at`) VALUES
(1, '198001012010011001', 'Aldi Zulpadri', 'Pranata Komputer', 'assets/images/petugas.jpeg', 'assets/qrcodes/198001012010011001.png', '2026-04-30 03:15:02'),
(2, '198502152010012002', 'Dina Fitriani, S.Kom', 'Petugas Layanan', 'assets/images/petugas2.jpg', 'assets/qrcodes/198502152010012002.png', '2026-04-30 03:15:02'),
(3, '199003202015031003', 'Budi Santoso, A.Md', 'Petugas Teknis', 'assets/images/petugas3.jpg', 'assets/qrcodes/199003202015031003.png', '2026-04-30 03:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `qr_codes`
--

CREATE TABLE `qr_codes` (
  `id` int(11) NOT NULL,
  `qr_code` varchar(100) NOT NULL,
  `nomor_antrian` varchar(50) NOT NULL,
  `visitor_name` varchar(100) NOT NULL,
  `visitor_phone` varchar(20) DEFAULT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qr_codes`
--

INSERT INTO `qr_codes` (`id`, `qr_code`, `nomor_antrian`, `visitor_name`, `visitor_phone`, `is_used`, `used_at`, `created_at`) VALUES
(1, 'TEST123456', '20240427-001', 'Test User', '08123456789', 1, '2026-04-27 10:27:06', '2026-04-27 10:22:54'),
(3, 'coba123', '20240427-001', 'ujicobauser', '08123456789', 0, NULL, '2026-04-27 10:31:01'),
(4, '20260426-069', '20260426-069', 'papainfo', '08123456789', 0, NULL, '2026-04-27 11:06:56'),
(8, '20260427-070', '20260427-070', 'aldi', '6282384958627', 0, NULL, '2026-04-27 11:08:49'),
(9, '20260429-073', '20260429-073', 'Ersa Amoza Sita', '6289636084357', 0, NULL, '2026-04-29 16:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `qr_sent`
--

CREATE TABLE `qr_sent` (
  `id` int(11) NOT NULL,
  `nomor_antrian` varchar(50) NOT NULL,
  `visitor_name` varchar(200) DEFAULT NULL,
  `visitor_phone` varchar(50) NOT NULL,
  `qr_code` varchar(100) NOT NULL,
  `is_sent` tinyint(1) DEFAULT 0,
  `sent_at` datetime DEFAULT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qr_sent`
--

INSERT INTO `qr_sent` (`id`, `nomor_antrian`, `visitor_name`, `visitor_phone`, `qr_code`, `is_sent`, `sent_at`, `is_used`, `used_at`, `created_at`) VALUES
(1, 'TEST-20260426105729', 'User Test', '08123456789', 'ujicoba', 1, '2026-04-26 15:57:29', 0, NULL, '2026-04-26 15:57:29');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','textarea','url','number') DEFAULT 'text',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(2, 'site_name', 'BPS Kab Solok Selatan', 'text', '2026-04-21 14:59:22', NULL),
(4, 'csv_url', 'https://docs.google.com/spreadsheets/d/1GcQ86DlHvypcLFWnKg9kRQWwROZBfUW-hGWB9RBSaM4/export?format=csv', 'text', '2026-04-21 14:59:22', NULL),
(5, 'logo', 'assets/images/bps.png', 'text', '2026-04-21 14:59:22', NULL),
(6, 'favicon', 'assets/images/bps.png', 'text', '2026-04-21 14:59:22', NULL),
(7, 'footer_text', 'c 2026 BPS Kab Solok Selatan. All rights reserved.', 'text', '2026-04-21 14:59:22', '2026-04-27 10:06:52'),
(12, 'base_url', 'http://10.113.10.61/1310info', 'text', '2026-04-27 09:59:06', '2026-04-27 10:05:19'),
(13, 'satker', 'BPS Kab Solok Selatan', 'text', '2026-04-27 09:59:06', '2026-04-27 10:06:36');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `platform` enum('youtube','instagram','facebook','tiktok','twitter','vimeo','other') DEFAULT 'youtube',
  `video_url` varchar(500) NOT NULL,
  `embed_code` text DEFAULT NULL,
  `embed_url` varchar(500) DEFAULT NULL,
  `thumbnail_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `platform`, `video_url`, `embed_code`, `embed_url`, `thumbnail_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(2, 'Layanan Disabilitas', 'Layanan Disabilitas BPS Provinsi Sumatera Barat', 'youtube', 'https://www.youtube.com/watch?v=8MVPco3T4YM', '<iframe width=\"100%\" height=\"400px\" \n                        src=\"https://www.youtube.com/embed/8MVPco3T4YM?autoplay=1&mute=1&loop=1&playlist=8MVPco3T4YM&controls=1\" \n                        frameborder=\"0\" \n                        allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" \n                        allowfullscreen></iframe>', 'https://www.youtube.com/embed/8MVPco3T4YM', NULL, 1, 0, '2026-04-20 16:14:27', '2026-04-29 17:02:38'),
(3, 'DTSEN', 'DTSEN DTSEN', 'other', 'https://instagram.fkno3-1.fna.fbcdn.net/o1/v/t2/f2/m86/AQMCiNaU7DUf_o7qTvriuaEsA5eRnZaapOMZOSV3UNzv3f0xozZKlDDBAR-8frQDn3MbWZTUjn8qjkRH5Luh4OxclljJ9iGF6nU4KoU.mp4?_nc_cat=108&_nc_oc=AdoHjhz5_hWS9xbZgjsrXZJTD4HMUCOLPbc0l0NGAnpCze6xWLQbjFWHmxhc9xP9go8&_nc_sid=5e9851&_nc_ht=instagram.fkno3-1.fna.fbcdn.net&_nc_ohc=gGAcZoz9l8EQ7kNvwGT9AtI&efg=eyJ2ZW5jb2RlX3RhZyI6Inhwdl9wcm9ncmVzc2l2ZS5JTlNUQUdSQU0uQ0xJUFMuQzMuNzIwLmRhc2hfYmFzZWxpbmVfMV92MSIsInhwdl9hc3NldF9pZCI6MTgzOTIxMTc1MDMwODMzNDcsImFzc2V0X2FnZV9k', '<p class=\"text-red-500\">Video tidak dapat di-embed. Silakan gunakan link yang valid.</p>', NULL, NULL, 0, 0, '2026-04-20 16:31:21', '2026-04-27 15:31:37'),
(4, 'KBLI 2025', 'BLI 2025 udah update… tapi tenang, bukan masalah ???? Selama usaha kamu nggak berubah', 'tiktok', 'https://www.tiktok.com/@bpssolsel1310/video/7624539450617466133', '<blockquote class=\"tiktok-embed\" cite=\"https://www.tiktok.com/@bpssolsel1310/video/7624539450617466133\" \n                        data-video-id=\"7624539450617466133\" \n                        style=\"max-width: 605px;min-width: 325px;\">\n                        <section></section>\n                        </blockquote>\n                        <script async src=\"https://www.tiktok.com/embed.js\"></script>', 'https://www.tiktok.com/embed/v2/7624539450617466133', NULL, 0, 0, '2026-04-20 16:32:32', '2026-04-29 17:01:53'),
(5, 'Mencatat Indonesia', 'Official Theme Song Sensus Ekonomi 2026 (SE2026)', 'youtube', 'https://www.youtube.com/watch?v=L86LTnOeXQE&list=RDL86LTnOeXQE', '<iframe width=\"100%\" height=\"400px\" \n                        src=\"https://www.youtube.com/embed/L86LTnOeXQE?autoplay=1&mute=1&loop=1&playlist=L86LTnOeXQE&controls=1\" \n                        frameborder=\"0\" \n                        allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" \n                        allowfullscreen></iframe>', 'https://www.youtube.com/embed/L86LTnOeXQE', NULL, 0, 0, '2026-04-20 16:35:04', '2026-04-29 17:02:38'),
(6, 'rangkaian sensus ekonomi', 'cek', 'facebook', 'https://www.facebook.com/reel/34924292253882378', '<div class=\"facebook-embed-wrapper\" style=\"position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px;\">\n                            <iframe \n                                src=\"https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/reel/34924292253882378&show_text=0&mute=0&autoplay=1\"\n                                style=\"position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; overflow: hidden;\"\n                                scrolling=\"no\"\n                                frameborder=\"0\"\n                                allowfullscreen=\"true\"\n                                allow=\"autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share\">\n                            </iframe>\n                        </div>', 'https://www.facebook.com/plugins/video.php?href=https%3A%2F%2Fwww.facebook.com%2Fplugins%2Fvideo.php%3Fheight%3D476%26href%3Dhttps%253A%252F%252Fwww.facebook.com%252Freel%252F1252333840384190%252F', NULL, 0, 0, '2026-04-22 14:43:11', '2026-04-27 10:05:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_absen` (`nip`,`tanggal`),
  ADD KEY `idx_nip` (`nip`),
  ADD KEY `idx_tanggal` (`tanggal`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `antrian`
--
ALTER TABLE `antrian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_nomor` (`nomor_antrian`);

--
-- Indexes for table `buku_tamu`
--
ALTER TABLE `buku_tamu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_qr_code` (`qr_code`),
  ADD KEY `idx_nomor_antrian` (`nomor_antrian`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pst_absensi`
--
ALTER TABLE `pst_absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `petugas_id` (`petugas_id`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indexes for table `pst_dokumentasi`
--
ALTER TABLE `pst_dokumentasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `petugas_id` (`petugas_id`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indexes for table `pst_laporan_harian`
--
ALTER TABLE `pst_laporan_harian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `petugas_id` (`petugas_id`),
  ADD KEY `tanggal` (`tanggal`);

--
-- Indexes for table `pst_petugas`
--
ALTER TABLE `pst_petugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `qr_codes`
--
ALTER TABLE `qr_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_code` (`qr_code`),
  ADD KEY `idx_qr_code` (`qr_code`);

--
-- Indexes for table `qr_sent`
--
ALTER TABLE `qr_sent`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_antrian` (`nomor_antrian`),
  ADD KEY `idx_phone` (`visitor_phone`),
  ADD KEY `idx_qr_code` (`qr_code`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD UNIQUE KEY `unique_setting_key` (`setting_key`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `antrian`
--
ALTER TABLE `antrian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buku_tamu`
--
ALTER TABLE `buku_tamu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pst_absensi`
--
ALTER TABLE `pst_absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pst_dokumentasi`
--
ALTER TABLE `pst_dokumentasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pst_laporan_harian`
--
ALTER TABLE `pst_laporan_harian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pst_petugas`
--
ALTER TABLE `pst_petugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `qr_codes`
--
ALTER TABLE `qr_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `qr_sent`
--
ALTER TABLE `qr_sent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pst_absensi`
--
ALTER TABLE `pst_absensi`
  ADD CONSTRAINT `pst_absensi_ibfk_1` FOREIGN KEY (`petugas_id`) REFERENCES `pst_petugas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pst_laporan_harian`
--
ALTER TABLE `pst_laporan_harian`
  ADD CONSTRAINT `pst_laporan_harian_ibfk_1` FOREIGN KEY (`petugas_id`) REFERENCES `pst_petugas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
