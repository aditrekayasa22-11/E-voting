-- Database: evoting_db
CREATE DATABASE IF NOT EXISTS `evoting_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `evoting_db`;

-- Table: admins
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: candidates
CREATE TABLE `candidates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_urut` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_urut` (`nomor_urut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: voters
CREATE TABLE `voters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(30) NOT NULL,
  `token` varchar(50) NOT NULL,
  `rfid_uid` varchar(100) DEFAULT NULL,
  `status_memilih` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  UNIQUE KEY `rfid_uid` (`rfid_uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: votes
CREATE TABLE `votes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `voter_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `voter_id` (`voter_id`),
  KEY `candidate_id` (`candidate_id`),
  CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`voter_id`) REFERENCES `voters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: settings
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status_pemilihan` enum('dibuka','ditutup') NOT NULL DEFAULT 'dibuka',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default admin (username: admin, password: admin123)
-- Password hash untuk 'admin123' menggunakan password_hash()
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$vAiwdYkMrVkRf9m56A9H1ekIo0lFcFIWIsqEqFfopeR9G9yBR8j5y');

-- Insert default settings
INSERT INTO `settings` (`id`, `status_pemilihan`) VALUES
(1, 'dibuka');

-- Insert dummy candidates (3 kandidat)
INSERT INTO `candidates` (`nomor_urut`, `nama`, `kelas`, `foto`, `visi`, `misi`) VALUES
(1, 'Ahmad Rizki Pratama', 'XII IPA 1', NULL, 'Mewujudkan organisasi yang profesional, transparan, dan berani berinovasi untuk kesejahteraan seluruh anggota.', '1. Meningkatkan keterampilan anggota melalui pelatihan berkala.\n2. Membangun komunikasi yang terbuka antara pengurus dan anggota.\n3. Mengadakan program kerja yang berdampak nyata bagi sekolah dan masyarakat.'),
(2, 'Siti Nurhaliza', 'XII IPA 2', NULL, 'Menjadikan organisasi sebagai wadah pengembangan potensi dan karakter setiap anggota secara optimal.', '1. Menggelar event-event kreatif dan edukatif secara rutin.\n2. Membentuk divisi-divisi baru sesuai minat bakat anggota.\n3. Menciptakan lingkungan yang kondusif dan inklusif.'),
(3, 'Budi Santoso', 'XII IPS 1', NULL, 'Organisasi yang solid, berintegritas, dan menjadi teladan bagi generasi penerus.', '1. Menegakkan disiplin dan tanggung jawab di setiap kegiatan.\n2. Membangun jejaring alumni untuk mentoring juni.\n3. Mengoptimalkan penggunaan dana organisasi dengan transparan.');

-- Insert dummy voters (3 pemilih)
INSERT INTO `voters` (`nama`, `kelas`, `token`, `rfid_uid`, `status_memilih`) VALUES
('Andi Wijaya', 'X IPA 1', 'EV001A', 'A1B2C3D4', 0),
('Rina Marlina', 'X IPA 2', 'EV002B', 'B2C3D4E5', 0),
('Doni Kurniawan', 'X IPS 1', 'EV003C', 'C3D4E5F6', 0);