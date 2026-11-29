-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 02:21 PM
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
-- Database: `magazin_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorii`
--

CREATE TABLE `categorii` (
  `id` int(11) NOT NULL,
  `denumire` varchar(100) NOT NULL,
  `descriere` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categorii`
--

INSERT INTO `categorii` (`id`, `denumire`, `descriere`) VALUES
(1, 'Frigidere', 'Frigidere și combine frigorifice pentru uz casnic'),
(2, 'Mașini de spălat rufe și uscătoare', 'Mașini de spălat, uscătoare de rufe și seturi complete'),
(3, 'Cuptoare incorporabile', 'Cuptoare electrice încorporabile pentru bucătărie'),
(4, 'Uscătoare de păr', 'Uscătoare de păr profesionale și pentru uz casnic'),
(5, 'Aspiratoare', 'Aspiratoare clasice, verticale și roboți de curățenie'),
(6, 'Aparate de cafea', 'Espressoare și aparate de cafea automate'),
(7, 'Smartphone', 'Telefoane mobile inteligente de ultimă generație'),
(8, 'Laptopuri', 'Laptopuri pentru birou, studiu și gaming'),
(9, 'Televizoare', 'Televizoare Smart TV 4K, OLED și QLED'),
(10, 'Căști audio', 'Căști cu fir și fără fir, in-ear și over-ear');

-- --------------------------------------------------------

--
-- Table structure for table `produse`
--

CREATE TABLE `produse` (
  `id` int(11) NOT NULL,
  `denumire` varchar(150) NOT NULL,
  `pret` decimal(10,2) NOT NULL,
  `stoc` int(11) NOT NULL DEFAULT 0,
  `categorie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produse`
--

INSERT INTO `produse` (`id`, `denumire`, `pret`, `stoc`, `categorie_id`) VALUES
(1, 'Frigider Side by Side LG InstaView 635L', 18999.00, 8, 1),
(2, 'Mașină de spălat rufe Hisense 9 kg', 7499.00, 15, 2),
(3, 'Cuptor electric încorporabil Bosch Seria 6', 9299.00, 10, 3),
(4, 'Uscător de păr Dyson Supersonic', 8199.00, 20, 4),
(5, 'Aspirator robot Roborock cu stație de golire', 12499.00, 12, 5),
(6, 'Aparat de cafea automat De\'Longhi Magnifica', 6999.00, 18, 6),
(7, 'Smartphone Apple iPhone 15 Pro 256GB', 24999.00, 25, 7),
(8, 'Laptop Lenovo Legion 5 Gaming 16\"', 22499.00, 9, 8),
(9, 'Televizor Smart TV QLED 55\" 4K', 11999.00, 14, 9),
(10, 'Căști Apple AirPods 4 fără fir', 3299.00, 40, 10),
(14, 'cafea dulce', 3.00, 3, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorii`
--
ALTER TABLE `categorii`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produse`
--
ALTER TABLE `produse`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorii`
--
ALTER TABLE `categorii`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `produse`
--
ALTER TABLE `produse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produse`
--
ALTER TABLE `produse`
  ADD CONSTRAINT `produse_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categorii` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
