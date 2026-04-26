-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 04:07 PM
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
-- Database: `dream_job`
--

-- --------------------------------------------------------

--
-- Table structure for table `software_engineer_apps`
--

CREATE TABLE `software_engineer_apps` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `years_experience` int(11) NOT NULL,
  `certifications` varchar(255) DEFAULT NULL,
  `highest_degree` varchar(100) DEFAULT NULL,
  `preferred_specialization` varchar(100) DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `software_engineer_apps`
--

INSERT INTO `software_engineer_apps` (`id`, `first_name`, `last_name`, `email`, `phone`, `years_experience`, `certifications`, `highest_degree`, `preferred_specialization`, `date_added`) VALUES
(1, 'Jamivea', 'Cachero', 'jami@email.com', '09123456789', 4, 'Certificate of Honesty', 'BS Computer Science', 'Frontend', '2026-04-26 14:03:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `software_engineer_apps`
--
ALTER TABLE `software_engineer_apps`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `software_engineer_apps`
--
ALTER TABLE `software_engineer_apps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
