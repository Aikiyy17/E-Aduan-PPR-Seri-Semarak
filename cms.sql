-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 09:30 AM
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
-- Database: `cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(250) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(250) NOT NULL,
  `updationDate` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `status` enum('active','inactive') DEFAULT 'inactive'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `updationDate`, `role`, `status`) VALUES
(12, 'admin123', 'alif8gaming@gmail.com', '$2y$10$TOvQMjtGLKH0J67AhHdp.uYEB8YF4T63arFyQBcAJ77jd2rdB3FFy', '2025-11-10 16:12:01', 'Super Admin', 'active'),
(18, 'admin1', 'alif9gaming@gmail.com', '$2y$10$A.1RfRHgHatVAMbqFEwo5OQUaCeONfoMxPzlwC5tnhUcZvlhBBdAS', '2025-11-11 16:22:01', 'admin', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_posted` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `description`, `image`, `date_posted`) VALUES
(1, 'Announcement Update!', 'Complaint System will now have an announcement page where resident will be able to see new updates or event that will comes!', 'announcement1st.jpg', '2025-10-26');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `categoryName` varchar(255) NOT NULL,
  `categoryDescription` longtext NOT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `categoryName`, `categoryDescription`, `creationDate`, `updationDate`) VALUES
(1, 'Water Supply', '', '2025-10-23 17:09:37', ''),
(2, 'Electricity', '', '2025-10-23 17:09:37', ''),
(3, 'Road Damage', '', '2025-10-23 17:09:37', ''),
(4, 'Waste Management', '', '2025-10-23 17:09:37', ''),
(5, 'Noise Complaint', '', '2025-10-23 17:09:37', ''),
(6, 'Public Safety', '', '2025-10-23 17:09:37', '');

-- --------------------------------------------------------

--
-- Table structure for table `complaintremark`
--

CREATE TABLE `complaintremark` (
  `id` int(11) NOT NULL,
  `complaintNumber` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `remark` mediumtext NOT NULL,
  `remarkDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

CREATE TABLE `state` (
  `id` int(11) NOT NULL,
  `stateName` varchar(255) NOT NULL,
  `stateDescription` tinytext NOT NULL,
  `postingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`id`, `stateName`, `stateDescription`, `postingDate`, `updationDate`) VALUES
(1, 'Johor', '', '2025-10-23 17:20:04', ''),
(2, 'Kedah', '', '2025-10-23 17:20:04', ''),
(3, 'Kelantan', '', '2025-10-23 17:20:04', ''),
(4, 'Melaka', '', '2025-10-23 17:20:04', ''),
(5, 'Negeri Sembilan', '', '2025-10-23 17:20:04', ''),
(6, 'Pahang', '', '2025-10-23 17:20:04', ''),
(7, 'Perak', '', '2025-10-23 17:20:04', ''),
(8, 'Perlis', '', '2025-10-23 17:20:04', ''),
(9, 'Pulau Pinang', '', '2025-10-23 17:20:04', ''),
(10, 'Sabah', '', '2025-10-23 17:20:04', ''),
(11, 'Sarawak', '', '2025-10-23 17:20:04', ''),
(12, 'Selangor', '', '2025-10-23 17:20:04', ''),
(13, 'Terengganu', '', '2025-10-23 17:20:04', ''),
(14, 'Wilayah Persekutuan Kuala Lumpur', '', '2025-10-23 17:20:04', ''),
(15, 'Wilayah Persekutuan Labuan', '', '2025-10-23 17:20:04', ''),
(16, 'Wilayah Persekutuan Putrajaya', '', '2025-10-23 17:20:04', '');

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `id` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL,
  `subcategory` varchar(255) NOT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`id`, `categoryid`, `subcategory`, `creationDate`, `updationDate`) VALUES
(1, 1, 'Water Disruption', '2025-10-23 17:22:40', ''),
(2, 1, 'Low Pressure', '2025-10-23 17:22:40', ''),
(3, 2, 'Street Light Outage', '2025-10-23 17:22:40', ''),
(4, 2, 'Power Surge', '2025-10-23 17:22:40', ''),
(5, 3, 'Potholes', '2025-10-23 17:22:40', ''),
(6, 3, 'Broken Sidewalk', '2025-10-23 17:22:40', ''),
(7, 4, 'Garbage Not Collected', '2025-10-23 17:22:40', ''),
(8, 4, 'Overflowing Bins', '2025-10-23 17:22:40', '');

-- --------------------------------------------------------

--
-- Table structure for table `tblcomplaints`
--

CREATE TABLE `tblcomplaints` (
  `complaintNumber` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `subcategory` varchar(255) NOT NULL,
  `complaintType` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `noc` varchar(255) NOT NULL,
  `complaintDetails` mediumtext NOT NULL,
  `complaintFile` varchar(255) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT NULL,
  `lastUpdationDate` datetime DEFAULT NULL,
  `Block` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcomplaints`
--

INSERT INTO `tblcomplaints` (`complaintNumber`, `userId`, `category`, `subcategory`, `complaintType`, `state`, `noc`, `complaintDetails`, `complaintFile`, `regDate`, `status`, `lastUpdationDate`, `Block`) VALUES
(1, 1, '0', 'Water Disruption', 'Complaint', 'Selangor', 'No water for 3 days', 'There has been no water supply in our area since Monday. Please investigate urgently.', 'sample.jpg', '2025-10-23 17:22:54', 'closed', '2025-10-28 11:18:07', NULL),
(2, 2, 'Water Supply', 'Water Disruption', 'General Query', 'Negeri Sembilan', 'Test', 'test', 'ipad 3.jpg', '2025-10-23 23:42:29', 'closed', '2025-11-08 22:42:54', NULL),
(3, 2, 'Water Supply', 'Water Disruption', 'General Query', '', 'Test', 'tesdafd', 'localz.png', '2025-11-05 08:34:56', NULL, NULL, 'E'),
(4, 2, 'Electricity', 'Power Surge', ' Complaint', '', 'Test23', 'teadsasd', 'localz.png', '2025-11-05 08:43:07', 'pending', '2025-11-08 22:43:10', 'D');

-- --------------------------------------------------------

--
-- Table structure for table `tblservicerequests`
--

CREATE TABLE `tblservicerequests` (
  `requestNumber` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `serviceCategory` varchar(100) NOT NULL,
  `subcategory` varchar(100) DEFAULT NULL,
  `requestType` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `requestFile` varchar(255) DEFAULT NULL,
  `regDate` datetime DEFAULT current_timestamp(),
  `lastUpdationDate` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblservicerequests`
--

INSERT INTO `tblservicerequests` (`requestNumber`, `userId`, `serviceCategory`, `subcategory`, `requestType`, `state`, `description`, `requestFile`, `regDate`, `lastUpdationDate`, `status`) VALUES
(3, 2, 'IT Support', 'WIFI PROBLEM', 'Urgent', 'Selangor', 'TEST', 'Huawei Flowchart.drawio.png', '2025-10-24 17:07:14', '2025-10-28 11:22:34', 'closed');

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `userip` binary(16) NOT NULL,
  `loginTime` timestamp NOT NULL DEFAULT current_timestamp(),
  `logout` varchar(255) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(1, 0, 'john@gmail.com', 0x3a3a3100000000000000000000000000, '2020-05-08 06:14:43', '', 0),
(2, 1, 'john@gmail.com', 0x3a3a3100000000000000000000000000, '2020-05-08 06:14:50', '08-05-2020 07:44:51 PM', 1),
(3, 1, 'john@gmail.com', 0x3a3a3100000000000000000000000000, '2020-05-08 06:16:30', '', 1),
(4, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-21 08:58:02', '', 1),
(5, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-21 09:01:29', '', 1),
(6, 0, 'Aliff Redzuan', 0x3a3a3100000000000000000000000000, '2025-10-22 06:18:04', '', 0),
(7, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-22 06:18:51', '', 1),
(8, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-23 16:41:28', '', 1),
(9, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-23 16:59:02', '', 0),
(10, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-23 16:59:14', '', 0),
(11, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-23 16:59:22', '', 1),
(12, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-24 09:06:35', '', 1),
(13, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-25 08:47:30', '', 1),
(14, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-26 03:45:47', '', 0),
(15, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-26 03:45:52', '', 1),
(16, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-26 11:50:34', '', 1),
(17, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-27 13:05:51', '', 1),
(18, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-27 19:03:40', '', 1),
(19, 0, 'admin', 0x3a3a3100000000000000000000000000, '2025-10-30 20:17:48', '', 0),
(20, 0, 'admin1', 0x3a3a3100000000000000000000000000, '2025-10-30 20:17:52', '', 0),
(21, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-31 04:18:45', '', 0),
(22, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-31 04:19:08', '', 0),
(23, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-10-31 04:20:24', '', 1),
(24, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-02 13:46:37', '', 0),
(25, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-05 08:11:02', '', 1),
(26, 0, 'admin1', 0x3a3a3100000000000000000000000000, '2025-11-05 13:13:04', '', 0),
(27, 0, 'admin123', 0x3a3a3100000000000000000000000000, '2025-11-05 13:13:39', '', 0),
(28, 0, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-08 14:46:33', '', 0),
(29, 2, 'stormie8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-08 14:47:00', '', 1),
(30, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:07:11', '', 0),
(31, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:07:32', '', 0),
(32, 0, 'alif8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:08:14', '', 0),
(33, 0, 'alif8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:10:44', '', 0),
(34, 0, 'alif8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:10:47', '', 0),
(35, 9, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:10:58', '', 1),
(36, 10, 'alif8gaming@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:22:12', '', 1),
(37, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:31:44', '', 0),
(38, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:31:54', '', 0),
(39, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:32:10', '', 0),
(40, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:32:16', '', 0),
(41, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:32:29', '', 0),
(42, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:32:39', '', 0),
(43, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:32:47', '', 0),
(44, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:33:00', '', 0),
(45, 0, 'aliff8work@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:33:20', '', 0),
(46, 10, 'alif8gaming@gmail.com', 0x3a3a3100000000000000000000000000, '2025-11-11 03:33:31', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `userEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `contactNo` bigint(11) DEFAULT NULL,
  `address` tinytext DEFAULT NULL,
  `pincode` int(6) DEFAULT NULL,
  `userImage` varchar(255) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(1) NOT NULL,
  `Block` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `userEmail`, `password`, `contactNo`, `address`, `pincode`, `userImage`, `regDate`, `status`, `Block`) VALUES
(1, 'John Smith', 'john@gmail.com', '202cb962ac59075b964b07152d234b70', 9999999999, NULL, NULL, NULL, '2020-05-08 06:16:22', 1, NULL),
(2, 'Aliff Redzuan', 'stormie8work@gmail.com', 'a88c8d0a64bce4094ee92e2c519db8d4', 172101885, 'LOT 36 KAMPUNG JIBOI AMPANGAN', 70400, NULL, '2025-10-21 08:57:06', 1, 'E'),
(4, '', 'alif9gaming@gmail.com', 'abe45d28281cfa2a4201c9b90a143095', 172101885, '', 0, NULL, '2025-11-03 13:51:14', 1, NULL),
(10, 'Muhammad Aliff Redzuan', 'alif8gaming@gmail.com', '$2y$10$Nj/RYQWuRggUKBdhDhg6iOZUudvEielxH9dvLcd0OMvBYaVP49hoi', 172101885, 'LOT 36 KAMPUNG JIBOI AMPANGAN', 70400, NULL, '2025-11-11 03:22:04', 1, 'A');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaintremark`
--
ALTER TABLE `complaintremark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblcomplaints`
--
ALTER TABLE `tblcomplaints`
  ADD PRIMARY KEY (`complaintNumber`);

--
-- Indexes for table `tblservicerequests`
--
ALTER TABLE `tblservicerequests`
  ADD PRIMARY KEY (`requestNumber`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `complaintremark`
--
ALTER TABLE `complaintremark`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblcomplaints`
--
ALTER TABLE `tblcomplaints`
  MODIFY `complaintNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblservicerequests`
--
ALTER TABLE `tblservicerequests`
  MODIFY `requestNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblservicerequests`
--
ALTER TABLE `tblservicerequests`
  ADD CONSTRAINT `tblservicerequests_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
