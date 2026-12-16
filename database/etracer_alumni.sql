etracer_alumni-- --------------------------------------------------------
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


-- Dumping database structure for etracer_alumni
DROP DATABASE IF EXISTS `etracer_alumni`;
CREATE DATABASE IF NOT EXISTS `etracer_alumni` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `etracer_alumni`;

-- Dumping structure for table etracer_alumni.alumni
DROP TABLE IF EXISTS `alumni`;
CREATE TABLE IF NOT EXISTS `alumni` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `nim` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `tahun_masuk` year DEFAULT NULL,
  `tahun_lulus` year DEFAULT NULL,
  `status_kerja` enum('bekerja','wirausaha','studi','mencari','lainnya') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_kerja` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_tunggu` decimal(5,1) DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `testimoni` text COLLATE utf8mb4_unicode_ci,
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `tampil_beranda` tinyint(1) NOT NULL DEFAULT '0',
  `terverifikasi` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alumni_nim_unique` (`nim`),
  KEY `alumni_user_id_foreign` (`user_id`),
  CONSTRAINT `alumni_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.alumni: ~5 rows (approximately)
INSERT INTO `alumni` (`id`, `user_id`, `nim`, `nama`, `no_hp`, `alamat`, `tahun_masuk`, `tahun_lulus`, `status_kerja`, `tempat_kerja`, `jabatan`, `waktu_tunggu`, `foto`, `testimoni`, `is_public`, `tampil_beranda`, `terverifikasi`, `created_at`, `updated_at`) VALUES
	(1, 3, '1905103012', 'Ahmad Fauzi, S.Pd.', '081234567890', 'Jl. Thamrin No. 45, Kota Madiun', '2019', '2023', 'bekerja', 'SMKN 1 Mejayan', 'Guru Produktif Teknik Ketenagalistrikan', 2.5, NULL, 'Praktikum kelistrikan dan microteaching di PTE UNIPMA sangat relevan saat mengajar di SMK.', 1, 1, 1, '2026-12-07 21:20:36', '2026-12-07 21:20:36'),
	(2, 4, '2005103018', 'Rina Kartika, S.Pd.', '081298765432', 'Jl. Diponegoro No. 12, Madiun', '2020', '2024', 'bekerja', 'PT Industri Kereta Api (Persero)', 'Automation & PLC Technician', 1.5, NULL, 'Bekal otomasi industri dari kampus memudahkan adaptasi di lingkungan manufaktur.', 1, 1, 1, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(3, 5, '2005103044', 'Budi Santoso, S.Pd.', '085612349876', 'Kec. Jiwan, Kab. Madiun', '2020', '2024', 'bekerja', 'PT PLN (Persero) UP3 Madiun', 'Junior Engineer Distribusi', 2.0, NULL, 'Jaringan alumni dan dosen PTE sangat membantu informasi rekrutmen industri energi.', 1, 1, 0, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(4, 6, '1905103025', 'Dewi Lestari, S.Pd.', '082144556677', 'Kec. Magetan, Kab. Magetan', '2019', '2023', 'wirausaha', 'CV Elektro Mandiri Jaya', 'Founder & Kontraktor Instalasi Listrik', 3.0, NULL, 'Mata kuliah kewirausahaan dan instalasi tenaga listrik menjadi modal utama membuka usaha jasa instalasi.', 1, 1, 1, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(5, 7, '2005103051', 'Dimas Pratama, S.Pd.', '087833221100', 'Kec. Ponorogo, Kab. Ponorogo', '2020', '2024', 'studi', 'Universitas Negeri Malang (S2 Pendidikan Kejuruan)', 'Mahasiswa Pascasarjana', 1.0, NULL, 'Pembimbingan skripsi dan riset vokasi di PTE UNIPMA sangat kuat untuk lanjut studi S2.', 1, 1, 1, '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.cache: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.cache_locks: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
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

-- Dumping data for table etracer_alumni.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.jobs
DROP TABLE IF EXISTS `jobs`;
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

-- Dumping data for table etracer_alumni.jobs: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.job_batches
DROP TABLE IF EXISTS `job_batches`;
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

-- Dumping data for table etracer_alumni.job_batches: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.konten_beranda
DROP TABLE IF EXISTS `konten_beranda`;
CREATE TABLE IF NOT EXISTS `konten_beranda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kunci` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `konten_beranda_kunci_unique` (`kunci`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.konten_beranda: ~26 rows (approximately)
INSERT INTO `konten_beranda` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`) VALUES
	(1, 'hero_badge', 'Tracer Study & Relevansi Kurikulum PTE', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(2, 'hero_judul', 'Portal Penelusuran Karir Alumni Pendidikan Teknik Elektro', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(3, 'hero_deskripsi', 'Menghubungkan jejak langkah lulusan, memperkuat sinergi industri kelistrikan, serta mengevaluasi relevansi kurikulum vokasi secara berkelanjutan demi keunggulan mutu prodi.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(4, 'langkah_judul', 'Panduan Alur Pengisian Tracer Bagi Alumni', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(5, 'langkah_deskripsi', 'Empat langkah ringkas dalam mendukung akreditasi program studi serta pemutakhiran jejaring keprofesian.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(6, 'cta_judul', 'Alumni PTE yang belum mengisi kuesioner periode ini?', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(7, 'cta_isi', 'Partisipasi Anda berkontribusi nyata pada akreditasi nasional dan evaluasi kurikulum.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(8, 'footer_deskripsi', 'Sistem Penelusuran Alumni Program Studi S1 Pendidikan Teknik Elektro. Memetakan capaian lulusan, relevansi kurikulum, dan penguatan kemitraan industri.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(9, 'footer_departemen', 'Program Studi Pendidikan Teknik Elektro', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(10, 'footer_fakultas', 'Fakultas Keguruan dan Ilmu Pendidikan (FKIP)', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(11, 'footer_alamat', 'Jl. Setiabudi No. 85, Kampus 1 Universitas PGRI Madiun', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(12, 'footer_email', 'tracer.pte@unipma.ac.id', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(13, 'footer_telepon', '(0351) 462986 ext. 3204', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(14, 'footer_jam', 'Senin – Jumat, 08.00 – 16.00 WIB', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(15, 'langkah1_judul', 'Registrasi Akun', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(16, 'langkah1_isi', 'Daftar menggunakan email aktif alumni dan buat kata sandi untuk mengakses akun tracer portal.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(17, 'langkah1_meta', 'Langkah Awal', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(18, 'langkah2_judul', 'Verifikasi NIM', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(19, 'langkah2_isi', 'Sistem mencocokkan Nomor Induk Mahasiswa (NIM) dengan basis data kelulusan akademik prodi PTE.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(20, 'langkah2_meta', 'Otorisasi Valid', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(21, 'langkah3_judul', 'Pengisian Kuesioner', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(22, 'langkah3_isi', 'Lengkapi riwayat karir, waktu tunggu, kesesuaian kurikulum, dan evaluasi proses pembelajaran prodi.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(23, 'langkah3_meta', 'Estimasi 7–10 Menit', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(24, 'langkah4_judul', 'Profil Aktif & Pantau', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(25, 'langkah4_isi', 'Profil terdaftar resmi di direktori. Anda dapat melamar lowongan kerja eksklusif serta menerima sertifikat tracer.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(26, 'langkah4_meta', 'Selesai & Terhubung', '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.lowongan
DROP TABLE IF EXISTS `lowongan`;
CREATE TABLE IF NOT EXISTS `lowongan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `batas` date DEFAULT NULL,
  `flayer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `kualifikasi` text COLLATE utf8mb4_unicode_ci,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.lowongan: ~1 rows (approximately)
INSERT INTO `lowongan` (`id`, `judul`, `perusahaan`, `kategori`, `tipe`, `level`, `lokasi`, `batas`, `flayer`, `deskripsi`, `kualifikasi`, `link`, `aktif`, `created_at`, `updated_at`) VALUES
	(3, 'Operator Kelistrikan', 'PT. INDOJAYA ELEKTRIK', 'Perusahaan Swasta (BUMS)', 'Magang / Internship', 'Semua Jenjang', 'Bekasi, Jawa Barat', '2026-12-31', 'flayer_1797395205.png', 'HUHUHUHUHUHUHUHUHUHUHUHUHUHUHUHUHUH', 'S1 Teknik Elektro / S1 Teknik Elestro', NULL, 1, NULL, NULL);

-- Dumping structure for table etracer_alumni.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.migrations: ~4 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_05_000001_create_etracer_tables', 1);

-- Dumping structure for table etracer_alumni.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table etracer_alumni.sessions
DROP TABLE IF EXISTS `sessions`;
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

-- Dumping data for table etracer_alumni.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('QmKXVKrqfzR5ONAKfQs6s6D3kYcSEnE6BRKTakUb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJSZnoxZjVLQ3RVeFZwblhuTUlDdXdYckRkcVJENFo0MkZxUm85S3ZlIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiZjNiOTA2NjY1YjRmMTA5ZjhlNWZmNTg1MDczY2MxYzNhZTVjMmE2ZGQ1NWNkMzNhYjkwZTA1ZjI3MzhiN2ExMSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwva29udGVuIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImR1bW15X3JvbGUiOiJhZG1pbiIsImR1bW15X3VzZXIiOiJhZG1pbi5wdGUifQ==', 1797399880);

-- Dumping structure for table etracer_alumni.tracer_jawaban
DROP TABLE IF EXISTS `tracer_jawaban`;
CREATE TABLE IF NOT EXISTS `tracer_jawaban` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `respon_id` bigint unsigned NOT NULL,
  `pertanyaan_id` bigint unsigned NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tracer_jawaban_respon_id_pertanyaan_id_unique` (`respon_id`,`pertanyaan_id`),
  KEY `tracer_jawaban_pertanyaan_id_foreign` (`pertanyaan_id`),
  CONSTRAINT `tracer_jawaban_pertanyaan_id_foreign` FOREIGN KEY (`pertanyaan_id`) REFERENCES `tracer_pertanyaan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tracer_jawaban_respon_id_foreign` FOREIGN KEY (`respon_id`) REFERENCES `tracer_respon` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.tracer_jawaban: ~6 rows (approximately)
INSERT INTO `tracer_jawaban` (`id`, `respon_id`, `pertanyaan_id`, `jawaban`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, '5', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(2, 1, 2, 'Sangat Selaras', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(3, 1, 3, 'Perbanyak praktikum PLC Siemens dan SCADA industri.', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(4, 2, 1, '5', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(5, 2, 2, 'Sangat Selaras', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(6, 2, 3, 'Simulasi K3 ketenagalistrikan sangat bermanfaat di lapangan.', '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.tracer_periode
DROP TABLE IF EXISTS `tracer_periode`;
CREATE TABLE IF NOT EXISTS `tracer_periode` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.tracer_periode: ~2 rows (approximately)
INSERT INTO `tracer_periode` (`id`, `nama`, `mulai`, `selesai`, `aktif`, `created_at`, `updated_at`) VALUES
	(1, 'Tracer Study Lulusan 2023/2024', '2026-09-01', '2026-12-31', 1, '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(2, 'Tracer Study Lulusan 2022/2023', '2025-09-01', '2025-12-31', 0, '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.tracer_pertanyaan
DROP TABLE IF EXISTS `tracer_pertanyaan`;
CREATE TABLE IF NOT EXISTS `tracer_pertanyaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `periode_id` bigint unsigned NOT NULL,
  `urutan` int NOT NULL DEFAULT '1',
  `teks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('skala','pilihan','teks') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'teks',
  `opsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tracer_pertanyaan_periode_id_foreign` (`periode_id`),
  CONSTRAINT `tracer_pertanyaan_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `tracer_periode` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.tracer_pertanyaan: ~3 rows (approximately)
INSERT INTO `tracer_pertanyaan` (`id`, `periode_id`, `urutan`, `teks`, `tipe`, `opsi`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'Tingkat penguasaan kompetensi kelistrikan & otomasi industri saat lulus', 'skala', NULL, '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(2, 1, 2, 'Kesesuaian bidang pekerjaan pertama dengan latar belakang Pendidikan Teknik Elektro', 'pilihan', 'Sangat Selaras|Selaras|Cukup Selaras|Kurang Selaras', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(3, 1, 3, 'Saran pengembangan mata kuliah praktikum untuk kurikulum mendatang', 'teks', NULL, '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.tracer_respon
DROP TABLE IF EXISTS `tracer_respon`;
CREATE TABLE IF NOT EXISTS `tracer_respon` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `periode_id` bigint unsigned NOT NULL,
  `alumni_id` bigint unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `dikirim_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tracer_respon_periode_id_alumni_id_unique` (`periode_id`,`alumni_id`),
  KEY `tracer_respon_alumni_id_foreign` (`alumni_id`),
  CONSTRAINT `tracer_respon_alumni_id_foreign` FOREIGN KEY (`alumni_id`) REFERENCES `alumni` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tracer_respon_periode_id_foreign` FOREIGN KEY (`periode_id`) REFERENCES `tracer_periode` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.tracer_respon: ~2 rows (approximately)
INSERT INTO `tracer_respon` (`id`, `periode_id`, `alumni_id`, `status`, `catatan_admin`, `dikirim_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'valid', 'Data lengkap dan valid untuk borang LAM-PT.', '2026-10-15 02:30:00', '2026-12-07 21:20:38', '2026-12-07 21:20:38'),
	(2, 1, 3, 'terverifikasi', NULL, '2026-12-06 21:20:38', '2026-12-07 21:20:38', '2026-12-07 21:20:38');

-- Dumping structure for table etracer_alumni.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('superadmin','admin','alumni') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'alumni',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table etracer_alumni.users: ~7 rows (approximately)
INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `role`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'superadmin', 'superadmin.pte@unipma.ac.id', NULL, '$2y$12$GCk1eE5SVHEda7n.DoCpV.iRRZPb00dpKk4CaWYTb9vppUfswGHUq', 'superadmin', 'aktif', NULL, '2026-12-07 21:20:36', '2026-12-07 21:20:36'),
	(2, 'admin', 'admin.pte@unipma.ac.id', NULL, '$2y$12$4q6iJ7ftSmRhhQXUaC/zLu0MGqM6oY6plDPHIl0qEfVppVKckpuuS', 'admin', 'aktif', NULL, '2026-12-07 21:20:36', '2026-12-07 21:20:36'),
	(3, 'alumni', 'ahmad.fauzi@alumni.unipma.ac.id', NULL, '$2y$12$bd8IDgdY92eJzwCXCvuJ9eJuL5N5RX6QXJn8g.WI5evtI3McOYNUy', 'alumni', 'aktif', NULL, '2026-12-07 21:20:36', '2026-12-07 21:20:36'),
	(4, 'rina.kartika', 'rina.kartika@alumni.unipma.ac.id', NULL, '$2y$12$g8LetBAur8M4nvbgCqBYqefC3A/7OIGAc0xZRoiV5nvCuUhLNqJ4S', 'alumni', 'aktif', NULL, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(5, 'budi.santoso', 'budi.santoso@alumni.unipma.ac.id', NULL, '$2y$12$vLtNkdZ0XXLjAflcNKQxIOZ7c/bGm/0RjDJYn1l65zwWInjUcNKEa', 'alumni', 'aktif', NULL, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(6, 'dewi.lestari', 'dewi.lestari@alumni.unipma.ac.id', NULL, '$2y$12$3tpMMuzGhJf6FeuFdtu02unrtMOHA7Afa8nBq6.1/Bi/9fIiEMR5m', 'alumni', 'aktif', NULL, '2026-12-07 21:20:37', '2026-12-07 21:20:37'),
	(7, 'dimas.pratama', 'dimas.pratama@alumni.unipma.ac.id', NULL, '$2y$12$.13OCP66p6X/8U6Ne26zZ.2piSvgBF7bs1nkK.C9/YMLd1zN9xY4a', 'alumni', 'aktif', NULL, '2026-12-07 21:20:37', '2026-12-07 21:20:37');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
