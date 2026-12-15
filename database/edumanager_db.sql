-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: edumanager_db
-- ------------------------------------------------------
-- Server version	8.0.42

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

--
-- Table structure for table `admin_activities`
--

DROP TABLE IF EXISTS `admin_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `admin_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(520) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_activities_admin_id_foreign` (`admin_id`),
  CONSTRAINT `admin_activities_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_activities`
--

LOCK TABLES `admin_activities` WRITE;
/*!40000 ALTER TABLE `admin_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `admin_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_records`
--

DROP TABLE IF EXISTS `attendance_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `recorded_by_lecturer_id` bigint unsigned DEFAULT NULL,
  `session_date` date NOT NULL,
  `session_number` int NOT NULL DEFAULT '1',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Có mặt',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_records_student_id_foreign` (`student_id`),
  KEY `attendance_records_section_id_foreign` (`section_id`),
  KEY `attendance_records_recorded_by_lecturer_id_foreign` (`recorded_by_lecturer_id`),
  CONSTRAINT `attendance_records_recorded_by_lecturer_id_foreign` FOREIGN KEY (`recorded_by_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendance_records_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_records`
--

LOCK TABLES `attendance_records` WRITE;
/*!40000 ALTER TABLE `attendance_records` DISABLE KEYS */;
INSERT INTO `attendance_records` VALUES (1,1,1,NULL,'2026-09-02',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,1,1,NULL,'2026-09-09',2,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,1,1,NULL,'2026-09-16',3,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,1,3,NULL,'2026-09-04',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,1,3,NULL,'2026-09-11',2,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,1,3,NULL,'2026-09-18',3,'Đi muộn','Đến muộn 10 phút','2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,1,5,NULL,'2026-09-05',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,1,5,NULL,'2026-09-12',2,'Vắng mặt','Nghỉ có phép','2026-12-12 13:33:40','2026-12-12 13:33:40'),(9,1,5,NULL,'2026-09-19',3,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(10,1,6,NULL,'2026-09-02',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(11,1,6,NULL,'2026-09-09',2,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(12,1,6,NULL,'2026-09-16',3,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(13,1,7,NULL,'2026-09-03',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(14,1,7,NULL,'2026-09-10',2,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(15,1,7,NULL,'2026-09-17',3,'Vắng mặt','Nghỉ ốm','2026-12-12 13:33:40','2026-12-12 13:33:40'),(16,1,11,NULL,'2026-09-02',1,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(17,1,11,NULL,'2026-09-09',2,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(18,1,11,NULL,'2026-09-16',3,'Có mặt',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `attendance_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-17ba0791499db908433b80f37c5fbc89b870084b','i:1;',1797088739),('laravel-cache-17ba0791499db908433b80f37c5fbc89b870084b:timer','i:1797088739;',1797088739),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1797312067),('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1797312067;',1797312067),('laravel-cache-roster:project:v5:1df5fe8e69340f87057dc60246974911','O:26:\"Laravel\\Roster\\ProjectScan\":10:{s:8:\"basePath\";s:36:\"C:\\Users\\Lenovo\\Projects\\EduManager\\\";s:3:\"php\";O:35:\"Laravel\\Roster\\Ecosystems\\Ecosystem\":2:{s:9:\"\0*\0byName\";a:117:{s:10:\"brick/math\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"brick/math\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";E:43:\"Laravel\\Roster\\Enums\\PackageSource:Composer\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\brick\\math\";}s:31:\"carbonphp/carbon-doctrine-types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"carbonphp/carbon-doctrine-types\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:74:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\carbonphp\\carbon-doctrine-types\";}s:23:\"dflydev/dot-access-data\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"dflydev/dot-access-data\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\dflydev\\dot-access-data\";}s:18:\"doctrine/inflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"doctrine/inflector\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\doctrine\\inflector\";}s:14:\"doctrine/lexer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"doctrine/lexer\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\doctrine\\lexer\";}s:29:\"dragonmantank/cron-expression\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"dragonmantank/cron-expression\";s:10:\"\0*\0version\";s:5:\"3.6.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\dragonmantank\\cron-expression\";}s:23:\"egulias/email-validator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"egulias/email-validator\";s:10:\"\0*\0version\";s:5:\"4.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\egulias\\email-validator\";}s:18:\"fruitcake/php-cors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"fruitcake/php-cors\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\fruitcake\\php-cors\";}s:27:\"graham-campbell/result-type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"graham-campbell/result-type\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\graham-campbell\\result-type\";}s:17:\"guzzlehttp/guzzle\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"guzzlehttp/guzzle\";s:10:\"\0*\0version\";s:5:\"8.5.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\guzzlehttp\\guzzle\";}s:19:\"guzzlehttp/promises\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"guzzlehttp/promises\";s:10:\"\0*\0version\";s:5:\"3.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\guzzlehttp\\promises\";}s:15:\"guzzlehttp/psr7\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"guzzlehttp/psr7\";s:10:\"\0*\0version\";s:5:\"3.5.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\guzzlehttp\\psr7\";}s:23:\"guzzlehttp/uri-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"guzzlehttp/uri-template\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\guzzlehttp\\uri-template\";}s:17:\"laravel/framework\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"laravel/framework\";s:10:\"\0*\0version\";s:7:\"13.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^13.17\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\framework\";}s:15:\"laravel/prompts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"laravel/prompts\";s:10:\"\0*\0version\";s:6:\"0.3.27\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\prompts\";}s:28:\"laravel/serializable-closure\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"laravel/serializable-closure\";s:10:\"\0*\0version\";s:5:\"2.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\serializable-closure\";}s:14:\"laravel/tinker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/tinker\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.0\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\tinker\";}s:17:\"league/commonmark\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"league/commonmark\";s:10:\"\0*\0version\";s:6:\"2.10.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\commonmark\";}s:13:\"league/config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"league/config\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\config\";}s:16:\"league/flysystem\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"league/flysystem\";s:10:\"\0*\0version\";s:6:\"3.36.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\flysystem\";}s:22:\"league/flysystem-local\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"league/flysystem-local\";s:10:\"\0*\0version\";s:6:\"3.35.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\flysystem-local\";}s:26:\"league/mime-type-detection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"league/mime-type-detection\";s:10:\"\0*\0version\";s:6:\"1.17.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\mime-type-detection\";}s:10:\"league/uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"league/uri\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\uri\";}s:21:\"league/uri-interfaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"league/uri-interfaces\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\league\\uri-interfaces\";}s:15:\"monolog/monolog\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"monolog/monolog\";s:10:\"\0*\0version\";s:6:\"3.13.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\monolog\\monolog\";}s:13:\"nesbot/carbon\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"nesbot/carbon\";s:10:\"\0*\0version\";s:6:\"3.15.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nesbot\\carbon\";}s:12:\"nette/schema\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"nette/schema\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nette\\schema\";}s:11:\"nette/utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"nette/utils\";s:10:\"\0*\0version\";s:5:\"4.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nette\\utils\";}s:16:\"nikic/php-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"nikic/php-parser\";s:10:\"\0*\0version\";s:5:\"5.9.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nikic\\php-parser\";}s:19:\"nunomaduro/termwind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"nunomaduro/termwind\";s:10:\"\0*\0version\";s:5:\"2.4.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nunomaduro\\termwind\";}s:19:\"phpoption/phpoption\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpoption/phpoption\";s:10:\"\0*\0version\";s:6:\"1.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpoption\\phpoption\";}s:9:\"psr/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psr/clock\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\clock\";}s:13:\"psr/container\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"psr/container\";s:10:\"\0*\0version\";s:5:\"2.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\container\";}s:20:\"psr/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"psr/event-dispatcher\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\event-dispatcher\";}s:15:\"psr/http-client\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"psr/http-client\";s:10:\"\0*\0version\";s:5:\"1.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\http-client\";}s:16:\"psr/http-factory\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-factory\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\http-factory\";}s:16:\"psr/http-message\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-message\";s:10:\"\0*\0version\";s:3:\"2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\http-message\";}s:7:\"psr/log\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"psr/log\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\log\";}s:16:\"psr/simple-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/simple-cache\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psr\\simple-cache\";}s:9:\"psy/psysh\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psy/psysh\";s:10:\"\0*\0version\";s:7:\"0.12.24\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\psy\\psysh\";}s:17:\"ramsey/collection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"ramsey/collection\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\ramsey\\collection\";}s:11:\"ramsey/uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ramsey/uuid\";s:10:\"\0*\0version\";s:6:\"4.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\ramsey\\uuid\";}s:13:\"symfony/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"symfony/clock\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\clock\";}s:15:\"symfony/console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/console\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\console\";}s:20:\"symfony/css-selector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"symfony/css-selector\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\css-selector\";}s:29:\"symfony/deprecation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/deprecation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\deprecation-contracts\";}s:21:\"symfony/error-handler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/error-handler\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\error-handler\";}s:24:\"symfony/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"symfony/event-dispatcher\";s:10:\"\0*\0version\";s:6:\"7.4.17\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:67:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\event-dispatcher\";}s:34:\"symfony/event-dispatcher-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"symfony/event-dispatcher-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:77:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\event-dispatcher-contracts\";}s:14:\"symfony/finder\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/finder\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\finder\";}s:23:\"symfony/http-foundation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"symfony/http-foundation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\http-foundation\";}s:19:\"symfony/http-kernel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/http-kernel\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\http-kernel\";}s:14:\"symfony/mailer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/mailer\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\mailer\";}s:12:\"symfony/mime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/mime\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\mime\";}s:22:\"symfony/polyfill-ctype\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-ctype\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-ctype\";}s:30:\"symfony/polyfill-intl-grapheme\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"symfony/polyfill-intl-grapheme\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:73:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-intl-grapheme\";}s:25:\"symfony/polyfill-intl-idn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-intl-idn\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-intl-idn\";}s:32:\"symfony/polyfill-intl-normalizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"symfony/polyfill-intl-normalizer\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:75:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-intl-normalizer\";}s:25:\"symfony/polyfill-mbstring\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-mbstring\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-mbstring\";}s:22:\"symfony/polyfill-php80\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php80\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php80\";}s:22:\"symfony/polyfill-php82\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php82\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php82\";}s:22:\"symfony/polyfill-php83\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php83\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php83\";}s:22:\"symfony/polyfill-php84\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php84\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php84\";}s:22:\"symfony/polyfill-php85\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php85\";s:10:\"\0*\0version\";s:6:\"1.44.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php85\";}s:22:\"symfony/polyfill-php86\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php86\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-php86\";}s:21:\"symfony/polyfill-time\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-time\";s:10:\"\0*\0version\";s:6:\"1.42.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-time\";}s:21:\"symfony/polyfill-uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-uuid\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\polyfill-uuid\";}s:15:\"symfony/process\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/process\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\process\";}s:15:\"symfony/routing\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/routing\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\routing\";}s:25:\"symfony/service-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/service-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\service-contracts\";}s:14:\"symfony/string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/string\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\string\";}s:19:\"symfony/translation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/translation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\translation\";}s:29:\"symfony/translation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/translation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:72:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\translation-contracts\";}s:11:\"symfony/uid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"symfony/uid\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\uid\";}s:18:\"symfony/var-dumper\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"symfony/var-dumper\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\var-dumper\";}s:33:\"tijsverkoyen/css-to-inline-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"tijsverkoyen/css-to-inline-styles\";s:10:\"\0*\0version\";s:5:\"2.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:76:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\tijsverkoyen\\css-to-inline-styles\";}s:16:\"vlucas/phpdotenv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"vlucas/phpdotenv\";s:10:\"\0*\0version\";s:5:\"5.8.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\vlucas\\phpdotenv\";}s:19:\"voku/portable-ascii\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"voku/portable-ascii\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\voku\\portable-ascii\";}s:15:\"composer/semver\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"composer/semver\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\composer\\semver\";}s:14:\"fakerphp/faker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"fakerphp/faker\";s:10:\"\0*\0version\";s:6:\"1.24.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.23\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\fakerphp\\faker\";}s:11:\"filp/whoops\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"filp/whoops\";s:10:\"\0*\0version\";s:6:\"2.19.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\filp\\whoops\";}s:21:\"hamcrest/hamcrest-php\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"hamcrest/hamcrest-php\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\hamcrest\\hamcrest-php\";}s:22:\"laravel/agent-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"laravel/agent-detector\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\agent-detector\";}s:13:\"laravel/boost\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"laravel/boost\";s:10:\"\0*\0version\";s:6:\"2.11.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:1:\"*\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\boost\";}s:11:\"laravel/mcp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/mcp\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\mcp\";}s:12:\"laravel/pail\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pail\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.2.5\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\pail\";}s:11:\"laravel/pao\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/pao\";s:10:\"\0*\0version\";s:5:\"1.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.0.6\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\pao\";}s:12:\"laravel/pint\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pint\";s:10:\"\0*\0version\";s:6:\"1.32.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.27\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\pint\";}s:14:\"laravel/roster\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/roster\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\laravel\\roster\";}s:15:\"mockery/mockery\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"mockery/mockery\";s:10:\"\0*\0version\";s:6:\"1.6.15\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^1.6\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\mockery\\mockery\";}s:17:\"myclabs/deep-copy\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"myclabs/deep-copy\";s:10:\"\0*\0version\";s:6:\"1.14.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\myclabs\\deep-copy\";}s:20:\"nunomaduro/collision\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"nunomaduro/collision\";s:10:\"\0*\0version\";s:5:\"8.9.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^8.6\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\nunomaduro\\collision\";}s:18:\"orchestra/sidekick\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"orchestra/sidekick\";s:10:\"\0*\0version\";s:6:\"1.2.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\orchestra\\sidekick\";}s:16:\"phar-io/manifest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"phar-io/manifest\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phar-io\\manifest\";}s:15:\"phar-io/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phar-io/version\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phar-io\\version\";}s:25:\"phpunit/php-code-coverage\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-code-coverage\";s:10:\"\0*\0version\";s:6:\"12.5.8\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\php-code-coverage\";}s:25:\"phpunit/php-file-iterator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-file-iterator\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\php-file-iterator\";}s:19:\"phpunit/php-invoker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpunit/php-invoker\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\php-invoker\";}s:25:\"phpunit/php-text-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-text-template\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\php-text-template\";}s:17:\"phpunit/php-timer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"phpunit/php-timer\";s:10:\"\0*\0version\";s:5:\"8.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\php-timer\";}s:15:\"phpunit/phpunit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phpunit/phpunit\";s:10:\"\0*\0version\";s:7:\"12.5.45\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:8:\"^12.5.12\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\phpunit\\phpunit\";}s:20:\"sebastian/cli-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/cli-parser\";s:10:\"\0*\0version\";s:5:\"4.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\cli-parser\";}s:20:\"sebastian/comparator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/comparator\";s:10:\"\0*\0version\";s:5:\"7.1.8\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\comparator\";}s:20:\"sebastian/complexity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/complexity\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\complexity\";}s:14:\"sebastian/diff\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/diff\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\diff\";}s:21:\"sebastian/environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"sebastian/environment\";s:10:\"\0*\0version\";s:5:\"8.1.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\environment\";}s:18:\"sebastian/exporter\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"sebastian/exporter\";s:10:\"\0*\0version\";s:5:\"7.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\exporter\";}s:22:\"sebastian/global-state\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"sebastian/global-state\";s:10:\"\0*\0version\";s:5:\"8.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\global-state\";}s:23:\"sebastian/lines-of-code\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"sebastian/lines-of-code\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\lines-of-code\";}s:27:\"sebastian/object-enumerator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/object-enumerator\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\object-enumerator\";}s:26:\"sebastian/object-reflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"sebastian/object-reflector\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:69:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\object-reflector\";}s:27:\"sebastian/recursion-context\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/recursion-context\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:70:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\recursion-context\";}s:14:\"sebastian/type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/type\";s:10:\"\0*\0version\";s:5:\"6.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\type\";}s:17:\"sebastian/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"sebastian/version\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\sebastian\\version\";}s:28:\"staabm/side-effects-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"staabm/side-effects-detector\";s:10:\"\0*\0version\";s:5:\"1.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:71:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\staabm\\side-effects-detector\";}s:12:\"symfony/yaml\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/yaml\";s:10:\"\0*\0version\";s:6:\"7.4.26\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\symfony\\yaml\";}s:17:\"theseer/tokenizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"theseer/tokenizer\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\vendor\\theseer\\tokenizer\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:117:{i:0;r:5;i:1;r:13;i:2;r:21;i:3;r:29;i:4;r:37;i:5;r:45;i:6;r:53;i:7;r:61;i:8;r:69;i:9;r:77;i:10;r:85;i:11;r:93;i:12;r:101;i:13;r:109;i:14;r:117;i:15;r:125;i:16;r:133;i:17;r:141;i:18;r:149;i:19;r:157;i:20;r:165;i:21;r:173;i:22;r:181;i:23;r:189;i:24;r:197;i:25;r:205;i:26;r:213;i:27;r:221;i:28;r:229;i:29;r:237;i:30;r:245;i:31;r:253;i:32;r:261;i:33;r:269;i:34;r:277;i:35;r:285;i:36;r:293;i:37;r:301;i:38;r:309;i:39;r:317;i:40;r:325;i:41;r:333;i:42;r:341;i:43;r:349;i:44;r:357;i:45;r:365;i:46;r:373;i:47;r:381;i:48;r:389;i:49;r:397;i:50;r:405;i:51;r:413;i:52;r:421;i:53;r:429;i:54;r:437;i:55;r:445;i:56;r:453;i:57;r:461;i:58;r:469;i:59;r:477;i:60;r:485;i:61;r:493;i:62;r:501;i:63;r:509;i:64;r:517;i:65;r:525;i:66;r:533;i:67;r:541;i:68;r:549;i:69;r:557;i:70;r:565;i:71;r:573;i:72;r:581;i:73;r:589;i:74;r:597;i:75;r:605;i:76;r:613;i:77;r:621;i:78;r:629;i:79;r:637;i:80;r:645;i:81;r:653;i:82;r:661;i:83;r:669;i:84;r:677;i:85;r:685;i:86;r:693;i:87;r:701;i:88;r:709;i:89;r:717;i:90;r:725;i:91;r:733;i:92;r:741;i:93;r:749;i:94;r:757;i:95;r:765;i:96;r:773;i:97;r:781;i:98;r:789;i:99;r:797;i:100;r:805;i:101;r:813;i:102;r:821;i:103;r:829;i:104;r:837;i:105;r:845;i:106;r:853;i:107;r:861;i:108;r:869;i:109;r:877;i:110;r:885;i:111;r:893;i:112;r:901;i:113;r:909;i:114;r:917;i:115;r:925;i:116;r:933;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:2:\"js\";O:37:\"Laravel\\Roster\\Ecosystems\\JsEcosystem\":3:{s:9:\"\0*\0byName\";a:6:{s:17:\"@tailwindcss/vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/vite\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";E:38:\"Laravel\\Roster\\Enums\\PackageSource:Npm\";s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\@tailwindcss\\vite\";}s:12:\"concurrently\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"concurrently\";s:10:\"\0*\0version\";s:6:\"10.0.3\";s:9:\"\0*\0source\";r:1066;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.0.3\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\concurrently\";}s:19:\"laravel-vite-plugin\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"laravel-vite-plugin\";s:10:\"\0*\0version\";s:3:\"3.1\";s:9:\"\0*\0source\";r:1066;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.1\";s:7:\"\0*\0path\";s:68:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\laravel-vite-plugin\";}s:11:\"tailwindcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"tailwindcss\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1066;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\tailwindcss\";}s:4:\"vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"vite\";s:10:\"\0*\0version\";s:5:\"8.0.0\";s:9:\"\0*\0source\";r:1066;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^8.0.0\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\vite\";}s:18:\"@laravel/multiplex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@laravel/multiplex\";s:10:\"\0*\0version\";s:5:\"0.4.1\";s:9:\"\0*\0source\";r:1066;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.4.1\";s:7:\"\0*\0path\";s:67:\"C:\\Users\\Lenovo\\Projects\\EduManager\\node_modules\\@laravel\\multiplex\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:6:{i:0;r:1063;i:1;r:1071;i:2;r:1079;i:3;r:1087;i:4;r:1095;i:5;r:1103;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"\0*\0packageManager\";N;}s:6:\"stacks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:1:{i:0;E:32:\"Laravel\\Roster\\Enums\\Stack:Blade\";}}s:21:\"browserTestFrameworks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:9:\"frontends\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:6:\"agents\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:2:{i:0;E:37:\"Laravel\\Roster\\Enums\\Agent:ClaudeCode\";i:1;E:32:\"Laravel\\Roster\\Enums\\Agent:Codex\";}}s:7:\"editors\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:17:\"minimumPhpVersion\";s:3:\"8.3\";s:10:\"starterKit\";N;}',1797273433);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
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
-- Table structure for table `campus_holidays`
--

DROP TABLE IF EXISTS `campus_holidays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `campus_holidays` (
  `closed_on` date NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`closed_on`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `campus_holidays_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campus_holidays`
--

LOCK TABLES `campus_holidays` WRITE;
/*!40000 ALTER TABLE `campus_holidays` DISABLE KEYS */;
/*!40000 ALTER TABLE `campus_holidays` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_prerequisites`
--

DROP TABLE IF EXISTS `course_prerequisites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_prerequisites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `prerequisite_course_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_prerequisites_course_id_prerequisite_course_id_unique` (`course_id`,`prerequisite_course_id`),
  KEY `course_prerequisites_prerequisite_course_id_foreign` (`prerequisite_course_id`),
  CONSTRAINT `course_prerequisites_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_prerequisites_prerequisite_course_id_foreign` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_prerequisites`
--

LOCK TABLES `course_prerequisites` WRITE;
/*!40000 ALTER TABLE `course_prerequisites` DISABLE KEYS */;
INSERT INTO `course_prerequisites` VALUES (1,2,1,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,4,3,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,6,5,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,7,5,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,9,8,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,10,1,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,11,10,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,12,11,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(9,14,2,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(10,15,14,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(11,20,19,'2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `course_prerequisites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_sections`
--

DROP TABLE IF EXISTS `course_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `semester_id` bigint unsigned NOT NULL,
  `lecturer_id` bigint unsigned DEFAULT NULL,
  `section_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL DEFAULT '40',
  `current_enrollment` int NOT NULL DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang mở',
  `grade_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa nhập',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `section_type` enum('regular','requested') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular' COMMENT 'Thường hoặc nguyện vọng',
  `session_count` smallint unsigned NOT NULL DEFAULT '15' COMMENT 'Số buổi học, không gồm thi',
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_sections_section_code_unique` (`section_code`),
  KEY `course_sections_course_id_foreign` (`course_id`),
  KEY `course_sections_semester_id_foreign` (`semester_id`),
  KEY `course_sections_lecturer_id_foreign` (`lecturer_id`),
  KEY `idx_section_term_course` (`semester_id`,`course_id`,`section_type`),
  CONSTRAINT `course_sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_sections_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `course_sections_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_session_count` CHECK ((`session_count` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_sections`
--

LOCK TABLES `course_sections` WRITE;
/*!40000 ALTER TABLE `course_sections` DISABLE KEYS */;
INSERT INTO `course_sections` VALUES (1,6,5,1,'WEB302.01',40,6,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(2,6,5,1,'WEB302.02',40,4,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(3,4,5,2,'DBI202.01',35,4,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(4,4,5,2,'DBI202.02',35,3,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(5,7,5,3,'UXD201.01',30,4,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(6,10,5,5,'ALG201.01',40,5,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(7,8,5,4,'NET301.01',40,4,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(8,11,5,7,'AI301.01',30,2,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(9,13,5,8,'OS201.01',40,3,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(10,14,5,5,'SE301.01',35,1,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(11,16,5,6,'MTH101.01',50,5,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(12,17,5,6,'MTH102.01',50,4,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(13,19,5,NULL,'ENG101.01',45,3,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(14,2,5,5,'INT102.01',40,1,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(15,20,5,NULL,'ENG201.01',30,0,'Đang mở','Đang nhập','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(16,5,4,1,'WEB301.01',40,4,'Đã đóng','Đã công bố','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(17,3,4,2,'DBI101.01',40,4,'Đã đóng','Đã công bố','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(18,1,4,5,'INT101.01',50,4,'Đã đóng','Đã công bố','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(19,16,4,6,'MTH101.02',50,4,'Đã đóng','Đã công bố','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15),(20,18,4,6,'MTH201.01',45,4,'Đã đóng','Đã công bố','2026-12-12 13:33:40','2026-12-12 13:33:40','regular',15);
/*!40000 ALTER TABLE `course_sections` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `calendar_section_update` BEFORE UPDATE ON `course_sections` FOR EACH ROW BEGIN
    IF NEW.session_count<OLD.session_count AND EXISTS(SELECT 1 FROM section_sessions WHERE section_id=OLD.id AND session_no>NEW.session_count) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Số buổi thấp hơn lịch đã xếp';
    END IF;
    IF (NEW.semester_id<>OLD.semester_id OR NEW.course_id<>OLD.course_id OR NEW.section_type<>OLD.section_type)
       AND (EXISTS(SELECT 1 FROM section_sessions WHERE section_id=OLD.id)
         OR EXISTS(SELECT 1 FROM enrollments WHERE section_id=OLD.id AND status='Đã đăng ký')) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không đổi kỳ, môn hoặc loại lớp khi đã có lịch hoặc đăng ký';
    END IF;
    IF NOT(NEW.lecturer_id<=>OLD.lecturer_id) AND NEW.lecturer_id IS NOT NULL AND EXISTS(
        SELECT 1 FROM section_sessions a JOIN section_sessions b ON a.section_id<>b.section_id
            AND a.starts_at<b.ends_at AND b.starts_at<a.ends_at
        JOIN course_sections c ON c.id=b.section_id AND c.status<>'Đã hủy'
        WHERE a.section_id=OLD.id AND c.lecturer_id=NEW.lecturer_id AND a.status='scheduled' AND b.status='scheduled'
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Giảng viên đã có lịch trong ca này';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `credits` int NOT NULL DEFAULT '3',
  `course_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Học phần chuyên ngành',
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Khoa Công nghệ thông tin',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang sử dụng',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_course_code_unique` (`course_code`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'INT101','Nhập môn Lập trình',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,'INT102','Lập trình hướng đối tượng',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,'DBI101','Nhập môn Cơ sở dữ liệu',2,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,'DBI202','Cơ sở dữ liệu nâng cao',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,'WEB301','Phát triển Web cơ bản',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,'WEB302','Lập trình Web',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,'UXD201','Thiết kế giao diện người dùng',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,'NET301','Mạng máy tính',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(9,'NET401','An toàn mạng',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(10,'ALG201','Cấu trúc dữ liệu và Giải thuật',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(11,'AI301','Trí tuệ nhân tạo',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(12,'ML401','Học máy',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(13,'OS201','Hệ điều hành',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(14,'SE301','Công nghệ phần mềm',3,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(15,'PRJ401','Đồ án tốt nghiệp',5,'Học phần chuyên ngành','Khoa Công nghệ Thông tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(16,'MTH101','Giải tích 1',4,'Học phần chuyên ngành','Khoa Toán – Tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(17,'MTH102','Đại số tuyến tính',3,'Học phần chuyên ngành','Khoa Toán – Tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(18,'MTH201','Xác suất – Thống kê',3,'Học phần chuyên ngành','Khoa Toán – Tin',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(19,'ENG101','Tiếng Anh cơ bản 1',3,'Học phần chuyên ngành','Khoa Ngoại ngữ',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(20,'ENG201','Tiếng Anh chuyên ngành CNTT',2,'Học phần chuyên ngành','Khoa Ngoại ngữ',NULL,'Đang sử dụng','2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `registration_period_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đã đăng ký',
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `canceled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `study_type` enum('regular','retake','improvement') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
  `previous_grade_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_student_id_section_id_unique` (`student_id`,`section_id`),
  KEY `enrollments_section_id_foreign` (`section_id`),
  KEY `enrollments_registration_period_id_foreign` (`registration_period_id`),
  KEY `fk_enrollment_prior_grade` (`previous_grade_id`),
  KEY `idx_enrollment_section_status` (`section_id`,`status`,`student_id`),
  CONSTRAINT `enrollments_registration_period_id_foreign` FOREIGN KEY (`registration_period_id`) REFERENCES `registration_periods` (`id`) ON DELETE SET NULL,
  CONSTRAINT `enrollments_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_enrollment_prior_grade` FOREIGN KEY (`previous_grade_id`) REFERENCES `grades` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollments`
--

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
INSERT INTO `enrollments` VALUES (1,1,1,1,'Đã đăng ký','2026-08-05 02:00:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(2,1,3,1,'Đã đăng ký','2026-08-05 02:01:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(3,1,5,1,'Đã đăng ký','2026-08-05 02:02:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(4,1,6,1,'Đã đăng ký','2026-08-05 02:03:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(5,1,7,1,'Đã đăng ký','2026-08-05 02:04:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(6,1,11,1,'Đã đăng ký','2026-08-05 02:05:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(7,2,1,1,'Đã đăng ký','2026-08-05 02:10:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(8,2,4,1,'Đã đăng ký','2026-08-05 02:11:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(9,2,6,1,'Đã đăng ký','2026-08-05 02:12:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(10,2,9,1,'Đã đăng ký','2026-08-05 02:13:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(11,2,12,1,'Đã đăng ký','2026-08-05 02:14:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(12,2,13,1,'Đã đăng ký','2026-08-05 02:15:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(13,3,2,1,'Đã đăng ký','2026-08-05 02:20:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(14,3,3,1,'Đã đăng ký','2026-08-05 02:21:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(15,3,7,1,'Đã đăng ký','2026-08-05 02:22:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(16,3,8,1,'Đã đăng ký','2026-08-05 02:23:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(17,3,11,1,'Đã đăng ký','2026-08-05 02:24:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(18,3,12,1,'Đã đăng ký','2026-08-05 02:25:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(19,4,1,1,'Đã đăng ký','2026-08-05 02:30:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(20,4,5,1,'Đã đăng ký','2026-08-05 02:31:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(21,4,6,1,'Đã đăng ký','2026-08-05 02:32:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(22,4,10,1,'Đã đăng ký','2026-08-05 02:33:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(23,4,11,1,'Đã đăng ký','2026-08-05 02:34:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(24,5,2,1,'Đã đăng ký','2026-08-05 02:40:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(25,5,4,1,'Đã đăng ký','2026-08-05 02:41:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(26,5,7,1,'Đã đăng ký','2026-08-05 02:42:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(27,5,9,1,'Đã đăng ký','2026-08-05 02:43:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(28,5,13,1,'Đã đăng ký','2026-08-05 02:44:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(29,5,14,1,'Đã đăng ký','2026-08-05 02:45:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(30,6,1,1,'Đã đăng ký','2026-08-06 03:00:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(31,6,3,1,'Đã đăng ký','2026-08-06 03:01:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(32,6,6,1,'Đã đăng ký','2026-08-06 03:02:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(33,6,11,1,'Đã đăng ký','2026-08-06 03:03:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(34,7,2,1,'Đã đăng ký','2026-08-06 03:10:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(35,7,4,1,'Đã đăng ký','2026-08-06 03:11:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(36,7,5,1,'Đã đăng ký','2026-08-06 03:12:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(37,7,12,1,'Đã đăng ký','2026-08-06 03:13:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(38,8,1,1,'Đã đăng ký','2026-08-06 03:20:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(39,8,3,1,'Đã đăng ký','2026-08-06 03:21:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(40,8,7,1,'Đã đăng ký','2026-08-06 03:22:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(41,8,11,1,'Đã đăng ký','2026-08-06 03:23:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(42,9,2,1,'Đã đăng ký','2026-08-06 03:30:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(43,9,5,1,'Đã đăng ký','2026-08-06 03:31:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(44,9,9,1,'Đã đăng ký','2026-08-06 03:32:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(45,9,13,1,'Đã đăng ký','2026-08-06 03:33:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(46,10,1,1,'Đã đăng ký','2026-08-06 03:40:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(47,10,6,1,'Đã đăng ký','2026-08-06 03:41:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(48,10,8,1,'Đã đăng ký','2026-08-06 03:42:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(49,10,12,1,'Đã đăng ký','2026-08-06 03:43:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(50,1,16,3,'Đã đăng ký','2026-01-02 01:00:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(51,1,17,3,'Đã đăng ký','2026-01-02 01:01:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(52,1,18,3,'Đã đăng ký','2026-01-02 01:02:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(53,1,19,3,'Đã đăng ký','2026-01-02 01:03:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(54,1,20,3,'Đã đăng ký','2026-01-02 01:04:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(55,2,16,3,'Đã đăng ký','2026-01-02 01:10:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(56,2,17,3,'Đã đăng ký','2026-01-02 01:11:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(57,2,18,3,'Đã đăng ký','2026-01-02 01:12:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(58,2,20,3,'Đã đăng ký','2026-01-02 01:13:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(59,3,16,3,'Đã đăng ký','2026-01-02 01:20:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(60,3,18,3,'Đã đăng ký','2026-01-02 01:21:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(61,3,19,3,'Đã đăng ký','2026-01-02 01:22:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(62,4,17,3,'Đã đăng ký','2026-01-02 01:30:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(63,4,18,3,'Đã đăng ký','2026-01-02 01:31:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(64,4,19,3,'Đã đăng ký','2026-01-02 01:32:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(65,4,20,3,'Đã đăng ký','2026-01-02 01:33:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(66,5,16,3,'Đã đăng ký','2026-01-02 01:40:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(67,5,17,3,'Đã đăng ký','2026-01-02 01:41:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(68,5,19,3,'Đã đăng ký','2026-01-02 01:42:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL),(69,5,20,3,'Đã đăng ký','2026-01-02 01:43:00',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','regular',NULL);
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `study_enrollment_insert` BEFORE INSERT ON `enrollments` FOR EACH ROW BEGIN
    DECLARE v_type VARCHAR(16);
    DECLARE v_grade BIGINT UNSIGNED;
    IF NEW.status='Đã đăng ký' THEN
        CALL edu_check_enrollment(NEW.student_id,NEW.section_id,v_type,v_grade);
        SET NEW.study_type=v_type,NEW.previous_grade_id=v_grade;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `study_enrollment_update` BEFORE UPDATE ON `enrollments` FOR EACH ROW BEGIN
    DECLARE v_type VARCHAR(16);
    DECLARE v_grade BIGINT UNSIGNED;
    IF NEW.status='Đã đăng ký' AND (OLD.status<>NEW.status OR NEW.student_id<>OLD.student_id OR NEW.section_id<>OLD.section_id) THEN
        CALL edu_check_enrollment(NEW.student_id,NEW.section_id,v_type,v_grade);
        SET NEW.study_type=v_type,NEW.previous_grade_id=v_grade;
    ELSE
        SET NEW.study_type=OLD.study_type,NEW.previous_grade_id=OLD.previous_grade_id;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `grade_versions`
--

DROP TABLE IF EXISTS `grade_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grade_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `lecturer_id` bigint unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scores` json NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `grade_versions_lecturer_id_foreign` (`lecturer_id`),
  KEY `grade_versions_section_id_lecturer_id_id_index` (`section_id`,`lecturer_id`,`id`),
  CONSTRAINT `grade_versions_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grade_versions_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grade_versions`
--

LOCK TABLES `grade_versions` WRITE;
/*!40000 ALTER TABLE `grade_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `grade_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `grades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `attendance_score` decimal(4,2) DEFAULT NULL,
  `midterm_score` decimal(4,2) DEFAULT NULL,
  `final_exam_score` decimal(4,2) DEFAULT NULL,
  `final_score` decimal(4,2) DEFAULT NULL,
  `gpa_score` decimal(3,2) DEFAULT NULL,
  `letter_grade` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa công bố',
  `is_locked` tinyint(1) NOT NULL DEFAULT '0',
  `entered_by_lecturer_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grades_student_id_section_id_unique` (`student_id`,`section_id`),
  KEY `grades_section_id_foreign` (`section_id`),
  KEY `grades_entered_by_lecturer_id_foreign` (`entered_by_lecturer_id`),
  CONSTRAINT `grades_entered_by_lecturer_id_foreign` FOREIGN KEY (`entered_by_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `grades_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grades`
--

LOCK TABLES `grades` WRITE;
/*!40000 ALTER TABLE `grades` DISABLE KEYS */;
INSERT INTO `grades` VALUES (1,1,16,9.00,8.50,8.20,8.37,3.50,'B+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(2,1,17,9.50,8.00,8.00,8.15,3.50,'B+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(3,1,18,9.00,8.50,8.50,8.55,4.00,'A','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(4,1,19,8.50,7.50,7.00,7.30,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(5,1,20,8.00,7.00,7.50,7.40,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(6,2,16,8.50,7.50,7.00,7.30,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(7,2,17,9.00,8.00,7.50,7.80,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(8,2,18,8.00,7.00,6.50,6.80,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(9,2,20,7.50,6.50,7.00,6.90,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(10,3,16,7.00,6.50,6.00,6.25,2.00,'C','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(11,3,18,8.00,7.50,7.00,7.25,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(12,3,19,7.50,7.00,6.50,6.75,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(13,4,17,9.50,9.00,9.00,9.05,4.00,'A','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(14,4,18,9.00,8.50,9.50,9.15,4.00,'A','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(15,4,19,8.50,8.00,8.00,8.05,3.50,'B+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(16,4,20,9.00,8.50,8.50,8.55,4.00,'A','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(17,5,16,8.00,7.50,6.50,6.95,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(18,5,17,8.50,7.00,6.50,6.85,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(19,5,19,7.50,6.50,7.00,6.90,2.50,'C+','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(20,5,20,8.00,7.50,7.00,7.25,3.00,'B','Đạt',1,NULL,'2026-12-12 13:33:40','2026-12-14 22:19:03'),(21,1,1,8.00,8.00,7.50,7.70,3.00,'B','Đạt',0,1,'2026-12-14 22:05:08','2026-12-14 22:45:18'),(22,2,1,NULL,NULL,NULL,NULL,NULL,NULL,'Chưa công bố',0,1,'2026-12-14 22:05:08','2026-12-14 22:05:08'),(23,4,1,NULL,NULL,NULL,NULL,NULL,NULL,'Chưa công bố',0,1,'2026-12-14 22:05:08','2026-12-14 22:05:08'),(24,6,1,NULL,NULL,NULL,NULL,NULL,NULL,'Chưa công bố',0,1,'2026-12-14 22:05:08','2026-12-14 22:05:08'),(25,8,1,NULL,NULL,NULL,NULL,NULL,NULL,'Chưa công bố',0,1,'2026-12-14 22:05:08','2026-12-14 22:05:08'),(26,10,1,NULL,NULL,NULL,NULL,NULL,NULL,'Chưa công bố',0,1,'2026-12-14 22:05:08','2026-12-14 22:05:08');
/*!40000 ALTER TABLE `grades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `lecturers`
--

DROP TABLE IF EXISTS `lecturers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lecturers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `lecturer_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nam',
  `pob` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Thạc sĩ',
  `position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Giảng viên',
  `department` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Khoa Công nghệ thông tin',
  `specialization` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Công nghệ phần mềm',
  `office` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Nhà B · Phòng 402',
  `start_working_date` date DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang công tác',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lecturers_lecturer_code_unique` (`lecturer_code`),
  UNIQUE KEY `lecturers_user_id_unique` (`user_id`),
  CONSTRAINT `lecturers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lecturers`
--

LOCK TABLES `lecturers` WRITE;
/*!40000 ALTER TABLE `lecturers` DISABLE KEYS */;
INSERT INTO `lecturers` VALUES (1,3,'GV001','Nguyễn Minh Anh','1980-05-12','Nam',NULL,'TS','Giảng viên','Khoa Công nghệ Thông tin','Lập trình Web, Phát triển Phần mềm',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,4,'GV002','Trần Thu Hà','1982-09-20','Nữ',NULL,'ThS','Giảng viên','Khoa Công nghệ Thông tin','Cơ sở dữ liệu, Khai phá dữ liệu',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,5,'GV003','Lê Hoàng Nam','1979-03-07','Nam',NULL,'PGS.TS','Giảng viên','Khoa Công nghệ Thông tin','UI/UX, Thiết kế đồ họa số',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,6,'GV004','Phạm Văn Thắng','1975-11-30','Nam',NULL,'GS.TS','Giảng viên','Khoa Công nghệ Thông tin','Mạng máy tính, An ninh mạng',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,7,'GV005','Nguyễn Thị Bích','1985-07-15','Nữ',NULL,'ThS','Giảng viên','Khoa Công nghệ Thông tin','Lập trình hướng đối tượng, Java, C#',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,8,'GV006','Đỗ Quỳnh Nga','1983-02-28','Nữ',NULL,'TS','Giảng viên','Khoa Toán – Tin','Toán rời rạc, Giải tích, Xác suất',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,9,'GV007','Hoàng Trường An','1988-06-21','Nam',NULL,'ThS','Giảng viên','Khoa Công nghệ Thông tin','Trí tuệ nhân tạo, Machine Learning',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,10,'GV008','Bùi Minh Khoa','1990-04-10','Nam',NULL,'ThS','Giảng viên','Khoa Công nghệ Thông tin','Hệ điều hành, Kiến trúc máy tính',NULL,NULL,'Đang công tác','2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `lecturers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_20_000001_create_students_and_lecturers_table',1),(5,'2026_11_20_000002_create_courses_and_semesters_table',1),(6,'2026_11_20_000003_create_sections_and_schedules_table',1),(7,'2026_11_20_000004_create_enrollments_and_grades_table',1),(8,'2026_11_20_000005_create_attendance_and_notifications_table',1),(9,'2026_12_11_000001_add_unit_to_users_table',1),(10,'2026_12_11_000002_make_profile_accounts_unique',1),(11,'2026_12_12_000001_create_registration_gate_table',1),(12,'2026_12_12_000002_create_admin_activities_table',1),(13,'2026_12_14_000001_add_tuition_and_academic_calendar',2),(14,'2026_12_14_000002_add_manual_review_to_payments',3),(15,'2026_12_14_175158_add_portal_history',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_recipients`
--

DROP TABLE IF EXISTS `notification_recipients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_recipients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `archived_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_recipients_notification_id_foreign` (`notification_id`),
  KEY `notification_recipients_user_id_foreign` (`user_id`),
  CONSTRAINT `notification_recipients_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_recipients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_recipients`
--

LOCK TABLES `notification_recipients` WRITE;
/*!40000 ALTER TABLE `notification_recipients` DISABLE KEYS */;
INSERT INTO `notification_recipients` VALUES (1,1,11,1,'2026-07-28 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(2,1,12,1,'2026-07-28 04:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(3,1,13,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(4,1,14,1,'2026-07-29 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(5,1,15,1,'2026-07-28 07:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(6,1,16,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(7,1,17,1,'2026-07-30 02:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(8,1,18,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(9,1,19,1,'2026-07-28 09:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(10,1,20,1,'2026-07-29 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(11,2,11,1,'2026-10-15 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(12,2,12,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(13,2,13,1,'2026-10-16 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(14,2,14,1,'2026-10-15 08:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(15,2,15,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(16,2,16,1,'2026-10-17 02:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(17,2,17,1,'2026-10-15 13:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(18,3,11,1,'2026-11-16 02:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(19,3,12,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(20,3,13,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(21,3,14,1,'2026-11-17 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(22,3,15,1,'2026-11-16 05:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(23,3,16,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(24,3,17,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(25,3,18,1,'2026-11-18 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(26,3,19,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(27,3,20,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(28,4,11,1,'2026-12-12 08:14:08','2026-12-12 13:33:40','2026-12-12 08:14:08',NULL),(29,4,12,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(30,4,13,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(31,4,14,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(32,4,15,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(33,5,11,1,'2026-11-10 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(34,5,12,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(35,5,16,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(36,5,18,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(37,5,20,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(38,6,11,1,'2026-08-20 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(39,6,12,1,'2026-08-21 02:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(40,6,13,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(41,6,14,1,'2026-08-20 08:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(42,6,15,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(43,6,16,1,'2026-08-22 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(44,6,17,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(45,6,18,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(46,6,19,1,'2026-08-20 04:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40',NULL),(47,6,20,0,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40',NULL);
/*!40000 ALTER TABLE `notification_recipients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by_user_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tất cả',
  `section_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đã đăng',
  `published_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_created_by_user_id_foreign` (`created_by_user_id`),
  KEY `notifications_section_id_foreign` (`section_id`),
  CONSTRAINT `notifications_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notifications_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'Mở đợt đăng ký học phần học kỳ 1 năm học 2026–2027','Phòng Đào tạo thông báo mở đợt đăng ký học phần chính thức học kỳ 1 năm học 2026–2027.\n\nThời gian đăng ký: từ 7:00 ngày 01/08/2026 đến 23:59 ngày 20/08/2026.\n\nSinh viên đăng nhập vào cổng thông tin tại địa chỉ: https://student.huce.edu.vn để thực hiện đăng ký.\n\nLưu ý: Sinh viên kiểm tra kỹ điều kiện môn tiên quyết trước khi đăng ký.\n\nMọi thắc mắc liên hệ Phòng Đào tạo, phòng 103 Nhà A.','Tất cả',NULL,'Đã đăng','2026-07-28 01:30:00','2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,1,'Lịch thi giữa kỳ đã được cập nhật trên cổng sinh viên','Khoa Công nghệ Thông tin thông báo lịch thi giữa kỳ học kỳ 1 năm học 2026–2027 đã được cập nhật.\n\nSinh viên tra cứu lịch thi theo mã lớp học phần tại mục \"Thời khóa biểu\" trên cổng thông tin sinh viên.\n\nSinh viên có phòng thi khác với phòng học thường xuyên cần chú ý đến địa điểm thi.','Khoa Công nghệ Thông tin',NULL,'Đã đăng','2026-10-15 02:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,2,'Nhắc nhở hoàn thành học phí trước thời hạn quy định','Phòng Tài chính – Kế toán trân trọng thông báo:\n\nThời hạn hoàn thành học phí học kỳ 1 năm học 2026–2027 là ngày 30/11/2026.\n\nSinh viên chưa đóng đủ học phí sẽ bị khóa tài khoản và không thể đăng ký học phần học kỳ tiếp theo.\n\nHình thức thanh toán: chuyển khoản ngân hàng hoặc nộp trực tiếp tại Phòng Tài chính.','Tất cả',NULL,'Đã đăng','2026-11-16 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,1,'Thông báo nghỉ Tết Nguyên Đán 2027','Nhà trường thông báo lịch nghỉ Tết Nguyên Đán Đinh Mùi 2027:\n\nNghỉ từ ngày 25/01/2027 (thứ Hai) đến hết ngày 02/02/2027 (thứ Hai).\nHọc lại từ ngày 03/02/2027 (thứ Ba).\n\nLưu ý: Các lớp học phần có lịch thi trong tuần nghỉ sẽ được điều chỉnh. Giảng viên phụ trách sẽ thông báo cụ thể.','Tất cả',NULL,'Đã đăng','2026-11-20 03:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,3,'[WEB302.01] Thông báo nộp bài tập lớn tuần 10','Thông báo đến các em sinh viên lớp WEB302.01:\n\nBài tập lớn tuần 10 (phát triển tính năng đăng nhập, đăng xuất) cần được nộp trước 23:59 ngày 15/11/2026 qua Google Classroom.\n\nYêu cầu: source code (GitHub link) + báo cáo PDF + demo video (3–5 phút).\n\nSinh viên nộp trễ bị trừ 1 điểm/ngày (tối đa 3 ngày).','Lớp học phần',1,'Đã đăng','2026-11-10 00:30:00','2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,1,'Hướng dẫn sử dụng cổng thông tin sinh viên EduManager','Phòng Đào tạo hướng dẫn sinh viên sử dụng cổng thông tin EduManager:\n\n1. Đăng nhập tại trang chủ bằng mã sinh viên và mật khẩu.\n2. Đăng ký học phần trong mục \"Đăng ký học phần\".\n3. Xem thời khóa biểu tại mục \"Thời khóa biểu\".\n4. Tra cứu điểm tại mục \"Kết quả học tập\".\n\nMọi vướng mắc liên hệ hỗ trợ kỹ thuật: support@edumanager.vn','Tất cả',NULL,'Đã đăng','2026-08-20 01:00:00','2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `transaction_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gateway_transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` bigint unsigned NOT NULL,
  `status` enum('pending','success','failed','expired','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` datetime DEFAULT NULL,
  `bank_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `review_note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_code` (`transaction_code`),
  UNIQUE KEY `payment_method` (`payment_method`,`gateway_transaction_id`),
  KEY `idx_payments_invoice` (`invoice_id`,`status`),
  KEY `payments_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `tuition_invoices` (`id`),
  CONSTRAINT `payments_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `payments_chk_1` CHECK ((`amount` > 0)),
  CONSTRAINT `payments_chk_2` CHECK (((`status` not in (_utf8mb4'success',_utf8mb4'refunded')) or (`paid_at` is not null)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration_gate`
--

DROP TABLE IF EXISTS `registration_gate`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registration_gate` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_open` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration_gate`
--

LOCK TABLES `registration_gate` WRITE;
/*!40000 ALTER TABLE `registration_gate` DISABLE KEYS */;
INSERT INTO `registration_gate` VALUES (1,1);
/*!40000 ALTER TABLE `registration_gate` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration_periods`
--

DROP TABLE IF EXISTS `registration_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registration_periods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `semester_id` bigint unsigned NOT NULL,
  `period_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `min_credits` int NOT NULL DEFAULT '12',
  `max_credits` int NOT NULL DEFAULT '30',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang mở',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registration_periods_semester_id_foreign` (`semester_id`),
  CONSTRAINT `registration_periods_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration_periods`
--

LOCK TABLES `registration_periods` WRITE;
/*!40000 ALTER TABLE `registration_periods` DISABLE KEYS */;
INSERT INTO `registration_periods` VALUES (1,5,'Đợt 1 – Đăng ký chính thức HK1 2026-2027','2026-08-01 07:00:00','2026-08-20 23:59:00',10,24,'Đang mở','2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,5,'Đợt 2 – Đăng ký bổ sung HK1 2026-2027','2026-08-25 07:00:00','2026-09-05 23:59:00',1,24,'Chưa mở','2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,4,'Đợt 1 – Đăng ký chính thức HK2 2025-2026','2025-12-15 07:00:00','2026-01-05 23:59:00',10,24,'Đã đóng','2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,5,'Đợt kiểm thử đăng ký đồ án','2026-12-12 22:39:00','2026-12-19 23:59:00',12,30,'Đang mở','2026-12-12 08:39:24','2026-12-14 11:14:49');
/*!40000 ALTER TABLE `registration_periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','Quản trị viên / Phòng Đào tạo',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,'giang_vien','Giảng viên',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,'sinh_vien','Sinh viên',NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_change_requests`
--

DROP TABLE IF EXISTS `schedule_change_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_change_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `lecturer_id` bigint unsigned NOT NULL,
  `session_no` smallint unsigned DEFAULT NULL COMMENT '0 là thi, NULL là đề xuất thêm buổi',
  `request_type` enum('pause','move','add') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposed_start` datetime DEFAULT NULL,
  `proposed_end` datetime DEFAULT NULL,
  `proposed_room` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `requested_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_req_status` (`status`,`section_id`),
  KEY `section_id` (`section_id`),
  KEY `lecturer_id` (`lecturer_id`),
  KEY `reviewed_by` (`reviewed_by`),
  CONSTRAINT `schedule_change_requests_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`),
  CONSTRAINT `schedule_change_requests_ibfk_2` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`),
  CONSTRAINT `schedule_change_requests_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `schedule_change_requests_chk_1` CHECK (((`request_type` = _utf8mb4'add') or (`session_no` is not null))),
  CONSTRAINT `schedule_change_requests_chk_2` CHECK (((`request_type` = _utf8mb4'pause') or ((`proposed_start` is not null) and (`proposed_end` is not null) and (`proposed_start` < `proposed_end`)))),
  CONSTRAINT `schedule_change_requests_chk_3` CHECK (((`status` = _utf8mb4'pending') or ((`reviewed_by` is not null) and (`reviewed_at` is not null)))),
  CONSTRAINT `schedule_change_requests_chk_4` CHECK ((char_length(trim(`reason`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_change_requests`
--

LOCK TABLES `schedule_change_requests` WRITE;
/*!40000 ALTER TABLE `schedule_change_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `schedule_change_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `schedule_request_insert` BEFORE INSERT ON `schedule_change_requests` FOR EACH ROW BEGIN
    IF NOT EXISTS (SELECT 1 FROM course_sections WHERE id=NEW.section_id AND lecturer_id=NEW.lecturer_id AND status<>'Đã hủy') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Giảng viên chưa được phân công lớp này';
    END IF;
    IF NEW.request_type<>'add' AND NOT EXISTS (SELECT 1 FROM section_sessions WHERE section_id=NEW.section_id AND session_no=NEW.session_no) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Buổi đề nghị thay đổi chưa có lịch';
    END IF;
    IF NEW.status<>'pending' THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `schedule_request_update` BEFORE UPDATE ON `schedule_change_requests` FOR EACH ROW BEGIN
    IF NEW.section_id<>OLD.section_id OR NEW.lecturer_id<>OLD.lecturer_id OR NOT(NEW.session_no<=>OLD.session_no) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không thể đổi giảng viên hoặc buổi trên yêu cầu';
    END IF;
    IF NEW.status<>'pending' THEN
        CALL edu_require_admin(NEW.reviewed_by);
        SET NEW.reviewed_at=COALESCE(NEW.reviewed_at,CURRENT_TIMESTAMP);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `section_schedules`
--

DROP TABLE IF EXISTS `section_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `section_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `day_of_week` int NOT NULL,
  `day_of_week_text` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Thứ Hai',
  `start_period` int NOT NULL DEFAULT '1',
  `end_period` int NOT NULL DEFAULT '3',
  `start_time` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '07:00',
  `end_time` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '09:30',
  `room` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Phòng A203',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `section_schedules_section_id_foreign` (`section_id`),
  CONSTRAINT `section_schedules_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `section_schedules`
--

LOCK TABLES `section_schedules` WRITE;
/*!40000 ALTER TABLE `section_schedules` DISABLE KEYS */;
INSERT INTO `section_schedules` VALUES (1,1,3,'Thứ Ba',1,3,'07:00','09:30','Phòng A203','2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,2,5,'Thứ Năm',4,6,'09:45','12:15','Phòng A201','2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,3,4,'Thứ Tư',4,6,'09:45','12:15','Phòng B105','2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,4,2,'Thứ Hai',1,3,'07:00','09:30','Phòng B201','2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,5,5,'Thứ Năm',7,9,'13:00','15:30','Phòng C302','2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,6,2,'Thứ Hai',4,6,'09:45','12:15','Phòng B101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,7,3,'Thứ Ba',7,9,'13:00','15:30','Phòng A101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,8,6,'Thứ Sáu',1,3,'07:00','09:30','Phòng C301','2026-12-12 13:33:40','2026-12-12 13:33:40'),(9,9,4,'Thứ Tư',7,9,'13:00','15:30','Phòng A102','2026-12-12 13:33:40','2026-12-12 13:33:40'),(10,10,5,'Thứ Năm',1,3,'07:00','09:30','Phòng B205','2026-12-12 13:33:40','2026-12-12 13:33:40'),(11,11,2,'Thứ Hai',7,9,'13:00','15:30','Phòng D101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(12,12,3,'Thứ Ba',4,6,'09:45','12:15','Phòng D101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(13,13,4,'Thứ Tư',1,3,'07:00','09:30','Phòng B101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(14,14,6,'Thứ Sáu',4,6,'09:45','12:15','Phòng A201','2026-12-12 13:33:40','2026-12-12 13:33:40'),(15,15,6,'Thứ Sáu',7,9,'13:00','15:30','Phòng C303','2026-12-12 13:33:40','2026-12-12 13:33:40'),(16,16,3,'Thứ Ba',1,3,'07:00','09:30','Phòng A203','2026-12-12 13:33:40','2026-12-12 13:33:40'),(17,17,4,'Thứ Tư',4,6,'09:45','12:15','Phòng B105','2026-12-12 13:33:40','2026-12-12 13:33:40'),(18,18,2,'Thứ Hai',1,3,'07:00','09:30','Phòng A101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(19,19,5,'Thứ Năm',7,9,'13:00','15:30','Phòng D101','2026-12-12 13:33:40','2026-12-12 13:33:40'),(20,20,2,'Thứ Hai',7,9,'13:00','15:30','Phòng B201','2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `section_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `section_sessions`
--

DROP TABLE IF EXISTS `section_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `section_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `session_no` smallint unsigned NOT NULL COMMENT '1..N là buổi học, 0 là thi cuối kỳ',
  `kind` enum('lesson','exam') COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if((`session_no` = 0),_utf8mb4'exam',_utf8mb4'lesson')) STORED,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `room` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_provisional` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Lịch dự kiến chờ Phòng Đào tạo xác nhận',
  `status` enum('scheduled','paused','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_id` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_id` (`section_id`,`session_no`),
  KEY `idx_calendar_time` (`starts_at`,`ends_at`,`status`),
  KEY `idx_calendar_room` (`room`,`starts_at`),
  KEY `request_id` (`request_id`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `section_sessions_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`),
  CONSTRAINT `section_sessions_ibfk_2` FOREIGN KEY (`request_id`) REFERENCES `schedule_change_requests` (`id`),
  CONSTRAINT `section_sessions_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`),
  CONSTRAINT `section_sessions_chk_1` CHECK (((`starts_at` < `ends_at`) and (cast(`starts_at` as date) = cast(`ends_at` as date)))),
  CONSTRAINT `section_sessions_chk_2` CHECK ((char_length(trim(`room`)) > 0)),
  CONSTRAINT `section_sessions_chk_3` CHECK (((`status` = _utf8mb4'scheduled') or ((`reason` is not null) and (char_length(trim(`reason`)) > 0))))
) ENGINE=InnoDB AUTO_INCREMENT=321 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `section_sessions`
--

LOCK TABLES `section_sessions` WRITE;
/*!40000 ALTER TABLE `section_sessions` DISABLE KEYS */;
INSERT INTO `section_sessions` (`id`, `section_id`, `session_no`, `starts_at`, `ends_at`, `room`, `is_provisional`, `status`, `reason`, `request_id`, `updated_by`, `updated_at`) VALUES (1,1,1,'2026-09-01 07:00:00','2026-09-01 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(2,1,2,'2026-09-08 07:00:00','2026-09-08 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(3,1,3,'2026-09-15 07:00:00','2026-09-15 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(4,1,4,'2026-09-22 07:00:00','2026-09-22 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(5,1,5,'2026-09-29 07:00:00','2026-09-29 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(6,1,6,'2026-10-06 07:00:00','2026-10-06 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(7,1,7,'2026-10-13 07:00:00','2026-10-13 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(8,1,8,'2026-10-20 07:00:00','2026-10-20 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(9,1,9,'2026-10-27 07:00:00','2026-10-27 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(10,1,10,'2026-11-03 07:00:00','2026-11-03 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(11,1,11,'2026-11-10 07:00:00','2026-11-10 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(12,1,12,'2026-11-17 07:00:00','2026-11-17 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(13,1,13,'2026-11-24 07:00:00','2026-11-24 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(14,1,14,'2026-12-01 07:00:00','2026-12-01 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(15,1,15,'2026-12-08 07:00:00','2026-12-08 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(16,1,0,'2026-12-15 07:00:00','2026-12-15 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(17,2,1,'2026-09-03 09:45:00','2026-09-03 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(18,2,2,'2026-09-10 09:45:00','2026-09-10 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(19,2,3,'2026-09-17 09:45:00','2026-09-17 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(20,2,4,'2026-09-24 09:45:00','2026-09-24 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(21,2,5,'2026-10-01 09:45:00','2026-10-01 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(22,2,6,'2026-10-08 09:45:00','2026-10-08 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(23,2,7,'2026-10-15 09:45:00','2026-10-15 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(24,2,8,'2026-10-22 09:45:00','2026-10-22 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(25,2,9,'2026-10-29 09:45:00','2026-10-29 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(26,2,10,'2026-11-05 09:45:00','2026-11-05 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(27,2,11,'2026-11-12 09:45:00','2026-11-12 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(28,2,12,'2026-11-19 09:45:00','2026-11-19 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(29,2,13,'2026-11-26 09:45:00','2026-11-26 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(30,2,14,'2026-12-03 09:45:00','2026-12-03 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(31,2,15,'2026-12-10 09:45:00','2026-12-10 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(32,2,0,'2026-12-17 09:45:00','2026-12-17 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(33,3,1,'2026-09-02 09:45:00','2026-09-02 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(34,3,2,'2026-09-09 09:45:00','2026-09-09 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(35,3,3,'2026-09-16 09:45:00','2026-09-16 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(36,3,4,'2026-09-23 09:45:00','2026-09-23 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(37,3,5,'2026-09-30 09:45:00','2026-09-30 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(38,3,6,'2026-10-07 09:45:00','2026-10-07 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(39,3,7,'2026-10-14 09:45:00','2026-10-14 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(40,3,8,'2026-10-21 09:45:00','2026-10-21 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(41,3,9,'2026-10-28 09:45:00','2026-10-28 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(42,3,10,'2026-11-04 09:45:00','2026-11-04 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(43,3,11,'2026-11-11 09:45:00','2026-11-11 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(44,3,12,'2026-11-18 09:45:00','2026-11-18 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(45,3,13,'2026-11-25 09:45:00','2026-11-25 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(46,3,14,'2026-12-02 09:45:00','2026-12-02 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(47,3,15,'2026-12-09 09:45:00','2026-12-09 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(48,3,0,'2026-12-16 09:45:00','2026-12-16 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(49,4,1,'2026-09-07 07:00:00','2026-09-07 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(50,4,2,'2026-09-14 07:00:00','2026-09-14 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(51,4,3,'2026-09-21 07:00:00','2026-09-21 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(52,4,4,'2026-09-28 07:00:00','2026-09-28 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(53,4,5,'2026-10-05 07:00:00','2026-10-05 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(54,4,6,'2026-10-12 07:00:00','2026-10-12 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(55,4,7,'2026-10-19 07:00:00','2026-10-19 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(56,4,8,'2026-10-26 07:00:00','2026-10-26 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(57,4,9,'2026-11-02 07:00:00','2026-11-02 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(58,4,10,'2026-11-09 07:00:00','2026-11-09 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(59,4,11,'2026-11-16 07:00:00','2026-11-16 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(60,4,12,'2026-11-23 07:00:00','2026-11-23 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(61,4,13,'2026-11-30 07:00:00','2026-11-30 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(62,4,14,'2026-12-07 07:00:00','2026-12-07 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(63,4,15,'2026-12-14 07:00:00','2026-12-14 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(64,4,0,'2026-12-21 07:00:00','2026-12-21 09:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(65,5,1,'2026-09-03 13:00:00','2026-09-03 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(66,5,2,'2026-09-10 13:00:00','2026-09-10 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(67,5,3,'2026-09-17 13:00:00','2026-09-17 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(68,5,4,'2026-09-24 13:00:00','2026-09-24 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(69,5,5,'2026-10-01 13:00:00','2026-10-01 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(70,5,6,'2026-10-08 13:00:00','2026-10-08 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(71,5,7,'2026-10-15 13:00:00','2026-10-15 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(72,5,8,'2026-10-22 13:00:00','2026-10-22 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(73,5,9,'2026-10-29 13:00:00','2026-10-29 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(74,5,10,'2026-11-05 13:00:00','2026-11-05 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(75,5,11,'2026-11-12 13:00:00','2026-11-12 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(76,5,12,'2026-11-19 13:00:00','2026-11-19 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(77,5,13,'2026-11-26 13:00:00','2026-11-26 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(78,5,14,'2026-12-03 13:00:00','2026-12-03 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(79,5,15,'2026-12-10 13:00:00','2026-12-10 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(80,5,0,'2026-12-17 13:00:00','2026-12-17 15:30:00','Phòng C302',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(81,6,1,'2026-09-07 09:45:00','2026-09-07 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(82,6,2,'2026-09-14 09:45:00','2026-09-14 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(83,6,3,'2026-09-21 09:45:00','2026-09-21 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(84,6,4,'2026-09-28 09:45:00','2026-09-28 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(85,6,5,'2026-10-05 09:45:00','2026-10-05 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(86,6,6,'2026-10-12 09:45:00','2026-10-12 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(87,6,7,'2026-10-19 09:45:00','2026-10-19 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(88,6,8,'2026-10-26 09:45:00','2026-10-26 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(89,6,9,'2026-11-02 09:45:00','2026-11-02 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(90,6,10,'2026-11-09 09:45:00','2026-11-09 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(91,6,11,'2026-11-16 09:45:00','2026-11-16 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(92,6,12,'2026-11-23 09:45:00','2026-11-23 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(93,6,13,'2026-11-30 09:45:00','2026-11-30 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(94,6,14,'2026-12-07 09:45:00','2026-12-07 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(95,6,15,'2026-12-14 09:45:00','2026-12-14 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(96,6,0,'2026-12-21 09:45:00','2026-12-21 12:15:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(97,7,1,'2026-09-01 13:00:00','2026-09-01 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(98,7,2,'2026-09-08 13:00:00','2026-09-08 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(99,7,3,'2026-09-15 13:00:00','2026-09-15 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(100,7,4,'2026-09-22 13:00:00','2026-09-22 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(101,7,5,'2026-09-29 13:00:00','2026-09-29 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(102,7,6,'2026-10-06 13:00:00','2026-10-06 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(103,7,7,'2026-10-13 13:00:00','2026-10-13 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(104,7,8,'2026-10-20 13:00:00','2026-10-20 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(105,7,9,'2026-10-27 13:00:00','2026-10-27 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(106,7,10,'2026-11-03 13:00:00','2026-11-03 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(107,7,11,'2026-11-10 13:00:00','2026-11-10 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(108,7,12,'2026-11-17 13:00:00','2026-11-17 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(109,7,13,'2026-11-24 13:00:00','2026-11-24 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(110,7,14,'2026-12-01 13:00:00','2026-12-01 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(111,7,15,'2026-12-08 13:00:00','2026-12-08 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(112,7,0,'2026-12-15 13:00:00','2026-12-15 15:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(113,8,1,'2026-09-04 07:00:00','2026-09-04 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(114,8,2,'2026-09-11 07:00:00','2026-09-11 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(115,8,3,'2026-09-18 07:00:00','2026-09-18 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(116,8,4,'2026-09-25 07:00:00','2026-09-25 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(117,8,5,'2026-10-02 07:00:00','2026-10-02 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(118,8,6,'2026-10-09 07:00:00','2026-10-09 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(119,8,7,'2026-10-16 07:00:00','2026-10-16 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(120,8,8,'2026-10-23 07:00:00','2026-10-23 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(121,8,9,'2026-10-30 07:00:00','2026-10-30 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(122,8,10,'2026-11-06 07:00:00','2026-11-06 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(123,8,11,'2026-11-13 07:00:00','2026-11-13 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(124,8,12,'2026-11-20 07:00:00','2026-11-20 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(125,8,13,'2026-11-27 07:00:00','2026-11-27 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(126,8,14,'2026-12-04 07:00:00','2026-12-04 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(127,8,15,'2026-12-11 07:00:00','2026-12-11 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(128,8,0,'2026-12-18 07:00:00','2026-12-18 09:30:00','Phòng C301',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(129,9,1,'2026-09-02 13:00:00','2026-09-02 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(130,9,2,'2026-09-09 13:00:00','2026-09-09 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(131,9,3,'2026-09-16 13:00:00','2026-09-16 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(132,9,4,'2026-09-23 13:00:00','2026-09-23 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(133,9,5,'2026-09-30 13:00:00','2026-09-30 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(134,9,6,'2026-10-07 13:00:00','2026-10-07 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(135,9,7,'2026-10-14 13:00:00','2026-10-14 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(136,9,8,'2026-10-21 13:00:00','2026-10-21 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(137,9,9,'2026-10-28 13:00:00','2026-10-28 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(138,9,10,'2026-11-04 13:00:00','2026-11-04 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(139,9,11,'2026-11-11 13:00:00','2026-11-11 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(140,9,12,'2026-11-18 13:00:00','2026-11-18 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(141,9,13,'2026-11-25 13:00:00','2026-11-25 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(142,9,14,'2026-12-02 13:00:00','2026-12-02 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(143,9,15,'2026-12-09 13:00:00','2026-12-09 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(144,9,0,'2026-12-16 13:00:00','2026-12-16 15:30:00','Phòng A102',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(145,10,1,'2026-09-03 07:00:00','2026-09-03 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(146,10,2,'2026-09-10 07:00:00','2026-09-10 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(147,10,3,'2026-09-17 07:00:00','2026-09-17 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(148,10,4,'2026-09-24 07:00:00','2026-09-24 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(149,10,5,'2026-10-01 07:00:00','2026-10-01 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(150,10,6,'2026-10-08 07:00:00','2026-10-08 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(151,10,7,'2026-10-15 07:00:00','2026-10-15 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(152,10,8,'2026-10-22 07:00:00','2026-10-22 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(153,10,9,'2026-10-29 07:00:00','2026-10-29 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(154,10,10,'2026-11-05 07:00:00','2026-11-05 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(155,10,11,'2026-11-12 07:00:00','2026-11-12 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(156,10,12,'2026-11-19 07:00:00','2026-11-19 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(157,10,13,'2026-11-26 07:00:00','2026-11-26 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(158,10,14,'2026-12-03 07:00:00','2026-12-03 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(159,10,15,'2026-12-10 07:00:00','2026-12-10 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(160,10,0,'2026-12-17 07:00:00','2026-12-17 09:30:00','Phòng B205',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(161,11,1,'2026-09-07 13:00:00','2026-09-07 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(162,11,2,'2026-09-14 13:00:00','2026-09-14 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(163,11,3,'2026-09-21 13:00:00','2026-09-21 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(164,11,4,'2026-09-28 13:00:00','2026-09-28 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(165,11,5,'2026-10-05 13:00:00','2026-10-05 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(166,11,6,'2026-10-12 13:00:00','2026-10-12 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(167,11,7,'2026-10-19 13:00:00','2026-10-19 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(168,11,8,'2026-10-26 13:00:00','2026-10-26 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(169,11,9,'2026-11-02 13:00:00','2026-11-02 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(170,11,10,'2026-11-09 13:00:00','2026-11-09 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(171,11,11,'2026-11-16 13:00:00','2026-11-16 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(172,11,12,'2026-11-23 13:00:00','2026-11-23 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(173,11,13,'2026-11-30 13:00:00','2026-11-30 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(174,11,14,'2026-12-07 13:00:00','2026-12-07 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(175,11,15,'2026-12-14 13:00:00','2026-12-14 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(176,11,0,'2026-12-21 13:00:00','2026-12-21 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(177,12,1,'2026-09-01 09:45:00','2026-09-01 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(178,12,2,'2026-09-08 09:45:00','2026-09-08 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(179,12,3,'2026-09-15 09:45:00','2026-09-15 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(180,12,4,'2026-09-22 09:45:00','2026-09-22 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(181,12,5,'2026-09-29 09:45:00','2026-09-29 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(182,12,6,'2026-10-06 09:45:00','2026-10-06 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(183,12,7,'2026-10-13 09:45:00','2026-10-13 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(184,12,8,'2026-10-20 09:45:00','2026-10-20 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(185,12,9,'2026-10-27 09:45:00','2026-10-27 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(186,12,10,'2026-11-03 09:45:00','2026-11-03 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(187,12,11,'2026-11-10 09:45:00','2026-11-10 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(188,12,12,'2026-11-17 09:45:00','2026-11-17 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(189,12,13,'2026-11-24 09:45:00','2026-11-24 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(190,12,14,'2026-12-01 09:45:00','2026-12-01 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(191,12,15,'2026-12-08 09:45:00','2026-12-08 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(192,12,0,'2026-12-15 09:45:00','2026-12-15 12:15:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(193,13,1,'2026-09-02 07:00:00','2026-09-02 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(194,13,2,'2026-09-09 07:00:00','2026-09-09 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(195,13,3,'2026-09-16 07:00:00','2026-09-16 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(196,13,4,'2026-09-23 07:00:00','2026-09-23 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(197,13,5,'2026-09-30 07:00:00','2026-09-30 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(198,13,6,'2026-10-07 07:00:00','2026-10-07 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(199,13,7,'2026-10-14 07:00:00','2026-10-14 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(200,13,8,'2026-10-21 07:00:00','2026-10-21 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(201,13,9,'2026-10-28 07:00:00','2026-10-28 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(202,13,10,'2026-11-04 07:00:00','2026-11-04 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(203,13,11,'2026-11-11 07:00:00','2026-11-11 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(204,13,12,'2026-11-18 07:00:00','2026-11-18 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(205,13,13,'2026-11-25 07:00:00','2026-11-25 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(206,13,14,'2026-12-02 07:00:00','2026-12-02 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(207,13,15,'2026-12-09 07:00:00','2026-12-09 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(208,13,0,'2026-12-16 07:00:00','2026-12-16 09:30:00','Phòng B101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(209,14,1,'2026-09-04 09:45:00','2026-09-04 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(210,14,2,'2026-09-11 09:45:00','2026-09-11 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(211,14,3,'2026-09-18 09:45:00','2026-09-18 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(212,14,4,'2026-09-25 09:45:00','2026-09-25 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(213,14,5,'2026-10-02 09:45:00','2026-10-02 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(214,14,6,'2026-10-09 09:45:00','2026-10-09 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(215,14,7,'2026-10-16 09:45:00','2026-10-16 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(216,14,8,'2026-10-23 09:45:00','2026-10-23 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(217,14,9,'2026-10-30 09:45:00','2026-10-30 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(218,14,10,'2026-11-06 09:45:00','2026-11-06 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(219,14,11,'2026-11-13 09:45:00','2026-11-13 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(220,14,12,'2026-11-20 09:45:00','2026-11-20 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(221,14,13,'2026-11-27 09:45:00','2026-11-27 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(222,14,14,'2026-12-04 09:45:00','2026-12-04 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(223,14,15,'2026-12-11 09:45:00','2026-12-11 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(224,14,0,'2026-12-18 09:45:00','2026-12-18 12:15:00','Phòng A201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(225,15,1,'2026-09-04 13:00:00','2026-09-04 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(226,15,2,'2026-09-11 13:00:00','2026-09-11 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(227,15,3,'2026-09-18 13:00:00','2026-09-18 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(228,15,4,'2026-09-25 13:00:00','2026-09-25 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(229,15,5,'2026-10-02 13:00:00','2026-10-02 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(230,15,6,'2026-10-09 13:00:00','2026-10-09 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(231,15,7,'2026-10-16 13:00:00','2026-10-16 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(232,15,8,'2026-10-23 13:00:00','2026-10-23 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(233,15,9,'2026-10-30 13:00:00','2026-10-30 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(234,15,10,'2026-11-06 13:00:00','2026-11-06 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(235,15,11,'2026-11-13 13:00:00','2026-11-13 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(236,15,12,'2026-11-20 13:00:00','2026-11-20 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(237,15,13,'2026-11-27 13:00:00','2026-11-27 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(238,15,14,'2026-12-04 13:00:00','2026-12-04 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(239,15,15,'2026-12-11 13:00:00','2026-12-11 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(240,15,0,'2026-12-18 13:00:00','2026-12-18 15:30:00','Phòng C303',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(241,16,1,'2026-01-20 07:00:00','2026-01-20 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(242,16,2,'2026-01-27 07:00:00','2026-01-27 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(243,16,3,'2026-02-03 07:00:00','2026-02-03 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(244,16,4,'2026-02-10 07:00:00','2026-02-10 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(245,16,5,'2026-02-17 07:00:00','2026-02-17 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(246,16,6,'2026-02-24 07:00:00','2026-02-24 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(247,16,7,'2026-03-03 07:00:00','2026-03-03 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(248,16,8,'2026-03-10 07:00:00','2026-03-10 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(249,16,9,'2026-03-17 07:00:00','2026-03-17 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(250,16,10,'2026-03-24 07:00:00','2026-03-24 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(251,16,11,'2026-03-31 07:00:00','2026-03-31 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(252,16,12,'2026-04-07 07:00:00','2026-04-07 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(253,16,13,'2026-04-14 07:00:00','2026-04-14 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(254,16,14,'2026-04-21 07:00:00','2026-04-21 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(255,16,15,'2026-04-28 07:00:00','2026-04-28 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(256,16,0,'2026-05-05 07:00:00','2026-05-05 09:30:00','Phòng A203',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(257,17,1,'2026-01-21 09:45:00','2026-01-21 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(258,17,2,'2026-01-28 09:45:00','2026-01-28 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(259,17,3,'2026-02-04 09:45:00','2026-02-04 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(260,17,4,'2026-02-11 09:45:00','2026-02-11 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(261,17,5,'2026-02-18 09:45:00','2026-02-18 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(262,17,6,'2026-02-25 09:45:00','2026-02-25 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(263,17,7,'2026-03-04 09:45:00','2026-03-04 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(264,17,8,'2026-03-11 09:45:00','2026-03-11 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(265,17,9,'2026-03-18 09:45:00','2026-03-18 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(266,17,10,'2026-03-25 09:45:00','2026-03-25 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(267,17,11,'2026-04-01 09:45:00','2026-04-01 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(268,17,12,'2026-04-08 09:45:00','2026-04-08 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(269,17,13,'2026-04-15 09:45:00','2026-04-15 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(270,17,14,'2026-04-22 09:45:00','2026-04-22 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(271,17,15,'2026-04-29 09:45:00','2026-04-29 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(272,17,0,'2026-05-06 09:45:00','2026-05-06 12:15:00','Phòng B105',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(273,18,1,'2026-01-19 07:00:00','2026-01-19 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(274,18,2,'2026-01-26 07:00:00','2026-01-26 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(275,18,3,'2026-02-02 07:00:00','2026-02-02 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(276,18,4,'2026-02-09 07:00:00','2026-02-09 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(277,18,5,'2026-02-16 07:00:00','2026-02-16 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(278,18,6,'2026-02-23 07:00:00','2026-02-23 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(279,18,7,'2026-03-02 07:00:00','2026-03-02 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(280,18,8,'2026-03-09 07:00:00','2026-03-09 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(281,18,9,'2026-03-16 07:00:00','2026-03-16 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(282,18,10,'2026-03-23 07:00:00','2026-03-23 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(283,18,11,'2026-03-30 07:00:00','2026-03-30 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(284,18,12,'2026-04-06 07:00:00','2026-04-06 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(285,18,13,'2026-04-13 07:00:00','2026-04-13 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(286,18,14,'2026-04-20 07:00:00','2026-04-20 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(287,18,15,'2026-04-27 07:00:00','2026-04-27 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(288,18,0,'2026-05-04 07:00:00','2026-05-04 09:30:00','Phòng A101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(289,19,1,'2026-01-22 13:00:00','2026-01-22 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(290,19,2,'2026-01-29 13:00:00','2026-01-29 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(291,19,3,'2026-02-05 13:00:00','2026-02-05 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(292,19,4,'2026-02-12 13:00:00','2026-02-12 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(293,19,5,'2026-02-19 13:00:00','2026-02-19 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(294,19,6,'2026-02-26 13:00:00','2026-02-26 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(295,19,7,'2026-03-05 13:00:00','2026-03-05 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(296,19,8,'2026-03-12 13:00:00','2026-03-12 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(297,19,9,'2026-03-19 13:00:00','2026-03-19 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(298,19,10,'2026-03-26 13:00:00','2026-03-26 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(299,19,11,'2026-04-02 13:00:00','2026-04-02 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(300,19,12,'2026-04-09 13:00:00','2026-04-09 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(301,19,13,'2026-04-16 13:00:00','2026-04-16 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(302,19,14,'2026-04-23 13:00:00','2026-04-23 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(303,19,15,'2026-04-30 13:00:00','2026-04-30 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(304,19,0,'2026-05-07 13:00:00','2026-05-07 15:30:00','Phòng D101',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(305,20,1,'2026-01-19 13:00:00','2026-01-19 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(306,20,2,'2026-01-26 13:00:00','2026-01-26 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(307,20,3,'2026-02-02 13:00:00','2026-02-02 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(308,20,4,'2026-02-09 13:00:00','2026-02-09 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(309,20,5,'2026-02-16 13:00:00','2026-02-16 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(310,20,6,'2026-02-23 13:00:00','2026-02-23 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(311,20,7,'2026-03-02 13:00:00','2026-03-02 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(312,20,8,'2026-03-09 13:00:00','2026-03-09 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(313,20,9,'2026-03-16 13:00:00','2026-03-16 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(314,20,10,'2026-03-23 13:00:00','2026-03-23 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(315,20,11,'2026-03-30 13:00:00','2026-03-30 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(316,20,12,'2026-04-06 13:00:00','2026-04-06 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(317,20,13,'2026-04-13 13:00:00','2026-04-13 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(318,20,14,'2026-04-20 13:00:00','2026-04-20 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(319,20,15,'2026-04-27 13:00:00','2026-04-27 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51'),(320,20,0,'2026-05-04 13:00:00','2026-05-04 15:30:00','Phòng B201',1,'scheduled',NULL,NULL,1,'2026-12-14 19:13:51');
/*!40000 ALTER TABLE `section_sessions` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `calendar_insert` BEFORE INSERT ON `section_sessions` FOR EACH ROW BEGIN
    CALL edu_validate_session(0,NEW.section_id,NEW.session_no,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.request_id,NEW.updated_by);
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `calendar_update` BEFORE UPDATE ON `section_sessions` FOR EACH ROW BEGIN
    IF NEW.section_id<>OLD.section_id OR NEW.session_no<>OLD.session_no THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không thể đổi lớp hoặc số thứ tự của buổi';
    END IF;
    CALL edu_validate_session(OLD.id,NEW.section_id,NEW.session_no,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.request_id,NEW.updated_by);
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `calendar_history` AFTER UPDATE ON `section_sessions` FOR EACH ROW BEGIN
    IF OLD.starts_at<>NEW.starts_at OR OLD.ends_at<>NEW.ends_at OR OLD.room<>NEW.room OR OLD.status<>NEW.status THEN
        INSERT INTO session_changes(session_id,old_start,old_end,old_room,old_status,new_start,new_end,new_room,new_status,reason,request_id,changed_by)
        VALUES(OLD.id,OLD.starts_at,OLD.ends_at,OLD.room,OLD.status,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.reason,NEW.request_id,NEW.updated_by);
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `semesters`
--

DROP TABLE IF EXISTS `semesters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `semesters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `semester_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang diễn ra',
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `semesters_semester_code_unique` (`semester_code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `semesters`
--

LOCK TABLES `semesters` WRITE;
/*!40000 ALTER TABLE `semesters` DISABLE KEYS */;
INSERT INTO `semesters` VALUES (1,'HK2-2024-2025','Học kỳ 2 · 2024–2025','2024-2025','2025-01-06','2025-05-25','Đã kết thúc',0,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(2,'HK3-2024-2025','Học kỳ hè · 2024–2025','2024-2025','2025-06-09','2025-08-10','Đã kết thúc',0,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(3,'HK1-2025-2026','Học kỳ 1 · 2025–2026','2025-2026','2025-09-01','2026-01-10','Đã kết thúc',0,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(4,'HK2-2025-2026','Học kỳ 2 · 2025–2026','2025-2026','2026-01-19','2026-05-30','Đã kết thúc',0,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(5,'HK1-2026-2027','Học kỳ 1 · 2026–2027','2026-2027','2026-09-01','2027-01-10','Đang diễn ra',1,'2026-12-12 13:33:40','2026-12-12 13:33:40'),(6,'HK2-2026-2027','Học kỳ 2 · 2026–2027','2026-2027','2027-01-18','2027-05-28','Sắp diễn ra',0,'2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `semesters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `session_changes`
--

DROP TABLE IF EXISTS `session_changes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session_changes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `session_id` bigint unsigned NOT NULL,
  `old_start` datetime NOT NULL,
  `old_end` datetime NOT NULL,
  `old_room` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `new_start` datetime NOT NULL,
  `new_end` datetime NOT NULL,
  `new_room` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `new_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_id` bigint unsigned DEFAULT NULL,
  `changed_by` bigint unsigned NOT NULL,
  `changed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `changed_by` (`changed_by`),
  KEY `request_id` (`request_id`),
  CONSTRAINT `session_changes_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `section_sessions` (`id`),
  CONSTRAINT `session_changes_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `session_changes_ibfk_3` FOREIGN KEY (`request_id`) REFERENCES `schedule_change_requests` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `session_changes`
--

LOCK TABLES `session_changes` WRITE;
/*!40000 ALTER TABLE `session_changes` DISABLE KEYS */;
/*!40000 ALTER TABLE `session_changes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('SI3gBqbU0CL7rT7ncsuGSWnjhE4L850t4Ma1g3Us',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.7.0','eyJfdG9rZW4iOiJ3WXZudHNReUlqZmRORnFCSUVLN0NzcUlEcFhsejhLSURFVXRqYkdEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797284111),('y6EOFNkuclgVFgheGG06FbQ3z8zlrOCFYwVpiRHv',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','eyJfdG9rZW4iOiJFREt2V20xREdjZVhGakFhaUU4c1hEZGQ4YzJDYklNbDJSWGl5QXFwIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1797088764),('ZlG2nU69t7ZMZs19ZLanWcWfhcEqtYYp91M9127h',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26300; en-US) PowerShell/7.7.0','eyJfdG9rZW4iOiJxenYxcnpUdkE4YkFvQnVKY0lLTFA0MVkxaWtPSFl3b3c2TGxyRHZhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797284413);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `student_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nam',
  `pob` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `classname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '22A',
  `major` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Công nghệ thông tin',
  `education_level` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đại học',
  `training_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chính quy',
  `academic_year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2022–2026',
  `accumulated_credits` int NOT NULL DEFAULT '0',
  `total_program_credits` int NOT NULL DEFAULT '130',
  `cpa` decimal(3,2) NOT NULL DEFAULT '0.00',
  `gpa` decimal(3,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang theo học',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_student_code_unique` (`student_code`),
  UNIQUE KEY `students_user_id_unique` (`user_id`),
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,11,'22A10001','Nguyễn An','2004-03-15','Nam','Hà Nội','22A1','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',15,130,3.37,3.37,'Đang học','2026-12-12 13:33:40','2026-12-14 22:45:18'),(2,12,'22A10002','Trần Linh','2004-07-22','Nữ','Nam Định','22A1','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',11,130,2.73,2.73,'Đang học','2026-12-12 13:33:40','2026-12-14 22:45:18'),(3,13,'22A10003','Lê Tùng','2003-11-05','Nam','Hải Phòng','22A1','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',10,130,2.50,2.50,'Đang học','2026-12-12 13:33:40','2026-12-14 22:45:18'),(4,14,'22A10004','Phạm Mỹ','2004-01-30','Nữ','Hà Nội','22A1','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',12,130,3.83,3.83,'Đang học','2026-12-12 13:33:40','2026-12-14 22:45:18'),(5,15,'22A10005','Hoàng Đức','2004-05-18','Nam','Thái Bình','22A1','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',12,130,2.63,2.63,'Đang học','2026-12-12 13:33:40','2026-12-14 22:45:18'),(6,16,'22A10006','Vũ Phương','2003-09-12','Nữ','Hà Nội','22A2','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(7,17,'22A10007','Đặng Tuấn','2004-04-25','Nam','Nghệ An','22A2','Công nghệ Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(8,18,'22A10008','Bùi Nga','2004-02-08','Nữ','Hà Nội','22B1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(9,19,'22A10009','Đỗ Khánh','2003-12-19','Nam','Vĩnh Phúc','22B1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(10,20,'22A10010','Ngô Hải','2004-06-03','Nam','Hưng Yên','22B1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(11,21,'21A10001','Trịnh Lan','2003-08-14','Nữ','Hà Nội','21A1','Công nghệ Thông tin','Đại học','Chính quy','2021–2025',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(12,22,'21A10002','Lý Minh','2003-02-27','Nam','Thanh Hóa','21A1','Công nghệ Thông tin','Đại học','Chính quy','2021–2025',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(13,23,'21A10003','Cao Sơn','2002-10-11','Nam','Hà Nội','21A2','Công nghệ Thông tin','Đại học','Chính quy','2021–2025',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(14,24,'23A10001','Đinh Anh','2005-01-20','Nam','Hải Dương','23A1','Công nghệ Thông tin','Đại học','Chính quy','2023–2027',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(15,25,'23A10002','Nguyễn Sơn','2005-03-09','Nam','Phú Thọ','23A1','Công nghệ Thông tin','Đại học','Chính quy','2023–2027',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(16,26,'23A10003','Trần Trang','2005-07-16','Nữ','Hà Nội','23A1','Công nghệ Thông tin','Đại học','Chính quy','2023–2027',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(17,27,'23A10004','Lê Bách','2005-09-23','Nam','Nam Định','23A2','Công nghệ Thông tin','Đại học','Chính quy','2023–2027',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(18,28,'22B10001','Phạm Nhật','2004-04-04','Nam','Hà Nội','22C1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(19,29,'22B10002','Hoàng Giang','2004-08-17','Nữ','Bắc Ninh','22C1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40'),(20,30,'22B10003','Vũ Nam','2003-12-30','Nam','Hà Nội','22C1','Hệ thống Thông tin','Đại học','Chính quy','2022–2026',0,130,0.00,0.00,'Đang học','2026-12-12 13:33:40','2026-12-12 13:33:40');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `study_requests`
--

DROP TABLE IF EXISTS `study_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `study_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `semester_id` bigint unsigned NOT NULL,
  `study_type` enum('retake','improvement') COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_grade_id` bigint unsigned NOT NULL,
  `status` enum('pending','opened','rejected','withdrawn') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `section_id` bigint unsigned DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `semester_id` (`semester_id`,`course_id`,`student_id`),
  KEY `student_id` (`student_id`),
  KEY `course_id` (`course_id`),
  KEY `previous_grade_id` (`previous_grade_id`),
  KEY `section_id` (`section_id`),
  KEY `reviewed_by` (`reviewed_by`),
  CONSTRAINT `study_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `study_requests_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  CONSTRAINT `study_requests_ibfk_3` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`),
  CONSTRAINT `study_requests_ibfk_4` FOREIGN KEY (`previous_grade_id`) REFERENCES `grades` (`id`),
  CONSTRAINT `study_requests_ibfk_5` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`),
  CONSTRAINT `study_requests_ibfk_6` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `study_requests_chk_1` CHECK (((`status` <> _utf8mb4'opened') or ((`section_id` is not null) and (`reviewed_by` is not null))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `study_requests`
--

LOCK TABLES `study_requests` WRITE;
/*!40000 ALTER TABLE `study_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `study_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `study_request_insert` BEFORE INSERT ON `study_requests` FOR EACH ROW BEGIN
    CALL edu_check_wish(NEW.student_id,NEW.course_id,NEW.semester_id,NEW.previous_grade_id,NEW.study_type,NEW.section_id);
    IF NEW.status IN ('opened','rejected') THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `study_request_update` BEFORE UPDATE ON `study_requests` FOR EACH ROW BEGIN
    CALL edu_check_wish(NEW.student_id,NEW.course_id,NEW.semester_id,NEW.previous_grade_id,NEW.study_type,NEW.section_id);
    IF NEW.status IN ('opened','rejected') THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `tuition_details`
--

DROP TABLE IF EXISTS `tuition_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tuition_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `enrollment_id` bigint unsigned NOT NULL,
  `course_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credits` smallint unsigned NOT NULL,
  `study_type` enum('regular','retake','improvement') COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_per_credit` bigint unsigned NOT NULL,
  `multiplier` tinyint GENERATED ALWAYS AS (if((`study_type` = _utf8mb4'regular'),1,2)) STORED,
  `amount` bigint unsigned GENERATED ALWAYS AS (((`credits` * `price_per_credit`) * `multiplier`)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollment_id` (`enrollment_id`),
  KEY `invoice_id` (`invoice_id`),
  CONSTRAINT `tuition_details_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `tuition_invoices` (`id`),
  CONSTRAINT `tuition_details_ibfk_2` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`),
  CONSTRAINT `tuition_details_chk_1` CHECK (((`credits` > 0) and (`price_per_credit` > 0)))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuition_details`
--

LOCK TABLES `tuition_details` WRITE;
/*!40000 ALTER TABLE `tuition_details` DISABLE KEYS */;
INSERT INTO `tuition_details` (`id`, `invoice_id`, `enrollment_id`, `course_name`, `section_code`, `credits`, `study_type`, `price_per_credit`) VALUES (1,1,4,'Cấu trúc dữ liệu và Giải thuật','ALG201.01',3,'regular',550000),(2,1,2,'Cơ sở dữ liệu nâng cao','DBI202.01',3,'regular',550000),(3,1,6,'Giải tích 1','MTH101.01',4,'regular',550000),(4,1,5,'Mạng máy tính','NET301.01',3,'regular',550000),(5,1,3,'Thiết kế giao diện người dùng','UXD201.01',3,'regular',550000),(6,1,1,'Lập trình Web','WEB302.01',3,'regular',550000);
/*!40000 ALTER TABLE `tuition_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tuition_invoices`
--

DROP TABLE IF EXISTS `tuition_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tuition_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `semester_id` bigint unsigned NOT NULL,
  `invoice_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `due_date` date NOT NULL,
  `discount_amount` bigint unsigned NOT NULL DEFAULT '0',
  `finalized_by` bigint unsigned NOT NULL,
  `finalized_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_code` (`invoice_code`),
  UNIQUE KEY `student_id` (`student_id`,`semester_id`),
  KEY `semester_id` (`semester_id`),
  KEY `finalized_by` (`finalized_by`),
  CONSTRAINT `tuition_invoices_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `tuition_invoices_ibfk_2` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`),
  CONSTRAINT `tuition_invoices_ibfk_3` FOREIGN KEY (`finalized_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuition_invoices`
--

LOCK TABLES `tuition_invoices` WRITE;
/*!40000 ALTER TABLE `tuition_invoices` DISABLE KEYS */;
INSERT INTO `tuition_invoices` VALUES (1,1,5,'HP-5-1','2026-12-24',0,1,'2026-12-15 01:14:22');
/*!40000 ALTER TABLE `tuition_invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tuition_rates`
--

DROP TABLE IF EXISTS `tuition_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tuition_rates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `academic_year` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Năm học dạng 2026-2027',
  `price_per_credit` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `academic_year` (`academic_year`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `tuition_rates_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`),
  CONSTRAINT `tuition_rates_chk_1` CHECK ((`price_per_credit` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuition_rates`
--

LOCK TABLES `tuition_rates` WRITE;
/*!40000 ALTER TABLE `tuition_rates` DISABLE KEYS */;
INSERT INTO `tuition_rates` VALUES (1,'2025-2026',500000,1,'2026-12-14 19:12:47'),(2,'2026-2027',550000,1,'2026-12-14 19:12:47');
/*!40000 ALTER TABLE `tuition_rates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sinh_vien',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'admin','admin','admin@edumanager.vn',NULL,'$2y$12$XoKdAW609aY9W1wgtYz.Xu4aXKE1t3jiO0l2ttCfR1QvjeMt3AtKq',NULL,NULL,NULL,'admin',1,NULL,'2026-12-12 13:33:40','2026-12-12 08:07:40','Phòng Đào tạo'),(2,1,'phongdaotao','phongdaotao','daotao@edumanager.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC',NULL,NULL,NULL,'admin',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Phòng Đào tạo'),(3,2,'gv.minhanh','Nguyễn Minh Anh','nguyen.minhanh@huce.edu.vn',NULL,'$2y$12$HK3AgrBI/SGJ0allIv8G8.3tYOZIMF7cTeNh1TOgPNAMBO5rCbHoe','0901234501',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-14 15:05:02','Khoa Công nghệ Thông tin'),(4,2,'gv.thuha','Trần Thu Hà','tran.thuha@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234502',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(5,2,'gv.hoangnam','Lê Hoàng Nam','le.hoangnam@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234503',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(6,2,'gv.vanthang','Phạm Văn Thắng','pham.vanthang@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234504',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(7,2,'gv.thibich','Nguyễn Thị Bích','nguyen.thibich@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234505',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(8,2,'gv.quynhnga','Đỗ Quỳnh Nga','do.quynhnga@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234506',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Toán – Tin'),(9,2,'gv.truongan','Hoàng Trường An','hoang.truongan@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234507',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(10,2,'gv.minhkhoa','Bùi Minh Khoa','bui.minhkhoa@huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0901234508',NULL,NULL,'giang_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','Khoa Công nghệ Thông tin'),(11,3,'22A10001','Nguyễn An','22a10001@student.huce.edu.vn',NULL,'$2y$12$2WaTuJ8KQzZN1bbpPBWslOxdBkCmN2ZhT.G6w1j.DbvSPNZVMGAIa','0912000001',NULL,'Số 10 Láng Hạ, Đống Đa, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 08:02:31','22A1'),(12,3,'sv.tran.linh','Trần Linh','22a10002@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000002',NULL,'25 Trần Phú, TP. Nam Định','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A1'),(13,3,'sv.le.tung','Lê Tùng','22a10003@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000003',NULL,'78 Điện Biên Phủ, HP','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A1'),(14,3,'sv.pham.my','Phạm Mỹ','22a10004@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000004',NULL,'45 Giảng Võ, Ba Đình, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A1'),(15,3,'sv.hoang.duc','Hoàng Đức','22a10005@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000005',NULL,'12 Lý Thái Tổ, TP. Thái Bình','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A1'),(16,3,'sv.vu.phuong','Vũ Phương','22a10006@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000006',NULL,'99 Hoàng Quốc Việt, Cầu Giấy, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A2'),(17,3,'sv.dang.tuan','Đặng Tuấn','22a10007@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000007',NULL,'56 Nguyễn Trãi, TP. Vinh','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22A2'),(18,3,'sv.bui.nga','Bùi Nga','22a10008@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000008',NULL,'33 Kim Mã, Ba Đình, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22B1'),(19,3,'sv.do.khanh','Đỗ Khánh','22a10009@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000009',NULL,'88 Hai Bà Trưng, VP','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22B1'),(20,3,'sv.ngo.hai','Ngô Hải','22a10010@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000010',NULL,'15 Phố Hiến, TP. Hưng Yên','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22B1'),(21,3,'sv.trinh.lan','Trịnh Lan','21a10001@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000011',NULL,'7 Trần Duy Hưng, Cầu Giấy, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','21A1'),(22,3,'sv.ly.minh','Lý Minh','21a10002@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000012',NULL,'62 Lê Lợi, TP. Thanh Hóa','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','21A1'),(23,3,'sv.cao.son','Cao Sơn','21a10003@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000013',NULL,'20 Nguyễn Chí Thanh, Đống Đa, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','21A2'),(24,3,'sv.dinh.anh','Đinh Anh','23a10001@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000014',NULL,'44 Trần Hưng Đạo, HD','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','23A1'),(25,3,'sv.nguyen.son','Nguyễn Sơn','23a10002@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000015',NULL,'8 Hùng Vương, TP. Việt Trì','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','23A1'),(26,3,'sv.tran.trang','Trần Trang','23a10003@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000016',NULL,'55 Đội Cấn, Ba Đình, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','23A1'),(27,3,'sv.le.bach','Lê Bách','23a10004@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000017',NULL,'30 Nguyễn Du, TP. Nam Định','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','23A2'),(28,3,'sv.pham.nhat','Phạm Nhật','22b10001@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000018',NULL,'11 Xuân Thủy, Cầu Giấy, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22C1'),(29,3,'sv.hoang.giang','Hoàng Giang','22b10002@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000019',NULL,'5 Lý Thái Tổ, TP. Bắc Ninh','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22C1'),(30,3,'sv.vu.nam','Vũ Nam','22b10003@student.huce.edu.vn',NULL,'$2y$12$LtQCDcOhCiIRCVwZNVJuSuqj.0sIDAOAeqVVHb3qpXqeFezYWKJFC','0912000020',NULL,'17 Láng, Đống Đa, HN','sinh_vien',1,NULL,'2026-12-12 13:33:40','2026-12-12 13:33:40','22C1');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_lecturer_calendar`
--

DROP TABLE IF EXISTS `v_lecturer_calendar`;
/*!50001 DROP VIEW IF EXISTS `v_lecturer_calendar`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_lecturer_calendar` AS SELECT 
 1 AS `session_id`,
 1 AS `section_id`,
 1 AS `semester_id`,
 1 AS `semester_code`,
 1 AS `is_active`,
 1 AS `lecturer_id`,
 1 AS `section_code`,
 1 AS `section_type`,
 1 AS `course_name`,
 1 AS `session_no`,
 1 AS `session_count`,
 1 AS `kind`,
 1 AS `starts_at`,
 1 AS `ends_at`,
 1 AS `room`,
 1 AS `is_provisional`,
 1 AS `status`,
 1 AS `note`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_section_calendar`
--

DROP TABLE IF EXISTS `v_section_calendar`;
/*!50001 DROP VIEW IF EXISTS `v_section_calendar`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_section_calendar` AS SELECT 
 1 AS `session_id`,
 1 AS `section_id`,
 1 AS `semester_id`,
 1 AS `semester_code`,
 1 AS `is_active`,
 1 AS `lecturer_id`,
 1 AS `section_code`,
 1 AS `section_type`,
 1 AS `course_name`,
 1 AS `session_no`,
 1 AS `session_count`,
 1 AS `kind`,
 1 AS `starts_at`,
 1 AS `ends_at`,
 1 AS `room`,
 1 AS `is_provisional`,
 1 AS `status`,
 1 AS `note`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_student_calendar`
--

DROP TABLE IF EXISTS `v_student_calendar`;
/*!50001 DROP VIEW IF EXISTS `v_student_calendar`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_student_calendar` AS SELECT 
 1 AS `student_id`,
 1 AS `session_id`,
 1 AS `section_id`,
 1 AS `semester_id`,
 1 AS `semester_code`,
 1 AS `is_active`,
 1 AS `lecturer_id`,
 1 AS `section_code`,
 1 AS `section_type`,
 1 AS `course_name`,
 1 AS `session_no`,
 1 AS `session_count`,
 1 AS `kind`,
 1 AS `starts_at`,
 1 AS `ends_at`,
 1 AS `room`,
 1 AS `is_provisional`,
 1 AS `status`,
 1 AS `note`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_study_options`
--

DROP TABLE IF EXISTS `v_study_options`;
/*!50001 DROP VIEW IF EXISTS `v_study_options`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_study_options` AS SELECT 
 1 AS `student_id`,
 1 AS `course_id`,
 1 AS `semester_id`,
 1 AS `grade_id`,
 1 AS `study_type`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_tuition_balances`
--

DROP TABLE IF EXISTS `v_tuition_balances`;
/*!50001 DROP VIEW IF EXISTS `v_tuition_balances`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_tuition_balances` AS SELECT 
 1 AS `invoice_id`,
 1 AS `invoice_code`,
 1 AS `student_id`,
 1 AS `semester_id`,
 1 AS `due_date`,
 1 AS `gross_amount`,
 1 AS `discount_amount`,
 1 AS `total_amount`,
 1 AS `paid_amount`,
 1 AS `balance`,
 1 AS `payment_status`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_tuition_estimates`
--

DROP TABLE IF EXISTS `v_tuition_estimates`;
/*!50001 DROP VIEW IF EXISTS `v_tuition_estimates`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_tuition_estimates` AS SELECT 
 1 AS `enrollment_id`,
 1 AS `student_id`,
 1 AS `semester_id`,
 1 AS `section_code`,
 1 AS `course_name`,
 1 AS `credits`,
 1 AS `study_type`,
 1 AS `price_per_credit`,
 1 AS `multiplier`,
 1 AS `amount`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping routines for database 'edumanager_db'
--
/*!50003 DROP PROCEDURE IF EXISTS `edu_build_calendar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_build_calendar`(IN p_section BIGINT UNSIGNED,IN p_first DATE,IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    DECLARE v_date,v_last DATE;
    DECLARE v_target,v_done INT DEFAULT 0;
    DECLARE v_start,v_end DATETIME;
    DECLARE v_room VARCHAR(50);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    START TRANSACTION;
    CALL edu_require_admin(p_admin);
    SELECT COALESCE(p_first,s.start_date),s.end_date,c.session_count INTO v_date,v_last,v_target
    FROM course_sections c JOIN semesters s ON s.id=c.semester_id WHERE c.id=p_section AND c.status<>'Đã hủy' FOR UPDATE;
    IF v_date IS NULL OR NOT EXISTS(SELECT 1 FROM section_schedules WHERE section_id=p_section)
       OR EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp không hợp lệ, thiếu ca tuần hoặc đã có lịch';
    END IF;
    WHILE v_done<v_target AND v_date<=v_last DO
        IF NOT EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=v_date) THEN
            BEGIN
                DECLARE v_finished BOOLEAN DEFAULT FALSE;
                DECLARE v_t1,v_t2 TIME;
                DECLARE slots CURSOR FOR SELECT start_time,end_time,room FROM section_schedules
                    WHERE section_id=p_section AND day_of_week=WEEKDAY(v_date)+2 ORDER BY start_time,id;
                DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_finished=TRUE;
                OPEN slots;
                slot_loop: WHILE v_done<v_target DO
                    FETCH slots INTO v_t1,v_t2,v_room;
                    IF v_finished THEN LEAVE slot_loop; END IF;
                    SET v_start=TIMESTAMP(v_date,v_t1),v_end=TIMESTAMP(v_date,v_t2),v_done=v_done+1;
                    INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,updated_by)
                    VALUES(p_section,v_done,v_start,v_end,v_room,p_admin);
                END WHILE;
                CLOSE slots;
            END;
        END IF;
        SET v_date=v_date+INTERVAL 1 DAY;
    END WHILE;
    IF v_done<>v_target THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không đủ tuần trong kỳ để xếp đủ buổi';
    END IF;
    SET v_start=v_start+INTERVAL 7 DAY,v_end=v_end+INTERVAL 7 DAY;
    WHILE EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=DATE(v_start)) DO
        SET v_start=v_start+INTERVAL 7 DAY,v_end=v_end+INTERVAL 7 DAY;
    END WHILE;
    INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,updated_by)
    VALUES(p_section,0,v_start,v_end,v_room,p_admin);
    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_calendar` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_calendar`(IN p_user BIGINT UNSIGNED, IN p_term BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    IF EXISTS(SELECT 1 FROM users WHERE id=p_user AND role='giang_vien' AND is_active=1) THEN
        SELECT v.* FROM v_lecturer_calendar v JOIN lecturers l ON l.id=v.lecturer_id
        WHERE l.user_id=p_user AND IF(p_term IS NULL,v.is_active=1,v.semester_id=p_term)
        ORDER BY v.starts_at;
    ELSE
        SELECT v.* FROM v_student_calendar v JOIN students s ON s.id=v.student_id
        JOIN users u ON u.id=s.user_id AND u.role='sinh_vien' AND u.is_active=1
        WHERE s.user_id=p_user AND IF(p_term IS NULL,v.is_active=1,v.semester_id=p_term)
        ORDER BY v.starts_at;
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_check_enrollment` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_check_enrollment`(IN p_student BIGINT UNSIGNED,IN p_section BIGINT UNSIGNED,
                                      OUT p_type VARCHAR(16),OUT p_grade BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    DECLARE v_term,v_course,v_lock BIGINT UNSIGNED;
    DECLARE v_mode VARCHAR(16);
    SELECT id INTO v_lock FROM students WHERE id=p_student FOR UPDATE;
    SELECT semester_id,course_id,section_type INTO v_term,v_course,v_mode FROM course_sections WHERE id=p_section FOR UPDATE;
    SET p_type='regular',p_grade=NULL;
    IF EXISTS(SELECT 1 FROM enrollments e JOIN course_sections cs ON cs.id=e.section_id
              WHERE e.student_id=p_student AND e.section_id<>p_section AND e.status='Đã đăng ký'
                AND cs.status<>'Đã hủy' AND cs.semester_id=v_term AND cs.course_id=v_course) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Đã đăng ký môn này trong kỳ';
    END IF;
    IF v_mode='requested' THEN
        SELECT MAX(grade_id),MAX(study_type) INTO p_grade,p_type FROM v_study_options
        WHERE student_id=p_student AND course_id=v_course AND semester_id=v_term;
        IF p_grade IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa có điểm đã công bố để học lại hoặc cải thiện';
        END IF;
        IF NOT EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section AND status='scheduled' AND session_no>0) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cần xếp lịch lớp nguyện vọng trước khi nhận đăng ký';
        END IF;
    ELSEIF EXISTS(SELECT 1 FROM v_study_options WHERE student_id=p_student AND course_id=v_course AND semester_id=v_term) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Môn đã có điểm, hãy chọn lớp nguyện vọng';
    END IF;
    IF EXISTS(SELECT 1 FROM section_sessions a JOIN section_sessions b
              ON a.starts_at<b.ends_at AND b.starts_at<a.ends_at AND a.section_id<>b.section_id
              JOIN enrollments e ON e.section_id=b.section_id AND e.student_id=p_student AND e.status='Đã đăng ký'
              JOIN course_sections cs ON cs.id=b.section_id AND cs.status<>'Đã hủy'
              WHERE a.section_id=p_section AND a.status='scheduled' AND b.status='scheduled') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Trùng lịch học hoặc thi của sinh viên';
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_check_wish` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_check_wish`(IN p_student BIGINT UNSIGNED,IN p_course BIGINT UNSIGNED,IN p_term BIGINT UNSIGNED,
                                IN p_grade BIGINT UNSIGNED,IN p_type VARCHAR(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                                IN p_section BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    IF NOT EXISTS(SELECT 1 FROM v_study_options WHERE student_id=p_student AND course_id=p_course
        AND semester_id=p_term AND grade_id=p_grade AND study_type=p_type) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Nguyện vọng không khớp kết quả đã công bố';
    END IF;
    IF p_section IS NOT NULL AND NOT EXISTS(SELECT 1 FROM course_sections WHERE id=p_section AND course_id=p_course
        AND semester_id=p_term AND section_type='requested' AND status<>'Đã hủy') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp nguyện vọng không đúng môn hoặc học kỳ';
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_close_day` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_close_day`(IN p_date DATE,IN p_reason VARCHAR(255),IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    START TRANSACTION;
    CALL edu_require_admin(p_admin);
    INSERT INTO campus_holidays(closed_on,reason,created_by) VALUES (p_date,p_reason,p_admin);
    UPDATE section_sessions SET status='paused',reason=p_reason,updated_by=p_admin,request_id=NULL
    WHERE starts_at>=p_date AND starts_at<p_date+INTERVAL 1 DAY AND status='scheduled';
    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_finalize_tuition` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_finalize_tuition`(IN p_student BIGINT UNSIGNED, IN p_term BIGINT UNSIGNED,
                                     IN p_due DATE, IN p_discount BIGINT UNSIGNED, IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    DECLARE v_id BIGINT UNSIGNED;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    START TRANSACTION;
    CALL edu_require_admin(p_admin);
    SELECT id INTO v_id FROM students WHERE id=p_student FOR UPDATE;
    IF EXISTS (SELECT 1 FROM registration_periods WHERE semester_id=p_term AND status<>'Đã đóng'
               AND end_date>=UTC_TIMESTAMP()+INTERVAL 7 HOUR) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa hết các đợt đăng ký của học kỳ';
    END IF;
    IF NOT EXISTS (SELECT 1 FROM v_tuition_estimates WHERE student_id=p_student AND semester_id=p_term AND amount IS NOT NULL) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa có đơn giá hoặc học phần hợp lệ';
    END IF;
    INSERT INTO tuition_invoices(student_id,semester_id,invoice_code,due_date,discount_amount,finalized_by)
    VALUES(p_student,p_term,CONCAT('HP-',p_term,'-',p_student),p_due,p_discount,p_admin);
    SET v_id=LAST_INSERT_ID();
    INSERT INTO tuition_details(invoice_id,enrollment_id,course_name,section_code,credits,study_type,price_per_credit)
    SELECT v_id,enrollment_id,course_name,section_code,credits,study_type,price_per_credit
    FROM v_tuition_estimates WHERE student_id=p_student AND semester_id=p_term;
    IF (SELECT SUM(amount) FROM tuition_details WHERE invoice_id=v_id)<p_discount THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Miễn giảm vượt học phí';
    END IF;
    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_require_admin` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_require_admin`(IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    IF NOT EXISTS(SELECT 1 FROM users WHERE id=p_admin AND role='admin' AND is_active=1) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cần tài khoản quản trị đang hoạt động';
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_review_schedule` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_review_schedule`(IN p_request BIGINT UNSIGNED,IN p_accept BOOLEAN,IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    DECLARE v_section BIGINT UNSIGNED;
    DECLARE v_no INT;
    DECLARE v_type VARCHAR(16);
    DECLARE v_reason VARCHAR(500);
    DECLARE v_room VARCHAR(50);
    DECLARE v_start,v_end DATETIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
    START TRANSACTION;
    CALL edu_require_admin(p_admin);
    SELECT section_id,session_no,request_type,reason,proposed_start,proposed_end,proposed_room
    INTO v_section,v_no,v_type,v_reason,v_start,v_end,v_room
    FROM schedule_change_requests WHERE id=p_request AND status='pending' FOR UPDATE;
    IF v_section IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không có yêu cầu chờ duyệt'; END IF;
    UPDATE schedule_change_requests SET status=IF(p_accept,'approved','rejected'),reviewed_by=p_admin,
        reviewed_at=CURRENT_TIMESTAMP WHERE id=p_request;
    IF p_accept THEN
        IF v_type='add' THEN
            UPDATE course_sections SET session_count=session_count+1 WHERE id=v_section;
            SELECT session_count INTO v_no FROM course_sections WHERE id=v_section;
            INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,reason,request_id,updated_by)
            VALUES (v_section,v_no,v_start,v_end,v_room,v_reason,p_request,p_admin);
        ELSE
            UPDATE section_sessions SET status=IF(v_type='pause','paused','scheduled'),
                starts_at=IF(v_type='move',v_start,starts_at),ends_at=IF(v_type='move',v_end,ends_at),
                room=IF(v_type='move',COALESCE(v_room,room),room),reason=v_reason,request_id=p_request,updated_by=p_admin
            WHERE section_id=v_section AND session_no=v_no;
            IF ROW_COUNT()<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không tìm thấy buổi để cập nhật'; END IF;
        END IF;
    END IF;
    COMMIT;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_set_rate` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_set_rate`(IN p_year VARCHAR(20), IN p_amount BIGINT UNSIGNED, IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
BEGIN
    CALL edu_require_admin(p_admin);
    SET p_year=REPLACE(REPLACE(REPLACE(p_year,'–','-'),'—','-'),' ','');
    IF p_year NOT REGEXP '^[0-9]{4}-[0-9]{4}$' OR CAST(RIGHT(p_year,4) AS UNSIGNED)<>CAST(LEFT(p_year,4) AS UNSIGNED)+1 OR p_amount<1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Năm học hoặc đơn giá không hợp lệ';
    END IF;
    INSERT INTO tuition_rates(academic_year,price_per_credit,updated_by) VALUES (p_year,p_amount,p_admin)
    ON DUPLICATE KEY UPDATE price_per_credit=p_amount,updated_by=p_admin;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `edu_validate_session` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `edu_validate_session`(IN p_id BIGINT UNSIGNED,IN p_section BIGINT UNSIGNED,IN p_no INT,
                                    IN p_start DATETIME,IN p_end DATETIME,
                                    IN p_room VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                                    IN p_state VARCHAR(16),IN p_request BIGINT UNSIGNED,IN p_admin BIGINT UNSIGNED)
    SQL SECURITY INVOKER
main: BEGIN
    DECLARE v_lecturer BIGINT UNSIGNED;
    DECLARE v_count INT;
    DECLARE v_first,v_last DATE;
    DECLARE v_status VARCHAR(255);
    CALL edu_require_admin(p_admin);
    SELECT c.lecturer_id,c.session_count,s.start_date,s.end_date,c.status INTO v_lecturer,v_count,v_first,v_last,v_status
    FROM course_sections c JOIN semesters s ON s.id=c.semester_id WHERE c.id=p_section FOR UPDATE;
    IF p_no>v_count OR DATE(p_start)<v_first OR DATE(p_end)>v_last THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vượt số buổi hoặc ngoài học kỳ';
    END IF;
    IF p_request IS NOT NULL AND NOT EXISTS(
        SELECT 1 FROM schedule_change_requests WHERE id=p_request AND section_id=p_section AND lecturer_id=v_lecturer
        AND (session_no=p_no OR request_type='add') AND status='approved'
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Yêu cầu thay đổi lịch chưa được duyệt hoặc sai buổi';
    END IF;
    IF p_state<>'scheduled' THEN LEAVE main; END IF;
    IF v_status='Đã hủy' OR EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=DATE(p_start)) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp đã hủy hoặc ngày nghỉ toàn trường';
    END IF;
    IF p_no=0 THEN
        IF (SELECT COUNT(*) FROM section_sessions WHERE section_id=p_section AND session_no>0
                AND status='scheduled' AND ends_at<=p_start)<>v_count THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Thi phải sau khi xếp đủ số buổi học';
        END IF;
    ELSEIF EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section AND session_no=0
                AND status='scheduled' AND starts_at<p_end) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Buổi học phải kết thúc trước buổi thi';
    END IF;
    IF EXISTS(
        SELECT 1 FROM section_sessions x JOIN course_sections c ON c.id=x.section_id AND c.status<>'Đã hủy'
        WHERE x.id<>p_id AND x.status='scheduled' AND x.starts_at<p_end AND p_start<x.ends_at
          AND (x.section_id=p_section OR c.lecturer_id=v_lecturer OR x.room=p_room OR EXISTS(
            SELECT 1 FROM enrollments a JOIN enrollments b ON b.student_id=a.student_id
            WHERE a.section_id=p_section AND b.section_id=x.section_id AND a.status='Đã đăng ký' AND b.status='Đã đăng ký'
          ))
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Trùng lịch lớp, giảng viên, sinh viên hoặc phòng';
    END IF;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `v_lecturer_calendar`
--

/*!50001 DROP VIEW IF EXISTS `v_lecturer_calendar`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_lecturer_calendar` AS select `v_section_calendar`.`session_id` AS `session_id`,`v_section_calendar`.`section_id` AS `section_id`,`v_section_calendar`.`semester_id` AS `semester_id`,`v_section_calendar`.`semester_code` AS `semester_code`,`v_section_calendar`.`is_active` AS `is_active`,`v_section_calendar`.`lecturer_id` AS `lecturer_id`,`v_section_calendar`.`section_code` AS `section_code`,`v_section_calendar`.`section_type` AS `section_type`,`v_section_calendar`.`course_name` AS `course_name`,`v_section_calendar`.`session_no` AS `session_no`,`v_section_calendar`.`session_count` AS `session_count`,`v_section_calendar`.`kind` AS `kind`,`v_section_calendar`.`starts_at` AS `starts_at`,`v_section_calendar`.`ends_at` AS `ends_at`,`v_section_calendar`.`room` AS `room`,`v_section_calendar`.`is_provisional` AS `is_provisional`,`v_section_calendar`.`status` AS `status`,`v_section_calendar`.`note` AS `note` from `v_section_calendar` where ((`v_section_calendar`.`lecturer_id` is not null) and (`v_section_calendar`.`starts_at` >= (cast((utc_timestamp() + interval 7 hour) as date) - interval 12 month))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_section_calendar`
--

/*!50001 DROP VIEW IF EXISTS `v_section_calendar`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_section_calendar` AS select `z`.`id` AS `session_id`,`z`.`section_id` AS `section_id`,`cs`.`semester_id` AS `semester_id`,`t`.`semester_code` AS `semester_code`,`t`.`is_active` AS `is_active`,`cs`.`lecturer_id` AS `lecturer_id`,`cs`.`section_code` AS `section_code`,`cs`.`section_type` AS `section_type`,`c`.`course_name` AS `course_name`,`z`.`session_no` AS `session_no`,`cs`.`session_count` AS `session_count`,`z`.`kind` AS `kind`,`z`.`starts_at` AS `starts_at`,`z`.`ends_at` AS `ends_at`,`z`.`room` AS `room`,`z`.`is_provisional` AS `is_provisional`,if(((`z`.`session_no` = 0) and (`z`.`status` = 'scheduled') and ((select count(0) from `section_sessions` `l` where ((`l`.`section_id` = `z`.`section_id`) and (`l`.`session_no` > 0) and (`l`.`status` = 'scheduled'))) < `cs`.`session_count`)),'paused',`z`.`status`) AS `status`,if((`z`.`status` = 'scheduled'),NULL,if((`z`.`request_id` is null),`z`.`reason`,'Điều chỉnh theo thông báo của Phòng Đào tạo')) AS `note` from (((`section_sessions` `z` join `course_sections` `cs` on((`cs`.`id` = `z`.`section_id`))) join `semesters` `t` on((`t`.`id` = `cs`.`semester_id`))) join `courses` `c` on((`c`.`id` = `cs`.`course_id`))) where (`cs`.`status` <> 'Đã hủy') */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_student_calendar`
--

/*!50001 DROP VIEW IF EXISTS `v_student_calendar`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_student_calendar` AS select `e`.`student_id` AS `student_id`,`v`.`session_id` AS `session_id`,`v`.`section_id` AS `section_id`,`v`.`semester_id` AS `semester_id`,`v`.`semester_code` AS `semester_code`,`v`.`is_active` AS `is_active`,`v`.`lecturer_id` AS `lecturer_id`,`v`.`section_code` AS `section_code`,`v`.`section_type` AS `section_type`,`v`.`course_name` AS `course_name`,`v`.`session_no` AS `session_no`,`v`.`session_count` AS `session_count`,`v`.`kind` AS `kind`,`v`.`starts_at` AS `starts_at`,`v`.`ends_at` AS `ends_at`,`v`.`room` AS `room`,`v`.`is_provisional` AS `is_provisional`,`v`.`status` AS `status`,`v`.`note` AS `note` from (`v_section_calendar` `v` join `enrollments` `e` on(((`e`.`section_id` = `v`.`section_id`) and (`e`.`status` = 'Đã đăng ký')))) where (`v`.`starts_at` >= (cast((utc_timestamp() + interval 7 hour) as date) - interval 12 month)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_study_options`
--

/*!50001 DROP VIEW IF EXISTS `v_study_options`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_study_options` AS select `ranked`.`student_id` AS `student_id`,`ranked`.`course_id` AS `course_id`,`ranked`.`semester_id` AS `semester_id`,`ranked`.`grade_id` AS `grade_id`,if((`ranked`.`final_score` < 4),'retake','improvement') AS `study_type` from (select `g`.`student_id` AS `student_id`,`cs`.`course_id` AS `course_id`,`target`.`id` AS `semester_id`,`g`.`id` AS `grade_id`,`g`.`final_score` AS `final_score`,row_number() OVER (PARTITION BY `g`.`student_id`,`cs`.`course_id`,`target`.`id` ORDER BY `old_term`.`end_date` desc,`g`.`id` desc )  AS `priority_no` from ((((`grades` `g` join `enrollments` `e` on(((`e`.`section_id` = `g`.`section_id`) and (`e`.`student_id` = `g`.`student_id`) and (`e`.`status` = 'Đã đăng ký')))) join `course_sections` `cs` on(((`cs`.`id` = `g`.`section_id`) and (`cs`.`grade_status` = 'Đã công bố') and (`cs`.`status` <> 'Đã hủy')))) join `semesters` `old_term` on((`old_term`.`id` = `cs`.`semester_id`))) join `semesters` `target` on((`target`.`start_date` > `old_term`.`end_date`))) where ((`g`.`final_score` is not null) and (`g`.`attendance_score` is not null) and (`g`.`midterm_score` is not null) and (`g`.`final_exam_score` is not null))) `ranked` where (`ranked`.`priority_no` = 1) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_tuition_balances`
--

/*!50001 DROP VIEW IF EXISTS `v_tuition_balances`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_tuition_balances` AS select `i`.`id` AS `invoice_id`,`i`.`invoice_code` AS `invoice_code`,`i`.`student_id` AS `student_id`,`i`.`semester_id` AS `semester_id`,`i`.`due_date` AS `due_date`,`d`.`gross_amount` AS `gross_amount`,`i`.`discount_amount` AS `discount_amount`,(`d`.`gross_amount` - `i`.`discount_amount`) AS `total_amount`,coalesce(`p`.`paid`,0) AS `paid_amount`,((cast(`d`.`gross_amount` as signed) - cast(`i`.`discount_amount` as signed)) - coalesce(`p`.`paid`,0)) AS `balance`,(case when (coalesce(`p`.`paid`,0) >= (`d`.`gross_amount` - `i`.`discount_amount`)) then 'paid' when (`i`.`due_date` < cast((utc_timestamp() + interval 7 hour) as date)) then 'overdue' when (`p`.`paid` > 0) then 'partial' else 'unpaid' end) AS `payment_status` from ((`tuition_invoices` `i` join (select `tuition_details`.`invoice_id` AS `invoice_id`,sum(`tuition_details`.`amount`) AS `gross_amount` from `tuition_details` group by `tuition_details`.`invoice_id`) `d` on((`i`.`id` = `d`.`invoice_id`))) left join (select `payments`.`invoice_id` AS `invoice_id`,sum(`payments`.`amount`) AS `paid` from `payments` where (`payments`.`status` = 'success') group by `payments`.`invoice_id`) `p` on((`p`.`invoice_id` = `i`.`id`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_tuition_estimates`
--

/*!50001 DROP VIEW IF EXISTS `v_tuition_estimates`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY INVOKER */
/*!50001 VIEW `v_tuition_estimates` AS select `e`.`id` AS `enrollment_id`,`e`.`student_id` AS `student_id`,`cs`.`semester_id` AS `semester_id`,`cs`.`section_code` AS `section_code`,`c`.`course_name` AS `course_name`,`c`.`credits` AS `credits`,`e`.`study_type` AS `study_type`,`r`.`price_per_credit` AS `price_per_credit`,if((`e`.`study_type` = 'regular'),1,2) AS `multiplier`,((`c`.`credits` * `r`.`price_per_credit`) * if((`e`.`study_type` = 'regular'),1,2)) AS `amount` from ((((`enrollments` `e` join `course_sections` `cs` on((`cs`.`id` = `e`.`section_id`))) join `semesters` `s` on((`s`.`id` = `cs`.`semester_id`))) join `courses` `c` on((`c`.`id` = `cs`.`course_id`))) left join `tuition_rates` `r` on((`r`.`academic_year` = replace(replace(replace(`s`.`academic_year`,'–','-'),'—','-'),' ','')))) where ((`e`.`status` = 'Đã đăng ký') and (`cs`.`status` <> 'Đã hủy')) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 12:45:56
