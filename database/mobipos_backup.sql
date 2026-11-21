-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: mobipos
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `addons`
--

DROP TABLE IF EXISTS `addons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `addons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `cat_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addons_user_id_foreign` (`user_id`),
  KEY `addons_cat_id_foreign` (`cat_id`),
  CONSTRAINT `addons_cat_id_foreign` FOREIGN KEY (`cat_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `addons_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addons`
--

LOCK TABLES `addons` WRITE;
/*!40000 ALTER TABLE `addons` DISABLE KEYS */;
INSERT INTO `addons` VALUES (1,5,NULL,'chees','2026-09-05 12:01:39','2026-09-05 12:01:39'),(2,5,NULL,'Extra chicken','2026-09-05 12:01:54','2026-09-05 12:01:54');
/*!40000 ALTER TABLE `addons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-amirsgd981@gmail.com|127.0.0.1','i:1;',1782596381),('laravel-cache-amirsgd981@gmail.com|127.0.0.1:timer','i:1782596381;',1782596381),('laravel-cache-seller@mailinator.com747270483838|127.0.0.1','i:1;',1787503063),('laravel-cache-seller@mailinator.com747270483838|127.0.0.1:timer','i:1787503063;',1787503063),('laravel-cache-seller@mailinator.com8964002993468|127.0.0.1','i:1;',1787414801),('laravel-cache-seller@mailinator.com8964002993468|127.0.0.1:timer','i:1787414801;',1787414801),('laravel-cache-test.seller@gmail.com|127.0.0.1','i:1;',1791619236),('laravel-cache-test.seller@gmail.com|127.0.0.1:timer','i:1791619236;',1791619236),('laravel-cache-testing@testing.com|127.0.0.1','i:1;',1791619254),('laravel-cache-testing@testing.com|127.0.0.1:timer','i:1791619254;',1791619254),('laravel-cache-uzairmirza2121@gmail.com|127.0.0.1','i:1;',1795284998),('laravel-cache-uzairmirza2121@gmail.com|127.0.0.1:timer','i:1795284998;',1795284998),('laravel-cache-uzairmirza212111@gmail.com|127.0.0.1','i:1;',1785869269),('laravel-cache-uzairmirza212111@gmail.com|127.0.0.1:timer','i:1785869269;',1785869269);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `desc` varchar(255) DEFAULT NULL,
  `color` varchar(255) NOT NULL DEFAULT '#3b82f6',
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_user_id_foreign` (`user_id`),
  CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Smartphones','New and used mobile phones','#ef4444',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(2,'Tablets','iPads and Android tablets','#f59e0b',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(3,'Laptops','MacBooks and Windows PCs','#10b981',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(4,'Accessories','Chargers, cases, cables','#6366f1',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(5,'Smartwatches','Apple Watch, Galaxy Watch','#ec4899',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(6,'Repair Services','Screen replacement, battery, etc.','#8b5cf6',2,'2026-06-18 07:12:13','2026-06-18 07:17:38'),(7,'cable',NULL,'#6485b9',3,'2026-08-07 07:11:20','2026-08-07 07:11:20'),(8,'Pizza',NULL,'#3b82f6',5,'2026-09-05 12:09:57','2026-09-05 12:09:57'),(9,'Karahi',NULL,'#3b82f6',5,'2026-09-05 12:51:20','2026-09-05 12:51:20'),(10,'Fries',NULL,'#3b82f6',5,'2026-09-05 14:24:23','2026-09-05 14:24:23');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_ledgers`
--

DROP TABLE IF EXISTS `customer_ledgers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_ledgers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `date` datetime NOT NULL,
  `type` varchar(255) NOT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `debit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_ledgers_customer_id_foreign` (`customer_id`),
  KEY `customer_ledgers_user_id_foreign` (`user_id`),
  CONSTRAINT `customer_ledgers_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `customer_ledgers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_ledgers`
--

LOCK TABLES `customer_ledgers` WRITE;
/*!40000 ALTER TABLE `customer_ledgers` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_ledgers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cnic_number` varchar(255) DEFAULT NULL,
  `cnic_front` varchar(255) DEFAULT NULL,
  `cnic_back` varchar(255) DEFAULT NULL,
  `agreements_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`agreements_images`)),
  PRIMARY KEY (`id`),
  KEY `customers_user_id_foreign` (`user_id`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,2,'uzair mirza11','03086452242','Razabad\r\n11','2026-06-19 01:45:04','2026-08-15 14:16:09','2232692000521','cnic/QBebfTdsMpUiYN0mJjODB29HUAsDjDa4E0103rYj.png',NULL,'[\"agreements\\/3NCx3jqdpJT0i6TbXS4vvJbjf6IKhTP3hpvsyhWK.png\",\"agreements\\/oy1M7vbUw1X8SqNKFwQjj5v74fHiFxGT9t7ff5Ta.png\",\"agreements\\/Wkdae7ORM8dNutnJYq2rA4ydtnD36aargcbdT6fg.png\",\"agreements\\/7aiHaNsYRFB1cHXRPlaU2d0AzpjBP21CPVhkf9kt.webp\",\"agreements\\/NcXywgT0VAZwjHdCWQQ5UDzTbRBiQiEe9vqr94QM.png\",\"agreements\\/T3mMtvZb93iaw3cKP1wUCmAK6NukuI352tqQasRR.png\",\"agreements\\/YZYzZKDij851GVF4YQPADzegrPqNdr3gnGfGUjz3.png\",\"agreements\\/gTNWmVFZ8G8fQs9bIO8bnQYU61dIWBCXhP41EMkl.png\",\"agreements\\/JMb4qVy1iAvi2zoh2d5Zo5PxoNxt5dAIBVB49YvX.png\",\"agreements\\/lzZqXFaFOM9oumfI8oUz0SUpc79xXPudOhuhbjmR.png\",\"agreements\\/2eIO20Tn02Pd22Pg5HN93uQJrUFMrDEw2fkQgigI.png\",\"agreements\\/ZhlHLIW4qeDaUDvRZ4OIMACOAEH3ldDNOrpC1Ywe.png\",\"agreements\\/0wuetJbUH3ID6U5O0Sc2CHUvMoLOMZkrM6t6Gxy2.webp\",\"agreements\\/mEhGGlLojP7FrsWc5IwdKIdyfAowq74PQShpXrMt.webp\",\"agreements\\/xTnR7XJ8M8UKZaXsdFAdBQ3bdqtSqAcsUfsjRovV.webp\"]'),(2,2,'Uzair Anwar22','03086452242','Razabad\r\n11','2026-06-19 02:37:26','2026-08-15 14:16:02','2232692000521',NULL,NULL,'[]'),(3,3,'Xerxes Franks','3718641348','Dolorum dignissimos','2026-08-07 07:11:28','2026-08-07 07:11:28',NULL,NULL,NULL,NULL),(4,2,'uzair mirza33','03086452242','Razabad\r\n11','2026-08-12 13:44:37','2026-08-15 14:16:15','2232692000521',NULL,NULL,'[\"agreements\\/pqXxt4ablDMssRxNVwfyfKvmBcZXwzLXZTezUeUa.webp\",\"agreements\\/O0ZO6AXlJkgsEUNdqmUPZaq6UV6ck0MM0AFU9DMx.png\"]'),(5,2,'uzair mirzadd','03086452242','Razabad\r\n11','2026-08-21 07:55:54','2026-08-21 07:55:54',NULL,NULL,NULL,'[]'),(6,2,'uzair mirza','03086452242','Razabad\r\n11','2026-08-21 20:50:11','2026-08-21 20:50:11',NULL,NULL,NULL,'[\"agreements\\/btxLyLxaYoewZhrpQfTD1Lsi5QEylcqvb7EXWW4f.webp\",\"agreements\\/1ijJzF1Y7sunonpT9APGm90bf6VYVDTkux14NQlg.webp\",\"agreements\\/h44lYASrZQfTCeVU7idOk32XXLYj3SSG6IABKAhs.webp\",\"agreements\\/C5gF2sAYrtBasFKwC32QSV1rNmwyDFNQUDMHIiXc.webp\",\"agreements\\/8tumk3ye35liqY4xUANITHIyZX2C4QTAIXRVtLgp.webp\",\"agreements\\/Nnz7Hml1eFRZlZbjvDJWQ84gXmH84YPjtOpo7EHn.webp\",\"agreements\\/WAW4goToTePJ55qV6UKtM5wKV9XP7l4rP05zYf0I.webp\",\"agreements\\/8PcR5qpUbboB2CGjeg6j94FiCReh3mErL0p3NYWi.webp\",\"agreements\\/b6b7crCfLFGI1b2Vl7CdEIZdJbgu11J25SBmwXGT.webp\",\"agreements\\/wXV7y7JDz2ZsWvIoQqybyuUuSgI68uabU0FjAhc4.webp\",\"agreements\\/mtQDwQLfvIEuB3ZehkWlVEGQma8suHp4yAcKzCfs.webp\",\"agreements\\/zXzMVOTGByH2qLnvsxx80lO619nNOLxLFlMxxcNo.jpg\",\"agreements\\/tzi0hk4OAMq7VR4pRCVOZDzmPuYdDBVt92pgHbgE.webp\",\"agreements\\/0o4uPLdDqc0zdvPU1pzJRSpMhel6lyaB7F3BBhga.webp\",\"agreements\\/4tdPc0XW8DGWqnjLSoEzfeqjBRgjmBuitg7Cxbhm.webp\",\"agreements\\/91C1EaeE8X4gbq2EPMBWBjis6ddI3K7z5pmsGnin.webp\"]'),(7,2,'121212','3718641348','Dolorum dignissimos','2026-08-21 20:54:42','2026-09-01 09:14:50','2232692000521','cnic/0QvyGAyKIOUQ0TqnkGWhvrnkU6LA8C02M1Es5Bga.png','cnic/wJOq2C2c8dmL4EcJxvOhFPvi47eFMJ9jD2Ie6625.png','[\"agreements\\/Asbud6S7BVhuzt70Xe6dVV4OnwsALFP2uI8NPI0B.webp\",\"agreements\\/LJJEcd9TqCOMCTB2PcZa2B9GWkp0cpXVIYbYHw3Y.webp\",\"agreements\\/oG6Du2mwqBpB7fZnuMIYzc4uGeDmDqqSf9P0OiNO.webp\",\"agreements\\/50EK4CkcIJ5p1r9aGl2hd7Br9zJanpHVAnFazMF3.webp\"]'),(8,2,'11111','11111',NULL,'2026-08-21 21:28:17','2026-08-21 21:28:17',NULL,NULL,NULL,'[]'),(9,5,'Ali imran','030373827',NULL,'2026-09-12 14:32:16','2026-09-12 14:32:16',NULL,NULL,NULL,'[]');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_user_id_foreign` (`user_id`),
  CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `installment_payments`
--

DROP TABLE IF EXISTS `installment_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `installment_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `installment_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `installment_payments_installment_id_foreign` (`installment_id`),
  CONSTRAINT `installment_payments_installment_id_foreign` FOREIGN KEY (`installment_id`) REFERENCES `installments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installment_payments`
--

LOCK TABLES `installment_payments` WRITE;
/*!40000 ALTER TABLE `installment_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `installment_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installments`
--

DROP TABLE IF EXISTS `installments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `installments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `actual_price` decimal(10,2) DEFAULT 0.00,
  `interest_percentage` decimal(8,2) DEFAULT 0.00,
  `down_payment` decimal(10,2) NOT NULL DEFAULT 0.00,
  `agreed_monthly_amount` decimal(10,2) NOT NULL,
  `payment_day` int(11) NOT NULL DEFAULT 10,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `installments_order_id_foreign` (`order_id`),
  KEY `installments_customer_id_foreign` (`customer_id`),
  CONSTRAINT `installments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `installments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installments`
--

LOCK TABLES `installments` WRITE;
/*!40000 ALTER TABLE `installments` DISABLE KEYS */;
/*!40000 ALTER TABLE `installments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_settings`
--

DROP TABLE IF EXISTS `invoice_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `store_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_size` int(11) NOT NULL DEFAULT 120,
  `barcode_print` tinyint(1) NOT NULL DEFAULT 1,
  `header_text` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_settings_user_id_foreign` (`user_id`),
  CONSTRAINT `invoice_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_settings`
--

LOCK TABLES `invoice_settings` WRITE;
/*!40000 ALTER TABLE `invoice_settings` DISABLE KEYS */;
INSERT INTO `invoice_settings` VALUES (1,2,'Mirza SHop 22','/storage/logos/nbydkVi1IEUEk8Tz9BebuETfgG80LKzWLiOKmetb.png',61,1,'Hi customers 33','Razabad\r\n11 44','+923086452242','thanks for you shopping!\r\n0300006222','2026-08-06 21:14:32','2026-08-29 11:33:20'),(2,3,NULL,'/storage/logos/VwmxnfiYKvYpBlIYNXvZ00m0Oie0j80cDMKRsIp6.png',133,1,NULL,NULL,NULL,NULL,'2026-08-07 07:47:46','2026-08-07 08:18:34');
/*!40000 ALTER TABLE `invoice_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (5,'default','{\"uuid\":\"f2b9df63-c2b3-4abb-b8ac-3bcab92c25c6\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923718641348\\\";s:4:\\\"body\\\";s:206:\\\"Hello 121212, this is a gentle reminder that your installment plan for Order #127 has a pending balance.\\nRemaining Balance: PKR 3333.33\\nMonthly Installment: PKR 666.67\\nDue Date: 10 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741276,\"delay\":null}',0,NULL,1787741276,1787741276),(6,'default','{\"uuid\":\"ec5b962e-937c-4a65-adad-54e77635680a\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741276,\"delay\":null}',0,NULL,1787741276,1787741276),(7,'default','{\"uuid\":\"13dff6f0-8e1c-417f-b848-c7c6859a88c8\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923718641348\\\";s:4:\\\"body\\\";s:206:\\\"Hello 121212, this is a gentle reminder that your installment plan for Order #127 has a pending balance.\\nRemaining Balance: PKR 3333.33\\nMonthly Installment: PKR 666.67\\nDue Date: 10 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741330,\"delay\":null}',0,NULL,1787741330,1787741330),(8,'default','{\"uuid\":\"e7950434-2460-45aa-a334-f375b277d0c4\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741330,\"delay\":null}',0,NULL,1787741330,1787741330),(9,'default','{\"uuid\":\"e066d440-410a-42c4-9b73-956ed7e0ffbe\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923718641348\\\";s:4:\\\"body\\\";s:206:\\\"Hello 121212, this is a gentle reminder that your installment plan for Order #127 has a pending balance.\\nRemaining Balance: PKR 3333.33\\nMonthly Installment: PKR 666.67\\nDue Date: 10 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741798,\"delay\":null}',0,NULL,1787741798,1787741798),(10,'default','{\"uuid\":\"f0ca94c6-2ffe-4750-82cc-24f539f42cca\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741798,\"delay\":null}',0,NULL,1787741798,1787741798),(11,'default','{\"uuid\":\"a2855b13-c9de-41df-b28e-ae0533c7c358\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923718641348\\\";s:4:\\\"body\\\";s:206:\\\"Hello 121212, this is a gentle reminder that your installment plan for Order #127 has a pending balance.\\nRemaining Balance: PKR 3333.33\\nMonthly Installment: PKR 666.67\\nDue Date: 10 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741881,\"delay\":null}',0,NULL,1787741881,1787741881),(12,'default','{\"uuid\":\"70235aca-49b6-4bfe-a076-85abb21caa09\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741881,\"delay\":null}',0,NULL,1787741881,1787741881),(13,'default','{\"uuid\":\"ef818035-d543-4e1f-ab45-61d30789c4ae\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787741955,\"delay\":null}',0,NULL,1787741955,1787741955),(14,'default','{\"uuid\":\"b3739e37-ca7a-4124-90b8-ad6f829ae5e3\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787742073,\"delay\":null}',0,NULL,1787742073,1787742073),(15,'default','{\"uuid\":\"77d15448-156f-4bd7-b78b-b3cf70237d3c\",\"displayName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"App\\\\Jobs\\\\SendWhatsAppMessage\",\"command\":\"O:28:\\\"App\\\\Jobs\\\\SendWhatsAppMessage\\\":3:{s:3:\\\"url\\\";s:53:\\\"https:\\/\\/api.ultramsg.com\\/instance188807\\/messages\\/chat\\\";s:6:\\\"params\\\";a:3:{s:5:\\\"token\\\";s:16:\\\"7y248gsx76mvjf09\\\";s:2:\\\"to\\\";s:13:\\\"+923086452242\\\";s:4:\\\"body\\\";s:213:\\\"Hello Uzair Anwar22, this is a gentle reminder that your installment plan for Order #152 has a pending balance.\\nRemaining Balance: PKR 5545.83\\nMonthly Installment: PKR 504.17\\nDue Date: 26 of every month\\nThank you!\\\";}s:6:\\\"userId\\\";i:2;}\",\"batchId\":null},\"createdAt\":1787742159,\"delay\":null}',0,NULL,1787742159,1787742159);
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_17_181213_add_type_to_users_table',1),(5,'2026_06_17_190539_create_customers_table',2),(6,'2026_06_17_190539_create_suppliers_table',2),(7,'2026_06_17_190540_create_products_table',2),(8,'2026_06_17_190540_create_sales_table',2),(9,'2026_06_17_191036_add_user_id_to_inventory_tables',3),(10,'2026_06_18_115914_create_categories_table',4),(11,'2026_06_18_115922_add_category_id_to_products_table',4),(12,'2026_06_18_122810_remove_supplier_and_update_customers',5),(13,'2026_06_19_065825_add_image_to_products_table',6),(14,'2026_06_19_075129_add_buyer_id_to_products_table',7),(15,'2026_06_19_121441_create_orders_table',8),(16,'2026_06_19_121822_create_order_items_table',8),(17,'2026_06_19_151121_add_stock_to_products_table',9),(18,'2026_06_19_163056_add_paid_and_due_to_orders_table',10),(19,'2026_08_06_143355_create_expenses_table',11),(20,'2026_08_06_145458_create_purchase_orders_table',12),(21,'2026_08_06_145459_create_purchase_order_items_table',12),(22,'2026_08_06_202002_add_user_id_to_remaining_tables',13),(23,'2026_08_07_014803_create_store_settings_table',14),(24,'2026_08_07_021046_create_invoice_settings_table',15),(25,'2026_08_07_123906_add_logo_to_invoice_settings_table',16),(26,'2026_08_07_131142_add_logo_size_to_invoice_settings_table',17),(27,'2026_08_07_154236_create_privileges_table',18),(28,'2026_08_07_154321_create_user_privileges_table',18),(29,'2026_08_07_160052_create_staff_table',19),(30,'2026_08_07_163806_add_is_online_to_staff_table',20),(31,'2026_08_11_121541_add_code_and_barcode_to_products_table',21),(32,'2026_08_11_124524_create_customer_ledgers_table',22),(33,'2026_08_11_153118_change_date_to_datetime_in_customer_ledgers',23),(34,'2026_08_12_002706_add_status_and_otp_to_users_table',24),(35,'2026_08_12_184141_add_agreements_images_to_customers_table',25),(36,'2026_08_12_185520_add_payment_proof_to_customer_ledgers_table',26),(37,'2026_08_13_151311_create_installments_table',27),(38,'2026_08_13_151333_add_is_installment_to_orders_table',27),(39,'2026_08_13_154744_create_installment_payments_table',28),(40,'2026_08_13_162234_add_payment_day_to_installments_table',29),(41,'2026_08_13_171618_create_product_stock_units_table',30),(42,'2026_08_13_173107_add_imeis_to_order_items_table',31),(43,'2026_08_13_194027_remove_imei_serial_from_products_table',32),(44,'2026_08_21_002234_add_interest_percentage_and_actual_price_to_installments_table',33),(45,'2026_08_22_230846_add_user_id_to_installments_table',34),(46,'2026_08_23_122034_add_module_support_to_store_and_products',35),(47,'2026_08_23_131654_change_barcode_code_unique_constraint_in_products',36),(48,'2026_08_23_135026_add_customer_name_to_orders_table',37),(49,'2026_08_26_145025_add_ultramsg_fields_to_store_settings_table',38),(50,'2026_08_26_150644_add_ultramsg_api_url_to_store_settings_table',39),(51,'2026_08_26_151357_add_ultramsg_billing_fields_to_store_settings_table',40),(52,'2026_08_26_151627_add_whatsapp_config_to_store_settings_table',41),(53,'2026_08_30_154448_add_barcode_print_to_invoice_settings_table',42),(54,'2026_08_30_161420_add_discount_to_products_table',43),(55,'2026_08_31_171123_make_type_nullable_in_products_table',44),(56,'2026_09_03_112628_add_is_pta_to_product_stock_units_table',45),(57,'2026_09_05_140915_modify_unit_and_decimal_qty_in_tables',46),(66,'2026_09_05_164229_add_meta_data_to_order_items_table',48),(67,'2026_09_05_164141_create_addons_table',49),(68,'2026_09_05_164141_create_variations_table',49),(69,'2026_09_05_182347_make_product_id_nullable_in_purchase_order_items_table',50),(70,'2026_09_05_164200_create_product_variations_table',51),(71,'2026_09_05_164228_create_product_addon_prices_table',52),(72,'2026_09_05_191534_add_cat_id_to_variations_and_addons_tables',53),(73,'2026_09_12_194005_add_order_type_to_orders_table',54),(74,'2026_09_20_000711_add_installment_calculation_method_to_orders_table',55),(75,'2026_10_13_170000_add_refund_support_to_order_items_and_installments',56);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `imeis` varchar(255) DEFAULT NULL COMMENT 'The specific IMEIs sold in this order item',
  `seller_id` bigint(20) unsigned DEFAULT NULL,
  `qty` decimal(10,3) NOT NULL DEFAULT 1.000,
  `buy_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sell_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_refunded` tinyint(1) NOT NULL DEFAULT 0,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `meta_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_data`)),
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_seller_id_foreign` (`seller_id`),
  KEY `order_items_user_id_foreign` (`user_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=304 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (228,167,26,NULL,NULL,1.000,400.00,600.00,0,NULL,'2026-08-31 08:55:33','2026-08-31 08:55:33',NULL,NULL),(229,168,26,NULL,NULL,1.000,400.00,500.00,0,NULL,'2026-08-31 08:56:02','2026-08-31 08:56:02',2,NULL),(230,169,26,NULL,NULL,3.000,400.00,500.00,0,NULL,'2026-08-31 08:58:57','2026-08-31 08:58:57',2,NULL),(231,170,26,NULL,NULL,1.000,400.00,300.00,0,NULL,'2026-08-31 08:59:36','2026-08-31 08:59:36',2,NULL),(233,172,20,NULL,NULL,1.000,80.00,130.00,0,NULL,'2026-09-01 09:12:29','2026-09-01 09:12:29',2,NULL),(236,171,19,NULL,NULL,1.000,800.00,1500.00,0,NULL,'2026-09-01 09:13:47','2026-09-01 09:13:47',NULL,NULL),(238,174,39,NULL,NULL,5.000,80.00,140.00,0,NULL,'2026-09-05 09:20:35','2026-09-05 09:20:35',5,NULL),(239,174,40,NULL,NULL,3.000,50.00,80.00,0,NULL,'2026-09-05 09:20:35','2026-09-05 09:20:35',5,NULL),(240,174,41,NULL,NULL,2.000,30.00,50.00,0,NULL,'2026-09-05 09:20:35','2026-09-05 09:20:35',5,NULL),(241,174,38,NULL,NULL,2.000,80.00,120.00,0,NULL,'2026-09-05 09:20:35','2026-09-05 09:20:35',5,NULL),(242,175,39,NULL,NULL,3.500,80.00,140.00,0,NULL,'2026-09-05 09:47:42','2026-09-05 09:47:42',5,NULL),(243,176,42,NULL,NULL,5.000,80.00,100.00,0,NULL,'2026-09-05 09:53:13','2026-09-05 09:53:13',5,NULL),(244,177,38,NULL,NULL,5.000,80.00,120.00,0,NULL,'2026-09-05 09:53:53','2026-09-05 09:53:53',5,NULL),(245,178,38,NULL,NULL,1.000,80.00,120.00,0,NULL,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,NULL),(246,178,39,NULL,NULL,1.000,80.00,140.00,0,NULL,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,NULL),(247,178,40,NULL,NULL,1.000,50.00,80.00,0,NULL,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,NULL),(248,178,41,NULL,NULL,1.000,30.00,50.00,0,NULL,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,NULL),(249,178,42,NULL,NULL,1.000,80.00,100.00,0,NULL,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,NULL),(254,181,44,NULL,NULL,1.000,0.00,3000.00,0,NULL,'2026-09-05 12:38:05','2026-09-05 12:38:05',5,NULL),(271,190,NULL,NULL,NULL,1.000,0.00,2400.00,0,NULL,'2026-09-05 13:06:37','2026-09-05 13:06:37',5,'{\"ff_var_name\":\"Full karahi\",\"ff_var_price\":2400}'),(272,190,NULL,NULL,NULL,1.000,0.00,1200.00,0,NULL,'2026-09-05 13:06:37','2026-09-05 13:06:37',5,'{\"ff_var_name\":\"half karahi\",\"ff_var_price\":1200}'),(275,191,NULL,NULL,NULL,1.000,0.00,500.00,0,NULL,'2026-09-05 13:10:22','2026-09-05 13:10:22',NULL,NULL),(276,192,47,NULL,NULL,6.000,0.00,280.00,0,NULL,'2026-09-05 13:11:24','2026-09-05 13:11:24',5,NULL),(277,193,20,NULL,NULL,1.000,80.00,130.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(278,193,28,NULL,NULL,1.000,450.00,530.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(279,193,29,NULL,NULL,1.000,650.00,800.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(280,193,30,NULL,NULL,1.000,800.00,900.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(281,193,37,NULL,NULL,1.000,50000.00,70000.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(282,193,26,NULL,NULL,1.000,400.00,500.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(283,193,24,'44',NULL,1.000,40000.00,49500.00,0,NULL,'2026-09-05 13:22:43','2026-09-05 13:22:43',2,NULL),(284,194,48,NULL,NULL,1.000,0.00,1200.00,0,NULL,'2026-09-05 14:34:04','2026-09-05 14:34:04',5,'{\"ff_var_name\":\"F plate\",\"ff_var_price\":1200}'),(285,194,48,NULL,NULL,1.000,0.00,2200.00,0,NULL,'2026-09-05 14:34:04','2026-09-05 14:34:04',5,'{\"ff_var_name\":\"Full karahi\",\"ff_var_price\":2200}'),(286,194,44,NULL,NULL,1.000,0.00,2200.00,0,NULL,'2026-09-05 14:34:04','2026-09-05 14:34:04',5,'{\"ff_var_name\":\"MD\",\"ff_var_price\":2000,\"ff_addons\":[{\"id\":\"2\",\"name\":\"Extra chicken\",\"price\":200}]}'),(287,195,49,NULL,NULL,2.000,0.00,300.00,0,NULL,'2026-09-05 15:46:30','2026-09-05 15:46:30',5,'{\"ff_var_name\":\"Full\",\"ff_var_price\":300}'),(288,195,49,NULL,NULL,1.000,0.00,150.00,0,NULL,'2026-09-05 15:46:30','2026-09-05 15:46:30',5,'{\"ff_var_name\":\"half\",\"ff_var_price\":150}'),(289,196,19,NULL,NULL,4.000,800.00,1500.00,0,NULL,'2026-09-11 13:13:43','2026-09-11 13:13:43',2,NULL),(290,197,44,NULL,NULL,1.000,0.00,2000.00,0,NULL,'2026-09-12 14:32:28','2026-09-12 14:32:28',5,'{\"ff_var_name\":\"MD\",\"ff_var_price\":2000}'),(291,197,44,NULL,NULL,1.000,0.00,3000.00,0,NULL,'2026-09-12 14:32:28','2026-09-12 14:32:28',5,'{\"ff_var_name\":\"LG\",\"ff_var_price\":3000}'),(294,200,50,'1111',NULL,1.000,30000.00,40000.00,0,NULL,'2026-10-13 11:31:01','2026-10-13 11:31:01',2,NULL),(296,202,50,'222222',NULL,1.000,30000.00,40000.00,1,'2026-10-13 12:22:07','2026-10-13 11:33:48','2026-10-13 12:22:07',2,NULL),(297,203,50,'1111',NULL,1.000,30000.00,40000.00,1,'2026-10-13 12:22:54','2026-10-13 12:22:34','2026-10-13 12:22:54',2,NULL),(298,204,50,'1111',NULL,1.000,30000.00,40000.00,1,'2026-10-13 12:24:40','2026-10-13 12:23:41','2026-10-13 12:24:40',2,NULL),(299,204,28,NULL,NULL,1.000,450.00,530.00,0,NULL,'2026-10-13 12:23:41','2026-10-13 12:23:41',2,NULL),(300,205,50,'222222',NULL,1.000,30000.00,40000.00,0,NULL,'2026-10-13 12:25:32','2026-10-13 12:48:15',2,NULL),(301,205,30,NULL,NULL,1.000,800.00,900.00,0,NULL,'2026-10-13 12:25:32','2026-10-13 12:25:32',2,NULL),(302,205,50,'1111',NULL,1.000,30000.00,40000.00,1,'2026-10-13 12:48:15','2026-10-13 12:48:15','2026-10-13 12:48:15',2,NULL),(303,206,24,'11010',NULL,1.000,40000.00,50000.00,0,NULL,'2026-10-28 05:25:46','2026-10-28 05:25:46',2,NULL);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `buyer_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `order_type` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Cash',
  `payment_status` varchar(255) NOT NULL DEFAULT 'paid',
  `is_installment` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `installment_calculation_method` varchar(255) NOT NULL DEFAULT 'method1',
  PRIMARY KEY (`id`),
  KEY `orders_buyer_id_foreign` (`buyer_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=207 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (167,NULL,NULL,600.00,0.00,0.00,600.00,1000.00,400.00,NULL,'cash','paid',0,'2026-08-31 08:54:26','2026-08-31 08:55:33',2,'method1'),(168,NULL,NULL,500.00,0.00,0.00,500.00,500.00,0.00,NULL,'Cash','paid',0,'2026-08-31 08:56:02','2026-08-31 08:56:02',2,'method1'),(169,NULL,NULL,1500.00,0.00,0.00,1500.00,1500.00,0.00,NULL,'cash','paid',0,'2026-08-31 08:58:57','2026-08-31 08:58:57',2,'method1'),(170,NULL,NULL,300.00,0.00,0.00,300.00,300.00,0.00,NULL,'Cash','paid',0,'2026-08-31 08:59:36','2026-08-31 08:59:36',2,'method1'),(171,NULL,NULL,1500.00,0.00,0.00,1500.00,1500.00,0.00,NULL,'cash','paid',0,'2026-09-01 09:08:06','2026-09-01 09:13:47',2,'method1'),(172,NULL,NULL,130.00,0.00,0.00,130.00,100.00,30.00,NULL,'cash','partial',0,'2026-09-01 09:12:29','2026-09-01 09:12:29',2,'method1'),(174,NULL,NULL,1280.00,0.00,0.00,1280.00,1300.00,20.00,NULL,'cash','paid',0,'2026-09-05 09:20:35','2026-09-05 09:20:35',5,'method1'),(175,NULL,NULL,490.00,0.00,0.00,490.00,490.00,0.00,NULL,'cash','paid',0,'2026-09-05 09:47:42','2026-09-05 09:47:42',5,'method1'),(176,NULL,NULL,500.00,0.00,0.00,500.00,500.00,0.00,NULL,'cash','paid',0,'2026-09-05 09:53:13','2026-09-05 09:53:13',5,'method1'),(177,NULL,NULL,600.00,0.00,0.00,600.00,600.00,0.00,NULL,'Cash','paid',0,'2026-09-05 09:53:53','2026-09-05 09:53:53',5,'method1'),(178,NULL,NULL,490.00,0.00,0.00,490.00,500.00,10.00,NULL,'Cash','paid',0,'2026-09-05 09:54:10','2026-09-05 09:54:10',5,'method1'),(181,NULL,NULL,3000.00,0.00,0.00,3000.00,3000.00,0.00,NULL,'cash','paid',0,'2026-09-05 12:38:05','2026-09-05 12:38:05',5,'method1'),(190,NULL,NULL,3600.00,0.00,0.00,3600.00,5000.00,1400.00,NULL,'cash','paid',0,'2026-09-05 13:06:36','2026-09-05 13:06:36',5,'method1'),(191,NULL,NULL,500.00,0.00,0.00,500.00,500.00,0.00,NULL,'Cash','paid',0,'2026-09-05 13:08:40','2026-09-05 13:10:22',5,'method1'),(192,NULL,NULL,1680.00,0.00,0.00,1680.00,1700.00,20.00,NULL,'cash','paid',0,'2026-09-05 13:11:24','2026-09-05 13:11:24',5,'method1'),(193,NULL,NULL,122360.00,0.00,0.00,122360.00,0.00,122360.00,NULL,'cash','unpaid',0,'2026-09-05 13:22:42','2026-09-05 13:22:42',2,'method1'),(194,NULL,NULL,5600.00,0.00,0.00,5600.00,6000.00,400.00,NULL,'cash','paid',0,'2026-09-05 14:34:04','2026-09-05 14:34:04',5,'method1'),(195,NULL,NULL,750.00,0.00,0.00,750.00,1000.00,250.00,NULL,'cash','paid',0,'2026-09-05 15:46:30','2026-09-05 15:46:30',5,'method1'),(196,NULL,NULL,6000.00,0.00,0.00,6000.00,0.00,6000.00,NULL,'cash','unpaid',0,'2026-09-11 13:13:43','2026-09-11 13:13:43',2,'method1'),(197,9,'Table 1',5000.00,0.00,0.00,5000.00,0.00,5000.00,NULL,'cash','unpaid',0,'2026-09-12 14:32:28','2026-09-12 14:32:28',5,'method1'),(200,NULL,NULL,40000.00,0.00,0.00,40000.00,40000.00,0.00,NULL,'cash','refunded',0,'2026-10-13 11:31:01','2026-10-13 11:32:07',2,'method1'),(202,7,NULL,0.00,0.00,0.00,0.00,0.00,0.00,NULL,'installment','refunded',1,'2026-10-13 11:33:48','2026-10-13 12:22:07',2,'method1'),(203,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,NULL,'Cash','refunded',0,'2026-10-13 12:22:34','2026-10-13 12:22:54',2,'method1'),(204,NULL,NULL,530.00,0.00,0.00,530.00,530.00,0.00,NULL,'cash','paid',0,'2026-10-13 12:23:41','2026-10-13 12:24:40',2,'method1'),(205,NULL,NULL,40900.00,0.00,0.00,40900.00,0.00,40900.00,NULL,'cash','unpaid',0,'2026-10-13 12:25:32','2026-10-13 12:48:15',2,'method1'),(206,7,NULL,50000.00,0.00,0.00,55000.00,4583.33,50416.67,NULL,'installment','partial',1,'2026-10-28 05:25:46','2026-10-28 05:25:46',2,'method1');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `privileges`
--

DROP TABLE IF EXISTS `privileges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `privileges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `route_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `privileges_route_name_unique` (`route_name`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `privileges`
--

LOCK TABLES `privileges` WRITE;
/*!40000 ALTER TABLE `privileges` DISABLE KEYS */;
INSERT INTO `privileges` VALUES (1,'Dashboard','shop.dashboard','2026-08-07 10:46:46','2026-08-07 10:46:46'),(2,'Reports','shop.reports.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(3,'POS / Billing','shop.pos.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(4,'Sales History','shop.sales.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(5,'Expenses','shop.expenses.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(6,'Mobiles & Products','shop.products.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(7,'Purchase Orders','shop.purchase_orders.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(8,'Print Settings','shop.settings.print','2026-08-07 10:46:46','2026-08-07 10:46:46'),(9,'Store Settings','shop.settings.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(10,'Customers','shop.customers.index','2026-08-07 10:46:46','2026-08-07 10:46:46'),(11,'Profile Settings','shop.profile','2026-08-07 10:46:46','2026-08-07 10:46:46');
/*!40000 ALTER TABLE `privileges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_addon_prices`
--

DROP TABLE IF EXISTS `product_addon_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_addon_prices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `addon_id` bigint(20) unsigned NOT NULL,
  `variation_id` bigint(20) unsigned NOT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_addon_prices_product_id_foreign` (`product_id`),
  KEY `product_addon_prices_addon_id_foreign` (`addon_id`),
  KEY `product_addon_prices_variation_id_foreign` (`variation_id`),
  CONSTRAINT `product_addon_prices_addon_id_foreign` FOREIGN KEY (`addon_id`) REFERENCES `addons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_addon_prices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_addon_prices_variation_id_foreign` FOREIGN KEY (`variation_id`) REFERENCES `product_variations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_addon_prices`
--

LOCK TABLES `product_addon_prices` WRITE;
/*!40000 ALTER TABLE `product_addon_prices` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_addon_prices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_stock_units`
--

DROP TABLE IF EXISTS `product_stock_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_stock_units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `imeis` varchar(255) DEFAULT NULL COMMENT 'Comma separated IMEIs for this specific unit (e.g. dual sim)',
  `is_pta` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('available','sold','returned') NOT NULL DEFAULT 'available',
  `order_item_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_stock_units_product_id_foreign` (`product_id`),
  KEY `product_stock_units_order_item_id_foreign` (`order_item_id`),
  CONSTRAINT `product_stock_units_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `product_stock_units_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_stock_units`
--

LOCK TABLES `product_stock_units` WRITE;
/*!40000 ALTER TABLE `product_stock_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_stock_units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variations`
--

DROP TABLE IF EXISTS `product_variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `variation_id` bigint(20) unsigned NOT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variations_product_id_foreign` (`product_id`),
  KEY `product_variations_variation_id_foreign` (`variation_id`),
  CONSTRAINT `product_variations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_variations_variation_id_foreign` FOREIGN KEY (`variation_id`) REFERENCES `variations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variations`
--

LOCK TABLES `product_variations` WRITE;
/*!40000 ALTER TABLE `product_variations` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `condition` enum('new','used','refurbished') NOT NULL DEFAULT 'new',
  `color` varchar(255) DEFAULT NULL,
  `storage` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `purchase_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('in_stock','sold','in_repair') NOT NULL DEFAULT 'in_stock',
  `meta_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_data`)),
  `stock` decimal(10,3) NOT NULL DEFAULT 1.000,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `buyer_id` bigint(20) unsigned DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `barcode` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_user_id_code_unique` (`user_id`,`code`),
  UNIQUE KEY `products_user_id_barcode_unique` (`user_id`,`barcode`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_buyer_id_foreign` (`buyer_id`),
  CONSTRAINT `products_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (18,2,'Type-C to Lightning Cable 1m','accessory','new','White',NULL,'products/vDazHhVLgFuFCcwNrDxLfSmfYEV0MPpDjjTJh9IA.jpg',150.00,200.00,0.00,'in_stock',NULL,60.000,'pcs',NULL,'2026-08-31 08:52:53',NULL,NULL,'2124gg','8964002993468'),(19,2,'Type-C to Type-C Cable 2m','accessory','new','Black',NULL,'products/qydMT0a7w3UghWWz6mLWaE10wSiXhmdyOY4oPBln.jpg',800.00,1500.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',6.000,'pcs',NULL,'2026-09-11 13:13:43',NULL,NULL,'1111','747270483838'),(20,2,'Tempered Glass Screen Protector','accessory','new',NULL,NULL,'products/q8SsOnblv4Sf9sZPuiOqDtUMECjzF2ygEV3GO790.jpg',80.00,130.00,0.00,'sold','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',0.000,'pcs',NULL,'2026-11-04 07:30:59',NULL,NULL,'1','410545378884'),(21,3,'Type-C to Lightning Cable 1m','accessory','new',NULL,NULL,NULL,80.00,100.00,0.00,'in_stock',NULL,52.000,'pcs','2026-08-07 07:11:34','2026-08-07 08:06:18',NULL,3,NULL,NULL),(22,2,'Valentine Harris','tablet','refurbished','Autem mollit impedit','Nihil inventore esse',NULL,500.00,1000.00,0.00,'in_stock',NULL,55.000,'pcs','2026-08-11 07:08:13','2026-08-24 12:17:38',2,1,'05','303632738358'),(24,2,'iPhone 13 Pro','mobile','new',NULL,NULL,'products/zSHZWHmojRsWhCc0qGeBrNHcgP98MLHFLu2XXIjT.jpg',40000.00,50000.00,500.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',8.000,'pcs','2026-08-13 13:36:57','2026-10-28 05:25:46',1,NULL,'0522','8964000835975'),(25,2,'Type-C to Lightning Cable 1m','accessory','used','Black',NULL,NULL,20.00,100.00,0.00,'in_stock',NULL,11.000,'pcs','2026-08-15 07:15:13','2026-08-22 18:06:39',4,NULL,'555','321654654987'),(26,2,'NIvia Extra bride','accessory','new','white',NULL,NULL,400.00,500.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',485.000,'pcs','2026-08-22 19:20:42','2026-09-22 09:33:24',NULL,NULL,'00','8999777004105'),(27,2,'Navia Cool kick','accessory','new','transparent blue',NULL,NULL,450.00,500.00,0.00,'sold',NULL,0.000,'pcs','2026-08-22 19:21:29','2026-08-22 19:25:05',NULL,NULL,NULL,'8999777016784'),(28,2,'Navia Deep darkwood','accessory','new',NULL,NULL,NULL,450.00,530.00,0.00,'in_stock',NULL,979.000,'pcs','2026-08-22 19:22:20','2026-10-13 12:23:41',NULL,NULL,NULL,'8999777010638'),(29,2,'vaslinae glutglow','accessory','new',NULL,NULL,NULL,650.00,800.00,0.00,'in_stock',NULL,996.000,'pcs','2026-08-22 19:23:20','2026-09-05 13:22:43',NULL,NULL,NULL,'8888086785934'),(30,2,'yardley londine gentelman','accessory','new',NULL,NULL,NULL,800.00,900.00,0.00,'in_stock',NULL,486.000,'pcs','2026-08-22 19:24:09','2026-10-13 12:25:32',NULL,NULL,NULL,'6297000669373'),(31,2,'Google Pixel 4xl','mobile','new',NULL,NULL,'products/8Trdq6BO2qqveldKPMl7JfdtIKrQfDOkH8wm6g2g.jpg',40000.00,50000.00,0.00,'in_stock',NULL,2.000,'pcs','2026-08-23 06:52:27','2026-08-23 06:55:21',1,NULL,'777','674084902590'),(32,4,'Dark wood','mobile','new',NULL,NULL,NULL,450.00,500.00,0.00,'in_stock','{\"brand\":\"Nivia Men\",\"size\":\"\",\"weight\":\"50ml\",\"expiry_date\":\"\"}',86.000,'pcs','2026-08-23 08:19:58','2026-08-23 09:04:12',NULL,NULL,NULL,'8999777010638'),(33,4,'Cool Kick','mobile','new',NULL,NULL,NULL,450.00,500.00,0.00,'in_stock','{\"brand\":\"Nivia Men\",\"size\":\"\",\"weight\":\"50ml\",\"expiry_date\":\"\"}',496.000,'pcs','2026-08-23 08:20:44','2026-08-23 08:53:29',NULL,NULL,NULL,'8999777016784'),(34,4,'urban','mobile','new',NULL,NULL,NULL,600.00,750.00,0.00,'in_stock','{\"brand\":\"yardley\",\"size\":\"\",\"weight\":\"50ml\",\"expiry_date\":\"\"}',228.000,'pcs','2026-08-23 08:21:27','2026-08-23 08:53:29',NULL,NULL,NULL,'6297000669373'),(35,4,'glutaflow','mobile','new',NULL,NULL,NULL,600.00,800.00,0.00,'in_stock','{\"brand\":\"Vaseline\",\"size\":\"\",\"weight\":\"50ml\",\"expiry_date\":\"\"}',197.000,'pcs','2026-08-23 08:22:13','2026-08-23 09:03:19',NULL,NULL,NULL,'8888086785934'),(36,4,'Extra Bright','mobile','new',NULL,NULL,NULL,600.00,750.00,0.00,'in_stock','{\"brand\":\"Nivia\",\"size\":\"\",\"weight\":\"50\",\"expiry_date\":\"\"}',89.000,'pcs','2026-08-23 08:22:56','2026-08-23 08:53:29',NULL,NULL,NULL,'8999777004163'),(37,2,'Valentine Harris11111','accessory','new',NULL,NULL,NULL,50000.00,70000.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',3.000,'pcs','2026-08-29 11:21:04','2026-09-05 13:22:43',NULL,NULL,NULL,'244820506534'),(38,5,'Bread Large',NULL,'new',NULL,NULL,NULL,80.00,120.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":[],\"addons\":[],\"prepare_type\":\"readymade\"}}',503.000,'pcs','2026-09-05 09:17:46','2026-09-05 13:16:11',NULL,NULL,NULL,'592616899351'),(39,5,'Fresh Milk',NULL,'new',NULL,NULL,NULL,80.00,140.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":[],\"addons\":[],\"prepare_type\":\"readymade\"}}',90.500,'liters','2026-09-05 09:19:09','2026-09-05 13:16:29',NULL,NULL,NULL,'245138454836'),(40,5,'Fresh Juice',NULL,'new',NULL,NULL,NULL,50.00,80.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',6.000,'liters','2026-09-05 09:19:34','2026-09-05 09:54:10',NULL,NULL,NULL,NULL),(41,5,'Donut',NULL,'new',NULL,NULL,NULL,30.00,50.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',47.000,'pcs','2026-09-05 09:19:54','2026-09-05 09:54:10',NULL,NULL,NULL,'114716339343'),(42,5,'Sugur',NULL,'new',NULL,NULL,NULL,80.00,100.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',44.000,'kg','2026-09-05 09:52:43','2026-09-05 09:54:10',NULL,NULL,NULL,'916915061527'),(43,5,'Mlai boti',NULL,'new',NULL,NULL,'products/k1yKz1kmtNuWP6iCyhKWud61R4RTJBZZN8NUHoP7.jpg',0.00,0.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":{\"1\":\"600\",\"2\":\"1200\",\"3\":\"1800\"},\"addons\":{\"1\":{\"1\":\"50\",\"2\":\"100\",\"3\":\"150\"},\"2\":{\"1\":\"100\",\"2\":\"200\",\"3\":\"300\"}}}}',1.000,'pcs','2026-09-05 12:11:28','2026-09-05 12:27:21',8,NULL,NULL,'999083518271'),(44,5,'Behari kabab',NULL,'new',NULL,NULL,'products/NNkhMTNw6STDz2YBzCCKsnj3bsCvrXGYgPA0g7KD.jpg',0.00,0.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":{\"1\":\"1000\",\"2\":\"2000\",\"3\":\"3000\",\"4\":\"4000\"},\"addons\":{\"2\":{\"1\":\"100\",\"2\":\"200\",\"3\":\"300\",\"4\":\"400\"}},\"prepare_type\":\"made_to_order\"}}',50.000,'pcs','2026-09-05 12:15:01','2026-09-05 12:53:23',8,NULL,NULL,NULL),(47,5,'Shwarma',NULL,'new',NULL,NULL,NULL,0.00,280.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":[],\"addons\":[],\"prepare_type\":\"made_to_order\"}}',1.000,'pcs','2026-09-05 13:11:08','2026-09-05 13:11:08',8,NULL,NULL,NULL),(48,5,'Chicken kharhi',NULL,'new',NULL,NULL,'products/gMUVI7quqGWAmIqvKqXhEPUv0Y112pYceMHewwZy.jpg',0.00,0.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":{\"6\":\"1200\",\"8\":\"2200\"},\"addons\":[],\"prepare_type\":\"made_to_order\"}}',1.000,'pcs','2026-09-05 14:33:30','2026-09-05 14:33:30',9,NULL,NULL,NULL),(49,5,'fries',NULL,'new',NULL,NULL,NULL,0.00,0.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\",\"fast_food\":{\"variations\":{\"9\":\"150\",\"10\":\"300\"},\"addons\":[],\"prepare_type\":\"made_to_order\"}}',1.000,'pcs','2026-09-05 15:45:51','2026-09-05 15:45:51',10,NULL,NULL,NULL),(50,2,'Google pixel 4xl','mobile','used','Black',NULL,NULL,30000.00,40000.00,0.00,'in_stock','{\"brand\":\"\",\"size\":\"\",\"weight\":\"\",\"expiry_date\":\"\"}',4.000,'pcs','2026-10-13 11:30:32','2026-10-13 12:48:15',1,NULL,'0555','521094480497');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_order_items`
--

DROP TABLE IF EXISTS `purchase_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `qty` decimal(10,3) NOT NULL DEFAULT 1.000,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_order_items_purchase_order_id_foreign` (`purchase_order_id`),
  KEY `purchase_order_items_user_id_foreign` (`user_id`),
  KEY `purchase_order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_order_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_order_items`
--

LOCK TABLES `purchase_order_items` WRITE;
/*!40000 ALTER TABLE `purchase_order_items` DISABLE KEYS */;
INSERT INTO `purchase_order_items` VALUES (11,4,18,10.000,150.00,1500.00,'2026-08-06 19:52:55','2026-08-06 19:52:55',NULL),(12,5,20,2.000,80.00,160.00,'2026-08-06 21:43:11','2026-08-06 21:43:11',NULL),(13,6,18,5.000,150.00,750.00,'2026-08-06 21:43:27','2026-08-06 21:43:27',NULL),(15,7,21,10.000,80.00,800.00,'2026-08-07 07:20:11','2026-08-07 07:20:11',NULL),(17,8,24,5.000,3000.00,15000.00,'2026-08-13 14:18:17','2026-08-13 14:18:17',NULL),(19,9,18,10.000,150.00,1500.00,'2026-08-17 13:58:46','2026-08-17 13:58:46',NULL),(20,10,24,5.000,3500.00,17500.00,'2026-08-17 14:22:14','2026-08-17 14:22:14',NULL),(21,11,24,10.000,3500.00,35000.00,'2026-08-28 10:40:15','2026-08-28 10:40:15',NULL),(22,12,39,50.000,80.00,4000.00,'2026-09-05 09:33:35','2026-09-05 09:33:35',NULL),(26,14,0,30.000,600.00,18000.00,'2026-09-05 13:33:46','2026-09-05 13:33:46',NULL),(27,14,0,6.000,500.00,3000.00,'2026-09-05 13:33:46','2026-09-05 13:33:46',NULL),(28,15,0,10.000,500.00,5000.00,'2026-09-05 13:48:12','2026-09-05 13:48:12',NULL);
/*!40000 ALTER TABLE `purchase_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_orders`
--

DROP TABLE IF EXISTS `purchase_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `supplier_name` varchar(255) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_orders_user_id_foreign` (`user_id`),
  CONSTRAINT `purchase_orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_orders`
--

LOCK TABLES `purchase_orders` WRITE;
/*!40000 ALTER TABLE `purchase_orders` DISABLE KEYS */;
INSERT INTO `purchase_orders` VALUES (4,2,'ali trader FSD',1500.00,1000.00,500.00,'partial','2026-08-06 19:47:22','2026-08-06 19:52:55'),(5,2,'ali trader',160.00,0.00,160.00,'unpaid','2026-08-06 21:43:11','2026-08-06 21:43:11'),(6,2,'ali trader',750.00,750.00,0.00,'paid','2026-08-06 21:43:27','2026-08-06 21:43:27'),(7,3,'ali trader FSD',800.00,800.00,0.00,'paid','2026-08-07 07:19:08','2026-08-07 07:20:11'),(8,2,'ali trader',15000.00,15000.00,0.00,'paid','2026-08-13 14:18:04','2026-08-13 14:18:17'),(9,2,'',1500.00,1500.00,0.00,'paid','2026-08-17 13:58:27','2026-08-17 13:58:46'),(10,2,'',17500.00,17500.00,0.00,'paid','2026-08-17 14:22:14','2026-08-17 14:22:14'),(11,2,'ali trader',35000.00,35000.00,0.00,'paid','2026-08-28 10:40:15','2026-08-28 10:40:15'),(12,5,'ali trader',4000.00,4000.00,0.00,'paid','2026-09-05 09:33:35','2026-09-05 09:33:35'),(14,5,'ali trader',21000.00,1800.00,19200.00,'partial','2026-09-05 13:32:13','2026-09-05 13:33:46'),(15,5,'ali trader',5000.00,5000.00,0.00,'paid','2026-09-05 13:48:12','2026-09-05 13:48:12');
/*!40000 ALTER TABLE `purchase_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
  `sold_price` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','bank_transfer') NOT NULL DEFAULT 'cash',
  `sale_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_product_id_foreign` (`product_id`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_user_id_foreign` (`user_id`),
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('7aYWSvOG7aNEaxyhnFxqVrbNJwobjfVVKTPvIW2F',2,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQWpydU44aXpIa0JISHZCM3BwZkdUMVI3SVR5cFNoWnkwVXppa1F2YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaG9wL2FwaS9zZXR0aW5ncy9iYWNrdXAvZXhwb3J0IjtzOjU6InJvdXRlIjtzOjMxOiJzaG9wLmFwaS5zZXR0aW5ncy5iYWNrdXAuZXhwb3J0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9',1795285831),('DbvauYqScH1Cx59TbgOoY3OmCLeiZLaImI5dGYVy',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaU92ZmVGUUhoMGROVjlKYjdCaWd5alBSaFFWc3BId092SWxJYVgwViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaG9wL2FwaS9jdXN0b21lcnMiO3M6NToicm91dGUiO3M6MjQ6InNob3AuYXBpLmN1c3RvbWVycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',1795281261);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `is_online` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `staff_type` varchar(255) NOT NULL,
  `privileges` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_user_id_foreign` (`user_id`),
  CONSTRAINT `staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
INSERT INTO `staff` VALUES (1,2,'uzair mirza','uzairmirza2121@gmail.com',NULL,1,'active','chasher','1,3,6,8,10','2026-08-07 11:21:21','2026-08-07 13:03:16');
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_settings`
--

DROP TABLE IF EXISTS `store_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `business_type` varchar(255) NOT NULL DEFAULT 'mobile',
  `discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ultramsg_instance_id` varchar(255) DEFAULT NULL,
  `ultramsg_token` varchar(255) DEFAULT NULL,
  `ultramsg_api_url` varchar(255) DEFAULT NULL,
  `ultramsg_total_sent` int(11) NOT NULL DEFAULT 0,
  `ultramsg_msg_cost` decimal(8,2) NOT NULL DEFAULT 0.00,
  `whatsapp_config` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `store_settings_user_id_foreign` (`user_id`),
  CONSTRAINT `store_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_settings`
--

LOCK TABLES `store_settings` WRITE;
/*!40000 ALTER TABLE `store_settings` DISABLE KEYS */;
INSERT INTO `store_settings` VALUES (1,2,'mobile',0.00,0.00,'2026-08-06 20:58:23','2026-09-18 05:50:32','instance188807','7y248gsx76mvjf09','7y248gsx76mvjf09',6,5.00,0),(2,4,'cosmetics',0.00,0.00,'2026-08-23 07:45:00','2026-08-26 11:55:08',NULL,NULL,NULL,0,5.00,0),(3,5,'fast_food',0.00,0.00,'2026-09-05 09:14:21','2026-09-05 13:14:18',NULL,NULL,NULL,0,0.00,0);
/*!40000 ALTER TABLE `store_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_privileges`
--

DROP TABLE IF EXISTS `user_privileges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_privileges` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `privilege_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_privileges_user_id_foreign` (`user_id`),
  KEY `user_privileges_privilege_id_foreign` (`privilege_id`),
  CONSTRAINT `user_privileges_privilege_id_foreign` FOREIGN KEY (`privilege_id`) REFERENCES `privileges` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_privileges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_privileges`
--

LOCK TABLES `user_privileges` WRITE;
/*!40000 ALTER TABLE `user_privileges` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_privileges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'shop',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0: trial, 1: approved',
  `otp` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quon Kent','admin@admin.com',NULL,'$2y$12$rMqB8qO5hDwwULUaYZp.U.SWfDwF/B.v8fY4hSfURxH88oQ7AwYwm','admin',NULL,'2026-06-17 13:43:34','2026-06-17 13:43:34',1,NULL),(2,'Uzair Mirza','seller@mailinator.com',NULL,'$2y$12$scguErzdIGpNs2fEn.OCiOoIckvwwL8gNb/KjjBugMxSC1YUYNiMu','shop',NULL,'2026-07-10 13:56:53','2026-08-26 09:59:57',1,NULL),(3,'uzair mirza','uzairmirza212121@gmail.com',NULL,'$2y$12$I1M2QnPFTh7ZVt7nzre0Te/FBiPSJvSgLznbdyCCZ8rbJJv22CIpi','shop',NULL,'2026-08-07 07:10:15','2026-08-26 10:00:01',0,NULL),(4,'Cosmatic','cosmatic@gmail.com',NULL,'$2y$12$0zYcy6rySt0ldDmxEVo6aeYQnUout0dl3esnHDlDQrp2OxZUQvnPm','shop',NULL,'2026-08-23 07:44:40','2026-08-23 07:44:40',0,'615787'),(5,'Bakery','bakery@gmai.com','2026-09-12 14:30:18','$2y$12$FgbNUoBrQ32EftWNQncvoevi9OQv7QToJo5kR0wv4IZSpIrI3xaHu','shop',NULL,'2026-09-05 09:06:22','2026-09-12 14:30:38',1,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `variations`
--

DROP TABLE IF EXISTS `variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `variations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `cat_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `variations_user_id_foreign` (`user_id`),
  KEY `variations_cat_id_foreign` (`cat_id`),
  CONSTRAINT `variations_cat_id_foreign` FOREIGN KEY (`cat_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `variations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `variations`
--

LOCK TABLES `variations` WRITE;
/*!40000 ALTER TABLE `variations` DISABLE KEYS */;
INSERT INTO `variations` VALUES (1,5,8,'SM','2026-09-05 12:01:15','2026-09-05 14:23:50'),(2,5,8,'MD','2026-09-05 12:02:01','2026-09-05 14:23:55'),(3,5,8,'LG','2026-09-05 12:02:07','2026-09-05 14:23:59'),(4,5,8,'XLG','2026-09-05 12:02:16','2026-09-05 14:24:04'),(5,5,NULL,'H Plate','2026-09-05 12:45:09','2026-09-05 12:45:09'),(6,5,NULL,'F plate','2026-09-05 12:45:16','2026-09-05 12:45:16'),(7,5,8,'half karahi','2026-09-05 12:45:42','2026-09-05 14:23:43'),(8,5,9,'Full karahi','2026-09-05 12:46:01','2026-09-05 14:23:36'),(9,5,10,'half','2026-09-05 14:24:46','2026-09-05 14:24:46'),(10,5,10,'Full','2026-09-05 14:24:54','2026-09-05 14:24:54');
/*!40000 ALTER TABLE `variations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-21 23:34:45
