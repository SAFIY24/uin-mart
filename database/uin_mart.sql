-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 04:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uin_mart`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_order_fulfillments`
--

CREATE TABLE `admin_order_fulfillments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `handed_over_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `admin_order_fulfillments`
--

INSERT INTO `admin_order_fulfillments` (`id`, `order_id`, `status`, `handed_over_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'pending', NULL, NULL, '2026-11-29 16:30:04', '2026-11-29 16:30:04'),
(2, 2, 'pending', NULL, NULL, '2026-11-29 16:44:28', '2026-11-29 16:44:28'),
(3, 3, 'pending', NULL, NULL, '2026-11-29 17:19:58', '2026-11-29 17:19:58'),
(4, 5, 'pending', NULL, NULL, '2026-12-03 11:08:10', '2026-12-03 11:08:10'),
(5, 6, 'pending', NULL, NULL, '2026-12-03 11:08:35', '2026-12-03 11:08:35'),
(6, 7, 'pending', NULL, NULL, '2026-12-03 11:08:55', '2026-12-03 11:08:55'),
(7, 8, 'pending', NULL, NULL, '2026-12-03 11:37:46', '2026-12-03 11:37:46'),
(8, 9, 'pending', NULL, NULL, '2026-12-03 11:38:07', '2026-12-03 11:38:07'),
(9, 10, 'pending', NULL, NULL, '2026-12-03 11:38:37', '2026-12-03 11:38:37'),
(10, 17, 'pending', NULL, NULL, '2026-12-03 14:53:26', '2026-12-03 14:53:26'),
(11, 23, 'completed', '2026-12-03 16:11:05', '2026-12-03 16:12:01', '2026-12-03 16:10:18', '2026-12-03 16:12:01'),
(12, 26, 'completed', '2026-12-03 16:32:44', '2026-12-03 16:33:04', '2026-12-03 16:27:04', '2026-12-03 16:33:04'),
(13, 27, 'handed_over', '2026-12-04 05:22:38', NULL, '2026-12-04 00:50:15', '2026-12-04 05:22:38'),
(14, 31, 'pending', NULL, NULL, '2026-12-04 08:58:52', '2026-12-04 08:58:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` longtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796502454),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796502454;', 1796502454);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(13, 4, 5, 1, '2026-12-04 15:08:57', '2026-12-04 15:08:57'),
(14, 4, 2, 1, '2026-12-04 15:09:00', '2026-12-04 15:09:00'),
(16, 2, 1, 1, '2026-12-05 12:42:32', '2026-12-05 14:34:02');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik & Aksesoris', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(2, 'Fashion Mahasiswa', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(3, 'Buku & Alat Tulis', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(4, 'Perlengkapan Kuliah', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(5, 'Kebutuhan Kos', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(6, 'Makanan & Minuman', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(7, 'Olahraga', '2026-12-03 07:11:46', '2026-12-03 07:11:46'),
(8, 'Lainnya', '2026-12-03 07:11:46', '2026-12-03 07:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` bigint(20) NOT NULL,
  `reserved_at` bigint(20) DEFAULT NULL,
  `available_at` bigint(20) NOT NULL,
  `created_at` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` bigint(20) NOT NULL,
  `pending_jobs` bigint(20) NOT NULL,
  `failed_jobs` bigint(20) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` longtext DEFAULT NULL,
  `cancelled_at` bigint(20) DEFAULT NULL,
  `created_at` bigint(20) NOT NULL,
  `finished_at` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_13_000001_create_uin_mart_tables', 1),
(5, '2026_10_15_024949_add_nim_to_users_table', 1),
(6, '2026_10_15_045431_create_product_discounts_table', 1),
(7, '2026_10_15_062207_create_promotions_table', 1),
(8, '2026_10_23_081751_create_seller_applications_table', 1),
(9, '2026_10_23_091121_add_seller_id_to_products_table', 1),
(10, '2026_10_23_095432_add_approval_status_to_products_table', 1),
(11, '2026_10_24_135240_add_promotion_fields_to_orders_table', 1),
(12, '2026_10_24_143913_add_price_history_to_order_items_table', 1),
(13, '2026_10_24_151856_create_product_images_table', 1),
(14, '2026_10_25_063706_create_seller_order_fulfillments_table', 1),
(15, '2026_10_25_064026_add_seller_id_to_order_items_table', 1),
(16, '2026_10_25_082059_add_delivery_schedule_to_seller_order_fulfillments_table', 1),
(17, '2026_10_25_112500_create_order_payment_allocations_table', 1),
(18, '2026_10_25_130412_create_admin_order_fulfillments_table', 1),
(19, '2026_11_13_072305_add_whatsapp_to_users_table', 1),
(20, '2026_11_13_090213_create_payment_transactions_table', 1),
(21, '2026_11_13_103019_update_payment_method_in_order_payment_allocations_table', 1),
(22, '2026_12_03_034955_add_submission_token_to_products_table', 2),
(23, '2026_12_03_115705_create_seller_wallets_table', 3),
(24, '2026_12_03_115706_create_seller_wallet_transactions_table', 3),
(25, '2026_12_03_115707_create_seller_bank_accounts_table', 3),
(26, '2026_12_03_115708_create_seller_withdrawals_table', 3),
(27, '2026_12_03_135044_add_virtual_account_to_order_payment_allocations', 4),
(28, '2026_12_03_141101_add_payment_bank_to_orders_table', 5),
(29, '2026_12_04_082842_create_cart_items_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `notes` longtext DEFAULT NULL,
  `total` decimal(20,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `subtotal` decimal(20,2) DEFAULT NULL,
  `discount_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `promotion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `promotion_code` varchar(255) DEFAULT NULL,
  `payment_bank` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `phone`, `address`, `notes`, `total`, `payment_method`, `payment_status`, `order_status`, `created_at`, `updated_at`, `subtotal`, `discount_amount`, `promotion_id`, `promotion_code`, `payment_bank`) VALUES
(1, 2, 'UIN20261129163004AW9RIM', 'safiy', '0986148370', 'aa', 'aaa', 199989.00, 'qris', 'pending', 'pending', '2026-11-29 16:30:04', '2026-11-29 16:30:04', 199989.00, 0.00, NULL, NULL, NULL),
(2, 2, 'UIN20261129164428AXNRLZ', 'safiy', '0986148370', 'sss', 'sss', 199989.00, 'qris', 'pending', 'pending', '2026-11-29 16:44:28', '2026-11-29 16:44:28', 199989.00, 0.00, NULL, NULL, NULL),
(3, 2, 'UIN20261129171958UHEW9R', 'safiy', '0986148370', 'aaa', 'aa', 199989.00, 'qris', 'paid', 'completed', '2026-11-29 17:19:58', '2026-12-03 10:26:57', 199989.00, 0.00, NULL, NULL, NULL),
(4, 2, 'UIN20261203044542G1GBAB', 'safiy', '57576576', 'iuiug', 'iuhui', 20000.00, 'qris', 'failed', 'pending', '2026-12-03 04:45:42', '2026-12-03 11:40:10', 20000.00, 0.00, NULL, NULL, NULL),
(5, 2, 'UIN20261203110810QZOSZK', 'safiy', '081234567890', 'aaaa', 'aaaa', 199989.00, 'cod', 'pending', 'pending', '2026-12-03 11:08:10', '2026-12-03 11:08:10', 199989.00, 0.00, NULL, NULL, NULL),
(6, 2, 'UIN20261203110835PXN5DN', 'safiy', '26377689', 'ssss', 'sss', 199989.00, 'bank_transfer', 'pending', 'pending', '2026-12-03 11:08:35', '2026-12-03 11:08:35', 199989.00, 0.00, NULL, NULL, NULL),
(7, 2, 'UIN20261203110855OFXUL3', 'safiy', '26377689', 'sssss', 'ssss', 199989.00, 'qris', 'pending', 'pending', '2026-12-03 11:08:55', '2026-12-03 11:08:55', 199989.00, 0.00, NULL, NULL, NULL),
(8, 2, 'UIN20261203113746QWWQPQ', 'safiy', '081234567890', 'â', 'aa', 199989.00, 'cod', 'pending', 'pending', '2026-12-03 11:37:46', '2026-12-03 11:37:46', 199989.00, 0.00, NULL, NULL, NULL),
(9, 2, 'UIN202612031138077WXRSH', 'safiy', '081234567890', 'aa', 'aa', 199989.00, 'bank_transfer', 'pending', 'pending', '2026-12-03 11:38:07', '2026-12-03 11:38:07', 199989.00, 0.00, NULL, NULL, NULL),
(10, 2, 'UIN20261203113837UNJF8U', 'safiy', '081234567890', 'sss', 'sss', 199989.00, 'qris', 'paid', 'pending', '2026-12-03 11:38:37', '2026-12-03 11:47:15', 199989.00, 0.00, NULL, NULL, NULL),
(11, 4, 'UIN20261203115122JIPTUT', 'user', '081234567890', 'aaa', 'aa', 20000.00, 'qris', 'paid', 'completed', '2026-12-03 11:51:22', '2026-12-03 12:32:14', 20000.00, 0.00, NULL, NULL, NULL),
(12, 4, 'UIN20261203122005MSVWJH', 'user', '081234567890', 'aaa', 'aa', 50000.00, 'qris', 'paid', 'pending', '2026-12-03 12:20:05', '2026-12-03 12:20:16', 50000.00, 0.00, NULL, NULL, NULL),
(13, 4, 'UIN20261203143625L7M8XS', 'user', '081234567890', 'aaa', 'aaa', 50000.00, 'virtual_account', 'paid', 'completed', '2026-12-03 14:36:25', '2026-12-03 14:43:03', 50000.00, 0.00, NULL, NULL, 'bca'),
(14, 4, 'UIN20261203144725GXGT6N', 'user', '081234567890', 'sss', 'ssss', 20000.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:47:25', '2026-12-03 14:48:08', 20000.00, 0.00, NULL, NULL, 'bni'),
(15, 4, 'UIN20261203144959P7QHLG', 'user', '26377689', 'aa', 'aa', 50000.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:49:59', '2026-12-03 14:50:22', 50000.00, 0.00, NULL, NULL, 'bri'),
(16, 4, 'UIN20261203145149N8TMWV', 'user', '081234567890', 'aa', 'aaa', 20000.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:51:49', '2026-12-03 14:52:12', 20000.00, 0.00, NULL, NULL, 'mandiri'),
(17, 4, 'UIN20261203145326ALSLV1', 'user', '081234567890', 'ssss', 'ssss', 199989.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:53:26', '2026-12-03 14:53:42', 199989.00, 0.00, NULL, NULL, 'permata'),
(18, 4, 'UIN20261203145453UFNNAT', 'user', '081234567890', 'dd', 'dd', 20000.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:54:53', '2026-12-03 14:55:09', 20000.00, 0.00, NULL, NULL, 'cimb'),
(19, 4, 'UIN20261203145839ETTQPA', 'user', '26377689', 'â', 'aaa', 20000.00, 'virtual_account', 'paid', 'pending', '2026-12-03 14:58:39', '2026-12-03 14:58:55', 20000.00, 0.00, NULL, NULL, 'permata'),
(20, 4, 'UIN20261203153745HCFKB0', 'user', '26377689', 'dd', 'dd', 50000.00, 'cod', 'paid', 'completed', '2026-12-03 15:37:45', '2026-12-03 16:02:17', 50000.00, 0.00, NULL, NULL, NULL),
(21, 4, 'UIN202612031538305T9CSN', 'user', '081234567890', 'ss', 'sss', 20000.00, 'qris', 'paid', 'pending', '2026-12-03 15:38:30', '2026-12-03 15:39:05', 20000.00, 0.00, NULL, NULL, NULL),
(22, 4, 'UIN20261203160443OYW9VP', 'user', '081234567890', 'aaa', 'aaa', 20000.00, 'cod', 'paid', 'completed', '2026-12-03 16:04:43', '2026-12-03 16:06:06', 20000.00, 0.00, NULL, NULL, NULL),
(23, 4, 'UIN20261203161018ZRMUHR', 'user', '081234567890', 'ssss', 'sss', 199989.00, 'cod', 'paid', 'completed', '2026-12-03 16:10:18', '2026-12-03 16:12:01', 199989.00, 0.00, NULL, NULL, NULL),
(24, 4, 'UIN20261203161351WXQAMS', 'user', '26377689', 'ss', 'ss', 20000.00, 'virtual_account', 'paid', 'completed', '2026-12-03 16:13:51', '2026-12-03 16:18:48', 20000.00, 0.00, NULL, NULL, 'bca'),
(25, 4, 'UIN20261203162300UZBHVL', 'user', '26377689', 'ffff', 'ff', 50000.00, 'virtual_account', 'pending', 'pending', '2026-12-03 16:23:00', '2026-12-03 16:23:00', 50000.00, 0.00, NULL, NULL, 'bca'),
(26, 4, 'UIN20261203162704XUVRMZ', 'user', '081234567890', 'aaaa', 'aa', 219989.00, 'virtual_account', 'paid', 'completed', '2026-12-03 16:27:04', '2026-12-03 16:33:04', 219989.00, 0.00, NULL, NULL, 'bca'),
(27, 2, 'UIN20261204005015HKDNJI', 'safiy', '081234567890', 'zzz', 'zzz', 199989.00, 'virtual_account', 'paid', 'pending', '2026-12-04 00:50:15', '2026-12-04 00:51:28', 199989.00, 0.00, NULL, NULL, 'mandiri'),
(28, 4, 'UIN20261204064806RXFZQM', 'user', '081234567890', 'sss', 'sss', 4564646.00, 'cod', 'paid', 'completed', '2026-12-04 06:48:07', '2026-12-04 06:49:20', 4564646.00, 0.00, NULL, NULL, NULL),
(29, 4, 'UIN20261204065010QL1LTY', 'user', '08398397438', 'aaaa', 'aa', 20000.00, 'qris', 'paid', 'pending', '2026-12-04 06:50:10', '2026-12-04 06:50:40', 20000.00, 0.00, NULL, NULL, NULL),
(30, 4, 'UIN20261204065106LNKIKV', 'user', '081234567890', 'sss', 'sss', 50000.00, 'virtual_account', 'paid', 'pending', '2026-12-04 06:51:06', '2026-12-04 06:51:22', 50000.00, 0.00, NULL, NULL, 'bca'),
(31, 2, 'UIN20261204085852EXVC9G', 'safiy', '081234567890', '234567890aaa', 'aaaa', 199989.00, 'virtual_account', 'paid', 'pending', '2026-12-04 08:58:52', '2026-12-04 08:59:29', 199989.00, 0.00, NULL, NULL, 'bca');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(20,2) NOT NULL,
  `quantity` bigint(20) NOT NULL,
  `subtotal` decimal(20,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `original_price` decimal(20,2) DEFAULT NULL,
  `product_discount_amount` decimal(20,2) DEFAULT NULL,
  `seller_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`, `original_price`, `product_discount_amount`, `seller_id`) VALUES
(1, 1, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-11-29 16:30:04', '2026-11-29 16:30:04', 199989.00, 0.00, NULL),
(2, 2, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-11-29 16:44:28', '2026-11-29 16:44:28', 199989.00, 0.00, NULL),
(3, 3, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-11-29 17:19:58', '2026-11-29 17:19:58', 199989.00, 0.00, NULL),
(4, 4, 6, 'abcd', 20000.00, 1, 20000.00, '2026-12-03 04:45:42', '2026-12-03 04:45:42', 20000.00, 0.00, 2),
(5, 5, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:08:10', '2026-12-03 11:08:10', 199989.00, 0.00, NULL),
(6, 6, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:08:35', '2026-12-03 11:08:35', 199989.00, 0.00, NULL),
(7, 7, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:08:55', '2026-12-03 11:08:55', 199989.00, 0.00, NULL),
(8, 8, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:37:46', '2026-12-03 11:37:46', 199989.00, 0.00, NULL),
(9, 9, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:38:07', '2026-12-03 11:38:07', 199989.00, 0.00, NULL),
(10, 10, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 11:38:37', '2026-12-03 11:38:37', 199989.00, 0.00, NULL),
(11, 11, 6, 'abcd', 20000.00, 1, 20000.00, '2026-12-03 11:51:22', '2026-12-03 11:51:22', 20000.00, 0.00, 2),
(12, 12, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-03 12:20:05', '2026-12-03 12:20:05', 50000.00, 0.00, 2),
(13, 13, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-03 14:36:25', '2026-12-03 14:36:25', 50000.00, 0.00, 2),
(14, 14, 6, 'abcd', 20000.00, 1, 20000.00, '2026-12-03 14:47:25', '2026-12-03 14:47:25', 20000.00, 0.00, 2),
(15, 15, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-03 14:49:59', '2026-12-03 14:49:59', 50000.00, 0.00, 2),
(16, 16, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 14:51:49', '2026-12-03 14:51:49', 20000.00, 0.00, 2),
(17, 17, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 14:53:26', '2026-12-03 14:53:26', 199989.00, 0.00, NULL),
(18, 18, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 14:54:53', '2026-12-03 14:54:53', 20000.00, 0.00, 2),
(19, 19, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 14:58:39', '2026-12-03 14:58:39', 20000.00, 0.00, 2),
(20, 20, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-03 15:37:45', '2026-12-03 15:37:45', 50000.00, 0.00, 2),
(21, 21, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 15:38:30', '2026-12-03 15:38:30', 20000.00, 0.00, 2),
(22, 22, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 16:04:43', '2026-12-03 16:04:43', 20000.00, 0.00, 2),
(23, 23, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 16:10:18', '2026-12-03 16:10:18', 199989.00, 0.00, NULL),
(24, 24, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-03 16:13:51', '2026-12-03 16:13:51', 20000.00, 0.00, 2),
(25, 25, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-03 16:23:00', '2026-12-03 16:23:00', 50000.00, 0.00, 2),
(26, 26, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-03 16:27:04', '2026-12-03 16:27:04', 199989.00, 0.00, NULL),
(27, 26, 6, 'abcd', 20000.00, 1, 20000.00, '2026-12-03 16:27:04', '2026-12-03 16:27:04', 20000.00, 0.00, 2),
(28, 27, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-04 00:50:15', '2026-12-04 00:50:15', 199989.00, 0.00, NULL),
(29, 28, NULL, 'kẻtas', 4564646.00, 1, 4564646.00, '2026-12-04 06:48:07', '2026-12-04 06:48:07', 4564646.00, 0.00, 2),
(30, 29, 2, 'Buku Python Dasar', 20000.00, 1, 20000.00, '2026-12-04 06:50:10', '2026-12-04 06:50:10', 20000.00, 0.00, 2),
(31, 30, 5, 'abcf', 50000.00, 1, 50000.00, '2026-12-04 06:51:06', '2026-12-04 06:51:06', 50000.00, 0.00, 2),
(32, 31, 1, 'Poneka', 199989.00, 1, 199989.00, '2026-12-04 08:58:52', '2026-12-04 08:58:52', 199989.00, 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_payment_allocations`
--

CREATE TABLE `order_payment_allocations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `recipient_type` varchar(255) NOT NULL,
  `recipient_id` bigint(20) UNSIGNED NOT NULL,
  `amount_due` bigint(20) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL,
  `confirmed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `order_payment_allocations`
--

INSERT INTO `order_payment_allocations` (`id`, `order_id`, `recipient_type`, `recipient_id`, `amount_due`, `status`, `payment_method`, `confirmed_by`, `confirmed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 0, 199989, 'pending', 'qris', NULL, NULL, '2026-11-29 16:30:04', '2026-11-29 16:30:04'),
(2, 2, 'admin', 0, 199989, 'pending', 'qris', NULL, NULL, '2026-11-29 16:44:28', '2026-11-29 16:44:28'),
(3, 3, 'admin', 0, 199989, 'paid', 'qris', NULL, '2026-12-03 10:26:57', '2026-11-29 17:19:58', '2026-12-03 10:26:57'),
(4, 4, 'seller', 2, 20000, 'pending', 'qris', NULL, NULL, '2026-12-03 04:45:42', '2026-12-03 04:45:42'),
(5, 5, 'admin', 0, 199989, 'pending', 'cod', NULL, NULL, '2026-12-03 11:08:10', '2026-12-03 11:08:10'),
(6, 6, 'admin', 0, 199989, 'pending', 'bank_transfer', NULL, NULL, '2026-12-03 11:08:35', '2026-12-03 11:08:35'),
(7, 7, 'admin', 0, 199989, 'pending', 'qris', NULL, NULL, '2026-12-03 11:08:55', '2026-12-03 11:08:55'),
(8, 8, 'admin', 0, 199989, 'pending', 'cod', NULL, NULL, '2026-12-03 11:37:46', '2026-12-03 11:37:46'),
(9, 9, 'admin', 0, 199989, 'pending', 'bank_transfer', NULL, NULL, '2026-12-03 11:38:07', '2026-12-03 11:38:07'),
(10, 10, 'admin', 0, 199989, 'paid', 'qris', NULL, '2026-12-03 11:47:15', '2026-12-03 11:38:37', '2026-12-03 11:47:15'),
(11, 11, 'seller', 2, 20000, 'paid', 'qris', NULL, '2026-12-03 11:51:36', '2026-12-03 11:51:22', '2026-12-03 11:51:36'),
(12, 12, 'seller', 2, 50000, 'paid', 'qris', NULL, '2026-12-03 12:20:16', '2026-12-03 12:20:05', '2026-12-03 12:20:16'),
(13, 13, 'seller', 2, 50000, 'paid', 'virtual_account', NULL, '2026-12-03 14:38:00', '2026-12-03 14:36:25', '2026-12-03 14:38:00'),
(14, 14, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 14:48:08', '2026-12-03 14:47:25', '2026-12-03 14:48:08'),
(15, 15, 'seller', 2, 50000, 'paid', 'virtual_account', NULL, '2026-12-03 14:50:22', '2026-12-03 14:49:59', '2026-12-03 14:50:22'),
(16, 16, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 14:52:12', '2026-12-03 14:51:49', '2026-12-03 14:52:12'),
(17, 17, 'admin', 0, 199989, 'paid', 'virtual_account', NULL, '2026-12-03 14:53:42', '2026-12-03 14:53:26', '2026-12-03 14:53:42'),
(18, 18, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 14:55:09', '2026-12-03 14:54:53', '2026-12-03 14:55:09'),
(19, 19, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 14:58:55', '2026-12-03 14:58:39', '2026-12-03 14:58:55'),
(20, 20, 'seller', 2, 50000, 'paid', 'cod', 2, '2026-12-03 15:46:55', '2026-12-03 15:37:45', '2026-12-03 15:46:55'),
(21, 21, 'seller', 2, 20000, 'paid', 'qris', NULL, '2026-12-03 15:39:05', '2026-12-03 15:38:30', '2026-12-03 15:39:05'),
(22, 22, 'seller', 2, 20000, 'paid', 'cod', 2, '2026-12-03 16:05:44', '2026-12-03 16:04:43', '2026-12-03 16:05:44'),
(23, 23, 'admin', 0, 199989, 'paid', 'cod', 3, '2026-12-03 16:11:32', '2026-12-03 16:10:18', '2026-12-03 16:11:32'),
(24, 24, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 16:15:42', '2026-12-03 16:13:51', '2026-12-03 16:15:42'),
(25, 25, 'seller', 2, 50000, 'pending', 'virtual_account', NULL, NULL, '2026-12-03 16:23:00', '2026-12-03 16:23:00'),
(26, 26, 'admin', 0, 199989, 'paid', 'virtual_account', NULL, '2026-12-03 16:27:20', '2026-12-03 16:27:04', '2026-12-03 16:27:20'),
(27, 26, 'seller', 2, 20000, 'paid', 'virtual_account', NULL, '2026-12-03 16:27:20', '2026-12-03 16:27:04', '2026-12-03 16:27:20'),
(28, 27, 'admin', 0, 199989, 'paid', 'virtual_account', NULL, '2026-12-04 00:51:28', '2026-12-04 00:50:15', '2026-12-04 00:51:28'),
(29, 28, 'seller', 2, 4564646, 'paid', 'cod', 2, '2026-12-04 06:48:55', '2026-12-04 06:48:07', '2026-12-04 06:48:55'),
(30, 29, 'seller', 2, 20000, 'paid', 'qris', NULL, '2026-12-04 06:50:40', '2026-12-04 06:50:10', '2026-12-04 06:50:40'),
(31, 30, 'seller', 2, 50000, 'paid', 'virtual_account', NULL, '2026-12-04 06:51:22', '2026-12-04 06:51:06', '2026-12-04 06:51:22'),
(32, 31, 'admin', 0, 199989, 'paid', 'virtual_account', NULL, '2026-12-04 08:59:29', '2026-12-04 08:58:52', '2026-12-04 08:59:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL DEFAULT 'midtrans',
  `provider_order_id` varchar(255) NOT NULL,
  `provider_transaction_id` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) NOT NULL DEFAULT 'qris',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `gross_amount` bigint(20) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'IDR',
  `qr_url` longtext DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `response_data` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_transactions`
--

INSERT INTO `payment_transactions` (`id`, `order_id`, `provider`, `provider_order_id`, `provider_transaction_id`, `payment_type`, `status`, `gross_amount`, `currency`, `qr_url`, `expires_at`, `paid_at`, `response_data`, `created_at`, `updated_at`) VALUES
(1, 3, 'midtrans', 'UIN20261129171958UHEW9R', 'c9f9794c-9c1f-4fbb-82f7-62bc8d49bb9b', 'qris', 'pending', 199989, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261129171959pgGyGo1GRxID/qr-code', NULL, NULL, '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"c9f9794c-9c1f-4fbb-82f7-62bc8d49bb9b\",\"order_id\":\"UIN20261129171958UHEW9R\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-11-30 00:19:59\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/c9f9794c-9c1f-4fbb-82f7-62bc8d49bb9b\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261129171959pgGyGo1GRxID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE52043146530336054061999895802ID5908UIN MART6011KULON PROGO61055567162395028A120261129171959pgGyGo1GRxID0703A0163049205\",\"expiry_time\":\"2026-11-30 00:34:59\"}', '2026-11-29 17:19:59', '2026-11-29 17:19:59'),
(2, 4, 'midtrans', 'UIN20261203044542G1GBAB', 'dfe8a3d4-0f86-4c3a-add3-76116f6f97a2', 'qris', 'expire', 20000, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203044629rI7UWp7oEMID/qr-code', NULL, NULL, '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"dfe8a3d4-0f86-4c3a-add3-76116f6f97a2\",\"order_id\":\"UIN20261203044542G1GBAB\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 11:46:29\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/dfe8a3d4-0f86-4c3a-add3-76116f6f97a2\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203044629rI7UWp7oEMID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE5204314653033605405200005802ID5908UIN MART6011KULON PROGO61055567162395028A120261203044629rI7UWp7oEMID0703A0163046B32\",\"expiry_time\":\"2026-12-03 12:01:29\"}', '2026-12-03 04:45:44', '2026-12-03 11:40:10'),
(3, 7, 'midtrans', 'UIN20261203110855OFXUL3', 'd11b2010-978c-4a0e-a892-52f06241a2ed', 'qris', 'pending', 199989, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203110942AIFszey6K0ID/qr-code', NULL, NULL, '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"d11b2010-978c-4a0e-a892-52f06241a2ed\",\"order_id\":\"UIN20261203110855OFXUL3\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 18:09:42\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/d11b2010-978c-4a0e-a892-52f06241a2ed\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203110942AIFszey6K0ID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE52043146530336054061999895802ID5908UIN MART6011KULON PROGO61055567162395028A120261203110942AIFszey6K0ID0703A016304C5BF\",\"expiry_time\":\"2026-12-03 18:24:42\"}', '2026-12-03 11:08:56', '2026-12-03 11:11:29'),
(4, 10, 'midtrans', 'UIN20261203113837UNJF8U', 'e3714865-aab4-42ea-9acb-d40b74fb7fb5', 'qris', 'settlement', 199989, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203113838M4i8Kc6eCdID/qr-code', '2026-12-03 11:53:38', '2026-12-03 11:47:15', '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"e3714865-aab4-42ea-9acb-d40b74fb7fb5\",\"order_id\":\"UIN20261203113837UNJF8U\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 18:38:38\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/e3714865-aab4-42ea-9acb-d40b74fb7fb5\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203113838M4i8Kc6eCdID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE52043146530336054061999895802ID5908UIN MART6011KULON PROGO61055567162395028A120261203113838M4i8Kc6eCdID0703A016304B4F6\",\"expiry_time\":\"2026-12-03 18:53:38\"}', '2026-12-03 11:38:38', '2026-12-03 11:47:18'),
(5, 11, 'midtrans', 'UIN20261203115122JIPTUT', '0c4da97d-8ae9-4a8d-8fe1-f1bb12911b0c', 'qris', 'settlement', 20000, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203115122dgv7n0Ru1OID/qr-code', '2026-12-03 12:06:22', '2026-12-03 11:51:36', '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"0c4da97d-8ae9-4a8d-8fe1-f1bb12911b0c\",\"order_id\":\"UIN20261203115122JIPTUT\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 18:51:22\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/0c4da97d-8ae9-4a8d-8fe1-f1bb12911b0c\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203115122dgv7n0Ru1OID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE5204314653033605405200005802ID5908UIN MART6011KULON PROGO61055567162395028A120261203115122dgv7n0Ru1OID0703A0163045085\",\"expiry_time\":\"2026-12-03 19:06:22\"}', '2026-12-03 11:51:22', '2026-12-03 11:51:36'),
(6, 12, 'midtrans', 'UIN20261203122005MSVWJH', '58354031-e3c1-4335-b1c7-e227ff30e6f7', 'qris', 'settlement', 50000, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203122006iwbVZ9WRpoID/qr-code', '2026-12-03 12:35:06', '2026-12-03 12:20:16', '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"58354031-e3c1-4335-b1c7-e227ff30e6f7\",\"order_id\":\"UIN20261203122005MSVWJH\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"50000.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 19:20:06\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/58354031-e3c1-4335-b1c7-e227ff30e6f7\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203122006iwbVZ9WRpoID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE5204314653033605405500005802ID5908UIN MART6011KULON PROGO61055567162395028A120261203122006iwbVZ9WRpoID0703A01630485B2\",\"expiry_time\":\"2026-12-03 19:35:06\"}', '2026-12-03 12:20:06', '2026-12-03 12:20:16'),
(7, 13, 'midtrans', 'UIN20261203143625L7M8XS', 'da78bed9-c47e-400f-b179-da9bfeac4c06', 'bank_transfer', 'settlement', 50000, 'IDR', NULL, '2026-12-04 14:36:26', '2026-12-03 14:38:00', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"da78bed9-c47e-400f-b179-da9bfeac4c06\",\"order_id\":\"UIN20261203143625L7M8XS\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"50000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:36:26\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779168017095551879950\"}],\"expiry_time\":\"2026-12-04 21:36:26\"}', '2026-12-03 14:36:26', '2026-12-03 14:38:00'),
(8, 14, 'midtrans', 'UIN20261203144725GXGT6N', '25c9b441-f899-42c4-9799-d62b6b449ab8', 'bank_transfer', 'settlement', 20000, 'IDR', NULL, '2026-12-04 14:47:26', '2026-12-03 14:48:08', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"25c9b441-f899-42c4-9799-d62b6b449ab8\",\"order_id\":\"UIN20261203144725GXGT6N\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:47:26\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bni\",\"va_number\":\"9886177989797634\"}],\"expiry_time\":\"2026-12-04 21:47:26\"}', '2026-12-03 14:47:27', '2026-12-03 14:48:08'),
(9, 15, 'midtrans', 'UIN20261203144959P7QHLG', 'dba33bf7-f778-4b7f-96f8-42a7a39aa321', 'bank_transfer', 'settlement', 50000, 'IDR', NULL, '2026-12-04 14:50:00', '2026-12-03 14:50:22', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"dba33bf7-f778-4b7f-96f8-42a7a39aa321\",\"order_id\":\"UIN20261203144959P7QHLG\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"50000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:50:00\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bri\",\"va_number\":\"617797456435585362\"}],\"expiry_time\":\"2026-12-04 21:50:00\"}', '2026-12-03 14:50:00', '2026-12-03 14:50:22'),
(10, 16, 'midtrans', 'UIN20261203145149N8TMWV', 'b01d4c60-77ac-4612-88cd-2ac9612e0644', 'echannel', 'settlement', 20000, 'IDR', NULL, '2026-12-04 14:51:50', '2026-12-03 14:52:12', '{\"status_code\":\"201\",\"status_message\":\"OK, Mandiri Bill transaction is successful\",\"transaction_id\":\"b01d4c60-77ac-4612-88cd-2ac9612e0644\",\"order_id\":\"UIN20261203145149N8TMWV\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"echannel\",\"transaction_time\":\"2026-12-03 21:51:50\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"bill_key\":\"499519442525\",\"biller_code\":\"70012\",\"expiry_time\":\"2026-12-04 21:51:50\"}', '2026-12-03 14:51:50', '2026-12-03 14:52:12'),
(11, 17, 'midtrans', 'UIN20261203145326ALSLV1', 'eb2c1ed0-0444-4caf-83fb-6c4996eeaf53', 'bank_transfer', 'settlement', 199989, 'IDR', NULL, '2026-12-04 14:53:26', '2026-12-03 14:53:42', '{\"status_code\":\"201\",\"status_message\":\"Success, PERMATA VA transaction is successful\",\"transaction_id\":\"eb2c1ed0-0444-4caf-83fb-6c4996eeaf53\",\"order_id\":\"UIN20261203145326ALSLV1\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:53:26\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"permata_va_number\":\"6170000654028731\",\"expiry_time\":\"2026-12-04 21:53:26\"}', '2026-12-03 14:53:27', '2026-12-03 14:53:42'),
(12, 18, 'midtrans', 'UIN20261203145453UFNNAT', 'a836ee94-e07a-4b84-839a-ee969a4be419', 'bank_transfer', 'settlement', 20000, 'IDR', NULL, '2026-12-04 14:54:54', '2026-12-03 14:55:09', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"a836ee94-e07a-4b84-839a-ee969a4be419\",\"order_id\":\"UIN20261203145453UFNNAT\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:54:54\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"cimb\",\"va_number\":\"1779408546849012\"}],\"expiry_time\":\"2026-12-04 21:54:54\"}', '2026-12-03 14:54:54', '2026-12-03 14:55:09'),
(13, 19, 'midtrans', 'UIN20261203145839ETTQPA', 'eab29647-9acf-4b58-8b5f-f0c0d9955312', 'bank_transfer', 'settlement', 20000, 'IDR', NULL, '2026-12-04 14:58:40', '2026-12-03 14:58:55', '{\"status_code\":\"201\",\"status_message\":\"Success, PERMATA VA transaction is successful\",\"transaction_id\":\"eab29647-9acf-4b58-8b5f-f0c0d9955312\",\"order_id\":\"UIN20261203145839ETTQPA\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 21:58:40\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"permata_va_number\":\"6170058434905092\",\"expiry_time\":\"2026-12-04 21:58:40\"}', '2026-12-03 14:58:40', '2026-12-03 14:58:55'),
(14, 21, 'midtrans', 'UIN202612031538305T9CSN', '866fb1fd-4d1a-46eb-9efc-a5535369a37c', 'qris', 'settlement', 20000, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261203153831kYN8OuPq2AID/qr-code', '2026-12-03 15:53:31', '2026-12-03 15:39:04', '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"866fb1fd-4d1a-46eb-9efc-a5535369a37c\",\"order_id\":\"UIN202612031538305T9CSN\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-03 22:38:31\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/866fb1fd-4d1a-46eb-9efc-a5535369a37c\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261203153831kYN8OuPq2AID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE5204314653033605405200005802ID5908UIN MART6011KULON PROGO61055567162395028A120261203153831kYN8OuPq2AID0703A016304665D\",\"expiry_time\":\"2026-12-03 22:53:31\"}', '2026-12-03 15:38:31', '2026-12-03 15:39:04'),
(15, 24, 'midtrans', 'UIN20261203161351WXQAMS', '01d810e1-fd5d-4c11-ba4d-ce86273a713e', 'bank_transfer', 'settlement', 20000, 'IDR', NULL, '2026-12-04 16:13:52', '2026-12-03 16:15:42', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"01d810e1-fd5d-4c11-ba4d-ce86273a713e\",\"order_id\":\"UIN20261203161351WXQAMS\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 23:13:52\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779651653627182859846\"}],\"expiry_time\":\"2026-12-04 23:13:52\"}', '2026-12-03 16:13:52', '2026-12-03 16:15:42'),
(16, 25, 'midtrans', 'UIN20261203162300UZBHVL', '3ffaa67e-00d0-4178-a69a-c10a0a8de8e6', 'bank_transfer', 'pending', 50000, 'IDR', NULL, '2026-12-04 16:23:01', NULL, '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"3ffaa67e-00d0-4178-a69a-c10a0a8de8e6\",\"order_id\":\"UIN20261203162300UZBHVL\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"50000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 23:23:01\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779061626209806724668\"}],\"expiry_time\":\"2026-12-04 23:23:01\"}', '2026-12-03 16:23:01', '2026-12-03 16:26:27'),
(17, 26, 'midtrans', 'UIN20261203162704XUVRMZ', '57a93be4-ca3b-4a76-b8fb-7792c5f796c5', 'bank_transfer', 'settlement', 219989, 'IDR', NULL, '2026-12-04 16:27:05', '2026-12-03 16:27:20', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"57a93be4-ca3b-4a76-b8fb-7792c5f796c5\",\"order_id\":\"UIN20261203162704XUVRMZ\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"219989.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-03 23:27:05\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779871149950018682755\"}],\"expiry_time\":\"2026-12-04 23:27:05\"}', '2026-12-03 16:27:05', '2026-12-03 16:27:20'),
(18, 27, 'midtrans', 'UIN20261204005015HKDNJI', '1d07be85-9151-4915-ad99-d66700e7715b', 'echannel', 'settlement', 199989, 'IDR', NULL, '2026-12-05 00:50:16', '2026-12-04 00:51:28', '{\"status_code\":\"201\",\"status_message\":\"OK, Mandiri Bill transaction is successful\",\"transaction_id\":\"1d07be85-9151-4915-ad99-d66700e7715b\",\"order_id\":\"UIN20261204005015HKDNJI\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"echannel\",\"transaction_time\":\"2026-12-04 07:50:16\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"bill_key\":\"609706601553\",\"biller_code\":\"70012\",\"expiry_time\":\"2026-12-05 07:50:16\"}', '2026-12-04 00:50:16', '2026-12-04 00:51:28'),
(19, 29, 'midtrans', 'UIN20261204065010QL1LTY', '7150fd72-e1c8-4102-9ef7-dee522756619', 'qris', 'settlement', 20000, 'IDR', 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/A120261204065010WLDdwxjjDiID/qr-code', '2026-12-04 07:05:10', '2026-12-04 06:50:40', '{\"status_code\":\"201\",\"status_message\":\"Qris transaction is created\",\"transaction_id\":\"7150fd72-e1c8-4102-9ef7-dee522756619\",\"order_id\":\"UIN20261204065010QL1LTY\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"20000.00\",\"currency\":\"IDR\",\"payment_type\":\"qris\",\"transaction_time\":\"2026-12-04 13:50:10\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"actions\":[{\"name\":\"generate-qr-code\",\"method\":\"GET\",\"url\":\"https:\\/\\/api.sandbox.midtrans.com\\/v2\\/qris\\/7150fd72-e1c8-4102-9ef7-dee522756619\\/qr-code\"},{\"name\":\"generate-qr-code-v2\",\"method\":\"GET\",\"url\":\"https:\\/\\/merchants-app.sbx.midtrans.com\\/v4\\/qris\\/gopay\\/A120261204065010WLDdwxjjDiID\\/qr-code\"}],\"acquirer\":\"gopay\",\"qr_string\":\"00020101021226620014COM.GO-JEK.WWW011993600914368776177900210M6877617790303UKE51440014ID.CO.QRIS.WWW0215AID7774712160640303UKE5204314653033605405200005802ID5908UIN MART6011KULON PROGO61055567162395028A120261204065010WLDdwxjjDiID0703A0163047026\",\"expiry_time\":\"2026-12-04 14:05:10\"}', '2026-12-04 06:50:10', '2026-12-04 06:50:40'),
(20, 30, 'midtrans', 'UIN20261204065106LNKIKV', 'efc57e63-7716-4aa1-ba67-d4a0ca40c858', 'bank_transfer', 'settlement', 50000, 'IDR', NULL, '2026-12-05 06:51:07', '2026-12-04 06:51:22', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"efc57e63-7716-4aa1-ba67-d4a0ca40c858\",\"order_id\":\"UIN20261204065106LNKIKV\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"50000.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-04 13:51:07\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779228624782910345361\"}],\"expiry_time\":\"2026-12-05 13:51:07\"}', '2026-12-04 06:51:07', '2026-12-04 06:51:22'),
(21, 31, 'midtrans', 'UIN20261204085852EXVC9G', 'e2e37657-168f-48f7-a73a-62caa99eccdd', 'bank_transfer', 'settlement', 199989, 'IDR', NULL, '2026-12-05 08:58:53', '2026-12-04 08:59:29', '{\"status_code\":\"201\",\"status_message\":\"Success, Bank Transfer transaction is created\",\"transaction_id\":\"e2e37657-168f-48f7-a73a-62caa99eccdd\",\"order_id\":\"UIN20261204085852EXVC9G\",\"merchant_id\":\"M687761779\",\"gross_amount\":\"199989.00\",\"currency\":\"IDR\",\"payment_type\":\"bank_transfer\",\"transaction_time\":\"2026-12-04 15:58:53\",\"transaction_status\":\"pending\",\"fraud_status\":\"accept\",\"va_numbers\":[{\"bank\":\"bca\",\"va_number\":\"61779033798900108774434\"}],\"expiry_time\":\"2026-12-05 15:58:53\"}', '2026-12-04 08:58:53', '2026-12-04 08:59:29');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `price` decimal(20,2) NOT NULL,
  `stock` bigint(20) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_status` varchar(255) NOT NULL DEFAULT 'approved',
  `submission_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `status`, `created_at`, `updated_at`, `seller_id`, `approval_status`, `submission_token`) VALUES
(1, 7, 'Poneka', 'zz20', 199989.00, 176, 'products/2HMXWWfC6OAYgVE4Pxlr63qyI5cDCOvJe7UC0UK1.jpg', 'active', '2026-11-29 16:05:38', '2026-12-04 08:58:52', NULL, 'approved', NULL),
(2, 3, 'Buku Python Dasar', 'ABC', 20000.00, 12, 'products/AyuOx9LtyQltoFqT0z98U05BzMI77lkSt9S1EoPm.png', 'active', '2026-12-03 03:47:16', '2026-12-04 06:50:10', 2, 'approved', NULL),
(5, 2, 'abcf', 'zzzzz', 50000.00, 9, 'products/1sy3bFWSFwIwq6MJAG7Ku6dvZ3b8nHrHABPXs64U.png', 'active', '2026-12-03 03:58:09', '2026-12-04 06:51:06', 2, 'approved', '10eab08a-80c1-41f3-8bf6-25ab3eeb8d24'),
(6, 8, 'abcd', 'ssss', 20000.00, 6, 'products/1QgASVx33F9oCtRo6n8ulT7h7SUeJe2DRNtODOT0.png', 'active', '2026-12-03 04:06:02', '2026-12-03 16:27:04', 2, 'approved', 'ff492d0e-c62c-420b-8a8c-89bf2d853a7c');

-- --------------------------------------------------------

--
-- Table structure for table `product_discounts`
--

CREATE TABLE `product_discounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `percentage` bigint(20) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_discounts`
--

INSERT INTO `product_discounts` (`id`, `product_id`, `percentage`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 0, NULL, NULL, '2026-12-05 14:38:57', '2026-12-05 15:00:28'),
(2, 6, 0, 0, NULL, NULL, '2026-12-05 15:02:11', '2026-12-05 15:02:31');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'products/wPn2iBQHR7aWpyCechsilzKa39ZmFprU2Wk876Gu.jpg', 1, '2026-11-29 16:05:38', '2026-11-29 16:05:38'),
(2, 1, 'products/fuoSIK70HrEXua32PAoWL8lEmp9qb1I2Rtt4PYXg.jpg', 2, '2026-11-29 16:05:38', '2026-11-29 16:05:38'),
(3, 1, 'products/IvRYbrCR3U8rOd4xkWZW4TmF507UMz13scwf4Ev5.jpg', 3, '2026-11-29 16:05:38', '2026-11-29 16:05:38'),
(4, 2, 'products/mbgIHiXf71mGwynou6HKVPuNYORfuW8VmEisZL5C.png', 1, '2026-12-03 03:47:16', '2026-12-03 03:47:16'),
(5, 2, 'products/D73jBnQQNLA3ArojMpoCujuFtUgJMZyL6jgvCY3k.png', 2, '2026-12-03 03:47:16', '2026-12-03 03:47:16'),
(6, 2, 'products/SLFh85efqvyE8pKWAxoppOMSTQbx0kM1PPhkeQv2.png', 3, '2026-12-03 03:47:16', '2026-12-03 03:47:16'),
(13, 5, 'products/lwn558vlKqMptSvS91iglsSeQHqMDfNoRMGWNLKM.png', 1, '2026-12-03 03:58:09', '2026-12-03 03:58:09'),
(14, 5, 'products/yZ2gqqqjcFD1AzDB2LZ6SyCqUbXImgoZ6ZveGNLO.png', 2, '2026-12-03 03:58:09', '2026-12-03 03:58:09'),
(15, 5, 'products/eoZ5Iho1fDpibveYVuwO6PElgxUPqFXWzDNxsbBw.png', 3, '2026-12-03 03:58:09', '2026-12-03 03:58:09'),
(16, 6, 'products/ENNEBuWJcd7fiRV5EKaj14peXL0PG6I6T3wo2Dtw.png', 1, '2026-12-03 04:06:02', '2026-12-03 04:06:02'),
(17, 6, 'products/LxbtTWpx2pQs3CQ2pM5yTehOUIr4ObchPn7KS8nK.png', 2, '2026-12-03 04:06:02', '2026-12-03 04:06:02'),
(18, 6, 'products/7j4szXJOpeJbr8VNyc63eMIis4IiZ753rXTzVGHh.png', 3, '2026-12-03 04:06:02', '2026-12-03 04:06:02');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'percentage',
  `value` decimal(20,2) NOT NULL,
  `min_order_amount` decimal(20,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` decimal(20,2) DEFAULT NULL,
  `usage_limit` bigint(20) DEFAULT NULL,
  `used_count` bigint(20) NOT NULL DEFAULT 0,
  `is_stackable` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `name`, `code`, `type`, `value`, `min_order_amount`, `max_discount_amount`, `usage_limit`, `used_count`, `is_stackable`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator', 'ABC', 'percentage', 10.00, 0.00, NULL, NULL, 0, 1, 0, '2026-12-05 21:07:00', '2026-12-19 21:07:00', '2026-12-04 14:07:19', '2026-12-04 14:07:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seller_applications`
--

CREATE TABLE `seller_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `shop_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `admin_note` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `seller_applications`
--

INSERT INTO `seller_applications` (`id`, `user_id`, `shop_name`, `phone`, `description`, `status`, `reviewed_by`, `reviewed_at`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 2, 'Satria Buku', '0986148370', NULL, 'approved', NULL, '2026-11-29 17:26:40', NULL, '2026-11-29 17:22:38', '2026-11-29 17:26:40'),
(2, 4, 'UIN Mart Store', '080000000001', 'Toko demo UIN Mart', 'approved', 3, '2026-12-03 07:11:47', NULL, '2026-12-03 07:11:47', '2026-12-03 07:11:47');

-- --------------------------------------------------------

--
-- Table structure for table `seller_bank_accounts`
--

CREATE TABLE `seller_bank_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `bank_code` varchar(255) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_number` longtext NOT NULL,
  `account_holder` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `verification_status` varchar(255) NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `verification_note` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_bank_accounts`
--

INSERT INTO `seller_bank_accounts` (`id`, `seller_id`, `bank_code`, `bank_name`, `account_number`, `account_holder`, `is_default`, `is_active`, `verification_status`, `verified_by`, `verified_at`, `verification_note`, `created_at`, `updated_at`) VALUES
(1, 2, 'bsi', 'Bank Syariah Indonesia (BSI)', 'eyJpdiI6InYzb2I3R2x3a04xU0xKQ0lMaFgxS0E9PSIsInZhbHVlIjoieXRaems5ZUl5RWpreEFqeFl6c3F5Zz09IiwibWFjIjoiMDg1ZjkxYjYwNzE1OWIwOWMxZjgyYmFlYmI3OTEwZjRmZmU1YmY4MzMxYjYwODg2YTE4N2VjMjRhMGM3ZTUzYiIsInRhZyI6IiJ9', 'SAFIY DEMO', 1, 1, 'rejected', 3, '2026-12-04 05:24:22', 'abc demno', '2026-12-03 12:45:41', '2026-12-04 05:24:22'),
(2, 2, 'bsi', 'Bank Syariah Indonesia (BSI)', 'eyJpdiI6IlBoY1J6SjYzenVRYmMvMnprNURwMWc9PSIsInZhbHVlIjoiZlJEWnU1Z0NHK29VNFpVL094V1Brdz09IiwibWFjIjoiNzg5NDMwNWFhMjA0NmZjZjAxY2M3MmIzOTg4ODQxMjdmYzIxOWY2MTA2MTkyNWYyNTkzYjM4NWE1YTRlYjMyNyIsInRhZyI6IiJ9', 'SAFIY DEMO', 0, 1, 'verified', 3, '2026-12-03 13:03:01', 'Rekening simulasi disetujui oleh Admin.', '2026-12-03 12:46:22', '2026-12-03 13:03:01');

-- --------------------------------------------------------

--
-- Table structure for table `seller_order_fulfillments`
--

CREATE TABLE `seller_order_fulfillments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `delivery_method` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `delivery_address` longtext DEFAULT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `handed_over_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `schedule_status` varchar(255) NOT NULL DEFAULT 'not_proposed',
  `schedule_note` longtext DEFAULT NULL,
  `schedule_change_reason` longtext DEFAULT NULL,
  `schedule_confirmed_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `seller_order_fulfillments`
--

INSERT INTO `seller_order_fulfillments` (`id`, `order_id`, `seller_id`, `delivery_method`, `status`, `delivery_address`, `pickup_location`, `confirmed_at`, `handed_over_at`, `completed_at`, `created_at`, `updated_at`, `scheduled_at`, `schedule_status`, `schedule_note`, `schedule_change_reason`, `schedule_confirmed_at`) VALUES
(1, 4, 2, 'pickup', 'pending', NULL, 'Area Kampus UIN', NULL, NULL, NULL, '2026-12-03 04:45:42', '2026-12-03 04:45:42', NULL, 'not_proposed', NULL, NULL, NULL),
(2, 11, 2, 'pickup', 'completed', NULL, 'Area Kampus UIN', '2026-12-03 12:30:59', '2026-12-03 12:31:17', '2026-12-03 12:32:14', '2026-12-03 11:51:22', '2026-12-03 12:32:14', '2026-12-03 20:30:00', 'confirmed', NULL, NULL, '2026-12-03 12:30:52'),
(3, 12, 2, 'pickup', 'pending', NULL, 'Area Kampus UIN', NULL, NULL, NULL, '2026-12-03 12:20:05', '2026-12-03 12:20:05', NULL, 'not_proposed', NULL, NULL, NULL),
(4, 13, 2, 'pickup', 'completed', NULL, 'Area Kampus UIN', '2026-12-03 14:42:23', '2026-12-03 14:42:39', '2026-12-03 14:43:03', '2026-12-03 14:36:25', '2026-12-03 14:43:03', '2026-12-03 22:42:00', 'confirmed', NULL, NULL, '2026-12-03 14:42:16'),
(5, 14, 2, 'seller_delivery', 'pending', 'sss', NULL, NULL, NULL, NULL, '2026-12-03 14:47:25', '2026-12-03 14:47:25', NULL, 'not_proposed', NULL, NULL, NULL),
(6, 15, 2, 'seller_delivery', 'pending', 'aa', NULL, NULL, NULL, NULL, '2026-12-03 14:49:59', '2026-12-03 14:49:59', NULL, 'not_proposed', NULL, NULL, NULL),
(7, 16, 2, 'seller_delivery', 'pending', 'aa', NULL, NULL, NULL, NULL, '2026-12-03 14:51:49', '2026-12-03 14:51:49', NULL, 'not_proposed', NULL, NULL, NULL),
(8, 18, 2, 'seller_delivery', 'pending', 'dd', NULL, NULL, NULL, NULL, '2026-12-03 14:54:53', '2026-12-03 14:54:53', NULL, 'not_proposed', NULL, NULL, NULL),
(9, 19, 2, 'seller_delivery', 'preparing', 'â', NULL, '2026-12-04 12:57:05', NULL, NULL, '2026-12-03 14:58:39', '2026-12-04 12:57:36', '2026-12-04 20:59:00', 'confirmed', NULL, NULL, '2026-12-04 12:57:20'),
(10, 20, 2, 'seller_delivery', 'completed', 'dd', NULL, '2026-12-03 15:43:43', '2026-12-03 15:43:57', '2026-12-03 15:44:29', '2026-12-03 15:37:45', '2026-12-03 15:44:29', '2026-12-03 23:43:00', 'confirmed', NULL, NULL, '2026-12-03 15:43:37'),
(11, 21, 2, 'seller_delivery', 'preparing', 'ss', NULL, '2026-12-04 03:17:46', NULL, NULL, '2026-12-03 15:38:30', '2026-12-04 03:21:16', '2026-12-05 00:19:00', 'confirmed', 'abc', NULL, '2026-12-04 03:21:16'),
(12, 22, 2, 'seller_delivery', 'completed', 'aaa', NULL, '2026-12-03 16:05:21', '2026-12-03 16:05:36', '2026-12-03 16:06:06', '2026-12-03 16:04:43', '2026-12-03 16:06:06', NULL, 'not_proposed', NULL, NULL, NULL),
(13, 24, 2, 'seller_delivery', 'completed', 'ss', NULL, '2026-12-03 16:17:50', '2026-12-03 16:18:06', '2026-12-03 16:18:48', '2026-12-03 16:13:51', '2026-12-03 16:18:48', NULL, 'not_proposed', NULL, NULL, NULL),
(14, 25, 2, 'seller_delivery', 'handed_over', 'ffff', NULL, '2026-12-04 03:08:27', '2026-12-04 03:08:49', NULL, '2026-12-03 16:23:00', '2026-12-04 03:08:50', NULL, 'not_proposed', NULL, NULL, NULL),
(15, 26, 2, 'seller_delivery', 'completed', 'aaaa', NULL, '2026-12-03 16:30:07', '2026-12-03 16:30:21', '2026-12-03 16:30:47', '2026-12-03 16:27:04', '2026-12-03 16:30:47', '2026-12-03 23:30:00', 'confirmed', NULL, NULL, '2026-12-03 16:30:01'),
(16, 28, 2, 'seller_delivery', 'completed', 'sss', NULL, '2026-12-04 06:48:45', '2026-12-04 06:48:51', '2026-12-04 06:49:20', '2026-12-04 06:48:07', '2026-12-04 06:49:20', '2026-12-04 15:48:00', 'confirmed', NULL, NULL, '2026-12-04 06:48:39'),
(17, 29, 2, 'pickup', 'pending', NULL, 'Area Kampus UIN', NULL, NULL, NULL, '2026-12-04 06:50:10', '2026-12-04 06:50:10', NULL, 'not_proposed', NULL, NULL, NULL),
(18, 30, 2, 'seller_delivery', 'pending', 'sss', NULL, NULL, NULL, NULL, '2026-12-04 06:51:06', '2026-12-04 06:51:06', NULL, 'not_proposed', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seller_wallets`
--

CREATE TABLE `seller_wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `available_balance` bigint(20) NOT NULL DEFAULT 0,
  `held_balance` bigint(20) NOT NULL DEFAULT 0,
  `withdrawal_balance` bigint(20) NOT NULL DEFAULT 0,
  `total_income` bigint(20) NOT NULL DEFAULT 0,
  `total_withdrawn` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_wallets`
--

INSERT INTO `seller_wallets` (`id`, `seller_id`, `available_balance`, `held_balance`, `withdrawal_balance`, `total_income`, `total_withdrawn`, `created_at`, `updated_at`) VALUES
(1, 2, 100000, 270000, 0, 380000, 10000, '2026-12-03 12:04:38', '2026-12-04 06:51:23'),
(2, 4, 0, 0, 0, 0, 0, '2026-12-03 12:09:42', '2026-12-03 12:09:42');

-- --------------------------------------------------------

--
-- Table structure for table `seller_wallet_transactions`
--

CREATE TABLE `seller_wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `allocation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `amount` bigint(20) NOT NULL,
  `available_before` bigint(20) NOT NULL DEFAULT 0,
  `available_after` bigint(20) NOT NULL DEFAULT 0,
  `held_before` bigint(20) NOT NULL DEFAULT 0,
  `held_after` bigint(20) NOT NULL DEFAULT 0,
  `withdrawal_before` bigint(20) NOT NULL DEFAULT 0,
  `withdrawal_after` bigint(20) NOT NULL DEFAULT 0,
  `reference_key` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_wallet_transactions`
--

INSERT INTO `seller_wallet_transactions` (`id`, `wallet_id`, `seller_id`, `order_id`, `allocation_id`, `type`, `amount`, `available_before`, `available_after`, `held_before`, `held_after`, `withdrawal_before`, `withdrawal_after`, `reference_key`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 11, 11, 'income_held', 20000, 0, 0, 0, 20000, 0, 0, 'sandbox-income-held:11', 'Pendapatan QRIS Sandbox - UIN20261203115122JIPTUT', '2026-12-03 12:06:11', '2026-12-03 12:06:11'),
(2, 1, 2, 12, 12, 'income_held', 50000, 0, 0, 20000, 70000, 0, 0, 'sandbox-income-held:12', 'Pendapatan QRIS Sandbox - UIN20261203122005MSVWJH', '2026-12-03 12:20:17', '2026-12-03 12:20:17'),
(3, 1, 2, 11, 11, 'income_released', 20000, 0, 20000, 70000, 50000, 0, 0, 'sandbox-income-released:11', 'Saldo tersedia QRIS Sandbox - UIN20261203115122JIPTUT', '2026-12-03 12:32:15', '2026-12-03 12:32:15'),
(4, 1, 2, NULL, NULL, 'withdrawal_requested', 10000, 20000, 10000, 50000, 50000, 0, 10000, 'sandbox-withdrawal-requested:1', 'Pengajuan penarikan dana simulasi', '2026-12-03 13:19:37', '2026-12-03 13:19:37'),
(5, 1, 2, NULL, NULL, 'withdrawal_completed', 10000, 10000, 10000, 50000, 50000, 10000, 0, 'sandbox-withdrawal_completed:1', 'Pencairan dana simulasi selesai', '2026-12-03 13:26:33', '2026-12-03 13:26:33'),
(6, 1, 2, NULL, NULL, 'withdrawal_requested', 10000, 10000, 0, 50000, 50000, 0, 10000, 'sandbox-withdrawal-requested:2', 'Pengajuan penarikan dana simulasi', '2026-12-03 13:37:11', '2026-12-03 13:37:11'),
(7, 1, 2, NULL, NULL, 'withdrawal_rejected', 10000, 0, 10000, 50000, 50000, 10000, 0, 'sandbox-withdrawal_rejected:2', 'Penarikan ditolak, saldo dikembalikan', '2026-12-03 13:38:23', '2026-12-03 13:38:23'),
(8, 1, 2, 13, 13, 'income_held', 50000, 10000, 10000, 50000, 100000, 0, 0, 'sandbox-income-held:13', 'Pendapatan Midtrans Sandbox - UIN20261203143625L7M8XS', '2026-12-03 14:38:00', '2026-12-03 14:38:00'),
(9, 1, 2, 13, 13, 'income_released', 50000, 10000, 60000, 100000, 50000, 0, 0, 'sandbox-income-released:13', 'Saldo tersedia Midtrans Sandbox - UIN20261203143625L7M8XS', '2026-12-03 14:43:05', '2026-12-03 14:43:05'),
(10, 1, 2, 14, 14, 'income_held', 20000, 60000, 60000, 50000, 70000, 0, 0, 'sandbox-income-held:14', 'Pendapatan Midtrans Sandbox - UIN20261203144725GXGT6N', '2026-12-03 14:48:09', '2026-12-03 14:48:09'),
(11, 1, 2, 15, 15, 'income_held', 50000, 60000, 60000, 70000, 120000, 0, 0, 'sandbox-income-held:15', 'Pendapatan Midtrans Sandbox - UIN20261203144959P7QHLG', '2026-12-03 14:50:22', '2026-12-03 14:50:22'),
(12, 1, 2, 16, 16, 'income_held', 20000, 60000, 60000, 120000, 140000, 0, 0, 'sandbox-income-held:16', 'Pendapatan Midtrans Sandbox - UIN20261203145149N8TMWV', '2026-12-03 14:52:13', '2026-12-03 14:52:13'),
(13, 1, 2, 18, 18, 'income_held', 20000, 60000, 60000, 140000, 160000, 0, 0, 'sandbox-income-held:18', 'Pendapatan Midtrans Sandbox - UIN20261203145453UFNNAT', '2026-12-03 14:55:09', '2026-12-03 14:55:09'),
(14, 1, 2, 19, 19, 'income_held', 20000, 60000, 60000, 160000, 180000, 0, 0, 'sandbox-income-held:19', 'Pendapatan Midtrans Sandbox - UIN20261203145839ETTQPA', '2026-12-03 14:58:56', '2026-12-03 14:58:56'),
(15, 1, 2, 21, 21, 'income_held', 20000, 60000, 60000, 180000, 200000, 0, 0, 'sandbox-income-held:21', 'Pendapatan Midtrans Sandbox - UIN202612031538305T9CSN', '2026-12-03 15:39:05', '2026-12-03 15:39:05'),
(16, 1, 2, 24, 24, 'income_held', 20000, 60000, 60000, 200000, 220000, 0, 0, 'sandbox-income-held:24', 'Pendapatan Midtrans Sandbox - UIN20261203161351WXQAMS', '2026-12-03 16:15:43', '2026-12-03 16:15:43'),
(17, 1, 2, 24, 24, 'income_released', 20000, 60000, 80000, 220000, 200000, 0, 0, 'sandbox-income-released:24', 'Saldo tersedia Midtrans Sandbox - UIN20261203161351WXQAMS', '2026-12-03 16:18:50', '2026-12-03 16:18:50'),
(18, 1, 2, 26, 27, 'income_held', 20000, 80000, 80000, 200000, 220000, 0, 0, 'sandbox-income-held:27', 'Pendapatan Midtrans Sandbox - UIN20261203162704XUVRMZ', '2026-12-03 16:27:21', '2026-12-03 16:27:21'),
(19, 1, 2, 26, 27, 'income_released', 20000, 80000, 100000, 220000, 200000, 0, 0, 'sandbox-income-released:27', 'Saldo tersedia Midtrans Sandbox - UIN20261203162704XUVRMZ', '2026-12-03 16:33:05', '2026-12-03 16:33:05'),
(20, 1, 2, 29, 30, 'income_held', 20000, 100000, 100000, 200000, 220000, 0, 0, 'sandbox-income-held:30', 'Pendapatan Midtrans Sandbox - UIN20261204065010QL1LTY', '2026-12-04 06:50:41', '2026-12-04 06:50:41'),
(21, 1, 2, 30, 31, 'income_held', 50000, 100000, 100000, 220000, 270000, 0, 0, 'sandbox-income-held:31', 'Pendapatan Midtrans Sandbox - UIN20261204065106LNKIKV', '2026-12-04 06:51:23', '2026-12-04 06:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `seller_withdrawals`
--

CREATE TABLE `seller_withdrawals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `withdrawal_number` varchar(255) NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `bank_account_id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_number` longtext NOT NULL,
  `account_holder` varchar(255) NOT NULL,
  `amount` bigint(20) NOT NULL,
  `admin_fee` bigint(20) NOT NULL DEFAULT 0,
  `net_amount` bigint(20) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `processed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `transfer_reference` varchar(255) DEFAULT NULL,
  `transfer_proof` varchar(255) DEFAULT NULL,
  `seller_note` longtext DEFAULT NULL,
  `admin_note` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seller_withdrawals`
--

INSERT INTO `seller_withdrawals` (`id`, `withdrawal_number`, `seller_id`, `wallet_id`, `bank_account_id`, `bank_name`, `account_number`, `account_holder`, `amount`, `admin_fee`, `net_amount`, `status`, `processed_by`, `approved_at`, `completed_at`, `rejected_at`, `transfer_reference`, `transfer_proof`, `seller_note`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 'WD-33ab657c-3367-48f8-96e7-81e841ecf423', 2, 1, 2, 'Bank Syariah Indonesia (BSI)', 'eyJpdiI6Ilp3cVVDb01iYzJJeFFhVVRSeXY3UVE9PSIsInZhbHVlIjoiOUkrTVlDaTBPTFF6MDZ1cmNUaC8wdz09IiwibWFjIjoiOTdiODYxYWVmOGY1MTI2YTY5MTZlMzljYmYxYWQzMzE1MGIxMzRmMTkzZTg5MGQ1ZmU1NzBiMzNlMzM0ZGY1NyIsInRhZyI6IiJ9', 'SAFIY DEMO', 10000, 0, 10000, 'completed', 3, '2026-12-03 13:26:11', '2026-12-03 13:26:33', NULL, 'SIM-WD-1', NULL, NULL, 'Pencairan dana simulasi selesai. Tidak ada transfer nyata.', '2026-12-03 13:19:37', '2026-12-03 13:26:33'),
(2, 'WD-e2fbe015-350b-4b3c-baa7-d14d6ed11518', 2, 1, 2, 'Bank Syariah Indonesia (BSI)', 'eyJpdiI6IjZGMGdMSVRzT1ptbk9PckNJQUI1ZGc9PSIsInZhbHVlIjoiK0paUW85WnBWaW9WNTJYd29oZU1QZz09IiwibWFjIjoiMTAyMzFlZGI2ZTU5YTRkM2U0YzgxMDA1ZWYxNjhjOGI4MGYwZTllMDA0YTM5Y2E3ZTBkMTg5Y2NjMDVjMGM3MCIsInRhZyI6IiJ9', 'SAFIY DEMO', 10000, 0, 10000, 'rejected', 3, NULL, NULL, '2026-12-03 13:38:23', NULL, NULL, NULL, 'abc demo', '2026-12-03 13:37:11', '2026-12-03 13:38:23');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` longtext DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('NrTbUVjGDDvjadeFxgIoCP2zTA74zIJGwQqKvZLZ', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Avast/156.0.0.0', 'eyJfdG9rZW4iOiJnWkNORmRnZUw5MnVmZjRrVUdrdmFuelV2MUNJNWRkaW9RYW1RTktnIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjQsInBhc3N3b3JkX2hhc2hfd2ViIjoiZmQxNTJkM2ZmYjAxMjViMTY0MmJhZjNkMGM4OWUxMDk4MjkyYmUwMWFjMGI5YjlkN2RkOTMwMTA4MjJmODNhYyJ9', 1796490610),
('nTTCqYtjkEkextodhsixRiud0TcvTWT50SK656W5', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ2MzhoV2RRS1J2bkhPNldUQncwU0FZbEFERTRERDU2SUNqTmxiZXE3IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MywicGFzc3dvcmRfaGFzaF93ZWIiOiIzMGE1NTM5MDJjNTk0YzhmMWNjYzBjMWVmNTU2MTQ0OTU0MzE2ZWM1YTVkYzlhNGZjN2Q5MTdmNjJmMDIyNGU0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcHJvZHVrXC8xXC9lZGl0Iiwicm91dGUiOiJhZG1pbi5wcm9kdWN0cy5lZGl0In19', 1796502405),
('SB44k81MpkqtpWfs3efk8nADkh9gH4tTy0reC8va', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36 Avast/156.0.0.0', 'eyJfdG9rZW4iOiJXUm1vUE9hSFpMMXhoMExrb214eGJaR04xbUxKMUNLY1BpdXd1bWh2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tYXN1ayIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796498378),
('svozcjKYHcfB1xyldpkYE0c88Zvmt5hiuFKE1gwZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'eyJfdG9rZW4iOiJKU3BzdGo4SU1EVHNtNFB1QzE3MVNTNVhWNGhhaUFLU3hWdFBtazVnIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tYXN1ayIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796490562);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `nim` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `role`, `nim`, `whatsapp`) VALUES
(2, 'safiy', 'safiy@gmail.com', NULL, '$2y$12$9n.T9gh6nhFp87/TDV6NeujPGrLc4TTqrlVJ/oeklVDLQ3nLY8GBK', NULL, '2026-11-29 16:06:16', '2026-12-05 11:47:20', 'safiy', 'customer', '2417020130', NULL),
(3, 'Administrator', 'admin@gmail.com', NULL, '$2y$12$tMoun08x5J4ifhlwpAbio.2Y6SyaZ./uvdIpC0XzogYGeryO82xBy', NULL, '2026-12-03 07:11:47', '2026-12-03 07:11:47', 'admin', 'admin', '9999999901', NULL),
(4, 'User UIN Mart', 'user@gmail.com', NULL, '$2y$12$Wi5Ladp9ETgpaih.f1zpn.zW4.3Oewa9Q0dFFBdbuADqmL0bHK6CO', NULL, '2026-12-03 07:11:47', '2026-12-04 12:35:44', 'user', 'customer', '9999999902', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_order_fulfillments`
--
ALTER TABLE `admin_order_fulfillments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_order_fulfillments_order_id_unique` (`order_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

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
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
  ADD KEY `promotion_id` (`promotion_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_seller_id_index` (`seller_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `order_payment_allocations`
--
ALTER TABLE `order_payment_allocations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_order_payment_recipient` (`order_id`,`recipient_type`,`recipient_id`),
  ADD KEY `confirmed_by` (`confirmed_by`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_transactions_provider_order_id_unique` (`provider_order_id`),
  ADD UNIQUE KEY `payment_transactions_provider_transaction_id_unique` (`provider_transaction_id`),
  ADD KEY `payment_transactions_status_index` (`status`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_submission_token_unique` (`submission_token`),
  ADD KEY `products_approval_status_index` (`approval_status`),
  ADD KEY `products_seller_id_index` (`seller_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_discounts_product_id_unique` (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promotions_code_unique` (`code`);

--
-- Indexes for table `seller_applications`
--
ALTER TABLE `seller_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_applications_user_id_unique` (`user_id`),
  ADD KEY `seller_applications_status_index` (`status`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indexes for table `seller_bank_accounts`
--
ALTER TABLE `seller_bank_accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_bank_accounts_seller_id_is_active_index` (`seller_id`,`is_active`),
  ADD KEY `verified_by` (`verified_by`);

--
-- Indexes for table `seller_order_fulfillments`
--
ALTER TABLE `seller_order_fulfillments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_order_fulfillments_order_id_seller_id_unique` (`order_id`,`seller_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `seller_wallets`
--
ALTER TABLE `seller_wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_wallets_seller_id_unique` (`seller_id`);

--
-- Indexes for table `seller_wallet_transactions`
--
ALTER TABLE `seller_wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_wallet_transactions_reference_key_unique` (`reference_key`),
  ADD KEY `seller_wallet_transactions_order_id_type_index` (`order_id`,`type`),
  ADD KEY `seller_wallet_transactions_seller_id_created_at_index` (`seller_id`,`created_at`),
  ADD KEY `allocation_id` (`allocation_id`),
  ADD KEY `wallet_id` (`wallet_id`);

--
-- Indexes for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_withdrawals_withdrawal_number_unique` (`withdrawal_number`),
  ADD UNIQUE KEY `seller_withdrawals_transfer_reference_unique` (`transfer_reference`),
  ADD KEY `seller_withdrawals_seller_id_status_index` (`seller_id`,`status`),
  ADD KEY `processed_by` (`processed_by`),
  ADD KEY `bank_account_id` (`bank_account_id`),
  ADD KEY `wallet_id` (`wallet_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`),
  ADD KEY `sessions_user_id_index` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nim_unique` (`nim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_order_fulfillments`
--
ALTER TABLE `admin_order_fulfillments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `order_payment_allocations`
--
ALTER TABLE `order_payment_allocations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_discounts`
--
ALTER TABLE `product_discounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seller_applications`
--
ALTER TABLE `seller_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seller_bank_accounts`
--
ALTER TABLE `seller_bank_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `seller_order_fulfillments`
--
ALTER TABLE `seller_order_fulfillments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seller_wallets`
--
ALTER TABLE `seller_wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `seller_wallet_transactions`
--
ALTER TABLE `seller_wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_order_fulfillments`
--
ALTER TABLE `admin_order_fulfillments`
  ADD CONSTRAINT `admin_order_fulfillments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `order_payment_allocations`
--
ALTER TABLE `order_payment_allocations`
  ADD CONSTRAINT `order_payment_allocations_ibfk_1` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `order_payment_allocations_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD CONSTRAINT `product_discounts_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `seller_applications`
--
ALTER TABLE `seller_applications`
  ADD CONSTRAINT `seller_applications_ibfk_1` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `seller_bank_accounts`
--
ALTER TABLE `seller_bank_accounts`
  ADD CONSTRAINT `seller_bank_accounts_ibfk_1` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_bank_accounts_ibfk_2` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION;

--
-- Constraints for table `seller_order_fulfillments`
--
ALTER TABLE `seller_order_fulfillments`
  ADD CONSTRAINT `seller_order_fulfillments_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_order_fulfillments_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `seller_wallets`
--
ALTER TABLE `seller_wallets`
  ADD CONSTRAINT `seller_wallets_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION;

--
-- Constraints for table `seller_wallet_transactions`
--
ALTER TABLE `seller_wallet_transactions`
  ADD CONSTRAINT `seller_wallet_transactions_ibfk_1` FOREIGN KEY (`allocation_id`) REFERENCES `order_payment_allocations` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_wallet_transactions_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_wallet_transactions_ibfk_3` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_wallet_transactions_ibfk_4` FOREIGN KEY (`wallet_id`) REFERENCES `seller_wallets` (`id`) ON UPDATE NO ACTION;

--
-- Constraints for table `seller_withdrawals`
--
ALTER TABLE `seller_withdrawals`
  ADD CONSTRAINT `seller_withdrawals_ibfk_1` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_withdrawals_ibfk_2` FOREIGN KEY (`bank_account_id`) REFERENCES `seller_bank_accounts` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_withdrawals_ibfk_3` FOREIGN KEY (`wallet_id`) REFERENCES `seller_wallets` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `seller_withdrawals_ibfk_4` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
