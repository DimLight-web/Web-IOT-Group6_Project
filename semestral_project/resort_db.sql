-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 12:01 PM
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
-- Database: `resort_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `accommodations`
--

CREATE TABLE `accommodations` (
  `id` int(11) NOT NULL,
  `type` enum('room','table','cottage') NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accommodations`
--

INSERT INTO `accommodations` (`id`, `type`, `name`, `description`, `price`, `status`, `image`, `created_at`) VALUES
(1, 'room', 'Airconditioned Room', '2 double-deck bed and aircon', 500.00, 'available', 'unit_1796376448_6787.png', '2026-11-19 09:16:19'),
(4, 'table', 'Table A', NULL, 400.00, 'available', NULL, '2026-11-19 09:16:19'),
(18, 'cottage', 'Cottage', NULL, 500.00, 'available', NULL, '2026-12-02 02:16:18'),
(22, 'room', 'Airconditioned Room', '2 beds, aircon, bathroom', 1500.00, 'available', NULL, '2026-12-02 02:24:23'),
(24, 'table', 'Table B', NULL, 500.00, 'available', NULL, '2026-12-02 02:38:44'),
(29, 'room', 'No-airconditioned Room', NULL, 1200.00, 'available', NULL, '2026-12-02 13:01:11'),
(39, 'room', 'No-airconditioned Room', NULL, 0.01, 'available', 'unit_1796280411_6086.jpg', '2026-12-03 06:46:51'),
(40, 'table', 'Table C', NULL, 3.00, 'available', NULL, '2026-12-03 15:06:36'),
(41, 'table', 'Table D', NULL, 3.00, 'available', NULL, '2026-12-03 15:06:58'),
(42, 'table', 'Table E', NULL, 2.00, 'available', NULL, '2026-12-03 15:07:16'),
(43, 'table', 'Table F', NULL, 3.00, 'available', NULL, '2026-12-03 15:07:27');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `accommodation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `full_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `seen_by_customer` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `accommodation_id`, `user_id`, `full_name`, `contact_number`, `email`, `check_in`, `check_out`, `guests`, `status`, `seen_by_customer`, `created_at`) VALUES
(11, 4, 89, 'Daniel Pangalinan', '0978653235', 'daniel@123.local', '2026-12-06', '2026-12-06', 5, 'confirmed', 1, '2026-12-04 10:17:16'),
(12, 4, 84, 'James Pascual', '09461708835', 'james@123.local', '2026-12-07', '2026-12-07', 5, 'confirmed', 0, '2026-12-04 10:39:06'),
(14, 18, 89, 'Daniel Pangalinan', '0978653235', 'daniel@123.local', '2026-12-04', '2026-12-05', 5, 'pending', 1, '2026-12-04 10:44:58'),
(15, 18, 86, 'Alodia Perez', '09876532452', 'alodia@perez.local', '2026-12-08', '2026-12-09', 3, 'cancelled', 1, '2026-12-04 10:46:55'),
(16, 18, 84, 'James Pascual', '09461708835', 'james@123.local', '2026-12-08', '2026-12-09', 5, 'pending', 1, '2026-12-04 10:59:54');

-- --------------------------------------------------------

--
-- Table structure for table `resort_info`
--

CREATE TABLE `resort_info` (
  `info_key` varchar(50) NOT NULL,
  `info_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resort_info`
--

INSERT INTO `resort_info` (`info_key`, `info_value`) VALUES
('address', 'Sitio Paye, Lumaniag, Lian Batangas'),
('email', 'mervzbascuguin659@gmail.com'),
('hours', 'Daily: 1:00 AM - 11:00 PM\r\nFront desk open 24 hours'),
('phone', '+63 965 409 7404');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `contact_number`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'John Doe', '09785661244', 'john@doe.local', '7cf2db5ec261a0fa27a502d3196a6f60', 'customer', '2026-11-20 07:14:32'),
(2, 'Ada Lovelace', '09122997863', 'ada@love.yahoo', 'a1b8585122e1ad60623d6a74d3eb3b6a', 'customer', '2026-11-20 07:16:01'),
(84, 'James Pascual', '09461708835', 'james@123.local', '$2y$10$AQYn6kADbRR6v4tIMyUm7ONM4h5NSM2ngAyN7Fl4vtk8YDpIbbbie', 'customer', '2026-12-01 05:53:54'),
(85, 'Admin123', '09122551551', 'admin@mervz.local', '$2y$10$26FiosBiWIpaNEUKm.8t0.HhPUQtB4YbYSGr7cuArJMjF48kqct.C', 'admin', '2026-12-01 12:38:54'),
(86, 'Alodia Perez', '09876532452', 'alodia@perez.local', '$2y$10$EpYBJ2vwQlS8h4TczAH2Z.c7HRPsWw3cfY4J2B7myGqlVj/IGD5Sq', 'customer', '2026-12-02 12:39:20'),
(88, 'Alice Perez', '0978563215', 'alice@perez.local', '$2y$10$8KpmFu3OuOaBWbm7OIZ3POhk7wdzhuZUZWWbAIH340065nqjLW4Zq', 'customer', '2026-12-04 09:31:22'),
(89, 'Daniel Pangalinan', '0978653235', 'daniel@123.local', '$2y$10$zRTR6MVnjWNUyz8J6Gwg7.9X/kv0GA4Nze15oGkC5aIkE3lQvzW0i', 'customer', '2026-12-04 09:57:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accommodations`
--
ALTER TABLE `accommodations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resort_info`
--
ALTER TABLE `resort_info`
  ADD PRIMARY KEY (`info_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accommodations`
--
ALTER TABLE `accommodations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
