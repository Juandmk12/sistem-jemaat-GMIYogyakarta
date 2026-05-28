-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 08:05 PM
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
-- Database: `db_gereja`
--

-- --------------------------------------------------------

--
-- Table structure for table `jemaat`
--

CREATE TABLE `jemaat` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jenis_kelamin` enum('Laki-Laki','Perempuan') NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `status_pernikahan` enum('Belum Menikah','Menikah','Janda/Duda') DEFAULT 'Belum Menikah',
  `nama_pasangan` varchar(150) DEFAULT NULL,
  `gereja_pasangan` varchar(100) DEFAULT NULL,
  `tanggal_pernikahan` date DEFAULT NULL,
  `nama_anak` text DEFAULT NULL,
  `usia_anak` text DEFAULT NULL,
  `status_pendidikan` varchar(50) DEFAULT NULL,
  `status_pekerjaan` varchar(50) DEFAULT NULL,
  `status_keanggotaan` enum('Anggota Penuh','Anggota Rangkap','Anggota Persiapan') DEFAULT 'Anggota Persiapan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jemaat`
--

INSERT INTO `jemaat` (`id`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_hp`, `status_pernikahan`, `nama_pasangan`, `gereja_pasangan`, `tanggal_pernikahan`, `nama_anak`, `usia_anak`, `status_pendidikan`, `status_pekerjaan`, `status_keanggotaan`, `created_at`) VALUES
(1, 'David Kurnia Putra', 'Laki-Laki', 'Yogyakarta', '2007-01-01', 'Lambur 2 blok D', '0857685026682', 'Belum Menikah', NULL, NULL, NULL, NULL, NULL, 'Kuliah/Sekolah', NULL, 'Anggota Rangkap', '2026-05-17 10:41:01'),
(2, 'Nicodemus Narottama Fatah', 'Laki-Laki', 'Palembang', '2017-01-22', 'Yogyakarta', '', 'Belum Menikah', NULL, NULL, NULL, NULL, NULL, 'Kuliah/Sekolah', NULL, 'Anggota Persiapan', '2026-05-17 10:41:01'),
(3, 'Renata Hutabarat', 'Perempuan', 'Medan', '1994-01-12', 'Jogja Regency D.10', '081263458373', 'Belum Menikah', '', '', NULL, '<br /><b>Deprecated</b>:  htmlspecialchars(): Passing null to parameter #1 ($string) of type string is deprecated in <b>C:\\xampp\\htdocs\\jemaat\\jemaat-edit.php</b> on line <b>169</b><br />', '<br /><b>Deprecated</b>:  htmlspecialchars(): Passing null to parameter #1 ($string) of type string is deprecated in <b>C:\\xampp\\htdocs\\jemaat\\jemaat-edit.php</b> on line <b>173</b><br />', '-', 'Wirausaha', 'Anggota Rangkap', '2026-05-17 10:41:01'),
(4, 'Benhero Theonathan Sembiring', 'Laki-Laki', 'Surabaya', '2005-01-18', 'sleman', '0899', 'Menikah', 'Rani', 'GMI jogja', '2026-05-17', '', '', '-', 'Pebisnis', 'Anggota Persiapan', '2026-05-17 10:59:00'),
(6, 'Dave', 'Laki-Laki', 'Malang', '2024-01-01', '', '0899', 'Belum Menikah', '', '', NULL, '', '', '', 'Wirausaha', 'Anggota Penuh', '2026-05-17 11:52:59'),
(7, 'Ricky', 'Laki-Laki', 'Surabaya', '2026-01-06', '', '0899', 'Belum Menikah', '', '', NULL, '', '', 'SMP', '-', 'Anggota Rangkap', '2026-05-17 11:54:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('Master','Majelis') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`) VALUES
(1, 'admin', '123456', 'Pdt. Budi', 'Master'),
(2, 'majelis', '123456', 'Bpk. Antons', 'Majelis'),
(3, 'santos', '123456', 'Santoso', 'Majelis');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jemaat`
--
ALTER TABLE `jemaat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jemaat`
--
ALTER TABLE `jemaat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
