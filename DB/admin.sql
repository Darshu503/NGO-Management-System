-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2023 at 08:34 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_mst`
--

CREATE TABLE `admin_mst` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `pwd` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_mst`
--

INSERT INTO `admin_mst` (`id`, `name`, `email`, `mobile`, `pwd`) VALUES
(1, 'Darshan', 'darshan@gmail.com', '8905112286', 'darshan123'),
(2, 'krishna', 'krishna@gmail.com', '8976453532', 'krishna123');

-- --------------------------------------------------------

--
-- Table structure for table `contact_mst`
--

CREATE TABLE `contact_mst` (
  `c_id` int(100) NOT NULL,
  `cname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_mst`
--

INSERT INTO `contact_mst` (`c_id`, `cname`, `email`, `subject`, `message`) VALUES
(2, 'Manan', 'manan@gmail.com', 'testing', 'xyz'),
(4, 'krishna', 'krishna@gmail.com', 'testing', 'nice work'),
(5, 'krishna', 'krishna@gmail.com', 'testing', 'nice work'),
(6, 'Darshan', 'darshan@gmail.com', 'participating', 'I wanna be the part of your ngo');

-- --------------------------------------------------------

--
-- Table structure for table `donation_mst`
--

CREATE TABLE `donation_mst` (
  `d_id` int(100) NOT NULL,
  `dname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` varchar(255) NOT NULL,
  `amt` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation_mst`
--

INSERT INTO `donation_mst` (`d_id`, `dname`, `email`, `message`, `amt`) VALUES
(1, 'Darshan', 'darshan@gmail.com', 'just for testing', '5000'),
(2, 'Darshu', 'darshu@gmail.com', 'just for testing', '10000'),
(3, 'Darshan', 'darshan@gmail.com', 'testing', '10000'),
(4, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(5, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(6, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(7, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(8, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(9, 'Adi', 'adi@gmail.com', 'just testing', '100000'),
(10, 'krishu', 'krishna@gmail.com', 'nice work', '500000'),
(11, 'krishu', 'krishna@gmail.com', 'nice work', '500000'),
(12, 'Dhruv', 'dhruv@gmail.com', 'nice work', '5000');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_mst`
--

CREATE TABLE `volunteer_mst` (
  `v_id` int(100) NOT NULL,
  `vname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `bod` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer_mst`
--

INSERT INTO `volunteer_mst` (`v_id`, `vname`, `email`, `mobile`, `bod`, `gender`, `address`) VALUES
(3, 'Darshan', 'darshan@gmail.com', '8905112286', '2003-03-05', 'Male', 'karelibag vadodara Gujarat'),
(4, 'Adi', 'adi@gmail.com', '7894564132', '2003-02-13', 'Female', 'manjalpur vadodara Gujarat'),
(6, 'Adi', 'adi@gmail.com', '7894654798', '2003-08-18', 'Male', 'manjalpur vadodara Gujarat'),
(7, 'Adi', 'adi@gmail.com', '7894654798', '2003-08-18', 'Male', 'manjalpur vadodara Gujarat'),
(8, 'Manan', 'manan@gmail.com', '7894561235', '2002-02-27', 'Male', 'wagodiya road vadodara'),
(9, 'krishna', 'krishna@gmail.com', '7945654162', '2001-06-06', 'Female', 'karelibag vadodara'),
(10, 'Darshu', 'darshu@gmail.com', '7897546794', '2003-03-05', 'Male', 'vododara'),
(11, 'Darshu', 'darshu@gmail.com', '7897546794', '2003-03-05', 'Male', 'vododara'),
(12, 'parth', 'parth@gmail.com', '7894613495', '2003-06-05', 'Male', 'Godhara'),
(13, 'Darshu', 'darshu@gmail.com', '8902562645', '2003-03-05', 'Male', 'vododara'),
(14, 'Darshu', 'darshu@gmail.com', '7897546794', '2003-03-05', 'Male', 'vododara'),
(15, 'Darshu', 'darshu@gmail.com', '7897546794', '2003-03-05', 'Male', 'vododara'),
(16, 'Meet', 'meet@gmail.com', '7894612321', '2003-02-27', 'Male', 'Wagodiya Vadodara Gujarat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_mst`
--
ALTER TABLE `admin_mst`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_mst`
--
ALTER TABLE `contact_mst`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `donation_mst`
--
ALTER TABLE `donation_mst`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `volunteer_mst`
--
ALTER TABLE `volunteer_mst`
  ADD PRIMARY KEY (`v_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_mst`
--
ALTER TABLE `admin_mst`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_mst`
--
ALTER TABLE `contact_mst`
  MODIFY `c_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `donation_mst`
--
ALTER TABLE `donation_mst`
  MODIFY `d_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `volunteer_mst`
--
ALTER TABLE `volunteer_mst`
  MODIFY `v_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
