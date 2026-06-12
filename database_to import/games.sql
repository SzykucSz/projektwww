-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Cze 12, 2026 at 02:50 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `games`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `entries`
--

CREATE TABLE `entries` (
  `title` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `contributor` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`title`, `date`, `contributor`) VALUES
('Tetris Effect', '2026-06-11 23:49:00', 'Darklord2'),
('Puyo Puyo Tetris 2', '2026-06-12 09:41:42', 'Szymon123'),
('Touhou 10: Mountain of Faith', '2026-06-12 10:50:40', 'Szymon123'),
('Touhou 11: Subterranean Animism', '2026-06-12 11:00:10', 'Szymon123'),
('RimWorld', '2026-06-12 11:45:52', 'Szymon123'),
('Puyo Puyo Tetris', '2026-06-12 12:08:46', 'kwiatuszek123'),
('Touhou 12: Undefined Fantastic Object', '2026-06-12 12:16:26', 'Szymon123'),
('Touhou 13: Ten Desires', '2026-06-12 12:21:22', 'Szymon123'),
('Petal Crash', '2026-06-12 12:23:56', 'Szymon123'),
('Lumines Remastered', '2026-06-12 12:26:47', 'Szymon123'),
('Tales of Symphonia', '2026-06-12 12:31:04', 'Szymon123');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `scores`
--

CREATE TABLE `scores` (
  `user` text NOT NULL,
  `score` int(11) NOT NULL,
  `game` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scores`
--

INSERT INTO `scores` (`user`, `score`, `game`, `date`) VALUES
('Darklord2', 9, 'Tetris Effect', '2026-06-12 08:11:03'),
('kwiatuszek123', 7, 'Tetris Effect', '2026-06-12 08:38:08'),
('Szymon123', 7, 'Tetris Effect', '2026-06-12 08:38:38'),
('Szymon123', 10, 'Puyo Puyo Tetris 2', '2026-06-12 09:42:23'),
('Szymon123', 10, 'Touhou 10: Mountain of Faith', '2026-06-12 10:55:38'),
('Szymon123', 10, 'Touhou 11: Subterranean Animism', '2026-06-12 11:07:54'),
('Szymon123', 8, 'RimWorld', '2026-06-12 11:46:53'),
('Szymon123', 8, 'Lumines Remastered', '2026-06-12 12:27:50');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `username` text NOT NULL,
  `password` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `moderator` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `date`, `moderator`) VALUES
('Szymon123', '$2y$10$0y6XvuzE3lAi/f83vlE5SOWOcI9j58AkFxptEdmZZDlEVxFgxIIOu', '2026-06-11 23:52:29', 1),
('kwiatuszek123', '$2y$10$Yi5dROweNB9yeYErjowJGuHndI4DvepYkTt.KIkmYnbA4fwsKWnQC', '2026-06-11 23:29:39', 0),
('Darklord2', '$2y$10$hsJubMLq8V3drFIA/xbSpuafirxXdmUCWdtVLmmThgzHMFkb94Awa', '2026-06-11 23:30:17', 0);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `waiting`
--

CREATE TABLE `waiting` (
  `contributor` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `title` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
