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


-- Dumping database structure for restaurantnaz
CREATE DATABASE IF NOT EXISTS `restaurantnaz` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `restaurantnaz`;

-- Dumping structure for table restaurantnaz.bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `restaurant_id` int DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `total_people` int DEFAULT NULL,
  `total_price` int DEFAULT NULL,
  `status` enum('pending','approved','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table restaurantnaz.bookings: ~2 rows (approximately)
REPLACE INTO `bookings` (`id`, `user_id`, `restaurant_id`, `customer_name`, `customer_email`, `booking_date`, `booking_time`, `total_people`, `total_price`, `status`, `created_at`) VALUES
	(11, NULL, 3, 'Anaz', 'anaz123@gmail.com', '2026-05-26', '19:00:00', 3, NULL, 'pending', '2026-05-26 16:21:54'),
	(12, NULL, 4, 'naz', 'anaz123@gmail.com', '2026-06-23', '03:00:00', 2, NULL, 'pending', '2026-05-29 15:07:32');

-- Dumping structure for table restaurantnaz.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `payment_status` enum('pending','paid') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table restaurantnaz.payments: ~0 rows (approximately)

-- Dumping structure for table restaurantnaz.restaurants
CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `address` text,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `badge` varchar(100) DEFAULT NULL,
  `open_hour` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `close_hour` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `price` int DEFAULT NULL,
  `family_friendly` enum('Yes','No') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table restaurantnaz.restaurants: ~2 rows (approximately)
REPLACE INTO `restaurants` (`id`, `name`, `address`, `image`, `description`, `badge`, `open_hour`, `close_hour`, `rating`, `price`, `family_friendly`, `created_at`) VALUES
	(3, 'Resto Rusdi', 'Jl. Ragnamok 69 Selatan Timur', 'resto2.jpg', 'Restoran dengan View Rodokan', 'Premium Restaurant', '01:00', '22:00', 4.3, 70000, 'Yes', '2026-05-26 16:20:52'),
	(4, 'Resto Cat Lovers', 'Jl. Pegangsaan II no 190 Jakarta Pusat', 'resto3.jpg', 'a restaurant for cat lovers, because you can interact directly with some of our pet cats there', 'Premium Restaurant', '06:30', '21:00', 4.8, 70000, 'Yes', '2026-05-29 13:52:52');

-- Dumping structure for table restaurantnaz.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `reset_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table restaurantnaz.users: ~3 rows (approximately)
REPLACE INTO `users` (`id`, `name`, `email`, `password`, `role`, `reset_token`, `created_at`) VALUES
	(1, 'Mas Amba', 'amba123@gmail.com', '$2y$10$22dpsJfww8VVrEJhsjB8L.93Sz7votv/hzynE8HFzcYKmnAI9Qg6K', 'customer', '72df5018472b98b047ae095ddac4467f', '2026-05-22 06:39:55'),
	(3, 'admin123', 'admin123@gmail.com', '$2y$10$SDxWN.NQUusarAeoUtJjau3cZ6cLzqO1LpglgviffFXwNaZGJ03qG', 'admin', NULL, '2026-05-22 06:50:04'),
	(4, 'Anaz ', 'anaz123@gmail.com', '$2y$10$S0a0VXmKQTfzAXV5JDkn6.mF9OSI25aofbeBbzf5YML6eX4pdhA/K', 'customer', '0b58e8005429f08dea36948fe374f94e', '2026-05-24 03:05:57');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
