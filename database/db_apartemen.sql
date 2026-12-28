-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 08:44 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_apartemen`
--

-- --------------------------------------------------------

--
-- Table structure for table `apartemen`
--

CREATE TABLE `apartemen` (
  `id_apartemen` int NOT NULL,
  `nama` varchar(150) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `apartemen`
--

INSERT INTO `apartemen` (`id_apartemen`, `nama`, `alamat`) VALUES
(1, 'ApartRent Residence', 'Karawang, Jawa Barat');

-- --------------------------------------------------------

--
-- Table structure for table `kontrak`
--

CREATE TABLE `kontrak` (
  `id_kontrak` int NOT NULL,
  `no_kontrak` varchar(20) NOT NULL,
  `id_penyewa` int NOT NULL,
  `id_unit` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `harga_sewa` decimal(12,2) NOT NULL,
  `deposit` decimal(12,2) NOT NULL,
  `status` enum('Draf','Aktif','Selesai','Dibatalkan') NOT NULL DEFAULT 'Draf'
) ;

--
-- Dumping data for table `kontrak`
--

INSERT INTO `kontrak` (`id_kontrak`, `no_kontrak`, `id_penyewa`, `id_unit`, `id_pengguna`, `tgl_mulai`, `tgl_selesai`, `harga_sewa`, `deposit`, `status`) VALUES
(1, 'CTR-TEST-001', 1, 1, 1, '2026-12-01', '2027-11-30', 1500000.00, 500000.00, 'Aktif'),
(2, 'KTR-2026-A3C4C004', 1, 2, 4, '2026-10-30', '2026-11-28', 2500000.00, 50000000.00, 'Aktif'),
(3, 'KTR-2026-142F5590', 1, 3, 4, '2026-11-30', '2026-12-31', 1500000.00, 5000000.00, 'Aktif'),
(4, 'KTR-2026-270E0A97', 1, 4, 2, '2026-12-09', '2026-12-31', 3000000.00, 500000.00, 'Aktif'),
(5, 'KTR-2026-D88729FE', 3, 5, 6, '2026-12-01', '2026-12-31', 3000000.00, 500000.00, 'Aktif'),
(6, 'KTR-2026-2A22E44A', 3, 6, 6, '2026-12-14', '2026-12-17', 50000000.00, 500000.00, 'Aktif'),
(7, 'KTR-2026-7FC2F7EC', 3, 7, 6, '2026-12-14', '2026-12-31', 5000000.00, 500000.00, 'Aktif'),
(8, 'KTR-2026-C910C8DC', 5, 8, 8, '2026-12-17', '2026-12-31', 50000000.00, 500000.00, 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `aksi` varchar(255) NOT NULL,
  `nama_tabel` varchar(100) NOT NULL,
  `id_data` int NOT NULL,
  `waktu` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_pengguna`, `aksi`, `nama_tabel`, `id_data`, `waktu`) VALUES
(1, 1, 'Membuat data kontrak', 'kontrak', 1, '2026-11-29 08:48:39');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_tagihan` int NOT NULL,
  `id_pengguna` int NOT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `metode` enum('Tunai','Transfer') NOT NULL,
  `no_referensi` varchar(100) NOT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `transaction_status` varchar(30) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `expiry_time` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_tagihan`, `id_pengguna`, `tgl_bayar`, `jumlah_bayar`, `metode`, `no_referensi`, `order_id`, `snap_token`, `transaction_status`, `payment_type`, `expiry_time`) VALUES
(1, 1, 1, '2026-11-29', 1500000.00, 'Transfer', 'TRX-TEST-001', NULL, NULL, NULL, NULL, NULL),
(2, 3, 4, '2026-12-06', 1500000.00, 'Tunai', '-', NULL, NULL, NULL, NULL, NULL),
(3, 1, 4, '2026-12-06', 1500000.00, 'Tunai', '-', NULL, NULL, NULL, NULL, NULL),
(4, 2, 4, '2026-12-08', 2500000.00, 'Transfer', '111111111', NULL, NULL, NULL, NULL, NULL),
(5, 4, 2, NULL, 3000000.00, 'Transfer', 'APT-4-c77e48aa634d48b7', 'APT-4-c77e48aa634d48b7', '43776367-1c0e-472f-93f9-a055f5b49e45', 'cancel', 'qris', '2026-12-11 13:38:18'),
(6, 4, 2, '2026-12-10', 3000000.00, 'Transfer', 'APT-4-f90fa82f38eef4e9', 'APT-4-f90fa82f38eef4e9', '29ed4389-8813-493f-9b67-d5e8c68756c2', 'capture', 'credit_card', '2026-12-18 19:09:05'),
(7, 5, 6, NULL, 3000000.00, 'Transfer', 'APT-5-2794a5d148552243', 'APT-5-2794a5d148552243', '65a0cbc3-f095-451e-8a97-3b47caba3892', 'cancel', 'bank_transfer', '2026-12-14 01:42:47'),
(8, 5, 6, '2026-12-13', 3000000.00, 'Transfer', 'APT-5-9d9d213e4a52129a', 'APT-5-9d9d213e4a52129a', 'bcfd4b52-ccc9-4541-a0cf-a3d17de07db6', 'capture', 'credit_card', '2026-12-21 01:47:14'),
(9, 6, 6, '2026-12-14', 50000000.00, 'Transfer', 'APT-6-6aca1693b32f7044', 'APT-6-6aca1693b32f7044', '754cf787-09c5-4737-9897-44fc28805c6e', 'capture', 'credit_card', '2026-12-22 15:10:40'),
(10, 7, 6, NULL, 5000000.00, 'Transfer', 'APT-7-9ad5fed3a3824dbe', 'APT-7-9ad5fed3a3824dbe', 'c488e923-7088-4824-85dd-89a5532cc257', 'pending', NULL, '2026-12-15 19:42:28'),
(11, 8, 8, NULL, 50000000.00, 'Transfer', 'APT-8-904d6c3941ccc3c4', 'APT-8-904d6c3941ccc3c4', '7a6559a6-88bc-4f4f-baa5-bb37af63d4e6', 'cancel', 'bank_transfer', '2026-12-18 13:36:16'),
(12, 8, 8, '2026-12-17', 50000000.00, 'Transfer', 'APT-8-d347f8c10b9a52df', 'APT-8-d347f8c10b9a52df', '9fe4c28a-f1bc-42e0-b915-5783e8240d6b', 'capture', 'credit_card', '2026-12-25 13:53:00');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kata_sandi_hash` varchar(255) NOT NULL,
  `peran` enum('Administrator','Pengelola','Penyewa') NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `kata_sandi_hash`, `peran`, `aktif`) VALUES
(1, 'Admin Testing', 'admin.testing@apartment.local', '$2y$10$bIqgcm4YewecgcpyGriV7OKYxVV3x5IYqw3lSwQQfmN1aPFr8MyW6', 'Administrator', 1),
(2, 'Penyewa', 'penyewa.testing@apartment.local', '$2y$10$vAC3yukDNkfqUvEsHjqJNeSzTlRNUdEptZHtT7NxvsGLK6gYzlJz6', 'Penyewa', 1),
(4, 'Pengelola Testing', 'pengelola.testing@apart.local', '$2y$10$KZbHiPgDQtMH2jSSeo8os.xTK5sbMpUk9DeYkddpZN1qw5liApa4i', 'Pengelola', 1),
(5, 'Pengelola Testing', 'pengelola.testing@examp.com', '$2y$10$GBaHwdYb1MDkqkJptlLGPOUVEYnZoCiecN9qwzeiAeNmiBcPPMxYC', 'Pengelola', 1),
(6, 'Penyewa Tiga', 'penyewa3.dummy@example.com', '$2y$10$WdH9KTR6NIvXCndOlA9etu8zpZ6GgfKw82fVe5F9sqDYWp/Q3hcvq', 'Penyewa', 1),
(7, 'Penyewa Empat', 'penyewa4.dummy@example.com', '$2y$10$PVW24iQnXhuB5LpLVJTsE.mVJ2KGFm5balAm6RxRmo4o/olfM62qa', 'Penyewa', 1),
(8, 'Penyewa Lima', 'penyewa5.dummy@example.com', '$2y$10$8uEeUTzCpo0RKDF8Kkk8cuMrOXZrh/xU1yF2oW3AiDpcuPYl50z26', 'Penyewa', 1),
(9, 'Penyewa Testing', 'penyewa.testing@example.com', '$2y$10$l2XCh6Ez30LBUL20PQ2AduSYXcmBQJ170gDA.f7VSUj1KJDnD/iC.', 'Penyewa', 1);

-- --------------------------------------------------------

--
-- Table structure for table `penyewa`
--

CREATE TABLE `penyewa` (
  `id_penyewa` int NOT NULL,
  `id_pengguna` int DEFAULT NULL,
  `no_ktp` varchar(30) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penyewa`
--

INSERT INTO `penyewa` (`id_penyewa`, `id_pengguna`, `no_ktp`, `no_telepon`, `alamat`) VALUES
(1, 2, '3201999999990001', '081200000001', 'Jl. Dummy No. 1, Karawang'),
(3, 6, '3201999999990003', '081200000003', 'Jl. Dummy No. 3, Karawang'),
(4, 7, '3201999999990004', '081200000004', 'Jl. Dummy No. 4, Karawang'),
(5, 8, '3201999999990005', '081200000005', 'Jl. Dummy No. 5, Karawang'),
(6, 9, '3201999999990006', '081200000006', 'Jl. Dummy No. 6, Karawang');

-- --------------------------------------------------------

--
-- Table structure for table `perawatan`
--

CREATE TABLE `perawatan` (
  `id_perawatan` int NOT NULL,
  `id_unit` int NOT NULL,
  `id_penyewa` int NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `status` enum('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
  `tgl_lapor` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `tgl_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perawatan`
--

INSERT INTO `perawatan` (`id_perawatan`, `id_unit`, `id_penyewa`, `judul`, `deskripsi`, `status`, `tgl_lapor`, `tgl_selesai`) VALUES
(1, 1, 1, 'Perbaikan AC', 'AC unit A-101 kurang dingin dan perlu diperiksa.', 'Baru', '2026-11-29 08:46:45', NULL),
(2, 3, 1, 'kamar mandi', 'wc mampet', 'Diproses', '2026-12-08 20:59:28', NULL),
(3, 3, 1, 'AC panas', 'AC harus di cuci', 'Diproses', '2026-12-09 16:51:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tagihan`
--

CREATE TABLE `tagihan` (
  `id_tagihan` int NOT NULL,
  `id_kontrak` int NOT NULL,
  `periode` date NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `status` enum('Belum Dibayar','Lunas','Terlambat') NOT NULL DEFAULT 'Belum Dibayar'
) ;

--
-- Dumping data for table `tagihan`
--

INSERT INTO `tagihan` (`id_tagihan`, `id_kontrak`, `periode`, `jumlah`, `jatuh_tempo`, `status`) VALUES
(1, 1, '2026-12-01', 1500000.00, '2026-12-10', 'Lunas'),
(2, 2, '2026-10-30', 2500000.00, '2026-11-06', 'Lunas'),
(3, 3, '2026-11-30', 1500000.00, '2026-12-07', 'Lunas'),
(4, 4, '2026-12-09', 3000000.00, '2026-12-16', 'Lunas'),
(5, 5, '2026-12-01', 3000000.00, '2026-12-08', 'Lunas'),
(6, 6, '2026-12-14', 50000000.00, '2026-12-21', 'Lunas'),
(7, 7, '2026-12-14', 5000000.00, '2026-12-21', 'Belum Dibayar'),
(8, 8, '2026-12-17', 50000000.00, '2026-12-24', 'Lunas');

-- --------------------------------------------------------

--
-- Table structure for table `unit`
--

CREATE TABLE `unit` (
  `id_unit` int NOT NULL,
  `id_apartemen` int NOT NULL,
  `no_unit` varchar(10) NOT NULL,
  `lantai` tinyint NOT NULL,
  `tipe` varchar(30) NOT NULL,
  `luas` decimal(6,2) NOT NULL,
  `harga_sewa` decimal(12,2) NOT NULL,
  `status` enum('Tersedia','Terisi','Perawatan') NOT NULL DEFAULT 'Tersedia'
) ;

--
-- Dumping data for table `unit`
--

INSERT INTO `unit` (`id_unit`, `id_apartemen`, `no_unit`, `lantai`, `tipe`, `luas`, `harga_sewa`, `status`) VALUES
(1, 1, 'A-101', 1, 'Reguler', 24.00, 1500000.00, 'Terisi'),
(2, 1, 'B-205', 2, 'VIP', 36.00, 2500000.00, 'Terisi'),
(3, 1, 'C-302', 3, 'Reguler', 24.00, 1500000.00, 'Terisi'),
(4, 1, 'D-100', 4, 'VIP', 36.00, 3000000.00, 'Terisi'),
(5, 1, 'D-101', 4, 'VIP', 36.00, 3000000.00, 'Terisi'),
(6, 1, 'D-102', 4, 'VIP', 36.00, 50000000.00, 'Terisi'),
(7, 1, 'D-103', 4, 'VIP', 36.00, 5000000.00, 'Terisi'),
(8, 1, 'D-104', 4, 'VIP', 36.00, 50000000.00, 'Terisi');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apartemen`
--
ALTER TABLE `apartemen`
  ADD PRIMARY KEY (`id_apartemen`);

--
-- Indexes for table `kontrak`
--
ALTER TABLE `kontrak`
  ADD PRIMARY KEY (`id_kontrak`),
  ADD UNIQUE KEY `no_kontrak` (`no_kontrak`),
  ADD KEY `fk_kontrak_pengguna` (`id_pengguna`),
  ADD KEY `idx_kontrak_penyewa` (`id_penyewa`),
  ADD KEY `idx_kontrak_unit` (`id_unit`),
  ADD KEY `idx_kontrak_status` (`status`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `idx_log_pengguna` (`id_pengguna`),
  ADD KEY `idx_log_waktu` (`waktu`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD UNIQUE KEY `uq_pembayaran_order_id` (`order_id`),
  ADD KEY `idx_pembayaran_tagihan` (`id_tagihan`),
  ADD KEY `idx_pembayaran_pengguna` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD PRIMARY KEY (`id_penyewa`),
  ADD UNIQUE KEY `no_ktp` (`no_ktp`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `perawatan`
--
ALTER TABLE `perawatan`
  ADD PRIMARY KEY (`id_perawatan`),
  ADD KEY `fk_perawatan_unit` (`id_unit`),
  ADD KEY `fk_perawatan_penyewa` (`id_penyewa`);

--
-- Indexes for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD UNIQUE KEY `uq_tagihan_kontrak_periode` (`id_kontrak`,`periode`),
  ADD KEY `idx_tagihan_status` (`status`),
  ADD KEY `idx_tagihan_jatuh_tempo` (`jatuh_tempo`);

--
-- Indexes for table `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`id_unit`),
  ADD UNIQUE KEY `uq_unit_apartemen_nomor` (`id_apartemen`,`no_unit`),
  ADD KEY `idx_unit_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apartemen`
--
ALTER TABLE `apartemen`
  MODIFY `id_apartemen` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kontrak`
--
ALTER TABLE `kontrak`
  MODIFY `id_kontrak` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `penyewa`
--
ALTER TABLE `penyewa`
  MODIFY `id_penyewa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `perawatan`
--
ALTER TABLE `perawatan`
  MODIFY `id_perawatan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tagihan`
--
ALTER TABLE `tagihan`
  MODIFY `id_tagihan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `unit`
--
ALTER TABLE `unit`
  MODIFY `id_unit` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kontrak`
--
ALTER TABLE `kontrak`
  ADD CONSTRAINT `fk_kontrak_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kontrak_penyewa` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kontrak_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit` (`id_unit`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `fk_log_aktivitas_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_tagihan` FOREIGN KEY (`id_tagihan`) REFERENCES `tagihan` (`id_tagihan`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `penyewa`
--
ALTER TABLE `penyewa`
  ADD CONSTRAINT `fk_penyewa_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `perawatan`
--
ALTER TABLE `perawatan`
  ADD CONSTRAINT `fk_perawatan_penyewa` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perawatan_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit` (`id_unit`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `tagihan`
--
ALTER TABLE `tagihan`
  ADD CONSTRAINT `fk_tagihan_kontrak` FOREIGN KEY (`id_kontrak`) REFERENCES `kontrak` (`id_kontrak`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `unit`
--
ALTER TABLE `unit`
  ADD CONSTRAINT `fk_unit_apartemen` FOREIGN KEY (`id_apartemen`) REFERENCES `apartemen` (`id_apartemen`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;