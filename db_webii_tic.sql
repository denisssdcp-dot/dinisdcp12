-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 07:08 PM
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
-- Database: `db_login`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategoria`
--

CREATE TABLE `tbl_kategoria` (
  `id_kategoria` int(11) NOT NULL,
  `nrn_kategoria` varchar(100) NOT NULL,
  `obs` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategoria`
--

INSERT INTO `tbl_kategoria` (`id_kategoria`, `nrn_kategoria`, `obs`) VALUES
(4, 'Media Edukasaun', 'Media Edukasaun'),
(5, 'Media Desportivu', 'Media Desportivu'),
(9, 'Media Informasaun', 'Media Informasaun');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_media`
--

CREATE TABLE `tbl_media` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `id_kategoria` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_media`
--

INSERT INTO `tbl_media` (`id`, `title`, `sub_title`, `id_kategoria`, `foto`, `desc`) VALUES
(13, 'Informasaun Simu Estudante Foun', 'Iha IOB', 4, '6980e7df5a04d.png', 'Estudante foun mak estudante sira ne’ebé rejestu foun iha sistema eskola hodi halo prosesu aprendizagem iha tinan ajaran foun. Estudante sira ne’e sei tama iha klase tuir nivel edukasaun ne’ebé determina husi eskola no sei simu orientasaun akademiku, administrativu, no moral hodi prepara sira ba prosesu estuda iha nivel Sekundária.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(25) NOT NULL,
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(5, 'Maulara', '$2y$10$gIUDv5/LG.TVg0YrxIUK3.sw089pL71viWGkqn638cLSwukBCo.Gy'),
(6, 'Marcelo', '$2y$10$Ps2RSHNq8qCoVPXvl4gs1O5.AZE1hNdcLrgpre2hFy/dp3d167zti'),
(7, 'Dircia', '$2y$10$o5hYijpO/nDnCXwyJyauMe5ZNiNg.PlzqEDmA8gF2KDqlBEbZ8BdO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kategoria`
--
ALTER TABLE `tbl_kategoria`
  ADD PRIMARY KEY (`id_kategoria`);

--
-- Indexes for table `tbl_media`
--
ALTER TABLE `tbl_media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategoria` (`id_kategoria`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kategoria`
--
ALTER TABLE `tbl_kategoria`
  MODIFY `id_kategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_media`
--
ALTER TABLE `tbl_media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_media`
--
ALTER TABLE `tbl_media`
  ADD CONSTRAINT `tbl_media_ibfk_1` FOREIGN KEY (`id_kategoria`) REFERENCES `tbl_kategoria` (`id_kategoria`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
