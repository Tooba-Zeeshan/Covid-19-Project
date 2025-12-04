-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2025 at 11:02 AM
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
-- Database: `covid_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `cnic` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `address` text NOT NULL,
  `Status` enum('Approved','Not Approved') NOT NULL DEFAULT 'Not Approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `test_result` varchar(50) DEFAULT NULL,
  `test_report` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospital_vaccines`
--

CREATE TABLE `hospital_vaccines` (
  `id` int(11) NOT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `vaccine_id` int(11) DEFAULT NULL,
  `availability` enum('available','not available') DEFAULT 'not available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospital_vaccines`
--

INSERT INTO `hospital_vaccines` (`id`, `hospital_id`, `vaccine_id`, `availability`) VALUES
(1, 9, 6, 'available'),
(2, 9, 7, 'available'),
(3, 9, 8, 'not available'),
(4, 9, 9, 'not available'),
(5, 9, 10, 'not available'),
(6, 9, 11, 'not available'),
(7, 9, 12, 'not available'),
(8, 9, 13, 'not available');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` enum('admin','patient','hospital') DEFAULT NULL,
  `Contact_no` varchar(30) NOT NULL,
  `City` varchar(30) NOT NULL,
  `Area` varchar(30) NOT NULL,
  `Address` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Approved','Not Approved') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `image`, `role`, `Contact_no`, `City`, `Area`, `Address`, `created_at`, `status`) VALUES
(8, 'admin', 'admin@gmail.com', '$2y$10$6Zib/fmifyUU/9OTH56sYuq..rc2qHF9fdtdRn6loDy91GelQYeJS', 'avatar.png', 'admin', '', '', '', '', '2025-09-05 08:36:03', 'Approved'),
(9, 'jinnah', 'agha@gmail.com', '$2y$10$OVvCNg0O6Qc72qdl2/PKv.v/c308vWHKo.lDTbgNHV8kLbidvA8a2', 'avatar.png', 'hospital', '031223233', 'Karachi', 'abcd', 'abc', '2025-09-05 08:36:42', 'Approved'),
(10, 'hayan', 'toobazeeshan9@gmail.com', '$2y$10$7m1DDOeH4JVlorWrzr0EfeAEiDbzrtJr3pbO5oZTqsQf8UfEWyGri', 'avatar.png', 'patient', '', '', '', '', '2025-09-05 08:37:09', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `name`, `description`, `created_at`) VALUES
(6, 'Pfizer-BioNTech', 'An mRNA COVID-19 vaccine, two doses, high efficacy.', '2025-09-05 08:39:15'),
(7, 'Moderna', 'Another mRNA vaccine, similar to Pfizer, two doses.', '2025-09-05 08:39:15'),
(8, 'Johnson & Johnson', 'Single-dose viral vector vaccine.', '2025-09-05 08:39:15'),
(9, 'Sinopharm', 'Inactivated virus vaccine developed in China, two doses.', '2025-09-05 08:39:15'),
(10, 'Sinovac', 'Another inactivated virus vaccine from China, two doses.', '2025-09-05 08:39:15'),
(11, 'AstraZeneca', 'Viral vector vaccine developed with Oxford, two doses.', '2025-09-05 08:39:15'),
(12, 'Covaxin', 'India’s inactivated virus vaccine developed by Bharat Biotech, two doses.', '2025-09-05 08:39:15'),
(13, 'Sputnik V', 'Russian viral vector vaccine, two doses.', '2025-09-05 08:39:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`),
  ADD KEY `vaccine_id` (`vaccine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`);

--
-- Constraints for table `hospital_vaccines`
--
ALTER TABLE `hospital_vaccines`
  ADD CONSTRAINT `hospital_vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `hospital_vaccines_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
