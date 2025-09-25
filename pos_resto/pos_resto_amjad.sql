-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 04:24 AM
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
-- Database: `pos_resto`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Makanan', '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(2, 'Minuman', '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(3, 'snack', '2025-09-17 17:53:12', '2025-09-17 17:53:12');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `order_date` datetime NOT NULL,
  `order_amount` decimal(12,2) NOT NULL,
  `order_paid` decimal(15,2) NOT NULL DEFAULT 0.00,
  `order_change` decimal(12,2) NOT NULL,
  `order_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `order_date`, `order_amount`, `order_paid`, `order_change`, `order_status`, `created_at`, `updated_at`) VALUES
(1, '188e65d4-93f1-11f0-8532-d8c4974f84e0', '2025-09-18 01:06:55', 260000.00, 0.00, 0.00, '', '2025-09-17 18:06:55', '2025-09-17 18:06:55'),
(2, 'be039de6-93f4-11f0-8532-d8c4974f84e0', '2025-09-18 01:33:01', 300000.00, 0.00, 0.00, '', '2025-09-17 18:33:01', '2025-09-17 18:33:01'),
(3, 'c292fdef-93f4-11f0-8532-d8c4974f84e0', '2025-09-18 01:33:09', 325000.00, 0.00, 0.00, '', '2025-09-17 18:33:09', '2025-09-17 18:33:09'),
(4, 'd4bb213e-93f4-11f0-8532-d8c4974f84e0', '2025-09-18 01:33:39', 35000.00, 0.00, 0.00, '', '2025-09-17 18:33:39', '2025-09-17 18:33:39'),
(5, '4b450d4f-93f8-11f0-8532-d8c4974f84e0', '2025-09-18 01:58:27', 300000.00, 0.00, 0.00, '', '2025-09-17 18:58:27', '2025-09-17 18:58:27'),
(6, '4e6a419d-93f8-11f0-8532-d8c4974f84e0', '2025-09-18 01:58:32', 20000.00, 0.00, 0.00, '', '2025-09-17 18:58:32', '2025-09-17 18:58:32'),
(7, '22c5bcab-942f-11f0-8532-d8c4974f84e0', '2025-09-18 08:31:01', 300000.00, 0.00, 0.00, '', '2025-09-18 01:31:01', '2025-09-18 01:31:01'),
(8, '190123af-9430-11f0-8532-d8c4974f84e0', '2025-09-18 08:37:55', 16000.00, 0.00, 0.00, '', '2025-09-18 01:37:55', '2025-09-18 01:37:55'),
(9, 'd475fe56-9432-11f0-8532-d8c4974f84e0', '2025-09-18 08:57:28', 325000.00, 0.00, 0.00, '', '2025-09-18 01:57:28', '2025-09-18 01:57:28'),
(10, 'e4bae861-9433-11f0-8532-d8c4974f84e0', '2025-09-18 09:05:05', 50000.00, 100000.00, 50000.00, '', '2025-09-18 02:05:05', '2025-09-18 02:05:05'),
(11, '1bfa70b5-9434-11f0-8532-d8c4974f84e0', '2025-09-18 09:06:38', 20000.00, 25000.00, 5000.00, '', '2025-09-18 02:06:38', '2025-09-18 02:06:38'),
(12, '22452773-9434-11f0-8532-d8c4974f84e0', '2025-09-18 09:06:48', 5000.00, 5000.00, 0.00, '', '2025-09-18 02:06:48', '2025-09-18 02:06:48'),
(13, '2836cb31-9434-11f0-8532-d8c4974f84e0', '2025-09-18 09:06:58', 72000.00, 250000.00, 178000.00, '', '2025-09-18 02:06:58', '2025-09-18 02:06:58'),
(14, 'ac186037-9435-11f0-8532-d8c4974f84e0', '2025-09-18 09:17:49', 60000.00, 200000.00, 140000.00, '', '2025-09-18 02:17:49', '2025-09-18 02:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `order_price` decimal(12,2) NOT NULL,
  `order_subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `qty`, `order_price`, `order_subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 13, 20000.00, 260000.00, '2025-09-17 18:06:55', '2025-09-17 18:06:55'),
(2, 2, 1, 12, 25000.00, 300000.00, '2025-09-17 18:33:01', '2025-09-17 18:33:01'),
(3, 3, 1, 13, 25000.00, 325000.00, '2025-09-17 18:33:09', '2025-09-17 18:33:09'),
(4, 4, 3, 7, 5000.00, 35000.00, '2025-09-17 18:33:39', '2025-09-17 18:33:39'),
(5, 5, 1, 12, 25000.00, 300000.00, '2025-09-17 18:58:27', '2025-09-17 18:58:27'),
(6, 6, 2, 1, 20000.00, 20000.00, '2025-09-17 18:58:32', '2025-09-17 18:58:32'),
(7, 7, 1, 12, 25000.00, 300000.00, '2025-09-18 01:31:01', '2025-09-18 01:31:01'),
(8, 8, 4, 2, 8000.00, 16000.00, '2025-09-18 01:37:55', '2025-09-18 01:37:55'),
(9, 9, 1, 13, 25000.00, 325000.00, '2025-09-18 01:57:28', '2025-09-18 01:57:28'),
(10, 10, 1, 2, 25000.00, 50000.00, '2025-09-18 02:05:05', '2025-09-18 02:05:05'),
(11, 11, 2, 1, 20000.00, 20000.00, '2025-09-18 02:06:38', '2025-09-18 02:06:38'),
(12, 12, 3, 1, 5000.00, 5000.00, '2025-09-18 02:06:48', '2025-09-18 02:06:48'),
(13, 13, 4, 9, 8000.00, 72000.00, '2025-09-18 02:06:58', '2025-09-18 02:06:58'),
(14, 14, 6, 12, 5000.00, 60000.00, '2025-09-18 02:17:49', '2025-09-18 02:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_photo` varchar(255) DEFAULT NULL,
  `product_price` decimal(12,2) NOT NULL,
  `product_description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `product_name`, `product_photo`, `product_price`, `product_description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nasi Goreng', NULL, 25000.00, NULL, 1, '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(2, 1, 'Mie Ayam', NULL, 20000.00, NULL, 1, '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(3, 2, 'Es Teh', NULL, 5000.00, NULL, 1, '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(4, 2, 'Kopi Hitam', NULL, 8000.00, NULL, 1, '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(6, 3, 'kacang rebus', NULL, 5000.00, 'tanpa gula', 1, '2025-09-18 02:12:37', '2025-09-18 02:12:37'),
(7, 1, 'Mie goreng', NULL, 12000.00, 'tanpa telur', 0, '2025-09-18 02:13:12', '2025-09-18 02:13:12');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(2, 'Kasir', '2025-09-17 17:37:50', '2025-09-17 17:37:50'),
(3, 'Pimpinan', '2025-09-17 17:37:50', '2025-09-17 17:37:50');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sale_details`
--

CREATE TABLE `sale_details` (
  `id` int(10) UNSIGNED NOT NULL,
  `sale_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) GENERATED ALWAYS AS (`quantity` * `price`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(5, 1, 'Admin POS', 'admin@pos.com', NULL, '0192023a7bbd73250516f069df18b500', NULL, '2025-09-17 18:04:09', '2025-09-17 18:04:09'),
(6, 2, 'Kasir POS', 'kasir@pos.com', NULL, 'de28f8f7998f23ab4194b51a6029416f', NULL, '2025-09-17 18:04:09', '2025-09-17 18:04:09'),
(7, 3, 'Pimpinan POS', 'bos@pos.com', NULL, '6535053f7d1c9c26eb3be52a938ad62f', NULL, '2025-09-17 18:04:09', '2025-09-17 18:04:09'),
(8, 2, 'Riyo', 'riyo@gmail.com', NULL, '0b51184b8c49b928d8a1aef0ac9b9482', NULL, '2025-09-18 01:31:59', '2025-09-18 01:31:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order` (`order_id`),
  ADD KEY `fk_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sales_user` (`user_id`);

--
-- Indexes for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_sale` (`sale_id`),
  ADD KEY `fk_detail_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `fk_detail_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
