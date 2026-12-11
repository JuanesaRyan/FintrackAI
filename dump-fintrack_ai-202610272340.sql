/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.7.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: fintrack_ai
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(100) NOT NULL DEFAULT 'Saldo Utama',
  `initial_balance` decimal(15,2) DEFAULT '0.00',
  `currency` varchar(10) DEFAULT 'IDR',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` VALUES
(1,1,'Saldo Utama',1000000.00,'IDR','2026-10-21 17:36:01','2026-10-21 17:36:01'),
(2,2,'Saldo Utama',1500000.00,'IDR','2026-10-21 17:36:01','2026-10-21 17:36:01'),
(3,3,'Saldo Utama',2000000.00,'IDR','2026-10-21 17:36:01','2026-10-21 17:36:01'),
(4,4,'Saldo Utama',750000.00,'IDR','2026-10-21 17:36:01','2026-10-21 17:36:01'),
(5,5,'Saldo Utama',3000000.00,'IDR','2026-10-21 17:36:01','2026-10-21 17:36:01');
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ai_insights`
--

DROP TABLE IF EXISTS `ai_insights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ai_insights` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `insight_type` enum('spending','saving','budget','general') DEFAULT 'general',
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `ai_insights_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ai_insights`
--

LOCK TABLES `ai_insights` WRITE;
/*!40000 ALTER TABLE `ai_insights` DISABLE KEYS */;
INSERT INTO `ai_insights` VALUES
(1,1,'Pengeluaran Makanan','Pengeluaran makanan dapat dipantau agar sesuai anggaran bulanan.','spending','2026-10-01','2026-10-31','2026-10-21 17:36:23','2026-10-21 17:36:23'),
(2,2,'Pengeluaran Transportasi','Pantau biaya transportasi untuk mengetahui pengeluaran terbesar.','budget','2026-10-01','2026-10-31','2026-10-21 17:36:23','2026-10-21 17:36:23'),
(3,3,'Target Tabungan','Sisihkan sebagian pemasukan secara rutin untuk mencapai target tabungan.','saving','2026-10-01','2026-10-31','2026-10-21 17:36:23','2026-10-21 17:36:23'),
(4,4,'Pengeluaran Pendidikan','Catat biaya pendidikan agar pengeluaran lebih mudah direncanakan.','spending','2026-10-01','2026-10-31','2026-10-21 17:36:23','2026-10-21 17:36:23'),
(5,5,'Ringkasan Keuangan','Pantau pemasukan dan pengeluaran secara berkala.','general','2026-10-01','2026-10-31','2026-10-21 17:36:23','2026-10-21 17:36:23');
/*!40000 ALTER TABLE `ai_insights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `budgets`
--

DROP TABLE IF EXISTS `budgets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `budgets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `period` enum('weekly','monthly','yearly') DEFAULT 'monthly',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `budgets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `budgets_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `budgets`
--

LOCK TABLES `budgets` WRITE;
/*!40000 ALTER TABLE `budgets` DISABLE KEYS */;
INSERT INTO `budgets` VALUES
(1,1,1,'Anggaran Makan',600000.00,'monthly','2026-10-01','2026-10-31','2026-10-21 17:36:16','2026-10-21 17:36:16'),
(2,2,2,'Anggaran Transportasi',300000.00,'monthly','2026-10-01','2026-10-31','2026-10-21 17:36:16','2026-10-21 17:36:16'),
(3,3,4,'Anggaran Hiburan',250000.00,'monthly','2026-10-01','2026-10-31','2026-10-21 17:36:16','2026-10-21 17:36:16'),
(4,4,5,'Anggaran Pendidikan',400000.00,'monthly','2026-10-01','2026-10-31','2026-10-21 17:36:16','2026-10-21 17:36:16'),
(5,5,NULL,'Anggaran Umum',1000000.00,'monthly','2026-10-01','2026-10-31','2026-10-21 17:36:16','2026-10-21 17:36:16');
/*!40000 ALTER TABLE `budgets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `color` varchar(20) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,NULL,'Makanan & Minuman','expense','utensils','#F59E0B',1,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(2,NULL,'Transportasi','expense','car','#3B82F6',1,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(3,NULL,'Gaji','income','wallet','#22C55E',1,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(4,NULL,'Hiburan','expense','gamepad','#A855F7',1,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(5,NULL,'Pendidikan','expense','book','#06B6D4',1,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(6,1,'Freelance','income','laptop','#22C55E',0,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(7,2,'Langganan Software','expense','monitor','#6366F1',0,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(8,3,'Bisnis Online','income','store','#14B8A6',0,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(9,4,'Perawatan Diri','expense','heart','#EC4899',0,'2026-10-21 17:36:04','2026-10-21 17:36:04'),
(10,5,'Kebutuhan Rumah','expense','house','#64748B',0,'2026-10-21 17:36:04','2026-10-21 17:36:04');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role` enum('user','assistant') NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','processed','failed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES
(1,1,'user','Tadi makan siang Rp25.000','processed','2026-10-21 17:36:07','2026-10-21 17:36:07'),
(2,1,'user','Saya menerima uang freelance Rp500.000','processed','2026-10-21 17:36:07','2026-10-21 17:36:07'),
(3,2,'user','Bayar ojek Rp18.000','processed','2026-10-21 17:36:07','2026-10-21 17:36:07'),
(4,3,'user','Gaji bulan ini Rp4.500.000','processed','2026-10-21 17:36:07','2026-10-21 17:36:07'),
(5,4,'user','Beli buku kuliah Rp85.000','processed','2026-10-21 17:36:07','2026-10-21 17:36:07');
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saving_goals`
--

DROP TABLE IF EXISTS `saving_goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `saving_goals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `target_amount` decimal(15,2) NOT NULL,
  `current_amount` decimal(15,2) DEFAULT '0.00',
  `target_date` date DEFAULT NULL,
  `status` enum('active','completed','cancelled') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `saving_goals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saving_goals`
--

LOCK TABLES `saving_goals` WRITE;
/*!40000 ALTER TABLE `saving_goals` DISABLE KEYS */;
INSERT INTO `saving_goals` VALUES
(1,1,'Beli Laptop',8000000.00,1000000.00,'2027-06-01','active','2026-10-21 17:36:19','2026-10-21 17:36:19'),
(2,2,'Dana Darurat',5000000.00,1500000.00,'2027-01-01','active','2026-10-21 17:36:19','2026-10-21 17:36:19'),
(3,3,'Liburan',3000000.00,2000000.00,'2027-03-01','active','2026-10-21 17:36:19','2026-10-21 17:36:19'),
(4,4,'Beli Smartphone',4000000.00,500000.00,'2027-05-01','active','2026-10-21 17:36:19','2026-10-21 17:36:19'),
(5,5,'Biaya Kuliah',10000000.00,3000000.00,'2027-08-01','active','2026-10-21 17:36:19','2026-10-21 17:36:19');
/*!40000 ALTER TABLE `saving_goals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `account_id` bigint unsigned DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `source_message_id` bigint unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `transaction_date` date NOT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `account_id` (`account_id`),
  KEY `category_id` (`category_id`),
  KEY `source_message_id` (`source_message_id`),
  CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transactions_ibfk_4` FOREIGN KEY (`source_message_id`) REFERENCES `chat_messages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES
(1,1,1,1,1,'Makan siang',25000.00,'expense','2026-10-21',NULL,'2026-10-21 17:36:11','2026-10-21 17:36:11'),
(2,1,1,6,2,'Pendapatan freelance',500000.00,'income','2026-10-21',NULL,'2026-10-21 17:36:11','2026-10-21 17:36:11'),
(3,2,2,2,3,'Bayar ojek',18000.00,'expense','2026-10-21',NULL,'2026-10-21 17:36:11','2026-10-21 17:36:11'),
(4,3,3,3,4,'Gaji bulanan',4500000.00,'income','2026-10-21',NULL,'2026-10-21 17:36:11','2026-10-21 17:36:11'),
(5,4,4,5,5,'Beli buku kuliah',85000.00,'expense','2026-10-21',NULL,'2026-10-21 17:36:11','2026-10-21 17:36:11');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Andi Pratama','andi@example.com','$2y$10$92IXUNpkjO0OQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-10-21 17:35:58','2026-10-21 17:35:58'),
(2,'Budi Santoso','budi@example.com','$2y$10$92IXUNpkjO0OQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-10-21 17:35:58','2026-10-21 17:35:58'),
(3,'Citra Lestari','citra@example.com','$2y$10$92IXUNpkjO0OQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-10-21 17:35:58','2026-10-21 17:35:58'),
(4,'Dimas Saputra','dimas@example.com','$2y$10$92IXUNpkjO0OQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-10-21 17:35:58','2026-10-21 17:35:58'),
(5,'Eka Putri','eka@example.com','$2y$10$92IXUNpkjO0OQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2026-10-21 17:35:58','2026-10-21 17:35:58');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'fintrack_ai'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-10-27 23:40:12
