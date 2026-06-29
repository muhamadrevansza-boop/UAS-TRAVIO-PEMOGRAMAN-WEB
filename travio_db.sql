-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2026 at 04:13 PM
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
-- Database: `travio_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_code` varchar(20) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `package_id` varchar(10) NOT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `travel_date` date NOT NULL,
  `jumlah_tamu` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `catatan_khusus` text DEFAULT NULL,
  `total_harga` int(10) UNSIGNED NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `img` varchar(100) NOT NULL,
  `flag` varchar(100) NOT NULL,
  `country` varchar(50) NOT NULL,
  `category` enum('Beach','Nature','Culture','City') NOT NULL,
  `price` int(10) UNSIGNED NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `description` text NOT NULL,
  `duration` varchar(20) NOT NULL,
  `best_season` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `name`, `img`, `flag`, `country`, `category`, `price`, `rating`, `description`, `duration`, `best_season`, `created_at`, `updated_at`) VALUES
('D01', 'Bali, Indonesia', 'bali.jpg', 'indonesia.png', 'Indonesia', 'Beach', 1200, 4.8, 'Tropical paradise known for its vibrant arts, waterfalls, rice paddies, and stunning beaches.', '4 Days', 'Apr – Oct', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D02', 'Kyoto, Jepang', 'jepang.jpeg', 'jepang.png', 'Jepang', 'Culture', 2100, 4.9, 'Ancient capital filled with over 2,000 temples, traditional tea houses and cherry blossom parks.', '5 Days', 'Mar – May', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D03', 'Seoul, Korea Selatan', 'korsel.jpg', 'korsel.png', 'Korea Selatan', 'City', 1850, 4.7, 'Dynamic metropolis blending K-pop culture, palaces, hi-tech neighborhoods and street food.', '6 Days', 'Sep – Nov', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D04', 'Bangkok, Thailand', 'bangkok.jpg', 'thai.png', 'Thailand', 'Culture', 980, 4.6, 'City of temples and street food, famous for its ornate shrines and vibrant nightlife.', '3 Days', 'Nov – Feb', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D05', 'Raja Ampat, Papua', 'ra1.jpg', 'indonesia.png', 'Indonesia', 'Nature', 3200, 5.0, 'World-class diving destination with the planet\'s highest marine biodiversity.', '7 Days', 'Oct – Apr', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D06', 'New York, USA', 'newyork.jpg', 'amerikaS.png', 'USA', 'City', 4500, 4.8, 'The city that never sleeps – iconic skyline, world-class museums, and endless entertainment.', '8 Days', 'Apr – Jun', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D07', 'Bandung, Indonesia', 'bandung.jpg', 'indonesia.png', 'Indonesia', 'Nature', 450, 4.4, 'Cool highland city with volcanic craters, tea plantations and vibrant fashion scene.', '2 Days', 'Jun – Aug', '2026-05-19 22:19:01', '2026-05-19 22:19:01'),
('D08', 'Monas, Jakarta', 'monas.jpg', 'indonesia.png', 'Indonesia', 'Culture', 300, 4.2, 'Visit Indonesia\'s National Monument and explore the history of the nation\'s independence.', '1 Day', 'All Year', '2026-05-19 22:19:01', '2026-05-19 22:19:01');

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `img` varchar(100) NOT NULL,
  `price` int(10) UNSIGNED NOT NULL COMMENT 'Harga per orang (USD)',
  `days` tinyint(3) UNSIGNED NOT NULL,
  `location` varchar(100) NOT NULL,
  `flag` varchar(100) NOT NULL,
  `rating` decimal(2,1) NOT NULL,
  `seats` tinyint(3) UNSIGNED NOT NULL DEFAULT 20,
  `includes` varchar(255) DEFAULT 'Airfare, Hotel, Breakfast, Tours, Transfer',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `name`, `img`, `price`, `days`, `location`, `flag`, `rating`, `seats`, `includes`, `created_at`, `updated_at`) VALUES
('BK001', 'Universal Studios Japan', 'USJ.jpg', 2686, 5, 'Osaka, Jepang', 'jepang.png', 4.9, 12, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02'),
('BK002', 'Bali Adventure', 'bali.jpg', 1200, 4, 'Bali, Indonesia', 'indonesia.png', 4.8, 20, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02'),
('BK003', 'Seoul City Tour', 'korsel.jpg', 1850, 6, 'Seoul, Korea Selatan', 'korsel.png', 4.7, 8, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02'),
('BK004', 'Bangkok Explorer', 'bangkok.jpg', 980, 3, 'Bangkok, Thailand', 'thai.png', 4.6, 25, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02'),
('BK005', 'Raja Ampat Dive', 'ra1.jpg', 3200, 7, 'Papua, Indonesia', 'indonesia.png', 5.0, 6, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02'),
('BK006', 'New York Experience', 'newyork.jpg', 4500, 8, 'New York, USA', 'amerikaS.png', 4.8, 15, 'Airfare, Hotel, Breakfast, Tours, Transfer', '2026-05-19 22:19:02', '2026-05-19 22:19:02');

-- --------------------------------------------------------

--
-- Table structure for table `refunds`
--

CREATE TABLE `refunds` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rekening_id` int(10) UNSIGNED DEFAULT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `catatan` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rekening`
--

CREATE TABLE `rekening` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nama_bank` varchar(50) NOT NULL,
  `no_rekening` varchar(30) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'avatar5.png',
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `no_telepon`, `foto_profil`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '12345', 'Administrator', 'admin@travio.com', NULL, 'avatar5.png', 'admin', '2026-05-19 22:19:01', '2026-05-19 22:25:36'),
(2, 'mimin', '123', 'salimin', 'mimin@gmail.com', '08987654321', 'avatar5.png', 'admin', '2026-05-19 22:25:02', '2026-05-19 22:25:02'),
(3, 'cipot', '123', 'cipicapa', 'cipi@gmail.com', '08231465789', 'avatar5.png', 'admin', '2026-05-19 22:25:02', '2026-05-19 22:25:02'),
(4, 'user1', '123', 'silvi', 'silvi@gmail.com', '081234567890', 'avatar5.png', 'user', '2026-06-24 20:05:25', '2026-06-24 20:05:25'),
(5, 'user2', '123', 'salma', 'salma@gmail.com', '089876543210', 'avatar5.png', 'user', '2026-06-24 20:05:25', '2026-06-24 20:05:25'),
(6, 'user3', '123', 'revan', 'revan@gmail.com', '089876543211', 'avatar5.png', 'user', '2026-06-24 20:05:25', '2026-06-24 20:05:25');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `bio` text DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `negara` varchar(50) DEFAULT 'Indonesia',
  `tanggal_lahir` date DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`user_id`, `bio`, `kota`, `negara`, `tanggal_lahir`, `updated_at`) VALUES
(1, NULL, 'Jakarta', 'Indonesia', NULL, '2026-05-19 22:19:01'),
(4, NULL, 'Bandung', 'Indonesia', NULL, '2026-06-24 20:05:56'),
(5, NULL, 'Surabaya', 'Indonesia', NULL, '2026-06-24 20:06:16'),
(6, NULL, 'Jakarta', 'Indonesia', NULL, '2026-06-24 20:06:33');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_booking_detail`
-- (See below for the actual view)
--
CREATE TABLE `v_booking_detail` (
`id` int(10) unsigned
,`booking_code` varchar(20)
,`travel_date` date
,`jumlah_tamu` tinyint(3) unsigned
,`total_harga` int(10) unsigned
,`status` enum('pending','confirmed','cancelled','completed')
,`catatan_khusus` text
,`created_at` datetime
,`username` varchar(50)
,`nama_lengkap` varchar(100)
,`package_id` varchar(10)
,`package_name` varchar(100)
,`package_img` varchar(100)
,`package_location` varchar(100)
,`package_days` tinyint(3) unsigned
);

-- --------------------------------------------------------

--
-- Structure for view `v_booking_detail`
--
DROP TABLE IF EXISTS `v_booking_detail`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_booking_detail`  AS SELECT `b`.`id` AS `id`, `b`.`booking_code` AS `booking_code`, `b`.`travel_date` AS `travel_date`, `b`.`jumlah_tamu` AS `jumlah_tamu`, `b`.`total_harga` AS `total_harga`, `b`.`status` AS `status`, `b`.`catatan_khusus` AS `catatan_khusus`, `b`.`created_at` AS `created_at`, `u`.`username` AS `username`, `u`.`nama_lengkap` AS `nama_lengkap`, `p`.`id` AS `package_id`, `p`.`name` AS `package_name`, `p`.`img` AS `package_img`, `p`.`location` AS `package_location`, `p`.`days` AS `package_days` FROM ((`bookings` `b` join `users` `u` on(`u`.`id` = `b`.`user_id`)) join `packages` `p` on(`p`.`id` = `b`.`package_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `package_id` (`package_id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `rekening_id` (`rekening_id`);

--
-- Indexes for table `rekening`
--
ALTER TABLE `rekening`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `refunds`
--
ALTER TABLE `refunds`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rekening`
--
ALTER TABLE `rekening`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `refunds`
--
ALTER TABLE `refunds`
  ADD CONSTRAINT `refunds_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refunds_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `refunds_ibfk_3` FOREIGN KEY (`rekening_id`) REFERENCES `rekening` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rekening`
--
ALTER TABLE `rekening`
  ADD CONSTRAINT `rekening_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
