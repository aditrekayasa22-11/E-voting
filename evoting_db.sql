-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 07:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evoting_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$bSh.h07dM9DCX8rHD/Zc3Ob.6k4OLvO/vrdwSiFWlVCLtSDYzv6Ga');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `nomor_urut` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `nomor_urut`, `nama`, `kelas`, `foto`, `visi`, `misi`) VALUES
(1, 1, 'Ahmad Rizki Pratama', 'XII IPA 1', 'kandidat_1796267250.jpg', 'Mewujudkan organisasi yang profesional, transparan, dan berani berinovasi untuk kesejahteraan seluruh anggota.', '1. Meningkatkan keterampilan anggota melalui pelatihan berkala.\r\n2. Membangun komunikasi yang terbuka antara pengurus dan anggota.\r\n3. Mengadakan program kerja yang berdampak nyata bagi sekolah dan masyarakat.'),
(2, 2, 'Siti Nurhaliza', 'XII IPA 2', 'kandidat_1796267310.jpg', 'Menjadikan organisasi sebagai wadah pengembangan potensi dan karakter setiap anggota secara optimal.', '1. Menggelar event-event kreatif dan edukatif secara rutin.\r\n2. Membentuk divisi-divisi baru sesuai minat bakat anggota.\r\n3. Menciptakan lingkungan yang kondusif dan inklusif.'),
(3, 3, 'Budi Santoso', 'XII IPS 1', 'kandidat_1796267340.jpg', 'Organisasi yang solid, berintegritas, dan menjadi teladan bagi generasi penerus.', '1. Menegakkan disiplin dan tanggung jawab di setiap kegiatan.\r\n2. Membangun jejaring alumni untuk mentoring juni.\r\n3. Mengoptimalkan penggunaan dana organisasi dengan transparan.'),
(5, 4, 'Adit', 'XII RPL 1', 'kandidat_1796267456.png', 'ppppp', 'mangadakan konser dan pesta besar besaran');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `status_pemilihan` enum('dibuka','ditutup') NOT NULL DEFAULT 'dibuka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `status_pemilihan`) VALUES
(1, 'dibuka');

-- --------------------------------------------------------

--
-- Table structure for table `voters`
--

CREATE TABLE `voters` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `token` varchar(50) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voters`
--

INSERT INTO `voters` (`id`, `nama`, `kelas`, `token`, `rfid_uid`, `status_memilih`) VALUES
(1, 'Andi Wijaya', 'XII RPL 2', 'EV001A', 'A1B2C3D4', 1),
(2, 'Bagus hendro', 'XII TAB 5', 'EV002B', 'B2C3D4E5', 0),
(3, 'Doni Kurniawan', 'XI TPM 1', 'EV003C', 'C3D4E5F6', 0),
(8, 'Aditya devinza', 'XII RPL 1', 'EV005D', '0009076927', 1),
(9, 'EXCEl', 'X TSM 3', 'EV001P', '0008996055', 0),
(11, 'Agus putra', 'XII TBKR 2', 'EV003K', '0009331464', 0),
(12, 'Eka setya', 'XII TPL 2', 'EV004L', '0009365992', 0),
(13, 'Aurora', 'XII TKJ 1', 'EV005F', '0009280651', 0),
(14, 'Ahmad nur', 'XII TPM 1', 'EV006R', '0009276016', 0),
(15, 'Dewi latifatul', 'XII TKJ 2', 'EV007W', '0008997596', 0),
(16, 'Saka', 'XII TAB 4', 'EV002L', '0008996056', 0),
(17, 'Bagas', 'XII TAB 7', 'EV007J', '0008996057', 0),
(18, 'Jenad', 'XII TKR 1', 'EV004V', '0008996058', 0),
(19, 'Zein', 'XII TKR 3', 'EV007M', '0008996059', 0),
(20, 'Tio', 'XII TKR 4', 'EV008G', '0008996061', 0),
(21, 'Kiyuk', 'XII TKR 4', 'EV008F', '0008996074', 0),
(22, 'Jamal', 'XII TKR 4', 'EV002Z', '0008996065', 0),
(23, 'sumardi', 'XII TKR 5', 'EV007D', '0008996098', 0),
(24, 'Sugeng', 'XII TKR 5', 'EV007X', '0008996054', 0),
(25, 'Gepeng', 'XII TKR 5', 'EV03B', '0008996012', 0),
(26, 'Rijal', 'XII TSM 1', 'EV004C', '0008996023', 0),
(27, 'Farel', 'XII TPM 2', 'EV00T6', '0008996043', 0),
(28, 'Fafa', 'XII DKV 2', 'EV00V4', '0008996082', 0),
(29, 'Yoga', 'XII DKV 2', 'EV00R1', '0008996091', 0),
(30, 'Sieg', 'XII RPL 1', 'EV00B3', '0008996037', 0),
(31, 'Rehan', 'XII TKJ 2', 'EV00TY2', '0008996073', 0),
(32, 'Abi', 'XII RPL 1', 'EV00TI8', '0008996051', 1),
(33, 'Yugas', 'XII RPL 2', 'EV00TH2', '0008996015', 0),
(34, 'Hendra', 'XII RPL 2', 'EV00TJ3', '0008996018', 0),
(35, 'Padil', 'XII TBO 2', 'EV00FT6', '00089960321', 0),
(36, 'Bayu', 'XII TSM 3', 'EV00FH9', '00089960897', 0),
(37, 'Bagus', 'XII TSM 3', 'EV00FC3', '00089960854', 0),
(38, 'Bima', 'XII TSM 3', 'EV00F7', '0008994312', 0),
(39, 'Dapet', 'XII TSM 3', 'EV00Y5', '0008994724', 0),
(40, 'Dapa', 'XII TSM 4', 'EV00I4', '0008993192', 0),
(41, 'Sella', 'XII DKV 2', 'EV00S2', '0008994239', 0),
(42, 'Nisa', 'XII DKV 2', 'EV00N4', '0008994087', 0),
(43, 'Meisya', 'XII TKJ 2', 'EV00N9', '0008994512', 0),
(44, 'Tria', 'XII RPL 2', 'EV00V5', '00089949174', 0),
(45, 'Bunga', 'XII RPL 2', 'EV00Z9', '00089943128', 0),
(47, 'Mawar', 'XII RPL 1', 'EV00RV', '00089941189', 0),
(48, 'Aira', 'XII TKJ 1', 'EV00Y7', '0008994345', 0);

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `created_at`) VALUES
(2, 1, 5, '2026-12-03 10:17:44'),
(3, 32, 1, '2026-12-03 13:15:43'),
(4, 8, 2, '2026-12-03 13:17:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_urut` (`nomor_urut`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `voters`
--
ALTER TABLE `voters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD UNIQUE KEY `rfid_uid` (`rfid_uid`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `voters`
--
ALTER TABLE `voters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
