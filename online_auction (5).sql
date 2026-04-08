-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2026 at 08:03 AM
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
-- Database: `online_auction`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_register`
--

CREATE TABLE `admin_register` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_register`
--

INSERT INTO `admin_register` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'jadeja patel', 'jaddu@gmail.com', '$2y$12$orvZER7YVqSchZNSqoPQmO9gWipWFRyRb4pVsdClq9ekUJCfSZ9Dm', '2026-01-20 01:29:08', '2026-01-20 01:29:08'),
(2, 'kenil patel', 'kt@gmail.com', '$2y$12$EC41R2NiMoEzpFucWUJFb.m.SyWpUvLOYx0N.8vH4WJYLLAFfBYcW', '2026-02-10 05:45:07', '2026-02-10 05:45:07');

-- --------------------------------------------------------

--
-- Table structure for table `auctions`
--

CREATE TABLE `auctions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `start_price` decimal(10,2) NOT NULL,
  `current_price` decimal(10,2) DEFAULT NULL,
  `winner_user_id` bigint(20) DEFAULT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `min_increment` decimal(10,2) NOT NULL DEFAULT 100.00,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auctions`
--

INSERT INTO `auctions` (`id`, `product_id`, `start_price`, `current_price`, `winner_user_id`, `start_time`, `end_time`, `created_at`, `updated_at`, `min_increment`, `status`) VALUES
(1, 1, 1000111.00, 1200000.00, 2, '2026-03-03 00:12:00', '2026-06-06 16:02:00', '2026-01-21 03:24:33', '2026-03-16 10:57:16', 100.00, 'completed'),
(2, 2, 911111.00, 915000.00, 1, '2026-01-01 00:12:00', '2026-02-24 12:34:00', '2026-01-21 03:26:28', '2026-02-26 05:31:46', 100.00, '1'),
(3, 3, 1150000.00, 1500000.00, 4, '2026-02-02 00:12:00', '2026-02-25 00:12:00', '2026-01-21 04:55:14', '2026-02-26 05:31:46', 100.00, '1'),
(4, 4, 40000.00, 40000.00, NULL, '2026-02-05 11:19:06', '2026-02-05 11:19:06', NULL, '2026-03-06 10:20:08', 100.00, 'completed'),
(5, 3, 1150000.00, 1200000.00, NULL, '2026-04-06 00:12:00', '2026-06-06 00:12:00', '2026-02-06 04:50:36', '2026-02-26 03:16:58', 100.00, '1'),
(6, 6, 55555.00, 58000.00, 1, '2026-02-06 04:10:00', '2026-02-18 00:12:00', '2026-02-06 05:10:32', '2026-02-20 04:33:47', 100.00, '1'),
(7, 2, 900001.00, 900001.00, NULL, '2026-02-22 00:12:00', '2026-05-05 12:12:00', '2026-02-06 05:18:37', '2026-02-06 05:18:37', 100.00, '1'),
(8, 5, 2700.00, 4000.00, NULL, '2026-02-05 00:12:00', '2026-05-05 00:12:00', '2026-02-10 00:18:05', '2026-03-11 05:47:37', 100.00, '1'),
(9, 9, 5500.00, 5601.00, 3, '2026-01-11 12:12:00', '2026-02-06 00:12:00', '2026-02-10 00:56:08', '2026-02-17 03:38:20', 100.00, '1'),
(10, 10, 2150.00, 2550.00, 2, '2026-02-15 00:12:00', '2026-02-16 00:12:00', '2026-02-10 01:03:45', '2026-02-17 02:59:34', 100.00, '1'),
(11, 11, 1500.00, 1700.00, NULL, '2026-05-05 00:12:00', '2026-06-06 00:12:00', '2026-02-10 01:08:12', '2026-02-24 01:09:25', 100.00, '1'),
(12, 13, 3500.00, 3600.00, 1, '2026-02-02 00:12:00', '2026-02-18 00:12:00', '2026-02-19 01:53:50', '2026-02-20 03:55:21', 100.00, '1'),
(13, 14, 2500.00, 2700.00, NULL, '2026-02-02 00:12:00', '2026-05-05 00:12:00', '2026-02-19 03:59:27', '2026-03-23 06:00:06', 100.00, '1'),
(14, 12, 500.00, 850.00, 1, '2026-03-01 00:12:00', '2026-03-06 15:40:00', '2026-03-06 01:10:43', '2026-03-06 10:08:39', 100.00, 'completed'),
(15, 15, 2500.00, 2500.00, NULL, '2026-04-25 00:12:00', '2026-07-07 00:12:00', '2026-03-17 09:46:42', '2026-03-17 09:46:42', 100.00, 'upcoming'),
(16, 16, 1700.00, 1700.00, NULL, '2026-05-05 00:12:00', '2026-08-08 00:12:00', '2026-03-17 10:04:31', '2026-03-17 10:04:31', 100.00, 'upcoming'),
(17, 17, 1200.00, 1500.00, NULL, '2026-03-02 00:12:00', '2026-12-12 00:12:00', '2026-03-17 10:07:02', '2026-03-23 06:03:51', 100.00, 'active'),
(18, 18, 2200.00, 2300.00, NULL, '2026-03-25 00:12:00', '2026-05-05 00:12:00', '2026-03-17 10:16:05', '2026-03-18 05:23:50', 100.00, 'upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `auction_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bid_amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bids`
--

INSERT INTO `bids` (`id`, `auction_id`, `user_id`, `bid_amount`, `created_at`, `updated_at`, `status`) VALUES
(1, 1, 1, 1111111.00, '2026-02-10 04:28:12', '2026-02-10 04:28:12', 'pending'),
(2, 10, 1, 2200.00, '2026-02-10 04:45:31', '2026-02-10 04:45:31', 'pending'),
(3, 10, 1, 2250.00, '2026-02-10 04:45:37', '2026-02-10 04:45:37', 'pending'),
(4, 10, 1, 2150.00, '2026-02-10 04:50:19', '2026-02-10 04:50:19', 'pending'),
(5, 8, 1, 2750.00, '2026-02-10 04:58:10', '2026-02-10 04:58:10', 'pending'),
(6, 8, 1, 2710.00, '2026-02-10 04:58:33', '2026-02-10 04:58:33', 'pending'),
(7, 2, 1, 911211.00, '2026-02-11 00:06:14', '2026-02-11 00:06:14', 'pending'),
(8, 6, 1, 56500.00, '2026-02-11 00:30:47', '2026-02-20 04:33:47', 'lost'),
(9, 8, 1, 2800.00, '2026-02-11 00:38:46', '2026-02-11 00:38:46', 'pending'),
(10, 8, 1, 2900.00, '2026-02-11 01:35:27', '2026-02-11 01:35:27', 'pending'),
(11, 10, 1, 2500.00, '2026-02-11 01:44:13', '2026-02-11 01:44:13', 'pending'),
(12, 9, 3, 5601.00, '2026-02-11 01:49:51', '2026-02-11 01:49:51', 'pending'),
(13, 6, 1, 57500.00, '2026-02-11 04:58:12', '2026-02-20 04:33:47', 'lost'),
(14, 3, 1, 1250000.00, '2026-02-11 05:18:48', '2026-02-11 05:18:48', 'pending'),
(15, 8, 1, 3000.00, '2026-02-12 00:37:54', '2026-02-12 00:37:54', 'pending'),
(16, 10, 2, 2550.00, '2026-02-12 02:04:02', '2026-02-12 02:04:02', 'pending'),
(17, 5, 2, 1200000.00, '2026-02-12 05:08:12', '2026-02-12 05:08:12', 'pending'),
(18, 3, 2, 1325000.00, '2026-02-12 05:45:42', '2026-02-12 05:45:42', 'pending'),
(19, 11, 1, 1600.00, '2026-02-16 04:18:26', '2026-02-16 04:18:26', 'pending'),
(20, 6, 1, 57600.00, '2026-02-16 05:54:09', '2026-02-20 04:33:47', 'lost'),
(21, 8, 1, 3500.00, '2026-02-17 03:56:34', '2026-02-17 03:56:34', 'pending'),
(22, 8, 2, 3550.00, '2026-02-18 04:06:42', '2026-02-18 04:06:42', 'pending'),
(23, 3, 2, 1350000.00, '2026-02-18 04:14:16', '2026-02-18 04:14:16', 'pending'),
(24, 6, 4, 57900.00, '2026-02-18 05:25:03', '2026-02-20 04:33:47', 'lost'),
(25, 12, 1, 3600.00, '2026-02-19 03:27:21', '2026-02-20 03:55:21', 'won'),
(26, 2, 1, 915000.00, '2026-02-19 03:49:27', '2026-02-19 03:49:27', 'pending'),
(27, 6, 1, 58000.00, '2026-02-20 04:33:08', '2026-02-20 04:33:47', 'won'),
(28, 3, 1, 1425000.00, '2026-02-24 01:07:20', '2026-02-24 01:07:20', 'pending'),
(29, 11, 1, 1700.00, '2026-02-24 01:09:25', '2026-02-24 01:09:25', 'pending'),
(30, 3, 4, 1500000.00, '2026-02-26 05:21:14', '2026-02-26 05:21:14', 'pending'),
(31, 14, 1, 700.00, '2026-03-06 01:19:21', '2026-03-06 01:19:21', 'pending'),
(32, 14, 2, 750.00, '2026-03-06 09:56:58', '2026-03-06 09:56:58', 'pending'),
(33, 14, 1, 800.00, '2026-03-06 10:05:51', '2026-03-06 10:05:51', 'pending'),
(34, 14, 2, 850.00, '2026-03-06 10:08:39', '2026-03-06 10:08:39', 'pending'),
(35, 1, 2, 1151000.00, '2026-03-06 10:29:20', '2026-03-06 10:29:20', 'pending'),
(36, 8, 1, 3700.00, '2026-03-11 05:33:14', '2026-03-11 05:33:14', 'pending'),
(37, 8, 1, 3800.00, '2026-03-11 05:41:22', '2026-03-11 05:41:22', 'pending'),
(38, 8, 1, 3900.00, '2026-03-11 05:43:31', '2026-03-11 05:43:31', 'pending'),
(39, 8, 1, 3950.00, '2026-03-11 05:45:10', '2026-03-11 05:45:10', 'pending'),
(40, 8, 1, 4000.00, '2026-03-11 05:47:37', '2026-03-11 05:47:37', 'pending'),
(41, 1, 1, 1200000.00, '2026-03-16 10:57:16', '2026-03-16 10:57:16', 'pending'),
(42, 18, 1, 2300.00, '2026-03-18 05:23:50', '2026-03-18 05:23:50', 'pending'),
(43, 13, 1, 2600.00, '2026-03-23 05:38:36', '2026-03-23 05:38:36', 'pending'),
(44, 13, 1, 2700.00, '2026-03-23 06:00:06', '2026-03-23 06:00:06', 'pending'),
(45, 17, 1, 1500.00, '2026-03-23 06:03:51', '2026-03-23 06:03:51', 'pending');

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
  `auction_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `auction_id`, `price`, `created_at`, `updated_at`, `quantity`) VALUES
(18, 4, 3, 3, 1500000.00, '2026-03-06 07:28:32', '2026-03-06 07:28:32', 1),
(20, 2, 10, 10, 2550.00, '2026-03-06 10:52:21', '2026-03-06 10:52:21', 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Watch', '1769761787.webp', '2026-01-30 02:59:47', '2026-02-12 03:42:11'),
(2, 'Electronics', '1769761811.jpg', '2026-01-30 03:00:11', '2026-01-30 03:00:11'),
(3, 'Fashion', '1770185883.jpg', '2026-02-04 00:48:05', '2026-02-04 00:48:05'),
(4, 'Cars', '1770187339.png', '2026-02-04 01:12:20', '2026-02-12 03:42:21');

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
(4, '2025_12_24_090557_create_product_table', 1),
(5, '2025_12_31_094951_create_u_register_table', 1),
(6, '2026_01_02_063735_create_admin_register_table', 1),
(7, '2026_01_07_103930_create_auctions_table', 1),
(8, '2026_01_16_095147_create_bids_table', 1),
(14, '2026_01_23_064326_create_categories_table', 2),
(15, '2026_01_28_094808_add_category_id_to_products_table', 2),
(16, '2026_02_17_082813_update_status_enum_in_auctions_table', 3),
(17, '2026_02_17_090919_add_status_to_bids_table', 4),
(18, '2026_02_17_092757_create_payments_table', 5),
(19, '2026_02_17_101354_create_carts_table', 6),
(20, '2026_02_18_071635_cart', 7),
(21, '2026_02_18_073703_add_unique_to_carts_table', 8),
(22, '2026_02_18_081852_add_quantity_to_carts_table', 9),
(23, '2026_02_18_083046_add_product_id_to_carts_table', 10),
(24, '2026_02_19_060017_add_advanced_fields_to_products_table', 10),
(25, '2026_02_19_060404_create_wishlists_table', 11),
(26, '2026_02_20_051713_add_city_to_products_table', 12),
(27, '2026_02_20_052736_modify_condition_enum_in_products_table', 13),
(28, '2026_02_20_101637_create_orders_table', 14),
(29, '2026_02_26_052512_add_status_to_auctions_table', 15),
(30, '2026_02_26_055808_add_status_to_users_table', 16),
(31, '2026_02_26_065420_add_status_to_u_register_table', 17),
(32, '2026_02_26_093847_add_payment_method_to_orders_table', 18),
(33, '2026_03_05_070940_change_status_type_in_auctions_table', 19);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) NOT NULL DEFAULT 'processing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `mobile`, `address`, `total_amount`, `payment_status`, `order_status`, `created_at`, `updated_at`, `payment_method`) VALUES
(1, 1, 'patel kenil', '6202020223', 'jahagirpura,surat', 61600.00, 'Pending', 'Confirmed', '2026-02-26 04:17:49', '2026-02-26 04:17:49', 'COD'),
(2, 2, 'Nirmal Patel', '1020305040', 'surat', 2550.00, 'Pending', 'Confirmed', '2026-02-26 04:56:45', '2026-02-26 04:56:45', 'COD'),
(3, 2, 'nirmal', '2010201020', 'surat', 2550.00, 'Pending', 'Confirmed', '2026-02-26 05:18:43', '2026-02-26 05:18:43', 'COD'),
(4, 4, 'KT patel', '7772255533', 'adajan,surat,gujrat', 1500000.00, 'Pending', 'Confirmed', '2026-02-26 05:32:32', '2026-02-26 05:32:32', 'COD'),
(5, 1, 'kenil patel [6-3]', '7099865322', 'kasla,olpad,surat', 977300.00, 'Paid', 'Confirmed', '2026-03-06 07:25:32', '2026-03-06 07:26:52', 'Online'),
(6, 4, 'KT patel 6-3', '1020302010', 'surat,adajan', 1500000.00, 'Pending', 'Pending', '2026-03-06 07:28:57', '2026-03-06 07:28:57', 'Online'),
(7, 4, 'kenil patel', '1020102010', 'surat', 1500000.00, 'Pending', 'Pending', '2026-03-06 08:51:44', '2026-03-06 08:51:44', 'Online'),
(8, 4, 'kenil patel', '1020102010', 'surat', 1500000.00, 'Pending', 'Pending', '2026-03-06 08:58:36', '2026-03-06 08:58:36', 'Online'),
(9, 4, 'kenil patel', '1020201020', 'surat', 1500000.00, 'Pending', 'Pending', '2026-03-06 08:58:55', '2026-03-06 08:58:55', 'Online'),
(10, 2, 'nirmal patel 6-3', '1020102010', 'surat', 2550.00, 'Paid', 'Confirmed', '2026-03-06 09:04:51', '2026-03-06 09:06:21', 'Online'),
(11, 1, 'kenil', '1020102010', 'surat', 977450.00, 'Paid', 'Confirmed', '2026-03-11 09:08:26', '2026-03-11 09:10:53', 'Online'),
(12, 1, 'kenil', '1000201000', 'surat', 977450.00, 'Pending', 'Pending', '2026-03-16 10:59:01', '2026-03-16 10:59:01', 'Online'),
(13, 1, 'kenil patel again', '201020102', 'surat', 977450.00, 'Pending', 'Pending', '2026-03-17 06:36:16', '2026-03-17 06:36:16', 'Online'),
(14, 1, 'nirmal patel', '1020102010', 'surat', 977450.00, 'Pending', 'Pending', '2026-03-17 06:36:46', '2026-03-17 06:36:46', 'Online'),
(15, 1, 'kenil', '5020102010', 'surat', 977450.00, 'Paid', 'Confirmed', '2026-03-17 06:44:05', '2026-03-17 06:45:32', 'Online');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('kenil@gmail.com', '$2y$12$32f0ItbnttBQY6tsOmxvPupzfXm9Z5.Vp0kqBNOoDHiVHJvpkjY/a', '2026-03-09 10:22:24'),
('nirmal@gmail.com', '$2y$12$EDSQaYgqCmQHSnObN9Brv.lfmHHBWKN1U/zvyKItvAVjicZ0d4De.', '2026-03-09 10:33:01');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `auction_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `price` double NOT NULL,
  `status` enum('Active','inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `model_year` year(4) DEFAULT NULL,
  `condition` enum('new','old') NOT NULL DEFAULT 'old',
  `views` int(11) NOT NULL DEFAULT 0,
  `city` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `image`, `sku`, `price`, `status`, `created_at`, `updated_at`, `model_year`, `condition`, `views`, `city`) VALUES
(1, 4, 'Tata  punch', '1768892508.jpg', '100', 1000000, 'Active', '2026-01-20 01:31:48', '2026-03-16 10:56:31', '2025', 'new', 3, 'Bhavnagar'),
(2, 4, 'Kia Seltos', '1768892859.jpg', '2030', 900000, 'Active', '2026-01-20 01:37:39', '2026-03-11 05:31:50', '2022', 'old', 2, 'Vadodara'),
(3, 4, 'Grand Vitara', '1768989063.png', '1200', 1150000, 'Active', '2026-01-21 04:21:03', '2026-02-26 05:20:53', '2025', 'new', 2, 'Ahmedabad'),
(4, 2, 'Key-Board', '1770886817.jpg', '102030', 50000, 'Active', '2026-02-04 05:04:17', '2026-03-11 09:04:02', '2026', 'new', 8, 'Rajkot'),
(5, 3, 'Imorted Shirt', '1770202031.jpg', '5050', 2700, 'Active', '2026-02-04 05:17:11', '2026-03-17 10:52:05', '2025', 'new', 14, 'Surat'),
(6, 2, 'Laptop Dell', '1770203021.jpg', '101010', 50500, 'Active', '2026-02-04 05:33:41', '2026-03-11 09:04:30', '2019', 'old', 21, 'Navsari'),
(9, 1, 'Watch', '1770704680.jpg', '10', 5500, 'Active', '2026-02-10 00:54:40', '2026-03-11 08:59:42', '2026', 'new', 5, 'Jamnagar'),
(10, 2, 'Airbodes', '1770705155.jpg', '2025', 2100, 'Active', '2026-02-10 01:02:35', '2026-03-11 09:00:33', '2020', 'old', 2, 'Junagadh'),
(11, 3, 'White Shirt', '1770705426.jpg', '25', 1500, 'Active', '2026-02-10 01:07:06', '2026-03-23 05:16:47', '2025', 'old', 13, 'Surat'),
(12, 3, 'Cap', '1770705541.jpg', '18', 500, 'Active', '2026-02-10 01:09:01', '2026-03-06 10:02:07', '2020', 'old', 6, 'Surat'),
(13, 1, 'Luxury Watch', '1771485744.jpg', '35', 3500, 'Active', '2026-02-19 01:52:24', '2026-03-17 10:53:16', '2026', 'new', 18, 'Gandhinagar'),
(14, 1, 'A-1 Watch', '1771493245.png', '201010', 2500, 'Active', '2026-02-19 03:57:25', '2026-03-23 05:38:13', '2025', 'new', 5, 'Surat'),
(15, 1, 'Smart Watch', '1773740729.jpg', '1020', 2500, 'Active', '2026-03-17 09:45:29', '2026-03-17 09:45:52', '2025', 'new', 0, 'Surat'),
(16, 3, 'Black Shirt', '1773741829.jpg', '1030', 1700, 'Active', '2026-03-17 10:03:49', '2026-03-17 10:03:49', '2025', 'new', 0, 'Jamnagar'),
(17, 3, 'Bag', '1773741974.jpg', '1045', 1200, 'Active', '2026-03-17 10:06:14', '2026-03-17 10:06:14', '2025', 'new', 0, 'Vadodara'),
(18, 1, 'Noise Watch', '1773742524.jpg', '65', 2000, 'Active', '2026-03-17 10:15:24', '2026-03-18 05:23:20', '2025', 'new', 1, 'Gandhinagar');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ciFu0U2ldVIMRAsLB1vxMMi9RixJ2j9YJZ5pRUNB', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiSFNZM25XRm1udEF3dlROWlZDbzlLMlBjOHo2YWVyWUJGU3gwTXA3SyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VyL2F1Y3Rpb24vMyI7czo1OiJyb3V0ZSI7czoxNzoidXNlci5hdWN0aW9uLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1774249297);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `u_register`
--

CREATE TABLE `u_register` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `u_register`
--

INSERT INTO `u_register` (`id`, `name`, `email`, `password`, `status`, `created_at`, `updated_at`) VALUES
(1, 'kenil', 'kenil@gmail.com', '$2y$12$a3.ES1NLngkNLbUZQ2aztuHQ98fwGJebh8MtdjVQR7JGfzHfbui5O', 1, '2026-01-20 01:33:15', '2026-01-20 01:33:15'),
(2, 'Nirmal patel', 'nirmal@gmail.com', '$2y$12$lP1tRdCBQwChdLiw8/jC3uqDopyRpstH33sEkYiLpMNva/8p3SXwi', 1, '2026-01-21 01:38:22', '2026-01-21 01:38:22'),
(3, 'vaibhav patel', 'vaibhav@gmail.com', '$2y$12$bdi/eJxqXxEItxPQbjmlBeOFCiXOsmP.avyizLBxEs1lw9.R8hcza', 1, '2026-02-11 01:49:15', '2026-02-11 01:49:15'),
(4, 'kt patel', 'kt@gmail.com', '$2y$12$GPlqc7eO3aOwFD4w3iJ9aulK7m/YCNf9OfVru9RaUfvYC7kHVNmHW', 1, '2026-02-18 05:24:44', '2026-02-18 05:24:44');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_register`
--
ALTER TABLE `admin_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_register_email_unique` (`email`);

--
-- Indexes for table `auctions`
--
ALTER TABLE `auctions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auctions_product_id_foreign` (`product_id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bids_auction_id_foreign` (`auction_id`),
  ADD KEY `bids_user_id_foreign` (`user_id`);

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
  ADD UNIQUE KEY `carts_user_id_auction_id_unique` (`user_id`,`auction_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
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
-- Indexes for table `u_register`
--
ALTER TABLE `u_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_register_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_register`
--
ALTER TABLE `admin_register`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `u_register`
--
ALTER TABLE `u_register`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auctions`
--
ALTER TABLE `auctions`
  ADD CONSTRAINT `auctions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `bids_auction_id_foreign` FOREIGN KEY (`auction_id`) REFERENCES `auctions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bids_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `u_register` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
