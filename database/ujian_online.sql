-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 05, 2026 at 02:23 PM
-- Server version: 11.8.3-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ujian_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@ujian.com', '2026-02-04 16:11:52');

-- --------------------------------------------------------

--
-- Table structure for table `detail_jawaban`
--

CREATE TABLE `detail_jawaban` (
  `id` int(11) NOT NULL,
  `hasil_ujian_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `jawaban` enum('a','b','c','d') DEFAULT NULL,
  `is_benar` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hasil_ujian`
--

CREATE TABLE `hasil_ujian` (
  `id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `ujian_id` int(11) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jumlah_benar` int(11) DEFAULT 0,
  `jumlah_salah` int(11) DEFAULT 0,
  `nilai` int(11) DEFAULT 0,
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `durasi_pengerjaan` int(11) DEFAULT NULL COMMENT 'Durasi dalam detik',
  `status` enum('sedang_mengerjakan','selesai') DEFAULT 'selesai',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int(11) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat` int(11) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `tingkat`, `deskripsi`, `created_at`) VALUES
(1, 'Kelas 1', 1, 'Kelas 1 SD', '2026-02-04 16:11:52'),
(2, 'Kelas 2', 2, 'Kelas 2 SD', '2026-02-04 16:11:52'),
(3, 'Kelas 3', 3, 'Kelas 3 SD', '2026-02-04 16:11:52'),
(4, 'Kelas 4', 4, 'Kelas 4 SD', '2026-02-04 16:11:52'),
(5, 'Kelas 5', 5, 'Kelas 5 SD', '2026-02-04 16:11:52'),
(6, 'Kelas 6', 6, 'Kelas 6 SD', '2026-02-04 16:11:52');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(50) DEFAULT 'text',
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `updated_at`) VALUES
(1, 'logo_sekolah', '1770299761_6984a171338b8.png', 'file', '2026-02-05 13:56:02'),
(2, 'nama_sekolah', 'SLB Negeri Badegan Ponorogo', 'text', '2026-02-05 13:56:52'),
(3, 'alamat_sekolah', 'Jl. Pendidikan No. 123', 'text', '2026-02-05 12:58:49'),
(4, 'telepon_sekolah', '(021) 12345678', 'text', '2026-02-05 12:58:49'),
(5, 'email_sekolah', 'info@sekolah.sch.id', 'email', '2026-02-05 12:58:49'),
(6, 'website_sekolah', 'https://sekolah.sch.id', 'url', '2026-02-05 12:58:49');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `kelas_id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nama_lengkap`, `nisn`, `kelas_id`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'Budi Santoso', '1234567890', 4, 'budi@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aktif', '2026-02-04 16:11:52'),
(2, 'Ani Wijaya', '1234567891', 4, 'ani@student.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aktif', '2026-02-04 16:11:52'),
(3, 'Sulis Utomo', 'AUTO1770223825382', 4, NULL, '$2y$12$pavlDf8.r0UmfDMp5xsIkO2LeTxAzrQjGPmre/O0hm8UhqKMmZwy.', 'aktif', '2026-02-04 16:50:25'),
(5, 'zayna', '1234567892', 1, 'zayna@student.com', '$2y$12$pFAMz2uGuIwHYhoObDum5OI4VK/itsJZ27Yih5XRiHtObgpvCWjSS', 'aktif', '2026-02-05 11:39:46');

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` int(11) NOT NULL,
  `ujian_id` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `gambar_caption` varchar(255) DEFAULT NULL,
  `pilihan_a` text NOT NULL,
  `pilihan_b` text NOT NULL,
  `pilihan_c` text NOT NULL,
  `pilihan_d` text NOT NULL,
  `jawaban_benar` enum('a','b','c','d') NOT NULL,
  `pembahasan` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `ujian_id`, `pertanyaan`, `gambar`, `gambar_caption`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `jawaban_benar`, `pembahasan`, `urutan`, `created_at`) VALUES
(1, 1, 'Bunyi dihasilkan oleh benda yang...', NULL, '', 'Bergetar', 'Diam', 'Berpindah', 'Panas', 'a', '', 1, '2026-02-04 16:11:52'),
(2, 1, 'Bunyi tidak dapat merambat melalui...', NULL, NULL, 'Padat', 'Ruang hampa', 'Air', 'Udara', 'b', NULL, 2, '2026-02-04 16:11:52'),
(3, 1, 'Indera pendengar manusia adalah...', NULL, NULL, 'Mata', 'Hidung', 'Telinga', 'Kulit', 'c', NULL, 3, '2026-02-04 16:11:52'),
(4, 1, 'Bunyi pantul yang terdengar jelas disebut...', NULL, NULL, 'Gaung', 'Nada', 'Gema', 'Irama', 'c', NULL, 4, '2026-02-04 16:11:52'),
(5, 1, 'Satuan bunyi adalah...', NULL, NULL, 'Meter', 'Desibel', 'Gram', 'Liter', 'b', NULL, 5, '2026-02-04 16:11:52'),
(6, 1, 'Bunyi merambat paling cepat melalui...', NULL, NULL, 'Udara', 'Air', 'Padat', 'Kosong', 'c', NULL, 6, '2026-02-04 16:11:52'),
(7, 1, 'Daun telinga berfungsi untuk...', NULL, NULL, 'Menangkap bunyi', 'Menyeimbangkan', 'Melihat', 'Bernafas', 'a', NULL, 7, '2026-02-04 16:11:52'),
(8, 1, 'Alat musik ditiup contohnya...', NULL, NULL, 'Gitar', 'Drum', 'Seruling', 'Piano', 'c', NULL, 8, '2026-02-04 16:11:52'),
(9, 1, 'Nada adalah bunyi yang...', NULL, NULL, 'Keras', 'Teratur', 'Lemah', 'Tidak jelas', 'b', NULL, 9, '2026-02-04 16:11:52'),
(10, 1, 'Hewan pendengar ultrasonik...', NULL, NULL, 'Ayam', 'Kelelawar', 'Ikan', 'Sapi', 'b', NULL, 10, '2026-02-04 16:11:52'),
(11, 1, 'Bagian telinga tengah adalah...', NULL, NULL, 'Gendang', 'Martil', 'Daun', 'Koklea', 'b', NULL, 11, '2026-02-04 16:11:52'),
(12, 1, 'Gema sering terjadi di...', NULL, NULL, 'Kelas', 'Lembah', 'Kamar', 'Dapur', 'b', NULL, 12, '2026-02-04 16:11:52'),
(13, 1, 'Peredam bunyi ada di...', NULL, NULL, 'Pasar', 'Studio musik', 'Jalan', 'Sawah', 'b', NULL, 13, '2026-02-04 16:11:52'),
(14, 1, 'Cara merawat telinga yang benar...', NULL, NULL, 'Benda tajam', 'Volume keras', 'Kapas halus', 'Air', 'c', NULL, 14, '2026-02-04 16:11:52'),
(15, 1, 'Bunyi berasal dari...', NULL, NULL, 'Cahaya', 'Getaran', 'Air', 'Bayangan', 'b', NULL, 15, '2026-02-04 16:11:52'),
(16, 1, 'Gendang telinga berfungsi...', NULL, NULL, 'Melihat', 'Menangkap getaran', 'Bernapas', 'Berjalan', 'b', NULL, 16, '2026-02-04 16:11:52'),
(17, 1, 'Nada tinggi frekuensinya...', NULL, NULL, 'Rendah', 'Cepat', 'Tinggi', 'Lambat', 'c', NULL, 17, '2026-02-04 16:11:52'),
(18, 1, 'Bunyi tidak merambat di...', NULL, NULL, 'Udara', 'Air', 'Padat', 'Hampa', 'd', NULL, 18, '2026-02-04 16:11:52'),
(19, 1, 'Telinga termasuk indera...', NULL, NULL, 'Peraba', 'Pendengar', 'Perasa', 'Pencium', 'b', NULL, 19, '2026-02-04 16:11:52'),
(20, 1, 'Getaran menghasilkan...', NULL, NULL, 'Cahaya', 'Bunyi', 'Bayangan', 'Panas', 'b', NULL, 20, '2026-02-04 16:11:52'),
(21, 1, 'ini gambar apa', NULL, '', 'saya tidak tahu', 'jangan tanya saya', 'apalagi saya', 'saya tidak diberi tahu', 'd', '', 21, '2026-02-05 13:51:50');

-- --------------------------------------------------------

--
-- Table structure for table `ujian`
--

CREATE TABLE `ujian` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kelas_id` int(11) NOT NULL,
  `durasi` int(11) NOT NULL COMMENT 'Durasi dalam menit',
  `passing_grade` int(11) DEFAULT 70,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ujian`
--

INSERT INTO `ujian` (`id`, `judul`, `deskripsi`, `kelas_id`, `durasi`, `passing_grade`, `status`, `created_at`) VALUES
(1, 'Ujian IPA - Bunyi & Pendengaran', 'Ujian tema bunyi dan pendengaran untuk kelas 4', 4, 30, 70, 'aktif', '2026-02-04 16:11:52'),
(2, 'Ujian IPA - Bunyi & Pendengaran', '', 1, 30, 70, 'aktif', '2026-02-04 16:33:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_ujian_id` (`hasil_ujian_id`),
  ADD KEY `soal_id` (`soal_id`);

--
-- Indexes for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `ujian_id` (`ujian_id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ujian_id` (`ujian_id`);

--
-- Indexes for table `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_jawaban`
--
ALTER TABLE `detail_jawaban`
  ADD CONSTRAINT `detail_jawaban_ibfk_1` FOREIGN KEY (`hasil_ujian_id`) REFERENCES `hasil_ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_jawaban_ibfk_2` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hasil_ujian`
--
ALTER TABLE `hasil_ujian`
  ADD CONSTRAINT `hasil_ujian_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_ujian_ibfk_2` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_ibfk_1` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ujian`
--
ALTER TABLE `ujian`
  ADD CONSTRAINT `ujian_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
