-- phpMyAdmin SQL Dump
-- version 4.7.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 18, 2024 at 07:41 AM
-- Server version: 10.1.25-MariaDB
-- PHP Version: 5.6.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `daftar`
--

-- --------------------------------------------------------

--
-- Table structure for table `belian`
--

CREATE TABLE `belian` (
  `id_belian` int(11) NOT NULL,
  `murid` varchar(32) NOT NULL,
  `kelas` varchar(32) NOT NULL,
  `jantina` varchar(32) NOT NULL,
  `asrama` varchar(12) NOT NULL,
  `id_pengguna` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `belian`
--

INSERT INTO `belian` (`id_belian`, `murid`, `kelas`, `jantina`, `asrama`, `id_pengguna`) VALUES
(10058, 'hamim', '1DINAMIK', 'LELAKI', 'YA', '980101061212'),
(10059, 'huzaini', '1CERDAS', 'LELAKI', 'TIDAK', '980101061212'),
(10061, 'NURIN', '1CERDAS', 'PEREMPUAN', 'YA', '980101061212'),
(10062, 'WAN EIRNA', '1BIJAK', 'PEREMPUAN', 'TIDAK', '980101061212'),
(10063, 'MOHD HAZIQ', '1DINAMIK', 'LELAKI', 'TIDAK', '980101061212'),
(10064, 'DINIE DARWISY', '1AKTIF', 'LELAKI', 'TIDAK', '980101061212');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` varchar(12) NOT NULL,
  `nama` varchar(32) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `no_telefon` int(12) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `alamat`, `no_telefon`, `email`, `password`) VALUES
('070606062031', 'dinie', 'taman jaya bakti', 123659847, 'dinie@yahoo.com', '12345678'),
('121212097876', 'shan', 'taman setiajaya, kuala lipis', 123212123, 'shan@yahoo.com', '12345678'),
('50505055123', 'aiman', '', 135698744, 'aiman@msn.com', '12345678'),
('60606054365', 'man fauzi', '', 195684667, 'manfauzi@msn.com', '12345678'),
('721213000000', 'raihanah', 'taman cahaya', 156897956, 'raihanah@gmail.com', '12345678'),
('721213065319', 'Zulhairi', 'taman cheneras indah', 198654231, 'zulhairi@gmail.com', '12345678'),
('771312000000', 'rayyanah', 'taman permai baru', 125648976, 'rayyanah@gmail.com', '12345678'),
('8.81217E+11', 'aisy', '', 132654987, 'aisy@yahoo.com', '12345678'),
('841217065179', 'Mohd Sapih', 'taman emas, kuala lipis', 123456789, 'sapih@yahoo.com', '12345678'),
('841217065456', 'saya', 'smk clifford', 1234567569, 'saya@gmail.com', '12345678'),
('980101061212', 'staf', 'office', 123968574, 'staf@gmail.com', '12345678'),
('990212051212', 'hafizudin', 'taman emas', 123695847, 'hfz@yahoo.com', '12345678');

-- --------------------------------------------------------

--
-- Table structure for table `penyelaras`
--

CREATE TABLE `penyelaras` (
  `id_penyelaras` int(12) NOT NULL,
  `nama` varchar(32) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penyelaras`
--

INSERT INTO `penyelaras` (`id_penyelaras`, `nama`, `email`, `password`) VALUES
(5, 'Syamil Abu Bakar', 'admin@gmail.com', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `belian`
--
ALTER TABLE `belian`
  ADD PRIMARY KEY (`id_belian`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_pengguna_2` (`id_pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `penyelaras`
--
ALTER TABLE `penyelaras`
  ADD PRIMARY KEY (`id_penyelaras`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `belian`
--
ALTER TABLE `belian`
  MODIFY `id_belian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10065;
--
-- AUTO_INCREMENT for table `penyelaras`
--
ALTER TABLE `penyelaras`
  MODIFY `id_penyelaras` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `belian`
--
ALTER TABLE `belian`
  ADD CONSTRAINT `belian_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
