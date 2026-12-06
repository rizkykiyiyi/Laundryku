-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for laundryku
CREATE DATABASE IF NOT EXISTS `laundryku` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `laundryku`;

-- Dumping structure for table laundryku.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.cache: ~0 rows (approximately)

-- Dumping structure for table laundryku.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.cache_locks: ~0 rows (approximately)

-- Dumping structure for table laundryku.detail_pesanan
CREATE TABLE IF NOT EXISTS `detail_pesanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint unsigned NOT NULL,
  `layanan_id` bigint unsigned NOT NULL,
  `berat_kg` decimal(6,2) NOT NULL,
  `harga_satuan` int unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_pesanan_pesanan_id_foreign` (`pesanan_id`),
  KEY `detail_pesanan_layanan_id_foreign` (`layanan_id`),
  CONSTRAINT `detail_pesanan_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `detail_pesanan_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.detail_pesanan: ~7 rows (approximately)
INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `layanan_id`, `berat_kg`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 2, 3.50, 7000, 24500, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 2, 1, 4.00, 5000, 20000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 2, 3, 1.50, 4000, 6000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(4, 3, 2, 5.00, 7000, 35000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(5, 4, 4, 2.00, 12000, 24000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(6, 5, 1, 6.00, 5000, 30000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(7, 6, 4, 20.00, 12000, 240000, '2026-12-05 00:48:35', '2026-12-05 00:48:35');

-- Dumping structure for table laundryku.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table laundryku.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.jobs: ~0 rows (approximately)

-- Dumping structure for table laundryku.job_batches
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

-- Dumping data for table laundryku.job_batches: ~0 rows (approximately)

-- Dumping structure for table laundryku.kurir
CREATE TABLE IF NOT EXISTS `kurir` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plat_kendaraan` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.kurir: ~3 rows (approximately)
INSERT INTO `kurir` (`id`, `nama`, `no_hp`, `plat_kendaraan`, `aktif`, `created_at`, `updated_at`) VALUES
	(1, 'Andi Saputra', '081300000001', 'B 3456 XYZ', 1, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 'Rina Marlina', '081300000002', 'B 6789 ABC', 1, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 'Joko Susilo', '081300000003', 'B 1122 DEF', 1, '2026-12-05 00:45:44', '2026-12-05 00:45:44');

-- Dumping structure for table laundryku.layanan
CREATE TABLE IF NOT EXISTS `layanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_per_kg` int unsigned NOT NULL,
  `durasi_hari` tinyint unsigned NOT NULL DEFAULT '2',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.layanan: ~4 rows (approximately)
INSERT INTO `layanan` (`id`, `nama_layanan`, `harga_per_kg`, `durasi_hari`, `created_at`, `updated_at`) VALUES
	(1, 'Cuci Kering', 5000, 2, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 'Cuci Setrika', 7000, 3, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 'Setrika Saja', 4000, 1, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(4, 'Express (6 jam)', 12000, 1, '2026-12-05 00:45:44', '2026-12-05 00:45:44');

-- Dumping structure for table laundryku.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(8, '0001_01_01_000000_create_users_table', 1),
	(9, '0001_01_01_000001_create_cache_table', 1),
	(10, '0001_01_01_000002_create_jobs_table', 1),
	(11, '2026_12_01_000001_create_pelanggan_table', 1),
	(12, '2026_12_01_000002_create_layanan_table', 1),
	(13, '2026_12_01_000003_create_pesanan_table', 1),
	(14, '2026_12_01_000004_create_detail_pesanan_table', 1),
	(15, '2026_12_02_000001_create_zona_ongkir_table', 1),
	(16, '2026_12_02_000002_create_kurir_table', 1),
	(17, '2026_12_02_000003_create_pengiriman_table', 1);

-- Dumping structure for table laundryku.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table laundryku.pelanggan
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.pelanggan: ~5 rows (approximately)
INSERT INTO `pelanggan` (`id`, `nama`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
	(1, 'Siti Rahma', '081234567801', 'Jl. Melati No. 12, Depok', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 'Budi Santoso', '081234567802', 'Jl. Kenanga No. 5, Depok', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 'Ayu Lestari', '081234567803', 'Perumahan Griya Asri Blok C3', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(4, 'Dimas Pratama', '081234567804', 'Kos Mawar, Jl. Margonda', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(5, 'Nur Aini', '081234567805', 'Jl. Anggrek No. 20, Bogor', '2026-12-05 00:45:44', '2026-12-05 00:45:44');

-- Dumping structure for table laundryku.pengiriman
CREATE TABLE IF NOT EXISTS `pengiriman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` bigint unsigned NOT NULL,
  `kurir_id` bigint unsigned DEFAULT NULL,
  `zona_id` bigint unsigned NOT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jadwal` date NOT NULL,
  `ongkir` int unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dijadwalkan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengiriman_pesanan_id_jenis_unique` (`pesanan_id`,`jenis`),
  KEY `pengiriman_kurir_id_foreign` (`kurir_id`),
  KEY `pengiriman_zona_id_foreign` (`zona_id`),
  CONSTRAINT `pengiriman_kurir_id_foreign` FOREIGN KEY (`kurir_id`) REFERENCES `kurir` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pengiriman_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pengiriman_zona_id_foreign` FOREIGN KEY (`zona_id`) REFERENCES `zona_ongkir` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.pengiriman: ~7 rows (approximately)
INSERT INTO `pengiriman` (`id`, `pesanan_id`, `kurir_id`, `zona_id`, `jenis`, `alamat`, `jadwal`, `ongkir`, `status`, `created_at`, `updated_at`) VALUES
	(1, 3, 3, 3, 'antar', 'Perumahan Griya Asri Blok C3', '2026-12-06', 12000, 'dijadwalkan', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 4, 1, 1, 'jemput', 'Kos Mawar, Jl. Margonda', '2026-12-04', 3000, 'selesai', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 4, 1, 1, 'antar', 'Kos Mawar, Jl. Margonda', '2026-12-05', 3000, 'dijadwalkan', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(4, 5, 2, 2, 'jemput', 'Jl. Anggrek No. 20, Bogor', '2026-12-05', 8000, 'dalam_perjalanan', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(5, 5, 2, 2, 'antar', 'Jl. Anggrek No. 20, Bogor', '2026-12-07', 8000, 'dijadwalkan', '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(6, 6, 1, 1, 'jemput', 'jalan kenari', '2026-12-05', 3000, 'dijadwalkan', '2026-12-05 00:48:35', '2026-12-05 00:48:35'),
	(7, 6, 1, 1, 'antar', 'jalan kenari', '2026-12-07', 3000, 'dijadwalkan', '2026-12-05 00:48:35', '2026-12-05 00:48:35');

-- Dumping structure for table laundryku.pesanan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_pesanan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pelanggan_id` bigint unsigned NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `estimasi_selesai` date NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diterima',
  `total` int unsigned NOT NULL DEFAULT '0',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_kode_pesanan_unique` (`kode_pesanan`),
  KEY `pesanan_pelanggan_id_foreign` (`pelanggan_id`),
  CONSTRAINT `pesanan_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.pesanan: ~6 rows (approximately)
INSERT INTO `pesanan` (`id`, `kode_pesanan`, `pelanggan_id`, `tanggal_masuk`, `estimasi_selesai`, `status`, `total`, `catatan`, `created_at`, `updated_at`) VALUES
	(1, 'LD-261129-S1', 1, '2026-11-29', '2026-12-02', 'diambil', 24500, NULL, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(2, 'LD-261201-S2', 2, '2026-12-01', '2026-12-03', 'selesai', 26000, NULL, '2026-12-05 00:45:44', '2026-12-05 00:49:34'),
	(3, 'LD-261203-S3', 3, '2026-12-03', '2026-12-06', 'selesai', 47000, NULL, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(4, 'LD-261204-S4', 4, '2026-12-04', '2026-12-05', 'diproses', 30000, NULL, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(5, 'LD-261205-S5', 5, '2026-12-05', '2026-12-07', 'diterima', 46000, NULL, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(6, 'LD-261205-EYKD', 2, '2026-12-05', '2026-12-07', 'selesai', 246000, NULL, '2026-12-05 00:48:35', '2026-12-05 00:49:50');

-- Dumping structure for table laundryku.sessions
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

-- Dumping data for table laundryku.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('FGbivAMkJwtuGHM1rEcsdNXDzolkHPOWMnwKP0aa', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJGUTdyS0VzbkdKUjBDYXZ1RDVzclNVWUZrWTJxc1ZuanVXNTNCZU5RIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xhcG9yYW4iLCJyb3V0ZSI6ImxhcG9yYW4ifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiNWRlNWIwZDUwNzZiMTk0YzgwN2VjOTUxNjY2NGU2YjUwZjc0OTVmMGQwYTU4YmZlMGJlNTI4OTQ3ZDRlZDhhMiJ9', 1796474941),
	('Hzdox8jHHCpNr0swsl5kWQCdm05g5JvMiiuCILDQ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaS0lrTlJaMU9ZR2tyNVJqYWcxcDFIUGJ4Y2ExNW02RU5wSGZURFNFIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rdXJpciIsInJvdXRlIjoia3VyaXIuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI1ZGU1YjBkNTA3NmIxOTRjODA3ZWM5NTE2NjY0ZTZiNTBmNzQ5NWYwZDBhNThiZmUwYmU1Mjg5NDdkNGVkOGEyIn0=', 1796526628);

-- Dumping structure for table laundryku.users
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Admin LaundryKu', 'admin@laundryku.test', NULL, '$2y$12$KY4ORWH3M5tIrhz.mW5IruuMwv5T8JHj5uae4K09JsCIR22B5rRg.', 'ylTefK41oDrAvEOgUr8nWwj7R9j2bzjUrlciNTbs8QLzUB0Eriyr1uZjm62k', '2026-12-05 00:45:44', '2026-12-05 00:45:44');

-- Dumping structure for table laundryku.zona_ongkir
CREATE TABLE IF NOT EXISTS `zona_ongkir` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_zona` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tarif` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table laundryku.zona_ongkir: ~3 rows (approximately)
INSERT INTO `zona_ongkir` (`id`, `nama_zona`, `tarif`, `created_at`, `updated_at`) VALUES
	(1, 'Sekitar Kampus', 3000, '2026-12-05 00:45:44', '2026-12-05 05:48:05'),
	(2, 'Radius 3 km', 8000, '2026-12-05 00:45:44', '2026-12-05 00:45:44'),
	(3, 'Radius 5 km', 12000, '2026-12-05 00:45:44', '2026-12-05 00:45:44');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
