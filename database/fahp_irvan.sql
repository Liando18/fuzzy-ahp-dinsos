-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Sep 24, 2025 at 12:24 PM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fahp_irvan`
--

-- --------------------------------------------------------

--
-- Table structure for table `indikator`
--

CREATE TABLE `indikator` (
  `id_indikator` int NOT NULL,
  `kode_indikator` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_indikator` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `skala_indikator` decimal(10,5) DEFAULT NULL,
  `id_kriteria` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `indikator`
--

INSERT INTO `indikator` (`id_indikator`, `kode_indikator`, `nama_indikator`, `skala_indikator`, `id_kriteria`) VALUES
(74, 'S1', 'Layak', 0.20727, 1),
(75, 'S2', 'Cukup Layak', 0.30990, 1),
(76, 'S3', 'Tidak Layak', 0.48283, 1),
(77, 'S1', 'Pengangguran', 0.36763, 2),
(78, 'S2', 'Nelayan', 0.23557, 2),
(79, 'S3', 'Pedagang', 0.21533, 2),
(80, 'S4', 'Swasta', 0.12220, 2),
(81, 'S5', 'PNS', 0.05927, 2),
(82, 'S1', '< Rp. 1,000,000', 0.37619, 3),
(83, 'S2', 'Rp. 1,000,000 – Rp. 1,999 ,000', 0.28159, 3),
(84, 'S3', 'Rp. 2,000,000 – Rp. 2,999 ,000', 0.18419, 3),
(85, 'S4', 'Rp. 3,000,000 - Rp. 3,999 ,000', 0.10603, 3),
(86, 'S5', '>= Rp. 4,000,000', 0.05200, 3),
(87, 'S1', '< 2', 0.07660, 4),
(88, 'S2', '2', 0.11223, 4),
(89, 'S3', '3', 0.17551, 4),
(90, 'S4', '4', 0.26484, 4),
(91, 'S5', '> 4', 0.37081, 4),
(92, 'S1', 'Pertanian', 0.20727, 5),
(93, 'S2', 'Tanah Kosong', 0.30990, 5),
(94, 'S3', 'Tidak Punya', 0.48283, 5);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int NOT NULL,
  `kode_kriteria` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_kriteria` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jenis_kriteria` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bobot_kriteria` decimal(10,5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `jenis_kriteria`, `bobot_kriteria`) VALUES
(1, 'C1', 'Kondisi Rumah', '2', 0.32629),
(2, 'C2', 'Pekerjaan', '2', 0.21978),
(3, 'C3', 'Pendapatan', '2', 0.21978),
(4, 'C4', 'Tanggungan', '1', 0.14121),
(5, 'C5', 'Aset', '2', 0.09294);

-- --------------------------------------------------------

--
-- Table structure for table `masyarakat`
--

CREATE TABLE `masyarakat` (
  `id_masyarakat` int NOT NULL,
  `nik_masyarakat` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_masyarakat` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `masyarakat`
--

INSERT INTO `masyarakat` (`id_masyarakat`, `nik_masyarakat`, `nama_masyarakat`) VALUES
(1, '0044', 'Gevin'),
(2, '0043', 'Eko'),
(4, '0045', 'Ridho');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `username` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_pengguna` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `username`, `password`, `nama_pengguna`, `role`) VALUES
(7, 'staff', 'staff', 'Staff', '2'),
(8, '198210162002121001', 'kepala', 'Heriza Syafani, S.STP, M.PA', '1');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` int NOT NULL,
  `periode` int NOT NULL,
  `tahun` int NOT NULL,
  `id_masyarakat` int NOT NULL,
  `id_kriteria` int NOT NULL,
  `id_indikator` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `periode`, `tahun`, `id_masyarakat`, `id_kriteria`, `id_indikator`) VALUES
(449, 1, 2025, 2, 1, 74),
(450, 1, 2025, 2, 2, 79),
(451, 1, 2025, 2, 3, 84),
(452, 1, 2025, 2, 4, 89),
(453, 1, 2025, 2, 5, 93),
(454, 1, 2025, 4, 1, 75),
(455, 1, 2025, 4, 2, 80),
(456, 1, 2025, 4, 3, 83),
(457, 1, 2025, 4, 4, 90),
(458, 1, 2025, 4, 5, 92),
(459, 1, 2025, 1, 1, 76),
(460, 1, 2025, 1, 2, 77),
(461, 1, 2025, 1, 3, 82),
(462, 1, 2025, 1, 4, 88),
(463, 1, 2025, 1, 5, 94);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `indikator`
--
ALTER TABLE `indikator`
  ADD PRIMARY KEY (`id_indikator`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`),
  ADD UNIQUE KEY `nama_kriteria` (`nama_kriteria`),
  ADD UNIQUE KEY `kode_kriteria` (`kode_kriteria`);

--
-- Indexes for table `masyarakat`
--
ALTER TABLE `masyarakat`
  ADD PRIMARY KEY (`id_masyarakat`),
  ADD UNIQUE KEY `nik_masyarakat` (`nik_masyarakat`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `id_indikator` (`id_indikator`),
  ADD KEY `id_masyarakat` (`id_masyarakat`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `indikator`
--
ALTER TABLE `indikator`
  MODIFY `id_indikator` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `masyarakat`
--
ALTER TABLE `masyarakat`
  MODIFY `id_masyarakat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=464;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `indikator`
--
ALTER TABLE `indikator`
  ADD CONSTRAINT `indikator_ibfk_1` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD CONSTRAINT `penilaian_ibfk_3` FOREIGN KEY (`id_indikator`) REFERENCES `indikator` (`id_indikator`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaian_ibfk_4` FOREIGN KEY (`id_masyarakat`) REFERENCES `masyarakat` (`id_masyarakat`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `penilaian_ibfk_5` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
