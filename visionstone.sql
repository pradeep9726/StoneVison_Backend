-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 09, 2026 at 09:45 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `visionstone`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_reports`
--

CREATE TABLE `ai_reports` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `stone_name` varchar(100) NOT NULL,
  `finish_type` varchar(50) DEFAULT NULL,
  `origin` varchar(100) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `worker_name` varchar(100) DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ai_reports`
--

INSERT INTO `ai_reports` (`id`, `user_id`, `user_email`, `stone_name`, `finish_type`, `origin`, `rating`, `worker_name`, `report_date`, `image_path`, `created_at`) VALUES
(9, 1, 'owner@email.com', 'Not Identified', 'Polished', 'Unknown', 5.1, 'iOS User', '2025-12-30', 'uploads/stone_69537bb0ee8b30.26739656.jpg', '2025-12-30 07:13:52'),
(10, 1, 'owner@email.com', 'Golden Spider Marble', 'Polished', 'Rajasthan, India', 10.0, 'iOS User', '2025-12-30', 'uploads/stone_69537c820f6391.78489463.jpg', '2025-12-30 07:17:22'),
(11, 1, 'owner@email.com', 'Not Identified', 'Polished', 'Unknown', 10.0, 'iOS User', '2025-12-30', 'uploads/stone_69537ee1726d25.81494116.jpg', '2025-12-30 07:27:29'),
(12, 1, 'owner@email.com', 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 7.9, 'iOS User', '2025-12-30', 'uploads/stone_69538b8ed0c053.80391383.jpg', '2025-12-30 08:21:34'),
(13, 1, 'unknown@email.com', 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 10.0, 'iOS User', '2025-12-30', 'uploads/stone_695390d56ba142.76703260.jpg', '2025-12-30 08:44:05'),
(14, 1, 'unknown@email.com', 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 5.8, 'iOS User', '2025-12-30', 'uploads/stone_6953911ee64bf5.99173770.jpg', '2025-12-30 08:45:18'),
(15, 1, NULL, 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 9.0, 'iOS User', '2025-12-30', 'uploads/stone_69539610f41259.24812019.jpg', '2025-12-30 09:06:25'),
(16, 1, NULL, 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 5.8, 'iOS User', '2025-12-31', 'uploads/stone_69548c26dc6820.39683963.jpg', '2025-12-31 02:36:22'),
(21, 1, NULL, 'Golden Spider Marble', 'Polished', 'Rajasthan, India', 10.0, 'Bhanu Prakash Reddy D', '2026-01-02', 'uploads/stone_69574a4546ecd.jpg', '2026-01-02 04:32:05'),
(22, 1, NULL, 'Steel Grey Granite', 'Polished', 'Tamil Nadu, India', 7.9, 'Bhanu Prakash Reddy D', '2026-01-02', 'uploads/stone_69574c92a9cfc.jpg', '2026-01-02 04:41:54'),
(23, 1, NULL, 'Golden Spider Marble', 'Polished', 'Rajasthan, India', 9.9, 'Bhanu Prakash Reddy', '2026-01-02', 'uploads/stone_695778bbc3835.jpg', '2026-01-02 07:50:19'),
(24, 1, NULL, 'White Makrana Marble', 'Polished', 'Makrana, Rajasthan', 10.0, 'Bhanu Prakash Reddy', '2026-01-02', 'uploads/stone_69578bea81798.jpg', '2026-01-02 09:12:10'),
(25, 1, NULL, 'White Makrana Marble', 'Polished', 'Makrana, Rajasthan', 10.0, 'Bhanu Prakash Reddy', '2026-01-03', 'uploads/stone_6958841427438.jpg', '2026-01-03 02:51:00'),
(26, 1, NULL, 'Not Identified', 'N/A', 'N/A', 0.0, 'Bhanu Prakash Reddy D', '2026-01-06', 'uploads/stone_695c94c57e760.jpg', '2026-01-06 04:51:17'),
(28, 1, NULL, 'Ruby Red Granite', 'Polished', 'Karnataka, India', 9.1, 'Bhanu Prakash Reddy Desu', '2026-01-08', 'uploads/stone_695f19fc1ce8e.jpg', '2026-01-08 02:44:12'),
(29, 1, NULL, 'Steel Grey Granite', 'Polished', 'Andhra Pradesh, India', 10.0, 'Bhanu Prakash Reddy Desu', '2026-01-08', 'uploads/stone_695f1a231d081.jpg', '2026-01-08 02:44:51'),
(30, 1, NULL, 'Golden Spider Marble', 'Polished', 'Greece, Balkans', 7.1, 'Bhanu Prakash Reddy Desu', '2026-01-08', 'uploads/stone_695f1a2de2b20.jpg', '2026-01-08 02:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `inventories`
--

CREATE TABLE `inventories` (
  `id` int(11) NOT NULL,
  `stone_type` varchar(120) NOT NULL,
  `size` varchar(120) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventories`
--

INSERT INTO `inventories` (`id`, `stone_type`, `size`, `quantity`, `location`, `photo`, `created_at`) VALUES
(5, 'black', '10*10', 30, 'juturu', 'inv_1767003226_7899.jpg', '2025-12-29 10:13:46'),
(7, 'Green ruby', '15*14', 100, 'TDP', 'inv_1767148540_9766.jpg', '2025-12-31 02:35:40'),
(8, 'Golden Spider', '7*9', 68, 'Tdp', 'inv_1767328080_3192.jpg', '2026-01-02 04:28:00'),
(9, 'White Makrana', '7*9', 130, 'tdp', 'inv_1767409187_1946.jpg', '2026-01-03 02:59:47');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `owner_id`, `title`, `message`, `image_path`, `is_read`, `created_at`) VALUES
(15, 1, 'New Work Update', 'Bhanu Prakash Reddy submitted update: Completed ', 'update_1767839594.jpg', 1, '2026-01-08 08:03:14'),
(16, 1, 'New Work Update', 'Bhanu Prakash Reddy submitted update: Completed ', 'update_1767840085.jpg', 1, '2026-01-08 08:11:25');

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` int(11) NOT NULL,
  `shipment_id` varchar(20) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `delivery_location` varchar(100) NOT NULL,
  `status` enum('In Transit','Out for Delivery','Completed') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipments`
--

INSERT INTO `shipments` (`id`, `shipment_id`, `customer_name`, `delivery_location`, `status`, `created_at`) VALUES
(1, '12345', 'Bhanu', 'Tadipatri', 'In Transit', '2025-12-29 11:01:07'),
(2, '645879', 'Rajesh', 'Banglore', 'Completed', '2025-12-30 03:06:44'),
(3, '6789', 'Shakthi', 'Chennai', 'Out for Delivery', '2026-01-03 02:58:43'),
(4, '123', 'Babu', 'Chennai', 'In Transit', '2026-01-05 05:27:40'),
(5, '799523', 'Radha Krishna', 'Kerala', 'Completed', '2026-01-08 02:34:17'),
(6, '99594', 'Raghu ram', 'Kurnool', 'Completed', '2026-01-08 02:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `site_location` varchar(255) DEFAULT NULL,
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `assigned_date` datetime DEFAULT current_timestamp(),
  `worker_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `site_location`, `status`, `assigned_date`, `worker_id`, `owner_id`) VALUES
(4, 'Cutting', 'Cut ', '4', 'Completed', '2025-12-31 13:04:34', 3, 1),
(5, 'Polishing ', 'Polish', '4', 'Completed', '2025-12-31 13:36:40', 3, 1),
(6, 'Gh', 'BBC', '5', 'Completed', '2025-12-31 13:49:08', 3, 1),
(7, 'Ffgb', 'CBDT', '5', 'Completed', '2025-12-31 14:21:08', 3, 1),
(8, 'Fsc', 'DDC', '5', 'Completed', '2025-12-31 14:29:26', 3, 1),
(9, '236', '14	', '5', 'Completed', '2025-12-31 14:39:33', 3, 1),
(10, 'Regyularn', 'Yn', '4', 'Completed', '2026-01-02 08:01:08', 3, 1),
(11, 'Polishing', 'Polish ache se kar', '4', 'Completed', '2026-01-02 15:11:08', 6, 1),
(12, 'Cutting', 'Do the work	', '5', 'Completed', '2026-01-03 08:20:04', 6, 1),
(13, 'Cutting', 'Cut 7*9 size', '4', 'Completed', '2026-01-03 08:26:55', 6, 1),
(14, 'Dealer', 'Ready to deal', '4', 'Pending', '2026-01-05 11:01:32', 6, 1),
(15, 'Cut red ruby 5*9', '3cm width \n', '4', 'Pending', '2026-01-05 13:03:09', 6, 1),
(16, 'Cutting ', 'Cut red ruby (15*16)', '4', 'Completed', '2026-01-08 08:02:26', 7, 1),
(17, 'Cutting ', 'Cut red ruby(15*15)', '7', 'Completed', '2026-01-08 08:10:38', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('Worker','Owner') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `mobile`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Bhanu Prakash Reddy Desu', '7995239840', 'bhanuprakashreddyd155@gmail.com', '1234', 'Owner', '2025-12-23 07:19:05'),
(2, 'worker', '7569239840', 'test@gmail.com', '1234', 'Worker', '2025-12-23 08:01:30'),
(3, 'Jithu ', '8705977795', 'jithu@gmail.com', '1234', 'Worker', '2025-12-29 08:06:57'),
(4, 'bhanu ', '1234567890', 'nsys@gmail.com', '1234', 'Worker', '2025-12-29 08:35:04'),
(5, 'Gopal', '9876543210', 'gopal12@gmail.com', '1234', 'Worker', '2026-01-02 03:52:08'),
(6, 'Dil Basha k', '7013362844', 'dillu@gmail.com', '1234', 'Worker', '2026-01-02 09:40:10'),
(7, 'Bhanu Prakash Reddy', '8186833689', 'bhanuprakashreddy@gmail.com', 'Chintu_155', 'Worker', '2026-01-08 02:31:01');

-- --------------------------------------------------------

--
-- Stand-in structure for view `workers_list`
-- (See below for the actual view)
--
CREATE TABLE `workers_list` (
`id` int(11)
,`full_name` varchar(100)
,`mobile` varchar(15)
);

-- --------------------------------------------------------

--
-- Table structure for table `work_sites`
--

CREATE TABLE `work_sites` (
  `id` int(11) NOT NULL,
  `site_name` varchar(120) NOT NULL,
  `address` varchar(255) NOT NULL,
  `supervisor_name` varchar(100) DEFAULT NULL,
  `supervisor_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_sites`
--

INSERT INTO `work_sites` (`id`, `site_name`, `address`, `supervisor_name`, `supervisor_phone`, `created_at`) VALUES
(4, 'Factory', 'Behind Siva prakash weigh Bridge, Nandyal Road, Tadipatri,515411', 'Bhanu', '7995239840', '2025-12-29 05:07:10'),
(5, 'Quarry', 'Chukkaluru, Tadipatri Road,515411', 'Siva Prakash Reddy', '9000028092', '2025-12-29 07:37:23'),
(6, 'Inventory', 'Beside Watertank, Juturu, 515445', 'Rama Narayana Reddy', '9959463689', '2025-12-30 08:18:05'),
(7, 'Factory(kanigiri)', 'Kanigiri main road, Andhra Pradesh', 'Rahul Sreedhar', '7731823690', '2026-01-08 02:35:56'),
(8, 'Inventory II', 'Tadipatri, behind MK fuel pump', 'Manohar Ambati', '7569239840', '2026-01-08 02:43:14');

-- --------------------------------------------------------

--
-- Table structure for table `work_updates`
--

CREATE TABLE `work_updates` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `owner_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `work_updates`
--

INSERT INTO `work_updates` (`id`, `task_id`, `worker_id`, `remarks`, `image_path`, `created_at`, `owner_id`) VALUES
(5, 4, 3, 'Done', 'update_1767166505.jpg', '2025-12-31 13:05:05', 1),
(6, 5, 3, 'Done', 'update_1767168509.jpg', '2025-12-31 13:38:29', 1),
(7, 6, 3, 'Dace’s', 'update_1767169173.jpg', '2025-12-31 13:49:33', 1),
(8, 7, 3, 'Sdxx', 'update_1767171092.jpg', '2025-12-31 14:21:32', 1),
(9, 9, 3, 'Dfc', 'update_1767172482.jpg', '2025-12-31 14:44:43', 1),
(10, 8, 3, 'Six', 'update_1767172492.jpg', '2025-12-31 14:44:52', 1),
(11, 10, 3, 'Done', 'update_1767321193.jpg', '2026-01-02 08:03:13', 1),
(12, 11, 6, 'Done', 'update_1767407963.jpg', '2026-01-03 08:09:23', 1),
(13, 12, 6, 'Completed	', 'update_1767408884.jpg', '2026-01-03 08:24:44', 1),
(14, 13, 6, 'Completed', 'update_1767409056.jpg', '2026-01-03 08:27:36', 1),
(15, 16, 7, 'Completed ', 'update_1767839594.jpg', '2026-01-08 08:03:14', 1),
(16, 17, 7, 'Completed ', 'update_1767840085.jpg', '2026-01-08 08:11:25', 1);

-- --------------------------------------------------------

--
-- Structure for view `workers_list`
--
DROP TABLE IF EXISTS `workers_list`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `workers_list`  AS SELECT `users`.`id` AS `id`, `users`.`full_name` AS `full_name`, `users`.`mobile` AS `mobile` FROM `users` WHERE `users`.`role` = 'Worker' ORDER BY `users`.`id` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_reports`
--
ALTER TABLE `ai_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_email` (`user_email`);

--
-- Indexes for table `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `worker_id` (`worker_id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mobile` (`mobile`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `work_sites`
--
ALTER TABLE `work_sites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `work_updates`
--
ALTER TABLE `work_updates`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_reports`
--
ALTER TABLE `ai_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `work_sites`
--
ALTER TABLE `work_sites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `work_updates`
--
ALTER TABLE `work_updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
