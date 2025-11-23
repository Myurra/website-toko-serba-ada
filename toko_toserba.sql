-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 11:14 AM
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
-- Database: `toko_toserba`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'hewani', 'hewani', 'hewan mn', '2025-11-16 07:47:08', '2025-11-16 07:47:08'),
(2, 'sayur', 'sayur', 'mayur', '2025-11-18 18:18:40', '2025-11-18 18:18:40');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_16_140058_create_categories_table', 1),
(5, '2025_11_16_140100_create_products_table', 1),
(6, '2025_11_16_140101_create_carts_table', 1),
(7, '2025_11_16_140102_create_orders_table', 1),
(8, '2025_11_16_140103_create_order_items_table', 1),
(9, '2025_11_16_140104_create_payments_table', 1),
(10, '2025_11_16_140105_create_sessions_table', 2),
(11, '2025_11_16_145328_add_qris_columns_to_payments_table', 3),
(12, '2025_11_18_020945_add_completion_fields_to_orders_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `shipping_address` text NOT NULL,
  `phone` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `completed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `completion_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `status`, `completed_at`, `shipping_address`, `phone`, `created_at`, `updated_at`, `completed_by`, `completion_notes`) VALUES
(1, 'ORD-20251116-0001', 2, 10000.00, 'processing', NULL, '1212', '12121', '2025-11-16 07:48:29', '2025-11-16 07:48:57', NULL, NULL),
(2, 'ORD-20251116-0002', 2, 10000.00, 'pending', NULL, '1324', '213213', '2025-11-16 07:52:58', '2025-11-16 07:52:58', NULL, NULL),
(3, 'ORD-20251116-0003', 2, 30000.00, 'processing', NULL, '12121', '1212', '2025-11-16 07:58:10', '2025-11-16 07:58:56', NULL, NULL),
(4, 'ORD-20251116-0004', 1, 20000.00, 'processing', NULL, '13213', '31313', '2025-11-16 07:59:42', '2025-11-16 07:59:50', NULL, NULL),
(5, 'ORD-20251117-0005', 1, 30000.00, 'cancelled', NULL, '123456', '123456', '2025-11-16 23:37:31', '2025-11-17 18:18:33', NULL, NULL),
(6, 'ORD-20251118-0006', 1, 20000.00, 'processing', NULL, '123', '123', '2025-11-17 17:55:36', '2025-11-17 17:56:02', NULL, NULL),
(7, 'ORD-20251118-0007', 1, 10000.00, 'cancelled', NULL, '123456789', '088296295227', '2025-11-17 18:09:01', '2025-11-17 18:18:24', NULL, NULL),
(8, 'ORD-20251118-0008', 1, 20000.00, 'completed', '2025-11-17 19:10:10', 'ahjhasdfghjhj5edfgrt5', '088296295227', '2025-11-17 18:28:33', '2025-11-17 19:10:10', 3, NULL),
(9, 'ORD-20251118-0009', 1, 10000.00, 'pending', NULL, 'sdfg', '123456', '2025-11-17 18:33:41', '2025-11-17 18:33:41', NULL, NULL),
(10, 'ORD-20251118-D1CMLC', 1, 50000.00, 'completed', '2025-11-17 19:19:03', 'j5no11', '088296295227', '2025-11-17 19:17:47', '2025-11-17 19:19:03', 3, NULL),
(11, 'ORD-20251118-ARSZ5K', 1, 10000.00, 'completed', '2025-11-17 21:07:24', '234567', '088296295227', '2025-11-17 21:05:57', '2025-11-17 21:07:24', 3, NULL),
(12, 'ORD-20251123-VEIRZF', 1, 21111.00, 'pending', NULL, '1343', '121212', '2025-11-23 02:30:41', '2025-11-23 02:30:41', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 10000.00, '2025-11-16 07:48:29', '2025-11-16 07:48:29'),
(2, 2, 1, 1, 10000.00, '2025-11-16 07:52:58', '2025-11-16 07:52:58'),
(3, 3, 1, 3, 10000.00, '2025-11-16 07:58:10', '2025-11-16 07:58:10'),
(4, 4, 1, 2, 10000.00, '2025-11-16 07:59:42', '2025-11-16 07:59:42'),
(5, 5, 1, 3, 10000.00, '2025-11-16 23:37:31', '2025-11-16 23:37:31'),
(6, 6, 1, 2, 10000.00, '2025-11-17 17:55:36', '2025-11-17 17:55:36'),
(7, 7, 1, 1, 10000.00, '2025-11-17 18:09:01', '2025-11-17 18:09:01'),
(8, 8, 1, 2, 10000.00, '2025-11-17 18:28:33', '2025-11-17 18:28:33'),
(9, 9, 1, 1, 10000.00, '2025-11-17 18:33:41', '2025-11-17 18:33:41'),
(10, 10, 1, 5, 10000.00, '2025-11-17 19:17:47', '2025-11-17 19:17:47'),
(11, 11, 1, 1, 10000.00, '2025-11-17 21:05:57', '2025-11-17 21:05:57'),
(12, 12, 1, 1, 10000.00, '2025-11-23 02:30:41', '2025-11-23 02:30:41'),
(13, 12, 3, 1, 11111.00, '2025-11-23 02:30:41', '2025-11-23 02:30:41');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'bca',
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `qris_url` varchar(255) DEFAULT NULL,
  `qris_reference` varchar(255) DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `amount`, `status`, `transaction_id`, `payment_proof`, `qris_url`, `qris_reference`, `expired_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'bca', 10000.00, 'paid', NULL, 'payment-proofs/PR7JUx0AJriPay7gbnCtjjW41aAizvRZmSAgwAvX.png', NULL, NULL, NULL, '2025-11-16 07:48:30', '2025-11-16 07:48:57'),
(2, 3, 'qris', 30000.00, 'paid', NULL, 'payment-proofs/VlIogp7gT0MCRmbDResbvfe5q4AhOpCXV2YzJUwa.png', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406300005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511161458113', '2025-11-16 09:58:11', '2025-11-16 07:58:11', '2025-11-16 07:58:56'),
(3, 4, 'qris', 20000.00, 'paid', NULL, 'payment-proofs/e6DccoqutTobLDB5DWto6qr2utHLaIM65O1PB30U.png', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406200005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511161459424', '2025-11-16 09:59:42', '2025-11-16 07:59:42', '2025-11-16 07:59:50'),
(4, 5, 'qris', 30000.00, 'pending', NULL, NULL, 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406300005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511170637325', '2025-11-17 01:37:32', '2025-11-16 23:37:32', '2025-11-16 23:37:32'),
(5, 6, 'qris', 20000.00, 'paid', NULL, 'payment-proofs/OPHXOD2o01GJgyBkDbzHMHKGMjrobGCqhOJ9Y02H.jpg', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406200005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511180055376', '2025-11-17 19:55:37', '2025-11-17 17:55:37', '2025-11-17 17:56:02'),
(6, 7, 'qris', 10000.00, 'pending', NULL, NULL, 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406100005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511180109027', '2025-11-17 20:09:02', '2025-11-17 18:09:02', '2025-11-17 18:09:02'),
(7, 8, 'qris', 20000.00, 'paid', NULL, 'payment-proofs/5tRc1KzF8fShSMdv3IExqBv5y3hdDYwTQXAn0665.png', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406200005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511180128348', '2025-11-17 20:28:34', '2025-11-17 18:28:34', '2025-11-17 18:29:43'),
(8, 9, 'qris', 10000.00, 'pending', NULL, NULL, 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406100005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS202511180133429', '2025-11-17 20:33:42', '2025-11-17 18:33:42', '2025-11-17 18:33:42'),
(9, 10, 'qris', 50000.00, 'paid', NULL, 'payment-proofs/K5M5hDOhd6mgtsar4cVmPHXvBKPcZ6x9hfJO1mDV.png', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406500005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS2025111802174710', '2025-11-17 21:17:47', '2025-11-17 19:17:47', '2025-11-17 19:17:56'),
(10, 11, 'qris', 10000.00, 'paid', NULL, 'payment-proofs/J7xTvjTjOG6kKAPAqb27VHXrJUK9lZoa3Qu0KvXq.png', 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406100005802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS2025111804055811', '2025-11-17 23:05:58', '2025-11-17 21:05:58', '2025-11-17 21:06:28'),
(11, 12, 'qris', 21111.00, 'pending', NULL, NULL, 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=00020101021126650014ID.CO.QRIS.WWW01189360091411004845590215Toko+Serba+Ada0303UME5204581253033605406211115802ID5913Toko+Serba+Ada6005Jakarta61051024062070703A016304', 'QRIS2025112309304112', '2025-11-23 04:30:41', '2025-11-23 02:30:41', '2025-11-23 02:30:41');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `category_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'iwak', 'iwak', 'iwak manis banget', 10000.00, 0, 'products/SfyeOraGJuyYMOwkfWhg7rDgU5mfyewYCADGU5ih.jpg', 1, 1, '2025-11-16 07:47:30', '2025-11-23 02:30:41'),
(3, 'sayur', 'sayur', '123456', 11111.00, 9, 'products/1QO4qJNmQqRBo9qWwbRF7icpmfDkWyPGOWVoWyB7.jpg', 2, 1, '2025-11-18 18:19:18', '2025-11-23 02:30:41');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `reset_token`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Myura', 'davyarvian@gmail.com', NULL, '$2y$12$oXtexwbZ39QMkOs4wBSyZ.bBr8j38mnukY.cgYlxVJgBapVTvxK6G', 0, NULL, NULL, '2025-11-16 07:39:53', '2025-11-16 07:39:53'),
(2, 'Admin', 'admin@toserba.com', NULL, '$2y$12$3NQz5VZB8Ij7r1bzorFULeCspA6yilMUL5CxZIUIEpkmde5n0cYp6', 1, NULL, NULL, '2025-11-16 07:41:21', '2025-11-16 07:41:21'),
(3, 'Myura', 'nobbiefrmp@gmail.com', NULL, '$2y$12$hhxdRDr4BNRSeyhIvori9u/v4HxDzDSjfTKokT67kdXjgybyH5rsm', 1, NULL, NULL, '2025-11-17 18:31:06', '2025-11-17 18:31:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_completed_by_foreign` (`completed_by`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_completed_by_foreign` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
