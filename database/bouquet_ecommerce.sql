/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: bouquet_ecommerce
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `badge_text` varchar(100) DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `cta_text` varchar(80) NOT NULL DEFAULT 'Pesan Sekarang',
  `cta_url` varchar(255) NOT NULL DEFAULT '/katalog',
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES
(1,'Koleksi Eksklusif • Devina_Handmadeflowers','Rangkaian Bouquet Elegan untuk Setiap Momen Istimewa','Setiap kelopak bunga, cokelat pilihan, dan pita satin dirangkai penuh ketelitian secara handmade untuk merayakan wisuda, ulang tahun, lamaran, dan hari spesial orang tersayang.','Pesan Sekarang','/katalog','images/bouquets/hero-devina.jpg',1,1,'2026-11-19 21:48:14','2026-11-20 00:08:18'),
(2,'Koleksi Signature 2026','Special Edition Graduation & Anniversary Bouquet','Rangkaian mawar krem, tulip putih, dan buket hadiah premium yang dirangkai penuh ketelitian dengan balutan kertas satin lembut serta kartu ucapan personal.','Pesan Sekarang','/katalog','images/bouquets/hero-bouquet.jpg',1,1,'2026-11-19 22:18:44','2026-11-19 22:18:44');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `size` varchar(40) NOT NULL DEFAULT 'Medium',
  `size_price_delta` bigint(20) unsigned NOT NULL DEFAULT 0,
  `ribbon_color` varchar(180) NOT NULL DEFAULT 'Sesuai foto',
  `greeting_card_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_user_id_foreign` (`user_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(60) NOT NULL DEFAULT 'flower',
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Flower Bouquet','flower-bouquet','Rangkaian bunga mawar, lily, daisy, dan boneka wisuda buatan tangan yang elegan.','flower','images/bouquets/bunga/bunga-lily-pink.jpg',1,1,1,'2026-11-19 21:48:13','2026-11-20 00:32:56'),
(2,'Snack Bouquet','snack-bouquet','Buket SilverQueen, Pocky, Beng-Beng, Kopi Kapal Api, dan boneka wisuda untuk momen spesial.','gift','images/bouquets/snack/snack-silverqueen-ungu-wisuda.jpg',1,1,2,'2026-11-19 21:48:13','2026-11-20 03:48:41'),
(3,'Money Bouquet','money-bouquet','Buket uang kipas, corong, dan kelopak mawar elegan untuk segala acara spesial.','banknotes','images/bouquets/money/money-kipas-krem-jumbo.jpg',1,1,3,'2026-11-19 21:48:13','2026-11-20 01:58:28'),
(4,'Mahar','mahar','Kreasi mahar pernikahan elegan & estetik sesuai permintaan konsep acara Anda.','sparkles','images/bouquets/mahar/mahar-akrilik-biru.jpg',1,1,5,'2026-11-19 21:48:13','2026-11-20 01:31:58'),
(5,'Seserahan','seserahan','Box hantaran & seserahan pernikahan cantik yang dirangkai rapi dan mewah.','gift','images/bouquets/seserahan/seserahan-tema-pink-ungu.jpg',1,1,6,'2026-11-19 21:48:13','2026-11-20 21:56:05'),
(6,'Bouquet Pita Satin','bouquet-pita-satin','Buket mawar pita satin handmade glitter dengan aksen kupu-kupu, pita ucapan, dan uang.','ribbon','images/bouquets/pita-satin/pita-satin-merah-wisuda.jpg',1,1,4,'2026-11-20 01:24:21','2026-11-20 01:31:58');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_reviews`
--

DROP TABLE IF EXISTS `customer_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `reviewer_name` varchar(120) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `service_tag` varchar(80) DEFAULT NULL,
  `comment` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `helpful_count` int(10) unsigned NOT NULL DEFAULT 0,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `customer_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_reviews`
--

LOCK TABLES `customer_reviews` WRITE;
/*!40000 ALTER TABLE `customer_reviews` DISABLE KEYS */;
INSERT INTO `customer_reviews` VALUES
(2,NULL,'windi',5,'Snack Bouquet','bagus bouquetnya',NULL,0,1,'2026-11-21 00:50:18','2026-11-21 00:50:18'),
(3,NULL,'windi',5,'Snack Bouquet','bagus bouquetnya',NULL,0,1,'2026-11-21 00:50:19','2026-11-21 00:50:19');
/*!40000 ALTER TABLE `customer_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_resets_table',1),
(3,'2019_08_19_000000_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2026_01_01_000001_create_categories_table',1),
(6,'2026_01_01_000002_create_products_table',1),
(7,'2026_01_01_000003_create_banners_table',1),
(8,'2026_01_01_000004_create_cart_items_table',1),
(9,'2026_01_01_000005_create_orders_and_items_tables',1),
(10,'2026_01_01_000006_create_product_reviews_table',1),
(11,'2026_01_01_000007_create_settings_and_whatsapp_logs_tables',1),
(13,'2026_11_21_120000_create_store_reviews_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(180) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `unit_price` bigint(20) unsigned NOT NULL,
  `unit_cost` bigint(20) unsigned NOT NULL DEFAULT 0,
  `size` varchar(40) NOT NULL DEFAULT 'Medium',
  `ribbon_color` varchar(180) NOT NULL DEFAULT 'Sesuai foto',
  `greeting_card_note` text DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `subtotal` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,16,'Bouquet Bunga Mawar Merah Jumbo','images/bouquets/bunga/bunga-mawar-merah-jumbo.jpg',290000,155250,'Medium','Cream Ivory','Selamat wisuda Aulia! Semoga langkahmu selalu berkah.',1,290000,'2026-07-14 17:00:00','2026-11-20 00:52:05'),
(2,2,9,'Bouquet SilverQueen, Pocky dan Beng-Beng','images/bouquets/snack/snack-silverqueen-pocky-roses.jpg',215000,120000,'Small','Champagne Gold','Happy Birthday! Semoga selalu bahagia.',2,430000,'2026-08-20 17:00:00','2026-11-20 03:48:41'),
(3,3,28,'Bouquet Pita Satin Merah Wisuda','images/bouquets/pita-satin/pita-satin-merah-wisuda.jpg',480000,262750,'Large','Pure White','Happy 3rd Anniversary, terima kasih selalu ada.',1,480000,'2026-09-17 17:00:00','2026-11-20 01:31:58'),
(4,4,33,'Bouquet Uang Kipas Krem Jumbo','images/bouquets/money/money-kipas-krem-jumbo.jpg',340000,165250,'Medium','Champagne Gold','Selamat atas pembukaan bisnis barunya!',1,340000,'2026-10-11 17:00:00','2026-11-20 01:58:28'),
(5,5,16,'Bouquet Bunga Mawar Merah Jumbo','images/bouquets/bunga/bunga-mawar-merah-jumbo.jpg',385000,210250,'Medium','Cream Ivory','Untuk Ibu tercinta, sehat selalu.',1,385000,'2026-11-07 21:48:39','2026-11-20 00:52:05'),
(6,6,28,'Bouquet Pita Satin Merah Wisuda','images/bouquets/pita-satin/pita-satin-merah-wisuda.jpg',320000,170250,'Medium','Warm Mocha','Warm wishes for your new home!',1,320000,'2026-11-16 21:48:39','2026-11-20 01:31:58'),
(7,7,16,'Bouquet Bunga Mawar Merah Jumbo','images/bouquets/bunga/bunga-mawar-merah-jumbo.jpg',340000,177750,'Large','Pure White','Selamat sidang akhir! Bangga sekali padamu.',1,340000,'2026-11-18 21:48:39','2026-11-20 00:52:05'),
(8,8,9,'Bouquet SilverQueen, Pocky dan Beng-Beng','images/bouquets/snack/snack-silverqueen-pocky-roses.jpg',260000,140250,'Medium','Cream Ivory','Happy Graduation Nadia! Sukses selalu.',1,260000,'2026-11-19 19:48:39','2026-11-20 03:48:41');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_histories`
--

DROP TABLE IF EXISTS `order_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `from_status` varchar(30) DEFAULT NULL,
  `to_status` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `whatsapp_notified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_status_histories_order_id_foreign` (`order_id`),
  KEY `order_status_histories_changed_by_foreign` (`changed_by`),
  CONSTRAINT `order_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_histories`
--

LOCK TABLES `order_status_histories` WRITE;
/*!40000 ALTER TABLE `order_status_histories` DISABLE KEYS */;
INSERT INTO `order_status_histories` VALUES
(1,1,2,NULL,'completed','Status pesanan tercatat di sistem.',1,'2026-07-14 17:00:00','2026-07-14 17:00:00'),
(2,2,2,NULL,'completed','Status pesanan tercatat di sistem.',1,'2026-08-20 17:00:00','2026-08-20 17:00:00'),
(3,3,2,NULL,'completed','Status pesanan tercatat di sistem.',1,'2026-09-17 17:00:00','2026-09-17 17:00:00'),
(4,4,2,NULL,'completed','Status pesanan tercatat di sistem.',1,'2026-10-11 17:00:00','2026-10-11 17:00:00'),
(5,5,2,NULL,'completed','Status pesanan tercatat di sistem.',1,'2026-11-07 21:48:39','2026-11-07 21:48:39'),
(6,6,2,NULL,'delivering','Status pesanan tercatat di sistem.',1,'2026-11-16 21:48:39','2026-11-16 21:48:39'),
(7,7,2,NULL,'arranging','Status pesanan tercatat di sistem.',1,'2026-11-18 21:48:39','2026-11-18 21:48:39'),
(8,8,4,NULL,'pending','Status pesanan tercatat di sistem.',1,'2026-11-19 19:48:39','2026-11-19 19:48:39');
/*!40000 ALTER TABLE `order_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(40) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `recipient_name` varchar(150) NOT NULL,
  `recipient_phone` varchar(30) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_district` varchar(120) NOT NULL,
  `shipping_city` varchar(120) NOT NULL,
  `shipping_note` varchar(255) DEFAULT NULL,
  `shipping_method` enum('kurir_toko','ambil_ditempat','ekspedisi') NOT NULL DEFAULT 'kurir_toko',
  `payment_method` enum('transfer_bank','qris','cod') NOT NULL DEFAULT 'transfer_bank',
  `order_note` text DEFAULT NULL,
  `subtotal` bigint(20) unsigned NOT NULL,
  `shipping_cost` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total_amount` bigint(20) unsigned NOT NULL,
  `total_cost` bigint(20) unsigned NOT NULL DEFAULT 0,
  `status` enum('pending','arranging','delivering','completed','cancelled') NOT NULL DEFAULT 'pending',
  `whatsapp_sent_at` timestamp NULL DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_status_index` (`status`),
  KEY `orders_is_archived_index` (`is_archived`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'ATF-20260715-0001',3,'Aulia Rahmawati','085611223344','Jl. Melati Indah Blok B2 No. 14','Kebayoran Baru','Jakarta Selatan','Rumah pagar putih krem samping taman','kurir_toko','transfer_bank','Mohon dikirim sebelum pukul 16.00 WIB.',290000,20000,310000,155250,'completed','2026-07-14 17:00:00',0,'2026-07-14 17:00:00','2026-07-14 17:00:00',NULL),
(2,'ATF-20260822-0002',4,'Dimas Pratama','081344556677','Apartemen Senopati Suite Tower A Lt. 12','Kebayoran Baru','Jakarta Selatan','Titip di resepsionis lobi utama','kurir_toko','qris','Mohon dikirim sebelum pukul 16.00 WIB.',430000,20000,450000,240000,'completed','2026-08-20 17:00:00',0,'2026-08-20 17:00:00','2026-08-20 17:00:00',NULL),
(3,'ATF-20260918-0003',5,'Siti Amalia Putri','087788990011','Jl. Tebet Barat Dalam IV No. 21','Tebet','Jakarta Selatan','Dekat kedai kopi sudut jalan','kurir_toko','transfer_bank','Mohon dikirim sebelum pukul 16.00 WIB.',480000,20000,500000,262750,'completed','2026-09-17 17:00:00',0,'2026-09-17 17:00:00','2026-09-17 17:00:00',NULL),
(4,'ATF-20261012-0004',3,'Aulia Rahmawati','085611223344','Jl. Melati Indah Blok B2 No. 14','Kebayoran Baru','Jakarta Selatan','Rumah pagar putih krem samping taman','ambil_ditempat','qris','Mohon dikirim sebelum pukul 16.00 WIB.',340000,0,340000,165250,'completed','2026-10-11 17:00:00',0,'2026-10-11 17:00:00','2026-10-11 17:00:00',NULL),
(5,'ATF-20261105-0005',4,'Dimas Pratama','081344556677','Apartemen Senopati Suite Tower A Lt. 12','Kebayoran Baru','Jakarta Selatan','Titip di resepsionis lobi utama','kurir_toko','transfer_bank','Mohon dikirim sebelum pukul 16.00 WIB.',385000,20000,405000,210250,'completed','2026-11-07 21:48:39',0,'2026-11-07 21:48:39','2026-11-07 21:48:39',NULL),
(6,'ATF-20261116-0006',5,'Siti Amalia Putri','087788990011','Jl. Tebet Barat Dalam IV No. 21','Tebet','Jakarta Selatan','Dekat kedai kopi sudut jalan','ekspedisi','qris','Mohon dikirim sebelum pukul 16.00 WIB.',320000,30000,350000,170250,'delivering','2026-11-16 21:48:39',0,'2026-11-16 21:48:39','2026-11-16 21:48:39',NULL),
(7,'ATF-20261119-0007',3,'Aulia Rahmawati','085611223344','Jl. Melati Indah Blok B2 No. 14','Kebayoran Baru','Jakarta Selatan','Rumah pagar putih krem samping taman','kurir_toko','qris','Mohon dikirim sebelum pukul 16.00 WIB.',340000,20000,360000,177750,'arranging','2026-11-18 21:48:39',0,'2026-11-18 21:48:39','2026-11-18 21:48:39',NULL),
(8,'ATF-20261120-0008',4,'Dimas Pratama','081344556677','Apartemen Senopati Suite Tower A Lt. 12','Kebayoran Baru','Jakarta Selatan','Titip di resepsionis lobi utama','kurir_toko','transfer_bank','Mohon dikirim sebelum pukul 16.00 WIB.',260000,20000,280000,140250,'pending','2026-11-19 19:48:39',0,'2026-11-19 19:48:39','2026-11-19 19:48:39',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_reviews_product_id_foreign` (`product_id`),
  KEY `product_reviews_user_id_foreign` (`user_id`),
  KEY `product_reviews_order_id_foreign` (`order_id`),
  CONSTRAINT `product_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
INSERT INTO `product_reviews` VALUES
(1,16,3,NULL,5,'Bunganya sangat segar, warna krem putihnya elegan banget! Notifikasi WhatsApp-nya juga cepat saat dirangkai dan dikirim.','2026-11-19 21:48:39','2026-11-20 00:52:05'),
(2,28,5,NULL,5,'Wrapping-nya super rapi dan kartu ucapannya estetik sekali. Pasangan saya sangat suka!','2026-11-19 21:48:39','2026-11-20 01:31:58'),
(3,9,4,NULL,5,'Cokelat tertata rapi, pengiriman tepat waktu dengan kurir toko. Recommended florist!','2026-11-19 21:48:39','2026-11-20 03:48:41');
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_description` varchar(280) DEFAULT NULL,
  `description` text NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `cost_price` bigint(20) unsigned NOT NULL DEFAULT 0,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `available_sizes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`available_sizes`)),
  `available_colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`available_colors`)),
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sold_count` int(10) unsigned NOT NULL DEFAULT 0,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 5.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_is_best_seller_index` (`is_best_seller`),
  KEY `products_is_active_index` (`is_active`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(9,2,'Bouquet SilverQueen, Pocky dan Beng-Beng','deluxe-silverqueen-pocky-red-roses-snack-bouquet','Buket snack lengkap berisi SilverQueen, Pocky, Nextar Brownies, Beng-Beng, dan bunga mawar merah.','Rangkaian buket snack favorit berisi cokelat SilverQueen, Pocky, Nextar Brownies, dan Beng-Beng yang dipadukan dengan bunga mawar merah serta baby\'s breath putih.\n\nDibungkus elegan dengan kertas hitam list emas dan pita satin merah.',185000,105000,20,'images/bouquets/snack/snack-silverqueen-pocky-roses.jpg','[\"images\\/bouquets\\/snack\\/snack-silverqueen-pocky-roses.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,28,5.00,'2026-11-19 22:18:44','2026-11-20 03:48:40',NULL),
(16,1,'Bouquet Bunga Mawar Merah','bouquet-bunga-mawar-merah-jumbo','Buket mawar merah ukuran besar dengan balutan kertas hitam matte dan pita merah krem.','Bouquet Bunga Mawar Merah ukuran jumbo yang tampil mewah dan memukau untuk momen spesial orang tersayang.',135000,70000,18,'images/bouquets/bunga/bunga-mawar-merah-jumbo.jpg','[\"images\\/bouquets\\/bunga\\/bunga-mawar-merah-jumbo.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,38,4.95,'2026-11-20 00:32:56','2026-11-21 00:57:59',NULL),
(17,1,'Bouquet Bunga Lily Pink','bouquet-bunga-lily-pink','Perpaduan bunga lily pink dan mawar lembut dalam balutan kertas pink pastel dan pita krem.','Bouquet Bunga Lily Pink yang anggun dan feminin, dirangkai handmade bersama bunga mawar krem-pink untuk perayaan ulang tahun, wisuda, maupun ucapan selamat.',185000,100000,22,'images/bouquets/bunga/bunga-lily-pink.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-pink.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,42,5.00,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(19,1,'Bouquet Thumbelina','bouquet-thumbelina','Kombinasi ceria bunga lily, bunga matahari, dan bunga warna-warni dalam balutan goni krem.','Bouquet bunga mix ceria memadukan bunga matahari cerah, lily pink, dan mawar warna pastel dibungkus kain goni estetik berpita pink.',185000,100000,20,'images/bouquets/bunga/bunga-lily-matahari.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-matahari.jpg\"]',NULL,NULL,1,1,26,4.90,'2026-11-20 00:32:56','2026-11-21 00:59:00',NULL),
(20,1,'Bouquet Bunga Mawar Pink dan Putih','bouquet-bunga-mawar-pink-dan-putih','Buket bundar bunga mawar pink dan putih dengan aksen tile glitter pink lembut.','Bouquet Bunga Mawar Pink dan Putih bergaya bundar penuh yang manis dan memikat dengan sentuhan tile glitter.',185000,100000,24,'images/bouquets/bunga/bunga-mawar-pink-putih.jpg','[\"images\\/bouquets\\/bunga\\/bunga-mawar-pink-putih.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,30,4.95,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(21,1,'Bouquet Bunga Lily Krem','bouquet-bunga-lily-krem','Bunga lily dan mawar pink dibalut kertas cokelat krem lembut dan pita satin pink-krem.','Bouquet Bunga Lily Krem dengan perpaduan warna hangat krem-peach dan bunga lily pink yang rapi serta elegan.',135000,75000,20,'images/bouquets/bunga/bunga-lily-krem.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-krem.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,24,4.90,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(22,1,'Bouquet Bunga Lily Goni','bouquet-bunga-lily-goni','Rangkaian bunga lily pink dan mawar pastel dibungkus rustic goni krem dengan pita satin.','Bouquet Bunga Lily bergaya rustic menggunakan wrapping kain goni cokelat muda yang unik dan tahan lama.',185000,100000,19,'images/bouquets/bunga/bunga-lily-goni.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-goni.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,22,4.92,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(23,1,'Bouquet Bunga Mawar Biru dan Pink','bouquet-bunga-mawar-biru-dan-pink','Buket bunga mawar biru dan pink lengkap dengan pita ucapan spesial anniversary.','Bouquet Bunga Mawar Biru dan Pink berukuran besar dengan pita ucapan kustom (bisa tulis Happy Anniversary, Happy Birthday, atau Happy Graduation).',185000,100000,20,'images/bouquets/bunga/bunga-mawar-biru-pink.jpg','[\"images\\/bouquets\\/bunga\\/bunga-mawar-biru-pink.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,29,4.96,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(24,1,'Bouquet Bunga Lily dan Daisy','bouquet-bunga-lily-dan-daisy','Perpaduan bunga lily pink, mawar, dan daisy putih kuning dalam balutan goni krem.','Bouquet Bunga Lily dan Daisy bernuansa segar dan manis, cocok untuk hadiah ulang tahun, wisuda, maupun ucapan terima kasih.',135000,75000,22,'images/bouquets/bunga/bunga-lily-daisy.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-daisy.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,21,4.90,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(25,1,'Bouquet Bunga dan Boneka Wisuda','bouquet-bunga-dan-boneka-wisuda','Buket wisuda mewah berisi boneka beruang toga, bunga lily pink, dan mawar krem dalam wrapping hitam.','Bouquet Bunga dan Boneka Wisuda ukuran besar yang megah dan berkesan, memadukan boneka toga wisuda, lily pink, mawar putih krem, dan wrapping hitam aksen glitter.',185000,105000,16,'images/bouquets/bunga/bunga-boneka-wisuda.jpg','[\"images\\/bouquets\\/bunga\\/bunga-boneka-wisuda.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,35,5.00,'2026-11-20 00:32:56','2026-11-20 03:48:40',NULL),
(26,6,'Bouquet Pita Satin 7tangkai(Belum termasuk uang)','bouquet-pita-satin-7tangkaibelum-termasuk-uang','Mawar pita satin hitam elegan dipadukan kelopak uang biru dan tile glitter hitam.','Bouquet Pita Satin Hitam handmade dengan kombinasi kelopak uang dan wrapping hitam transparan beraksen glitter. Cocok untuk hadiah ulang tahun, wisuda, maupun kejutan spesial.',135000,100000,20,'images/bouquets/pita-satin/pita-satin-hitam-uang.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-hitam-uang.jpg\"]',NULL,NULL,1,1,24,5.00,'2026-11-20 01:24:21','2026-11-20 03:09:16',NULL),
(27,6,'Bouquet Pita Satin Merah dan Uang','bouquet-pita-satin-merah-dan-uang','Mawar pita satin merah glitter berpadu kelopak uang dan pita ucapan spesial pernikahan.','Bouquet Pita Satin Merah glitter ukuran besar dengan kelopak uang dan pita tulisan kustom (Happy Wedding / Happy Anniversary / Happy Birthday).',245000,115000,15,'images/bouquets/pita-satin/pita-satin-merah-uang.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-merah-uang.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,27,5.00,'2026-11-20 01:24:21','2026-11-21 00:55:40',NULL),
(28,6,'Bouquet Pita Satin Merah Wisuda','bouquet-pita-satin-merah-wisuda','Mawar pita satin merah menyala dengan kupu-kupu putih dan pita Happy Graduation.','Bouquet Pita Satin Merah handmade dilengkapi hiasan kupu-kupu elegan, pita Happy Graduation, dan kartu ucapan gratis dalam wrapping hitam list rose gold.',185000,85000,25,'images/bouquets/pita-satin/pita-satin-merah-wisuda.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-merah-wisuda.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,32,4.98,'2026-11-20 01:24:21','2026-11-21 00:55:54',NULL),
(29,6,'Bouquet Pita Satin Biru Wisuda','bouquet-pita-satin-biru-wisuda','Mawar pita satin biru navy mewah dengan 3 kupu-kupu putih dan pita Happy Graduation.','Bouquet Pita Satin Biru Navy berukuran besar yang elegan dan tahan lama, cocok untuk hadiah wisuda maupun ulang tahun.',285000,95000,20,'images/bouquets/pita-satin/pita-satin-biru-wisuda.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-biru-wisuda.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,29,5.00,'2026-11-20 01:24:21','2026-11-21 00:56:23',NULL),
(30,6,'Bouquet Pita Satin Merah Anniversary','bouquet-pita-satin-merah-anniversary','Mawar pita satin merah glitter dengan kupu-kupu putih dan pita merah Happy Anniversary.','Bouquet Pita Satin Merah Glitter bergaya bulat penuh dengan aksen pita hitam dan pita ucapan Happy Anniversary untuk pasangan tercinta.',200000,90000,22,'images/bouquets/pita-satin/pita-satin-merah-anniversary.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-merah-anniversary.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,21,4.95,'2026-11-20 01:24:21','2026-11-21 00:56:43',NULL),
(31,6,'Bouquet Pita Satin Ungu Ulang Tahun','bouquet-pita-satin-ungu-ulang-tahun','Mawar pita satin ungu glitter memikat dengan kupu-kupu putih dan pita Happy Birthday.','Bouquet Pita Satin Ungu Glitter yang anggun dan awet selamanya, dilengkapi hiasan kupu-kupu, pita Happy Birthday, dan pita pegangan lilac.',185000,90000,20,'images/bouquets/pita-satin/pita-satin-ungu-ultah.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-ungu-ultah.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,23,4.95,'2026-11-20 01:24:21','2026-11-21 00:57:04',NULL),
(32,6,'Bouquet Pita Satin Merah Ulang Tahun','bouquet-pita-satin-merah-ulang-tahun','Mawar pita satin merah glitter romantis dengan kupu-kupu putih dan pita Happy Birthday.','Bouquet Pita Satin Merah Glitter handmade dengan pita ucapan Happy Birthday Sayang dan wrapping hitam elegan.',165000,90000,22,'images/bouquets/pita-satin/pita-satin-merah-ultah.jpg','[\"images\\/bouquets\\/pita-satin\\/pita-satin-merah-ultah.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,26,5.00,'2026-11-20 01:24:21','2026-11-20 03:48:40',NULL),
(33,3,'Bouquet Uang 5rb an(Belum termasuk isi uang)','bouquet-uang-5rb-anbelum-termasuk-isi-uang','Buket uang model kipas ukuran besar dengan mawar putih dan balutan kertas krem champagne.','Bouquet Uang Kipas Krem Jumbo yang rapi, aman tanpa melubangi uang, dipadukan bunga mawar putih dan pita krem elegan. Nominal pecahan uang dapat disesuaikan sesuai permintaan.',235000,95000,20,'images/bouquets/money/money-kipas-krem-jumbo.jpg','[\"images\\/bouquets\\/money\\/money-kipas-krem-jumbo.jpg\"]',NULL,NULL,1,1,34,5.00,'2026-11-20 01:58:27','2026-11-20 02:46:53',NULL),
(34,3,'Bouquet Uang 50 Ribuan (Belum termasuk isi uang)','bouquet-uang-50-ribuan-belum-termasuk-isi-uang','Buket uang kipas bertingkat bernuansa biru lembut dengan bunga biru putih dan pita krem.','Bouquet Uang Kipas Biru bernuansa segar dan elegan, cocok untuk hadiah ulang tahun, wisuda, maupun kejutan orang tersayang. Harga jasa rangkai dapat disesuaikan jumlah lembar.',75000,80000,20,'images/bouquets/money/money-kipas-biru-50rb.jpg','[\"images\\/bouquets\\/money\\/money-kipas-biru-50rb.jpg\"]',NULL,NULL,1,1,29,4.98,'2026-11-20 01:58:27','2026-11-20 02:46:53',NULL),
(35,3,'Bouquet Uang Dolar(Belum termasuk isi uang)','bouquet-uang-dolarbelum-termasuk-isi-uang','Buket uang dolar model kipas ekstra besar dengan bunga putih dan wrapping hitam transparan.','Bouquet Uang Dolar Jumbo bergaya mewah dan megah, dipadukan rangkaian bunga putih dan pita krem satin untuk momen perayaan tak terlupakan.',385000,135000,20,'images/bouquets/money/money-dolar-jumbo-hitam.jpg','[\"images\\/bouquets\\/money\\/money-dolar-jumbo-hitam.jpg\"]',NULL,NULL,1,1,22,5.00,'2026-11-20 01:58:27','2026-11-20 03:00:45',NULL),
(36,3,'Bouquet Uang Satin(Belum termasuk uang)','bouquet-uang-satinbelum-termasuk-uang','Buket uang kelopak bundar mengelilingi mawar merah glitter dengan pita ucapan kustom.','Bouquet Uang Kelopak Mawar Merah glitter yang mewah, dilengkapi pita tulisan kustom (Happy Wedding / Happy Anniversary / Happy Birthday) dan tile glitter hitam.',245000,115000,20,'images/bouquets/money/money-kelopak-mawar-merah.jpg','[\"images\\/bouquets\\/money\\/money-kelopak-mawar-merah.jpg\"]',NULL,NULL,1,1,31,5.00,'2026-11-20 01:58:27','2026-11-20 03:00:56',NULL),
(37,3,'Bouquet Uang 10rb an(Belum termasuk isi uang)','bouquet-uang-10rb-anbelum-termasuk-isi-uang','Buket uang kipas bertingkat besar berpadu mawar biru putih dalam balutan kertas ungu lilac.','Bouquet Uang Kipas Ungu Jumbo dengan tatanan lembaran uang yang rapi bertingkat, dipercantik mawar biru dan putih serta pita lilac krem.',235000,100000,20,'images/bouquets/money/money-kipas-ungu-jumbo.jpg','[\"images\\/bouquets\\/money\\/money-kipas-ungu-jumbo.jpg\"]',NULL,NULL,0,1,25,4.95,'2026-11-20 01:58:27','2026-11-20 03:01:14',NULL),
(38,3,'Bouquet Uang Corong  20rb an (Belum termasuk isi uang)','bouquet-uang-corong-20rb-an-belum-termasuk-isi-uang','Buket uang lipat corong bernuansa hijau pastel segar dengan mawar putih.','Bouquet Uang Corong Hijau yang manis dan unik, cocok untuk pecahan Rp 20.000 maupun pecahan lainnya sesuai permintaan pelanggan.',85000,78000,20,'images/bouquets/money/money-corong-hijau-20rb.jpg','[\"images\\/bouquets\\/money\\/money-corong-hijau-20rb.jpg\"]',NULL,NULL,0,1,19,4.92,'2026-11-20 01:58:27','2026-11-20 03:01:15',NULL),
(39,3,'Bouquet Uang Corong 20rban (Belum termasuk isi uang)','bouquet-uang-corong-20rban-belum-termasuk-isi-uang','Buket uang lipat corong dipadukan baby breath putih dan mawar putih dalam wrapping putih hijau.','Bouquet Uang Corong Putih Hijau dengan tambahan aksen baby\'s breath putih yang lembut dan elegan untuk berbagai acara.',185000,84000,20,'images/bouquets/money/money-corong-putih-hijau.jpg','[\"images\\/bouquets\\/money\\/money-corong-putih-hijau.jpg\"]',NULL,NULL,1,1,21,4.95,'2026-11-20 01:58:27','2026-11-20 03:00:23',NULL),
(40,3,'Bouquet Satin 7tangkai (Belum termasuk uang)','bouquet-satin-7tangkai-belum-termasuk-uang','Buket uang kelopak mengelilingi mawar hitam elegan dengan tile glitter hitam.','Bouquet Uang Kelopak Mawar Hitam bergaya bold dan eksklusif, sangat cocok untuk hadiah ulang tahun, wisuda, maupun kejutan pasangan.',135000,100000,18,'images/bouquets/money/money-kelopak-mawar-hitam.jpg','[\"images\\/bouquets\\/money\\/money-kelopak-mawar-hitam.jpg\"]',NULL,NULL,1,1,26,4.96,'2026-11-20 01:58:27','2026-11-20 03:02:40',NULL),
(41,3,'Bouquet Satin Ungu(Belum termasuk uang)','bouquet-satin-ungubelum-termasuk-uang','Buket uang kelopak bundar bernuansa ungu-pink glitter dengan mawar lilac lembut.','Bouquet Uang Kelopak Ungu Pink yang cantik dan berkilau, memadukan mawar lilac dan tile glitter pink muda.',165000,95000,20,'images/bouquets/money/money-kelopak-ungu-pink.jpg','[\"images\\/bouquets\\/money\\/money-kelopak-ungu-pink.jpg\"]',NULL,NULL,0,1,20,4.94,'2026-11-20 01:58:27','2026-11-20 03:04:10',NULL),
(42,3,'Bouquet Satin 3tangkai (Belum termasuk uang)','bouquet-satin-3tangkai-belum-termasuk-uang','Buket uang kelopak dengan 3 mawar ungu glitter di tengah berbalut tile glitter hitam.','Bouquet Uang Kelopak Ungu Hitam yang anggun dan rapi, memadukan kilau mawar ungu glitter dengan wrapping hitam elegan.',135000,90000,20,'images/bouquets/money/money-kelopak-ungu-hitam.jpg','[\"images\\/bouquets\\/money\\/money-kelopak-ungu-hitam.jpg\"]',NULL,NULL,0,1,18,4.95,'2026-11-20 01:58:27','2026-11-20 03:06:58',NULL),
(43,1,'Bouquet Bunga Lily dan Mawar Merah','bouquet-bunga-lily-dan-mawar-merah','Perpaduan bunga lily merah, mawar merah putih, dan tile glitter merah elegan.','Bouquet Bunga Lily dan Mawar Merah yang berani dan anggun, dibungkus wrapping merah transparan dengan tile glitter serta pita satin merah.',95000,85000,20,'images/bouquets/bunga/bunga-lily-mawar-merah.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-mawar-merah.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',0,1,19,4.95,'2026-11-20 02:11:01','2026-11-21 00:54:17',NULL),
(44,1,'Bouquet Bunga Mawar Merah Bundar','bouquet-bunga-mawar-merah-bundar','Buket bundar mawar merah menyala dengan baby breath putih dan tile glitter hitam.','Bouquet Bunga Mawar Merah bergaya bundar mewah beraksen baby\'s breath putih serta wrapping hitam transparan berpadu tile glitter.',185000,100000,20,'images/bouquets/bunga/bunga-mawar-merah-bundar.jpg','[\"images\\/bouquets\\/bunga\\/bunga-mawar-merah-bundar.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,28,5.00,'2026-11-20 02:11:01','2026-11-20 03:48:40',NULL),
(45,1,'Bouquet Bunga Anggrek dan Lily','bouquet-bunga-anggrek-dan-lily','Buket jumbo eksklusif bunga anggrek pink menjuntai, lily pink, dan mawar krem putih.','Bouquet Bunga Anggrek dan Lily ukuran grand dengan rangkaian anggrek pink menjuntai, lily, mawar putih krem, dan aksen daun emas dalam balutan kertas putih krem elegan.',325000,140000,20,'images/bouquets/bunga/bunga-anggrek-lily.jpg','[\"images\\/bouquets\\/bunga\\/bunga-anggrek-lily.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,25,5.00,'2026-11-20 02:11:01','2026-11-21 01:01:10',NULL),
(47,2,'Bouquet SilverQueen dan Boneka Wisuda','bouquet-silverqueen-dan-boneka-wisuda','Buket wisuda berisi 5 batang SilverQueen, boneka beruang toga, dan bunga ungu-biru dalam wrapping lilac.','Bouquet wisuda bernuansa ungu lilac yang cantik dan lengkap! Berisi 5 batang cokelat SilverQueen, boneka beruang toga wisuda, rangkaian bunga ungu-putih-biru, dan pita satin ungu krem.',185000,105000,20,'images/bouquets/snack/snack-silverqueen-ungu-wisuda.jpg','[\"images\\/bouquets\\/snack\\/snack-silverqueen-ungu-wisuda.jpg\"]',NULL,NULL,1,1,30,5.00,'2026-11-20 03:48:40','2026-11-21 01:00:39',NULL),
(48,2,'Bouquet Kopi Kapal Api dan Rokok','bouquet-kopi-kapal-api-dan-rokok','Buket unik khusus pria berisi Kopi Kapal Api, Surya, dan bunga daisy putih dalam wrapping hitam pita merah.','Pilihan hadiah unik dan berkesan untuk ayah, suami, sahabat, maupun rekan kerja. Berisi rangkaian Kopi Kapal Api dan rokok Surya dengan aksen bunga daisy putih serta wrapping hitam transparan pita merah.',295000,95000,20,'images/bouquets/snack/snack-kopi-kapal-api.jpg','[\"images\\/bouquets\\/snack\\/snack-kopi-kapal-api.jpg\"]','[{\"name\":\"Small\",\"delta\":0,\"note\":\"Ringkas & elegan (\\u00b125 cm)\"},{\"name\":\"Medium\",\"delta\":45000,\"note\":\"Ukuran favorit paling ideal (\\u00b135 cm)\"},{\"name\":\"Large\",\"delta\":95000,\"note\":\"Megah & memukau (\\u00b148 cm)\"}]','[{\"name\":\"Cream Ivory\",\"hex\":\"#F3E5D0\"},{\"name\":\"Pure White\",\"hex\":\"#FFFFFF\"},{\"name\":\"Champagne Gold\",\"hex\":\"#D8BF9F\"},{\"name\":\"Warm Mocha\",\"hex\":\"#A78B71\"},{\"name\":\"Soft Sage\",\"hex\":\"#CBD5C0\"}]',1,1,26,4.95,'2026-11-20 03:48:40','2026-11-21 00:53:46',NULL),
(49,1,'Bouquet Lily','bouquet-lily','Buket bunga lily pink mekar penuh dalam balutan kain goni krem berpita satin pink krem.','Rangkaian bunga lily pink penuh bergaya rustic elegan dalam balutan kain goni krem lembut dan pita satin pink krem.',285000,100000,18,'images/bouquets/bunga/bunga-lily-goni-spesial.jpg','[\"images\\/bouquets\\/bunga\\/bunga-lily-goni-spesial.jpg\"]',NULL,NULL,0,1,20,4.95,'2026-11-20 03:48:40','2026-11-21 01:00:24',NULL),
(60,5,'Seserahan Tema Pink Ungu','seserahan-tema-pink-ungu','Rangkaian box hantaran & seserahan pernikahan bernuansa bunga pink ungu elegan.','Jasa hias box hantaran & seserahan pernikahan bernuansa pink ungu yang rapi dan mewah. Jumlah box, isi seserahan, dan warna bunga dapat disesuaikan permintaan melalui WhatsApp.',0,0,99,'images/bouquets/seserahan/seserahan-tema-pink-ungu.jpg','[\"images\\/bouquets\\/seserahan\\/seserahan-tema-pink-ungu.jpg\"]',NULL,NULL,0,1,15,5.00,'2026-11-20 21:56:08','2026-11-20 21:56:08',NULL),
(61,5,'Seserahan Tema Biru Pastel','seserahan-tema-biru-pastel','Rangkaian box hantaran & seserahan pernikahan bernuansa bunga biru pastel lembut.','Jasa hias box hantaran & seserahan pernikahan bernuansa biru pastel dan putih yang anggun. Jumlah tray dan konsep bunga dapat dikustomisasi via WhatsApp.',0,0,99,'images/bouquets/seserahan/seserahan-tema-biru-pastel.jpg','[\"images\\/bouquets\\/seserahan\\/seserahan-tema-biru-pastel.jpg\"]',NULL,NULL,0,1,15,5.00,'2026-11-20 21:56:08','2026-11-20 21:56:08',NULL),
(62,5,'Seserahan Tema Merah Maroon','seserahan-tema-merah-maroon','Rangkaian box hantaran & seserahan pernikahan bernuansa bunga merah maroon mewah.','Jasa hias box seserahan dan paket hantaran pernikahan bernuansa merah maroon yang elegan. Bisa dipesan lengkap dengan frame mahar sesuai kebutuhan.',0,0,99,'images/bouquets/seserahan/seserahan-tema-merah-maroon.jpg','[\"images\\/bouquets\\/seserahan\\/seserahan-tema-merah-maroon.jpg\"]',NULL,NULL,0,1,15,5.00,'2026-11-20 21:56:08','2026-11-20 21:56:08',NULL),
(63,4,'Mahar Akrilik','mahar-akrilik','Mahar pernikahan box akrilik bening tema biru elegan dengan hiasan bunga dan kaligrafi.','Mahar pernikahan eksklusif dalam box akrilik bening tema biru dengan rangkaian bunga artificial premium, nama pasangan, tanggal pernikahan, dan kutipan ayat. Bisa custom nama, tanggal, dan nominal mahar.',585000,350000,10,'images/bouquets/mahar/mahar-akrilik-biru.jpg','[]',NULL,NULL,1,1,12,5.00,'2026-11-21 06:24:17','2026-11-21 00:59:36',NULL),
(64,4,'Mahar Frame Merah','mahar-frame-merah','Mahar pernikahan bingkai putih tema bunga merah maroon yang elegan dan mewah.','Mahar pernikahan dengan bingkai putih berhias rangkaian bunga merah maroon yang romantis, lengkap dengan nama pasangan, tanggal pernikahan, dan susunan uang/koin mahar. Bisa custom nama dan tanggal.',285000,170000,10,'images/bouquets/mahar/mahar-frame-merah.jpg',NULL,NULL,NULL,1,1,10,5.00,'2026-11-21 06:24:17','2026-11-21 06:24:17',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(50) NOT NULL DEFAULT 'store',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_index` (`group`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'store_name','Devina_Handmadeflowers','store','2026-11-19 21:48:13','2026-11-19 23:13:02'),
(2,'store_tagline','Butik Bouquet Elegan & Kustomisasi Kartu Ucapan','store','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(3,'store_address','Jln D.I Panjaitan, Desa Babakan Losari Lot, Kec. Pabedilan, Kab. Cirebon','store','2026-11-19 21:48:13','2026-11-19 23:53:38'),
(4,'store_hours','Setiap Hari, 08.00 – 22.00 WIB','store','2026-11-19 21:48:13','2026-11-19 23:53:40'),
(5,'store_email','hello@devinahandmadeflowers.id','store','2026-11-19 21:48:13','2026-11-19 23:14:26'),
(6,'store_bank_info','BCA 5210-8899-12 a.n. Devina_Handmadeflowers | Mandiri 124-000-778891-0','store','2026-11-19 21:48:13','2026-11-19 23:14:26'),
(7,'shipping_kurir_toko','20000','shipping','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(8,'shipping_ekspedisi','30000','shipping','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(9,'wa_provider','simulation','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(10,'wa_endpoint_url','https://api.fonnte.com/send','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(11,'wa_api_key','','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(12,'wa_api_token','','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(13,'wa_store_phone','6281224249843','whatsapp','2026-11-19 21:48:13','2026-11-19 23:53:40'),
(14,'wa_template_checkout','Halo *{nama_pelanggan}*,\nTerima kasih telah memesan di *{nama_toko}*.\n\n*Rincian Tagihan Pesanan*\nKode Pesanan: *{kode_pesanan}*\nTanggal: {tanggal}\n\n{daftar_item}\n\nSubtotal: {subtotal}\nBiaya Kirim ({metode_pengiriman}): {ongkir}\n*Total Pembayaran: {total}*\nMetode Pembayaran: {metode_pembayaran}\nAlamat: {alamat}\n\nStatus saat ini: *{status}*\nSilakan lakukan pembayaran sesuai metode pilihan Anda dan balas pesan ini jika ada permintaan tambahan.','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(15,'wa_template_arranging','Halo *{nama_pelanggan}*,\nKabar baik! Pesanan bouquet Anda *{kode_pesanan}* telah kami konfirmasi dan kini *Sedang Dirangkai* oleh tim florist *{nama_toko}*.{catatan_admin}\n\nKami akan segera mengabarkan kembali saat bouquet siap dikirim.','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(16,'wa_template_delivering','Halo *{nama_pelanggan}*,\nBouquet cantik Anda pada pesanan *{kode_pesanan}* sudah selesai dirangkai dan kini *Dalam Pengiriman* menuju:\n{alamat}\n\nMetode: {metode_pengiriman}{catatan_admin}\nMohon pastikan nomor penerima aktif ya.','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(17,'wa_template_completed','Halo *{nama_pelanggan}*,\nPesanan *{kode_pesanan}* telah berstatus *Selesai*. Terima kasih telah mempercayakan momen spesial Anda kepada *{nama_toko}*!{catatan_admin}\n\nJangan lupa tinggalkan ulasan di halaman akun Anda.','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(18,'wa_template_cancelled','Halo *{nama_pelanggan}*,\nPesanan *{kode_pesanan}* di *{nama_toko}* telah *Dibatalkan*.{catatan_admin}\n\nJika ini di luar dugaan atau Anda ingin memesan ulang, silakan balas pesan WhatsApp ini.','whatsapp','2026-11-19 21:48:13','2026-11-19 21:48:13'),
(19,'store_maps_url','https://maps.app.goo.gl/XEetHd4w4oLbb6eh7?g_st=a','store','2026-11-19 23:53:40','2026-11-19 23:53:40'),
(20,'store_instagram_url','https://www.instagram.com/devina_handmadeflowers?avpt=MTE2YmdhY3pqengwbw==','store','2026-11-19 23:53:40','2026-11-19 23:53:40'),
(21,'store_facebook_name','Dede Epiiyana III','store','2026-11-19 23:53:40','2026-11-19 23:53:40');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `district` varchar(120) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `address_note` varchar(255) DEFAULT NULL,
  `role` enum('customer','admin','owner') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Dede Epiiyana (Pengelola)','owner@devinahandmadeflowers.id','081224249843','Jln D.I Panjaitan, Desa Babakan Losari Lot','Pabedilan','Kab. Cirebon',NULL,'owner',1,NULL,'$2y$10$fWC.VYios3pr/ncTjrhIrOdWPZJduwTTaykMGyWdZh4UQo3mXV4W.',NULL,'2026-11-19 21:48:13','2026-11-20 03:48:40'),
(2,'Admin CS Devina_Handmadeflowers','admin@devinahandmadeflowers.id','081224249843','Jln D.I Panjaitan, Desa Babakan Losari Lot','Pabedilan','Kab. Cirebon',NULL,'admin',1,NULL,'$2y$10$04ElZhjY1R6WfCyYRO83E.rIAykG5QGdkE8c5GRuHSpV400MFU0py',NULL,'2026-11-19 21:48:13','2026-11-20 03:48:40'),
(3,'Aulia Rahmawati','customer@devinahandmadeflowers.id','085611223344','Jl. Merdeka Blok B2 No. 14','Pabedilan','Kab. Cirebon','Rumah pagar krem samping taman','customer',1,NULL,'$2y$10$WAy20MlREO0dDkAVPGjbb.jsF.3YJwBcfQ331b7QKL9NYHWelg4Le',NULL,'2026-11-19 21:48:13','2026-11-20 03:48:40'),
(4,'Dimas Pratama','dimas.pratama@example.com','081344556677','Apartemen Senopati Suite Tower A Lt. 12','Kebayoran Baru','Jakarta Selatan','Titip di resepsionis lobi utama','customer',1,NULL,'$2y$10$BeY..Eb2YGUWDf7GRpTyTe7r9Ugj9sJfFoEd5BbR5LL5QBcgj7kL6',NULL,'2026-11-19 21:48:13','2026-11-20 03:48:40'),
(5,'Siti Amalia Putri','siti.amalia@example.com','087788990011','Jl. Tebet Barat Dalam IV No. 21','Tebet','Jakarta Selatan','Dekat kedai kopi sudut jalan','customer',1,NULL,'$2y$10$QzTPdK5PLyGbujPgkLczLuy69VkcPS7DpS90KJf.GqzoR2YDA6ED6',NULL,'2026-11-19 21:48:13','2026-11-20 03:48:40'),
(8,'afni','nurafniwulandari379@gmail.com','089660831467','-',NULL,NULL,NULL,'customer',1,NULL,'$2y$10$vSzxUEFoAgD5o/xuZmFS3OlI60Lf4zj.rhjB5cX0KK.k.mmbLnsrm',NULL,'2026-11-21 01:02:48','2026-11-21 01:02:48');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `whatsapp_logs`
--

DROP TABLE IF EXISTS `whatsapp_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `whatsapp_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `event_type` varchar(40) NOT NULL DEFAULT 'checkout',
  `message` text NOT NULL,
  `provider` varchar(40) NOT NULL DEFAULT 'simulation',
  `status` enum('sent','simulated','failed') NOT NULL DEFAULT 'simulated',
  `response_body` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `whatsapp_logs_order_id_foreign` (`order_id`),
  KEY `whatsapp_logs_status_index` (`status`),
  CONSTRAINT `whatsapp_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `whatsapp_logs`
--

LOCK TABLES `whatsapp_logs` WRITE;
/*!40000 ALTER TABLE `whatsapp_logs` DISABLE KEYS */;
INSERT INTO `whatsapp_logs` VALUES
(1,1,'6285611223344','checkout','Halo Aulia Rahmawati, tagihan pesanan ATF-20260715-0001 sebesar Rp 310.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-07-14 17:00:00','2026-07-14 17:00:00'),
(2,2,'6281344556677','checkout','Halo Dimas Pratama, tagihan pesanan ATF-20260822-0002 sebesar Rp 450.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-08-20 17:00:00','2026-08-20 17:00:00'),
(3,3,'6287788990011','checkout','Halo Siti Amalia Putri, tagihan pesanan ATF-20260918-0003 sebesar Rp 500.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-09-17 17:00:00','2026-09-17 17:00:00'),
(4,4,'6285611223344','checkout','Halo Aulia Rahmawati, tagihan pesanan ATF-20261012-0004 sebesar Rp 340.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-10-11 17:00:00','2026-10-11 17:00:00'),
(5,5,'6281344556677','checkout','Halo Dimas Pratama, tagihan pesanan ATF-20261105-0005 sebesar Rp 405.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-11-07 21:48:39','2026-11-07 21:48:39'),
(6,6,'6287788990011','checkout','Halo Siti Amalia Putri, tagihan pesanan ATF-20261116-0006 sebesar Rp 350.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-11-16 21:48:39','2026-11-16 21:48:39'),
(7,7,'6285611223344','checkout','Halo Aulia Rahmawati, tagihan pesanan ATF-20261119-0007 sebesar Rp 360.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-11-18 21:48:39','2026-11-18 21:48:39'),
(8,8,'6281344556677','checkout','Halo Dimas Pratama, tagihan pesanan ATF-20261120-0008 sebesar Rp 280.000 telah tercatat di Atelier Fleur.','simulation','simulated','{\"ok\":true,\"mode\":\"simulation\"}','2026-11-19 19:48:39','2026-11-19 19:48:39');
/*!40000 ALTER TABLE `whatsapp_logs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 12:21:26
