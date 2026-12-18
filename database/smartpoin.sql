
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

/*!40000 DROP DATABASE IF EXISTS `smartpoin`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `smartpoin` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `smartpoin`;
DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,'5 Tips Memilih Smartphone Terbaik Sesuai Kebutuhan','Smartphone','Memilih smartphone tidak cukup hanya melihat merek dan harga. Tentukan dulu kebutuhan utamamu, apakah untuk bermain game, mengambil foto, atau sekadar komunikasi dan media sosial.\n\nPerhatikan prosesor dan kapasitas RAM agar aplikasi berjalan lancar. Untuk penggunaan sehari-hari, RAM 8GB sudah nyaman, sedangkan pengguna game sebaiknya memilih 12GB atau lebih.\n\nCek juga kapasitas baterai dan kecepatan pengisian daya, kualitas kamera, serta ukuran dan jenis layar. Layar AMOLED dengan refresh rate tinggi memberikan tampilan yang lebih halus.\n\nTerakhir, pastikan penyimpanan cukup. Pilihan 128GB sudah memadai bagi sebagian besar pengguna, tetapi 256GB lebih aman jika kamu sering merekam video.','blog-1.jpg','2026-12-18 04:41:01','2026-12-18 04:41:01'),(2,'Rekomendasi Laptop untuk Kuliah, Kerja, dan Gaming','Laptop & Komputer','Kebutuhan laptop setiap orang berbeda. Mahasiswa umumnya membutuhkan laptop yang ringan, baterainya awet, dan harganya terjangkau. Prosesor setara Intel Core i5 atau Ryzen 5 dengan RAM 8GB sudah cukup untuk mengetik, riset, dan presentasi.\n\nUntuk pekerja kreatif seperti desainer dan editor video, pilih laptop dengan RAM 16GB, penyimpanan SSD, dan layar dengan akurasi warna yang baik.\n\nSementara itu, pengguna gaming membutuhkan kartu grafis khusus dan sistem pendingin yang baik agar performa tetap stabil dalam waktu lama.\n\nApa pun pilihanmu, utamakan SSD karena membuat laptop menyala dan membuka aplikasi jauh lebih cepat.','blog-2.jpg','2026-12-18 04:41:01','2026-12-18 04:41:01'),(3,'Perbedaan Tablet dan Laptop, Mana yang Lebih Cocok?','Tips Teknologi','Tablet unggul dalam portabilitas. Bobotnya ringan, layarnya sentuh, dan cocok untuk membaca, menonton, mencatat dengan stylus, serta menggambar.\n\nLaptop lebih tepat untuk pekerjaan yang membutuhkan banyak aplikasi sekaligus, pengetikan panjang, dan pengolahan data. Keyboard dan sistem operasinya juga lebih fleksibel.\n\nJika kamu sering berpindah tempat dan kebutuhan utamamu hiburan serta catatan, tablet sudah cukup. Namun, jika tugasmu banyak berhubungan dengan dokumen dan perangkat lunak khusus, laptop tetap pilihan yang lebih aman.','blog-3.jpg','2026-12-18 04:41:01','2026-12-18 04:41:01'),(4,'Tips Merawat Gadget agar Tetap Awet dan Optimal','Tips Teknologi','Baterai adalah bagian yang paling cepat menurun kualitasnya. Hindari mengisi daya sampai 100 persen terus-menerus dan jangan biarkan baterai habis total terlalu sering.\n\nGunakan charger dan kabel yang sesuai standar agar pengisian aman. Hindari menggunakan gadget saat sedang diisi daya dalam waktu lama karena dapat membuat perangkat panas.\n\nBersihkan layar dan port secara berkala dengan kain lembut, dan pasang pelindung layar serta casing untuk mengurangi risiko goresan dan benturan.\n\nJangan lupa memperbarui sistem dan aplikasi agar perangkat tetap aman dan performanya terjaga.','blog-4.jpg','2026-12-18 04:41:01','2026-12-18 04:41:01'),(5,'Rekomendasi TWS dan Headphone untuk Menemani Aktivitas','Aksesori Gadget','TWS cocok untuk kamu yang aktif bergerak karena ringan dan praktis dibawa. Cari yang memiliki fitur peredam bising dan daya tahan baterai minimal 5 jam sekali pakai.\n\nHeadphone over-ear memberikan kenyamanan dan kualitas suara yang lebih baik untuk mendengarkan musik atau bekerja dalam waktu lama.\n\nBagi gamer, pilih headset dengan mikrofon yang jernih dan latensi rendah supaya komunikasi dengan tim tidak terganggu.\n\nPastikan juga perangkat mendukung koneksi Bluetooth versi terbaru agar sambungan stabil.','blog-5.jpg','2026-12-18 04:41:01','2026-12-18 04:41:01');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_05_101439_create_products_table',1),(5,'2026_12_10_130825_add_role_to_users_table',1),(6,'2026_12_11_000918_create_orders_table',1),(7,'2026_12_11_005509_create_order_items_table',1),(8,'2026_12_11_084003_create_payments_table',1),(9,'2026_12_15_113518_create_contacts_table',1),(10,'2026_12_15_235303_add_snap_token_to_payments_table',1),(11,'2026_12_16_010458_add_user_id_to_orders_table',1),(12,'2026_12_17_100000_create_blogs_table',1),(13,'2026_12_17_100100_add_warna_varian_to_products_table',1),(14,'2026_12_17_100200_add_warna_varian_to_order_items_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `varian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` int NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `nomor_pesanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_depan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_belakang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `negara` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_pos` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buat_akun` tinyint(1) NOT NULL DEFAULT '0',
  `subtotal` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `status_pesanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_nomor_pesanan_unique` (`nomor_pesanan`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `qr_string` text COLLATE utf8mb4_unicode_ci,
  `qr_url` text COLLATE utf8mb4_unicode_ci,
  `expired_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  KEY `payments_order_id_foreign` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `varian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Samsung Galaxy S24 Ultra','Samsung Galaxy S24 Ultra adalah flagship berbingkai titanium dengan S Pen bawaan, layar datar 6,8 inci QHD+ Dynamic AMOLED 2X (120Hz, 2.600 nits) berlapis Corning Gorilla Armor, chipset Snapdragon 8 Gen 3 for Galaxy, RAM 12 GB, dan baterai 5.000 mAh.','iSz9nC2FSWPo6vtZKI3JnHFilh1z5sjxFWIZfd45.jpg',3000000,1000,'Smartphone',NULL,NULL,'Samsung','1','Hitam, Putih, Biru','8GB/128GB, 8GB/256GB, 12GB/256GB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(2,'ASUS Zenbook S14','ASUS Zenbook S14 adalah ultrabook premium super tipis dan ultra-ringan yang dirancang untuk profesional modern dengan mobilitas tinggi. Ditenagai prosesor generasi terbaru Intel Core Ultra 7 dengan dukungan AI, RAM berkapasitas besar 32GB LPDDR5X, dan SSD 1TB, perangkat ini sanggup melibas pekerjaan berat sekaligus kreasi konten dengan sangat cepat. Keunggulan utamanya terletak pada layar sentuh 14 inci 3K OLED 120Hz berakurasi warna tinggi yang memanjakan mata, dipadukan dengan baterai tahan lama 72Wh, audio harmonis, serta port Thunderbolt 4 dan Wi-Fi 7.','UAWQQlklVQDNKSrCMRQbYEZUaTPIoSRIKHGmiyex.jpg',8000000,100,'Laptop & Komputer',NULL,NULL,NULL,NULL,'Silver, Hitam','8GB/512GB, 16GB/512GB, 16GB/1TB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(3,'Samsung Galaxy Tab S10 FE','Samsung Galaxy Tab S10 FE adalah tablet kelas menengah dari Samsung yang dibekali chipset Exynos 1580, layar 10,9 inci 90Hz, dukungan S Pen, dan sertifikasi tahan air/debu IP68.','SG3RQlWEMvMMXoyjAD84918y4zYEjp7ZnM6aGAHe.jpg',5000000,1000,'Tablet',NULL,NULL,NULL,NULL,'Abu-abu, Silver','8GB/128GB, 8GB/256GB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(4,'IPad Pro 11 inci','iPad Pro 11 inci adalah lini tablet kelas atas dari Apple yang mengutamakan portabilitas sekaligus performa setara laptop, dengan model terbaru menggunakan chip Apple M5 dan layar Ultra Retina XDR OLED tandem.','mkzkRNUVOcOXRTIxmYSTD1dqD5FcECrEGn0xSqDs.jpg',5000000,100,'Tablet',NULL,NULL,NULL,NULL,'Abu-abu, Silver','8GB/128GB, 8GB/256GB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(5,'ASUS ROG Delta II','ASUS ROG Delta II White adalah headset gaming nirkabel premium bagi para gamer yang menginginkan fleksibilitas, suara yang imersif, dan kenyamanan sepanjang hari.','RqzRZGdkjjekqkE8ymCaWCVszWjtqtqz4ey6kHoq.jpg',4700000,20,'Audio & Headphone',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:00','2026-12-18 04:41:00'),(6,'SAMSUNG Galaxy Buds 3 Pro','TWS (true wireless stereo) tipe canal dengan desain bertangkai (blade) dan charging case bertutup transparan, yang dirilis pada Juli 2024 dalam pilihan warna Silver dan White.','2vGPrH8BBsCZdEhJ2vYY1FinDAGE3o9KvyB20Vng.jpg',2900000,10,'Audio & Headphone',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:00','2026-12-18 04:41:00'),(7,'Redragon K70 Pro','Redragon K70 Pro adalah keyboard gaming mekanis serbaguna untuk kebutuhan gaming maupun kerja, yang hadir dengan desain ringkas, rangka aluminium kokoh, dan keycap PBT yang tahan lama. Keyboard ini juga dilengkapi konektivitas nirkabel Bluetooth dan 2.4GHz, lampu RGB yang dapat disesuaikan, serta kompatibel dengan berbagai switch mekanis (termasuk Cherry MX) untuk pengalaman mengetik yang responsif.','TcG0AvYqHDxhcfnZCmgebGv9IwcEPjuOrBwah9cj.jpg',1000000,12,'Gaming',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:00','2026-12-18 04:41:00'),(8,'Iphone 18 Pro','iPhone 18 Pro adalah flagship Apple tahun 2026 dengan peningkatan besar pada kamera, performa A20 Pro, dan daya tahan baterai. Model ini hadir dengan layar 6,3 inci, kamera utama 48MP dengan variable aperture, RAM 12GB, serta baterai 4.056 mAh yang lebih awet dibanding pendahulunya.','UggGJ6eUHxY9MXHLUqOAytYOLvZY4E7q4q70bMyE.jpg',27000000,5,'Smartphone',NULL,NULL,NULL,NULL,'Hitam, Putih, Biru','8GB/128GB, 8GB/256GB, 12GB/256GB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(9,'Asus ROG Zephyrus','ASUS ROG Zephyrus adalah lini laptop gaming premium yang terkenal karena desain tipis-ringannya, performa ekstrem, dan layar OLED berkualitas tinggi. Model terbaru tahun 2026 seperti Zephyrus G14, G16, dan Duo menawarkan GPU NVIDIA RTX 50 Series, prosesor Intel Ultra 9 atau Ryzen AI, serta layar ROG Nebula HDR yang sangat responsif.','VuhbuEyld527Vgx5vhh29FfS9By5qE07tBfGiHuc.jpg',39000000,4,'Laptop & Komputer',NULL,NULL,NULL,NULL,'Silver, Hitam','8GB/512GB, 16GB/512GB, 16GB/1TB','2026-12-18 04:41:00','2026-12-18 04:41:00'),(10,'Logitech G pro','Logitech G Pro adalah lini perangkat gaming kelas profesional dari Logitech yang dirancang untuk atlet esports, dengan performa sensor presisi tinggi, desain ringan, dan teknologi nirkabel LIGHTSPEED yang sangat responsif.','XeIsJibqo3rzJapqDUp1JQX200t9aK5StKH5Yesv.jpg',1300000,13,'Gaming',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(11,'Asus ROG Azoth','ASUS ROG Azoth adalah keyboard gaming 75% kelas premium dengan gasket‑mount, tri‑mode wireless, layar OLED, dan switch mekanis ROG NX yang bisa ditukar, menjadikannya salah satu keyboard paling populer di Indonesia pada 2026.','kBXFYSN41Gpg3K1mO7d484LHRArFSE3eCY7uCC9H.jpg',2900000,9,'Gaming',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(12,'Lenovo Thinkpad T14','Lenovo ThinkPad T14 adalah laptop bisnis 14 inci yang terkenal karena daya tahan, keamanan, dan fleksibilitas konfigurasi.','UQxWjYWZMnr2v5ltQSHP2gihAQkGrixEK3T72VSU.jpg',14000000,4,'Laptop & Komputer',NULL,NULL,NULL,NULL,'Silver, Hitam','8GB/512GB, 16GB/512GB, 16GB/1TB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(13,'Canon Kamera','Canon menawarkan berbagai jenis kamera—mirrorless, DSLR, dan compact—yang cocok untuk pemula hingga profesional.','WJz6hFh59z0Ngi4HEznW1DznbyYm97tKgt2BxYsB.jpg',8000000,13,'Kamera',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(14,'AppleWatch 12','Apple Watch Series 12 adalah smartwatch terbaru Apple (rilis September 2026) dengan sensor kesehatan generasi baru, daya tahan lebih kuat, dan fitur AI melalui Siri AI serta Audio Intelligence. Jam ini menawarkan pemantauan kesehatan paling akurat, baterai hingga 24 jam, dan desain premium dengan pilihan titanium atau ceramic.','R3EFN0JJof0hxv2ryPcmpZP2AU9WoahRd3xIvpXl.jpg',7500000,5,'Smartwatch',NULL,NULL,NULL,NULL,'Hitam, Silver',NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(15,'Xiaomi Redmi Watch 6','Xiaomi Redmi Watch 6 adalah smartwatch terbaru Xiaomi dengan layar AMOLED besar 2.07 inci, baterai tahan hingga 24 hari, frame aluminium premium, dan lebih dari 150 mode olahraga.','UShNUVWHkOdHabbwEjcybdVNlSzOvW8W38BRV61E.jpg',3700000,20,'Smartwatch',NULL,NULL,NULL,NULL,'Hitam, Silver',NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(16,'Hyperx Cloud Alpha Wireless','HyperX Cloud Alpha Wireless adalah headset gaming populer dengan daya tahan baterai ekstrem hingga 300 jam, driver Dual Chamber untuk audio jernih, dan kenyamanan khas HyperX.','yq7fjci06RxuDrtohrmdsouW6X2907kjYyS2kYSk.jpg',2300000,6,'Audio & Headphone',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(17,'Onikuma K8 Gaming Headset','Onikuma K8 adalah headset gaming kabel dengan driver 50mm, mikrofon fleksibel berperedam bising, dan pencahayaan RGB.','lmeXBJXFtocWdFUrEVSfb8oYhgHHwEZhij2TwM15.jpg',900000,10,'Audio & Headphone',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(18,'FIFINE Rgb Gaming Headset','Fifine RGB gaming headsets menawarkan suara imersif, mikrofon jernih, dan pencahayaan RGB yang menarik. Model paling populer di Indonesia termasuk H13, H19, H6, dan H3, dengan harga terjangkau dan fitur lengkap seperti virtual 7.1 surround sound serta mic noise‑cancelling.','yEWtRYM0Are1t6n3SLmkW5eKd16Wzcv89E1Gs9fk.jpg',600000,9,'Audio & Headphone',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(19,'Xbox Wireless gaming controler','Xbox Wireless Controller adalah gamepad resmi dari Microsoft yang kompatibel dengan Xbox Series X|S, Xbox One, Windows PC, Android, dan iOS. Controller ini menawarkan kenyamanan tinggi, grip bertekstur, hybrid D‑pad, serta konektivitas Bluetooth dan Xbox Wireless.','aQVb7t9pqjgGjNg249ZYlDLTyajNZQ1yvr5S8r8V.jpg',450000,7,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(20,'Stand Gadget','Stand HP tersedia dalam berbagai tipe—mulai dari stand lipat untuk meja, stand magnetik (MagSafe‑style), hingga stand khusus casing Samsung yang sudah memiliki kick‑stand bawaan.','Eq4QvTFnf74fguPUsNv9ygOde48cnkKqTEAB30uM.jpg',150000,20,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(21,'Mouse Razer DeathAdder','Razer DeathAdder adalah salah satu mouse gaming paling populer di dunia, dikenal karena ergonomi yang nyaman, sensor presisi tinggi, dan banyak pilihan model dari yang terjangkau hingga kelas esports.','kNdQb39lHEQHhAlzXbfWYT9xlCoWpy6ScGSQZjb8.jpg',750000,3,'Gaming',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(22,'Samsung Galaxy Tab s10 ultra','Samsung Galaxy Tab S10 Ultra adalah tablet flagship terbaru Samsung dengan layar besar 14.6 inci Dynamic AMOLED 2X, chipset Dimensity 9300+, baterai 11.200 mAh, S Pen bawaan, serta fitur Galaxy AI. Tablet ini sudah resmi dirilis dan tersedia di Indonesia, termasuk di marketplace yang mudah dijangkau dari Karangtempel.','ZwOPe7k0X9jNUH5zuIxb9GHzDlIQHMpdeHXoyXXj.jpg',10000000,10,'Tablet',NULL,NULL,NULL,NULL,'Abu-abu, Silver','8GB/128GB, 8GB/256GB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(23,'Asus ROG Phone 9','Asus ROG Phone 9 is a flagship gaming smartphone released on 20 November 2024, featuring a Snapdragon 8 Elite chipset, 6.78-inch 185Hz AMOLED display, 5800 mAh battery, and advanced cooling with AirTriggers, making it one of the most powerful gaming phones available.','AWl5H1NEUYawOcalzu3NI1Rzo63nWmuHuBzuGrPO.jpg',7500000,4,'Smartphone',NULL,NULL,NULL,NULL,'Hitam, Putih, Biru','8GB/128GB, 8GB/256GB, 12GB/256GB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(24,'Xiaomi Black Shark 3','Xiaomi Black Shark 3 adalah smartphone gaming kelas flagship yang dirilis pada 6 Maret 2020, membawa layar AMOLED 90Hz, chipset Snapdragon 865, baterai 4720 mAh, serta fitur gaming khusus seperti Shark Space dan sistem pendingin internal.','Drk1ssOyNP7gCru1LnYYwM1WsmGeIomkyQpKu85X.jpg',11000000,7,'Smartphone',NULL,NULL,NULL,NULL,'Hitam, Putih, Biru','8GB/128GB, 8GB/256GB, 12GB/256GB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(25,'Asus Vivabook 14','ASUS Vivobook 14 adalah lini laptop 14 inci yang hadir dalam berbagai model dengan spesifikasi berbeda, namun semuanya menawarkan desain ringkas, layar 14 inci, dan performa yang cocok untuk pelajar, pekerja kantoran, serta penggunaan harian.','UR92ype6SyvCnxZkTlHGBTuz0z1Ba5k6ekB63mxt.jpg',9000000,9,'Laptop & Komputer',NULL,NULL,NULL,NULL,'Silver, Hitam','8GB/512GB, 16GB/512GB, 16GB/1TB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(26,'Samsung galaxy A56 5G','Samsung Galaxy A56 5G adalah ponsel kelas menengah 2025 dengan layar Super AMOLED 120Hz, chipset Exynos 1580, kamera utama 50MP OIS, baterai 5000 mAh, serta dukungan update OS hingga 6 tahun—menjadikannya pilihan kuat untuk penggunaan jangka panjang.','adOZn4BFHqNf9X871v1U1DVbiaKmBkIFgIilohIm.jpg',5499000,5,'Smartphone',NULL,NULL,NULL,NULL,'Hitam, Putih, Biru','8GB/128GB, 8GB/256GB, 12GB/256GB','2026-12-18 04:41:01','2026-12-18 04:41:01'),(27,'Casing Iphone 18 Promax','Berikut detail lengkap tentang berbagai jenis casing iPhone yang tersedia di pasaran Indonesia, termasuk bahan, fitur, dan contoh produk terbaru. Informasi ini membantu Anda memilih casing sesuai kebutuhan—mulai dari perlindungan maksimal, desain lucu, hingga kompatibilitas MagSafe.','m1kUMAWGTWYFfxJBNEWbOZHrsXzxbgU7oVcT2b5Q.jpg',30000,20,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(28,'Casing iPhone 12 Pro Max','Casing iPhone 12 Pro Max ini dirancang untuk memberikan perlindungan maksimal sekaligus mempertahankan tampilan elegan dari perangkat Anda. Terbuat dari kombinasi material premium seperti TPU lentur dan PC keras, casing ini mampu menyerap benturan, melindungi sudut, serta menjaga bodi dan kamera tetap aman dari goresan maupun retakan.','RPDfgoOVqp4xv9QIWeGtvfHrVD88C9FydbnQ7MGp.jpg',25000,30,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(29,'Powerbank Samsung','Powerbank Samsung hadir sebagai solusi pengisian daya portabel yang cepat, aman, dan andal untuk berbagai perangkat Anda. Dengan kapasitas 10.000mAh hingga 20.000mAh, powerbank ini mampu memberikan daya tambahan yang cukup untuk smartphone, tablet, earbuds, hingga smartwatch. Teknologi Super Fast Charging 25W memastikan perangkat Anda terisi lebih cepat, terutama saat digunakan dengan kabel USB-C asli Samsung.','OWNZOGCjL91mj7kAhZMOJ7mZxxjBuXwHz5aL3DMG.jpg',870000,24,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(30,'Powerbank Xiaomi','Powerbank Samsung hadir sebagai solusi pengisian daya portabel yang cepat, aman, dan andal untuk berbagai perangkat Anda. Dengan kapasitas 10.000mAh hingga 20.000mAh, powerbank ini mampu memberikan daya tambahan yang cukup untuk smartphone, tablet, earbuds, hingga smartwatch. Teknologi Super Fast Charging 25W memastikan perangkat Anda terisi lebih cepat, terutama saat digunakan dengan kabel USB-C asli Samsung.','CPgKWGRRnRkteXnAUTCKJu34KO7mlPsTsMtZL4SP.jpg',450000,23,'Aksesoris Gadget',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01'),(31,'Sony Alpha','Kamera Sony menawarkan performa fotografi dan videografi yang unggul berkat sensor besar, teknologi pemrosesan gambar modern, serta sistem autofokus cepat dan akurat. Dengan pilihan seri mulai dari Sony Alpha (A7, A7C, A6400, A1) hingga seri vlog ZV, Sony menghadirkan perangkat yang mampu menghasilkan gambar tajam, warna natural, dan video berkualitas tinggi. Kamera mirrorless Sony dirancang lebih ringkas dibanding DSLR tradisional, namun tetap memberikan kualitas profesional berkat sensor APS-C hingga full-frame yang mampu menangkap cahaya lebih baik dan menghasilkan detail yang kaya.','SSJaQ9xdBWF3AOH3wJgbBhB0fAyHmzH4ofzX7TZe.jpg',7890000,3,'Kamera',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-18 04:41:01','2026-12-18 04:41:01');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@gmail.com',NULL,'$2y$12$bd0XJlyyqng6JWeG.37uqOxqkQJE.aDv/MsZGxXzs9iZOH4GfL8JG','admin',NULL,'2026-12-18 04:41:00','2026-12-18 04:41:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

