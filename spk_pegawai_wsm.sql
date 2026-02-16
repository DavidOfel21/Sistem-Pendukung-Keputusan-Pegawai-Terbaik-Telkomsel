-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table spk_wsm_pegawai.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.cache: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.cache_locks: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.jobs: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.job_batches: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.migrations: ~4 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_08_26_014248_create_pegawais_table', 2),
	(5, '2025_08_26_014500_create_nilais_table', 2);

-- Dumping structure for table spk_wsm_pegawai.nilais
CREATE TABLE IF NOT EXISTS `nilais` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pegawai_id` bigint unsigned NOT NULL,
  `kriteria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaksi` decimal(10,2) NOT NULL DEFAULT '0.00',
  `score` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nilais_pegawai_id_foreign` (`pegawai_id`),
  CONSTRAINT `nilais_pegawai_id_foreign` FOREIGN KEY (`pegawai_id`) REFERENCES `pegawais` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=203 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.nilais: ~103 rows (approximately)
INSERT INTO `nilais` (`id`, `pegawai_id`, `kriteria`, `transaksi`, `score`, `created_at`, `updated_at`) VALUES
	(73, 8, 'PSB Telkom', 2.00, 10.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(74, 8, 'Cabutan', 5.00, 8.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(75, 8, 'Healthy Croselling', 5.00, 0.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(76, 8, 'Revenue Telkomsel', 16040500.00, 10.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(77, 8, 'PSB Telkomsel', 35.00, 15.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(78, 8, 'Orbit', 2.00, 8.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(79, 8, 'TNPS', 19.00, 10.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(80, 8, 'Retensi Halo', 94.00, 4.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(81, 8, 'Retensi Indihome', 76.00, 5.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(82, 8, 'Produktivity', 457.00, 15.00, '2025-08-27 00:51:30', '2026-02-16 07:58:21'),
	(83, 9, 'PSB Telkom', 4.00, 15.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(84, 9, 'Cabutan', 5.00, 8.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(85, 9, 'Healthy Croselling', 15.00, 0.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(86, 9, 'Revenue Telkomsel', 7026000.00, 6.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(87, 9, 'PSB Telkomsel', 8.00, 3.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(88, 9, 'Orbit', 1.00, 5.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(89, 9, 'TNPS', 3.00, 1.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(90, 9, 'Retensi Halo', 100.00, 5.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(91, 9, 'Retensi Indihome', 38.00, 2.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(92, 9, 'Produktivity', 321.00, 7.00, '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(93, 10, 'PSB Telkom', 1.00, 5.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(94, 10, 'Cabutan', 4.00, 10.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(95, 10, 'Healthy Croselling', 38.00, 5.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(96, 10, 'Revenue Telkomsel', 9951000.00, 8.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(97, 10, 'PSB Telkomsel', 12.00, 8.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(98, 10, 'Orbit', 1.00, 5.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(99, 10, 'TNPS', 5.00, 6.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(100, 10, 'Retensi Halo', 92.00, 4.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(101, 10, 'Retensi Indihome', 78.00, 5.00, '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(102, 10, 'Produktivity', 344.00, 1.00, '2025-08-27 00:58:53', '2025-08-27 00:58:54'),
	(103, 11, 'PSB Telkom', 4.00, 15.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(104, 11, 'Cabutan', 5.00, 8.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(105, 11, 'Healthy Croselling', 28.00, 3.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(106, 11, 'Revenue Telkomsel', 14053000.00, 10.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(107, 11, 'PSB Telkomsel', 30.00, 15.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(108, 11, 'Orbit', 1.00, 5.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(109, 11, 'TNPS', 6.00, 6.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(110, 11, 'Retensi Halo', 100.00, 5.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(111, 11, 'Retensi Indihome', 71.00, 5.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(112, 11, 'Produktivity', 471.00, 15.00, '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(113, 12, 'PSB Telkom', 2.00, 10.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(114, 12, 'Cabutan', 4.00, 10.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(115, 12, 'Healthy Croselling', 31.00, 5.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(116, 12, 'Revenue Telkomsel', 9637000.00, 8.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(117, 12, 'PSB Telkomsel', 33.00, 15.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(118, 12, 'Orbit', 1.00, 5.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(119, 12, 'TNPS', 3.00, 1.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(120, 12, 'Retensi Halo', 100.00, 5.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(121, 12, 'Retensi Indihome', 71.00, 5.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(122, 12, 'Produktivity', 394.00, 10.00, '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(123, 13, 'PSB Telkom', 3.00, 15.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(124, 13, 'Cabutan', 6.00, 8.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(125, 13, 'Healthy Croselling', 32.00, 5.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(126, 13, 'Revenue Telkomsel', 12783500.00, 10.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(127, 13, 'PSB Telkomsel', 23.00, 12.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(128, 13, 'Orbit', 1.00, 5.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(129, 13, 'TNPS', 14.00, 10.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(130, 13, 'Retensi Halo', 85.00, 4.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(131, 13, 'Retensi Indihome', 67.00, 3.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(132, 13, 'Produktivity', 377.00, 10.00, '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(133, 14, 'PSB Telkom', 2.00, 10.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(134, 14, 'Cabutan', 4.00, 10.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(135, 14, 'Healthy Croselling', 32.00, 5.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(136, 14, 'Revenue Telkomsel', 9611000.00, 8.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(137, 14, 'PSB Telkomsel', 22.00, 12.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(138, 14, 'Orbit', 8.00, 10.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(139, 14, 'TNPS', 5.00, 6.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(140, 14, 'Retensi Halo', 100.00, 5.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(141, 14, 'Retensi Indihome', 82.00, 5.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(142, 14, 'Produktivity', 406.00, 15.00, '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(143, 15, 'PSB Telkom', 3.00, 15.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(144, 15, 'Cabutan', 6.00, 8.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(145, 15, 'Healthy Croselling', 23.00, 2.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(146, 15, 'Revenue Telkomsel', 8328500.00, 8.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(147, 15, 'PSB Telkomsel', 16.00, 8.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(148, 15, 'Orbit', 0.00, 5.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(149, 15, 'TNPS', 7.00, 10.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(150, 15, 'Retensi Halo', 73.00, 2.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(151, 15, 'Retensi Indihome', 40.00, 2.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(152, 15, 'Produktivity', 404.00, 15.00, '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(153, 16, 'PSB Telkom', 2.00, 10.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(154, 16, 'Cabutan', 2.00, 10.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(155, 16, 'Healthy Croselling', 23.00, 2.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(156, 16, 'Revenue Telkomsel', 8792000.00, 8.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(157, 16, 'PSB Telkomsel', 20.00, 12.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(158, 16, 'Orbit', 0.00, 5.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(159, 16, 'TNPS', 5.00, 6.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(160, 16, 'Retensi Halo', 100.00, 5.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(161, 16, 'Retensi Indihome', 83.00, 5.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(162, 16, 'Produktivity', 420.00, 15.00, '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(183, 19, 'PSB Telkom', 1.00, 5.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(184, 19, 'Cabutan', 0.00, 10.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(185, 19, 'Healthy Croselling', 0.00, 0.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(186, 19, 'Revenue Telkomsel', 0.00, 3.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(187, 19, 'PSB Telkomsel', 0.00, 3.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(188, 19, 'Orbit', 0.00, 5.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(189, 19, 'TNPS', 0.00, 1.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(190, 19, 'Retensi Halo', 0.00, 1.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(191, 19, 'Retensi Indihome', 0.00, 2.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02'),
	(192, 19, 'Produktivity', 0.00, 7.00, '2026-01-22 21:43:02', '2026-01-22 21:43:02');

-- Dumping structure for table spk_wsm_pegawai.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table spk_wsm_pegawai.pegawais
CREATE TABLE IF NOT EXISTS `pegawais` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departemen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.pegawais: ~10 rows (approximately)
INSERT INTO `pegawais` (`id`, `nama`, `departemen`, `created_at`, `updated_at`) VALUES
	(8, 'APRILLA WINDI NASUTION', 'CS GraPARI', '2025-08-27 00:51:29', '2025-08-27 00:51:29'),
	(9, 'DANIEL SINAGA', 'CS GraPARI', '2025-08-27 00:56:03', '2025-08-27 00:56:03'),
	(10, 'DIMAS DINATA', 'CS GraPARI', '2025-08-27 00:58:53', '2025-08-27 00:58:53'),
	(11, 'DINDA NURUL KHOTIMAH', 'CS GraPARI', '2025-08-27 01:01:17', '2025-08-27 01:01:17'),
	(12, 'FANDY JEHEZKIEL TAFIN PANDIA', 'CS GraPARI', '2025-08-27 01:07:41', '2025-08-27 01:07:41'),
	(13, 'FAZIRA SALSABILA', 'CS GraPARI', '2025-08-27 01:08:57', '2025-08-27 01:08:57'),
	(14, 'HASBI MAWADDA SIREGAR', 'CS GraPARI', '2025-08-27 01:11:23', '2025-08-27 01:11:23'),
	(15, 'SHARA EIRENE PURBA', 'CS GraPARI', '2025-08-27 01:12:33', '2025-08-27 01:12:33'),
	(16, 'VONY VICTORIA SARAGIH', 'CS GraPARI', '2025-08-27 01:13:37', '2025-08-27 01:13:37'),
	(19, 'Naufhal', 'Pemasaran', '2026-01-22 21:43:02', '2026-01-22 21:43:02');

-- Dumping structure for table spk_wsm_pegawai.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('mbNhIzuebRdG49ss4vTQ8CXIdG2cd8M59TDA5TUf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWlaWWkwaXJqUjluUFNZcWsxcEd0WHV0R2FZanhpcU92d3dyMWkyNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZWdhd2FpLzgvZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771254470);

-- Dumping structure for table spk_wsm_pegawai.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table spk_wsm_pegawai.users: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
