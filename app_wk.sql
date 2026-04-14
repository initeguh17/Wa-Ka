-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 06, 2026 at 12:12 PM
-- Server version: 8.0.30
-- PHP Version: 8.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app_wk`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `product_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorits`
--

CREATE TABLE `favorits` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_type` enum('admin','supplier') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favorits`
--

INSERT INTO `favorits` (`id`, `user_id`, `product_id`, `product_type`, `created_at`, `updated_at`) VALUES
(2, 3, 2, 'admin', '2025-11-06 22:42:15', '2025-11-06 22:42:15'),
(3, 3, 4, 'admin', '2026-01-11 19:26:32', '2026-01-11 19:26:32'),
(4, 3, 2, 'supplier', '2026-01-11 19:26:41', '2026-01-11 19:26:41'),
(5, 3, 5, 'supplier', '2026-01-11 19:31:18', '2026-01-11 19:31:18'),
(6, 3, 1, 'supplier', '2026-01-11 19:31:24', '2026-01-11 19:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `gajis`
--

CREATE TABLE `gajis` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `gaji_pokok` decimal(12,2) NOT NULL,
  `bonus` decimal(12,2) NOT NULL DEFAULT '0.00',
  `potongan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gajis`
--

INSERT INTO `gajis` (`id`, `user_id`, `tanggal`, `gaji_pokok`, `bonus`, `potongan`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 4, '2025-12-01', '350000.00', '20000.00', '35000.00', 'Gaji 1 bulan', '2025-12-07 00:16:27', '2025-12-07 00:16:27'),
(2, 1, '2025-12-01', '500000.00', '50000.00', '45000.00', 'Gaji 1 Bulan', '2025-12-07 00:17:36', '2025-12-07 00:17:36'),
(3, 7, '2026-01-01', '350000.00', '20000.00', '35000.00', 'Gaji 1 Bulan', '2026-01-11 19:09:14', '2026-01-11 19:11:51'),
(4, 10, '2026-04-01', '350000.00', '20000.00', '35000.00', 'gaji', '2026-04-05 22:48:36', '2026-04-05 22:48:52'),
(5, 11, '2026-04-01', '350000.00', '20000.00', '35000.00', 'gaji', '2026-04-05 22:49:21', '2026-04-05 22:49:21');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_25_013726_create_products_table', 2),
(5, '2025_10_25_022156_create_promos_table', 3),
(6, '2025_10_25_033844_create_carts_table', 4),
(7, '2025_10_25_232557_create_supplier_products_table', 5),
(8, '2025_10_27_085519_create_favorits_table', 6),
(9, '2025_10_29_054223_create_orders_table', 7),
(10, '2025_10_29_054421_create_order_items_table', 8),
(11, '2025_11_03_040805_create_ulasan_produks_table', 9),
(12, '2025_11_03_041140_create_ulasan_deliveries_table', 10),
(13, '2025_11_03_041542_create_ulasan_deliveries_table', 11),
(14, '2025_12_07_072233_create_pengeluarans_table', 12),
(15, '2025_12_07_080023_create_gajis_table', 13);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('menunggu','diproses','dikirim','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `metode_bayar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'COD',
  `bukti_bayar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `metode_bayar`, `bukti_bayar`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 3, '25000.00', 'selesai', 'COD', NULL, 'aaaaaaaa', '2025-10-28 22:00:18', '2025-10-31 21:03:37'),
(2, 3, '25000.00', 'selesai', 'COD', NULL, 'banjar', '2025-10-31 19:29:33', '2025-10-31 21:03:30'),
(3, 3, '25000.00', 'selesai', 'COD', NULL, 'banjarmasin', '2025-11-06 22:43:29', '2025-12-07 00:56:57'),
(4, 3, '20000.00', 'selesai', 'COD', NULL, 'bjm', '2025-12-07 00:48:46', '2025-12-07 00:56:54'),
(5, 9, '40000.00', 'selesai', 'COD', NULL, 'Banjarmasin', '2026-01-11 19:18:59', '2026-01-11 19:19:41'),
(6, 3, '50000.00', 'selesai', 'COD', NULL, 'banjarmasin', '2026-01-11 19:29:30', '2026-01-11 20:10:19');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_type` enum('admin','supplier') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_type`, `quantity`, `harga`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'admin', 1, '25000.00', '2025-10-28 22:00:18', '2025-10-28 22:00:18'),
(2, 2, 1, 'admin', 1, '25000.00', '2025-10-31 19:29:33', '2025-10-31 19:29:33'),
(3, 3, 2, 'admin', 1, '25000.00', '2025-11-06 22:43:29', '2025-11-06 22:43:29'),
(4, 4, 1, 'supplier', 1, '20000.00', '2025-12-07 00:48:46', '2025-12-07 00:48:46'),
(5, 5, 4, 'supplier', 1, '15000.00', '2026-01-11 19:18:59', '2026-01-11 19:18:59'),
(6, 5, 2, 'admin', 1, '25000.00', '2026-01-11 19:18:59', '2026-01-11 19:18:59'),
(7, 6, 1, 'admin', 1, '25000.00', '2026-01-11 19:29:30', '2026-01-11 19:29:30'),
(8, 6, 6, 'admin', 1, '5000.00', '2026-01-11 19:29:30', '2026-01-11 19:29:30'),
(9, 6, 2, 'supplier', 1, '20000.00', '2026-01-11 19:29:30', '2026-01-11 19:29:30');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengeluarans`
--

CREATE TABLE `pengeluarans` (
  `id` bigint UNSIGNED NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengeluarans`
--

INSERT INTO `pengeluarans` (`id`, `kategori`, `keterangan`, `jumlah`, `tanggal`, `created_at`, `updated_at`) VALUES
(1, 'listrik', '1 bulan', '500000.00', '2025-12-01', '2025-12-06 23:54:34', '2025-12-06 23:54:34'),
(2, 'bahan', '1 bulan', '1000000.00', '2025-12-01', '2025-12-06 23:55:59', '2025-12-06 23:55:59'),
(3, 'sewa', 'Tempat', '3000000.00', '2026-01-01', '2026-01-11 19:12:38', '2026-01-11 19:12:38'),
(4, 'lainnya', 'Bensin Motor', '800000.00', '2026-04-01', '2026-04-05 22:51:29', '2026-04-05 22:51:29'),
(5, 'lainnya', 'Keamanan', '150000.00', '2026-04-01', '2026-04-05 22:52:01', '2026-04-05 22:52:01');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `nama`, `slug`, `deskripsi`, `harga`, `stok`, `kategori`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ketupat Kandangan', 'ketupat-kandangan', 'Ketupat', '25000.00', 32, 'Makanan', 'produk/gI1QKUBdk9hJV2X3zf4oBmjaCyFmAQ2MhbShaEI4.jpg', 'aktif', '2025-10-24 17:50:52', '2026-01-11 19:29:30'),
(2, 1, 'Lontong Sayur', 'lontong-sayur', 'Lontong + Sayur', '25000.00', 33, 'Makanan', 'produk/M0mdlyZqA1IVrnxoKwEf6jvUotF7sawEYp05M5Sr.jpg', 'aktif', '2025-10-27 00:18:12', '2026-01-11 19:18:59'),
(3, 1, 'Ketupat Haruan', 'ketupat-haruan', 'Ketupat + Haruan', '25000.00', 35, 'Makanan', 'produk/nFDtBDg6H4nYwoli916Db4u5Y2juzmwbaa7LrMpH.jpg', 'aktif', '2025-10-27 00:19:03', '2025-10-27 00:19:03'),
(4, 1, 'Jeruk Es', 'jeruk-es', 'Jeruk', '5000.00', 99, 'Minuman', 'produk/KTgNSBIJ10VXrT3r5zB04jTHAAtPiiUMq0CLkmAg.jpg', 'aktif', '2025-10-27 00:20:00', '2025-10-27 00:20:00'),
(6, 1, 'Teh', 'teh', 'Teh Segar', '5000.00', 49, 'Minuman', 'produk/UL8iYa8SqPF9uJwbxoqEqDXj1d2HdQe6fsKiCa1q.jpg', 'aktif', '2025-12-07 23:02:02', '2026-01-11 19:29:30');

-- --------------------------------------------------------

--
-- Table structure for table `promos`
--

CREATE TABLE `promos` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_promo` decimal(12,2) NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `hari_aktif` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promos`
--

INSERT INTO `promos` (`id`, `product_id`, `judul`, `deskripsi`, `harga_promo`, `tanggal_mulai`, `tanggal_selesai`, `hari_aktif`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'PPP', 'Promo Senang', '20000.00', '2026-01-01', '2026-01-30', NULL, 'aktif', '2025-10-24 18:26:47', '2026-01-11 19:24:01'),
(2, 2, 'Sayur Enak', 'Promo Senin', '18000.00', '2026-01-01', '2026-01-31', 'Senin', 'aktif', '2026-01-11 19:24:39', '2026-01-11 19:24:52'),
(3, 3, 'kETUPAT', '-', '21000.00', '2026-01-01', '2026-01-08', NULL, 'aktif', '2026-01-11 19:32:58', '2026-01-11 19:32:58'),
(4, 4, 'dINGIn', '-', '3000.00', '2025-12-28', '2026-01-03', NULL, 'aktif', '2026-01-11 19:33:26', '2026-01-11 19:33:26'),
(5, 6, 'Manis Manis', '-', '3000.00', '2026-01-03', '2026-01-10', NULL, 'aktif', '2026-01-11 19:33:48', '2026-01-11 19:33:48');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('iPNHbzHcjVNRGSdjTyGnhOYElt8QbO88adNM0ncD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 OPR/129.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielNUMjM1SjNVNVp2VTNWZUYzMjBnTUZXVER2OXdlWmE3bkQ2c0tnbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL3JlZ2lzdGVyIjt9fQ==', 1775469374),
('JIYwBEsr6piimtmaHEITreTE7ksIe5cRahoFSRmi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEE3TDFxOGdza2JqWlBCSFo3TzZ5VHU1Vm1qYVczdHpYbFhzbG54QyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hdXRoL2xvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1775454617);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_products`
--

CREATE TABLE `supplier_products` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `harga_awal` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','disetujui','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_products`
--

INSERT INTO `supplier_products` (`id`, `user_id`, `nama`, `deskripsi`, `harga_awal`, `harga_jual`, `stok`, `kategori`, `gambar`, `status`, `catatan_admin`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 5, 'Pisang Lumer', 'Pisang', '15000.00', '20000.00', 14, 'Cemilan', 'supplier_products/1wTxShnuCG515wWpbQDLE9Kvuw5Z0vB2ObIXA01f.jpg', 'disetujui', NULL, 2, '2026-01-05 05:53:52', '2025-10-25 16:39:05', '2026-01-05 05:53:52'),
(2, 5, 'Tahu Goreng', 'Tahu Gorang', '15000.00', '20000.00', 14, 'Cemilan', 'supplier_products/krsZf9FlrIGRSC6Xc3pEiK9jeGoE60NJO8DVnGid.jpg', 'disetujui', NULL, 2, '2025-12-07 23:03:19', '2025-12-07 22:54:36', '2026-01-11 19:29:30'),
(3, 5, 'Es Buah', 'Buah Segar', '10000.00', '15000.00', 15, 'Minuman', 'supplier_products/JtmkakgKpqBBMV8yTaHX4YRlizU5jiABFcbxtSS3.jpg', 'disetujui', NULL, 2, '2025-12-07 23:03:12', '2025-12-07 22:55:19', '2025-12-07 23:03:12'),
(4, 5, 'Es Pisang Hijau', 'Es pisang hijau Segar', '10000.00', '15000.00', 14, 'Minuman', 'supplier_products/XA2sj7gQwFl7zdXfPQhLATDva2EPh005kdsf39Xp.jpg', 'disetujui', NULL, 2, '2025-12-07 23:03:08', '2025-12-07 22:55:57', '2026-01-11 19:18:59'),
(5, 5, 'Es Dawet', 'eS sEGAR', '10000.00', '15000.00', 15, 'Minuman', 'supplier_products/oZrg5nXRc4UQxuXaqBMiEiX8gftSnyClDXNwHYah.jpg', 'disetujui', NULL, 2, '2025-12-07 23:03:03', '2025-12-07 22:56:27', '2025-12-07 23:03:03');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_deliveries`
--

CREATE TABLE `ulasan_deliveries` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `delivery_id` bigint UNSIGNED DEFAULT NULL,
  `rating` tinyint NOT NULL COMMENT '1-5',
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan_deliveries`
--

INSERT INTO `ulasan_deliveries` (`id`, `user_id`, `order_id`, `delivery_id`, `rating`, `komentar`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 4, 5, 'cepatt', '2025-11-02 21:00:31', '2025-11-02 21:13:51'),
(2, 9, 5, 4, 4, 'Cepat', '2026-01-11 19:20:22', '2026-01-11 19:20:22'),
(3, 3, 1, 4, 4, 'Cepat', '2026-01-11 19:26:01', '2026-01-11 19:26:01'),
(4, 3, 6, 4, 4, NULL, '2026-01-11 20:15:03', '2026-01-11 20:15:03'),
(5, 3, 3, 4, 5, NULL, '2026-01-11 20:15:12', '2026-01-11 20:15:12'),
(6, 3, 4, 4, 4, NULL, '2026-01-11 20:15:20', '2026-01-11 20:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_produks`
--

CREATE TABLE `ulasan_produks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_type` enum('admin','supplier') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint NOT NULL COMMENT '1-5',
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ulasan_produks`
--

INSERT INTO `ulasan_produks` (`id`, `user_id`, `order_id`, `product_id`, `product_type`, `rating`, `komentar`, `created_at`, `updated_at`) VALUES
(2, 3, 2, 1, 'admin', 5, 'enak', '2025-11-02 21:09:34', '2025-11-02 21:13:46'),
(3, 9, 5, 4, 'supplier', 4, 'enak', '2026-01-11 19:19:58', '2026-01-11 19:19:58'),
(4, 9, 5, 2, 'admin', 4, 'enak', '2026-01-11 19:20:10', '2026-01-11 19:20:10'),
(5, 3, 1, 1, 'admin', 4, 'Enak', '2026-01-11 19:25:52', '2026-01-11 19:25:52'),
(6, 3, 6, 1, 'admin', 4, NULL, '2026-01-11 20:14:42', '2026-01-11 20:14:42'),
(7, 3, 6, 1, 'admin', 4, NULL, '2026-01-11 20:14:50', '2026-01-11 20:14:50'),
(8, 3, 6, 2, 'supplier', 4, NULL, '2026-01-11 20:15:27', '2026-01-11 20:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('super admin','admin','customer','supplier','delivery') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `alamat`, `telp`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin1', 'admin1@g.com', '$2y$12$uRgs4cX1DPKH8YsSYmV7h.rzI.DqRL6HGjdtpEXXGGw8xoBCdTEpe', 'admin', NULL, NULL, '043EVkYju6O2Ic5unRVG5LPrRlC4uNhBYMCkzIyQzXSVGBtnVURMD4moWtEv', '2025-09-09 01:03:34', '2025-09-09 01:03:34'),
(2, 'Super Admin', 'superadmin@g.com', '$2y$12$3/iP5STylNF0wB1AOM1xIOP1ly6rkcyR6a.HDGmJtI0Hql7SQLuYa', 'super admin', 'Banjarmasin', '085566778899', NULL, '2025-09-09 04:25:14', '2025-10-24 17:26:16'),
(3, 'Revennn', 'customer1@g.com', '$2y$12$U4JTePQ3qsBzfTRTa5iOreTytyv58yn7rNpldMFynvvmrxywBpEM6', 'customer', 'Banjarmasin', '085566778899', NULL, '2025-09-09 04:51:27', '2025-10-28 20:58:21'),
(4, 'Asep', 'delivery1@g.com', '$2y$12$e3RBae9InBaxp3ZubMXG0O4IIeVE7Z7mMl13z8BnO4cP9yr/xHsE2', 'delivery', 'Banjarmasin', '09988776655', NULL, '2025-09-09 04:53:02', '2025-11-06 23:12:07'),
(5, 'ayu', 'supplier1@g.com', '$2y$12$mf5v3/Cybfu7YnRbz1D.L.n.qx4OWZKnJTW8Pw.no9E/xnu9dntJa', 'supplier', 'Banjarmasin', '085566778899', NULL, '2025-09-09 04:53:19', '2025-12-07 22:56:39'),
(7, 'Agus', 'Delivery2@g.com', '$2y$12$1zhNasQX.eKvoy4LHhhXtufCE4xRawcPVizAnntoHxD8rY.mUPx02', 'delivery', 'Banjarmasin', '09988776655', NULL, '2026-01-11 19:06:32', '2026-01-11 19:06:32'),
(8, 'Ajib', 'Supplier2@g.com', '$2y$12$1b9e3OlPamCmyVJnw6d1c.r5W7qY5uH51nc4cODxSfAJnZtCLkEGu', 'supplier', 'Banjarmasin', '09988776655', NULL, '2026-01-11 19:08:29', '2026-01-11 19:08:29'),
(9, 'Aan', 'customer2@g.com', '$2y$12$zMqhBjbbtcjCqkwAvHonzuQ16o5J81pxeEDGM/cxtS3aLlQoEfWnm', 'customer', NULL, NULL, NULL, '2026-01-11 19:18:27', '2026-01-11 19:18:27'),
(10, 'acep', 'delivery3@g.com', '$2y$12$4hOiv3zA2hWfZgHkWcS6yOZJuiusVBnLk0J6A.sIYmjnaP6BsbTaa', 'delivery', 'banjarmasin', '09876543211', NULL, '2026-04-05 22:45:41', '2026-04-05 22:45:41'),
(11, 'bagus', 'delivery4@g.com', '$2y$12$FY.0Wf7ZdN1SW.0pglrkyuqTugw3OPPsGieeUmbU8fukmHvHJz5qa', 'delivery', 'banjarmasin', '09876543212', NULL, '2026-04-05 22:46:44', '2026-04-05 22:46:44');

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
  ADD KEY `carts_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favorits`
--
ALTER TABLE `favorits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `favorits_user_id_foreign` (`user_id`);

--
-- Indexes for table `gajis`
--
ALTER TABLE `gajis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gajis_user_id_foreign` (`user_id`);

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
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengeluarans`
--
ALTER TABLE `pengeluarans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_user_id_foreign` (`user_id`);

--
-- Indexes for table `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promos_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_products_user_id_foreign` (`user_id`),
  ADD KEY `supplier_products_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `ulasan_deliveries`
--
ALTER TABLE `ulasan_deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ulasan_deliveries_user_id_foreign` (`user_id`),
  ADD KEY `ulasan_deliveries_order_id_foreign` (`order_id`),
  ADD KEY `ulasan_deliveries_delivery_id_foreign` (`delivery_id`);

--
-- Indexes for table `ulasan_produks`
--
ALTER TABLE `ulasan_produks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ulasan_produks_user_id_foreign` (`user_id`),
  ADD KEY `ulasan_produks_order_id_foreign` (`order_id`),
  ADD KEY `ulasan_produks_product_id_product_type_index` (`product_id`,`product_type`);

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
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorits`
--
ALTER TABLE `favorits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `gajis`
--
ALTER TABLE `gajis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pengeluarans`
--
ALTER TABLE `pengeluarans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `promos`
--
ALTER TABLE `promos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `supplier_products`
--
ALTER TABLE `supplier_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ulasan_deliveries`
--
ALTER TABLE `ulasan_deliveries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ulasan_produks`
--
ALTER TABLE `ulasan_produks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorits`
--
ALTER TABLE `favorits`
  ADD CONSTRAINT `favorits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `gajis`
--
ALTER TABLE `gajis`
  ADD CONSTRAINT `gajis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `promos`
--
ALTER TABLE `promos`
  ADD CONSTRAINT `promos_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD CONSTRAINT `supplier_products_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `supplier_products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan_deliveries`
--
ALTER TABLE `ulasan_deliveries`
  ADD CONSTRAINT `ulasan_deliveries_delivery_id_foreign` FOREIGN KEY (`delivery_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ulasan_deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_deliveries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan_produks`
--
ALTER TABLE `ulasan_produks`
  ADD CONSTRAINT `ulasan_produks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_produks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
