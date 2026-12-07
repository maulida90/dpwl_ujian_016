-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_rental_mobil
CREATE DATABASE IF NOT EXISTS `db_rental_mobil` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_rental_mobil`;

-- Dumping structure for table db_rental_mobil.penyewa
CREATE TABLE IF NOT EXISTS `penyewa` (
  `user_plg016` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `Sandi016` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `Nik016` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nm_lngkp016` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp016` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `almt_lngkp016` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `ft_ktp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ft_sim_a` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`user_plg016`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_rental_mobil.penyewa: ~1 rows (approximately)
INSERT IGNORE INTO `penyewa` (`user_plg016`, `Sandi016`, `Nik016`, `nm_lngkp016`, `no_hp016`, `almt_lngkp016`, `ft_ktp`, `ft_sim_a`) VALUES
	('maulida', '$2y$12$FJiCaBVzTXz0F0Ld0QXWNusXjhHI.111iiSJ/DueMcbuvuv.DNiWO', '02910219219020912912', 'Maulida', '0982829999', 'Sampur', '81c93732941c3479e33363ca3b5ed273.jpg', '40f3572b0fc1b20716d4d7e93472afa7.webp');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
