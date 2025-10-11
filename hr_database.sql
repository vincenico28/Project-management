-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 11, 2025 at 07:49 AM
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
-- Database: `hr_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(255) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `level` varchar(255) DEFAULT NULL,
  `expertise` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dept_id`, `dept_name`, `staff_id`, `role`, `level`, `expertise`) VALUES
(1, 'Doctor Department', 12, 'Doctor', 'Specialist', 'Internal Medicine'),
(2, 'Doctor Department', 1, 'Doctor', 'Specialist', 'Internal Medicine'),
(3, 'HR Department', 10, 'HR', 'HR Manager', 'Payroll'),
(4, 'Doctor Department', 9, 'Doctor', 'Department Head', 'Internal Medicine');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `category`, `url`, `created_at`) VALUES
(1, 'Orientation', 'https://www.hipaaguide.net/mandatory-compliance-training-for-healthcare/', '2025-10-10 17:14:53');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(60) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `middlename` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `gender` varchar(30) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `username`, `password`, `firstname`, `middlename`, `lastname`, `email`, `birthdate`, `address`, `contact_number`, `gender`, `img`) VALUES
(1, 'Francis', '', 'Francis', 'James', 'Viray', 'FV@gmail.com', '2025-10-03', 'Caloocan CIty', '09123456789', 'Male', 'admin/images/1759681363_FLAMINGO.jpg'),
(2, 'Binsoy', '', 'Vince', 'Nico', 'Escala', 'VinceNico28@gmail.com', '2004-08-28', 'Quezon City', '09123456789', 'Male', 'admin/images/mvv.jpg'),
(7, 'Bella', '', 'Arabella', 'Grace', 'Lampa', 'Lampa@gmail.com', '2004-10-23', 'Quezon City', '2147483647', 'Female', 'admin/images/def.jpg'),
(8, 'Deyb', '', 'Dave', 'Andrew', 'Luna', 'Luna@gmail.com', '2025-10-03', 'Caloocan CIty', '09678912345', 'Male', 'admin/images/hospitalBG.jpg'),
(9, 'Rzy', '', 'Zyberd', 'Ritch', 'Roche', '123@gmail.com', '2025-10-01', 'Caloocan CIty', '09987654321', 'Male', 'images/1760006850_hospitalBG.jpg'),
(10, 'Hi', '', 'Ho', 'Hi', 'Ha', 'huh@gmail.com', '2025-10-10', 'Quezon City', '09123456789', 'Female', 'images/1760019489_hospitalBG.jpg'),
(11, 'aw', '', 'aw', 'aw', 'aw', 'Arabella@gmail.com', '2025-10-02', 'Caloocan CIty', '09123456789', 'Female', 'images/1760019990_mvv.jpg'),
(12, 'd', '$2y$10$n9cKAr5M8Z6vhylkyU0DTegJO.qucZaGtJLJdczk6jN/yTVXx0jiu', 'd', 'd', 'd', 'huh@gmail.com', '2025-10-03', 'Caloocan CIty', '09123456789', 'Female', 'images/def.png');

-- --------------------------------------------------------

--
-- Table structure for table `success`
--

CREATE TABLE `success` (
  `success_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `potential` varchar(255) DEFAULT NULL,
  `performance` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `success`
--

INSERT INTO `success` (`success_id`, `staff_id`, `potential`, `performance`) VALUES
(1, 1, 'Outstanding Potential', 'Outstanding Performance'),
(2, 2, 'Outstanding Potential', 'Good Performance');

-- --------------------------------------------------------

--
-- Table structure for table `training`
--

CREATE TABLE `training` (
  `id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training`
--

INSERT INTO `training` (`id`, `category`, `url`, `created_at`) VALUES
(1, 'Data Privacy', 'https://aim.edu/programs/data-protection-officer-executive-certificate-program/', '2025-10-11 00:13:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'Admin', '', 'Adminpass1', 'admin'),
(2, 'user', 'user@gmail.com', 'Userpass1', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dept_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `success`
--
ALTER TABLE `success`
  ADD PRIMARY KEY (`success_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `training`
--
ALTER TABLE `training`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `success`
--
ALTER TABLE `success`
  MODIFY `success_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `training`
--
ALTER TABLE `training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `department`
--
ALTER TABLE `department`
  ADD CONSTRAINT `department_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `success`
--
ALTER TABLE `success`
  ADD CONSTRAINT `success_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
