-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 24, 2026 at 07:32 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bukubuddy`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `buku_id` varchar(4) NOT NULL,
  `tajuk` varchar(150) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `kategori` enum('CERITA DONGENG','NOVEL REMAJA','ILMU PENGETAHUAN','SEJARAH','AGAMA') NOT NULL,
  `status_buku` enum('ADA','DIPINJAM') NOT NULL DEFAULT 'ADA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`buku_id`, `tajuk`, `pengarang`, `isbn`, `kategori`, `status_buku`) VALUES
('B001', 'SI KANCIL', 'KAMAL ADLI', '978-602-03-1234-5', 'CERITA DONGENG', 'DIPINJAM'),
('B002', 'CINTA REMAJA', 'AZLAN', '978-602-03-5678-9', 'NOVEL REMAJA', 'ADA'),
('B003', 'SAINS UNTUK REMAJA', 'FARAH', '978-602-03-9876-5', 'ILMU PENGETAHUAN', 'ADA'),
('B004', 'SEJARAH MELAYU', 'HAKIM', '978-602-03-2468-0', 'SEJARAH', 'ADA'),
('B005', 'PANDUAN SOLAT', 'USTAZ RAHIM', '978-602-03-1357-9', 'AGAMA', 'DIPINJAM'),
('B006', 'SI KANCIL', 'REEN YUSOF', '978-602-03-1234-10', 'CERITA DONGENG', 'DIPINJAM'),
('B007', 'SI KANCIL', 'REEN YUSOF', '978-602-03-1234-4', 'CERITA DONGENG', 'ADA');

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `denda_id` varchar(4) NOT NULL,
  `pinjaman_id` int NOT NULL,
  `pelajar_id` varchar(10) NOT NULL,
  `jumlah_denda` decimal(6,2) NOT NULL,
  `tarikh_bayar` date DEFAULT NULL,
  `status_bayaran` enum('BELUM BAYAR','SUDAH BAYAR') NOT NULL DEFAULT 'BELUM BAYAR'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `denda`
--

INSERT INTO `denda` (`denda_id`, `pinjaman_id`, `pelajar_id`, `jumlah_denda`, `tarikh_bayar`, `status_bayaran`) VALUES
('D001', 1001, 'P001', '2.00', '2026-01-09', 'SUDAH BAYAR'),
('D002', 2001, 'P001', '0.00', NULL, 'SUDAH BAYAR'),
('D003', 3001, 'P001', '4.00', '2026-01-24', 'SUDAH BAYAR'),
('D004', 4001, 'P001', '0.00', NULL, 'SUDAH BAYAR'),
('D005', 5001, 'P001', '2.00', '2026-01-24', 'SUDAH BAYAR'),
('D100', 1002, 'P001', '8.00', '2026-01-24', 'SUDAH BAYAR'),
('D200', 2002, 'P001', '10.00', NULL, 'BELUM BAYAR');

-- --------------------------------------------------------

--
-- Table structure for table `pelajar`
--

CREATE TABLE `pelajar` (
  `pelajar_id` varchar(4) NOT NULL,
  `nama_pertama` varchar(50) NOT NULL,
  `nama_akhir` varchar(50) NOT NULL,
  `tahun` tinyint NOT NULL,
  `kelas` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelajar`
--

INSERT INTO `pelajar` (`pelajar_id`, `nama_pertama`, `nama_akhir`, `tahun`, `kelas`) VALUES
('P001', 'Kamilia', 'Kamal', 5, 'Bestari');

-- --------------------------------------------------------

--
-- Table structure for table `pinjaman`
--

CREATE TABLE `pinjaman` (
  `pinjaman_id` int NOT NULL,
  `buku_id` varchar(4) NOT NULL,
  `staff_id` varchar(4) NOT NULL,
  `pelajar_id` varchar(4) NOT NULL,
  `tarikh_pinjam` date NOT NULL,
  `tarikh_jangka` date NOT NULL,
  `tarikh_pulang` date DEFAULT NULL,
  `status_pinjaman` enum('AKTIF','DIPULANG') NOT NULL DEFAULT 'AKTIF',
  `bil_hari` int GENERATED ALWAYS AS ((case when (`tarikh_pulang` is not null) then (to_days(`tarikh_pulang`) - to_days(`tarikh_pinjam`)) else 0 end)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pinjaman`
--

INSERT INTO `pinjaman` (`pinjaman_id`, `buku_id`, `staff_id`, `pelajar_id`, `tarikh_pinjam`, `tarikh_jangka`, `tarikh_pulang`, `status_pinjaman`) VALUES
(1001, 'B001', 'S003', 'P001', '2026-01-01', '2026-01-07', '2026-01-08', 'DIPULANG'),
(1002, 'B001', 'S001', 'P001', '2026-01-20', '2026-01-22', '2026-01-24', 'DIPULANG'),
(2001, 'B002', 'S003', 'P001', '2026-01-02', '2026-01-09', '2026-01-09', 'DIPULANG'),
(2002, 'B002', 'S001', 'P001', '2026-01-20', '2026-01-23', '2026-01-25', 'DIPULANG'),
(3001, 'B003', 'S003', 'P001', '2026-01-03', '2026-01-10', '2026-01-12', 'DIPULANG'),
(4001, 'B004', 'S003', 'P001', '2026-01-04', '2026-01-11', '2026-01-11', 'DIPULANG'),
(5001, 'B005', 'S003', 'P001', '2026-01-05', '2026-01-12', '2026-01-13', 'DIPULANG'),
(5002, 'B005', 'S004', 'P001', '2026-01-20', '2026-01-24', NULL, 'AKTIF');

--
-- Triggers `pinjaman`
--
DELIMITER $$
CREATE TRIGGER `trg_pinjaman_denda` AFTER UPDATE ON `pinjaman` FOR EACH ROW BEGIN
  IF NEW.tarikh_pulang IS NOT NULL AND NEW.bil_hari > 0 THEN
    INSERT INTO denda (denda_id, pinjaman_id, pelajar_id, jumlah_denda, status_bayaran)
    VALUES (CONCAT('D', LPAD(NEW.pinjaman_id,3,'0')), NEW.pinjaman_id, NEW.pelajar_id, NEW.bil_hari * 2.00, 'BELUM BAYAR')
    ON DUPLICATE KEY UPDATE
      jumlah_denda = NEW.bil_hari * 2.00;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` varchar(4) NOT NULL,
  `nama_pertama_staff` varchar(50) NOT NULL,
  `nama_akhir_staff` varchar(50) NOT NULL,
  `no_telefon` varchar(15) NOT NULL,
  `kata_laluan` varchar(255) NOT NULL,
  `status_staff` enum('ADMIN','PUSTAKAWAN') NOT NULL,
  `approved` varchar(20) DEFAULT 'APPROVED'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `nama_pertama_staff`, `nama_akhir_staff`, `no_telefon`, `kata_laluan`, `status_staff`, `approved`) VALUES
('S001', 'Humaira', 'Haizzam', '011-1111111', '1474', 'ADMIN', 'APPROVED'),
('S002', 'Azreen', 'Yusof', '011-2222222', '3174', 'ADMIN', 'APPROVED'),
('S003', 'Hazila', 'Timan', '012-3456789', 'UiTM', 'PUSTAKAWAN', 'APPROVED'),
('S004', 'AMINAH', 'WAHAB', '011-11334563', 'UiTM', 'ADMIN', 'APPROVED'),
('S005', 'AMINAH', 'WAHAB', '011-11334563', 'UiTM', 'PUSTAKAWAN', 'APPROVED'),
('S006', 'AMINAH', 'WAHAB', '011-11334563', 'UiTM', 'ADMIN', 'APPROVED');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`buku_id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`denda_id`),
  ADD UNIQUE KEY `pinjaman_id` (`pinjaman_id`),
  ADD KEY `pelajar_id` (`pelajar_id`);

--
-- Indexes for table `pelajar`
--
ALTER TABLE `pelajar`
  ADD PRIMARY KEY (`pelajar_id`);

--
-- Indexes for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`pinjaman_id`),
  ADD KEY `buku_id` (`buku_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `pelajar_id` (`pelajar_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `pinjaman_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5003;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`pinjaman_id`),
  ADD CONSTRAINT `denda_ibfk_2` FOREIGN KEY (`pelajar_id`) REFERENCES `pelajar` (`pelajar_id`);

--
-- Constraints for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `pinjaman_ibfk_1` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`buku_id`),
  ADD CONSTRAINT `pinjaman_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`),
  ADD CONSTRAINT `pinjaman_ibfk_3` FOREIGN KEY (`pelajar_id`) REFERENCES `pelajar` (`pelajar_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;