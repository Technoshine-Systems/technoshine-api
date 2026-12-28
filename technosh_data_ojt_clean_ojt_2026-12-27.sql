-- Clean OJT copy of technosh_data_ojt (schema + data).
-- Generated: 2026-12-27
-- Sanitized:
--   * sessions: empty (0 rows)
--   * api_request_logs: empty (0 rows)
--   * all user passwords reset to demo password: OjtDemo123!
-- Demo accounts:
--   ojt-admin@example.test (admin)
--   ojt-editor@example.test (editor)
--   jake@technoshineph.com (admin)
--   james@technoshineph.com (editor)
--   superadmin@technoshineph.com (superadmin)
-- Import into a new/empty database (phpMyAdmin, or: mysql -u root <database_name> < this-file.sql).
-- WARNING: Contains password hashes and demo credentials. Change passwords before production use.

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: technosh_data_ojt_clean_export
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
-- Table structure for table `api_controls`
--

DROP TABLE IF EXISTS `api_controls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `api_controls` (
  `control_key` varchar(50) NOT NULL,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `message` varchar(500) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`control_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_controls`
--

LOCK TABLES `api_controls` WRITE;
/*!40000 ALTER TABLE `api_controls` DISABLE KEYS */;
INSERT INTO `api_controls` (`control_key`, `is_blocked`, `message`, `updated_at`) VALUES ('admin',0,'','2026-12-27 07:38:43'),('admin:api-logs',0,'','2026-12-27 07:38:19'),('admin:audit-logs',0,'','2026-12-27 07:38:19'),('admin:content-sections',0,'','2026-12-27 07:38:19'),('admin:dashboard',0,'','2026-12-27 07:43:16'),('admin:employees',0,'','2026-12-27 07:38:19'),('admin:gallery-images',0,'','2026-12-27 07:38:19'),('admin:login',0,'bawal muna pumasok','2026-12-27 07:45:59'),('admin:service-images',0,'','2026-12-27 07:38:19'),('admin:services',0,'','2026-12-27 07:38:43'),('admin:social-reels',0,'','2026-12-27 07:38:19'),('admin:users',0,'','2026-12-27 07:38:19'),('admin:visitor-events',0,'','2026-12-27 07:38:19'),('admin:visitor-sessions',0,'','2026-12-27 08:08:23'),('public',0,'','2026-12-27 07:38:43'),('public:employees',0,'','2026-12-27 07:38:19'),('public:gallery-images',0,'','2026-12-27 08:03:56'),('public:service-images',0,'','2026-12-27 07:38:19'),('public:services',0,'','2026-12-27 08:03:31'),('public:social-reels',0,'','2026-12-27 07:38:19');
/*!40000 ALTER TABLE `api_controls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api_request_logs`
--

DROP TABLE IF EXISTS `api_request_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `api_request_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `method` varchar(10) NOT NULL,
  `endpoint` varchar(190) NOT NULL,
  `path` varchar(255) NOT NULL,
  `status_code` smallint(5) unsigned NOT NULL,
  `error_message` varchar(500) DEFAULT NULL,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `api_request_logs_requested_at_index` (`requested_at`),
  KEY `api_request_logs_status_code_index` (`status_code`),
  KEY `api_request_logs_endpoint_index` (`endpoint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_request_logs`
--

LOCK TABLES `api_request_logs` WRITE;
/*!40000 ALTER TABLE `api_request_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_request_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api_request_stats`
--

DROP TABLE IF EXISTS `api_request_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `api_request_stats` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `method` varchar(10) NOT NULL,
  `endpoint` varchar(190) NOT NULL,
  `hit_count` bigint(20) unsigned NOT NULL DEFAULT 1,
  `first_requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_request_stats_method_endpoint_unique` (`method`,`endpoint`),
  KEY `api_request_stats_endpoint_index` (`endpoint`),
  KEY `api_request_stats_hit_count_index` (`hit_count`)
) ENGINE=InnoDB AUTO_INCREMENT=691 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_request_stats`
--

LOCK TABLES `api_request_stats` WRITE;
/*!40000 ALTER TABLE `api_request_stats` DISABLE KEYS */;
INSERT INTO `api_request_stats` (`id`, `method`, `endpoint`, `hit_count`, `first_requested_at`, `last_requested_at`) VALUES (1,'GET','/api/dashboard',157,'2026-12-27 07:09:59','2026-12-27 08:09:52'),(4,'GET','/api/services',52,'2026-12-27 07:10:02','2026-12-27 08:09:52'),(5,'GET','/api/employees',18,'2026-12-27 07:10:03','2026-12-27 08:05:31'),(6,'POST','/api/login',27,'2026-12-27 07:10:03','2026-12-27 08:04:25'),(7,'GET','/api/users',44,'2026-12-27 07:10:03','2026-12-27 08:05:31'),(11,'GET','/api/public/gallery-images',29,'2026-12-27 07:10:03','2026-12-27 08:03:57'),(18,'GET','/api/social-reels',14,'2026-12-27 07:10:10','2026-12-27 08:09:51'),(19,'GET','/api/content-sections',29,'2026-12-27 07:10:11','2026-12-27 08:09:47'),(57,'GET','/api/public/employees',1,'2026-12-27 07:12:42','2026-12-27 07:12:42'),(73,'GET','/api/service-images',16,'2026-12-27 07:13:29','2026-12-27 08:05:30'),(74,'GET','/api/audit-logs',23,'2026-12-27 07:13:30','2026-12-27 08:05:36'),(101,'GET','/api/gallery-images',17,'2026-12-27 07:15:30','2026-12-27 08:09:50'),(131,'GET','/api/api-logs',56,'2026-12-27 07:15:39','2026-12-27 08:09:13'),(264,'POST','/api/logout',12,'2026-12-27 07:22:53','2026-12-27 08:10:05'),(271,'POST','/api/social-reels',1,'2026-12-27 07:24:28','2026-12-27 07:24:28'),(272,'DELETE','/api/social-reels',1,'2026-12-27 07:24:28','2026-12-27 07:24:28'),(292,'GET','/api/system-controls',38,'2026-12-27 07:26:55','2026-12-27 08:08:59'),(296,'PUT','/api/system-controls',1,'2026-12-27 07:27:10','2026-12-27 07:27:10'),(297,'GET','/api/public/services',24,'2026-12-27 07:27:10','2026-12-27 08:02:17'),(302,'POST','/api/system-controls',47,'2026-12-27 07:27:10','2026-12-27 08:08:23'),(325,'GET','/api/public/service-images',25,'2026-12-27 07:30:48','2026-12-27 08:03:26'),(326,'GET','/api/public/social-reels',20,'2026-12-27 07:30:48','2026-12-27 08:03:12'),(543,'POST','/api/public',38,'2026-12-27 08:01:35','2026-12-27 08:13:35');
/*!40000 ALTER TABLE `api_request_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `action` enum('created','updated','deleted') NOT NULL,
  `resource` varchar(80) NOT NULL,
  `resource_id` varchar(191) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_index` (`user_id`),
  KEY `audit_logs_resource_index` (`resource`,`resource_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `resource`, `resource_id`, `created_at`) VALUES (1,1,'created','gallery-images','ojt-log-test-1','2026-12-23 13:51:20'),(2,1,'deleted','gallery-images','ojt-log-test-1','2026-12-23 13:52:53'),(3,1,'created','gallery-images','ojt-log-test-1','2026-12-23 13:53:40'),(4,1,'deleted','gallery-images','ojt-log-test-1','2026-12-23 13:53:45'),(5,1,'updated','social-reels','ojt-reel-1','2026-12-23 14:10:40'),(6,1,'created','social-reels','reel-1798035032946-qib2s7','2026-12-23 14:10:40'),(7,1,'created','users','3','2026-12-23 15:11:55'),(8,1,'created','users','4','2026-12-23 15:13:24'),(9,1,'created','gallery-images','2','2026-12-23 15:17:19'),(10,1,'updated','social-reels','reel-1798035032946-qib2s7','2026-12-23 15:17:29'),(11,1,'updated','social-reels','ojt-reel-1','2026-12-23 15:17:29'),(12,1,'updated','social-reels','reel-1798035032946-qib2s7','2026-12-23 15:17:30'),(13,1,'updated','social-reels','ojt-reel-1','2026-12-23 15:17:30'),(14,1,'updated','social-reels','reel-1798035032946-qib2s7','2026-12-23 15:17:33'),(15,1,'updated','social-reels','ojt-reel-1','2026-12-23 15:17:33'),(16,1,'updated','social-reels','reel-1798035032946-qib2s7','2026-12-23 15:17:34'),(17,1,'updated','social-reels','ojt-reel-1','2026-12-23 15:17:34'),(18,1,'created','gallery-images','5','2026-12-24 02:22:25'),(19,1,'created','service-images','13','2026-12-24 02:41:56'),(20,1,'updated','service-images','1','2026-12-24 02:59:28'),(21,1,'deleted','service-images','13','2026-12-24 03:06:12'),(22,1,'created','service-images','14','2026-12-24 03:09:40'),(23,1,'deleted','gallery-images','2','2026-12-24 03:12:00'),(24,1,'deleted','gallery-images','5','2026-12-24 03:12:02'),(25,1,'created','gallery-images','gallery-19af90930ad3e388b8ea3d69','2026-12-24 03:12:29'),(26,1,'updated','gallery-images','ojt-gallery-1','2026-12-24 03:14:28'),(27,1,'created','employees','5','2026-12-24 03:18:06'),(28,1,'updated','employees','1','2026-12-24 03:20:56'),(29,1,'updated','employees','2','2026-12-24 03:21:13'),(30,1,'updated','employees','5','2026-12-24 03:21:13'),(31,1,'updated','employees','5','2026-12-24 03:21:23'),(32,1,'created','social-reels','dashboard-delete-test-1','2026-12-27 07:24:28'),(33,1,'deleted','social-reels','dashboard-delete-test-1','2026-12-27 07:24:28');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content_sections`
--

DROP TABLE IF EXISTS `content_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `content_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(120) NOT NULL,
  `title` varchar(190) NOT NULL,
  `body_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`body_json`)),
  `body_text` mediumtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `content_sections_section_key_unique` (`section_key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `content_sections`
--

LOCK TABLES `content_sections` WRITE;
/*!40000 ALTER TABLE `content_sections` DISABLE KEYS */;
INSERT INTO `content_sections` (`id`, `section_key`, `title`, `body_json`, `body_text`, `created_at`, `updated_at`) VALUES (1,'ojt.demo','OJT Demo Section','{\"body\":\"Sample content for OJT practice.\"}','Sample content for OJT practice.','2026-12-20 08:02:56','2026-12-20 08:02:56');
/*!40000 ALTER TABLE `content_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` varchar(30) NOT NULL,
  `name` varchar(190) NOT NULL,
  `position` varchar(190) NOT NULL,
  `department` varchar(120) NOT NULL DEFAULT '',
  `org_group` enum('board','leadership','dept','staff') NOT NULL DEFAULT 'staff',
  `reports_to_employee_id` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(190) DEFAULT NULL,
  `emergency_contact_number` varchar(50) DEFAULT NULL,
  `photo_url` varchar(500) DEFAULT NULL,
  `signature_url` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_employee_id_unique` (`employee_id`),
  KEY `employees_department_index` (`department`),
  KEY `employees_reports_to_employee_id_index` (`reports_to_employee_id`),
  CONSTRAINT `employees_reports_to_employee_id_foreign` FOREIGN KEY (`reports_to_employee_id`) REFERENCES `employees` (`employee_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` (`id`, `employee_id`, `name`, `position`, `department`, `org_group`, `reports_to_employee_id`, `address`, `emergency_contact_name`, `emergency_contact_number`, `photo_url`, `signature_url`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES (1,'OJT-001','Sample Manager','Demo Administrator','Operations','leadership',NULL,'','','','uploads/employees/93ee062043f273e6f1de7bc7ec46ac48.jpg',NULL,'active',NULL,'2026-12-20 08:02:56','2026-12-24 03:20:56'),(2,'OJT-002','Sample Employee','Demo Staff','Operations','staff','OJT-001','','','','uploads/employees/6dd7b08a9e43e084f163d43e30a4241d.jpg',NULL,'active',NULL,'2026-12-20 08:02:56','2026-12-24 03:21:13'),(5,'test','test','test','test','staff',NULL,'','','','uploads/employees/2b7c47b7d4b92e6b2eb7914b91f7a056.jpg','','active',NULL,'2026-12-24 03:18:06','2026-12-24 03:21:23');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery_images`
--

DROP TABLE IF EXISTS `gallery_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery_images` (
  `id` varchar(80) NOT NULL,
  `title` varchar(190) NOT NULL,
  `location` varchar(190) NOT NULL DEFAULT '',
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_hero` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `gallery_images_sort_order_index` (`sort_order`),
  KEY `gallery_images_is_published_index` (`is_published`),
  KEY `gallery_images_is_featured_index` (`is_featured`),
  KEY `gallery_images_is_hero_index` (`is_hero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_images`
--

LOCK TABLES `gallery_images` WRITE;
/*!40000 ALTER TABLE `gallery_images` DISABLE KEYS */;
INSERT INTO `gallery_images` (`id`, `title`, `location`, `image_url`, `alt_text`, `sort_order`, `is_featured`, `is_hero`, `is_published`, `created_at`, `updated_at`) VALUES ('gallery-19af90930ad3e388b8ea3d69','technoshine logo','','uploads/gallery/acc275a303a0d2973754edea78ae0ec2.jpg','technoshine logo',2,0,0,1,'2026-12-24 03:12:29','2026-12-24 03:12:29'),('ojt-gallery-1','OJT Sample Gallery','Demo Project','uploads/gallery/be64234328086ec6c56d2ff91cfad988.jpg','OJT sample image',1,0,0,1,'2026-12-20 08:02:56','2026-12-24 03:14:28');
/*!40000 ALTER TABLE `gallery_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_images`
--

DROP TABLE IF EXISTS `service_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_slug` varchar(190) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `alt_text` varchar(255) NOT NULL DEFAULT '',
  `caption` varchar(190) NOT NULL DEFAULT '',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_images_service_slug_sort_order_unique` (`service_slug`,`sort_order`),
  KEY `service_images_service_slug_index` (`service_slug`),
  CONSTRAINT `service_images_service_slug_foreign` FOREIGN KEY (`service_slug`) REFERENCES `service_pages` (`slug`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_images`
--

LOCK TABLES `service_images` WRITE;
/*!40000 ALTER TABLE `service_images` DISABLE KEYS */;
INSERT INTO `service_images` (`id`, `service_slug`, `image_url`, `alt_text`, `caption`, `sort_order`, `created_at`, `updated_at`) VALUES (1,'demo-service','uploads/services/fa16927ac018b3cea8622314f3d04bb9.jpg','OJT service example','Sample service image',1,'2026-12-20 08:02:56','2026-12-24 02:59:28'),(14,'demo-service','uploads/services/cb0264970abede7c54c7a2f9e2da4ce4.jpg','technoshine','technoshine',2,'2026-12-24 03:09:40','2026-12-24 03:09:40'),(15,'tiles','images/client-images/gallery-12.jpg','Cleaned tile surface showcase','Cleaned tile surface',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(16,'tiles','images/client-images/gallery-10.jpg','Detailed tile cleaning showcase','Detailed tile cleaning',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(17,'tiles','images/before-after/after-5.jpg','Finished tile cleaning result','Finished tile cleaning result',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(18,'marble-polishing','images/client-images/gallery-1.jpg','Polished marble floor showcase','Polished marble floor',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(19,'marble-polishing','images/client-images/gallery-2.jpg','Restored marble hallway showcase','Restored marble hallway',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(20,'marble-polishing','images/client-images/gallery-3.jpg','Cleaned marble lobby showcase','Cleaned marble lobby',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(21,'marble-polishing','images/before-after/after-1.jpeg','Finished marble polishing result','Finished polish result',4,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(22,'crack-chip-repair','images/client-images/gallery-9.jpg','Stone repair detail showcase','Stone repair detail',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(23,'crack-chip-repair','images/client-images/gallery-10.jpg','Cleaned stone surface after repair','Cleaned repair area',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(24,'crack-chip-repair','images/before-after/after-2.jpg','Finished crack and chip repair result','Finished repair result',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(25,'stone-restoration','images/client-images/gallery-3.jpg','Restored natural stone floor showcase','Restored stone floor',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(26,'stone-restoration','images/client-images/gallery-12.jpg','Cleaned stone surface showcase','Cleaned stone surface',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(27,'stone-restoration','images/client-images/gallery-14.jpg','Refinished stone floor showcase','Refinished floor area',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(28,'sealing-protection','images/client-images/gallery-12.jpg','Protected polished floor showcase','Protected polished floor',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(29,'sealing-protection','images/client-images/gallery-15.jpg','Sealed stone surface showcase','Sealed stone surface',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(30,'sealing-protection','images/before-after/after-5.jpg','Finished sealing protection result','Finished sealing result',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(31,'granite-care','images/client-images/gallery-11.jpg','Cleaned granite surface showcase','Cleaned granite surface',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(32,'granite-care','images/client-images/gallery-10.jpg','Granite detail cleaning showcase','Granite detail cleaning',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(33,'granite-care','images/before-after/after-4.jpg','Finished granite care result','Finished granite result',3,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(34,'terrazzo-polishing','images/client-images/gallery-13.jpg','Polished terrazzo floor showcase','Polished terrazzo floor',1,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(35,'terrazzo-polishing','images/client-images/gallery-14.jpg','Cleaned terrazzo surface showcase','Cleaned terrazzo surface',2,'2026-12-24 03:16:34','2026-12-24 03:16:34'),(36,'terrazzo-polishing','images/before-after/after-6.jpg','Finished terrazzo polishing result','Finished terrazzo result',3,'2026-12-24 03:16:34','2026-12-24 03:16:34');
/*!40000 ALTER TABLE `service_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_pages`
--

DROP TABLE IF EXISTS `service_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(190) NOT NULL,
  `title` varchar(190) NOT NULL,
  `summary` text NOT NULL,
  `hero_image_url` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_pages`
--

LOCK TABLES `service_pages` WRITE;
/*!40000 ALTER TABLE `service_pages` DISABLE KEYS */;
INSERT INTO `service_pages` (`id`, `slug`, `title`, `summary`, `hero_image_url`, `created_at`, `updated_at`) VALUES (1,'demo-service','Demo Service','Sample service page for OJT practice.','images/ojt/demo-service.jpg','2026-12-20 08:02:56','2026-12-20 08:02:56'),(2,'tiles','Tiles Cleaning','Professional cleaning and stain treatment for ceramic, porcelain, and other tile surfaces.','images/services/tiles-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(3,'marble-polishing','Marble Polishing','Diamond-grade polishing that revives dull, scratched marble to a mirror-finish brilliance.','images/services/marble-polishing-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(4,'crack-chip-repair','Crack & Chip Repair','Expert structural repair of cracks, chips, and fractures using color-matched stone epoxies.','images/services/crack-chip-repair-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(5,'stone-restoration','Stone Restoration','Full-cycle restoration for marble, granite, travertine, limestone, terrazzo, and other natural stone surfaces.','images/services/stone-restoration-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(6,'sealing-protection','Sealing & Protection','Premium penetrating sealers that guard against staining, etching, and moisture ingress.','images/services/sealing-protection-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(7,'granite-care','Granite Care','Professional cleaning, refinishing, and protection for granite floors, counters, walls, and feature areas.','images/services/granite-care-hero.jpg','2026-12-24 03:16:34','2026-12-24 03:16:34'),(8,'terrazzo-polishing','Terrazzo Polishing','Restoration and shine recovery for terrazzo surfaces in residential, retail, hotel, and commercial spaces.','images/services/terrazzo-polishing-hero.png','2026-12-24 03:16:34','2026-12-24 03:16:34');
/*!40000 ALTER TABLE `service_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `remember_me` tinyint(1) NOT NULL DEFAULT 0,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sessions_token_hash_unique` (`token_hash`),
  KEY `sessions_user_id_index` (`user_id`),
  CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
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
-- Table structure for table `social_reels`
--

DROP TABLE IF EXISTS `social_reels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `social_reels` (
  `id` varchar(80) NOT NULL,
  `title` varchar(190) NOT NULL,
  `href` varchar(500) NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `social_reels_sort_order_index` (`sort_order`),
  KEY `social_reels_is_published_index` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_reels`
--

LOCK TABLES `social_reels` WRITE;
/*!40000 ALTER TABLE `social_reels` DISABLE KEYS */;
INSERT INTO `social_reels` (`id`, `title`, `href`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES ('ojt-reel-1','OJT Sample Reel','https://example.com/reel/demo',2,1,'2026-12-20 08:02:56','2026-12-23 15:17:29'),('reel-1798035032946-qib2s7','The primary key cannot be changed.','https://www.facebook.com/reel/1932541061489780',1,1,'2026-12-23 14:10:40','2026-12-23 15:17:29');
/*!40000 ALTER TABLE `social_reels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `name` varchar(120) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor','superadmin','product_manager','product_encoder','viewer') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `email`, `name`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES (1,'ojt-admin@example.test',NULL,'$2y$10$i8FfnFfm8gIxGv6YRvj7Tu4YL0bswzc2LhSpRuSKtAf.ZwmTh1DmS','admin','2026-12-20 08:02:56','2026-12-27 08:13:58'),(2,'ojt-editor@example.test',NULL,'$2y$10$i8FfnFfm8gIxGv6YRvj7Tu4YL0bswzc2LhSpRuSKtAf.ZwmTh1DmS','editor','2026-12-23 15:03:09','2026-12-27 08:13:58'),(3,'jake@technoshineph.com',NULL,'$2y$10$i8FfnFfm8gIxGv6YRvj7Tu4YL0bswzc2LhSpRuSKtAf.ZwmTh1DmS','admin','2026-12-23 15:11:55','2026-12-27 08:13:58'),(4,'james@technoshineph.com',NULL,'$2y$10$i8FfnFfm8gIxGv6YRvj7Tu4YL0bswzc2LhSpRuSKtAf.ZwmTh1DmS','editor','2026-12-23 15:13:24','2026-12-27 08:13:58'),(5,'superadmin@technoshineph.com',NULL,'$2y$10$i8FfnFfm8gIxGv6YRvj7Tu4YL0bswzc2LhSpRuSKtAf.ZwmTh1DmS','superadmin','2026-12-26 06:51:30','2026-12-27 08:13:58');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitor_events`
--

DROP TABLE IF EXISTS `visitor_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `visitor_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_id` varchar(80) NOT NULL,
  `visit_id` varchar(80) NOT NULL,
  `event_type` enum('page_view','heartbeat') NOT NULL DEFAULT 'page_view',
  `path` varchar(500) NOT NULL DEFAULT '/',
  `device_type` enum('desktop','mobile','tablet','unknown') NOT NULL DEFAULT 'unknown',
  `user_agent_hash` char(64) DEFAULT NULL,
  `occurred_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `visitor_events_occurred_at_index` (`occurred_at`),
  KEY `visitor_events_visit_id_index` (`visit_id`),
  KEY `visitor_events_event_type_index` (`event_type`),
  KEY `visitor_events_device_type_index` (`device_type`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitor_events`
--

LOCK TABLES `visitor_events` WRITE;
/*!40000 ALTER TABLE `visitor_events` DISABLE KEYS */;
INSERT INTO `visitor_events` (`id`, `visitor_id`, `visit_id`, `event_type`, `path`, `device_type`, `user_agent_hash`, `occurred_at`) VALUES (1,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','page_view','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:01:34'),(2,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:01:35'),(6,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:02:04'),(7,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:02:13'),(8,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:02:16'),(9,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:02:35'),(10,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:03:05'),(11,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:12'),(12,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/services','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:16'),(13,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/gallery','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:32'),(14,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:03:35'),(15,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','heartbeat','/gallery','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:42'),(16,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/gallery','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:45'),(17,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','page_view','/gallery','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:03:57'),(18,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:04:04'),(19,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:04:35'),(20,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:05:05'),(21,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:05:35'),(22,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:06:04'),(23,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:06:34'),(24,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:07:05'),(25,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:07:35'),(26,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:08:05'),(27,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:08:34'),(28,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:09:04'),(29,'1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','c67fe0a4-3874-4515-807f-dac4921802dc','heartbeat','/gallery','desktop','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:09:17'),(30,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:09:34'),(31,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:10:05'),(32,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:10:35'),(33,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:11:05'),(34,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:11:35'),(35,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:12:04'),(36,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:12:35'),(37,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:13:04'),(38,'c337e884-fa66-4054-b999-cca007d4f773','289cae85-a867-4674-8c9b-bd730d25a734','heartbeat','/','desktop','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:13:34');
/*!40000 ALTER TABLE `visitor_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitor_sessions`
--

DROP TABLE IF EXISTS `visitor_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `visitor_sessions` (
  `visitor_id` varchar(80) NOT NULL,
  `last_path` varchar(500) NOT NULL DEFAULT '/',
  `user_agent_hash` char(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`visitor_id`),
  KEY `visitor_sessions_last_seen_index` (`last_seen_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitor_sessions`
--

LOCK TABLES `visitor_sessions` WRITE;
/*!40000 ALTER TABLE `visitor_sessions` DISABLE KEYS */;
INSERT INTO `visitor_sessions` (`visitor_id`, `last_path`, `user_agent_hash`, `created_at`, `last_seen_at`) VALUES ('1cee36e6-c16a-4e59-8f78-a0bb6448e5c5','/gallery','20512c94cc201a32f11ab896e8577a153810a7580da4a237a68fcea69117088f','2026-12-27 08:01:35','2026-12-27 08:09:17'),('c337e884-fa66-4054-b999-cca007d4f773','/','2f7e6b23e139b8f924cac80d9b197797ab4a95a649b96dd4d1324fb94ab9111a','2026-12-27 08:01:34','2026-12-27 08:13:34');
/*!40000 ALTER TABLE `visitor_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'technosh_data_ojt_clean_export'
--

--
-- Dumping routines for database 'technosh_data_ojt_clean_export'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-27 16:13:58
