WARNING: option --ssl-verify-server-cert is disabled, because of an insecure passwordless login.
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.14-MariaDB, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: phong_kham_thu_cung
-- ------------------------------------------------------
-- Server version	11.4.14-MariaDB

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
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `appointments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) unsigned NOT NULL,
  `pet_id` bigint(20) unsigned NOT NULL,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `service_id` bigint(20) unsigned NOT NULL,
  `appointment_date` date NOT NULL,
  `time_slot` varchar(255) NOT NULL,
  `status` enum('pending','confirmed','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(12,2) NOT NULL,
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_customer_id_foreign` (`customer_id`),
  KEY `appointments_pet_id_foreign` (`pet_id`),
  KEY `appointments_doctor_id_foreign` (`doctor_id`),
  KEY `appointments_service_id_foreign` (`service_id`),
  CONSTRAINT `appointments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES
(1,5,1,2,1,'2026-12-08','09:00','completed',200000.00,'paid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,5,1,4,3,'2026-12-10','08:30','confirmed',350000.00,'unpaid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,5,2,3,6,'2026-12-07','14:00','completed',250000.00,'paid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,6,3,2,2,'2026-12-09','10:00','confirmed',300000.00,'unpaid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,6,4,4,5,'2026-12-05','08:30','completed',150000.00,'paid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(6,7,5,3,1,'2026-12-15','09:30','pending',200000.00,'unpaid','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(7,5,2,4,4,'2026-12-13','08:00','confirmed',300000.00,'unpaid','2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `doctor_schedules`
--

DROP TABLE IF EXISTS `doctor_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_schedules_doctor_id_foreign` (`doctor_id`),
  CONSTRAINT `doctor_schedules_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_schedules`
--

LOCK TABLES `doctor_schedules` WRITE;
/*!40000 ALTER TABLE `doctor_schedules` DISABLE KEYS */;
INSERT INTO `doctor_schedules` VALUES
(1,2,1,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,2,1,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,2,2,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,2,2,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,2,3,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(6,2,3,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(7,2,4,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(8,2,4,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(9,2,5,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(10,2,5,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(11,3,1,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(12,3,1,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(13,3,2,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(14,3,2,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(15,3,4,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(16,3,4,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(17,3,5,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(18,3,5,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(19,3,6,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(20,3,6,'13:00:00','17:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(21,4,2,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(22,4,3,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(23,4,4,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(24,4,5,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(25,4,6,'08:00:00','12:00:00',1,'2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `doctor_schedules` ENABLE KEYS */;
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
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `type` enum('banner','gallery') NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES
(1,'Phòng khám Thú cưng - Chăm sóc tốt nhất cho bạn nhỏ','galleries/banner-1.jpg','banner','/dat-lich',1,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,'Đội ngũ bác sĩ giàu kinh nghiệm - Tận tâm chữa bệnh','galleries/banner-2.jpg','banner','/doi-ngu-bac-si',2,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,'Dịch vụ Spa & Chăm sóc lông chuyên nghiệp','galleries/banner-3.jpg','banner','/dich-vu/spa-cham-soc-long',3,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,'Phòng khám hiện đại, thiết bị y tế tiên tiến','galleries/gallery-1.jpg','gallery',NULL,1,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,'Phòng khám bệnh sạch đẹp, thoáng mát','galleries/gallery-2.jpg','gallery',NULL,2,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(6,'Phòng phẫu thuật vô trùng chuẩn y tế','galleries/gallery-3.jpg','gallery',NULL,3,1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(7,'Khu vực chờ thân thiện, không gian chơi cho thú cưng','galleries/gallery-4.jpg','gallery',NULL,4,1,'2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `medical_records`
--

DROP TABLE IF EXISTS `medical_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `medical_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint(20) unsigned NOT NULL,
  `pet_id` bigint(20) unsigned NOT NULL,
  `doctor_id` bigint(20) unsigned NOT NULL,
  `symptoms` text NOT NULL,
  `diagnosis` text NOT NULL,
  `notes` text DEFAULT NULL,
  `next_vaccine_date` date DEFAULT NULL,
  `is_reminded` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medical_records_appointment_id_foreign` (`appointment_id`),
  KEY `medical_records_pet_id_foreign` (`pet_id`),
  KEY `medical_records_doctor_id_foreign` (`doctor_id`),
  CONSTRAINT `medical_records_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `medical_records_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `medical_records_pet_id_foreign` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `medical_records`
--

LOCK TABLES `medical_records` WRITE;
/*!40000 ALTER TABLE `medical_records` DISABLE KEYS */;
INSERT INTO `medical_records` VALUES
(1,1,1,2,'Thú cưng ăn kém, hay nôn sau khi ăn, da khô, lông rụng nhiều.','Viêm dạ dày cấp tính do đổi thức ăn đột ngột. Dị ứng nhẹ với thành phần trong thức ăn mới.','Cho ăn cháo trắng, chia nhỏ bữa. Tránh thức ăn cứng, thay đổi thức ăn từ từ trong 7-10 ngày. Tái khám sau 3 ngày nếu không đỡ.','2026-12-10',0,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,3,2,3,'Lông rối, bụi bẩn, móng dài, tai bẩn nhẹ.','Vệ sinh định kỳ, không phát hiện bệnh lý.','Đã gội, cắt tỉa lông, cắt móng, vệ sinh tai. Lông mượt, sạch sẽ. Khách hàng hài lòng.',NULL,0,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,5,4,4,'Đến tiêm phòng dại định kỳ hàng năm.','Sức khỏe tốt, đủ điều kiện tiêm vắc-xin.','Đã tiêm vắc-xin phòng dại nhãn Rabisin. Phản ứng tốt, không sốt, không sưng tại chỗ tiêm. Hẹn tiêm nhắc năm sau.','2027-12-08',0,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,2,1,4,'Đến tiêm nhắc vắc-xin 5 bệnh mũi 2.','Chờ tiêm chủng.','Lịch hẹn tiêm nhắc mũi 2 vắc-xin 5 bệnh. Chú ý theo dõi phản ứng sau tiêm 30 phút.',NULL,0,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,7,2,4,'Đến tiêm nhắc vắc-xin 3 bệnh mũi 2.','Chờ tiêm chủng.','Lịch hẹn tiêm nhắc mũi 2 vắc-xin 3 bệnh. Chú ý theo dõi phản ứng sau tiêm 30 phút.',NULL,0,'2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `medical_records` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_08_154637_create_pets_table',1),
(5,'2026_12_08_154638_create_services_table',1),
(6,'2026_12_08_154639_create_doctor_schedules_table',1),
(7,'2026_12_08_154640_create_appointments_table',1),
(8,'2026_12_08_154641_create_medical_records_table',1),
(9,'2026_12_08_154642_create_prescriptions_table',1),
(10,'2026_12_08_154643_create_posts_table',1),
(11,'2026_12_08_154644_create_galleries_table',1),
(12,'2026_12_08_154645_create_payments_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint(20) unsigned NOT NULL,
  `payment_method` enum('cash','bank_transfer','vnpay','momo') NOT NULL DEFAULT 'cash',
  `transaction_code` varchar(255) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'success',
  `notes` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_appointment_id_foreign` (`appointment_id`),
  CONSTRAINT `payments_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,1,'cash','PT-1-001',200000.00,'success','Thanh toán tiền mặt tại quầy','2026-12-08 09:30:00','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,3,'bank_transfer','CK-3-002',250000.00,'success','Chuyển khoản qua MoMo, mã GD: MOMO123456','2026-12-07 14:45:00','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,5,'cash','PT-5-003',150000.00,'success','Thanh toán tiền mặt tại quầy','2026-12-05 08:45:00','2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pets`
--

DROP TABLE IF EXISTS `pets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `species` varchar(255) NOT NULL,
  `breed` varchar(255) NOT NULL,
  `age` varchar(255) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `notes` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pets_user_id_foreign` (`user_id`),
  CONSTRAINT `pets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pets`
--

LOCK TABLES `pets` WRITE;
/*!40000 ALTER TABLE `pets` DISABLE KEYS */;
INSERT INTO `pets` VALUES
(1,5,'Bé Bông','Chó','Poodle Toy','24 tháng',3.50,'female','Dị ứng với thịt bò, tiền sử viêm tai giữa.','pets/be-bong.jpg','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,5,'Miu Miu','Mèo','Anh lông ngắn','18 tháng',4.20,'female','Không dị ứng, đã triệt sản.','pets/miu-miu.jpg','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,6,'Cậu Vàng','Chó','Corgi Pembroke','30 tháng',12.00,'male','Dễ bị béo phì, cần kiểm soát khẩu phần ăn.','pets/cau-vang.jpg','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,6,'Lu Lu','Chó','Golden Retriever','12 tháng',22.50,'female','Năng động, hay bị bong gân khi chạy nhảy mạnh.','pets/lu-lu.jpg','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,7,'Bánh Bao','Mèo','Ba Tư','36 tháng',5.00,'male','Mèo lớn tuổi, cần theo dõi thận và đái tháo đường.','pets/banh-bao.jpg','2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `pets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `author_id` bigint(20) unsigned NOT NULL,
  `category` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `views_count` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_author_id_foreign` (`author_id`),
  CONSTRAINT `posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES
(1,2,'Chăm sóc chó mèo','Cách chăm sóc chó Poodle Toy khỏe mạnh và đẹp lông','cach-cham-soc-cho-poodle-toy-khoe-manh-dep-long','Chó Poodle Toy là giống chó nhỏ xíu, thông minh và rất dễ thương. Bài viết chia sẻ kinh nghiệm chăm sóc, dinh dưỡng, vệ sinh và huấn luyện Poodle Toy từ giai đoạn chó con đến trưởng thành.','<h2>Giới thiệu về chó Poodle Toy</h2>\n<p>Chó Poodle Toy (Toy Poodle) là phiên bản nhỏ nhất trong dòng giống Poodle, với chiều cao dưới 25cm và cân nặng từ 2-4kg. Chúng được biết đến với trí tuệ cao (xếp hạng 2 trong các giống chó thông minh nhất), lông xoăn ít rụng và tính cách vui vẻ, thân thiện.</p>\n\n<h2>Dinh dưỡng cho Poodle Toy</h2>\n<h3>Chó con (2-12 tháng)</h3>\n<ul>\n<li>Cho ăn 3-4 bữa/ngày</li>\n<li>Thức ăn chuyên dụng cho chó con giống nhỏ (high protein, DHA)</li>\n<li>Bổ sung canxi, vitamin cho xương khớp phát triển</li>\n</ul>\n<h3>Chó trưởng thành (>12 tháng)</h3>\n<ul>\n<li>Cho ăn 2 bữa/ngày (sáng - chiều)</li>\n<li>Thức ăn cân bằng: Protein 25-30%, Fat 12-15%</li>\n<li>Kiểm soát cân nặng để tránh béo phì</li>\n</ul>\n\n<h2>Vệ sinh & Chăm sóc lông</h2>\n<ul>\n<li>Chải lông hàng ngày để tránh rối, bong gọn</li>\n<li>Gội 1-2 tuần/lần với dầu gội chuyên dụng thú y</li>\n<li>Cắt tỉa lông 6-8 tuần/lần tại spa thú y uy tín</li>\n<li>Vệ sinh tai, răng, cắt móng định kỳ</li>\n</ul>\n\n<h2>Tiêm phòng & Khám sức khỏe định kỳ</h2>\n<ul>\n<li>Tiêm 5 bệnh: Mũi 1 lúc 6-8 tuần, mũi 2 sau 3-4 tuần, nhắc hàng năm</li>\n<li>Tiêm dại: Từ 3 tháng tuổi, nhắc hàng năm</li>\n<li>Khám tổng quát 6 tháng/lần</li>\n<li>Tẩy giun 3 tháng/lần</li>\n</ul>\n\n<h2>Huấn luyện & Vận động</h2>\n<p>Poodle Toy rất thông minh, dễ dạy. Nên huấn luyện từ sớm: đi vệ sinh đúng chỗ, các lệnh cơ bản (ngồi, nằm, đứng, về). Cần vận động 30-45 phút/ngày (dạo phố, chơi đồ chơi).</p>\n\n<h2>Bệnh lý thường gặp</h2>\n<ul>\n<li>Trượt khớp gối (Patellar luxation)</li>\n<li>Bệnh nha khoa (răng sâu, viêm nha chu)</li>\n<li>Bệnh da (dị ứng, nấm, kí sinh trùng)</li>\n<li>Suy giảm thị lực (Cataract, PRA) khi già</li>\n</ul>\n\n<p><strong>Lời khuyên:</strong> Mang Poodle Toy đi khám định kỳ tại <a href=\"https://phongkhamthucung.nauto.io.vn\">Phòng khám Thú cưng</a> để phát hiện sớm và điều trị kịp thời các bệnh lý.</p>','posts/poodle-toy-care.jpg','Cách chăm sóc chó Poodle Toy khỏe mạnh, đẹp lông từ A-Z','Hướng dẫn chi tiết chăm sóc chó Poodle Toy: dinh dưỡng, vệ sinh lông, tiêm phòng, huấn luyện và phòng bệnh. Kinh nghiệm nuôi Poodle Toy khỏe mạnh, đẹp.','chăm sóc Poodle Toy, nuôi Poodle Toy, dinh dưỡng Poodle, tiêm phòng Poodle, vệ sinh Poodle','published',1250,'2026-11-28 00:00:00','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,2,'Dinh dưỡng','Thực đơn dinh dưỡng cho mèo Anh lông ngắn theo từng giai đoạn','thuc-don-dinh-duong-cho-meo-anh-long-ngan-theo-tung-giai-doan','Mèo Anh lông ngắn (British Shorthair) có cơ thể chắc nịch, dễ béo phì. Bài viết cung cấp thực đơn dinh dưỡng khoa học cho mèo Anh từ lúc con, trưởng thành đến già, giúp mèo khỏe mạnh, lông mượt.','<h2>Đặc điểm dinh dưỡng của mèo Anh lông ngắn</h2>\n<p>Mèo Anh lông ngắn (British Shorthair) có cơ thể tròn trịa, cơ bắp phát triển tốt nhưng ít vận động, rất dễ béo phì. Hệ tiêu hóa nhạy cảm, cần chế độ ăn uống được kiểm soát chặt chẽ.</p>\n\n<h2>Giai đoạn mèo con (2-12 tháng)</h2>\n<h3>Nhu cầu dinh dưỡng</h3>\n<ul>\n<li>Protein cao: 35-40% (thịt tươi, cá, trứng)</li>\n<li>Fat: 18-20% (năng lượng cho sự phát triển)</li>\n<li>Canxi/Phosphor tỷ lệ 1.2:1 cho xương răng</li>\n<li>DHA, EPA cho não bộ và thị lực</li>\n</ul>\n<h3>Thực đơn gợi ý</h3>\n<ul>\n<li>2-3 tháng: 4 bữa/ngày, pate mèo con + sữa bột mèo</li>\n<li>3-6 tháng: 3 bữa/ngày, hạt mèo con (Royal Canin Kitten, Orijen Kitten) + thịt uống hấp</li>\n<li>6-12 tháng: 2-3 bữa/ngày, chuyển dần sang hạt mèo lớn</li>\n</ul>\n\n<h2>Giai đoạn trưởng thành (1-7 tuổi)</h2>\n<h3>Nhu cầu dinh dưỡng</h3>\n<ul>\n<li>Protein: 30-35%</li>\n<li>Fat: 12-15% (kiểm soát cân nặng)</li>\n<li>Chất xơ: 3-5% (hỗ trợ tiêu hóa, phòng táo bón)</li>\n<li>L-carnitine: đốt cháy mỡ</li>\n</ul>\n<h3>Thực đơn gợi ý</h3>\n<ul>\n<li>Hạt mèo trưởng thành giống lớn (Royal Canin British Shorthair, Hills Adult)</li>\n<li>Bổ sung: thịt bò/gà uống hấp 2-3 lần/tuần, trứng gà 1-2 quả/tuần</li>\n<li>Rau củ an toàn: bí đỏ, cà rốt hấp nhuyễn (ít lượng)</li>\n<li>Uống đủ nước: 50-60ml/kg/ngày</li>\n</ul>\n\n<h2>Giai đoạn già (>7 tuổi)</h2>\n<h3>Nhu cầu dinh dưỡng</h3>\n<ul>\n<li>Protein chất lượng cao, dễ tiêu hóa: 35%</li>\n<li>Fat giảm: 10-12%</li>\n<li>Glucosamine, Chondroitin: bảo vệ xương khớp</li>\n<li>Antioxidant (Vitamin E, C, Selenium): tăng cường miễn dịch</li>\n<li>Omega-3: chống viêm, tốt cho thận, tim</li>\n</ul>\n<h3>Thực đơn gợi ý</h3>\n<ul>\n<li>Hạt mèo già (Senior) dễ nhai, dễ tiêu</li>\n<li>Chia nhỏ: 3-4 bữa/ngày</li>\n<li>Bổ sung thực phẩm úm (pate, mousse) tăng hấp thu nước</li>\n<li>Kiểm tra huyết áp, thận 6 tháng/lần</li>\n</ul>\n\n<h2>Lưu ý quan trọng</h2>\n<ul>\n<li>KHÔNG cho ăn: sô-cô-la, tỏi/hành, nho/nho khô, xồng hột, cà phê, rượu, xương gà</li>\n<li>Cân nặng lý tưởng: Đực 4.5-7kg, Cái 3.5-5.5kg</li>\n<li>Đổi thức ăn từ từ trong 7-10 ngày</li>\n<li>Mang đi khám dinh dưỡng định kỳ tại phòng khám thú y</li>\n</ul>\n\n<p>Tư vấn dinh dưỡng chi tiết cho mèo Anh lông ngắn, hãy đặt lịch khám tại <a href=\"https://phongkhamthucung.nauto.io.vn\">Phòng khám Thú cưng</a>.</p>','posts/british-shorthair-nutrition.jpg','Thực đơn dinh dưỡng mèo Anh lông ngắn theo độ tuổi - Chuẩn khoa học','Hướng dẫn chế độ ăn uống khoa học cho mèo Anh lông ngắn từ con đến già: Protein, Fat, Vitamin, khoáng chất. Phòng béo phì, bệnh thận, xương khớp cho mèo British Shorthair.','dinh dưỡng mèo Anh, ăn gì cho mèo British Shorthair, thực đơn mèo Anh, mèo Anh béo phì','published',980,'2026-12-03 00:00:00','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,2,'Lịch tiêm phòng','Lịch tiêm phòng chuẩn cho chó mèo tại Việt Nam 2024','lich-tiem-phong-chuan-cho-cho-meo-tai-viet-nam-2024','Lịch tiêm phòng đầy đủ, chính xác cho chó và mèo theo khuyến nghị Bộ Y tế và Hội Thú y Việt Nam. Bao gồm vắc-xin 5 bệnh, 3 bệnh, dại, và các lưu ý quan trọng trước/sau tiêm.','<h2>Tầm quan trọng của tiêm phòng</h2>\n<p>Tiêm phòng là biện pháp hiệu quả nhất bảo vệ thú cưng khỏi các bệnh truyền nhiễm nguy hiểm, tử vong cao. Tại Việt Nam, các bệnh phổ biến: Carre, Parvovirus, Leptospirosis (chó); Panleukopenia, Herpes, Calicivirus (mèo); Dại (cả hai).</p>\n\n<h2>Lịch tiêm phòng cho CHÓ</h2>\n<table border=\"1\" cellpadding=\"8\" cellspacing=\"0\" style=\"width:100%; border-collapse:collapse;\">\n<thead>\n<tr><th>Tuổi</th><th>Vắc-xin</th><th>Bệnh phòng ngừa</th><th>Ghi chú</th></tr>\n</thead>\n<tbody>\n<tr><td>6-8 tuần</td><td>5 trong 1 (Mũi 1)</td><td>Carre, Viêm gan, Parvo, Parainfluenza, Lepto</td><td>Bắt buộc</td></tr>\n<tr><td>10-12 tuần</td><td>5 trong 1 (Mũi 2)</td><td>Nhắc mũi 1</td><td>Cách mũi 1: 3-4 tuần</td></tr>\n<tr><td>14-16 tuần</td><td>5 trong 1 (Mũi 3) + Dại</td><td>Hoàn thành cơ bản + Dại</td><td>Dại: từ 3 tháng tuổi</td></tr>\n<tr><td>1 năm tuổi</td><td>5 trong 1 + Dại (Nhắc)</td><td>Duy trì miễn dịch</td><td>Nhắc hàng năm</td></tr>\n<tr><td>Hàng năm</td><td>5 trong 1 + Dại</td><td>Bảo vệ suốt đời</td><td>Cách nhau 11-12 tháng</td></tr>\n</tbody>\n</table>\n\n<h2>Lịch tiêm phòng cho MÈO</h2>\n<table border=\"1\" cellpadding=\"8\" cellspacing=\"0\" style=\"width:100%; border-collapse:collapse;\">\n<thead>\n<tr><th>Tuổi</th><th>Vắc-xin</th><th>Bệnh phòng ngừa</th><th>Ghi chú</th></tr>\n</thead>\n<tbody>\n<tr><td>8-9 tuần</td><td>3 trong 1 (Mũi 1)</td><td>Panleukopenia, Herpes, Calicivirus</td><td>Bắt buộc</td></tr>\n<tr><td>12-13 tuần</td><td>3 trong 1 (Mũi 2)</td><td>Nhắc mũi 1</td><td>Cách mũi 1: 3-4 tuần</td></tr>\n<tr><td>16-17 tuần</td><td>3 trong 1 (Mũi 3) + Dại</td><td>Hoàn thành cơ bản + Dại</td><td>Dại: từ 3 tháng tuổi</td></tr>\n<tr><td>1 năm tuổi</td><td>3 trong 1 + Dại (Nhắc)</td><td>Duy trì miễn dịch</td><td>Nhắc hàng năm</td></tr>\n<tr><td>Hàng năm</td><td>3 trong 1 + Dại</td><td>Bảo vệ suốt đời</td><td>Cách nhau 11-12 tháng</td></tr>\n</tbody>\n</table>\n\n<h2>Lưu ý QUAN TRỌNG trước tiêm</h2>\n<ul>\n<li>Thú cưng khỏe mạnh, không sốt, không nôn, không tiêu chảy</li>\n<li>Đã tẩy giun trước tiêm 1 tuần (chó con/mèo con)</li>\n<li>Không tắm, không vận động mạnh 3 ngày sau tiêm</li>\n<li>Theo dõi phản ứng 30 phút tại phòng khám sau tiêm</li>\n<li>Mang sổ tiêm/giấy tờ cũ để bác sĩ theo dõi lịch sử</li>\n</ul>\n\n<h2>Phản ứng thường gặp sau tiêm (Bình thường)</h2>\n<ul>\n<li>Sốt nhẹ (<39.5°C), uể oải 24-48h</li>\n<li>Sưng nhẹ, đau tại chỗ tiêm</li>\n<li>Ăn kém, ngủ nhiều</li>\n<li><strong>Cần đến phòng khám ngay nếu:</strong> Sốt cao >40°C, nôn nhiều, sưng mặt/mômes, khó thở, sốc phản vệ</li>\n</ul>\n\n<h2>Vắc-xin phổ biến tại Việt Nam</h2>\n<ul>\n<li><strong>Chó:</strong> Nobivac DHPPi/L, Versican Plus DHPPi/L, Canigen DHPPi/L, Rabisin (Dại)</li>\n<li><strong>Mèo:</strong> Nobivac Tricat Trio, Purevax RCCh, Feligen CRP, Rabisin (Dại)</li>\n</ul>\n\n<p>Đặt lịch tiêm phòng chuẩn, an toàn, được bác sĩ theo dõi phản ứng tại <a href=\"https://phongkhamthucung.nauto.io.vn\">Phòng khám Thú cưng</a>. Hệ thống tự động nhắc lịch tiêm nhắc qua Email miễn phí.</p>','posts/lich-tiem-phong-cho-meo.jpg','Lịch tiêm phòng chó mèo chuẩn Việt Nam 2024 - Đầy đủ 5 bệnh, 3 bệnh, Dại','Bảng lịch tiêm phòng chó mèo chi tiết theo độ tuổi: vắc-xin 5 bệnh, 3 bệnh, dại. Lưu ý trước/sau tiêm, vắc-xin phổ biến tại Việt Nam. Đặt lịch tiêm online, nhắc tự động qua Email.','lịch tiêm phòng chó, lịch tiêm phòng mèo, vắc-xin 5 bệnh, vắc-xin 3 bệnh, tiêm dại chó mèo','published',2100,'2026-12-07 00:00:00','2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescriptions`
--

DROP TABLE IF EXISTS `prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `prescriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `medical_record_id` bigint(20) unsigned NOT NULL,
  `medicine_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `dosage` varchar(255) NOT NULL,
  `instructions` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `prescriptions_medical_record_id_foreign` (`medical_record_id`),
  CONSTRAINT `prescriptions_medical_record_id_foreign` FOREIGN KEY (`medical_record_id`) REFERENCES `medical_records` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescriptions`
--

LOCK TABLES `prescriptions` WRITE;
/*!40000 ALTER TABLE `prescriptions` DISABLE KEYS */;
INSERT INTO `prescriptions` VALUES
(1,1,'Omeprazole 20mg',14,'viên','0.5 viên','Uống trước ăn sáng 30 phút, 1 lần/ngày trong 7 ngày. Giảm tiết axit dạ dày.','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,1,'Metoclopramide 10mg',10,'viên','0.25 viên','Uống khi buồn nôn, tối đa 3 lần/ngày. Cách nhau ít nhất 6 tiếng.','2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,1,'Probiotics (Canine)',7,'gói','1 gói','Trộn vào ăn hoặc uống với nước ấm, 1 lần/ngày sau bữa tối trong 7 ngày. Cân bằng vi khuẩn đường ruột.','2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` enum('exam','vaccine','spa') NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 30,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES
(1,'Khám bệnh tổng quát','kham-benh-tong-quat','exam',200000.00,30,'services/kham-tong-quat.jpg','Khám sức khỏe tổng quát cho thú cưng: kiểm tra nhiệt độ, nhịp tim, hô hấp, da liễu, răng miệng, mắt, tai. Bác sĩ sẽ tư vấn chăm sóc và phát hiện sớm các bệnh lý tiềm ẩn.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(2,'Khám bệnh chuyên khoa','kham-benh-chuyen-khoa','exam',300000.00,45,'services/kham-chuyen-khoa.jpg','Khám chuyên khoa theo chỉ định: nội khoa, ngoại khoa, da liễu, mắt, tai, răng hàm mặt. Dành cho thú cưng có triệu chứng bệnh lý cụ thể cần thăm khám sâu.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(3,'Tiêm phòng 5 bệnh (Chó)','tiem-phong-5-benh-cho','vaccine',350000.00,20,'services/tiem-5-benh-cho.jpg','Vắc-xin 5 trong 1 bảo vệ chó khỏi: Bệnh Carre, Viêm gan truyền nhiễm, Parvovirus, Parainfluenza, Leptospirosis. Tiêm cho chó con từ 6-8 tuần tuổi, tiêm nhắc sau 2-4 tuần.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(4,'Tiêm phòng 3 bệnh (Mèo)','tiem-phong-3-benh-meo','vaccine',300000.00,20,'services/tiem-3-benh-meo.jpg','Vắc-xin 3 trong 1 bảo vệ mèo khỏi: Panleukopenia (Chó đần), Rhinotracheitis (Herpes), Calicivirus. Tiêm cho mèo con từ 8-9 tuần tuổi, tiêm nhắc sau 3-4 tuần.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(5,'Tiêm phòng Dại','tiem-phong-dai','vaccine',150000.00,15,'services/tiem-dai.jpg','Tiêm phòng bệnh Dại bắt buộc hàng năm cho chó, mèo từ 3 tháng tuổi trở lên. Bảo vệ thú cưng và cộng đồng trước nguy cơ lây lan virus Dại chết người.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(6,'Spa & Chăm sóc lông','spa-cham-soc-long','spa',250000.00,60,'services/spa-long.jpg','Gội, cắt tỉa lông, sơ tiện, cắt móng, vệ sinh tai, răng. Sử dụng dầu gội chuyên dụng thú y an toàn, không gây kích ứng da. Thư giãn và làm đẹp cho thú cưng.',1,'2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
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
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('customer','doctor','admin') NOT NULL DEFAULT 'customer',
  `avatar` varchar(255) DEFAULT NULL,
  `specialty` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Nguyễn Thành Tài','admin@phongkhamthucung.nauto.io.vn','2026-12-08 15:57:26','$2y$12$/.IcW68dH0pGrQgFP0kDfOBtt5hCwJl5OHEFq.7pCAPzzd16a867G',NULL,'0901234567','123 Đường ABC, Quận 1, TP.HCM','admin',NULL,NULL,NULL,'2026-12-08 15:57:26','2026-12-08 15:57:26'),
(2,'BS. Trần Minh Khang','bs.khang@phongkhamthucung.nauto.io.vn','2026-12-08 15:57:26','$2y$12$8Y.Ok2/J6K3qRhAwL6ABQeX2v42TdvycFrtZ4YDLuC4pPq/2IxZR.',NULL,'0901234568','456 Đường XYZ, Quận 3, TP.HCM','doctor','doctors/khang.jpg','Nội khoa & Chẩn đoán hình ảnh','Bác sĩ Trần Minh Khang có hơn 10 năm kinh nghiệm trong lĩnh vực nội khoa thú y và chẩn đoán hình ảnh. Ông từng công tác tại nhiều bệnh viện thú y lớn tại TP.HCM.','2026-12-08 15:57:26','2026-12-08 15:57:26'),
(3,'BS. Lê Thị Thanh Trúc','bs.truc@phongkhamthucung.nauto.io.vn','2026-12-08 15:57:26','$2y$12$B5oYtANFtu.pEycFh81/D.zbPLgZmyNysSNKf.auYfDtrKHctwB2u',NULL,'0901234569','789 Đường DEF, Quận 7, TP.HCM','doctor','doctors/truc.jpg','Ngoại khoa & Phẫu thuật thẩm mỹ thú cưng','Bác sĩ Lê Thị Thanh Trúc chuyên về ngoại khoa và phẫu thuật thẩm mỹ cho thú cưng. Bà đã thực hiện thành công hàng trăm ca phẫu thuật phức tạp.','2026-12-08 15:57:26','2026-12-08 15:57:26'),
(4,'BS. Phạm Hoàng Nam','bs.nam@phongkhamthucung.nauto.io.vn','2026-12-08 15:57:26','$2y$12$osDOz7Afbj6RBsBZ.j.wBOxoh43gx8GRX3rOo1MADk5aY8rhq8zJq',NULL,'0901234570','321 Đường GHI, Quận Bình Thạnh, TP.HCM','doctor','doctors/nam.jpg','Tiêm phòng, Ký sinh trùng & Dinh dưỡng','Bác sĩ Phạm Hoàng Nam chuyên về tiêm phòng, điều trị ký sinh trùng và tư vấn dinh dưỡng cho thú cưng. Ông rất am hiểu về các lịch tiêm chủng chuẩn quốc tế.','2026-12-08 15:57:26','2026-12-08 15:57:26'),
(5,'Võ Ngọc Lan Anh','lananh.vo@gmail.com','2026-12-08 15:57:26','$2y$12$.WXBIS5.1UR6fODL.Xkm.eBlEE3JWbFU/.J6b7tySuCwATN/fozgK',NULL,'0912345678','101 Đường Nguyễn Trãi, Quận 5, TP.HCM','customer',NULL,NULL,NULL,'2026-12-08 15:57:26','2026-12-08 15:57:26'),
(6,'Đặng Quốc Bảo','quocbao.dang@gmail.com','2026-12-08 15:57:27','$2y$12$QGpV..2Nka81/Qs.xcdHPemTBxjxLKHupGiUJ.5bWwuXnje9VV0bu',NULL,'0912345679','202 Đường Cách Mạng Tháng 8, Quận 10, TP.HCM','customer',NULL,NULL,NULL,'2026-12-08 15:57:27','2026-12-08 15:57:27'),
(7,'Huỳnh Thị Mai Phương','maiphuong.huynh@gmail.com','2026-12-08 15:57:27','$2y$12$fo7ES5SKAv.nCtLwFWJ9tuL8eC1ssUqkS9jPqZii/9/L3tlDwsE.q',NULL,'0912345680','303 Đường Võ Văn Tần, Quận 3, TP.HCM','customer',NULL,NULL,NULL,'2026-12-08 15:57:27','2026-12-08 15:57:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'phong_kham_thu_cung'
--

--
-- Dumping routines for database 'phong_kham_thu_cung'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-08  8:57:35
