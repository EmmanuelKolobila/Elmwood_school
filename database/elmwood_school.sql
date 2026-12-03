-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: elmwood_school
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
-- Table structure for table `academic_terms`
--

DROP TABLE IF EXISTS `academic_terms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_terms` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` int(10) unsigned NOT NULL,
  `name` varchar(40) NOT NULL,
  `term_number` tinyint(4) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `academic_year_id` (`academic_year_id`),
  CONSTRAINT `academic_terms_ibfk_1` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_terms`
--

LOCK TABLES `academic_terms` WRITE;
/*!40000 ALTER TABLE `academic_terms` DISABLE KEYS */;
INSERT INTO `academic_terms` VALUES (1,1,'Term 1 (Autumn)',1,'2026-09-01','2026-12-15',1,'2026-11-16 09:10:32'),(2,1,'Term 2 (Spring)',2,'2027-01-08','2027-04-05',0,'2026-11-16 09:10:32'),(3,1,'Term 3 (Summer)',3,'2027-04-26','2027-07-15',0,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `academic_terms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `academic_years`
--

DROP TABLE IF EXISTS `academic_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_years` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(40) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_years`
--

LOCK TABLES `academic_years` WRITE;
/*!40000 ALTER TABLE `academic_years` DISABLE KEYS */;
INSERT INTO `academic_years` VALUES (1,'2026/2027','2026-09-01','2027-07-15',1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `academic_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessments`
--

DROP TABLE IF EXISTS `assessments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `title` varchar(100) NOT NULL,
  `assessment_type` enum('Classwork','Homework','Mid-Term Exam','End-Term Exam','Continuous Assessment') NOT NULL DEFAULT 'Continuous Assessment',
  `max_marks` decimal(5,2) NOT NULL DEFAULT 100.00,
  `weight_percentage` decimal(5,2) NOT NULL DEFAULT 100.00,
  `assessment_date` date NOT NULL,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  KEY `subject_id` (`subject_id`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `term_id` (`term_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `assessments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assessments_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assessments_ibfk_3` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assessments_ibfk_4` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assessments_ibfk_5` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessments`
--

LOCK TABLES `assessments` WRITE;
/*!40000 ALTER TABLE `assessments` DISABLE KEYS */;
INSERT INTO `assessments` VALUES (1,6,1,1,1,'Phonics & Early Reading Quiz 1','Continuous Assessment',50.00,40.00,'2026-11-02',2,'2026-11-16 12:21:07'),(2,6,2,1,1,'Numbers to 20 & Addition Test','Continuous Assessment',100.00,40.00,'2026-11-09',2,'2026-11-16 12:21:07');
/*!40000 ALTER TABLE `assessments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assignments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `due_date` date NOT NULL,
  `max_marks` decimal(5,2) DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  KEY `subject_id` (`subject_id`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assignments_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES (2,6,2,1,'Fractions & Shape Halves Activity','Complete pages 12-14 in the Numeracy Workbook. Color the half shapes accurately.','2026-11-21',20.00,NULL,1,'2026-11-16 12:23:03');
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent','Late','Excused') NOT NULL DEFAULT 'Present',
  `recorded_by` int(10) unsigned NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_attendance_date` (`student_id`,`date`),
  KEY `recorded_by` (`recorded_by`),
  KEY `idx_attendance_class_date` (`class_id`,`date`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (1,1,6,'2026-11-13','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(2,2,9,'2026-11-13','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(3,1,6,'2026-11-12','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(4,2,9,'2026-11-12','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(5,1,6,'2026-11-11','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(6,2,9,'2026-11-11','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(7,1,6,'2026-11-10','Late',2,'Traffic delay on Entebbe Road','2026-11-16 12:21:07','2026-11-16 12:21:07'),(8,2,9,'2026-11-10','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(9,1,6,'2026-11-09','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(10,2,9,'2026-11-09','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(11,1,6,'2026-11-06','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(12,2,9,'2026-11-06','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(13,1,6,'2026-11-05','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(14,2,9,'2026-11-05','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(15,1,6,'2026-11-04','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(16,2,9,'2026-11-04','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(17,1,6,'2026-11-03','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(18,2,9,'2026-11-03','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(19,1,6,'2026-11-02','Excused',2,'Dental checkup with note','2026-11-16 12:21:07','2026-11-16 12:21:07'),(20,2,9,'2026-11-02','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(21,1,6,'2026-10-30','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(22,2,9,'2026-10-30','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(23,1,6,'2026-10-29','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(24,2,9,'2026-10-29','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(25,1,6,'2026-10-28','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(26,2,9,'2026-10-28','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(27,1,6,'2026-10-27','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(28,2,9,'2026-10-27','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(29,1,6,'2026-10-26','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(30,2,9,'2026-10-26','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(91,4,6,'2026-11-17','Present',2,NULL,'2026-11-17 16:27:49','2026-11-17 16:27:49'),(92,3,6,'2026-11-17','Present',2,NULL,'2026-11-17 16:27:49','2026-11-17 16:27:49'),(93,1,6,'2026-11-17','Present',2,NULL,'2026-11-17 16:27:49','2026-11-17 16:27:49');
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_remarks`
--

DROP TABLE IF EXISTS `attendance_remarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance_remarks` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `attendance_id` int(10) unsigned NOT NULL,
  `remark_type` enum('General','Medical','LateReason','AuthorisedAbsence') NOT NULL DEFAULT 'General',
  `note` text NOT NULL,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `attendance_id` (`attendance_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `attendance_remarks_ibfk_1` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_remarks_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_remarks`
--

LOCK TABLES `attendance_remarks` WRITE;
/*!40000 ALTER TABLE `attendance_remarks` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendance_remarks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `role_key` varchar(40) DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` varchar(50) DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_module` (`module`),
  KEY `idx_audit_date` (`created_at`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(2,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(3,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(4,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(5,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(6,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(7,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 12:24:04'),(8,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:34:27'),(9,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:34:27'),(10,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:34:27'),(11,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:34:27'),(12,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:35:16'),(13,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:35:16'),(14,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:35:16'),(15,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:35:16'),(16,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:46:28'),(17,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:49:09'),(18,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:49:35'),(19,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:53:10'),(20,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:53:10'),(21,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:53:10'),(22,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:53:10'),(23,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:57:37'),(24,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:21:45'),(25,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:21:46'),(26,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:21:46'),(27,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:21:46'),(28,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:22:13'),(29,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:22:14'),(30,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:22:14'),(31,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:22:14'),(32,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:02:20'),(33,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:17:06'),(34,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:17:27'),(35,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:23:59'),(36,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:49:37'),(37,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 09:09:12'),(38,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 10:04:56'),(39,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:17:27'),(40,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:19:18'),(41,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:20:02'),(42,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Linux; Android 14; Pixel 9) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-17 14:46:28'),(43,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Linux; Android 14; Pixel 9) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-17 14:47:05'),(44,3,'parent','student_drop_off_signin','student_drop_offs','1',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:46:49'),(45,1,'super_admin','student_drop_off_signin','student_drop_offs','2',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:46:49'),(46,3,'parent','student_drop_off_signin','student_drop_offs','3',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:50:16'),(47,1,'super_admin','student_drop_off_signin','student_drop_offs','4',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:50:16'),(48,3,'parent','student_drop_off_signin','student_drop_offs','5',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:50:41'),(49,1,'super_admin','student_drop_off_signin','student_drop_offs','6',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:50:41'),(50,3,'parent','student_drop_off_signin','student_drop_offs','7',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:51:05'),(51,1,'super_admin','student_drop_off_signin','student_drop_offs','8',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:51:05'),(52,3,'parent','student_drop_off_signin','student_drop_offs','9',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:51:31'),(53,1,'super_admin','student_drop_off_signin','student_drop_offs','10',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:51:31'),(54,3,'parent','student_drop_off_signin','student_drop_offs','11',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:52:13'),(55,1,'super_admin','student_drop_off_signin','student_drop_offs','12',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:52:13'),(56,3,'parent','student_drop_off_signin','student_drop_offs','13',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:52:54'),(57,1,'super_admin','student_drop_off_signin','student_drop_offs','14',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:52:54'),(58,2,'class_teacher','student_drop_off_signin','student_drop_offs','15',NULL,'{\"student_name\":\"Sophia Davis\",\"sign_in_time\":\"07:50:00\",\"method\":\"Teacher\"}','127.0.0.1','','2026-11-17 15:52:54'),(59,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 15:57:54'),(60,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 15:58:20'),(61,3,'parent','student_drop_off_signin','student_drop_offs','16',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"16:03:47\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:03:47'),(62,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:04:10'),(63,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:04:32'),(64,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:18:39'),(65,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:19:00'),(66,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:23:00'),(67,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:23:10'),(68,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:29:29'),(69,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:29:51'),(70,3,'parent','student_drop_off_signin','student_drop_offs','17',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:42:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 16:50:14');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authorised_pickup_persons`
--

DROP TABLE IF EXISTS `authorised_pickup_persons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `authorised_pickup_persons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `relationship` varchar(60) NOT NULL,
  `phone_number` varchar(40) NOT NULL,
  `id_type` enum('National ID','Passport','Driving License','Other') NOT NULL DEFAULT 'National ID',
  `id_number` varchar(60) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `authorised_pickup_persons_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `authorised_pickup_persons_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authorised_pickup_persons`
--

LOCK TABLES `authorised_pickup_persons` WRITE;
/*!40000 ALTER TABLE `authorised_pickup_persons` DISABLE KEYS */;
INSERT INTO `authorised_pickup_persons` VALUES (1,1,1,'Mary Davis','Mother','+256 700 333 444','National ID','CF9823412098K',NULL,1,'2026-11-16 17:10:37'),(2,1,1,'James Mukasa','Authorised Driver','+256 772 555 777','Driving License','DL-UG-882319',NULL,1,'2026-11-16 17:10:37'),(3,2,1,'Mary Davis','Mother','+256 700 333 444','National ID','CF9823412098K',NULL,1,'2026-11-16 17:10:37'),(4,2,1,'James Mukasa','Authorised Driver','+256 772 555 777','Driving License','DL-UG-882319',NULL,1,'2026-11-16 17:10:37');
/*!40000 ALTER TABLE `authorised_pickup_persons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campus_settings`
--

DROP TABLE IF EXISTS `campus_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campus_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `school_name` varchar(150) NOT NULL DEFAULT 'Elmwood International School',
  `latitude` decimal(10,8) NOT NULL DEFAULT 0.34759600,
  `longitude` decimal(11,8) NOT NULL DEFAULT 32.58252000,
  `approaching_distance_km` decimal(5,2) NOT NULL DEFAULT 1.00,
  `campus_geofence_meters` int(10) unsigned NOT NULL DEFAULT 100,
  `address` text NOT NULL,
  `contact_phone` varchar(50) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `map_provider` varchar(50) NOT NULL DEFAULT 'openstreetmap',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campus_settings`
--

LOCK TABLES `campus_settings` WRITE;
/*!40000 ALTER TABLE `campus_settings` DISABLE KEYS */;
INSERT INTO `campus_settings` VALUES (1,'Elmwood International School',0.34759600,32.58252000,1.00,120,'Plot 14, Acacia Avenue, Kololo, Kampala, Uganda','+256 700 123 456','info@elmwoodschool.ac','openstreetmap',1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `campus_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `class_subjects`
--

DROP TABLE IF EXISTS `class_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `class_subjects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_class_subj_yr` (`class_id`,`subject_id`,`academic_year_id`),
  KEY `subject_id` (`subject_id`),
  KEY `academic_year_id` (`academic_year_id`),
  CONSTRAINT `class_subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `class_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `class_subjects_ibfk_3` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_subjects`
--

LOCK TABLES `class_subjects` WRITE;
/*!40000 ALTER TABLE `class_subjects` DISABLE KEYS */;
/*!40000 ALTER TABLE `class_subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` int(10) unsigned NOT NULL,
  `key_stage_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(60) NOT NULL,
  `nickname` varchar(60) NOT NULL,
  `room_number` varchar(30) DEFAULT NULL,
  `capacity` int(11) NOT NULL DEFAULT 25,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `department_id` (`department_id`),
  KEY `key_stage_id` (`key_stage_id`),
  CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `classes_ibfk_2` FOREIGN KEY (`key_stage_id`) REFERENCES `key_stages` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (1,1,1,'Little Tots','Sprouts','EY-01',15,1,1,'2026-11-16 09:10:32'),(2,1,1,'Pre Nursery','Saplings','EY-02',18,2,1,'2026-11-16 09:10:32'),(3,1,1,'Nursery 1','Birch Grove','EY-03',20,3,1,'2026-11-16 09:10:32'),(4,1,1,'Nursery 2','Apple Blossom','EY-04',20,4,1,'2026-11-16 09:10:32'),(5,1,1,'Reception','Tulip Tree','EY-05',22,5,1,'2026-11-16 09:10:32'),(6,2,2,'Year 1','Cedar','P1-01',25,6,1,'2026-11-16 09:10:32'),(7,2,2,'Year 2','Maple','P1-02',25,7,1,'2026-11-16 09:10:32'),(8,2,3,'Year 3','Oak','P2-01',25,8,1,'2026-11-16 09:10:32'),(9,2,3,'Year 4','Aspen','P2-02',25,9,1,'2026-11-16 09:10:32'),(10,2,3,'Year 5','Pine','P2-03',25,10,1,'2026-11-16 09:10:32'),(11,2,3,'Year 6','Elm','P2-04',25,11,1,'2026-11-16 09:10:32'),(12,3,4,'AROA iCan Centre','AROA iCan Centre','SEND-01',12,12,1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Early Years Foundation Stage (EYFS)','EYFS','Early Childhood education nurturing playful inquiry and foundational motor & social skills',1,1,'2026-11-16 09:10:32'),(2,'Primary Department','PRIMARY','Rigorous primary education spanning Key Stage 1 and Key Stage 2',2,1,'2026-11-16 09:10:32'),(3,'Special Education Needs (SEND)','SEND','AROA iCan Centre - dedicated individualised learning support and therapeutic education',3,1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `drop_off_audit_logs`
--

DROP TABLE IF EXISTS `drop_off_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `drop_off_audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `drop_off_id` int(10) unsigned NOT NULL,
  `original_sign_in_time` time NOT NULL,
  `new_sign_in_time` time NOT NULL,
  `original_method` varchar(50) NOT NULL,
  `new_method` varchar(50) NOT NULL,
  `original_remarks` text DEFAULT NULL,
  `new_remarks` text DEFAULT NULL,
  `reason` text NOT NULL,
  `corrected_by_user_id` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_doal_dropoff` (`drop_off_id`),
  KEY `fk_doal_user` (`corrected_by_user_id`),
  CONSTRAINT `fk_doal_dropoff` FOREIGN KEY (`drop_off_id`) REFERENCES `student_drop_offs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_doal_user` FOREIGN KEY (`corrected_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `drop_off_audit_logs`
--

LOCK TABLES `drop_off_audit_logs` WRITE;
/*!40000 ALTER TABLE `drop_off_audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `drop_off_audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `examination_results`
--

DROP TABLE IF EXISTS `examination_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `examination_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `assessment_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `marks_obtained` decimal(5,2) NOT NULL,
  `grade` varchar(10) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `recorded_by` int(10) unsigned NOT NULL,
  `approved_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_assessment_student` (`assessment_id`,`student_id`),
  KEY `student_id` (`student_id`),
  KEY `recorded_by` (`recorded_by`),
  KEY `approved_by` (`approved_by`),
  CONSTRAINT `examination_results_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `examination_results_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `examination_results_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`),
  CONSTRAINT `examination_results_ibfk_4` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `examination_results`
--

LOCK TABLES `examination_results` WRITE;
/*!40000 ALTER TABLE `examination_results` DISABLE KEYS */;
INSERT INTO `examination_results` VALUES (1,1,1,47.00,'A*','Superb phonics sound blending and sentence comprehension.',1,2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(2,2,1,88.00,'A','Strong number bonds and clear workings.',1,2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07');
/*!40000 ALTER TABLE `examination_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_notices`
--

DROP TABLE IF EXISTS `fee_notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_notices` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `notice_number` varchar(40) NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `target_type` enum('All Parents','Selected Parents','Class','Individual') NOT NULL DEFAULT 'All Parents',
  `target_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `due_date` date NOT NULL,
  `payment_instructions` text NOT NULL,
  `created_by` int(10) unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `notice_number` (`notice_number`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `term_id` (`term_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `fee_notices_ibfk_1` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_notices_ibfk_2` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_notices_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_notices`
--

LOCK TABLES `fee_notices` WRITE;
/*!40000 ALTER TABLE `fee_notices` DISABLE KEYS */;
INSERT INTO `fee_notices` VALUES (1,'EIS-FN-2026-0001',1,1,'All Parents',NULL,'Term 1 2025/2026 Tuition & School Services Fee Notice','Tuition (GHA 1,800,000) + Meals Scheme (GHA 450,000) + ICT Levy (GHA 200,000)',2450000.00,'2026-12-11','Bank: Standard Chartered Bank Uganda\nAccount: Elmwood International School\nAccount No: 0100 2345 6789 00\nBranch: Speke Road, Kampala\nSwift: SCBLUGKX\nRef: Quote Student ID & Full Name on all deposits/transfers.',1,1,'2026-11-16 15:51:57');
/*!40000 ALTER TABLE `fee_notices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_payments`
--

DROP TABLE IF EXISTS `fee_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_fee_record_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method_note` varchar(60) NOT NULL DEFAULT 'Bank Deposit / Cash / Transfer',
  `reference_number` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(10) unsigned NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_number` (`receipt_number`),
  KEY `student_fee_record_id` (`student_fee_record_id`),
  KEY `student_id` (`student_id`),
  KEY `recorded_by` (`recorded_by`),
  KEY `idx_payment_receipt` (`receipt_number`),
  CONSTRAINT `fee_payments_ibfk_1` FOREIGN KEY (`student_fee_record_id`) REFERENCES `student_fee_records` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_payments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_payments_ibfk_3` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_payments`
--

LOCK TABLES `fee_payments` WRITE;
/*!40000 ALTER TABLE `fee_payments` DISABLE KEYS */;
INSERT INTO `fee_payments` VALUES (1,1,1,1500000.00,'2026-11-11','Bank Deposit Slip','SCB-DEP-982341','First installment deposited by father Marcus Davis at Speke Road branch',1,'EIS-REC-2026-0001','2026-11-16 15:51:57');
/*!40000 ALTER TABLE `fee_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_structures`
--

DROP TABLE IF EXISTS `fee_structures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_structures` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `fee_title` varchar(120) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `term_id` (`term_id`),
  KEY `department_id` (`department_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `fee_structures_ibfk_1` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_structures_ibfk_2` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_structures_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fee_structures_ibfk_4` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_structures`
--

LOCK TABLES `fee_structures` WRITE;
/*!40000 ALTER TABLE `fee_structures` DISABLE KEYS */;
INSERT INTO `fee_structures` VALUES (1,1,1,2,NULL,'Primary Key Stage 1 Tuition Fee',1800000.00,'Core academic curriculum, learning materials, and laboratory resources','2026-11-16 15:51:57'),(2,1,1,NULL,NULL,'Meals & Daily Nutrition Scheme',450000.00,'Morning break snack and hot balanced three-course lunch','2026-11-16 15:51:57'),(3,1,1,NULL,NULL,'Development & Campus ICT Levy',200000.00,'Interactive smartboards and technology maintenance','2026-11-16 15:51:57');
/*!40000 ALTER TABLE `fee_structures` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grading_scales`
--

DROP TABLE IF EXISTS `grading_scales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grading_scales` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `grade` varchar(10) NOT NULL,
  `min_score` decimal(5,2) NOT NULL,
  `max_score` decimal(5,2) NOT NULL,
  `grade_point` decimal(4,2) NOT NULL DEFAULT 0.00,
  `description` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grading_scales`
--

LOCK TABLES `grading_scales` WRITE;
/*!40000 ALTER TABLE `grading_scales` DISABLE KEYS */;
INSERT INTO `grading_scales` VALUES (1,'A*',90.00,100.00,4.00,'Outstanding Mastery & Distinction',1),(2,'A',80.00,89.99,4.00,'Excellent Academic Achievement',1),(3,'B',70.00,79.99,3.00,'Very Good Competence',1),(4,'C',60.00,69.99,2.00,'Good Standard Progression',1),(5,'D',50.00,59.99,1.00,'Satisfactory / Working Towards',1),(6,'E',40.00,49.99,0.50,'Emerging Need for Support',1),(7,'F',0.00,39.99,0.00,'Requires Intensive Intervention',1);
/*!40000 ALTER TABLE `grading_scales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `key_stages`
--

DROP TABLE IF EXISTS `key_stages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `key_stages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` int(10) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `key_stages_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `key_stages`
--

LOCK TABLES `key_stages` WRITE;
/*!40000 ALTER TABLE `key_stages` DISABLE KEYS */;
INSERT INTO `key_stages` VALUES (1,1,'Early Years','EY','Foundation stage for learners aged 1 to 5 years',1),(2,2,'Key Stage 1','KS1','Infant primary stage covering Years 1 and 2',2),(3,2,'Key Stage 2','KS2','Junior primary stage covering Years 3, 4, 5 and 6',3),(4,3,'Individual Support','SEND_IND','Specialised developmental stages at AROA iCan Centre',4);
/*!40000 ALTER TABLE `key_stages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `learning_materials`
--

DROP TABLE IF EXISTS `learning_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `learning_materials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(10) unsigned DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `class_id` (`class_id`),
  KEY `subject_id` (`subject_id`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `learning_materials_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `learning_materials_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `learning_materials_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `learning_materials`
--

LOCK TABLES `learning_materials` WRITE;
/*!40000 ALTER TABLE `learning_materials` DISABLE KEYS */;
/*!40000 ALTER TABLE `learning_materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `location_sessions`
--

DROP TABLE IF EXISTS `location_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `location_sessions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `ended_at` datetime DEFAULT NULL,
  `last_latitude` decimal(10,8) DEFAULT NULL,
  `last_longitude` decimal(11,8) DEFAULT NULL,
  `last_accuracy` decimal(8,2) DEFAULT NULL,
  `last_update_at` datetime DEFAULT NULL,
  `has_notified_approaching` tinyint(1) NOT NULL DEFAULT 0,
  `has_notified_arrived` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_request_id` (`pickup_request_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `location_sessions_ibfk_1` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `location_sessions_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `location_sessions`
--

LOCK TABLES `location_sessions` WRITE;
/*!40000 ALTER TABLE `location_sessions` DISABLE KEYS */;
INSERT INTO `location_sessions` VALUES (1,2,1,1,'2026-11-17 08:13:39',NULL,0.34799600,32.58252000,NULL,'2026-11-17 08:13:39',1,1);
/*!40000 ALTER TABLE `location_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `location_updates`
--

DROP TABLE IF EXISTS `location_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `location_updates` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `location_session_id` int(10) unsigned NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `accuracy` decimal(8,2) DEFAULT NULL,
  `speed` decimal(8,2) DEFAULT NULL,
  `distance_to_school` decimal(10,2) NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_loc_session` (`location_session_id`),
  CONSTRAINT `location_updates_ibfk_1` FOREIGN KEY (`location_session_id`) REFERENCES `location_sessions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `location_updates`
--

LOCK TABLES `location_updates` WRITE;
/*!40000 ALTER TABLE `location_updates` DISABLE KEYS */;
INSERT INTO `location_updates` VALUES (1,1,0.37909600,32.58252000,NULL,NULL,3502.64,'2026-11-17 08:13:39'),(2,1,0.35479600,32.58252000,NULL,NULL,800.60,'2026-11-17 08:13:39'),(3,1,0.34799600,32.58252000,NULL,NULL,44.48,'2026-11-17 08:13:39');
/*!40000 ALTER TABLE `location_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_files`
--

DROP TABLE IF EXISTS `media_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media_files` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `activity_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(120) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` enum('image','video','document') NOT NULL DEFAULT 'image',
  `file_size` int(10) unsigned NOT NULL DEFAULT 0,
  `caption` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `activity_id` (`activity_id`),
  CONSTRAINT `media_files_ibfk_1` FOREIGN KEY (`activity_id`) REFERENCES `school_activities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_files`
--

LOCK TABLES `media_files` WRITE;
/*!40000 ALTER TABLE `media_files` DISABLE KEYS */;
/*!40000 ALTER TABLE `media_files` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message_recipients`
--

DROP TABLE IF EXISTS `message_recipients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `message_recipients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `message_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_message_user` (`message_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `message_recipients_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `message_recipients_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_recipients`
--

LOCK TABLES `message_recipients` WRITE;
/*!40000 ALTER TABLE `message_recipients` DISABLE KEYS */;
INSERT INTO `message_recipients` VALUES (1,1,3,0,NULL),(2,2,2,0,NULL);
/*!40000 ALTER TABLE `message_recipients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` int(10) unsigned NOT NULL,
  `recipient_group` enum('All Parents','Selected Parents','Class Parents','Individual Parent','All Teachers','Selected Teachers','All Staff','Selected Staff') NOT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sender_id` (`sender_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,'All Parents',NULL,'Term 1 Parent-Teacher Academic Consultation Notice','Dear Elmwood Parents and Guardians,\n\nWe cordially invite you to our upcoming Parent-Teacher Academic Consultation Sessions scheduled for next week. This is an invaluable opportunity to review your child\'s progress, discuss term assessment reports, and partner with class and subject teachers on future learning milestones.\n\nIndividual time slots have been allocated. Please contact the front desk if you require any adjustments.\n\nWarm regards,\nOffice of the Head Teacher\nElmwood International School',NULL,'2026-11-17 14:15:19'),(2,1,'All Teachers',NULL,'Staff Professional Development: Digital Learning & Inclusivity','Colleagues,\n\nPlease be reminded that our termly Professional Development session on \'Differentiated Learning & Inclusive Classrooms\' in collaboration with the AROA iCan Centre will take place this Friday at 3:30 PM in the Main Staff Conference Room.\n\nAttendance is mandatory for all primary and EYFS educators.\n\nAcademic Affairs\nElmwood International School',NULL,'2026-11-17 14:15:19');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','success','urgent') NOT NULL DEFAULT 'info',
  `icon` varchar(50) DEFAULT 'fa-bell',
  `link_url` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notif_user_read` (`user_id`,`is_read`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,3,'Term 1 Parent-Teacher Academic Consultation Notice','Dear Elmwood Parents and Guardians,\n\nWe cordially invite you to our upcoming Parent-Teacher Academic Consultation Sessions scheduled for next week. Th...','info','fa-bullhorn','/announcements',0,NULL,'2026-11-17 14:15:19'),(2,2,'Staff Professional Development: Digital Learning & Inclusivity','Colleagues,\n\nPlease be reminded that our termly Professional Development session on \'Differentiated Learning & Inclusive Classrooms\' in collaboration ...','info','fa-bullhorn','/announcements',0,NULL,'2026-11-17 14:15:19'),(3,1,'New Website Inquiry: Admission Inquiry for Little Tots (Sprouts) 2026/2027','From: Dr. Sarah Atuhaire (sarah.atuhaire@example.com / +256 702 444 888)\n\nHello Admissions Office, I am inquiring about the registration requirements and term dates for the Little Tots Sprouts class for my 3-year-old daughter. Could you kindly email me the fee schedule and prospectus?','info','fa-envelope',NULL,0,NULL,'2026-11-17 12:15:19'),(4,1,'New Website Inquiry: SEND - AROA iCan Centre Facility Tour Request','From: Eng. Ronald Kigozi (ronald.kigozi@example.com / +256 772 123 999)\n\nGood day, I would like to schedule a walk-through tour of the AROA iCan Centre sensory facilities for my 5-year-old son who requires specialized learning support. Please let me know available slots this Thursday or Friday.','info','fa-envelope',NULL,0,NULL,'2026-11-16 14:15:19'),(5,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(6,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(7,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(8,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(9,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:50:42'),(10,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(11,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(12,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(13,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(14,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:50:42'),(15,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(16,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(17,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(18,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(19,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:51:05'),(20,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(21,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(22,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(23,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(24,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:51:05'),(25,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(26,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(27,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(28,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(29,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(30,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(31,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(32,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(33,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(34,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(35,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:51 PM.','success','fa-circle-check','/parent/pickup/pass/7',0,NULL,'2026-11-17 15:51:31'),(36,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(37,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(38,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(39,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(40,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(41,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:52:13'),(42,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(43,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(44,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(45,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(46,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:52:14'),(47,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:52 PM.','success','fa-circle-check','/parent/pickup/pass/8',0,NULL,'2026-11-17 15:52:14'),(48,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:52:14'),(49,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(50,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(51,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(52,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(53,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(54,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(55,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(56,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(57,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(58,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(59,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:52 PM.','success','fa-circle-check','/parent/pickup/pass/9',0,NULL,'2026-11-17 15:52:54'),(60,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(61,2,'Student Arrived: Liam Davis','Signed in by parent at 04:03 PM.','success','fa-sun','/teacher/dashboard',0,NULL,'2026-11-17 16:03:47');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parents`
--

DROP TABLE IF EXISTS `parents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `parents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `relationship` varchar(50) NOT NULL DEFAULT 'Parent',
  `occupation` varchar(100) DEFAULT NULL,
  `workplace` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `alt_phone` varchar(40) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parents`
--

LOCK TABLES `parents` WRITE;
/*!40000 ALTER TABLE `parents` DISABLE KEYS */;
INSERT INTO `parents` VALUES (1,3,'Father','Civil Engineer','Davis Consulting Ltd','Plot 45, Kololo Hill, Kampala','+256 772 111 222','2026-11-16 12:21:07');
/*!40000 ALTER TABLE `parents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `permission_key` varchar(80) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_key` (`permission_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pickup_qr_authorisations`
--

DROP TABLE IF EXISTS `pickup_qr_authorisations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pickup_qr_authorisations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `original_token_hint` varchar(8) NOT NULL,
  `pickup_password` varchar(50) DEFAULT NULL,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_used` tinyint(1) NOT NULL DEFAULT 0,
  `used_at` datetime DEFAULT NULL,
  `used_by_staff_id` int(10) unsigned DEFAULT NULL,
  `is_revoked` tinyint(1) NOT NULL DEFAULT 0,
  `revoked_by` int(10) unsigned DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_request_id` (`pickup_request_id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `student_id` (`student_id`),
  KEY `used_by_staff_id` (`used_by_staff_id`),
  KEY `revoked_by` (`revoked_by`),
  KEY `idx_token_hash` (`token_hash`),
  CONSTRAINT `pickup_qr_authorisations_ibfk_1` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_qr_authorisations_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_qr_authorisations_ibfk_3` FOREIGN KEY (`used_by_staff_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pickup_qr_authorisations_ibfk_4` FOREIGN KEY (`revoked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_qr_authorisations`
--

LOCK TABLES `pickup_qr_authorisations` WRITE;
/*!40000 ALTER TABLE `pickup_qr_authorisations` DISABLE KEYS */;
INSERT INTO `pickup_qr_authorisations` VALUES (1,1,1,'862856cae40dee3bd17ae86d0f919520ba575cd80564c5df3b6cbb706a9a39b5','99FF2E','2026-11-16 18:10:37','2026-11-17 04:10:37',0,NULL,NULL,0,NULL,NULL,'2026-11-16 17:10:37'),(2,2,1,'135fde5984a059f72d77a213746558e2f0193687d66242080a57438e5c4b408e','855AD2','2026-11-17 08:57:03','2026-11-17 18:57:03',0,NULL,NULL,1,NULL,'2026-11-17 08:03:45','2026-11-17 07:57:03'),(3,3,2,'39ce55dbeced0e97f9edb8be918c1e3247f1d0584ae83f1f0a4433861ad29aee','YEST01','2026-11-16 14:00:00','2026-11-16 18:00:00',1,'2026-11-16 16:14:22',4,0,NULL,NULL,'2026-11-16 14:00:00');
/*!40000 ALTER TABLE `pickup_qr_authorisations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pickup_requests`
--

DROP TABLE IF EXISTS `pickup_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pickup_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `request_code` varchar(40) NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned NOT NULL,
  `pickup_person_id` int(10) unsigned DEFAULT NULL,
  `pickup_date` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pickup Requested',
  `notes` text DEFAULT NULL,
  `pickup_password` varchar(50) DEFAULT NULL,
  `student_name_at_pickup` varchar(150) DEFAULT NULL,
  `class_id_at_pickup` int(10) unsigned DEFAULT NULL,
  `class_name_at_pickup` varchar(100) DEFAULT NULL,
  `department_id_at_pickup` int(10) unsigned DEFAULT NULL,
  `department_name_at_pickup` varchar(100) DEFAULT NULL,
  `parent_name_at_pickup` varchar(150) DEFAULT NULL,
  `approx_distance_meters` decimal(10,2) DEFAULT NULL,
  `requested_at` datetime DEFAULT NULL,
  `gps_started_at` datetime DEFAULT NULL,
  `approaching_at` datetime DEFAULT NULL,
  `arrived_at` datetime DEFAULT NULL,
  `qr_scanned_at` datetime DEFAULT NULL,
  `identity_verified_at` datetime DEFAULT NULL,
  `preparing_at` datetime DEFAULT NULL,
  `handover_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `verified_by_user_id` int(10) unsigned DEFAULT NULL,
  `handover_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_code` (`request_code`),
  KEY `student_id` (`student_id`),
  KEY `parent_id` (`parent_id`),
  KEY `pickup_person_id` (`pickup_person_id`),
  KEY `idx_pickup_status` (`status`),
  KEY `idx_pickup_date` (`pickup_date`),
  CONSTRAINT `pickup_requests_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_requests_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_requests_ibfk_3` FOREIGN KEY (`pickup_person_id`) REFERENCES `authorised_pickup_persons` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_requests`
--

LOCK TABLES `pickup_requests` WRITE;
/*!40000 ALTER TABLE `pickup_requests` DISABLE KEYS */;
INSERT INTO `pickup_requests` VALUES (1,'EIS-REQ-2026-436098',1,1,2,'2026-11-16','Parent Approaching Campus','Leaving early for doctor checkup at 3:30 PM with driver James',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-16 17:10:37','2026-11-16 17:10:37'),(2,'EIS-REQ-2026-A7552A',1,1,2,'2026-11-17','Parent on Campus','Leaving early for doctor checkup at 3:30 PM with driver James',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-17 07:57:03','2026-11-17 08:13:39'),(3,'EIS-REQ-2026-YEST01',2,1,NULL,'2026-11-16','Student Handover Completed','Standard afternoon dismissal',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-16 15:30:00','2026-11-16 16:15:00');
/*!40000 ALTER TABLE `pickup_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pickup_status_events`
--

DROP TABLE IF EXISTS `pickup_status_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pickup_status_events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_id` int(10) unsigned NOT NULL,
  `status` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `triggered_by_user_id` int(10) unsigned DEFAULT NULL,
  `metadata` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pse_request` (`pickup_request_id`),
  KEY `idx_pse_status` (`status`),
  CONSTRAINT `fk_pse_request` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_status_events`
--

LOCK TABLES `pickup_status_events` WRITE;
/*!40000 ALTER TABLE `pickup_status_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `pickup_status_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pickup_verifications`
--

DROP TABLE IF EXISTS `pickup_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pickup_verifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `qr_authorisation_id` int(10) unsigned NOT NULL,
  `pickup_request_id` int(10) unsigned NOT NULL,
  `scanned_by_user_id` int(10) unsigned NOT NULL,
  `verification_result` enum('Valid','Expired','Already Used','Invalid','Revoked') NOT NULL,
  `verified_at` datetime NOT NULL DEFAULT current_timestamp(),
  `device_info` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `qr_authorisation_id` (`qr_authorisation_id`),
  KEY `pickup_request_id` (`pickup_request_id`),
  KEY `scanned_by_user_id` (`scanned_by_user_id`),
  CONSTRAINT `pickup_verifications_ibfk_1` FOREIGN KEY (`qr_authorisation_id`) REFERENCES `pickup_qr_authorisations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_verifications_ibfk_2` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pickup_verifications_ibfk_3` FOREIGN KEY (`scanned_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_verifications`
--

LOCK TABLES `pickup_verifications` WRITE;
/*!40000 ALTER TABLE `pickup_verifications` DISABLE KEYS */;
INSERT INTO `pickup_verifications` VALUES (1,3,3,4,'Valid','2026-11-16 16:14:22','Gate 1 Android Scanner Terminal','Parent presented National ID, Sophia safely handed over');
/*!40000 ALTER TABLE `pickup_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_card_subjects`
--

DROP TABLE IF EXISTS `report_card_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `report_card_subjects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `report_card_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `assessment_marks` decimal(5,2) DEFAULT NULL,
  `exam_marks` decimal(5,2) DEFAULT NULL,
  `total_marks` decimal(5,2) NOT NULL,
  `grade` varchar(10) NOT NULL,
  `teacher_remarks` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `report_card_id` (`report_card_id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `report_card_subjects_ibfk_1` FOREIGN KEY (`report_card_id`) REFERENCES `report_cards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_card_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_card_subjects`
--

LOCK TABLES `report_card_subjects` WRITE;
/*!40000 ALTER TABLE `report_card_subjects` DISABLE KEYS */;
INSERT INTO `report_card_subjects` VALUES (1,1,1,94.00,91.00,92.20,'A*','Outstanding vocabulary, creative expression, and reading speed.'),(2,1,2,88.00,85.00,86.20,'A','Very solid grasp of mental arithmetic and geometric patterns.'),(3,2,1,75.00,80.00,78.00,'B','Very Good Competence'),(4,2,2,75.00,80.00,78.00,'B','Very Good Competence'),(5,2,3,75.00,80.00,78.00,'B','Very Good Competence'),(6,2,4,75.00,80.00,78.00,'B','Very Good Competence'),(7,2,5,75.00,80.00,78.00,'B','Very Good Competence'),(8,2,6,75.00,80.00,78.00,'B','Very Good Competence'),(9,2,7,75.00,80.00,78.00,'B','Very Good Competence'),(10,2,8,75.00,80.00,78.00,'B','Very Good Competence');
/*!40000 ALTER TABLE `report_card_subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_cards`
--

DROP TABLE IF EXISTS `report_cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `report_cards` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `attendance_total` int(11) NOT NULL DEFAULT 0,
  `attendance_present` int(11) NOT NULL DEFAULT 0,
  `teacher_comments` text DEFAULT NULL,
  `head_teacher_comments` text DEFAULT NULL,
  `principal_comments` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `approved_by` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `generated_pdf_path` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_report_term` (`student_id`,`academic_year_id`,`term_id`),
  KEY `class_id` (`class_id`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `term_id` (`term_id`),
  KEY `approved_by` (`approved_by`),
  CONSTRAINT `report_cards_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_cards_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_cards_ibfk_3` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_cards_ibfk_4` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_cards_ibfk_5` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_cards`
--

LOCK TABLES `report_cards` WRITE;
/*!40000 ALTER TABLE `report_cards` DISABLE KEYS */;
INSERT INTO `report_cards` VALUES (1,1,6,1,1,65,63,'Liam has made exceptional progress in Key Stage 1 this term. He demonstrates remarkable curiosity in reading and works harmoniously with peers. Keep up this wonderful enthusiasm!','A commendable term of academic achievement and exemplary character growth. An outstanding student of Elmwood International School.',NULL,1,1,1,'2026-11-16 12:21:07',NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(2,4,6,1,1,65,0,NULL,NULL,NULL,0,0,NULL,NULL,NULL,'2026-11-17 16:25:14','2026-11-17 16:25:14');
/*!40000 ALTER TABLE `report_cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permissions` (
  `role_id` int(10) unsigned NOT NULL,
  `permission_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role_key` varchar(40) NOT NULL,
  `role_name` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_key` (`role_key`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','Super Administrator / School Administrator','Full system configuration, security, student, academic and financial control',1,'2026-11-16 09:10:32'),(2,'head_teacher','Head Teacher','Monitors academic quality, reviews attendance and approves report cards',1,'2026-11-16 09:10:32'),(3,'class_teacher','Class Teacher','Manages assigned class attendance, comments, and daily class activities',1,'2026-11-16 09:10:32'),(4,'subject_teacher','Subject Teacher','Records subject assessments, exams, and uploads learning materials',1,'2026-11-16 09:10:32'),(5,'receptionist','Receptionist','Front-desk operations, parent arrivals, pickup requests, and QR scanning',1,'2026-11-16 09:10:32'),(6,'security','Security Officer','QR code verification, authorised pickup validation, and arrival notifications',1,'2026-11-16 09:10:32'),(7,'support_staff','Support Staff','Assigned administrative support functions',1,'2026-11-16 09:10:32'),(8,'parent','Parent / Guardian','Parent portal access, linked children, fee view, QR pickups, location sharing',1,'2026-11-16 09:10:32'),(9,'student','Student','Student learning portal, assignments, and academic performance',1,'2026-11-16 09:10:32'),(10,'principal','Principal','Full oversight of academic records, student academic work, report card approval, and pickup/drop-off across all classes',1,'2026-11-25 14:35:00'),(11,'primary_coordinator','Primary Coordinator','Oversight of academic records, assessments, report cards, and pickup/drop-off for Primary (Year 1 to Year 6)',1,'2026-11-25 14:35:00'),(12,'eyfs_head','Head of Early Years Foundation (EYFS)','Oversight of academic records, assessments, report cards, and pickup/drop-off for EYFS (Little Tots to Reception)',1,'2026-11-25 14:35:00'),(13,'lead_teacher','Lead Teacher','Manages assigned class academic works, attendance, exams, report card loading, and pickup/drop-off',1,'2026-11-25 14:35:00'),(14,'teaching_assistant','Teaching / Learning Support Assistant','Supports assigned class daily attendance and student pickup/drop-off operations',1,'2026-11-25 14:35:00');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_activities`
--

DROP TABLE IF EXISTS `school_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_activities` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `category` enum('Sports','Academics','Arts & Culture','Excursions','Community','STEM & Robotics') NOT NULL DEFAULT 'Academics',
  `description` text NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `activity_date` date NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `view_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `school_activities_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_activities`
--

LOCK TABLES `school_activities` WRITE;
/*!40000 ALTER TABLE `school_activities` DISABLE KEYS */;
INSERT INTO `school_activities` VALUES (1,'Early Years Sensory Discovery Day','early-years-sensory-discovery-day','Arts & Culture','Our Sprouts and Saplings exploring vibrant texture art, nature puzzles, and water play.','assets/images/gallery/eyfs-play.jpg','2026-10-15',1,0,1,'2026-11-16 09:10:32'),(2,'Young Inventors Science Fair','young-inventors-science-fair','STEM & Robotics','Key Stage 2 pupils demonstrating eco-friendly solar models and hydraulic cranes.','assets/images/gallery/science-fair.jpg','2026-10-28',1,0,1,'2026-11-16 09:10:32'),(3,'AROA iCan Centre Sensory Garden Opening','aroa-ican-sensory-garden','Community','Inauguration of our therapeutic sensory horticulture garden for SEND learners.','assets/images/gallery/sensory-garden.jpg','2026-11-05',1,0,1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `school_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_events`
--

DROP TABLE IF EXISTS `school_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(150) NOT NULL DEFAULT 'Main Campus Assembly Hall',
  `audience` enum('All','Parents','Students','Staff','Public') NOT NULL DEFAULT 'All',
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `school_events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_events`
--

LOCK TABLES `school_events` WRITE;
/*!40000 ALTER TABLE `school_events` DISABLE KEYS */;
INSERT INTO `school_events` VALUES (1,'Parent-Teacher Academic Conference','Term 1 progress consultation meetings with Class Teachers and Subject Specialists.','2026-11-25','09:00:00','15:30:00','Main School Auditorium & Classrooms','Parents',1,1,'2026-11-16 09:10:32'),(2,'Primary Sports & Athletics Gala','Inter-house track and field competitions, family relay races, and award presentation.','2026-12-04','08:30:00','14:00:00','Elmwood Sports Grounds','All',1,1,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `school_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_profiles`
--

DROP TABLE IF EXISTS `staff_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_profiles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `staff_id` varchar(30) NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `job_title` varchar(80) NOT NULL,
  `status` enum('Active','On Leave','Resigned','Terminated') NOT NULL DEFAULT 'Active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `staff_id` (`staff_id`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `staff_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `staff_profiles_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_profiles`
--

LOCK TABLES `staff_profiles` WRITE;
/*!40000 ALTER TABLE `staff_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_drop_offs`
--

DROP TABLE IF EXISTS `student_drop_offs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_drop_offs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `drop_off_code` varchar(40) NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `department_id` int(10) unsigned NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `school_date` date NOT NULL,
  `sign_in_time` time NOT NULL,
  `signed_in_by_user_id` int(10) unsigned NOT NULL,
  `signed_in_by_name` varchar(150) NOT NULL,
  `signed_in_by_role` varchar(50) NOT NULL,
  `sign_in_method` enum('Parent','Administrator','Teacher') NOT NULL,
  `remarks` text DEFAULT NULL,
  `is_corrected` tinyint(1) NOT NULL DEFAULT 0,
  `corrected_by_user_id` int(10) unsigned DEFAULT NULL,
  `corrected_at` datetime DEFAULT NULL,
  `correction_reason` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `drop_off_code` (`drop_off_code`),
  UNIQUE KEY `uq_student_school_date` (`student_id`,`school_date`),
  KEY `idx_sdo_date` (`school_date`),
  KEY `idx_sdo_class` (`class_id`),
  KEY `idx_sdo_department` (`department_id`),
  KEY `idx_sdo_method` (`sign_in_method`),
  KEY `fk_sdo_user` (`signed_in_by_user_id`),
  CONSTRAINT `fk_sdo_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sdo_user` FOREIGN KEY (`signed_in_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_drop_offs`
--

LOCK TABLES `student_drop_offs` WRITE;
/*!40000 ALTER TABLE `student_drop_offs` DISABLE KEYS */;
INSERT INTO `student_drop_offs` VALUES (16,'EIS-DO-20261117-F171E3',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-17','16:03:47',3,'Marcus Davis (Parent)','parent','Parent','arrived',0,NULL,NULL,NULL,'2026-11-17 16:03:47','2026-11-17 16:03:47');
/*!40000 ALTER TABLE `student_drop_offs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_enrolments`
--

DROP TABLE IF EXISTS `student_enrolments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_enrolments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned DEFAULT NULL,
  `status` enum('Active','Completed','Promoted','Transferred','Repeated') NOT NULL DEFAULT 'Active',
  `enrolled_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `class_id` (`class_id`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `term_id` (`term_id`),
  CONSTRAINT `student_enrolments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_enrolments_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_enrolments_ibfk_3` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_enrolments_ibfk_4` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_enrolments`
--

LOCK TABLES `student_enrolments` WRITE;
/*!40000 ALTER TABLE `student_enrolments` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_enrolments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_fee_records`
--

DROP TABLE IF EXISTS `student_fee_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_fee_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `fee_notice_id` int(10) unsigned NOT NULL,
  `total_due` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(12,2) NOT NULL,
  `status` enum('Unpaid','Partially Paid','Paid') NOT NULL DEFAULT 'Unpaid',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_fee_notice` (`student_id`,`fee_notice_id`),
  KEY `fee_notice_id` (`fee_notice_id`),
  KEY `idx_fee_status` (`status`),
  CONSTRAINT `student_fee_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_fee_records_ibfk_2` FOREIGN KEY (`fee_notice_id`) REFERENCES `fee_notices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_fee_records`
--

LOCK TABLES `student_fee_records` WRITE;
/*!40000 ALTER TABLE `student_fee_records` DISABLE KEYS */;
INSERT INTO `student_fee_records` VALUES (1,1,1,2450000.00,1500000.00,950000.00,'Partially Paid','2026-11-16 15:51:57','2026-11-16 15:51:57'),(2,2,1,2450000.00,0.00,2450000.00,'Unpaid','2026-11-16 15:51:57','2026-11-16 15:51:57');
/*!40000 ALTER TABLE `student_fee_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_handover_records`
--

DROP TABLE IF EXISTS `student_handover_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_handover_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pickup_request_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `pickup_person_id` int(10) unsigned DEFAULT NULL,
  `verified_by_staff_id` int(10) unsigned NOT NULL,
  `handover_time` datetime NOT NULL DEFAULT current_timestamp(),
  `physical_id_checked` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `signature_or_acknowledgement` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pickup_request_id` (`pickup_request_id`),
  KEY `student_id` (`student_id`),
  KEY `pickup_person_id` (`pickup_person_id`),
  KEY `verified_by_staff_id` (`verified_by_staff_id`),
  CONSTRAINT `student_handover_records_ibfk_1` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_handover_records_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_handover_records_ibfk_3` FOREIGN KEY (`pickup_person_id`) REFERENCES `authorised_pickup_persons` (`id`),
  CONSTRAINT `student_handover_records_ibfk_4` FOREIGN KEY (`verified_by_staff_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_handover_records`
--

LOCK TABLES `student_handover_records` WRITE;
/*!40000 ALTER TABLE `student_handover_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_handover_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_parents`
--

DROP TABLE IF EXISTS `student_parents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_parents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 1,
  `can_pickup` tinyint(1) NOT NULL DEFAULT 1,
  `relationship_label` varchar(50) NOT NULL DEFAULT 'Mother',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_parent` (`student_id`,`parent_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `student_parents_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_parents_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_parents`
--

LOCK TABLES `student_parents` WRITE;
/*!40000 ALTER TABLE `student_parents` DISABLE KEYS */;
INSERT INTO `student_parents` VALUES (1,1,1,1,1,'Father','2026-11-16 12:21:07'),(2,2,1,1,1,'Father','2026-11-16 12:21:07');
/*!40000 ALTER TABLE `student_parents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` varchar(30) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `middle_name` varchar(60) DEFAULT NULL,
  `last_name` varchar(60) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `date_of_birth` date NOT NULL,
  `nationality` varchar(60) NOT NULL DEFAULT 'Ugandan',
  `photo` varchar(255) DEFAULT NULL,
  `admission_date` date NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `department_id` int(10) unsigned NOT NULL,
  `key_stage_id` int(10) unsigned DEFAULT NULL,
  `current_class_id` int(10) unsigned NOT NULL,
  `residential_address` text NOT NULL,
  `emergency_contact_name` varchar(100) NOT NULL,
  `emergency_contact_phone` varchar(40) NOT NULL,
  `medical_allergies` text DEFAULT NULL,
  `medical_notes` text DEFAULT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `status` enum('Active','Inactive','Promoted','Transferred','Graduated','Withdrawn') NOT NULL DEFAULT 'Active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  KEY `academic_year_id` (`academic_year_id`),
  KEY `department_id` (`department_id`),
  KEY `key_stage_id` (`key_stage_id`),
  KEY `idx_student_class` (`current_class_id`),
  KEY `idx_student_status` (`status`),
  CONSTRAINT `students_ibfk_1` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`),
  CONSTRAINT `students_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`),
  CONSTRAINT `students_ibfk_3` FOREIGN KEY (`key_stage_id`) REFERENCES `key_stages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `students_ibfk_4` FOREIGN KEY (`current_class_id`) REFERENCES `classes` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,'EIS0001','Liam',NULL,'Davis','Male','2019-04-12','Ugandan',NULL,'2024-09-01',1,2,NULL,6,'Plot 45, Kololo Hill, Kampala','Marcus Davis','+256 702 333 444',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-16 12:21:07'),(2,'EIS0002','Sophia',NULL,'Davis','Female','2016-08-23','Ugandan',NULL,'2022-09-01',1,2,NULL,9,'Plot 45, Kololo Hill, Kampala','Marcus Davis','+256 702 333 444',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-16 12:21:07'),(3,'EIS0003','Ethan',NULL,'Mukasa','Male','2019-02-18','Ugandan',NULL,'2024-09-01',1,2,NULL,6,'Naguru Drive, Kampala','Dr. Mukasa','+256 772 456 789',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-16 12:21:07'),(4,'EIS0004','Amara',NULL,'Kato','Female','2019-07-05','Ugandan',NULL,'2024-09-01',1,2,NULL,6,'Bukoto Heights, Kampala','Grace Kato','+256 782 123 456',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-16 12:21:07');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subjects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(80) NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,'ENG','English Language & Literacy',2,'Grammar, reading comprehension, writing composition and phonics',1),(2,'MATH','Mathematics',2,'Numeracy, problem solving, geometry and mathematical reasoning',1),(3,'SCI','Science',2,'Biology, chemistry, physics, and empirical laboratory enquiry',1),(4,'ICT','Computing & Coding',2,'Digital literacy, visual programming, internet safety and robotics',1),(5,'ART','Creative Arts & Design',2,'Visual arts, painting, sculpting and craft design',1),(6,'MUS','Music & Performing Arts',2,'Instrumental training, vocal choir, and rhythmic movement',1),(7,'PE','Physical Education & Swimming',2,'Team sports, athletics, motor agility, and swimming strokes',1),(8,'FRN','French',2,'Modern foreign language speaking, listening and cultural immersion',1),(9,'LIT','Early Phonics & Storytelling',1,'Foundational EYFS letter sounds, communication and storytelling',1),(10,'NUM','Early Numbers & Discovery',1,'Foundational EYFS sensory counting, patterns and shape puzzles',1),(11,'SEND-ILP','Individual Learning Support',3,'Tailored therapeutic learning plan at AROA iCan Centre',1);
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `system_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(60) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(40) NOT NULL DEFAULT 'general',
  `description` varchar(255) DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_settings`
--

LOCK TABLES `system_settings` WRITE;
/*!40000 ALTER TABLE `system_settings` DISABLE KEYS */;
INSERT INTO `system_settings` VALUES (1,'school_name','Elmwood International School','general','Official Name of the School',1),(2,'school_motto','Nurturing Inquiring Minds, Inspiring Global Citizens','general','School Motto',1),(3,'school_currency','GHA','finance','Standard billing currency code',1),(4,'currency_symbol','GHA','finance','Currency symbol representation',1),(5,'academic_year_id','1','academic','Current Academic Year ID',0),(6,'academic_term_id','1','academic','Current Academic Term ID',0),(7,'qr_token_validity_hours','12','security','Hours a generated pickup QR code remains valid',0),(8,'approaching_threshold_km','1.0','security','Distance in kilometres triggering approaching notification',0),(9,'brand_primary','#5d7936','theme','School Primary Green',1),(10,'brand_accent','#a3d9f9','theme','School Light Blue',1),(11,'brand_bg','#fafaea','theme','School Soft Cream Background',1);
/*!40000 ALTER TABLE `system_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teacher_subjects`
--

DROP TABLE IF EXISTS `teacher_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `teacher_subjects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `is_class_teacher` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_teacher_subject_class_yr` (`teacher_id`,`subject_id`,`class_id`,`academic_year_id`),
  KEY `subject_id` (`subject_id`),
  KEY `class_id` (`class_id`),
  KEY `academic_year_id` (`academic_year_id`),
  CONSTRAINT `teacher_subjects_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_4` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teacher_subjects`
--

LOCK TABLES `teacher_subjects` WRITE;
/*!40000 ALTER TABLE `teacher_subjects` DISABLE KEYS */;
INSERT INTO `teacher_subjects` VALUES (4,1,1,6,1,1),(5,1,2,6,1,1),(6,1,1,9,1,0);
/*!40000 ALTER TABLE `teacher_subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `teachers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `staff_id` varchar(30) NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `assigned_class_id` int(10) unsigned DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `specialization` varchar(150) DEFAULT NULL,
  `hire_date` date NOT NULL,
  `status` enum('Active','On Leave','Resigned','Terminated') NOT NULL DEFAULT 'Active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `staff_id` (`staff_id`),
  KEY `department_id` (`department_id`),
  KEY `assigned_class_id` (`assigned_class_id`),
  CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teachers_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `teachers_ibfk_3` FOREIGN KEY (`assigned_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES (1,2,'EIS-T001',2,NULL,'Bachelor of Education (Primary)','Early Literacy & Numeracy','2023-01-15','Active','2026-11-16 12:23:03');
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_roles` (
  `user_id` int(10) unsigned NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1),(2,3),(3,8),(4,6),(5,5),(6,2);
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended','pending') NOT NULL DEFAULT 'active',
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','admin@elmwoodschool.ac','$2y$10$AhiFex895egunZrLz/uURe2iFg6mpMZI.oQWLHINqYR230ZTwzsla','System','Administrator','+256 700 123 456',NULL,'active',NULL,NULL,'2026-11-17 16:04:32','::1','2026-11-16 09:14:21','2026-11-17 16:04:32'),(2,'teacher','teacher@elmwoodschool.ac','$2y$10$3ytXKFW/ircUwfL9NneNWu2kc0cjaEpP0tDI3WuCDup7Ne5T48ZLi','Grace','Auma','+256 701 987 654',NULL,'active',NULL,NULL,'2026-11-17 16:23:10','::1','2026-11-16 12:18:58','2026-11-17 16:23:10'),(3,'parent','parent@elmwoodschool.ac','$2y$10$roJfm/7/sRdSJCuVsyhTeuvbXA0UXHdEjVYCVUUDpl.0kOV9RnwG6','Marcus','Davis','+256 702 333 444',NULL,'active',NULL,NULL,'2026-11-17 16:29:51','::1','2026-11-16 12:21:07','2026-11-17 16:29:51'),(4,'security','security@elmwoodschool.ac','$2y$10$V3ZqEe8B/R7XIEXMa5WbR..Obk0F68RjOaRNpYNsrV2uEIzd.fQLq','Patrick','Okello','+256 700 888 999',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-16 17:10:36','2026-11-16 17:10:36'),(5,'reception','reception@elmwoodschool.ac','$2y$10$HVsz3LObnER/jEhBOGxFS.Er/MCYann2wD5Q2IhwK9kzYrgRdwM.u','Grace','Nambi','+256 700 777 666',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-16 17:10:37','2026-11-16 17:10:37'),(6,'headteacher','headteacher@elmwoodschool.ac','$2y$10$c0ZX5aU0/Ax62PhBi4C5Q.fUh.kJlM4afVqFhX8vya69GbKcYR5Ui','Dr. Evelyn','Namusoke','+256 700 112 233',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-17 14:28:37','2026-11-17 14:28:37');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_announcements`
--

DROP TABLE IF EXISTS `website_announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `website_announcements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `badge` varchar(40) DEFAULT 'Notice',
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_announcements`
--

LOCK TABLES `website_announcements` WRITE;
/*!40000 ALTER TABLE `website_announcements` DISABLE KEYS */;
INSERT INTO `website_announcements` VALUES (1,'Admissions Open for 2026/2027','Applications are now being received for Sprouts (Little Tots) through Elm (Year 6) and the AROA iCan Centre. Early registration is encouraged.','Admissions',1,1,'2026-09-01','2027-08-31','2026-11-16 09:10:32'),(2,'Annual STEM & Robotics Exhibition','Join us on Friday 28th November as our Primary Key Stage 2 students showcase automated robotics and digital coding projects.','Events',2,1,'2026-10-01','2026-12-05','2026-11-16 09:10:32');
/*!40000 ALTER TABLE `website_announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_pages`
--

DROP TABLE IF EXISTS `website_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `website_pages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_key` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_key` (`page_key`),
  KEY `updated_by` (`updated_by`),
  CONSTRAINT `website_pages_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_pages`
--

LOCK TABLES `website_pages` WRITE;
/*!40000 ALTER TABLE `website_pages` DISABLE KEYS */;
INSERT INTO `website_pages` VALUES (1,'home','Welcome to Elmwood International School','Where Curiosity Meets Excellence in a Caring Global Community','<p>At Elmwood International School, we provide world-class education that empowers young minds from their first early steps in EYFS to primary graduation and beyond. Our holistic curriculum blends rigorous academics with vibrant arts, athletics, STEM, and dedicated special education support at the AROA iCan Centre.</p>','Elmwood International School offers exceptional British & international early years and primary education in a safe, inspiring environment.',NULL,'2026-11-16 09:10:32'),(2,'about','About Elmwood International School','Rooted in Values, Growing Future Leaders','<p>Founded with a passion for educational distinction, Elmwood International School creates an inclusive, supportive learning sanctuary. With state-of-the-art facilities, small class sizes, and highly qualified educators, we inspire every learner to realise their unique potential.</p>','Learn about Elmwood International School history, leadership, educational philosophy, and mission.',NULL,'2026-11-16 09:10:32'),(3,'academics','Academic Excellence','Inspiring Lifelong Inquirers & Problem Solvers','<p>Our academic framework follows international best practice across Early Years Foundation Stage (EYFS), Key Stage 1 and Key Stage 2, supported by our acclaimed AROA iCan Centre for Special Education Needs (SEND). We champion project-based inquiry, digital fluency, and cultural appreciation.</p>','Explore EYFS, Primary Key Stage 1 and 2, and SEND AROA iCan Centre curricula.',NULL,'2026-11-16 09:10:32'),(4,'admissions','Join the Elmwood Family','Admissions Open for 2026/2027 Academic Year','<p>We welcome applications throughout the year where places are available. Our admissions team provides guided school tours, assessment consultations, and seamless transition support for families relocating locally or internationally.</p>','Admission requirements, application steps, and fee schedule for Elmwood International School.',NULL,'2026-11-16 09:10:32'),(5,'contact','Contact Elmwood International School','We Would Love to Hear From You','<p>Visit our campus on Acacia Avenue or reach out to our dedicated reception and admissions desk for questions regarding enrolments, campus tours, or academic programmes.</p>','Contact numbers, campus location map, and inquiry form for Elmwood International School.',NULL,'2026-11-16 09:10:32');
/*!40000 ALTER TABLE `website_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'elmwood_school'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-17 16:50:28
