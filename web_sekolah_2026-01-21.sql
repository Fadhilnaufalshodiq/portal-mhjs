# ************************************************************
# Sequel Ace SQL dump
# Version 20094
#
# https://sequel-ace.com/
# https://github.com/Sequel-Ace/Sequel-Ace
#
# Host: 127.0.0.1 (MySQL 8.0.42)
# Database: web_sekolah
# Generation Time: 2026-01-21 02:23:32 +0000
# ************************************************************


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
SET NAMES utf8mb4;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE='NO_AUTO_VALUE_ON_ZERO', SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


# Dump of table cache
# ------------------------------------------------------------

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table cache_locks
# ------------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table carousels
# ------------------------------------------------------------

DROP TABLE IF EXISTS `carousels`;

CREATE TABLE `carousels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `carousels` WRITE;
/*!40000 ALTER TABLE `carousels` DISABLE KEYS */;

INSERT INTO `carousels` (`id`, `title`, `description`, `image_url`, `order`, `is_active`, `created_at`, `updated_at`)
VALUES
	(3,'Selamat Datang di Sekolah Cendekia','Mewujudkan generasi cerdas, berkarakter, dan inovatif untuk masa depan yang gemilang.','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop',1,1,'2026-01-20 22:49:29','2026-01-20 22:49:29'),
	(4,'Pendaftaran Siswa Baru (PPDB) 2024/2025','Bergabunglah bersama kami dan temukan potensi terbaik putra-putri Anda.','https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=2070&auto=format&fit=crop',2,1,'2026-01-20 22:49:29','2026-01-20 22:49:29'),
	(5,'Fasilitas Belajar Modern & Lengkap','Lingkungan belajar yang kondusif dengan dukungan teknologi terkini untuk menunjang kreativitas siswa.','https://images.unsplash.com/photo-1541339907198-e08756ebafe3?q=80&w=2070&auto=format&fit=crop',3,1,'2026-01-20 22:49:29','2026-01-20 22:49:29');

/*!40000 ALTER TABLE `carousels` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table failed_jobs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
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



# Dump of table featured_programs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `featured_programs`;

CREATE TABLE `featured_programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'school',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `featured_programs` WRITE;
/*!40000 ALTER TABLE `featured_programs` DISABLE KEYS */;

INSERT INTO `featured_programs` (`id`, `title`, `description`, `icon`, `created_at`, `updated_at`)
VALUES
	(1,'Kurikulum Internasional','Mengadopsi standar global (Cambridge/IB) untuk mempersiapkan siswa bersaing di kancah internasional dengan kemampuan bahasa asing yang mumpuni.','language','2026-01-09 02:20:59','2026-01-09 02:20:59'),
	(2,'Ekstrakurikuler Beragam','Lebih dari 20 pilihan ekstrakurikuler mulai dari robotik, seni, olahraga, hingga jurnalistik untuk mengembangkan bakat dan minat siswa.','trophy','2026-01-09 02:20:59','2026-01-09 02:20:59'),
	(3,'Fasilitas Lengkap','Laboratorium sains modern, perpustakaan digital, smart classroom, dan fasilitas olahraga berstandar nasional untuk menunjang pembelajaran.','menu_book','2026-01-09 02:20:59','2026-01-09 02:20:59');

/*!40000 ALTER TABLE `featured_programs` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table hero_slides
# ------------------------------------------------------------

DROP TABLE IF EXISTS `hero_slides`;

CREATE TABLE `hero_slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table job_batches
# ------------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;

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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table jobs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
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



# Dump of table landing_settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `landing_settings`;

CREATE TABLE `landing_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accreditation_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `school_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci,
  `hero_image_url` text COLLATE utf8mb4_unicode_ci,
  `welcome_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `welcome_message` text COLLATE utf8mb4_unicode_ci,
  `headmaster_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `headmaster_image_url` text COLLATE utf8mb4_unicode_ci,
  `cta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_description` text COLLATE utf8mb4_unicode_ci,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_description` text COLLATE utf8mb4_unicode_ci,
  `login_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_description` text COLLATE utf8mb4_unicode_ci,
  `login_hero_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_hero_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stats_1_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_1_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_2_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_2_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_3_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_3_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_4_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stats_4_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `landing_settings` WRITE;
/*!40000 ALTER TABLE `landing_settings` DISABLE KEYS */;

INSERT INTO `landing_settings` (`id`, `school_name`, `page_title`, `accreditation_text`, `school_logo`, `hero_title`, `hero_description`, `hero_image_url`, `welcome_title`, `welcome_message`, `headmaster_name`, `headmaster_image_url`, `cta_title`, `cta_description`, `cta_url`, `cta_text`, `footer_description`, `login_title`, `login_description`, `login_hero_image_url`, `login_hero_title`, `login_hero_description`, `created_at`, `updated_at`, `stats_1_value`, `stats_1_label`, `stats_2_value`, `stats_2_label`, `stats_3_value`, `stats_3_label`, `stats_4_value`, `stats_4_label`)
VALUES
	(1,'SMP Futuhiyyah',NULL,NULL,'uploads/landing/1768029332_logo.png','Sekolah Unggul, Berprestasi, dan Berkarakter','Mewujudkan generasi masa depan yang cerdas dan berakhlak mulia melalui pendidikan holistik yang berpusat pada siswa, didukung teknologi modern dan tenaga pengajar profesional.','uploads/landing/1768030647_hero.jpg','Membangun Karakter, Mengukir Prestasi','\"Selamat datang di website resmi Sekolah Cendekia. Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, inklusif, dan menantang. Visi kami adalah melahirkan pemimpin masa depan yang tidak hanya cerdas secara akademis, tetapi juga memiliki integritas moral yang tinggi dan kepedulian sosial.\"','Dr. Budi Santoso, M.Pd','uploads/landing/1768030781_headmaster.jpg','Siap Menjadi Bagian dari Keluarga Besar Kami?','Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2024/2025 telah dibuka. Segera daftarkan putra-putri Anda.','#','Daftar Sekarang','Mewujudkan pendidikan berkualitas, dan bertaqwa untuk generasi masa depan yang cerdas dan berkarakter.','Selamat Datang','Silahkan masuk','uploads/landing/1767956351_login_hero.jpg','Pendidikan','sistem informasi','2026-01-09 01:56:50','2026-01-10 07:39:41','500+','Siswa Aktif','30+','Guru Berdedikasi','6+','Ekstrakurikuler',NULL,NULL);

/*!40000 ALTER TABLE `landing_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table media_galleries
# ------------------------------------------------------------

DROP TABLE IF EXISTS `media_galleries`;

CREATE TABLE `media_galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` enum('kegiatan','prestasi','fasilitas','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kegiatan',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `media_galleries` WRITE;
/*!40000 ALTER TABLE `media_galleries` DISABLE KEYS */;

INSERT INTO `media_galleries` (`id`, `title`, `description`, `category`, `image_url`, `event_date`, `created_at`, `updated_at`)
VALUES
	(1,'test',NULL,'kegiatan','uploads/gallery/1767954784_gallery.jpg','2026-01-08','2026-01-08 23:23:04','2026-01-09 10:33:04'),
	(2,'test',NULL,'kegiatan','uploads/gallery/1767960623_gallery.jpg','2026-01-08','2026-01-08 23:23:37','2026-01-09 12:10:23'),
	(3,'test',NULL,'kegiatan','gallery/bbBopYzQS0MNP9z0UHyqJJi4XipYUaT8uixw1r0E.jpg','2026-01-08','2026-01-08 23:23:57','2026-01-08 23:23:57'),
	(4,'Upacara Bendera Senin Pagi','Kegiatan rutin upacara bendera yang dilaksanakan setiap hari Senin untuk menanamkan jiwa nasionalisme.','kegiatan','https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop','2026-01-02','2026-01-09 02:04:58','2026-01-09 02:04:58'),
	(5,'Perpustakaan Digital Modern','Perpustakaan sekolah yang dilengkapi dengan komputer dan akses buku digital untuk menunjang literasi siswa.','fasilitas','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=2070&auto=format&fit=crop','2025-12-09','2026-01-09 02:04:58','2026-01-09 02:04:58'),
	(6,'Juara 1 Lomba Futsal Antar Sekolah','Tim futsal sekolah berhasil meraih juara pertama dalam turnamen tingkat kota.','prestasi','https://images.unsplash.com/photo-1575361204480-aadea25e6e68?q=80&w=2071&auto=format&fit=crop','2025-12-26','2026-01-09 02:04:58','2026-01-09 02:04:58'),
	(7,'Taman Sekolah yang Asri','Lingkungan sekolah yang hijau dan nyaman untuk belajar.','lainnya','https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=2072&auto=format&fit=crop','2025-10-09','2026-01-09 02:04:58','2026-01-09 02:04:58'),
	(8,'Pentas Seni Tahunan','Ajang kreativitas siswa dalam menampilkan bakat seni tari, musik, dan drama.','kegiatan','https://images.unsplash.com/photo-1514533450685-4493e01d1fdc?q=80&w=1974&auto=format&fit=crop','2025-11-09','2026-01-09 02:04:58','2026-01-09 02:04:58');

/*!40000 ALTER TABLE `media_galleries` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table migrations
# ------------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;

INSERT INTO `migrations` (`id`, `migration`, `batch`)
VALUES
	(1,'0001_01_01_000000_create_users_table',1),
	(2,'0001_01_01_000001_create_cache_table',1),
	(3,'0001_01_01_000002_create_jobs_table',1),
	(4,'2026_01_07_011830_create_news_table',2),
	(5,'2026_01_08_221934_create_school_profiles_table',3),
	(6,'2026_01_08_221936_create_school_leaders_table',3),
	(7,'2026_01_08_231932_create_media_galleries_table',4),
	(8,'2026_01_09_014844_create_school_contacts_table',5),
	(10,'2026_01_09_015542_create_landing_settings_table',6),
	(11,'2026_01_09_022036_create_featured_programs_table',7),
	(12,'2026_01_09_024058_add_footer_settings_to_landing_settings_table',8),
	(13,'2026_01_09_084850_add_photo_to_users_table',9),
	(14,'2026_01_09_090512_add_login_settings_to_landing_settings_table',10),
	(15,'2026_01_09_100918_add_generic_text_settings_to_landing_settings_table',11),
	(16,'2026_01_09_101424_add_school_logo_to_landing_settings_table',12),
	(17,'2026_01_09_104715_add_stats_to_landing_settings_table',13),
	(18,'2026_01_20_140233_create_hero_slides_table',14),
	(19,'2026_01_20_223140_create_carousels_table',15);

/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table news
# ------------------------------------------------------------

DROP TABLE IF EXISTS `news`;

CREATE TABLE `news` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint unsigned NOT NULL,
  `tags` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_slug_unique` (`slug`),
  KEY `news_author_id_foreign` (`author_id`),
  CONSTRAINT `news_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;

INSERT INTO `news` (`id`, `title`, `slug`, `content`, `thumbnail`, `category`, `status`, `published_at`, `author_id`, `tags`, `created_at`, `updated_at`)
VALUES
	(1,'INFORMASI PERPINDAHAN SISWA SMA NEGERI 41 TAHUN 2026','informasi-perpindahan-siswa-sma-negeri-41-tahun-2026','Menindaklanjuti surat edaran Kepala Dinas Pendidikan Provinsi DKI Jakarta No.53/SE/2025\r\nTentang Perpindahan Murid Semester Genap Tahun Ajaran 2025/2026, disampaikan informasi\r\nsebagai berikut:','upload/news/cHa8ZPOQTu2UFnPKPDIJfz9i0NNwMunbsAi1eYoX.jpg','akademik','published','2026-01-07 08:27:00',1,'[\"pindah\"]','2026-01-07 01:27:32','2026-01-07 23:47:23'),
	(2,'PRESTASI EKSTRAKURIKULER PENCAK SILAT SMA NEGERI 41 JAKARTA','prestasi-ekstrakurikuler-pencak-silat-sma-negeri-41-jakarta','Kabar membanggakan kembali datang dari keluarga besar SMA Negeri 41 Jakarta. Kali ini, prestasi gemilang berhasil diraih oleh tim ekstrakurikuler Pencak Silat yang sukses menorehkan hasil luar biasa dalam ajang Kejuaraan Pencak Silat antar Pelajar se-jakarta utara tahun 2025.\r\n\r\nDalam kompetisi tersebut, para pesilat muda SMAN 41 menunjukkan kemampuan terbaik mereka, semangat pantang menyerah, serta sportivitas tinggi. Hasilnya, beberapa siswa berhasil membawa pulang medali emas dan perak di berbagai kategori tanding maupun seni.\r\n\r\nPrestasi ini tentu menjadi bukti nyata bahwa kegiatan ekstrakurikuler bukan hanya menjadi wadah penyaluran minat dan bakat, tetapi juga sarana pembentukan karakter disiplin, percaya diri, dan kerja keras. Kepala SMA Negeri 41 Jakarta menyampaikan apresiasi dan rasa bangga yang mendalam kepada para siswa, pelatih, serta pembina ekstrakurikuler atas kerja keras dan dedikasinya.\r\n\r\nSemoga prestasi ini dapat menjadi inspirasi bagi seluruh siswa SMA Negeri 41 Jakarta untuk terus berprestasi, baik di bidang akademik maupun non-akademik. Teruslah berjuang dan harumkan nama sekolah di setiap kesempatan! ????✨','upload/news/TnfbsBAsIwfUtIGmBNvgYAb0tOpWHvQUiVi2Vo6J.jpg','pengumuman','published','2026-01-08 06:47:00',1,NULL,'2026-01-07 23:47:02','2026-01-07 23:47:13'),
	(3,'KOORDINASI KEGIATAN KLASMEETING SMA NEGERI 41 JAKARTA','koordinasi-kegiatan-klasmeeting-sma-negeri-41-jakarta','Dalam rangka mempersiapkan rangkaian kegiatan Classmeeting Semester 1, SMA Negeri 41 Jakarta melaksanakan Rapat Koordinasi yang dihadiri oleh Tim Kesiswaan, para Perwakilan pengurus kelas, OSIS, serta perwakilan guru. Kegiatan ini bertujuan untuk menyelaraskan agenda, mematangkan konsep lomba, serta memastikan setiap kegiatan berjalan lancar, tertib, dan penuh sportivitas.\r\n\r\nPada rapat ini dibahas berbagai jenis perlombaan yang akan dilaksanakan, mekanisme teknis pelaksanaan, sistem penilaian, serta pembagian tugas panitia. Selain itu, koordinasi juga difokuskan pada upaya menciptakan kegiatan classmeeting yang tidak hanya menjadi ajang hiburan, tetapi juga sarana menumbuhkan karakter positif seperti kerja sama, tanggung jawab, kreativitas, dan semangat kompetitif yang sehat.\r\n\r\nKepala SMA Negeri 41 Jakarta dalam hal ini diwakilkan oleh wakil kepala sekolah Bidang kesiswaan (Drs. Ali Masykur) memberikan arahan agar seluruh pihak bekerja secara kolaboratif demi terselenggaranya classmeeting yang bermakna, aman, dan menyenangkan bagi seluruh siswa. Dengan adanya koordinasi yang matang, diharapkan kegiatan classmeeting semester 1 tahun ini dapat menjadi pengalaman positif sekaligus mempererat kebersamaan warga sekolah.\r\n\r\n#HumasSPATSA','upload/news/72JDSIjyzOWHxBrvlyPU7IuZIIim9IUMiKmcaGhv.jpg','kegiatan','published','2026-01-09 06:13:00',1,NULL,'2026-01-08 23:14:39','2026-01-08 23:14:39'),
	(4,'Siswa Sekolah Cendekia Raih Medali Emas Olimpiade Sains Nasional','siswa-sekolah-cendekia-raih-medali-emas-olimpiade-sains-nasional','<div><strong>Prestasi membanggakan kembali ditorehkan oleh siswa Sekolah Cendekia.</strong><br><br>Ananda Rizky Pratama berhasil meraih medali emas dalam ajang <i>Olimpiade Sains Nasional (OSN)</i> tingkat SMA yang diselenggarakan di Jakarta pekan lalu.</div><div>Keberhasilan ini tidak lepas dari kerja keras Ananda dan bimbingan intensif dari para guru. Kepala Sekolah Cendekia menyampaikan apresiasi setinggi-tingginya atas pencapaian ini.</div>','https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop','prestasi','published','2026-01-09 02:04:00',1,'[\"prestasi\", \"osn\", \"sains\"]','2026-01-09 02:04:53','2026-01-11 11:52:49'),
	(5,'Kunjungan Edukasi ke Museum Nasional','kunjungan-edukasi-ke-museum-nasional','<p>Dalam rangka memperkaya wawasan sejarah dan budaya, siswa kelas X mengadakan kunjungan edukasi ke Museum Nasional. Kegiatan ini bertujuan untuk memberikan pengalaman belajar langsung di luar kelas.</p><p>Para siswa tampak antusias mengamati berbagai koleksi bersejarah dan mendengarkan penjelasan dari pemandu museum.</p>','https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop','kegiatan','published','2026-01-07 02:04:53',1,'[\"kegiatan\", \"outing class\", \"sejarah\"]','2026-01-09 02:04:53','2026-01-09 02:04:53'),
	(6,'Jadwal Libur Semester Ganjil','jadwal-libur-semester-ganjil','<p>Diberitahukan kepada seluruh siswa dan orang tua wali murid bahwa libur semester ganjil akan dimulai pada tanggal 20 Desember 2023 hingga 2 Januari 2024. Kegiatan belajar mengajar akan kembali efektif pada tanggal 3 Januari 2024.</p>',NULL,'pengumuman','published','2026-01-04 02:04:53',1,'[\"pengumuman\", \"libur\", \"akademik\"]','2026-01-09 02:04:53','2026-01-09 02:04:53'),
	(7,'Penerimaan Peserta Didik Baru (PPDB) Telah Dibuka','ppdb-telah-dibuka','<p>Sekolah Cendekia membuka pendaftaran peserta didik baru untuk tahun ajaran mendatang. Segera daftarkan putra-putri Anda dan dapatkan penawaran menarik untuk pendaftar gelombang pertama.</p>',NULL,'pengumuman','published','2026-01-02 02:04:53',1,'[\"pengumuman\", \"ppdb\", \"pendaftaran\"]','2026-01-09 02:04:53','2026-01-09 02:04:53');

/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table password_reset_tokens
# ------------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



# Dump of table school_contacts
# ------------------------------------------------------------

DROP TABLE IF EXISTS `school_contacts`;

CREATE TABLE `school_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `maps_embed_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `school_contacts` WRITE;
/*!40000 ALTER TABLE `school_contacts` DISABLE KEYS */;

INSERT INTO `school_contacts` (`id`, `address`, `phone`, `email`, `instagram_url`, `youtube_url`, `facebook_url`, `maps_embed_url`, `created_at`, `updated_at`)
VALUES
	(1,'Jl. Pendidikan No. 123, Jakarta Selatan, 12345','(021) 123-4567 / 0812-3456-7890','info@sekolahcendekia.sch.id','https://instagram.com/sekolahcendekia','https://youtube.com/sekolahcendekia','https://facebook.com/sekolahcendekia','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15840.75723397266!2d110.3904599!3d-6.98696845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b2919118d71%3A0x942234e844ee9d94!2sColumbia%20Asia%20Hospital%20-%20Semarang!5e0!3m2!1sid!2sid!4v1767924852334!5m2!1sid!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade','2026-01-09 01:52:32','2026-01-09 02:14:30');

/*!40000 ALTER TABLE `school_contacts` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table school_leaders
# ------------------------------------------------------------

DROP TABLE IF EXISTS `school_leaders`;

CREATE TABLE `school_leaders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `school_leaders` WRITE;
/*!40000 ALTER TABLE `school_leaders` DISABLE KEYS */;

INSERT INTO `school_leaders` (`id`, `name`, `role`, `image_url`, `created_at`, `updated_at`)
VALUES
	(1,'Jumarno','Kepala Sekolah','uploads/school-leaders/1768031042_leader.jpg','2026-01-08 22:30:11','2026-01-10 07:44:02'),
	(2,'Sa\'adah Mardhiyah','Waka Kesiswaaan','uploads/school-leaders/1768031049_leader.webp','2026-01-08 22:30:27','2026-01-10 07:44:09'),
	(3,'Andi Najmi','Waka Kurikulum','uploads/school-leaders/1768031220_leader.jpg','2026-01-10 07:47:00','2026-01-10 07:47:00');

/*!40000 ALTER TABLE `school_leaders` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table school_profiles
# ------------------------------------------------------------

DROP TABLE IF EXISTS `school_profiles`;

CREATE TABLE `school_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Profil Sekolah',
  `history` text COLLATE utf8mb4_unicode_ci,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `school_profiles` WRITE;
/*!40000 ALTER TABLE `school_profiles` DISABLE KEYS */;

INSERT INTO `school_profiles` (`id`, `title`, `history`, `vision`, `mission`, `image_url`, `created_at`, `updated_at`)
VALUES
	(1,'Sejarah dan Profil Sekolah Cendekia','Sekolah Cendekia didirikan pada tahun 1990 atas prakarsa para tokoh pendidikan yang peduli terhadap peningkatan kualitas sumber daya manusia di lingkungan sekitar. Berawal dari sebuah bangunan sederhana dengan tiga ruang kelas, sekolah ini terus berkembang seiring dengan kepercayaan masyarakat yang semakin meningkat. Pada tahun 2005, Sekolah Cendekia resmi mendapatkan status akreditasi A dan menjadi salah satu sekolah rujukan di tingkat provinsi. Dengan komitmen yang kuat untuk mencetak generasi yang cerdas dan berkarakter, sekolah ini terus melakukan inovasi dalam metode pembelajaran dan pengembangan fasilitas.','Menjadi lembaga pendidikan terdepan yang menghasilkan lulusan berakhlak mulia, cerdas, kreatif, dan berwawasan global.','Menanamkan nilai-nilai keimanan dan ketakwaan kepada Tuhan Yang Maha Esa.\r\nMelaksanakan pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan.\r\nMengembangkan potensi peserta didik secara optimal, baik akademik maupun non-akademik.\r\nMembangun kerjasama yang harmonis antar warga sekolah, orang tua, dan masyarakat.','uploads/school-profile/1768030976_school_profile.jpeg','2026-01-09 02:10:21','2026-01-10 07:42:56');

/*!40000 ALTER TABLE `school_profiles` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table sessions
# ------------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `sessions` (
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`)
VALUES
	('9Jr730JgFAaFdw40hqQqTobEwGqRJyWR8BvNE1et',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoidEpVeDZGYkVTM01SQTlPSG54dHo0SlBtTDFveEl1ZkFPUTFidUgzZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',1768950379);

/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users
# ------------------------------------------------------------

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `photo`, `remember_token`, `created_at`, `updated_at`)
VALUES
	(1,'Test User','admin@admin.com',NULL,'$2y$12$sw5eyMceKuKP686YZV.Q3OIonBqIChTESyKgAwoqHSynpl.XZyIdS','uploads/profile-photos/1767960668_profile.jpeg',NULL,'2026-01-06 13:39:09','2026-01-09 12:11:08');

/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;



/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
