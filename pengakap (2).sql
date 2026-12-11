-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 09:33 PM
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
-- Database: `pengakap`
--

-- --------------------------------------------------------

--
-- Table structure for table `kemasukkan`
--

CREATE TABLE `kemasukkan` (
  `id_kemasukan` int(11) NOT NULL,
  `murid` varchar(32) NOT NULL,
  `ic` varchar(12) NOT NULL,
  `tingkatan` varchar(32) NOT NULL,
  `aktiviti` varchar(11) NOT NULL,
  `tarikh` date NOT NULL,
  `jawatan` varchar(32) NOT NULL,
  `jantina` varchar(32) NOT NULL,
  `asrama` varchar(12) NOT NULL,
  `id_pengguna` varchar(14) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kemasukkan`
--

INSERT INTO `kemasukkan` (`id_kemasukan`, `murid`, `ic`, `tingkatan`, `aktiviti`, `tarikh`, `jawatan`, `jantina`, `asrama`, `id_pengguna`) VALUES
(17, 'atikah', '080907060890', 'K1T1', 'kawad kaki', '2026-03-30', 'Pengerusi', 'PEREMPUAN', 'YA', '070130-06-0878'),
(18, 'jeerah', '070504070896', 'K1T1', 'buku log', '2026-03-31', 'Naib Pengerusi', 'PEREMPUAN', 'TIDAK', '070130-06-0878'),
(19, 'alia', '070521070864', 'K1T2', 'ikatan dan ', '2026-03-29', 'Setiausaha', 'PEREMPUAN', 'YA', '070130-06-0878'),
(20, 'thanush', '070331050373', 'A3T16', 'kawad kaki', '2026-04-01', 'Bendahari', 'LELAKI', 'YA', '070130-06-0890'),
(22, 'Yarvin Raj', '070116050485', 'A4T17', 'ikatan dan ', '2026-04-02', 'Ajk', 'LELAKI', 'TIDAK', '070130-06-0890'),
(23, 'sukesh', '071515021345', 'A1T4', 'kawad kaki', '2026-04-03', 'Ahlibiasa', 'LELAKI', 'YA', '070130-06-0890'),
(24, 'ecah', '070515067896', 'K1T2', 'ikatan dan ', '2026-04-04', 'Ahlibiasa', 'PEREMPUAN', 'YA', '070130-06-0890'),
(25, 'atikah', '070418056780', 'K1T1', 'bantu mula', '2026-03-30', 'Pengerusi', 'PEREMPUAN', 'YA', '070130-06-0890');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` varchar(14) NOT NULL,
  `nama` varchar(32) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_telefon` int(12) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(8) NOT NULL,
  `id_penyelaras` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `alamat`, `no_telefon`, `email`, `password`, `id_penyelaras`) VALUES
('070130-06-0878', 'ALIA', 'MERAPOH', 112345678, 'alia@gmail.com', 'alia', NULL),
('070130-06-0890', 'KIRRTAANA', 'koyan', 1112171585, 'kirr@gmail.com', 'kirr', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `penyelaras`
--

CREATE TABLE `penyelaras` (
  `id_penyelaras` int(12) NOT NULL,
  `nama` varchar(32) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyelaras`
--

INSERT INTO `penyelaras` (`id_penyelaras`, `nama`, `email`, `password`) VALUES
(999, 'admin', 'admin@gmail.com', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kemasukkan`
--
ALTER TABLE `kemasukkan`
  ADD PRIMARY KEY (`id_kemasukan`),
  ADD KEY `kemasukkan_ibfk_1` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD KEY `fk_pengguna_penyelaras` (`id_penyelaras`);

--
-- Indexes for table `penyelaras`
--
ALTER TABLE `penyelaras`
  ADD PRIMARY KEY (`id_penyelaras`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kemasukkan`
--
ALTER TABLE `kemasukkan`
  MODIFY `id_kemasukan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `fk_pengguna_penyelaras` FOREIGN KEY (`id_penyelaras`) REFERENCES `penyelaras` (`id_penyelaras`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
