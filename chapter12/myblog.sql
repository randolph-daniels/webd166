-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 05:56 AM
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
-- Database: `myblog`
--

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `entry` text NOT NULL,
  `date_entered` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`id`, `title`, `entry`, `date_entered`) VALUES
(3, 'Mario Was Originally Named Jumpman', 'When Nintendo first released Donkey Kong in 1981, Mario was known simply as Jumpman and worked as a carpenter rather than a plumber.', '2026-11-30 20:54:51'),
(4, 'Pac-Man Was Inspired by a Pizza', 'Creator Toru Iwatani came up with Pac-Man’s iconic shape after removing a single slice from a pizza during lunch.', '2026-11-30 20:54:51'),
(5, 'Creeper Was a Coding Accident', 'Minecraft’s famous exploding Creeper was created by mistake when developer Markus Persson mixed up the height and length dimensions while trying to model a pig.', '2026-11-30 20:54:51'),
(6, 'GoldenEye 007 Multiplayer Was Last-Minute', 'The legendary split-screen multiplayer mode in GoldenEye 007 was added by a single programmer in just a few weeks right before the game shipped.', '2026-11-30 20:54:51'),
(7, 'Space Invaders Caused a Coin Shortage', 'When Space Invaders launched in Japan in 1978, it became so popular that it temporarily caused a shortage of 100-yen coins across the country.', '2026-11-30 20:54:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
