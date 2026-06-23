-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 01:41 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_rumah_sakit_web`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `jadwal_praktek` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`, `jadwal_praktek`, `no_telepon`) VALUES
(1, 'Dr. Andi Saputra', 'Umum', 'Senin-Jumat 08:00-15:00', '081234567890'),
(2, 'Dr. Siti Rahma', 'Anak', 'Senin-Kamis 09:00-14:00', '081234567891'),
(3, 'Dr. Budi Santoso', 'Bedah', 'Senin-Sabtu 10:00-16:00', '081234567892'),
(4, 'Dr. Rina Putri', 'Kandungan', 'Senin-Jumat 08:00-13:00', '081234567893'),
(5, 'Dr. Dedi Kurniawan', 'Jantung', 'Senin-Jumat 13:00-18:00', '081234567894');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `jenis_laporan` varchar(100) DEFAULT NULL,
  `tanggal_cetak` date DEFAULT NULL,
  `file_laporan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `jenis_laporan`, `tanggal_cetak`, `file_laporan`) VALUES
(1, 'Laporan Pasien Harian', '2026-06-14', 'laporan_pasien_14.pdf'),
(2, 'Laporan Obat', '2026-06-14', 'laporan_obat_14.pdf'),
(3, 'Laporan Pendaftaran', '2026-06-15', 'laporan_daftar_15.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `id_obat` int(11) NOT NULL,
  `nama_obat` varchar(100) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`id_obat`, `nama_obat`, `stok`, `harga`) VALUES
(1, 'Paracetamol', 50, '5000.00'),
(2, 'Amoxicillin', 30, '12000.00'),
(3, 'Ibuprofen', 40, '8000.00'),
(4, 'Vitamin C', 100, '3000.00'),
(5, 'Antasida', 25, '7000.00');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama_pasien`, `tanggal_lahir`, `alamat`, `no_telepon`, `username`, `password`, `created_at`) VALUES
(101, 'Ayunda Putri', '2004-05-12', 'Jl. Merdeka No. 45, Kecamatan Pakualaman', '081234567890', 'ayundha', '43b39eea8ff4885aa49ec46c39a08178', '2026-06-12 20:18:08'),
(102, 'Budi Santoso', '1998-08-22', 'Jl. Sudirman No. 12, Komplek Anggrek', '089876543210', 'budis', '43b39eea8ff4885aa49ec46c39a08178', '2026-06-12 20:18:08'),
(103, 'Dhamar Wredasena', '2002-11-05', 'Jl. Gatot Subroto Gang VII No. 3', '085711223344', 'dhmr_sna', '43b39eea8ff4885aa49ec46c39a08178', '2026-06-12 20:18:08'),
(104, 'Siti Aminah', '2000-01-30', 'Jl. Diponegoro Blok C2, Perumahan Asri', '082199887766', 'sitiaminah', '43b39eea8ff4885aa49ec46c39a08178', '2026-06-12 20:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL,
  `id_pasien` int(11) DEFAULT NULL,
  `id_dokter` int(11) DEFAULT NULL,
  `keluhan_penyakit` text DEFAULT NULL,
  `tanggal_kunjungan` date DEFAULT NULL,
  `jam_kunjungan` time DEFAULT NULL,
  `status` enum('dalam proses','disetujui','ditolak') DEFAULT 'dalam proses',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id_pendaftaran`, `id_pasien`, `id_dokter`, `keluhan_penyakit`, `tanggal_kunjungan`, `jam_kunjungan`, `status`, `tanggal_daftar`) VALUES
(13, 101, 1, 'Demam tinggi naik turun disertai mual dan pusing kepala sejak 3 hari', '2026-06-15', '09:00:00', 'disetujui', '2026-06-12 20:29:06'),
(14, 102, 2, 'Gigi geraham bawah kanan berlubang besar dan terasa nyeri berdenyut', '2026-06-15', '10:30:00', 'ditolak', '2026-06-12 20:29:06'),
(16, 104, 3, 'Nyeri ulu hati hebat setelah mengonsumsi makanan pedas', '2026-06-16', '11:00:00', 'disetujui', '2026-06-12 20:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `id_rekam` int(11) NOT NULL,
  `id_pasien` int(11) DEFAULT NULL,
  `id_dokter` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `diagnosa` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekam_medis`
--

INSERT INTO `rekam_medis` (`id_rekam`, `id_pasien`, `id_dokter`, `tanggal`, `keluhan`, `diagnosa`, `tindakan`) VALUES
(1, 1, 1, '2026-06-15', 'Demam tinggi dan pusing', 'Tifus ringan', 'Obat dan istirahat'),
(2, 2, 2, '2026-06-15', 'Sakit gigi berdenyut', 'Infeksi gigi', 'Cabut gigi + antibiotik'),
(3, 3, 1, '2026-06-16', 'Batuk lama', 'Bronkitis', 'Obat batuk + inhaler'),
(4, 4, 3, '2026-06-16', 'Nyeri ulu hati', 'Maag akut', 'Obat maag dan diet'),
(5, 103, 2, '2026-06-14', ' pusing', 'fertigo', 'periksa'),
(6, 102, 1, '2026-06-25', 'batuk pilek', 'radang dan flu', 'periksa');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(2, 'ayundha', 'ayundha', '827ccb0eea8a706c4c34a16891f84e7b', 'user'),
(3, 'Admin Utama', 'admin', '827ccb0eea8a706c4c34a16891f84e7b', 'admin'),
(4, 'user', 'user', '80ec08504af83331911f5882349af59d', 'pasien');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id_obat`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indexes for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id_rekam`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dokter`
--
ALTER TABLE `dokter`
  MODIFY `id_dokter` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `obat`
--
ALTER TABLE `obat`
  MODIFY `id_obat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `id_rekam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`),
  ADD CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
