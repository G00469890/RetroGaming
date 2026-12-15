-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 15, 2026 at 01:08 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gaming_capsule`
--

-- --------------------------------------------------------

--
-- Table structure for table `consoles`
--

DROP TABLE IF EXISTS `consoles`;
CREATE TABLE IF NOT EXISTS `consoles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `manufacturer` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `release_year` int NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consoles`
--

INSERT INTO `consoles` (`id`, `name`, `manufacturer`, `release_year`, `description`) VALUES
(1, 'Game Boy', 'Nintendo', 1989, 'A portable cartridge-based gaming console.'),
(2, 'Game Boy Color', 'Nintendo', 1998, 'An upgraded Game Boy featuring a colour screen.'),
(3, 'Game Boy Advance', 'Nintendo', 2001, 'A handheld console with improved graphics.'),
(4, 'Nintendo DS', 'Nintendo', 2004, 'A dual-screen console with touchscreen controls.'),
(5, 'PlayStation Portable', 'Sony', 2004, 'A handheld gaming and multimedia console.'),
(6, 'Nintendo 3DS', 'Nintendo', 2011, 'A handheld console featuring glasses-free 3D.'),
(7, 'Nintendo Switch', 'Nintendo', 2017, 'A hybrid handheld and home gaming console.'),
(8, 'Steam Deck', 'Valve', 2022, 'A handheld gaming PC.');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `id` int NOT NULL AUTO_INCREMENT,
  `console_id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `release_year` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `console_id` (`console_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `console_id`, `title`, `release_year`) VALUES
(1, 1, 'Tetris', 1989),
(2, 1, 'Super Mario Land', 1989),
(3, 2, 'Pokemon Crystal', 2000),
(4, 3, 'Metroid Fusion', 2002),
(5, 4, 'Mario Kart DS', 2005),
(6, 5, 'Lumines', 2004),
(7, 6, 'Mario Kart 7', 2011),
(8, 7, 'Mario Kart 8 Deluxe', 2017),
(9, 7, 'Super Mario Odyssey', 2017);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `display_name` varchar(80) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(24) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `fk_game_console` FOREIGN KEY (`console_id`) REFERENCES `consoles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
