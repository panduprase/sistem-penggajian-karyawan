-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 11:07 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_penggajian`
--

-- --------------------------------------------------------

--
-- Table structure for table `gaji`
--

CREATE TABLE `gaji` (
  `id` int NOT NULL,
  `no_slip` varchar(30) NOT NULL,
  `karyawan_id` int NOT NULL,
  `periode` char(7) NOT NULL,
  `gaji_pokok` decimal(12,0) NOT NULL,
  `tunj_jabatan` decimal(12,0) NOT NULL,
  `tunj_lain` decimal(12,0) NOT NULL DEFAULT '0',
  `lembur_jam` decimal(5,1) NOT NULL DEFAULT '0.0',
  `upah_lembur` decimal(12,0) NOT NULL DEFAULT '0',
  `potongan_bpjs` decimal(12,0) NOT NULL DEFAULT '0',
  `potongan_lain` decimal(12,0) NOT NULL DEFAULT '0',
  `gaji_bersih` decimal(14,0) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gaji`
--

INSERT INTO `gaji` (`id`, `no_slip`, `karyawan_id`, `periode`, `gaji_pokok`, `tunj_jabatan`, `tunj_lain`, `lembur_jam`, `upah_lembur`, `potongan_bpjs`, `potongan_lain`, `gaji_bersih`, `tgl_bayar`, `catatan`, `user_id`) VALUES
(1, 'SLIP-202612-0001', 5, '2026-12', 8000000, 2000000, 0, 100.0, 2500000, 240000, 0, 12260000, '2026-12-07', 'terima kasih sudah bekerja dengan baik', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id` int NOT NULL,
  `nama` varchar(80) NOT NULL,
  `gaji_pokok` decimal(12,0) NOT NULL DEFAULT '0',
  `tunj_jabatan` decimal(12,0) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id`, `nama`, `gaji_pokok`, `tunj_jabatan`) VALUES
(1, 'Manager', 8000000, 2000000),
(2, 'Supervisor', 6000000, 1000000),
(3, 'Staff Administrasi', 4500000, 500000),
(4, 'Operator', 4000000, 300000);

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan_id` int NOT NULL,
  `tgl_masuk` date DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id`, `nik`, `nama`, `jabatan_id`, `tgl_masuk`, `telepon`, `status`) VALUES
(1, 'K-001', 'Rudi Hartono', 1, '2020-01-10', '081111111111', 'Aktif'),
(2, 'K-002', 'Sari Wulandari', 2, '2021-03-15', '081222222222', 'Aktif'),
(3, 'K-003', 'Dimas Prakoso', 3, '2022-07-01', '081333333333', 'Aktif'),
(4, 'K-004', 'Lina Marlina', 4, '2023-02-20', '081444444444', 'Aktif'),
(5, 'K-005', 'Pandu Prasetyo', 1, '2026-12-01', '085788889999', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `password`) VALUES
(1, 'admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gaji`
--
ALTER TABLE `gaji`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_slip` (`no_slip`),
  ADD UNIQUE KEY `uq_karyawan_periode` (`karyawan_id`,`periode`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `jabatan_id` (`jabatan_id`);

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
-- AUTO_INCREMENT for table `gaji`
--
ALTER TABLE `gaji`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gaji`
--
ALTER TABLE `gaji`
  ADD CONSTRAINT `gaji_ibfk_1` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`);

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
