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
-- Table structure for table `academic_audit_logs`
--

DROP TABLE IF EXISTS `academic_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `user_name` varchar(120) DEFAULT NULL,
  `user_role` varchar(50) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(60) NOT NULL,
  `entity_id` varchar(60) DEFAULT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `subject_id` int(10) unsigned DEFAULT NULL,
  `academic_year_id` int(10) unsigned DEFAULT NULL,
  `term_id` int(10) unsigned DEFAULT NULL,
  `previous_value` longtext DEFAULT NULL,
  `new_value` longtext DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_aal_action` (`action`,`created_at`),
  KEY `idx_aal_entity` (`entity_type`,`entity_id`),
  KEY `idx_aal_student` (`student_id`),
  KEY `idx_aal_class_sub` (`class_id`,`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_audit_logs`
--

LOCK TABLES `academic_audit_logs` WRITE;
/*!40000 ALTER TABLE `academic_audit_logs` DISABLE KEYS */;
INSERT INTO `academic_audit_logs` VALUES (74,1,'System Administrator','super_admin','report_card_settings_updated','report_card_settings','1',NULL,NULL,NULL,NULL,NULL,'{\"id\":1,\"school_name\":\"Elmwood International School\",\"school_motto\":\"Nurturing Inquiring Minds, Inspiring Global Citizens\",\"school_address\":\"Accra, Ghana\",\"school_phone\":\"+233 30 000 0000\",\"school_email\":\"academics@elmwoodschool.ac\",\"logo_path\":\"\\/images\\/logo_polished.png\",\"report_title\":\"OFFICIAL TERM ACADEMIC REPORT CARD\",\"footer_note\":\"This report card is an official academic record of Elmwood International School. Any alteration invalidates this document.\",\"show_student_photo\":1,\"show_dob\":1,\"show_class_position\":0,\"rank_incomplete_students\":0,\"show_attendance\":1,\"show_conduct_attitude\":1,\"show_strengths_improvements\":1,\"show_participation\":1,\"show_recommendations\":1,\"show_teacher_comments\":1,\"show_headteacher_comments\":1,\"show_promotion_status\":1,\"teacher_signature_label\":\"Class \\/ Lead Teacher Signature\",\"headteacher_signature_label\":\"Headteacher \\/ Principal Signature\",\"headteacher_name\":\"Dr. Eleanor Vance\",\"updated_by_user_id\":null,\"updated_at\":\"2026-12-07 11:40:41\"}','{\"csrf_token\":\"5d65bc1c7a0340d98e167062803846b8436d2557bdbdc80ecea167bf06b02519\",\"school_name\":\"Elmwood International School\",\"school_motto\":\"Nurturing Inquiring Minds, Inspiring Global Citizens\",\"school_address\":\"Accra, Ghana\",\"school_phone\":\"+233 30 000 0000\",\"school_email\":\"academics@elmwoodschool.ac\",\"report_title\":\"OFFICIAL TERM ACADEMIC REPORT CARD\",\"footer_note\":\"This report card is an official academic record of Elmwood International School. Any alteration invalidates this document.\",\"show_student_photo\":\"1\",\"show_dob\":\"1\",\"show_attendance\":\"1\",\"show_conduct_attitude\":\"1\",\"show_strengths_improvements\":\"1\",\"show_participation\":\"1\",\"show_recommendations\":\"1\",\"show_teacher_comments\":\"1\",\"show_headteacher_comments\":\"1\",\"show_promotion_status\":\"1\",\"teacher_signature_label\":\"Class \\/ Lead Teacher Signature\",\"headteacher_signature_label\":\"Headteacher \\/ Principal Signature\",\"headteacher_name\":\"Dr. Eleanor Vance\"}',NULL,'::1','2026-12-07 12:11:07');
/*!40000 ALTER TABLE `academic_audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
-- Table structure for table `activity_approvals`
--

DROP TABLE IF EXISTS `activity_approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_approvals` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `from_status` varchar(40) DEFAULT NULL,
  `to_status` varchar(40) NOT NULL,
  `action` varchar(40) NOT NULL,
  `actor_user_id` int(10) unsigned NOT NULL,
  `actor_role` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_aa_post` (`post_id`,`created_at`),
  CONSTRAINT `fk_aa_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_approvals`
--

LOCK TABLES `activity_approvals` WRITE;
/*!40000 ALTER TABLE `activity_approvals` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_approvals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_categories`
--

DROP TABLE IF EXISTS `activity_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(60) NOT NULL DEFAULT 'fa-camera-retro',
  `color_hex` varchar(16) NOT NULL DEFAULT '#5d7936',
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_ac_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_categories`
--

LOCK TABLES `activity_categories` WRITE;
/*!40000 ALTER TABLE `activity_categories` DISABLE KEYS */;
INSERT INTO `activity_categories` VALUES (1,'Classroom Activities','classroom-activities','Interactive lessons, group learning & classroom moments','fa-chalkboard-user','#5d7936',1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(2,'Sports and Games','sports-and-games','PE sessions, athletics, football, swimming & house games','fa-futbol','#2f7a4d',2,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(3,'Science Practical','science-practical','Laboratory experiments, STEM inquiries & nature studies','fa-flask','#2d7aa6',3,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(4,'Cultural Activities','cultural-activities','Cultural heritage days, traditional attire & showcases','fa-globe-africa','#8c5a2b',4,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(5,'Excursions','excursions','Field trips, museum visits & outdoor educational tours','fa-bus','#3c6e71',5,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(6,'School Events','school-events','Assemblies, open days, fairs & campus-wide events','fa-calendar-star','#5d7936',6,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(7,'Presentations','presentations','Student speeches, show-and-tell & project pitches','fa-person-chalkboard','#4a622a',7,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(8,'Creative Arts','creative-arts','Painting, crafts, sculpture & visual design work','fa-palette','#9c4b75',8,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(9,'Music and Dance','music-and-dance','Choir rehearsals, instrument practice & choreography','fa-music','#6c5ce7',9,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(10,'Reading Activities','reading-activities','Library reading circles, phonics & storytelling time','fa-book-open-reader','#357abd',10,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(11,'Graduation and Celebrations','graduation-and-celebrations','Milestone ceremonies, prize days & seasonal celebrations','fa-graduation-cap','#b57c00',11,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(12,'General School Activities','general-school-activities','Daily school life, playground fun & campus highlights','fa-sun','#5d7936',12,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24');
/*!40000 ALTER TABLE `activity_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_class_permissions`
--

DROP TABLE IF EXISTS `activity_class_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_class_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `class_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `allow_entire_class_sharing` tinyint(1) NOT NULL DEFAULT 1,
  `allow_pictures` tinyint(1) NOT NULL DEFAULT 1,
  `allow_videos` tinyint(1) NOT NULL DEFAULT 1,
  `granted_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_acp_class_teacher` (`class_id`,`teacher_id`),
  KEY `fk_acp_teacher` (`teacher_id`),
  CONSTRAINT `fk_acp_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_acp_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_class_permissions`
--

LOCK TABLES `activity_class_permissions` WRITE;
/*!40000 ALTER TABLE `activity_class_permissions` DISABLE KEYS */;
INSERT INTO `activity_class_permissions` VALUES (1,1,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(2,2,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(3,3,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(4,4,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(5,5,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(6,6,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(7,7,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(8,8,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(9,9,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(10,10,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(11,11,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24'),(12,12,NULL,1,1,1,1,NULL,'2026-12-07 12:54:24','2026-12-07 12:54:24');
/*!40000 ALTER TABLE `activity_class_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_comments`
--

DROP TABLE IF EXISTS `activity_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_comments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `parent_comment_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `user_role` varchar(50) NOT NULL,
  `comment_text` text NOT NULL,
  `status` enum('visible','pending','hidden','deleted') NOT NULL DEFAULT 'visible',
  `moderated_by_user_id` int(10) unsigned DEFAULT NULL,
  `moderated_at` datetime DEFAULT NULL,
  `moderation_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_acmt_post` (`post_id`,`status`,`created_at`),
  CONSTRAINT `fk_acmt_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_comments`
--

LOCK TABLES `activity_comments` WRITE;
/*!40000 ALTER TABLE `activity_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_reactions`
--

DROP TABLE IF EXISTS `activity_reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_reactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `reaction_type` enum('like','love','celebrate','clap') NOT NULL DEFAULT 'like',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_ar_post_user` (`post_id`,`user_id`),
  CONSTRAINT `fk_ar_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_reactions`
--

LOCK TABLES `activity_reactions` WRITE;
/*!40000 ALTER TABLE `activity_reactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_reactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_settings`
--

DROP TABLE IF EXISTS `activity_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_settings` (
  `id` int(10) unsigned NOT NULL,
  `is_module_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `allow_pictures` tinyint(1) NOT NULL DEFAULT 1,
  `allow_videos` tinyint(1) NOT NULL DEFAULT 1,
  `max_pictures_per_post` int(10) unsigned NOT NULL DEFAULT 12,
  `max_videos_per_post` int(10) unsigned NOT NULL DEFAULT 3,
  `max_video_duration_seconds` int(10) unsigned NOT NULL DEFAULT 90,
  `max_upload_size_mb` int(10) unsigned NOT NULL DEFAULT 35,
  `allowed_image_formats` varchar(255) NOT NULL DEFAULT 'image/jpeg,image/png,image/webp',
  `allowed_video_formats` varchar(255) NOT NULL DEFAULT 'video/mp4,video/webm,video/quicktime',
  `default_publication_mode` enum('AUTOMATIC','ADMIN_APPROVAL','RESTRICTED') NOT NULL DEFAULT 'ADMIN_APPROVAL',
  `allow_parent_downloads` tinyint(1) NOT NULL DEFAULT 1,
  `enable_comments` tinyint(1) NOT NULL DEFAULT 1,
  `enable_reactions` tinyint(1) NOT NULL DEFAULT 1,
  `enable_teacher_replies` tinyint(1) NOT NULL DEFAULT 1,
  `require_comment_moderation` tinyint(1) NOT NULL DEFAULT 0,
  `notify_on_publish` tinyint(1) NOT NULL DEFAULT 1,
  `media_retention_days` int(10) unsigned NOT NULL DEFAULT 365,
  `require_group_consent_all` tinyint(1) NOT NULL DEFAULT 1,
  `allow_parent_consent_self_service` tinyint(1) NOT NULL DEFAULT 1,
  `featured_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_settings`
--

LOCK TABLES `activity_settings` WRITE;
/*!40000 ALTER TABLE `activity_settings` DISABLE KEYS */;
INSERT INTO `activity_settings` VALUES (1,1,1,1,12,3,90,35,'image/jpeg,image/png,image/webp','video/mp4,video/webm,video/quicktime','ADMIN_APPROVAL',1,1,1,1,0,1,365,1,1,1,1,'2026-12-07 13:45:49');
/*!40000 ALTER TABLE `activity_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_student_assignments`
--

DROP TABLE IF EXISTS `activity_student_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_student_assignments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `consent_verified_at` datetime DEFAULT NULL,
  `consent_status_snapshot` varchar(30) DEFAULT NULL,
  `is_excluded_due_to_consent` tinyint(1) NOT NULL DEFAULT 0,
  `notified_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_asa_post_student` (`post_id`,`student_id`),
  KEY `idx_asa_student` (`student_id`),
  CONSTRAINT `fk_asa_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_asa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_student_assignments`
--

LOCK TABLES `activity_student_assignments` WRITE;
/*!40000 ALTER TABLE `activity_student_assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_student_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_teacher_permissions`
--

DROP TABLE IF EXISTS `activity_teacher_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_teacher_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` int(10) unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `can_upload_pictures` tinyint(1) NOT NULL DEFAULT 1,
  `can_upload_videos` tinyint(1) NOT NULL DEFAULT 0,
  `can_publish_immediately` tinyint(1) NOT NULL DEFAULT 0,
  `requires_admin_approval` tinyint(1) NOT NULL DEFAULT 1,
  `can_share_entire_class` tinyint(1) NOT NULL DEFAULT 1,
  `can_reply_comments` tinyint(1) NOT NULL DEFAULT 1,
  `notes` varchar(255) DEFAULT NULL,
  `granted_by_user_id` int(10) unsigned DEFAULT NULL,
  `granted_at` datetime DEFAULT NULL,
  `revoked_by_user_id` int(10) unsigned DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `fk_atp_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_teacher_permissions`
--

LOCK TABLES `activity_teacher_permissions` WRITE;
/*!40000 ALTER TABLE `activity_teacher_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_teacher_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_views`
--

DROP TABLE IF EXISTS `activity_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_views` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `media_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `view_type` enum('post_view','media_view','media_download','video_play') NOT NULL DEFAULT 'post_view',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_av_post` (`post_id`,`view_type`),
  KEY `idx_av_parent` (`parent_id`,`post_id`),
  CONSTRAINT `fk_av_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_views`
--

LOCK TABLES `activity_views` WRITE;
/*!40000 ALTER TABLE `activity_views` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessment_components`
--

DROP TABLE IF EXISTS `assessment_components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_components` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `structure_id` int(10) unsigned NOT NULL,
  `name` varchar(80) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `weight_percentage` decimal(6,2) NOT NULL,
  `max_raw_mark` decimal(6,2) NOT NULL,
  `min_raw_mark` decimal(6,2) NOT NULL DEFAULT 0.00,
  `allow_decimal` tinyint(1) NOT NULL DEFAULT 1,
  `is_compulsory` tinyint(1) NOT NULL DEFAULT 1,
  `include_in_final` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_structure_comp_name` (`structure_id`,`name`),
  KEY `idx_ac_order` (`structure_id`,`display_order`),
  CONSTRAINT `fk_ac_structure` FOREIGN KEY (`structure_id`) REFERENCES `assessment_structures` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessment_components`
--

LOCK TABLES `assessment_components` WRITE;
/*!40000 ALTER TABLE `assessment_components` DISABLE KEYS */;
INSERT INTO `assessment_components` VALUES (1,1,'Class Score','CLS','In-class exercises, quizzes, and daily coursework',10.00,10.00,0.00,1,1,1,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(2,1,'Summative Unit Score','SUM','End-of-unit mastery evaluations',10.00,10.00,0.00,1,1,1,2,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(3,1,'Presentation','PRS','Oral presentation and communication task',10.00,10.00,0.00,1,1,1,3,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(4,1,'Project Score','PRJ','Practical research and applied term project',10.00,10.00,0.00,1,1,1,4,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(5,1,'Examination Score','EXM','End-of-term formal written examination',60.00,60.00,0.00,1,1,1,5,1,'2026-12-07 11:40:41','2026-12-07 11:40:41');
/*!40000 ALTER TABLE `assessment_components` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assessment_structures`
--

DROP TABLE IF EXISTS `assessment_structures`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assessment_structures` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `scope_level` enum('global','department','class','subject','class_subject') NOT NULL DEFAULT 'global',
  `department_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `subject_id` int(10) unsigned DEFAULT NULL,
  `total_weight` decimal(6,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_as_yr_term` (`academic_year_id`,`term_id`),
  KEY `idx_as_scope` (`scope_level`,`department_id`,`class_id`,`subject_id`),
  KEY `fk_as_term` (`term_id`),
  KEY `fk_as_dept` (`department_id`),
  KEY `fk_as_class` (`class_id`),
  KEY `fk_as_subject` (`subject_id`),
  CONSTRAINT `fk_as_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_as_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_as_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assessment_structures`
--

LOCK TABLES `assessment_structures` WRITE;
/*!40000 ALTER TABLE `assessment_structures` DISABLE KEYS */;
INSERT INTO `assessment_structures` VALUES (1,'Elmwood Standard Term Structure (10/10/10/10/60)','Default school-wide term assessment structure with continuous assessment components (40%) and end-of-term examination (60%).',1,1,'global',NULL,NULL,NULL,100.00,1,1,0,1,'2026-12-07 11:40:41','2026-12-07 11:40:41');
/*!40000 ALTER TABLE `assessment_structures` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (1,1,6,'2026-11-13','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(2,2,9,'2026-11-13','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(3,1,6,'2026-11-12','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(4,2,9,'2026-11-12','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(5,1,6,'2026-11-11','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(6,2,9,'2026-11-11','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(7,1,6,'2026-11-10','Late',2,'Traffic delay on Entebbe Road','2026-11-16 12:21:07','2026-11-16 12:21:07'),(8,2,9,'2026-11-10','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(9,1,6,'2026-11-09','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(10,2,9,'2026-11-09','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(11,1,6,'2026-11-06','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(12,2,9,'2026-11-06','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(13,1,6,'2026-11-05','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(14,2,9,'2026-11-05','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(15,1,6,'2026-11-04','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(16,2,9,'2026-11-04','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(17,1,6,'2026-11-03','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(18,2,9,'2026-11-03','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(19,1,6,'2026-11-02','Excused',2,'Dental checkup with note','2026-11-16 12:21:07','2026-11-16 12:21:07'),(20,2,9,'2026-11-02','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(21,1,6,'2026-10-30','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(22,2,9,'2026-10-30','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(23,1,6,'2026-10-29','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(24,2,9,'2026-10-29','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(25,1,6,'2026-10-28','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(26,2,9,'2026-10-28','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(27,1,6,'2026-10-27','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(28,2,9,'2026-10-27','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(29,1,6,'2026-10-26','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(30,2,9,'2026-10-26','Present',2,NULL,'2026-11-16 12:21:07','2026-11-16 12:21:07'),(92,3,6,'2026-11-17','Present',2,NULL,'2026-11-17 16:27:49','2026-11-17 16:27:49'),(93,1,6,'2026-11-17','Present',2,NULL,'2026-11-17 16:27:49','2026-11-17 16:27:49'),(95,2,9,'2026-11-17','Present',3,'Marked by Parent (04:51 PM): Marked directly from Parent Attendance Portal','2026-11-17 16:51:17','2026-11-17 16:51:17'),(97,5,8,'2026-11-19','Present',1,'Marked by Administrator (09:33 AM): checked in','2026-11-19 09:34:02','2026-11-19 09:34:02'),(98,5,8,'2026-11-20','Present',9,'Marked by Parent (08:10 AM): arrived','2026-11-20 08:10:37','2026-11-20 08:10:37'),(99,6,6,'2026-11-20','Present',10,'Marked by Parent (09:30 AM): Marked directly from Parent Attendance Portal','2026-11-20 09:30:46','2026-11-20 09:30:46'),(100,1,6,'2026-11-23','Present',11,'Marked by Parent at Drop-off (10:05 AM)','2026-11-23 10:05:04','2026-11-23 16:43:00'),(102,6,6,'2026-11-23','Present',11,'Marked by Parent (10:48 AM): arrived','2026-11-23 10:48:07','2026-11-23 16:43:00'),(103,3,6,'2026-11-23','Absent',11,'Marked by Teacher at Drop-off (11:27 AM)','2026-11-23 11:27:26','2026-11-23 16:43:00'),(110,1,6,'2026-11-26','Present',3,'Marked by Parent (08:06 AM): Marked directly from Parent Attendance Portal','2026-11-26 08:06:44','2026-11-26 08:06:44'),(111,2,9,'2026-11-26','Present',3,'Marked by Parent (08:07 AM): Marked directly from Parent Attendance Portal','2026-11-26 08:07:15','2026-11-26 08:07:15'),(112,6,6,'2026-11-26','Present',10,'Marked by Parent (08:08 AM): arrived','2026-11-26 08:08:23','2026-11-26 08:08:23'),(113,3,6,'2026-11-26','Present',11,'Marked by Teacher (08:12 AM): arrived','2026-11-26 08:12:35','2026-11-26 08:12:35'),(114,1,6,'2026-11-30','Present',3,'Marked by Parent (09:24 AM): Marked directly from Parent Attendance Portal','2026-11-30 09:24:48','2026-11-30 09:24:48'),(115,2,9,'2026-11-30','Present',3,'Marked by Parent (09:25 AM): Marked directly from Parent Attendance Portal','2026-11-30 09:25:41','2026-11-30 09:25:41'),(116,6,6,'2026-11-30','Present',10,'Marked by Parent at Drop-off (09:37 AM)','2026-11-30 09:37:58','2026-11-30 09:37:58'),(117,1,6,'2026-12-07','Present',3,'Marked by Parent (10:56 AM): Marked directly from Parent Attendance Portal','2026-12-07 10:56:02','2026-12-07 10:56:02');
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
) ENGINE=InnoDB AUTO_INCREMENT=442 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(2,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(3,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(4,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(5,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 12:23:26'),(6,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 12:23:26'),(7,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 12:24:04'),(8,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:34:27'),(9,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:34:27'),(10,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:34:27'),(11,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:34:27'),(12,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:35:16'),(13,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:35:16'),(14,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:35:16'),(15,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:35:16'),(16,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:46:28'),(17,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:49:09'),(18,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:49:35'),(19,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:53:10'),(20,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:53:10'),(21,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 15:53:10'),(22,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 15:53:10'),(23,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-16 15:57:37'),(24,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:21:45'),(25,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:21:46'),(26,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:21:46'),(27,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:21:46'),(28,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:22:13'),(29,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:22:14'),(30,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-11-16 16:22:14'),(31,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','127.0.0.1','','2026-11-16 16:22:14'),(32,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:02:20'),(33,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:17:06'),(34,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:17:27'),(35,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:23:59'),(36,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 08:49:37'),(37,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 09:09:12'),(38,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 10:04:56'),(39,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:17:27'),(40,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:19:18'),(41,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 14:20:02'),(42,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Linux; Android 14; Pixel 9) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-17 14:46:28'),(43,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Linux; Android 14; Pixel 9) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Mobile Safari/537.36','2026-11-17 14:47:05'),(44,3,'parent','student_drop_off_signin','student_drop_offs','1',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:46:49'),(45,1,'super_admin','student_drop_off_signin','student_drop_offs','2',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:46:49'),(46,3,'parent','student_drop_off_signin','student_drop_offs','3',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:50:16'),(47,1,'super_admin','student_drop_off_signin','student_drop_offs','4',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:50:16'),(48,3,'parent','student_drop_off_signin','student_drop_offs','5',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:50:41'),(49,1,'super_admin','student_drop_off_signin','student_drop_offs','6',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:50:41'),(50,3,'parent','student_drop_off_signin','student_drop_offs','7',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:51:05'),(51,1,'super_admin','student_drop_off_signin','student_drop_offs','8',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:51:05'),(52,3,'parent','student_drop_off_signin','student_drop_offs','9',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:51:31'),(53,1,'super_admin','student_drop_off_signin','student_drop_offs','10',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:51:31'),(54,3,'parent','student_drop_off_signin','student_drop_offs','11',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:52:13'),(55,1,'super_admin','student_drop_off_signin','student_drop_offs','12',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:52:13'),(56,3,'parent','student_drop_off_signin','student_drop_offs','13',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:35:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 15:52:54'),(57,1,'super_admin','student_drop_off_signin','student_drop_offs','14',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:05:00\",\"method\":\"Administrator\"}','127.0.0.1','','2026-11-17 15:52:54'),(58,2,'class_teacher','student_drop_off_signin','student_drop_offs','15',NULL,'{\"student_name\":\"Sophia Davis\",\"sign_in_time\":\"07:50:00\",\"method\":\"Teacher\"}','127.0.0.1','','2026-11-17 15:52:54'),(59,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 15:57:54'),(60,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 15:58:20'),(61,3,'parent','student_drop_off_signin','student_drop_offs','16',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"16:03:47\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:03:47'),(62,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:04:10'),(63,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:04:32'),(64,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:18:39'),(65,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:19:00'),(66,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:23:00'),(67,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:23:10'),(68,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:29:29'),(69,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:29:51'),(70,3,'parent','student_drop_off_signin','student_drop_offs','17',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"07:42:00\",\"method\":\"Parent\"}','127.0.0.1','','2026-11-17 16:50:14'),(71,3,'parent','student_drop_off_signin','student_drop_offs','18',NULL,'{\"student_name\":\"Sophia Davis\",\"sign_in_time\":\"16:51:17\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:51:17'),(72,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:54:26'),(73,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','2026-11-17 16:54:50'),(74,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:08:02'),(75,NULL,'super_admin','create_staff','staff_profiles','1',NULL,'{\"staff_id\":\"EIS-REC001\",\"role\":\"receptionist\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:27:46'),(76,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:28:24'),(77,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:28:35'),(78,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:31:24'),(79,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:31:42'),(80,NULL,'super_admin','create_staff','staff_profiles','2',NULL,'{\"staff_id\":\"EIS-REC002\",\"role\":\"receptionist\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:35:54'),(81,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:39:05'),(82,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:39:48'),(83,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:41:05'),(84,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:42:02'),(85,NULL,'super_admin','create_parent','parents','2',NULL,'{\"email\":\"koloman@gmail.com\",\"name\":\"kolo Man\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:57:11'),(86,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 08:59:59'),(87,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:00:11'),(88,9,'parent','logout','auth','9',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:01:55'),(89,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:02:12'),(90,1,'super_admin','student_drop_off_signin','student_drop_offs','19',NULL,'{\"student_name\":\"Amara Kato\",\"sign_in_time\":\"09:26\",\"method\":\"Administrator\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:27:11'),(91,1,'super_admin','student_drop_off_signin','student_drop_offs','20',NULL,'{\"student_name\":\"Emmanuel koloman\",\"sign_in_time\":\"09:33\",\"method\":\"Administrator\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:34:02'),(92,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:34:31'),(93,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:34:42'),(94,9,'parent','logout','auth','9',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:39:12'),(95,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:39:27'),(96,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:41:43'),(97,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:41:57'),(98,9,'parent','logout','auth','9',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 09:59:16'),(99,3,'user','reset_password','auth','3',NULL,NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 11:47:32'),(100,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 11:47:51'),(101,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 11:48:03'),(102,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 12:34:25'),(103,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 13:35:01'),(104,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 14:13:56'),(105,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 14:37:29'),(106,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 14:40:02'),(107,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 14:52:24'),(108,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 15:07:21'),(109,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-19 15:20:25'),(110,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 07:49:14'),(111,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:08:48'),(112,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:09:00'),(113,9,'parent','student_drop_off_signin','student_drop_offs','21',NULL,'{\"student_name\":\"Emmanuel koloman\",\"sign_in_time\":\"08:10:37\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:10:37'),(114,9,'parent','logout','auth','9',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:10:59'),(115,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:11:24'),(116,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:21:06'),(117,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:21:22'),(118,9,'parent','logout','auth','9',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:26:33'),(119,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:27:13'),(120,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:34:15'),(121,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:35:03'),(122,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:35:12'),(123,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:38:57'),(124,NULL,'super_admin','create_parent','parents','3',NULL,'{\"email\":\"samuelemmanuel7079@gmail.com\",\"name\":\"kofi asamoah\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 08:50:30'),(125,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:04:29'),(126,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:05:49'),(127,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:06:18'),(128,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:06:26'),(129,10,'parent','student_drop_off_signin','student_drop_offs','22',NULL,'{\"student_name\":\"kofi mensah\",\"sign_in_time\":\"09:30:46\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:30:46'),(130,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:32:09'),(131,9,'parent','login','auth','9',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-20 09:35:37'),(132,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 09:26:54'),(133,3,'parent','student_drop_off_signin','student_drop_offs','23',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"10:05:04\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:05:04'),(134,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:09:01'),(135,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:10:34'),(136,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:11:40'),(137,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:11:56'),(138,2,'class_teacher','student_drop_off_signin','student_drop_offs','24',NULL,'{\"student_name\":\"Amara Kato\",\"sign_in_time\":\"10:13:57\",\"method\":\"Teacher\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:13:57'),(139,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:15:35'),(140,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:15:54'),(141,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:17:49'),(142,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:18:05'),(143,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:24:42'),(144,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:25:02'),(145,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:27:54'),(146,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:28:09'),(147,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:29:33'),(148,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:30:07'),(149,NULL,'super_admin','create_teacher','teachers','2',NULL,'{\"staff_id\":\"EIS-T002\",\"name\":\"Oscar Boy\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:33:05'),(150,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:35:44'),(151,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:36:07'),(152,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:37:36'),(153,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:37:53'),(154,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:38:48'),(155,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:39:09'),(156,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:45:22'),(157,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 10:45:54'),(158,10,'parent','student_drop_off_signin','student_drop_offs','25',NULL,'{\"student_name\":\"kofi mensah\",\"sign_in_time\":\"10:48:07\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Linux; Android 16; Pixel 10) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','2026-11-23 10:48:07'),(159,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:24:33'),(160,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:25:56'),(161,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:26:59'),(162,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:27:10'),(163,11,'class_teacher','student_drop_off_signin','student_drop_offs','26',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"11:27:26\",\"method\":\"Teacher\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:27:26'),(164,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:28:47'),(165,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 11:29:01'),(166,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:04:08'),(167,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:04:19'),(168,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:04:40'),(169,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:04:50'),(170,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:06:29'),(171,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:06:37'),(172,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:07:56'),(173,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:08:07'),(174,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:09:39'),(175,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:09:50'),(176,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:10:14'),(177,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:10:23'),(178,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:11:09'),(179,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:11:19'),(180,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:11:53'),(181,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:12:04'),(182,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:12:24'),(183,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:12:34'),(184,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:13:03'),(185,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:13:14'),(186,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:14:13'),(187,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:14:22'),(188,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:17:20'),(189,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:17:36'),(190,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:19:23'),(191,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:19:31'),(192,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:19:41'),(193,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:20:33'),(194,2,'class_teacher','logout','auth','2',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:21:44'),(195,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:21:57'),(196,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:22:03'),(197,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:25:04'),(198,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:25:56'),(199,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:26:05'),(200,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:30:23'),(201,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 12:30:40'),(202,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:39:53'),(203,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:40:32'),(204,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:40:48'),(205,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:41:06'),(206,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:41:15'),(207,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:41:53'),(208,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 14:42:06'),(209,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:01:27'),(210,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:01:39'),(211,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:11:32'),(212,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:11:46'),(213,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:15:00'),(214,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:15:11'),(215,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:29:19'),(216,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:29:32'),(217,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:31:38'),(218,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:31:47'),(219,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:40:39'),(220,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:40:54'),(221,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:43:09'),(222,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:43:17'),(223,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:45:50'),(224,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:46:01'),(225,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:52:19'),(226,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:52:32'),(227,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:55:07'),(228,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:55:17'),(229,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:58:09'),(230,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:58:20'),(231,7,'receptionist','logout','auth','7',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:59:40'),(232,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 16:59:51'),(233,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 17:02:37'),(234,7,'receptionist','login','auth','7',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 17:02:46'),(235,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 19:45:19'),(236,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 19:47:54'),(237,11,'class_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 19:48:06'),(238,11,'class_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 19:48:35'),(239,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-23 19:48:45'),(240,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 11:46:37'),(241,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 11:57:42'),(242,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 11:58:46'),(243,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:28:58'),(244,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:29:08'),(245,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:30:04'),(246,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:30:36'),(247,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:31:07'),(248,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:31:24'),(249,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:31:33'),(250,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:31:55'),(251,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:32:17'),(252,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 12:32:36'),(253,NULL,'super_admin','create_teacher','teachers','3',NULL,'{\"staff_id\":\"EIS-T003\",\"role\":\"lead_teacher\",\"name\":\"Verify Teacher\"}','127.0.0.1','','2026-11-25 15:13:58'),(254,NULL,'super_admin','create_teacher','teachers','4',NULL,'{\"staff_id\":\"EIS-T003\",\"role\":\"lead_teacher\",\"name\":\"Verify Teacher\"}','127.0.0.1','','2026-11-25 15:14:54'),(255,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-25 15:17:41'),(256,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:05:30'),(257,3,'parent','student_drop_off_signin','student_drop_offs','27',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"08:06:44\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:06:44'),(258,3,'parent','student_drop_off_signin','student_drop_offs','28',NULL,'{\"student_name\":\"Sophia Davis\",\"sign_in_time\":\"08:07:15\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:07:15'),(259,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:07:53'),(260,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:08:01'),(261,10,'parent','student_drop_off_signin','student_drop_offs','29',NULL,'{\"student_name\":\"kofi mensah\",\"sign_in_time\":\"08:08:23\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:08:23'),(262,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:09:05'),(263,11,'lead_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:09:14'),(264,11,'lead_teacher','student_drop_off_signin','student_drop_offs','30',NULL,'{\"student_name\":\"Ethan Mukasa\",\"sign_in_time\":\"08:12:35\",\"method\":\"Teacher\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:12:35'),(265,11,'lead_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:13:08'),(266,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:13:30'),(267,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:30:55'),(268,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-26 08:31:05'),(269,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 13:41:14'),(270,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 13:42:00'),(271,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:42:58'),(272,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:44:18'),(273,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:44:32'),(274,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:44:58'),(275,11,'lead_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:45:11'),(276,11,'lead_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:49:33'),(277,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-29 23:49:59'),(278,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:10:36'),(279,NULL,'super_admin','create_teacher','teachers','5',NULL,'{\"staff_id\":\"EIS-T003\",\"role\":\"eyfs_head\",\"name\":\"kofi EYFS\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:12:26'),(280,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:12:30'),(281,14,'eyfs_head','login','auth','14',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:12:47'),(282,14,'eyfs_head','logout','auth','14',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:14:45'),(283,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:14:59'),(284,NULL,'super_admin','create_teacher','teachers','6',NULL,'{\"staff_id\":\"EIS-T004\",\"role\":\"primary_coordinator\",\"name\":\"Cord Nator\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:16:09'),(285,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:16:13'),(286,15,'primary_coordinator','login','auth','15',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:16:33'),(287,15,'primary_coordinator','logout','auth','15',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:17:00'),(288,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:17:12'),(289,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:18:22'),(290,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:18:35'),(291,NULL,'super_admin','create_teacher','teachers','7',NULL,'{\"staff_id\":\"EIS-T005\",\"role\":\"lead_teacher\",\"name\":\"lead Ama\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:19:44'),(292,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:19:47'),(293,16,'lead_teacher','login','auth','16',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:20:21'),(294,16,'lead_teacher','logout','auth','16',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 08:22:11'),(295,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:05:20'),(296,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:07:10'),(297,15,'primary_coordinator','login','auth','15',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:07:18'),(298,15,'primary_coordinator','logout','auth','15',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:14:29'),(299,16,'lead_teacher','login','auth','16',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:14:39'),(300,16,'lead_teacher','logout','auth','16',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:17:17'),(301,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:17:56'),(302,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:19:26'),(303,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:19:40'),(304,3,'parent','student_drop_off_signin','student_drop_offs','31',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"09:24:47\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:24:48'),(305,3,'parent','student_drop_off_signin','student_drop_offs','32',NULL,'{\"student_name\":\"Sophia Davis\",\"sign_in_time\":\"09:25:41\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:25:41'),(306,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:33:31'),(307,11,'lead_teacher','login','auth','11',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:33:49'),(308,11,'lead_teacher','logout','auth','11',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:33:55'),(309,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:34:09'),(310,10,'parent','student_drop_off_signin','student_drop_offs','33',NULL,'{\"student_name\":\"kofi mensah\",\"sign_in_time\":\"09:37:58\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:37:58'),(311,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:39:37'),(312,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:41:09'),(313,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 09:55:06'),(314,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 13:20:20'),(315,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 14:42:10'),(316,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 14:44:07'),(317,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:06:13'),(318,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:06:25'),(319,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:28:55'),(320,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:29:09'),(321,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:29:59'),(322,10,'parent','login','auth','10',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:30:10'),(323,10,'parent','logout','auth','10',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:31:15'),(324,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:31:29'),(325,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:32:35'),(326,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:32:44'),(327,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:34:05'),(328,8,'receptionist','login','auth','8',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:34:17'),(329,8,'receptionist','logout','auth','8',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-11-30 15:35:54'),(330,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-01 15:21:27'),(331,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-01 15:42:09'),(332,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-01 15:42:22'),(333,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-02 09:11:26'),(371,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-12-03 15:17:39'),(372,NULL,'webhook','paystack_forged_webhook_rejected','finance_paystack_webhook','FAKE',NULL,'{\"event\":\"charge.success\"}','127.0.0.1','','2026-12-03 15:17:39'),(375,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-12-03 15:24:58'),(376,NULL,'webhook','paystack_forged_webhook_rejected','finance_paystack_webhook','FAKE',NULL,'{\"event\":\"charge.success\"}','127.0.0.1','','2026-12-03 15:24:58'),(377,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 15:26:31'),(378,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 15:27:25'),(379,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 15:27:33'),(382,2,'class_teacher','login','auth','2',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-12-03 15:34:05'),(383,NULL,'webhook','paystack_forged_webhook_rejected','finance_paystack_webhook','FAKE',NULL,'{\"event\":\"charge.success\"}','127.0.0.1','','2026-12-03 15:34:05'),(421,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 15:35:52'),(422,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 15:36:17'),(423,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 16:07:45'),(424,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 16:07:53'),(425,21,'super_admin','login','auth','21',NULL,'{\"status\":\"success\",\"ip\":\"127.0.0.1\"}','127.0.0.1','','2026-12-03 16:08:43'),(426,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 16:09:16'),(427,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-03 16:09:28'),(428,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 09:58:53'),(429,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:15:11'),(430,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:15:26'),(431,3,'parent','paystack_payment_initiated','finance_payment_transaction','16',NULL,'{\"reference\":\"EIS-PSK-20261207101833-232D29\",\"amount\":\"33.00\",\"currency\":\"GHS\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:18:34'),(432,3,'parent','paystack_payment_initiated','finance_payment_transaction','17',NULL,'{\"reference\":\"EIS-PSK-20261207101931-F69792\",\"amount\":\"554.96\",\"currency\":\"GHS\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:33'),(433,3,'parent','finance_notice_sent','finance_finance_notice','21',NULL,'{\"notice_ref\":\"EIS-NTC-20261207-5EBC20\",\"category\":\"Payment Confirmation\",\"recipient_count\":1}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:48'),(434,3,'parent','paystack_payment_verified','finance_payment_transaction','17','{\"payment_status\":\"Pending\"}','{\"payment_status\":\"Successful\",\"receipt_number\":\"EIS-REC-2026-0002\",\"channel\":\"mobile_money\",\"source\":\"verify\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:48'),(435,3,'parent','student_drop_off_signin','student_drop_offs','34',NULL,'{\"student_name\":\"Liam Davis\",\"sign_in_time\":\"10:56:02\",\"method\":\"Parent\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:56:02'),(436,3,'parent','logout','auth','3',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 11:07:40'),(437,1,'super_admin','login','auth','1',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 11:07:52'),(438,NULL,'super_admin','create_teacher','teachers','8',NULL,'{\"staff_id\":\"E2E-TA-99105\",\"role\":\"teaching_assistant\",\"name\":\"Test Assistant\"}','127.0.0.1','','2026-12-07 12:05:27'),(439,NULL,'super_admin','create_teacher','teachers','9',NULL,'{\"staff_id\":\"E2E-TA-62062\",\"role\":\"teaching_assistant\",\"name\":\"Test Assistant\"}','127.0.0.1','','2026-12-07 12:06:34'),(440,1,'super_admin','logout','auth','1',NULL,'{\"status\":\"logged_out\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 12:16:15'),(441,3,'parent','login','auth','3',NULL,'{\"status\":\"success\",\"ip\":\"::1\"}','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 12:16:25');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authorised_pickup_persons`
--

LOCK TABLES `authorised_pickup_persons` WRITE;
/*!40000 ALTER TABLE `authorised_pickup_persons` DISABLE KEYS */;
INSERT INTO `authorised_pickup_persons` VALUES (1,1,1,'Mary Davis','Mother','+256 700 333 444','National ID','CF9823412098K',NULL,1,'2026-11-16 17:10:37'),(2,1,1,'James Mukasa','Authorised Driver','+256 772 555 777','Driving License','DL-UG-882319',NULL,1,'2026-11-16 17:10:37'),(3,2,1,'Mary Davis','Mother','+256 700 333 444','National ID','CF9823412098K',NULL,1,'2026-11-16 17:10:37'),(4,2,1,'James Mukasa','Authorised Driver','+256 772 555 777','Driving License','DL-UG-882319',NULL,1,'2026-11-16 17:10:37'),(5,6,3,'koloyou','driver','002839772518','National ID','',NULL,1,'2026-11-23 10:20:05');
/*!40000 ALTER TABLE `authorised_pickup_persons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_statement_uploads`
--

DROP TABLE IF EXISTS `bank_statement_uploads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank_statement_uploads` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `batch_ref` varchar(50) NOT NULL,
  `filename` varchar(180) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int(10) unsigned NOT NULL,
  `row_count` int(11) NOT NULL DEFAULT 0,
  `matched_count` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_bsu_ref` (`batch_ref`),
  KEY `fk_bsu_user` (`uploaded_by`),
  CONSTRAINT `fk_bsu_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_statement_uploads`
--

LOCK TABLES `bank_statement_uploads` WRITE;
/*!40000 ALTER TABLE `bank_statement_uploads` DISABLE KEYS */;
/*!40000 ALTER TABLE `bank_statement_uploads` ENABLE KEYS */;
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
INSERT INTO `campus_settings` VALUES (1,'Elmwood International School',6.65235487,-1.62112768,1.00,100,'Kumasi, Ahoju','+233 540 323 877','info@elmwoodschool.ac','openstreetmap',1,'2026-11-19 15:13:26');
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
  `department_id` int(10) unsigned DEFAULT NULL,
  `lead_teacher_id` int(10) unsigned DEFAULT NULL,
  `is_compulsory` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_class_subj_yr` (`class_id`,`subject_id`,`academic_year_id`),
  KEY `subject_id` (`subject_id`),
  KEY `academic_year_id` (`academic_year_id`),
  CONSTRAINT `class_subjects_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `class_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `class_subjects_ibfk_3` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_subjects`
--

LOCK TABLES `class_subjects` WRITE;
/*!40000 ALTER TABLE `class_subjects` DISABLE KEYS */;
INSERT INTO `class_subjects` VALUES (1,6,1,1,2,1,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(2,9,1,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(3,3,1,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(4,6,2,1,2,1,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(5,3,2,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(6,6,3,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(7,3,3,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(8,6,4,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(9,3,4,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(10,6,5,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(11,3,5,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(12,6,6,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(13,3,6,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(14,6,7,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(15,3,7,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(16,6,8,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(17,3,8,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(18,6,9,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(19,3,9,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(20,6,10,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(21,3,10,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(22,6,11,1,2,2,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(23,3,11,1,1,7,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(32,1,9,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(33,1,10,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(34,2,9,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(35,2,10,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(36,4,9,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(37,4,10,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(38,5,9,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(39,5,10,1,1,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(40,7,1,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(41,7,2,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(42,7,3,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(43,7,4,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(44,7,5,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(45,7,6,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(46,7,7,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(47,7,8,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(48,8,1,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(49,8,2,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(50,8,3,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(51,8,4,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(52,8,5,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(53,8,6,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(54,8,7,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(55,8,8,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(56,9,2,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(57,9,3,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(58,9,4,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(59,9,5,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(60,9,6,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(61,9,7,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(62,9,8,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(63,10,1,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(64,10,2,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(65,10,3,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(66,10,4,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(67,10,5,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(68,10,6,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(69,10,7,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(70,10,8,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(71,11,1,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(72,11,2,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(73,11,3,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(74,11,4,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(75,11,5,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(76,11,6,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(77,11,7,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(78,11,8,1,2,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41'),(79,12,11,1,3,NULL,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41');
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
-- Table structure for table `fee_definitions`
--

DROP TABLE IF EXISTS `fee_definitions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_definitions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fee_code` varchar(40) NOT NULL,
  `fee_scope` enum('Academic','Additional') NOT NULL DEFAULT 'Academic',
  `fee_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `target_scope` enum('All Students','Department','Class','Selected Students','Individual') NOT NULL DEFAULT 'All Students',
  `fee_category` varchar(60) NOT NULL DEFAULT 'Tuition Fees',
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_due_date` date NOT NULL,
  `payment_deadline` date NOT NULL,
  `payment_type` enum('One-Time','Termly','Annual','Instalment-Eligible') NOT NULL DEFAULT 'Termly',
  `allow_partial_payment` tinyint(1) NOT NULL DEFAULT 1,
  `is_instalment_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('Draft','Active','Inactive','Archived') NOT NULL DEFAULT 'Draft',
  `is_financially_finalised` tinyint(1) NOT NULL DEFAULT 0,
  `legacy_fee_notice_id` int(10) unsigned DEFAULT NULL,
  `created_by` int(10) unsigned NOT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `activated_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fee_code` (`fee_code`),
  KEY `idx_fd_year_term` (`academic_year_id`,`term_id`),
  KEY `idx_fd_scope_status` (`fee_scope`,`status`),
  KEY `idx_fd_dept` (`department_id`),
  KEY `idx_fd_class` (`class_id`),
  KEY `fk_fd_term` (`term_id`),
  KEY `fk_fd_creator` (`created_by`),
  CONSTRAINT `fk_fd_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fd_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_fd_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fd_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`),
  CONSTRAINT `fk_fd_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_definitions`
--

LOCK TABLES `fee_definitions` WRITE;
/*!40000 ALTER TABLE `fee_definitions` DISABLE KEYS */;
INSERT INTO `fee_definitions` VALUES (1,'EIS-FN-2026-0001','Academic','Term 1 2025/2026 Tuition & School Services Fee Notice','Tuition (GHA 1,800,000) + Meals Scheme (GHA 450,000) + ICT Levy (GHA 200,000)',1,1,NULL,NULL,'All Students','Tuition Fees',2450000.00,'2026-12-11','2026-12-11','Termly',1,0,'Active',1,1,1,NULL,'2026-11-16 15:51:57','2026-11-16 15:51:57','2026-12-03 15:01:25');
/*!40000 ALTER TABLE `fee_definitions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fee_instalments`
--

DROP TABLE IF EXISTS `fee_instalments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_instalments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fee_definition_id` int(10) unsigned NOT NULL,
  `instalment_number` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `due_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fee_inst_num` (`fee_definition_id`,`instalment_number`),
  KEY `idx_fi_due` (`due_date`),
  KEY `fk_fi_creator` (`created_by`),
  CONSTRAINT `fk_fi_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_fi_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_instalments`
--

LOCK TABLES `fee_instalments` WRITE;
/*!40000 ALTER TABLE `fee_instalments` DISABLE KEYS */;
/*!40000 ALTER TABLE `fee_instalments` ENABLE KEYS */;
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
-- Table structure for table `fee_refunds`
--

DROP TABLE IF EXISTS `fee_refunds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_refunds` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `refund_ref` varchar(50) NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `payment_transaction_id` int(10) unsigned NOT NULL,
  `student_fee_obligation_id` int(10) unsigned DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `refund_method` enum('Paystack Refund','Bank Transfer','Cash','Other Approved Refund') NOT NULL DEFAULT 'Bank Transfer',
  `reason` text NOT NULL,
  `gateway_refund_ref` varchar(120) DEFAULT NULL,
  `status` enum('Pending','Completed','Failed') NOT NULL DEFAULT 'Pending',
  `processed_by` int(10) unsigned NOT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_refund_ref` (`refund_ref`),
  KEY `idx_fr_student` (`student_id`),
  KEY `idx_fr_tx` (`payment_transaction_id`),
  KEY `fk_fr_user` (`processed_by`),
  CONSTRAINT `fk_fr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_fr_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`),
  CONSTRAINT `fk_fr_user` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_refunds`
--

LOCK TABLES `fee_refunds` WRITE;
/*!40000 ALTER TABLE `fee_refunds` DISABLE KEYS */;
/*!40000 ALTER TABLE `fee_refunds` ENABLE KEYS */;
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
-- Table structure for table `finance_notice_recipients`
--

DROP TABLE IF EXISTS `finance_notice_recipients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `finance_notice_recipients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `finance_notice_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `notification_id` int(10) unsigned DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fnr_notice_user_student` (`finance_notice_id`,`user_id`,`student_id`),
  KEY `idx_fnr_user_read` (`user_id`,`is_read`),
  KEY `fk_fnr_student` (`student_id`),
  CONSTRAINT `fk_fnr_notice` FOREIGN KEY (`finance_notice_id`) REFERENCES `finance_notices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fnr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fnr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_notice_recipients`
--

LOCK TABLES `finance_notice_recipients` WRITE;
/*!40000 ALTER TABLE `finance_notice_recipients` DISABLE KEYS */;
INSERT INTO `finance_notice_recipients` VALUES (27,21,1,3,1,442,0,NULL,'2026-12-07 10:19:48');
/*!40000 ALTER TABLE `finance_notice_recipients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `finance_notices`
--

DROP TABLE IF EXISTS `finance_notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `finance_notices` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `notice_ref` varchar(50) NOT NULL,
  `notice_category` enum('New Academic Fee','New Additional Fee','Examination Fee','Fee Change','Upcoming Deadline','Outstanding Balance','Instalment Deadline','Payment Confirmation','Payment Rejection','Payment Reminder') NOT NULL DEFAULT 'Payment Reminder',
  `title` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `fee_definition_id` int(10) unsigned DEFAULT NULL,
  `fee_name` varchar(150) DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `academic_year_id` int(10) unsigned DEFAULT NULL,
  `term_id` int(10) unsigned DEFAULT NULL,
  `target_type` enum('All Parents','Selected Students','Department','Class','Outstanding Balances','Overdue Payments','Individual') NOT NULL DEFAULT 'All Parents',
  `target_id` int(10) unsigned DEFAULT NULL,
  `sent_by` int(10) unsigned NOT NULL,
  `sent_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fn_ref` (`notice_ref`),
  KEY `idx_fn_year_term` (`academic_year_id`,`term_id`),
  KEY `fk_fn_fee_def` (`fee_definition_id`),
  KEY `fk_fn_sender` (`sent_by`),
  CONSTRAINT `fk_fn_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_fn_sender` FOREIGN KEY (`sent_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `finance_notices`
--

LOCK TABLES `finance_notices` WRITE;
/*!40000 ALTER TABLE `finance_notices` DISABLE KEYS */;
INSERT INTO `finance_notices` VALUES (21,'EIS-NTC-20261207-5EBC20','Payment Confirmation','Online Payment Confirmed: EIS-REC-2026-0002','Your Paystack payment of GH₵554.96 for Term 1 2025/2026 Tuition & School Services Fee Notice has been verified (mobile_money). Official Receipt: EIS-REC-2026-0002.',1,'Term 1 2025/2026 Tuition & School Services Fee Notice',554.96,NULL,1,1,'Individual',NULL,3,'2026-12-07 10:19:48');
/*!40000 ALTER TABLE `finance_notices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_adjustments`
--

DROP TABLE IF EXISTS `financial_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `financial_adjustments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `adjustment_ref` varchar(50) NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `student_fee_obligation_id` int(10) unsigned DEFAULT NULL,
  `payment_transaction_id` int(10) unsigned DEFAULT NULL,
  `target_obligation_id` int(10) unsigned DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `adjustment_type` enum('Credit Adjustment','Debit Correction','Allocation Transfer','Offline Correction') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` text NOT NULL,
  `old_snapshot` longtext DEFAULT NULL,
  `new_snapshot` longtext DEFAULT NULL,
  `authorised_by` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_adj_ref` (`adjustment_ref`),
  KEY `idx_fa_student` (`student_id`),
  KEY `fk_fa_user` (`authorised_by`),
  CONSTRAINT `fk_fa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_fa_user` FOREIGN KEY (`authorised_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_adjustments`
--

LOCK TABLES `financial_adjustments` WRITE;
/*!40000 ALTER TABLE `financial_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `financial_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_audit_logs`
--

DROP TABLE IF EXISTS `financial_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `financial_audit_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `role_key` varchar(40) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(60) NOT NULL,
  `entity_id` varchar(60) DEFAULT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `previous_value` longtext DEFAULT NULL,
  `new_value` longtext DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_fal_entity` (`entity_type`,`entity_id`),
  KEY `idx_fal_student` (`student_id`),
  KEY `idx_fal_date` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_audit_logs`
--

LOCK TABLES `financial_audit_logs` WRITE;
/*!40000 ALTER TABLE `financial_audit_logs` DISABLE KEYS */;
INSERT INTO `financial_audit_logs` VALUES (38,NULL,'webhook','paystack_forged_webhook_rejected','paystack_webhook','FAKE',NULL,NULL,'{\"event\":\"charge.success\"}',NULL,'127.0.0.1','','2026-12-03 15:17:39'),(39,NULL,'webhook','paystack_forged_webhook_rejected','paystack_webhook','FAKE',NULL,NULL,'{\"event\":\"charge.success\"}',NULL,'127.0.0.1','','2026-12-03 15:24:58'),(40,NULL,'webhook','paystack_forged_webhook_rejected','paystack_webhook','FAKE',NULL,NULL,'{\"event\":\"charge.success\"}',NULL,'127.0.0.1','','2026-12-03 15:34:05'),(78,3,'parent','paystack_payment_initiated','payment_transaction','16',1,NULL,'{\"reference\":\"EIS-PSK-20261207101833-232D29\",\"amount\":\"33.00\",\"currency\":\"GHS\"}',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:18:34'),(79,3,'parent','paystack_payment_initiated','payment_transaction','17',1,NULL,'{\"reference\":\"EIS-PSK-20261207101931-F69792\",\"amount\":\"554.96\",\"currency\":\"GHS\"}',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:33'),(80,3,'parent','finance_notice_sent','finance_notice','21',1,NULL,'{\"notice_ref\":\"EIS-NTC-20261207-5EBC20\",\"category\":\"Payment Confirmation\",\"recipient_count\":1}',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:48'),(81,3,'parent','paystack_payment_verified','payment_transaction','17',1,'{\"payment_status\":\"Pending\"}','{\"payment_status\":\"Successful\",\"receipt_number\":\"EIS-REC-2026-0002\",\"channel\":\"mobile_money\",\"source\":\"verify\"}',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-07 10:19:48');
/*!40000 ALTER TABLE `financial_audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grading_scale_sets`
--

DROP TABLE IF EXISTS `grading_scale_sets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grading_scale_sets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `department_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_gss_dept` (`department_id`),
  CONSTRAINT `fk_gss_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grading_scale_sets`
--

LOCK TABLES `grading_scale_sets` WRITE;
/*!40000 ALTER TABLE `grading_scale_sets` DISABLE KEYS */;
INSERT INTO `grading_scale_sets` VALUES (1,'Elmwood Standard Grading Scale',NULL,'Official international primary & lower school grading bands (A* to F)',1,1,1,'2026-12-07 11:40:41','2026-12-07 11:40:41');
/*!40000 ALTER TABLE `grading_scale_sets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grading_scales`
--

DROP TABLE IF EXISTS `grading_scales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grading_scales` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `scale_set_id` int(10) unsigned NOT NULL DEFAULT 1,
  `grade` varchar(10) NOT NULL,
  `min_score` decimal(5,2) NOT NULL,
  `max_score` decimal(5,2) NOT NULL,
  `grade_point` decimal(4,2) NOT NULL DEFAULT 0.00,
  `description` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grading_scales`
--

LOCK TABLES `grading_scales` WRITE;
/*!40000 ALTER TABLE `grading_scales` DISABLE KEYS */;
INSERT INTO `grading_scales` VALUES (1,1,'A*',90.00,100.00,4.00,'Outstanding Mastery & Distinction',1,0,'2026-12-07 11:40:41'),(2,1,'A',80.00,89.99,4.00,'Excellent Academic Achievement',1,0,'2026-12-07 11:40:41'),(3,1,'B',70.00,79.99,3.00,'Very Good Competence',1,0,'2026-12-07 11:40:41'),(4,1,'C',60.00,69.99,2.00,'Good Standard Progression',1,0,'2026-12-07 11:40:41'),(5,1,'D',50.00,59.99,1.00,'Satisfactory / Working Towards',1,0,'2026-12-07 11:40:41'),(6,1,'E',40.00,49.99,0.50,'Emerging Need for Support',1,0,'2026-12-07 11:40:41'),(7,1,'F',0.00,39.99,0.00,'Requires Intensive Intervention',1,0,'2026-12-07 11:40:41');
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `location_sessions`
--

LOCK TABLES `location_sessions` WRITE;
/*!40000 ALTER TABLE `location_sessions` DISABLE KEYS */;
INSERT INTO `location_sessions` VALUES (1,2,1,1,'2026-11-17 08:13:39',NULL,0.34799600,32.58252000,NULL,'2026-11-17 08:13:39',1,1),(7,11,2,1,'2026-11-20 08:25:30',NULL,6.65228838,-1.62093189,62.00,'2026-11-20 10:28:53',1,1),(8,12,3,1,'2026-11-20 09:09:23',NULL,6.65226256,-1.62093793,57.00,'2026-11-20 09:26:57',1,1),(9,16,3,0,'2026-11-23 10:20:55','2026-11-23 10:26:37',6.65227065,-1.62094276,60.00,'2026-11-23 10:22:52',1,1),(10,21,1,0,'2026-11-23 14:41:28','2026-11-23 16:47:53',6.65226213,-1.62093674,63.00,'2026-11-23 14:41:28',1,1),(11,22,3,0,'2026-11-23 16:30:25','2026-11-23 16:34:16',6.65226243,-1.62094264,60.00,'2026-11-23 16:31:03',1,1),(12,23,1,0,'2026-11-23 16:55:41','2026-11-23 17:00:01',6.65225916,-1.62092810,79.00,'2026-11-23 16:55:41',1,1),(13,24,1,0,'2026-11-23 16:57:16','2026-11-23 16:58:53',NULL,NULL,NULL,NULL,0,0),(14,25,1,0,'2026-11-23 17:02:29','2026-11-23 17:03:06',6.65225916,-1.62092810,79.00,'2026-11-23 17:02:29',1,1),(15,26,1,0,'2026-11-23 19:46:20','2026-11-23 19:47:22',6.70785333,-1.61693068,116.00,'2026-11-23 19:46:32',0,0),(16,27,3,1,'2026-11-23 20:25:10',NULL,6.70797033,-1.61696524,149.00,'2026-11-23 20:27:38',0,0),(17,28,3,0,'2026-11-30 15:28:38','2026-11-30 15:29:38',6.65227439,-1.62094478,57.00,'2026-11-30 15:28:38',1,1),(18,29,3,0,'2026-11-30 15:31:11','2026-11-30 15:32:17',6.65227971,-1.62094350,57.00,'2026-11-30 15:31:11',1,1),(19,30,1,0,'2026-11-30 15:33:34','2026-11-30 15:35:26',6.65225500,-1.62093500,124.00,'2026-11-30 15:33:34',1,1),(20,31,1,0,'2026-11-30 15:33:55','2026-11-30 15:34:59',6.65224950,-1.62092842,71.00,'2026-11-30 15:33:55',1,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `location_updates`
--

LOCK TABLES `location_updates` WRITE;
/*!40000 ALTER TABLE `location_updates` DISABLE KEYS */;
INSERT INTO `location_updates` VALUES (1,1,0.37909600,32.58252000,NULL,NULL,3502.64,'2026-11-17 08:13:39'),(2,1,0.35479600,32.58252000,NULL,NULL,800.60,'2026-11-17 08:13:39'),(3,1,0.34799600,32.58252000,NULL,NULL,44.48,'2026-11-17 08:13:39'),(19,7,6.65227330,-1.62093691,62.00,NULL,22.94,'2026-11-20 08:25:30'),(20,7,6.65228239,-1.62092785,61.00,NULL,23.50,'2026-11-20 08:25:58'),(21,7,6.65228239,-1.62092785,61.00,NULL,23.50,'2026-11-20 08:26:19'),(22,8,6.65228118,-1.62092785,61.00,NULL,23.54,'2026-11-20 09:09:23'),(23,8,6.65226221,-1.62092779,59.00,NULL,24.36,'2026-11-20 09:18:42'),(24,8,6.65224531,-1.62093762,66.00,NULL,24.27,'2026-11-20 09:25:09'),(25,8,6.65225699,-1.62093824,59.00,NULL,23.58,'2026-11-20 09:25:34'),(26,8,6.65225069,-1.62094651,59.00,NULL,23.12,'2026-11-20 09:25:45'),(27,8,6.65226256,-1.62093793,57.00,NULL,23.34,'2026-11-20 09:26:57'),(28,7,6.65225502,-1.62094849,62.00,NULL,22.69,'2026-11-20 09:36:45'),(29,7,6.65225656,-1.62094797,62.00,NULL,22.66,'2026-11-20 09:37:34'),(30,7,6.65225587,-1.62094702,62.00,NULL,22.79,'2026-11-20 09:37:46'),(31,7,6.65225587,-1.62094702,62.00,NULL,22.79,'2026-11-20 09:37:50'),(32,7,6.65225587,-1.62094702,62.00,NULL,22.79,'2026-11-20 09:37:51'),(33,7,0.35400000,32.58300000,10.00,8.50,3858151.64,'2026-11-20 09:37:53'),(34,7,0.34780000,32.58260000,10.00,8.50,3858242.22,'2026-11-20 09:37:58'),(35,7,0.34780000,32.58260000,10.00,8.50,3858242.22,'2026-11-20 09:38:01'),(36,7,6.65225587,-1.62094702,62.00,NULL,22.79,'2026-11-20 09:38:04'),(37,7,6.65226254,-1.62094186,60.00,NULL,22.95,'2026-11-20 09:40:37'),(38,7,6.65224933,-1.62094889,63.00,NULL,22.97,'2026-11-20 09:44:08'),(39,7,6.65225656,-1.62094989,62.00,NULL,22.47,'2026-11-20 09:44:22'),(40,7,6.65224725,-1.62094730,61.00,NULL,23.24,'2026-11-20 09:46:21'),(41,7,6.65225660,-1.62094026,60.00,NULL,23.41,'2026-11-20 09:47:41'),(42,7,6.65228838,-1.62093189,62.00,NULL,22.85,'2026-11-20 10:28:53'),(43,9,6.65227351,-1.62093507,62.00,NULL,23.12,'2026-11-23 10:20:55'),(44,9,6.65227640,-1.62093593,61.00,NULL,22.90,'2026-11-23 10:21:09'),(45,9,6.65227017,-1.62094195,62.00,NULL,22.57,'2026-11-23 10:22:39'),(46,9,6.65227065,-1.62094276,60.00,NULL,22.47,'2026-11-23 10:22:52'),(47,10,6.65226213,-1.62093674,63.00,NULL,23.47,'2026-11-23 14:41:28'),(48,11,6.65225594,-1.62093537,63.00,NULL,23.92,'2026-11-23 16:30:25'),(49,11,6.65225443,-1.62093912,59.00,NULL,23.63,'2026-11-23 16:30:38'),(50,11,6.65226243,-1.62094264,60.00,NULL,22.88,'2026-11-23 16:31:03'),(51,12,6.65225916,-1.62092810,79.00,NULL,24.48,'2026-11-23 16:55:41'),(52,14,6.65225916,-1.62092810,79.00,NULL,24.48,'2026-11-23 17:02:29'),(53,15,6.70791215,-1.61694602,126.00,NULL,6194.93,'2026-11-23 19:46:20'),(54,15,6.70785333,-1.61693068,116.00,NULL,6188.53,'2026-11-23 19:46:32'),(55,16,6.70786647,-1.61693670,124.00,NULL,6189.94,'2026-11-23 20:25:10'),(56,16,6.70790969,-1.61694498,124.00,NULL,6194.66,'2026-11-23 20:25:34'),(57,16,6.70797033,-1.61696524,149.00,NULL,6201.22,'2026-11-23 20:27:38'),(58,17,6.65227439,-1.62094478,57.00,NULL,22.09,'2026-11-30 15:28:38'),(59,18,6.65227971,-1.62094350,57.00,NULL,21.99,'2026-11-30 15:31:11'),(60,19,6.65225500,-1.62093500,124.00,NULL,24.00,'2026-11-30 15:33:34'),(61,20,6.65224950,-1.62092842,71.00,NULL,24.93,'2026-11-30 15:33:55');
/*!40000 ALTER TABLE `location_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_audit_logs`
--

DROP TABLE IF EXISTS `media_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media_audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `entity_id` varchar(64) NOT NULL,
  `actor_user_id` int(10) unsigned DEFAULT NULL,
  `actor_role` varchar(50) DEFAULT NULL,
  `post_id` int(10) unsigned DEFAULT NULL,
  `media_id` int(10) unsigned DEFAULT NULL,
  `class_id` int(10) unsigned DEFAULT NULL,
  `student_id` int(10) unsigned DEFAULT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `old_value_json` longtext DEFAULT NULL,
  `new_value_json` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_mal_action` (`action`,`created_at`),
  KEY `idx_mal_post` (`post_id`),
  KEY `idx_mal_student` (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_audit_logs`
--

LOCK TABLES `media_audit_logs` WRITE;
/*!40000 ALTER TABLE `media_audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `media_audit_logs` ENABLE KEYS */;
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
INSERT INTO `message_recipients` VALUES (1,1,3,1,'2026-11-30 13:22:28'),(2,2,2,0,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=463 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,3,'Term 1 Parent-Teacher Academic Consultation Notice','Dear Elmwood Parents and Guardians,\n\nWe cordially invite you to our upcoming Parent-Teacher Academic Consultation Sessions scheduled for next week. Th...','info','fa-bullhorn','/announcements',0,NULL,'2026-11-17 14:15:19'),(2,2,'Staff Professional Development: Digital Learning & Inclusivity','Colleagues,\n\nPlease be reminded that our termly Professional Development session on \'Differentiated Learning & Inclusive Classrooms\' in collaboration ...','info','fa-bullhorn','/announcements',0,NULL,'2026-11-17 14:15:19'),(3,1,'New Website Inquiry: Admission Inquiry for Little Tots (Sprouts) 2026/2027','From: Dr. Sarah Atuhaire (sarah.atuhaire@example.com / +256 702 444 888)\n\nHello Admissions Office, I am inquiring about the registration requirements and term dates for the Little Tots Sprouts class for my 3-year-old daughter. Could you kindly email me the fee schedule and prospectus?','info','fa-envelope',NULL,0,NULL,'2026-11-17 12:15:19'),(4,1,'New Website Inquiry: SEND - AROA iCan Centre Facility Tour Request','From: Eng. Ronald Kigozi (ronald.kigozi@example.com / +256 772 123 999)\n\nGood day, I would like to schedule a walk-through tour of the AROA iCan Centre sensory facilities for my 5-year-old son who requires specialized learning support. Please let me know available slots this Thursday or Friday.','info','fa-envelope',NULL,0,NULL,'2026-11-16 14:15:19'),(5,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(6,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(7,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(8,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:50:42'),(9,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:50:42'),(10,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(11,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(12,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(13,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:50:42'),(14,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:50:42'),(15,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(16,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(17,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(18,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:05'),(19,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:51:05'),(20,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(21,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(22,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(23,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:05'),(24,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:51:05'),(25,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(26,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(27,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(28,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:51:31'),(29,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(30,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(31,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(32,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(33,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:51:31'),(34,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(35,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:51 PM.','success','fa-circle-check','/parent/pickup/pass/7',0,NULL,'2026-11-17 15:51:31'),(36,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:51:31'),(37,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(38,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(39,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(40,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:13'),(41,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:52:13'),(42,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(43,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(44,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(45,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:14'),(46,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:52:14'),(47,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:52 PM.','success','fa-circle-check','/parent/pickup/pass/8',0,NULL,'2026-11-17 15:52:14'),(48,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:52:14'),(49,6,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(50,5,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(51,4,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(52,1,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/admin/pickup',0,NULL,'2026-11-17 15:52:54'),(53,2,'APPROACHING CAMPUS: Parent is approaching school','A parent (Marcus Davis) is approaching the school to collect Liam Davis (Year 1 (Cedar)). Distance: 667 meters.','warning','fa-bell','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(54,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(55,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(56,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(57,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-17 15:52:54'),(58,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(59,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:52 PM.','success','fa-circle-check','/parent/pickup/pass/9',0,NULL,'2026-11-17 15:52:54'),(60,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-17 15:52:54'),(61,2,'Student Arrived: Liam Davis','Signed in by parent at 04:03 PM.','success','fa-sun','/teacher/dashboard',0,NULL,'2026-11-17 16:03:47'),(62,6,'NEW PICKUP STARTED: Marcus Davis on the way','Parent Marcus Davis is on the way to pick up Sophia Davis (Year 4 (Aspen)). Started at 04:52 PM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-17 16:52:28'),(63,5,'NEW PICKUP STARTED: Marcus Davis on the way','Parent Marcus Davis is on the way to pick up Sophia Davis (Year 4 (Aspen)). Started at 04:52 PM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-17 16:52:28'),(64,4,'NEW PICKUP STARTED: Marcus Davis on the way','Parent Marcus Davis is on the way to pick up Sophia Davis (Year 4 (Aspen)). Started at 04:52 PM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-17 16:52:28'),(65,1,'NEW PICKUP STARTED: Marcus Davis on the way','Parent Marcus Davis is on the way to pick up Sophia Davis (Year 4 (Aspen)). Started at 04:52 PM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-17 16:52:28'),(66,1,'New Website Inquiry: AROA iCan Centre (SEND) Placement','From: Kolobila Emmanuel (samuelemmanuel7079@gmail.com / 0540323871)\n\neee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfeee rr der e fdfdf gdfdf fddfv','info','fa-envelope',NULL,0,NULL,'2026-11-19 09:17:48'),(67,6,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(68,5,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(69,7,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(70,8,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(71,4,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(72,1,'NEW PICKUP STARTED: kolo Man on the way','Parent kolo Man is on the way to pick up Emmanuel koloman (Year 3 (Oak)). Started at 09:37 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-19 09:37:29'),(73,6,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(74,5,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(75,7,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(76,8,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(77,4,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(78,1,'PARENT HAS ARRIVED ON CAMPUS','Parent kolo Man has arrived at the campus gate to collect Emmanuel koloman (Year 3 (Oak)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 08:25:31'),(79,6,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(80,5,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(81,7,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(82,8,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(83,4,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(84,1,'NEW PICKUP STARTED: kofi asamoah on the way','Parent kofi asamoah is on the way to pick up kofi mensah (Year 1 (Cedar)). Started at 09:09 AM.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-20 09:09:21'),(85,2,'Parent on the way for kofi mensah','Parent kofi asamoah is on the way to school to collect kofi mensah.','info','fa-car-side','/teacher/dashboard',0,NULL,'2026-11-20 09:09:21'),(86,6,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(87,5,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(88,7,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(89,8,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(90,4,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(91,1,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-20 09:09:23'),(92,2,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-20 09:09:23'),(93,2,'Attendance Marked: kofi mensah','Parent marked student Present on today\'s class register upon arrival at 09:30 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-20 09:30:46'),(94,6,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(95,5,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(96,7,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(97,8,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(98,4,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(99,1,'Parent Coming for Pickup: Liam Davis','Parent confirmed coming to pick up student.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:01:34'),(100,2,'Parent Coming to Collect Liam','Parent is coming for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 10:01:34'),(101,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 11:01 AM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 10:01:34'),(102,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 10:01:34'),(103,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 11:01 AM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 10:01:34'),(104,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 10:01:34'),(105,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(106,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(107,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(108,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(109,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(110,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 10:03 AM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 10:03:33'),(111,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 10:03:33'),(112,2,'Attendance Marked: Liam Davis','Parent marked student Present on today\'s class register upon arrival at 10:05 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-23 10:05:04'),(113,6,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(114,5,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(115,7,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(116,8,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(117,4,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(118,1,'PARENT AT GATE: Liam Davis','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 10:05:15'),(119,2,'PARENT AT GATE: Liam Davis','Parent Marcus Davis is now waiting at the campus gate to collect Liam Davis.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 10:05:15'),(120,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 10:17 AM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 10:17:04'),(121,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 10:17:04'),(122,6,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(123,5,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(124,7,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(125,8,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(126,4,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(127,1,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 345810.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 10:20:05'),(128,2,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 10:20:05'),(129,6,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(130,5,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(131,7,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(132,8,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(133,4,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(134,1,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 10:20:55'),(135,2,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 10:20:55'),(136,10,'Pickup Handover Completed','Your child kofi mensah has been safely collected and verified at the security gate at 10:26 AM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 10:26:37'),(137,2,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 10:26:37'),(138,2,'Attendance Marked: kofi mensah','Parent marked student Present on today\'s class register upon arrival at 10:48 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-23 10:48:07'),(139,6,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(140,5,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(141,7,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(142,8,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(143,4,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(144,1,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:05 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:05:45'),(145,2,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:05:45'),(146,11,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:05:45'),(147,6,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(148,5,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(149,7,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(150,8,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(151,4,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(152,1,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:08:19'),(153,2,'PARENT AT GATE: kofi mensah','Parent kofi asamoah is now waiting at the campus gate to collect kofi mensah.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 12:08:19'),(154,11,'PARENT AT GATE: kofi mensah','Parent kofi asamoah is now waiting at the campus gate to collect kofi mensah.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 12:08:19'),(155,6,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(156,5,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(157,7,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(158,8,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(159,4,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(160,1,'Pickup Cancelled: kofi mensah','Parent kofi asamoah has cancelled the pickup request for kofi mensah.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:08:41'),(161,6,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(162,5,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(163,7,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(164,8,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(165,4,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(166,1,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 12:10 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:10:49'),(167,2,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:10:49'),(168,11,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:10:49'),(169,6,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(170,5,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(171,7,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(172,8,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(173,4,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(174,1,'PARENT AT GATE: kofi mensah','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 12:12:07'),(175,2,'PARENT AT GATE: kofi mensah','Parent kofi asamoah is now waiting at the campus gate to collect kofi mensah.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 12:12:07'),(176,11,'PARENT AT GATE: kofi mensah','Parent kofi asamoah is now waiting at the campus gate to collect kofi mensah.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 12:12:07'),(177,10,'Pickup Handover Completed','Your child kofi mensah has been safely collected and verified at the security gate at 12:13 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 12:13:49'),(178,2,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 12:13:49'),(179,11,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 12:13:49'),(180,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(181,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(182,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(183,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(184,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(185,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:27 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:27:03'),(186,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:27:03'),(187,11,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:27:03'),(188,6,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(189,5,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(190,7,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(191,8,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(192,4,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(193,1,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:27:24'),(194,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(195,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(196,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(197,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(198,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(199,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 12:29 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 12:29:04'),(200,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:29:04'),(201,11,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 12:29:04'),(202,6,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(203,5,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(204,7,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(205,8,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(206,4,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(207,1,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 12:29:10'),(208,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(209,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(210,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(211,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(212,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(213,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 02:41 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 14:41:28'),(214,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 14:41:28'),(215,11,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 14:41:28'),(216,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(217,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(218,7,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(219,8,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(220,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(221,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 14:41:28'),(222,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 14:41:28'),(223,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 14:41:28'),(224,11,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 14:41:28'),(225,6,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(226,5,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(227,7,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(228,8,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(229,4,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(230,1,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 189470.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 16:29:42'),(231,2,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 16:29:42'),(232,11,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 16:29:42'),(233,6,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(234,5,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(235,7,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(236,8,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(237,4,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(238,1,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:30:25'),(239,2,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:30:25'),(240,2,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:30:25'),(241,11,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:30:25'),(242,10,'Pickup Handover Completed','Your child kofi mensah has been safely collected and verified at the security gate at 04:34 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 16:34:16'),(243,2,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 16:34:16'),(244,11,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 16:34:16'),(245,6,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(246,5,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(247,7,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(248,8,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(249,4,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(250,1,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 16:47:53'),(251,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(252,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(253,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(254,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(255,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(256,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 04:55 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:55:41'),(257,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 16:55:41'),(258,11,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 16:55:41'),(259,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(260,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(261,7,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(262,8,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(263,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(264,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 16:55:41'),(265,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:55:41'),(266,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:55:41'),(267,11,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 16:55:41'),(268,6,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(269,5,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(270,7,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(271,8,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(272,4,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(273,1,'Parent Coming for Pickup: Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis (Year 4 (Aspen)) at 04:57 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-23 16:57:16'),(274,2,'Parent Coming to Collect Sophia Davis','Parent Marcus Davis has confirmed they are coming to pick up Sophia Davis from Year 4 (Aspen) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-23 16:57:16'),(275,6,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(276,5,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(277,7,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(278,8,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(279,4,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(280,1,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','warning','fa-door-open','/security/scanner',0,NULL,'2026-11-23 16:57:36'),(281,2,'PARENT AT GATE: Sophia Davis','Parent Marcus Davis is now waiting at the campus gate to collect Sophia Davis.','warning','fa-door-open','/teacher/dashboard',0,NULL,'2026-11-23 16:57:36'),(282,3,'Pickup Handover Completed','Your child Sophia Davis has been safely collected and verified at the security gate at 04:58 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 16:58:53'),(283,2,'Student Dismissal Complete','Sophia Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 16:58:53'),(284,6,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(285,5,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(286,7,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(287,8,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(288,4,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(289,1,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 17:00:01'),(290,6,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(291,5,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(292,7,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(293,8,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(294,4,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(295,1,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 163408.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 17:01:13'),(296,2,'Authorized Pickup: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis from Year 4 (Aspen) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 17:01:13'),(297,6,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(298,5,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(299,7,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(300,8,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(301,4,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(302,1,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-23 17:02:29'),(303,2,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-23 17:02:29'),(304,3,'Pickup Handover Completed','Your child Sophia Davis has been safely collected and verified at the security gate at 05:03 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-23 17:03:06'),(305,2,'Student Dismissal Complete','Sophia Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-23 17:03:06'),(306,6,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(307,5,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(308,7,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(309,8,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(310,4,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(311,1,'DELEGATED PICKUP PASS: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis (Year 1 (Cedar)). Verification Password: 617613.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 19:46:02'),(312,2,'Authorized Pickup: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 19:46:02'),(313,11,'Authorized Pickup: Liam Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Liam Davis from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 19:46:02'),(314,6,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(315,5,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(316,7,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(317,8,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(318,4,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(319,1,'Pickup Cancelled: Liam Davis','Parent Marcus Davis has cancelled the pickup request for Liam Davis.','warning','fa-ban','/admin/pickup',0,NULL,'2026-11-23 19:47:22'),(320,6,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(321,5,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(322,7,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(323,8,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(324,4,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(325,1,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 779889.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-23 20:25:01'),(326,2,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 20:25:01'),(327,11,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-23 20:25:01'),(328,2,'Attendance Marked: Liam Davis','Parent marked student Present on today\'s class register upon arrival at 08:06 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-26 08:06:44'),(329,2,'Attendance Marked: kofi mensah','Parent marked student Present on today\'s class register upon arrival at 08:08 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-26 08:08:23'),(330,2,'Attendance Marked: Liam Davis','Parent marked student Present on today\'s class register upon arrival at 09:24 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-30 09:24:48'),(331,2,'Attendance Marked: kofi mensah','Parent marked student Present on today\'s class register upon arrival at 09:37 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-11-30 09:37:58'),(332,6,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(333,5,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(334,7,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(335,8,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(336,4,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(337,1,'Parent Coming for Pickup: kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah (Year 1 (Cedar)) at 03:28 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:28:38'),(338,2,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-30 15:28:38'),(339,11,'Parent Coming to Collect kofi mensah','Parent kofi asamoah has confirmed they are coming to pick up kofi mensah from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-30 15:28:38'),(340,6,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(341,5,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(342,7,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(343,8,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(344,4,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(345,1,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:28:38'),(346,2,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:28:38'),(347,2,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:28:38'),(348,11,'PARENT HAS ARRIVED ON CAMPUS','Parent kofi asamoah has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:28:38'),(349,10,'Pickup Handover Completed','Your child kofi mensah has been safely collected and verified at the security gate at 03:29 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-30 15:29:38'),(350,2,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:29:38'),(351,11,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:29:38'),(352,6,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(353,5,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(354,7,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(355,8,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(356,4,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(357,1,'DELEGATED PICKUP PASS: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah (Year 1 (Cedar)). Verification Password: 453772.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:30:42'),(358,2,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-30 15:30:42'),(359,11,'Authorized Pickup: kofi mensah','Parent kofi asamoah has authorized koloyou (driver) to collect kofi mensah from Year 1 (Cedar) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-30 15:30:42'),(360,6,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(361,5,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(362,7,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(363,8,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(364,4,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(365,1,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:31:11'),(366,2,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:31:11'),(367,2,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:31:11'),(368,11,'PARENT HAS ARRIVED ON CAMPUS','Parent koloyou has arrived at the campus gate to collect kofi mensah (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:31:11'),(369,10,'Pickup Handover Completed','Your child kofi mensah has been safely collected and verified at the security gate at 03:32 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-30 15:32:17'),(370,2,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:32:17'),(371,11,'Student Dismissal Complete','kofi mensah has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:32:17'),(372,6,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(373,5,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(374,7,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(375,8,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(376,4,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(377,1,'Parent Coming for Pickup: Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis (Year 1 (Cedar)) at 03:33 PM. Please prepare the student for dismissal.','info','fa-car-side','/admin/pickup',0,NULL,'2026-11-30 15:33:34'),(378,2,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-30 15:33:34'),(379,11,'Parent Coming to Collect Liam Davis','Parent Marcus Davis has confirmed they are coming to pick up Liam Davis from Year 1 (Cedar) today. Please have the student ready for dismissal.','info','fa-user-check','/teacher/dashboard',0,NULL,'2026-11-30 15:33:34'),(380,6,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(381,5,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(382,7,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(383,8,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(384,4,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(385,1,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:34'),(386,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:33:34'),(387,2,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:33:34'),(388,11,'PARENT HAS ARRIVED ON CAMPUS','Parent Marcus Davis has arrived at the campus gate to collect Liam Davis (Year 1 (Cedar)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:33:34'),(389,6,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(390,5,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(391,7,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(392,8,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(393,4,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(394,1,'DELEGATED PICKUP PASS: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis (Year 4 (Aspen)). Verification Password: 523133.','info','fa-shield-halved','/admin/pickup',0,NULL,'2026-11-30 15:33:45'),(395,2,'Authorized Pickup: Sophia Davis','Parent Marcus Davis has authorized James Mukasa (Authorised Driver) to collect Sophia Davis from Year 4 (Aspen) today.','info','fa-shield-cat','/teacher/dashboard',0,NULL,'2026-11-30 15:33:45'),(396,6,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(397,5,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(398,7,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(399,8,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(400,4,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(401,1,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/security/scanner',0,NULL,'2026-11-30 15:33:55'),(402,2,'PARENT HAS ARRIVED ON CAMPUS','Parent James Mukasa has arrived at the campus gate to collect Sophia Davis (Year 4 (Aspen)).','urgent','fa-school','/teacher/dashboard',0,NULL,'2026-11-30 15:33:55'),(403,3,'Pickup Handover Completed','Your child Sophia Davis has been safely collected and verified at the security gate at 03:34 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-30 15:34:59'),(404,2,'Student Dismissal Complete','Sophia Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:34:59'),(405,3,'Pickup Handover Completed','Your child Liam Davis has been safely collected and verified at the security gate at 03:35 PM.','success','fa-circle-check','/parent/dashboard',0,NULL,'2026-11-30 15:35:26'),(406,2,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:35:27'),(407,11,'Student Dismissal Complete','Liam Davis has been safely handed over at the security gate.','info','fa-circle-check','/teacher/dashboard',0,NULL,'2026-11-30 15:35:27'),(442,3,'Online Payment Confirmed: EIS-REC-2026-0002 (Liam)','Your Paystack payment of GH₵554.96 for Term 1 2025/2026 Tuition & School Services Fee Notice has been verified (mobile_money). Official Receipt: EIS-REC-2026-0002.','success','fa-file-invoice-dollar','/parent/fees/notices?child_id=1',0,NULL,'2026-12-07 10:19:48'),(443,2,'Attendance Marked: Liam Davis','Parent marked student Present on today\'s class register upon arrival at 10:56 AM.','success','fa-clipboard-check','/teacher/attendance?class_id=6',0,NULL,'2026-12-07 10:56:02');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offline_payment_submissions`
--

DROP TABLE IF EXISTS `offline_payment_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offline_payment_submissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_ref` varchar(60) NOT NULL,
  `parent_id` int(10) unsigned NOT NULL,
  `submitted_by_user_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `student_fee_obligation_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `amount_submitted` decimal(12,2) NOT NULL,
  `payment_method` enum('Bank Transfer','Cash','Other Approved Offline Payment') NOT NULL,
  `payment_date` date NOT NULL,
  `transaction_reference` varchar(100) NOT NULL,
  `bank_or_payment_details` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `receipt_file_path` varchar(255) NOT NULL,
  `receipt_original_name` varchar(180) NOT NULL,
  `receipt_mime_type` varchar(80) NOT NULL,
  `receipt_file_size` int(10) unsigned NOT NULL,
  `status` enum('Pending Verification','More Information Requested','Approved','Rejected') NOT NULL DEFAULT 'Pending Verification',
  `admin_notes` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `reviewed_by` int(10) unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `approved_transaction_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sub_ref` (`submission_ref`),
  KEY `idx_ops_status` (`status`),
  KEY `idx_ops_parent` (`parent_id`),
  KEY `idx_ops_student` (`student_id`),
  KEY `idx_ops_tx_ref` (`transaction_reference`),
  KEY `fk_ops_user` (`submitted_by_user_id`),
  KEY `fk_ops_obligation` (`student_fee_obligation_id`),
  KEY `fk_ops_approved_tx` (`approved_transaction_id`),
  CONSTRAINT `fk_ops_approved_tx` FOREIGN KEY (`approved_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ops_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`),
  CONSTRAINT `fk_ops_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`),
  CONSTRAINT `fk_ops_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_ops_user` FOREIGN KEY (`submitted_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offline_payment_submissions`
--

LOCK TABLES `offline_payment_submissions` WRITE;
/*!40000 ALTER TABLE `offline_payment_submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `offline_payment_submissions` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parents`
--

LOCK TABLES `parents` WRITE;
/*!40000 ALTER TABLE `parents` DISABLE KEYS */;
INSERT INTO `parents` VALUES (1,3,'Father','Civil Engineer','Davis Consulting Ltd','Plot 45, Kumasi, Atonsu','+256 772 111 222','2026-11-16 12:21:07'),(2,9,'Father','Computer Engineer','Elmwood','kumasi, Ashtown, Goil Station',NULL,'2026-11-19 08:57:11'),(3,10,'Father','Civil Engineer','Elmwood',NULL,'+256 772 111 222','2026-11-20 08:50:30');
/*!40000 ALTER TABLE `parents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_allocations`
--

DROP TABLE IF EXISTS `payment_allocations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_allocations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` int(10) unsigned NOT NULL,
  `student_fee_obligation_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `allocated_amount` decimal(12,2) NOT NULL,
  `status` enum('Active','Reversed','Reallocated') NOT NULL DEFAULT 'Active',
  `allocated_by` int(10) unsigned DEFAULT NULL,
  `allocation_note` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pa_tx` (`payment_transaction_id`),
  KEY `idx_pa_obligation` (`student_fee_obligation_id`),
  KEY `idx_pa_student` (`student_id`),
  CONSTRAINT `fk_pa_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`),
  CONSTRAINT `fk_pa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_pa_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_allocations`
--

LOCK TABLES `payment_allocations` WRITE;
/*!40000 ALTER TABLE `payment_allocations` DISABLE KEYS */;
INSERT INTO `payment_allocations` VALUES (1,1,1,1,1500000.00,'Active',1,'Backfilled from legacy fee_payments record','2026-11-16 15:51:57','2026-12-03 15:01:25'),(12,17,1,1,554.96,'Active',3,'Paystack verified online payment (mobile_money)','2026-12-07 10:19:48','2026-12-07 10:19:48');
/*!40000 ALTER TABLE `payment_allocations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_reconciliations`
--

DROP TABLE IF EXISTS `payment_reconciliations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_reconciliations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `payment_transaction_id` int(10) unsigned DEFAULT NULL,
  `statement_upload_id` int(10) unsigned DEFAULT NULL,
  `external_reference` varchar(120) DEFAULT NULL,
  `external_amount` decimal(12,2) DEFAULT NULL,
  `external_date` date DEFAULT NULL,
  `source_channel` enum('Paystack','Bank Statement','Bank Transfer','Cash Desk') NOT NULL DEFAULT 'Paystack',
  `reconciliation_status` enum('Matched','Unmatched','Pending','Discrepancy') NOT NULL DEFAULT 'Pending',
  `discrepancy_notes` text DEFAULT NULL,
  `reconciled_by` int(10) unsigned DEFAULT NULL,
  `reconciled_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pr_tx` (`payment_transaction_id`),
  KEY `idx_pr_status` (`reconciliation_status`),
  KEY `idx_pr_ext_ref` (`external_reference`),
  KEY `fk_pr_bsu` (`statement_upload_id`),
  CONSTRAINT `fk_pr_bsu` FOREIGN KEY (`statement_upload_id`) REFERENCES `bank_statement_uploads` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pr_tx` FOREIGN KEY (`payment_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_reconciliations`
--

LOCK TABLES `payment_reconciliations` WRITE;
/*!40000 ALTER TABLE `payment_reconciliations` DISABLE KEYS */;
INSERT INTO `payment_reconciliations` VALUES (11,17,NULL,'EIS-PSK-20261207101931-F69792',554.96,'2026-12-07','Paystack','Matched',NULL,NULL,'2026-12-07 10:19:48','2026-12-07 10:19:48','2026-12-07 10:19:48');
/*!40000 ALTER TABLE `payment_reconciliations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_transactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_ref` varchar(80) NOT NULL,
  `receipt_number` varchar(50) DEFAULT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `initiated_by_user_id` int(10) unsigned DEFAULT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `fee_definition_id` int(10) unsigned DEFAULT NULL,
  `student_fee_obligation_id` int(10) unsigned DEFAULT NULL,
  `instalment_id` int(10) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'GHS',
  `refunded_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('Paystack Online Payment','Bank Transfer','Cash','Other Approved Offline Payment') NOT NULL,
  `payment_channel` varchar(60) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `payment_status` enum('Pending','Successful','Failed','Rejected','Refunded','Partially Refunded') NOT NULL DEFAULT 'Pending',
  `verification_status` enum('Pending','Verified','Rejected','Failed','N/A') NOT NULL DEFAULT 'Pending',
  `gateway_provider` varchar(30) DEFAULT NULL,
  `gateway_reference` varchar(120) DEFAULT NULL,
  `gateway_authorization_url` text DEFAULT NULL,
  `gateway_response` longtext DEFAULT NULL,
  `webhook_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verified_by` int(10) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `legacy_fee_payment_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tx_ref` (`transaction_ref`),
  UNIQUE KEY `uniq_tx_receipt` (`receipt_number`),
  KEY `idx_pt_student` (`student_id`,`payment_status`),
  KEY `idx_pt_year_term` (`academic_year_id`,`term_id`),
  KEY `idx_pt_status` (`payment_status`,`verification_status`),
  KEY `idx_pt_date` (`payment_date`),
  KEY `idx_pt_gateway_ref` (`gateway_reference`),
  KEY `fk_pt_parent` (`parent_id`),
  KEY `fk_pt_term` (`term_id`),
  KEY `fk_pt_fee_def` (`fee_definition_id`),
  KEY `fk_pt_obligation` (`student_fee_obligation_id`),
  CONSTRAINT `fk_pt_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pt_obligation` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pt_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pt_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_pt_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`),
  CONSTRAINT `fk_pt_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_transactions`
--

LOCK TABLES `payment_transactions` WRITE;
/*!40000 ALTER TABLE `payment_transactions` DISABLE KEYS */;
INSERT INTO `payment_transactions` VALUES (1,'LEGACY-EIS-REC-2026-0001','EIS-REC-2026-0001',1,1,1,1,1,1,1,NULL,1500000.00,'GHS',0.00,'Bank Transfer','Bank Deposit Slip','2026-11-11','Successful','Verified','manual','SCB-DEP-982341',NULL,NULL,0,1,'2026-11-16 15:51:57','2026-11-16 15:51:57','First installment deposited by father Marcus Davis at Speke Road branch',1,'2026-11-16 15:51:57','2026-12-03 15:01:25'),(16,'EIS-PSK-20261207101833-232D29',NULL,1,1,3,1,1,1,1,NULL,33.00,'GHS',0.00,'Paystack Online Payment','pending','2026-12-07','Pending','Pending','paystack','EIS-PSK-20261207101833-232D29','https://checkout.paystack.com/xakml19jsdvlnpo','{\"status\":true,\"message\":\"Authorization URL created\",\"data\":{\"authorization_url\":\"https:\\/\\/checkout.paystack.com\\/xakml19jsdvlnpo\",\"access_code\":\"xakml19jsdvlnpo\",\"reference\":\"EIS-PSK-20261207101833-232D29\"}}',0,NULL,NULL,NULL,'Paystack checkout initiated for Term 1 2025/2026 Tuition & School Services Fee Notice',NULL,'2026-12-07 10:18:33','2026-12-07 10:18:34'),(17,'EIS-PSK-20261207101931-F69792','EIS-REC-2026-0002',1,1,3,1,1,1,1,NULL,554.96,'GHS',0.00,'Paystack Online Payment','mobile_money','2026-12-07','Successful','Verified','paystack','6837181848','https://checkout.paystack.com/u633bm8t4s6w0d7','{\"id\":6837181848,\"domain\":\"test\",\"status\":\"success\",\"reference\":\"EIS-PSK-20261207101931-F69792\",\"receipt_number\":\"10101\",\"amount\":55496,\"message\":null,\"gateway_response\":\"Approved\",\"paid_at\":\"2026-12-07T10:19:37.000Z\",\"created_at\":\"2026-12-07T10:19:31.000Z\",\"channel\":\"mobile_money\",\"currency\":\"GHS\",\"ip_address\":\"143.105.209.133\",\"metadata\":{\"transaction_id\":\"17\",\"student_id\":\"1\",\"student_code\":\"EIS0001\",\"student_name\":\"Liam Davis\",\"parent_id\":\"1\",\"obligation_id\":\"1\",\"fee_name\":\"Term 1 2025\\/2026 Tuition & School Services Fee Notice\",\"instalment_id\":\"\",\"referrer\":\"http:\\/\\/localhost\\/\"},\"log\":{\"start_time\":1796638776,\"time_spent\":3,\"attempts\":1,\"errors\":0,\"success\":false,\"mobile\":false,\"input\":[],\"history\":[{\"type\":\"action\",\"message\":\"Attempted to pay with mobile money\",\"time\":3}]},\"fees\":1083,\"fees_split\":null,\"authorization\":{\"authorization_code\":\"AUTH_1b5sgejos1\",\"bin\":\"055XXX\",\"last4\":\"X987\",\"exp_month\":\"12\",\"exp_year\":\"9999\",\"channel\":\"mobile_money\",\"card_type\":\"\",\"bank\":\"MTN\",\"country_code\":\"GH\",\"brand\":\"Mtn\",\"reusable\":false,\"signature\":null,\"account_name\":null,\"mobile_money_number\":\"0551234987\",\"receiver_bank_account_number\":null,\"receiver_bank\":null},\"customer\":{\"id\":423396469,\"first_name\":null,\"last_name\":null,\"email\":\"parent@elmwoodschool.ac\",\"customer_code\":\"CUS_8hnbs1x10w915fo\",\"phone\":null,\"metadata\":null,\"risk_action\":\"default\",\"international_format_phone\":null},\"plan\":null,\"split\":[],\"order_id\":null,\"paidAt\":\"2026-12-07T10:19:37.000Z\",\"createdAt\":\"2026-12-07T10:19:31.000Z\",\"requested_amount\":55496,\"pos_transaction_data\":null,\"source\":null,\"fees_breakdown\":null,\"connect\":null,\"transaction_date\":\"2026-12-07T10:19:31.000Z\",\"plan_object\":[],\"subaccount\":[]}',0,NULL,'2026-12-07 10:19:48','2026-12-07 10:19:37','Paystack checkout initiated for Term 1 2025/2026 Tuition & School Services Fee Notice',NULL,'2026-12-07 10:19:31','2026-12-07 10:19:48');
/*!40000 ALTER TABLE `payment_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paystack_webhook_events`
--

DROP TABLE IF EXISTS `paystack_webhook_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `paystack_webhook_events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(80) NOT NULL,
  `reference` varchar(120) DEFAULT NULL,
  `event_hash` char(64) NOT NULL,
  `payload` longtext NOT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `processed` tinyint(1) NOT NULL DEFAULT 0,
  `process_result` varchar(255) DEFAULT NULL,
  `received_at` datetime NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_event_hash` (`event_hash`),
  KEY `idx_pwe_ref` (`reference`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paystack_webhook_events`
--

LOCK TABLES `paystack_webhook_events` WRITE;
/*!40000 ALTER TABLE `paystack_webhook_events` DISABLE KEYS */;
INSERT INTO `paystack_webhook_events` VALUES (2,'charge.success','FAKE','f8cbb65096d023ca59ea303dea1b3e9fdf1c44eed60521e79cfb76b28c429839','{\"event\":\"charge.success\",\"data\":{\"reference\":\"FAKE\"}}',0,0,'Rejected: Invalid signature','2026-12-03 15:17:39',NULL);
/*!40000 ALTER TABLE `paystack_webhook_events` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_qr_authorisations`
--

LOCK TABLES `pickup_qr_authorisations` WRITE;
/*!40000 ALTER TABLE `pickup_qr_authorisations` DISABLE KEYS */;
INSERT INTO `pickup_qr_authorisations` VALUES (1,1,1,'862856cae40dee3bd17ae86d0f919520ba575cd80564c5df3b6cbb706a9a39b5','99FF2E',NULL,'2026-11-16 18:10:37','2026-11-17 04:10:37',0,NULL,NULL,0,NULL,NULL,'2026-11-16 17:10:37'),(2,2,1,'135fde5984a059f72d77a213746558e2f0193687d66242080a57438e5c4b408e','855AD2',NULL,'2026-11-17 08:57:03','2026-11-17 18:57:03',0,NULL,NULL,1,NULL,'2026-11-17 08:03:45','2026-11-17 07:57:03'),(3,3,2,'39ce55dbeced0e97f9edb8be918c1e3247f1d0584ae83f1f0a4433861ad29aee','YEST01',NULL,'2026-11-16 14:00:00','2026-11-16 18:00:00',1,'2026-11-16 16:14:22',4,0,NULL,NULL,'2026-11-16 14:00:00'),(10,10,2,'df92070868d0e77516f398e21a73091b59de2bf65e5b91447893edd5dc3ad442','81FA70',NULL,'2026-11-17 16:52:28','2026-11-18 00:52:28',0,NULL,NULL,0,NULL,NULL,'2026-11-17 16:52:28'),(11,11,5,'b6e49fdb5c29fad5139763fd0d95c1df929910618a8a7421ee081d9d74d53733','16629E',NULL,'2026-11-19 09:37:29','2026-11-19 17:37:29',0,NULL,NULL,0,NULL,NULL,'2026-11-19 09:37:29'),(12,12,6,'7564c0054d561ccd74d5288386cb51965efa3fb402e8f0050522d3d91842a840','FD7EB4',NULL,'2026-11-20 09:09:21','2026-11-20 17:09:21',0,NULL,NULL,0,NULL,NULL,'2026-11-20 09:09:21'),(14,16,6,'1a7b71ec7aa53ca9aebc9da25bacc9a1b3c0406f93172d0c72bab41477d0324c','53AABA','345810','2026-11-23 10:20:05','2026-11-23 18:20:05',1,'2026-11-23 10:26:37',1,0,NULL,NULL,'2026-11-23 10:20:05'),(15,22,6,'29d9c1b97413b4904fd57bb389ec8b5ed8f11f072630cef1957ce9b3fd870354','C834F9','189470','2026-11-23 16:29:42','2026-11-24 00:29:42',1,'2026-11-23 16:34:16',7,0,NULL,NULL,'2026-11-23 16:29:42'),(16,25,2,'0d6bd68aff3c032f8040353cf76353bad2db5a5564d73aaf6b1465575621aa0b','0AAFE5','163408','2026-11-23 17:01:13','2026-11-24 01:01:13',1,'2026-11-23 17:03:06',7,0,NULL,NULL,'2026-11-23 17:01:13'),(17,26,1,'51f1e6e5ee4f978a2804191e482ff6eddbe87843fc5e86eaabcacfcc80963f02','951F2D','617613','2026-11-23 19:46:02','2026-11-24 03:46:02',0,NULL,NULL,1,NULL,'2026-11-23 19:47:22','2026-11-23 19:46:02'),(18,27,6,'d5c34784902e223e52846af332a32dfc4f815c29233da4c121a2287b710c9e09','1D5376','779889','2026-11-23 20:25:01','2026-11-24 04:25:01',0,NULL,NULL,0,NULL,NULL,'2026-11-23 20:25:01'),(19,21,1,'4b7f4c546a76a83b1da05599cda414f3ec730176eecdb681f342be8043f39359','CEE18B','842728','2026-11-26 08:36:51','2026-11-26 16:36:51',0,NULL,NULL,0,NULL,NULL,'2026-11-26 08:36:51'),(20,29,6,'ed7200ed8112d1262ee369d64cdbd4e4c79855fc0ecb5f2d60be115146d41864','5B4D0F','453772','2026-11-30 15:30:42','2026-11-30 23:30:42',1,'2026-11-30 15:32:17',8,0,NULL,NULL,'2026-11-30 15:30:42'),(21,31,2,'0f00285a873158210a962ee5b56bdfb4bcf20589abab8e5fdc71a01d4f0bcae9','0B4C0D','523133','2026-11-30 15:33:45','2026-11-30 23:33:45',1,'2026-11-30 15:34:59',8,0,NULL,NULL,'2026-11-30 15:33:45');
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
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_requests`
--

LOCK TABLES `pickup_requests` WRITE;
/*!40000 ALTER TABLE `pickup_requests` DISABLE KEYS */;
INSERT INTO `pickup_requests` VALUES (1,'EIS-REQ-2026-436098',1,1,2,'2026-11-16','Parent Approaching Campus','Leaving early for doctor checkup at 3:30 PM with driver James',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-16 17:10:37','2026-11-16 17:10:37'),(2,'EIS-REQ-2026-A7552A',1,1,2,'2026-11-17','Parent on Campus','Leaving early for doctor checkup at 3:30 PM with driver James',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-17 07:57:03','2026-11-17 08:13:39'),(3,'EIS-REQ-2026-YEST01',2,1,NULL,'2026-11-16','Student Handover Completed','Standard afternoon dismissal',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-16 15:30:00','2026-11-16 16:15:00'),(10,'EIS-REQ-2026-E35CBB',2,1,NULL,'2026-11-17','Parent on the Way','comimg',NULL,'Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','Marcus Davis',NULL,'2026-11-17 16:52:28','2026-11-17 16:52:28',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-17 16:52:28','2026-11-17 16:52:28'),(11,'EIS-REQ-2026-BFA5B3',5,2,NULL,'2026-11-19','Parent on Campus',NULL,NULL,'Emmanuel koloman',8,'Year 3 (Oak)',2,'Primary Department','kolo Man',22.85,'2026-11-19 09:37:29','2026-11-19 09:37:29',NULL,'2026-11-20 08:25:30',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-19 09:37:29','2026-11-20 10:28:53'),(12,'EIS-REQ-2026-485FFC',6,3,NULL,'2026-11-20','Parent on Campus',NULL,NULL,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',23.34,'2026-11-20 09:09:21','2026-11-20 09:09:21',NULL,'2026-11-20 09:09:23',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-20 09:09:21','2026-11-20 09:26:57'),(15,'EIS-REQ-2026-C312EF',1,1,NULL,'2026-11-23','Student Handover Completed',NULL,NULL,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',NULL,'2026-11-23 10:03:33','2026-11-23 10:03:33',NULL,'2026-11-23 10:05:15',NULL,NULL,NULL,'2026-11-23 10:17:04','2026-11-23 10:17:04',NULL,NULL,NULL,1,'2026-11-23 10:03:33','2026-11-23 10:17:04'),(16,'EIS-REQ-2026-8EBFB7',6,3,5,'2026-11-23','Student Handover Completed','emma','345810','kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',22.47,'2026-11-23 10:20:05',NULL,NULL,'2026-11-23 10:20:55','2026-11-23 10:25:47','2026-11-23 10:25:47',NULL,'2026-11-23 10:26:37','2026-11-23 10:26:37',NULL,NULL,NULL,1,'2026-11-23 10:20:05','2026-11-23 10:26:37'),(17,'EIS-REQ-2026-77C53A',6,3,NULL,'2026-11-23','Pickup Cancelled','comimg',NULL,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',NULL,'2026-11-23 12:05:45','2026-11-23 12:05:45',NULL,'2026-11-23 12:08:19',NULL,NULL,NULL,NULL,NULL,'2026-11-23 12:08:41','Cancelled by parent',NULL,NULL,'2026-11-23 12:05:45','2026-11-23 12:08:41'),(18,'EIS-REQ-2026-4A458F',6,3,NULL,'2026-11-23','Student Handover Completed','comimg',NULL,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',NULL,'2026-11-23 12:10:49','2026-11-23 12:10:49',NULL,'2026-11-23 12:12:07',NULL,NULL,NULL,'2026-11-23 12:13:49','2026-11-23 12:13:49',NULL,NULL,NULL,7,'2026-11-23 12:10:49','2026-11-23 12:13:49'),(19,'EIS-REQ-2026-3CA153',1,1,NULL,'2026-11-23','Pickup Cancelled',NULL,NULL,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',NULL,'2026-11-23 12:27:03','2026-11-23 12:27:03',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-23 12:27:24','Cancelled by parent',NULL,NULL,'2026-11-23 12:27:03','2026-11-23 12:27:24'),(20,'EIS-REQ-2026-721DA6',1,1,NULL,'2026-11-23','Pickup Cancelled',NULL,NULL,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',NULL,'2026-11-23 12:29:04','2026-11-23 12:29:04',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-23 12:29:10','Cancelled by parent',NULL,NULL,'2026-11-23 12:29:04','2026-11-23 12:29:10'),(21,'EIS-REQ-2026-157DD0',1,1,NULL,'2026-11-23','Pickup Cancelled','comimg','842728','Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',23.47,'2026-11-23 14:41:28','2026-11-23 14:41:28',NULL,'2026-11-23 14:41:28',NULL,NULL,NULL,NULL,NULL,'2026-11-23 16:47:53','Cancelled by parent',NULL,NULL,'2026-11-23 14:41:28','2026-11-26 08:36:51'),(22,'EIS-REQ-2026-A13481',6,3,5,'2026-11-23','Student Handover Completed','comimg','189470','kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',22.88,'2026-11-23 16:29:42',NULL,NULL,'2026-11-23 16:30:25','2026-11-23 16:32:00','2026-11-23 16:32:00',NULL,'2026-11-23 16:34:16','2026-11-23 16:34:16',NULL,NULL,NULL,7,'2026-11-23 16:29:42','2026-11-23 16:34:16'),(23,'EIS-REQ-2026-5BE654',1,1,NULL,'2026-11-23','Pickup Cancelled','comimg',NULL,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',24.48,'2026-11-23 16:55:41','2026-11-23 16:55:41',NULL,'2026-11-23 16:55:41',NULL,NULL,NULL,NULL,NULL,'2026-11-23 17:00:01','Cancelled by parent',NULL,NULL,'2026-11-23 16:55:41','2026-11-23 17:00:01'),(24,'EIS-REQ-2026-F5D837',2,1,NULL,'2026-11-23','Student Handover Completed',NULL,NULL,'Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','Marcus Davis',NULL,'2026-11-23 16:57:16','2026-11-23 16:57:16',NULL,'2026-11-23 16:57:36',NULL,NULL,NULL,'2026-11-23 16:58:53','2026-11-23 16:58:53',NULL,NULL,NULL,7,'2026-11-23 16:57:16','2026-11-23 16:58:53'),(25,'EIS-REQ-2026-3742E3',2,1,4,'2026-11-23','Student Handover Completed','comimg','163408','Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','Marcus Davis',24.48,'2026-11-23 17:01:13',NULL,NULL,'2026-11-23 17:02:29','2026-11-23 17:02:59','2026-11-23 17:02:59',NULL,'2026-11-23 17:03:06','2026-11-23 17:03:06',NULL,NULL,NULL,7,'2026-11-23 17:01:13','2026-11-23 17:03:06'),(26,'EIS-REQ-2026-6FED63',1,1,2,'2026-11-23','Pickup Cancelled','comimg','617613','Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',6188.53,'2026-11-23 19:46:02','2026-11-23 19:46:20',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-23 19:47:22','Cancelled by parent',NULL,NULL,'2026-11-23 19:46:02','2026-11-23 19:47:22'),(27,'EIS-REQ-2026-7074BA',6,3,5,'2026-11-23','Parent on the Way','hh','779889','kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',6201.22,'2026-11-23 20:25:01','2026-11-23 20:25:10',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-23 20:25:01','2026-11-23 20:27:38'),(28,'EIS-REQ-2026-EE231B',6,3,NULL,'2026-11-30','Student Handover Completed',NULL,NULL,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',22.09,'2026-11-30 15:28:38','2026-11-30 15:28:38',NULL,'2026-11-30 15:28:38',NULL,NULL,NULL,'2026-11-30 15:29:38','2026-11-30 15:29:38',NULL,NULL,NULL,8,'2026-11-30 15:28:38','2026-11-30 15:29:38'),(29,'EIS-REQ-2026-AA0C15',6,3,5,'2026-11-30','Student Handover Completed',NULL,'453772','kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','kofi asamoah',21.99,'2026-11-30 15:30:42',NULL,NULL,'2026-11-30 15:31:11','2026-11-30 15:31:43','2026-11-30 15:31:43',NULL,'2026-11-30 15:32:17','2026-11-30 15:32:17',NULL,NULL,NULL,8,'2026-11-30 15:30:42','2026-11-30 15:32:17'),(30,'EIS-REQ-2026-DF961D',1,1,NULL,'2026-11-30','Student Handover Completed',NULL,NULL,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','Marcus Davis',24.00,'2026-11-30 15:33:34','2026-11-30 15:33:34',NULL,'2026-11-30 15:33:34',NULL,NULL,NULL,'2026-11-30 15:35:26','2026-11-30 15:35:26',NULL,NULL,NULL,8,'2026-11-30 15:33:34','2026-11-30 15:35:26'),(31,'EIS-REQ-2026-4A6D73',2,1,4,'2026-11-30','Student Handover Completed',NULL,'523133','Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','Marcus Davis',24.93,'2026-11-30 15:33:45',NULL,NULL,'2026-11-30 15:33:55','2026-11-30 15:34:45','2026-11-30 15:34:45',NULL,'2026-11-30 15:34:59','2026-11-30 15:34:59',NULL,NULL,NULL,8,'2026-11-30 15:33:45','2026-11-30 15:34:59');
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
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_status_events`
--

LOCK TABLES `pickup_status_events` WRITE;
/*!40000 ALTER TABLE `pickup_status_events` DISABLE KEYS */;
INSERT INTO `pickup_status_events` VALUES (26,10,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-17 16:52:28'),(27,11,'Parent on the Way','Pickup request initiated: Parent on the Way',9,NULL,'2026-11-19 09:37:29'),(28,11,'Parent on Campus',NULL,NULL,NULL,'2026-11-20 08:25:31'),(29,12,'Parent on the Way','Pickup request initiated: Parent on the Way',10,NULL,'2026-11-20 09:09:21'),(30,12,'Parent on Campus',NULL,NULL,NULL,'2026-11-20 09:09:23'),(36,15,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 10:03:33'),(37,15,'Parent on Campus','Parent arrived at campus gate',3,NULL,'2026-11-23 10:05:15'),(38,15,'Student Handover Completed','Student safely verified and handed over at gate',1,NULL,'2026-11-23 10:17:04'),(39,16,'Pickup Requested','Pickup request initiated: Pickup Requested',10,NULL,'2026-11-23 10:20:05'),(40,16,'Parent on Campus',NULL,NULL,NULL,'2026-11-23 10:20:55'),(41,16,'QR Verified','QR token / password scanned and validated',NULL,NULL,'2026-11-23 10:25:47'),(42,16,'Student Handover Completed','Student safely verified and handed over at gate',1,NULL,'2026-11-23 10:26:37'),(43,17,'Parent on the Way','Pickup request initiated: Parent on the Way',10,NULL,'2026-11-23 12:05:45'),(44,17,'Parent on Campus','Parent arrived at campus gate',10,NULL,'2026-11-23 12:08:19'),(45,17,'Pickup Cancelled','Cancelled by parent',10,NULL,'2026-11-23 12:08:41'),(46,18,'Parent on the Way','Pickup request initiated: Parent on the Way',10,NULL,'2026-11-23 12:10:49'),(47,18,'Parent on Campus','Parent arrived at campus gate',10,NULL,'2026-11-23 12:12:07'),(48,18,'Student Handover Completed','Student safely verified and handed over at gate',7,NULL,'2026-11-23 12:13:49'),(49,19,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 12:27:03'),(50,19,'Pickup Cancelled','Cancelled by parent',3,NULL,'2026-11-23 12:27:24'),(51,20,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 12:29:04'),(52,20,'Pickup Cancelled','Cancelled by parent',3,NULL,'2026-11-23 12:29:10'),(53,21,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 14:41:28'),(54,21,'Parent on Campus',NULL,NULL,NULL,'2026-11-23 14:41:28'),(55,22,'Pickup Requested','Pickup request initiated: Pickup Requested',10,NULL,'2026-11-23 16:29:42'),(56,22,'Parent on Campus',NULL,NULL,NULL,'2026-11-23 16:30:25'),(57,22,'QR Verified','QR token / password scanned and validated',NULL,NULL,'2026-11-23 16:32:00'),(58,22,'Student Handover Completed','Student safely verified and handed over at gate',7,NULL,'2026-11-23 16:34:16'),(59,21,'Pickup Cancelled','Cancelled by parent',3,NULL,'2026-11-23 16:47:53'),(60,23,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 16:55:41'),(61,23,'Parent on Campus',NULL,NULL,NULL,'2026-11-23 16:55:41'),(62,24,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-23 16:57:16'),(63,24,'Parent on Campus','Parent arrived at campus gate',3,NULL,'2026-11-23 16:57:36'),(64,24,'Student Handover Completed','Student safely verified and handed over at gate',7,NULL,'2026-11-23 16:58:53'),(65,23,'Pickup Cancelled','Cancelled by parent',3,NULL,'2026-11-23 17:00:01'),(66,25,'Pickup Requested','Pickup request initiated: Pickup Requested',3,NULL,'2026-11-23 17:01:13'),(67,25,'Parent on Campus',NULL,NULL,NULL,'2026-11-23 17:02:29'),(68,25,'QR Verified','QR token / password scanned and validated',NULL,NULL,'2026-11-23 17:02:59'),(69,25,'Student Handover Completed','Student safely verified and handed over at gate',7,NULL,'2026-11-23 17:03:06'),(70,26,'Pickup Requested','Pickup request initiated: Pickup Requested',3,NULL,'2026-11-23 19:46:02'),(71,26,'Parent on the Way',NULL,NULL,NULL,'2026-11-23 19:46:20'),(72,26,'Pickup Cancelled','Cancelled by parent',3,NULL,'2026-11-23 19:47:22'),(73,27,'Pickup Requested','Pickup request initiated: Pickup Requested',10,NULL,'2026-11-23 20:25:01'),(74,27,'Parent on the Way',NULL,NULL,NULL,'2026-11-23 20:25:10'),(75,28,'Parent on the Way','Pickup request initiated: Parent on the Way',10,NULL,'2026-11-30 15:28:38'),(76,28,'Parent on Campus',NULL,NULL,NULL,'2026-11-30 15:28:38'),(77,28,'Student Handover Completed','Student safely verified and handed over at gate',8,NULL,'2026-11-30 15:29:38'),(78,29,'Pickup Requested','Pickup request initiated: Pickup Requested',10,NULL,'2026-11-30 15:30:42'),(79,29,'Parent on Campus',NULL,NULL,NULL,'2026-11-30 15:31:11'),(80,29,'QR Verified','QR token / password scanned and validated',NULL,NULL,'2026-11-30 15:31:43'),(81,29,'Student Handover Completed','Student safely verified and handed over at gate',8,NULL,'2026-11-30 15:32:17'),(82,30,'Parent on the Way','Pickup request initiated: Parent on the Way',3,NULL,'2026-11-30 15:33:34'),(83,30,'Parent on Campus',NULL,NULL,NULL,'2026-11-30 15:33:34'),(84,31,'Pickup Requested','Pickup request initiated: Pickup Requested',3,NULL,'2026-11-30 15:33:45'),(85,31,'Parent on Campus',NULL,NULL,NULL,'2026-11-30 15:33:55'),(86,31,'QR Verified','QR token / password scanned and validated',NULL,NULL,'2026-11-30 15:34:45'),(87,31,'Student Handover Completed','Student safely verified and handed over at gate',8,NULL,'2026-11-30 15:34:59'),(88,30,'Student Handover Completed','Student safely verified and handed over at gate',8,NULL,'2026-11-30 15:35:26');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pickup_verifications`
--

LOCK TABLES `pickup_verifications` WRITE;
/*!40000 ALTER TABLE `pickup_verifications` DISABLE KEYS */;
INSERT INTO `pickup_verifications` VALUES (1,3,3,4,'Valid','2026-11-16 16:14:22','Gate 1 Android Scanner Terminal','Parent presented National ID, Sophia safely handed over'),(6,14,16,1,'Valid','2026-11-23 10:26:37','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Student safely verified and handed over at security gate'),(7,15,22,7,'Valid','2026-11-23 16:34:16','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Student safely verified and handed over at security gate'),(8,16,25,7,'Valid','2026-11-23 17:03:06','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Student safely verified and handed over at security gate'),(9,20,29,8,'Valid','2026-11-30 15:32:17','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Student safely verified and handed over at security gate'),(10,21,31,8,'Valid','2026-11-30 15:34:59','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','Student safely verified and handed over at security gate');
/*!40000 ALTER TABLE `pickup_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_card_settings`
--

DROP TABLE IF EXISTS `report_card_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `report_card_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `school_name` varchar(150) NOT NULL DEFAULT 'Elmwood International School',
  `school_motto` varchar(255) NOT NULL DEFAULT 'Nurturing Inquiring Minds, Inspiring Global Citizens',
  `school_address` varchar(255) NOT NULL DEFAULT 'Accra, Ghana',
  `school_phone` varchar(80) NOT NULL DEFAULT '+233 30 000 0000',
  `school_email` varchar(120) NOT NULL DEFAULT 'academics@elmwoodschool.ac',
  `logo_path` varchar(255) DEFAULT '/images/logo_polished.png',
  `report_title` varchar(150) NOT NULL DEFAULT 'OFFICIAL TERM ACADEMIC REPORT CARD',
  `footer_note` text DEFAULT NULL,
  `show_student_photo` tinyint(1) NOT NULL DEFAULT 1,
  `show_dob` tinyint(1) NOT NULL DEFAULT 1,
  `show_class_position` tinyint(1) NOT NULL DEFAULT 0,
  `rank_incomplete_students` tinyint(1) NOT NULL DEFAULT 0,
  `show_attendance` tinyint(1) NOT NULL DEFAULT 1,
  `show_conduct_attitude` tinyint(1) NOT NULL DEFAULT 1,
  `show_strengths_improvements` tinyint(1) NOT NULL DEFAULT 1,
  `show_participation` tinyint(1) NOT NULL DEFAULT 1,
  `show_recommendations` tinyint(1) NOT NULL DEFAULT 1,
  `show_teacher_comments` tinyint(1) NOT NULL DEFAULT 1,
  `show_headteacher_comments` tinyint(1) NOT NULL DEFAULT 1,
  `show_promotion_status` tinyint(1) NOT NULL DEFAULT 1,
  `teacher_signature_label` varchar(100) NOT NULL DEFAULT 'Class / Lead Teacher Signature',
  `headteacher_signature_label` varchar(100) NOT NULL DEFAULT 'Headteacher / Principal Signature',
  `headteacher_name` varchar(120) DEFAULT 'Dr. Eleanor Vance',
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_card_settings`
--

LOCK TABLES `report_card_settings` WRITE;
/*!40000 ALTER TABLE `report_card_settings` DISABLE KEYS */;
INSERT INTO `report_card_settings` VALUES (1,'Elmwood International School','Nurturing Inquiring Minds, Inspiring Global Citizens','Accra, Ghana','+233 30 000 0000','academics@elmwoodschool.ac','/images/logo_polished.png','OFFICIAL TERM ACADEMIC REPORT CARD','This report card is an official academic record of Elmwood International School. Any alteration invalidates this document.',1,1,0,0,1,1,1,1,1,1,1,1,'Class / Lead Teacher Signature','Headteacher / Principal Signature','Dr. Eleanor Vance',1,'2026-12-07 12:11:07');
/*!40000 ALTER TABLE `report_card_settings` ENABLE KEYS */;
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
  `component_scores_json` longtext DEFAULT NULL,
  `total_marks` decimal(5,2) NOT NULL,
  `grade` varchar(10) NOT NULL,
  `teacher_remarks` varchar(255) DEFAULT NULL,
  `subject_position` int(11) DEFAULT NULL,
  `structure_snapshot` longtext DEFAULT NULL,
  `is_compulsory` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_rc_subject` (`report_card_id`,`subject_id`),
  KEY `report_card_id` (`report_card_id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `report_card_subjects_ibfk_1` FOREIGN KEY (`report_card_id`) REFERENCES `report_cards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `report_card_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_card_subjects`
--

LOCK TABLES `report_card_subjects` WRITE;
/*!40000 ALTER TABLE `report_card_subjects` DISABLE KEYS */;
INSERT INTO `report_card_subjects` VALUES (1,1,1,94.00,91.00,NULL,92.20,'A*','Outstanding vocabulary, creative expression, and reading speed.',NULL,NULL,1),(2,1,2,88.00,85.00,NULL,86.20,'A','Very solid grasp of mental arithmetic and geometric patterns.',NULL,NULL,1),(11,3,1,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(12,3,2,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(13,3,3,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(14,3,4,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(15,3,5,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(16,3,6,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(17,3,7,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(18,3,8,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(19,4,1,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(20,4,2,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(21,4,3,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(22,4,4,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(23,4,5,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(24,4,6,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(25,4,7,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1),(26,4,8,75.00,80.00,NULL,78.00,'B','Very Good Competence',NULL,NULL,1);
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
  `total_score` decimal(8,2) DEFAULT NULL,
  `average_score` decimal(6,2) DEFAULT NULL,
  `subjects_count` int(11) NOT NULL DEFAULT 0,
  `overall_grade` varchar(10) DEFAULT NULL,
  `overall_remark` varchar(120) DEFAULT NULL,
  `class_position` int(11) DEFAULT NULL,
  `class_total_students` int(11) DEFAULT NULL,
  `conduct` varchar(150) DEFAULT NULL,
  `attitude` varchar(150) DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `areas_requiring_improvement` text DEFAULT NULL,
  `participation` text DEFAULT NULL,
  `attendance_observations` text DEFAULT NULL,
  `recommendations` text DEFAULT NULL,
  `promotion_status` varchar(100) DEFAULT NULL,
  `teacher_comments` text DEFAULT NULL,
  `head_teacher_comments` text DEFAULT NULL,
  `principal_comments` text DEFAULT NULL,
  `status` enum('DRAFT','APPROVED','LOCKED','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `locked_by` int(10) unsigned DEFAULT NULL,
  `locked_at` datetime DEFAULT NULL,
  `published_by` int(10) unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `issued_date` date DEFAULT NULL,
  `approved_by` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `generated_pdf_path` varchar(255) DEFAULT NULL,
  `template_snapshot` longtext DEFAULT NULL,
  `grading_scale_snapshot` longtext DEFAULT NULL,
  `assessment_structure_snapshot` longtext DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_cards`
--

LOCK TABLES `report_cards` WRITE;
/*!40000 ALTER TABLE `report_cards` DISABLE KEYS */;
INSERT INTO `report_cards` VALUES (1,1,6,1,1,65,63,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Liam has made exceptional progress in Key Stage 1 this term. He demonstrates remarkable curiosity in reading and works harmoniously with peers. Keep up this wonderful enthusiasm!','A commendable term of academic achievement and exemplary character growth. An outstanding student of Elmwood International School.',NULL,'PUBLISHED',1,1,0,NULL,NULL,NULL,NULL,NULL,1,'2026-11-16 12:21:07',NULL,NULL,NULL,NULL,'2026-11-16 12:21:07','2026-12-07 11:40:41'),(3,3,6,1,1,3,2,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'DRAFT',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-30 09:12:25','2026-11-30 09:12:25'),(4,6,6,1,1,3,3,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'DRAFT',0,0,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-11-30 09:13:45','2026-11-30 09:13:45');
/*!40000 ALTER TABLE `report_cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `result_approvals`
--

DROP TABLE IF EXISTS `result_approvals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `result_approvals` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` int(10) unsigned NOT NULL,
  `from_status` varchar(40) DEFAULT NULL,
  `to_status` varchar(40) NOT NULL,
  `action` varchar(60) NOT NULL,
  `actor_user_id` int(10) unsigned NOT NULL,
  `actor_role` varchar(50) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ra_sub` (`submission_id`),
  CONSTRAINT `fk_ra_sub` FOREIGN KEY (`submission_id`) REFERENCES `result_submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `result_approvals`
--

LOCK TABLES `result_approvals` WRITE;
/*!40000 ALTER TABLE `result_approvals` DISABLE KEYS */;
/*!40000 ALTER TABLE `result_approvals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `result_correction_requests`
--

DROP TABLE IF EXISTS `result_correction_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `result_correction_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `request_code` varchar(40) NOT NULL,
  `subject_result_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `component_id` int(10) unsigned DEFAULT NULL,
  `component_name` varchar(80) DEFAULT NULL,
  `original_raw_score` decimal(6,2) DEFAULT NULL,
  `requested_raw_score` decimal(6,2) NOT NULL,
  `original_total_score` decimal(6,2) DEFAULT NULL,
  `requested_total_score` decimal(6,2) DEFAULT NULL,
  `reason` text NOT NULL,
  `requested_by_user_id` int(10) unsigned NOT NULL,
  `status` enum('PENDING_LEAD','PENDING_ADMIN','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING_LEAD',
  `lead_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `lead_reviewed_at` datetime DEFAULT NULL,
  `lead_notes` text DEFAULT NULL,
  `admin_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `admin_reviewed_at` datetime DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_rcr_code` (`request_code`),
  KEY `idx_rcr_status` (`status`),
  KEY `fk_rcr_res` (`subject_result_id`),
  KEY `fk_rcr_stud` (`student_id`),
  CONSTRAINT `fk_rcr_res` FOREIGN KEY (`subject_result_id`) REFERENCES `student_subject_results` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rcr_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `result_correction_requests`
--

LOCK TABLES `result_correction_requests` WRITE;
/*!40000 ALTER TABLE `result_correction_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `result_correction_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `result_entry_permissions`
--

DROP TABLE IF EXISTS `result_entry_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `result_entry_permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `assistant_teacher_id` int(10) unsigned NOT NULL,
  `granted_by_teacher_id` int(10) unsigned DEFAULT NULL,
  `granted_by_user_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `can_enter_draft` tinyint(1) NOT NULL DEFAULT 1,
  `can_submit` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('Active','Revoked','Expired') NOT NULL DEFAULT 'Active',
  `notes` varchar(255) DEFAULT NULL,
  `granted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `revoked_at` datetime DEFAULT NULL,
  `revoked_by_user_id` int(10) unsigned DEFAULT NULL,
  `revoke_reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rep_lookup` (`assistant_teacher_id`,`class_id`,`subject_id`,`academic_year_id`,`term_id`,`status`),
  KEY `fk_rep_class` (`class_id`),
  KEY `fk_rep_subject` (`subject_id`),
  KEY `fk_rep_year` (`academic_year_id`),
  KEY `fk_rep_term` (`term_id`),
  CONSTRAINT `fk_rep_assistant` FOREIGN KEY (`assistant_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rep_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `result_entry_permissions`
--

LOCK TABLES `result_entry_permissions` WRITE;
/*!40000 ALTER TABLE `result_entry_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `result_entry_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `result_submissions`
--

DROP TABLE IF EXISTS `result_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `result_submissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_code` varchar(40) NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `structure_id` int(10) unsigned DEFAULT NULL,
  `grading_scale_set_id` int(10) unsigned DEFAULT NULL,
  `workflow_status` enum('DRAFT','SUBMITTED','LEAD_TEACHER_REVIEW','ADMIN_REVIEW','APPROVED','PUBLISHED','RETURNED','REJECTED') NOT NULL DEFAULT 'DRAFT',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `submitted_by_user_id` int(10) unsigned DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `lead_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `lead_reviewed_at` datetime DEFAULT NULL,
  `lead_comment` text DEFAULT NULL,
  `admin_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `admin_reviewed_at` datetime DEFAULT NULL,
  `admin_comment` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `approved_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `locked_by_user_id` int(10) unsigned DEFAULT NULL,
  `locked_at` datetime DEFAULT NULL,
  `published_by_user_id` int(10) unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `structure_snapshot` longtext DEFAULT NULL,
  `grading_snapshot` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_submission_code` (`submission_code`),
  UNIQUE KEY `uniq_sub_class_subj_yr_term` (`class_id`,`subject_id`,`academic_year_id`,`term_id`),
  KEY `idx_rs_status` (`workflow_status`,`academic_year_id`,`term_id`),
  KEY `fk_rs_subject` (`subject_id`),
  KEY `fk_rs_year` (`academic_year_id`),
  KEY `fk_rs_term` (`term_id`),
  CONSTRAINT `fk_rs_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rs_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `result_submissions`
--

LOCK TABLES `result_submissions` WRITE;
/*!40000 ALTER TABLE `result_submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `result_submissions` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','Super Administrator / School Administrator','Full system configuration, security, student, academic and financial control',1,'2026-11-16 09:10:32'),(2,'head_teacher','Head Teacher','Monitors academic quality, reviews attendance and approves report cards',1,'2026-11-16 09:10:32'),(3,'class_teacher','Class Teacher','Manages assigned class attendance, comments, and daily class activities',1,'2026-11-16 09:10:32'),(4,'subject_teacher','Subject Teacher','Records subject assessments, exams, and uploads learning materials',1,'2026-11-16 09:10:32'),(5,'receptionist','Receptionist','Front-desk operations, parent arrivals, pickup requests, and QR scanning',1,'2026-11-16 09:10:32'),(6,'security','Security Officer','QR code verification, authorised pickup validation, and arrival notifications',1,'2026-11-16 09:10:32'),(7,'support_staff','Support Staff','Assigned administrative support functions',1,'2026-11-16 09:10:32'),(8,'parent','Parent / Guardian','Parent portal access, linked children, fee view, QR pickups, location sharing',1,'2026-11-16 09:10:32'),(9,'student','Student','Student learning portal, assignments, and academic performance',1,'2026-11-16 09:10:32'),(10,'principal','Principal','Full oversight of academic records, student academic work, report card approval, and pickup/drop-off across all classes',1,'2026-11-25 14:35:43'),(11,'primary_coordinator','Primary Coordinator','Oversight of academic records, assessments, report cards, and pickup/drop-off for Primary (Year 1 to Year 6)',1,'2026-11-25 14:35:43'),(12,'eyfs_head','Head of Early Years Foundation (EYFS)','Oversight of academic records, assessments, report cards, and pickup/drop-off for EYFS (Little Tots to Reception)',1,'2026-11-25 14:35:43'),(13,'lead_teacher','Lead Teacher','Manages assigned class academic works, attendance, exams, report card loading, and pickup/drop-off',1,'2026-11-25 14:35:43'),(14,'teaching_assistant','Teaching / Learning Support Assistant','Supports assigned class daily attendance and student pickup/drop-off operations',1,'2026-11-25 14:35:43');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_activities`
--

LOCK TABLES `school_activities` WRITE;
/*!40000 ALTER TABLE `school_activities` DISABLE KEYS */;
INSERT INTO `school_activities` VALUES (1,'Early Years Sensory Discovery Day','early-years-sensory-discovery-day','Arts & Culture','Our Sprouts and Saplings exploring vibrant texture art, nature puzzles, and water play.','assets/images/gallery/eyfs-play.jpg','2026-10-15',1,0,1,'2026-11-16 09:10:32'),(2,'Young Inventors Science Fair','young-inventors-science-fair','STEM & Robotics','Key Stage 2 pupils demonstrating eco-friendly solar models and hydraulic cranes.','assets/images/gallery/science-fair.jpg','2026-10-28',1,0,1,'2026-11-16 09:10:32'),(4,'Sports Day','sports-day','Sports','Is was good','assets/uploads/gallery/act_1796139623_a44231.png','2026-11-30',1,0,1,'2026-12-01 15:40:23');
/*!40000 ALTER TABLE `school_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_activity_media`
--

DROP TABLE IF EXISTS `school_activity_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_activity_media` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int(10) unsigned NOT NULL,
  `uploaded_by_user_id` int(10) unsigned NOT NULL,
  `uploaded_by_teacher_id` int(10) unsigned DEFAULT NULL,
  `media_type` enum('image','video') NOT NULL,
  `storage_path` varchar(255) NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `original_filename` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size_bytes` bigint(20) unsigned NOT NULL DEFAULT 0,
  `duration_seconds` int(10) unsigned DEFAULT NULL,
  `width` int(10) unsigned DEFAULT NULL,
  `height` int(10) unsigned DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `processing_status` enum('ready','processing','fallback','removed') NOT NULL DEFAULT 'ready',
  `status` enum('active','archived','removed') NOT NULL DEFAULT 'active',
  `removal_reason` varchar(255) DEFAULT NULL,
  `removed_by_user_id` int(10) unsigned DEFAULT NULL,
  `removed_at` datetime DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sam_post` (`post_id`,`status`,`sort_order`),
  KEY `idx_sam_type` (`media_type`,`status`),
  CONSTRAINT `fk_sam_post` FOREIGN KEY (`post_id`) REFERENCES `school_activity_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_activity_media`
--

LOCK TABLES `school_activity_media` WRITE;
/*!40000 ALTER TABLE `school_activity_media` DISABLE KEYS */;
/*!40000 ALTER TABLE `school_activity_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_activity_posts`
--

DROP TABLE IF EXISTS `school_activity_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_activity_posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `post_code` varchar(32) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `teacher_note` text DEFAULT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `teacher_id` int(10) unsigned DEFAULT NULL,
  `created_by_user_id` int(10) unsigned NOT NULL,
  `activity_date` date NOT NULL,
  `share_scope` enum('selected_students','entire_class') NOT NULL DEFAULT 'selected_students',
  `status` enum('DRAFT','PENDING_APPROVAL','PUBLISHED','RETURNED','REJECTED','ARCHIVED') NOT NULL DEFAULT 'DRAFT',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `admin_notes` text DEFAULT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `archived_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `post_code` (`post_code`),
  KEY `idx_sap_status` (`status`,`activity_date`),
  KEY `idx_sap_class_term` (`class_id`,`academic_year_id`,`term_id`),
  KEY `idx_sap_teacher` (`teacher_id`,`status`),
  KEY `fk_sap_category` (`category_id`),
  KEY `fk_sap_year` (`academic_year_id`),
  KEY `fk_sap_term` (`term_id`),
  CONSTRAINT `fk_sap_category` FOREIGN KEY (`category_id`) REFERENCES `activity_categories` (`id`),
  CONSTRAINT `fk_sap_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`),
  CONSTRAINT `fk_sap_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`),
  CONSTRAINT `fk_sap_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_activity_posts`
--

LOCK TABLES `school_activity_posts` WRITE;
/*!40000 ALTER TABLE `school_activity_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `school_activity_posts` ENABLE KEYS */;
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
-- Table structure for table `school_expense_records`
--

DROP TABLE IF EXISTS `school_expense_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_expense_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `expense_ref` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(80) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` varchar(60) NOT NULL,
  `vendor_or_recipient` varchar(150) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `supporting_doc_path` varchar(255) DEFAULT NULL,
  `supporting_doc_name` varchar(180) DEFAULT NULL,
  `supporting_doc_mime` varchar(80) DEFAULT NULL,
  `recorded_by` int(10) unsigned NOT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_expense_ref` (`expense_ref`),
  KEY `idx_ser_date` (`expense_date`),
  KEY `fk_ser_user` (`recorded_by`),
  CONSTRAINT `fk_ser_user` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_expense_records`
--

LOCK TABLES `school_expense_records` WRITE;
/*!40000 ALTER TABLE `school_expense_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `school_expense_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `school_income_records`
--

DROP TABLE IF EXISTS `school_income_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_income_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `income_ref` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(80) NOT NULL,
  `source_type` enum('Fee Collection','Additional Fee Collection','Other Approved Income') NOT NULL DEFAULT 'Other Approved Income',
  `amount` decimal(12,2) NOT NULL,
  `income_date` date NOT NULL,
  `payment_method` varchar(60) NOT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `related_transaction_id` int(10) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` int(10) unsigned NOT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_income_ref` (`income_ref`),
  UNIQUE KEY `uniq_income_tx` (`related_transaction_id`),
  KEY `idx_sir_date` (`income_date`),
  KEY `fk_sir_user` (`recorded_by`),
  CONSTRAINT `fk_sir_tx` FOREIGN KEY (`related_transaction_id`) REFERENCES `payment_transactions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_sir_user` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `school_income_records`
--

LOCK TABLES `school_income_records` WRITE;
/*!40000 ALTER TABLE `school_income_records` DISABLE KEYS */;
INSERT INTO `school_income_records` VALUES (1,'INC-EIS-REC-2026-0001','Fee Payment - Term 1 2025/2026 Tuition & School Services Fee Notice','Tuition Fees','Fee Collection',1500000.00,'2026-11-11','Bank Transfer','LEGACY-EIS-REC-2026-0001',1,'First installment deposited by father Marcus Davis at Speke Road branch',1,NULL,'2026-11-16 15:51:57','2026-12-03 15:01:25'),(12,'INC-EIS-REC-2026-0002','Online Fee Payment - Term 1 2025/2026 Tuition & School Services Fee Notice','Tuition Fees','Fee Collection',554.96,'2026-12-07','Paystack Online Payment','EIS-PSK-20261207101931-F69792',17,'Paystack channel: mobile_money',3,NULL,'2026-12-07 10:19:48','2026-12-07 10:19:48');
/*!40000 ALTER TABLE `school_income_records` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_profiles`
--

LOCK TABLES `staff_profiles` WRITE;
/*!40000 ALTER TABLE `staff_profiles` DISABLE KEYS */;
INSERT INTO `staff_profiles` VALUES (1,7,'EIS-REC001',NULL,'Reception','Active','2026-11-19 08:27:46'),(2,8,'EIS-REC002',NULL,'Security','Active','2026-11-19 08:35:54');
/*!40000 ALTER TABLE `staff_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_academic_comments`
--

DROP TABLE IF EXISTS `student_academic_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_academic_comments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `academic_performance_comment` text DEFAULT NULL,
  `strengths` text DEFAULT NULL,
  `areas_requiring_improvement` text DEFAULT NULL,
  `behaviour_conduct` varchar(150) DEFAULT NULL,
  `attitude` varchar(150) DEFAULT NULL,
  `participation` text DEFAULT NULL,
  `attendance_observations` text DEFAULT NULL,
  `recommendations` text DEFAULT NULL,
  `promotion_status` varchar(100) DEFAULT NULL,
  `headteacher_comment` text DEFAULT NULL,
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_stud_comm_yr_term` (`student_id`,`academic_year_id`,`term_id`),
  CONSTRAINT `fk_sac_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_academic_comments`
--

LOCK TABLES `student_academic_comments` WRITE;
/*!40000 ALTER TABLE `student_academic_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_academic_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_assessment_scores`
--

DROP TABLE IF EXISTS `student_assessment_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_assessment_scores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `subject_result_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `component_id` int(10) unsigned NOT NULL,
  `component_name` varchar(80) NOT NULL,
  `raw_score` decimal(6,2) DEFAULT NULL,
  `max_raw_mark` decimal(6,2) NOT NULL,
  `weight_percentage` decimal(6,2) NOT NULL,
  `weighted_score` decimal(6,2) NOT NULL DEFAULT 0.00,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `updated_by_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_res_component` (`subject_result_id`,`component_id`),
  KEY `idx_sas_stud` (`student_id`),
  KEY `fk_sas_comp` (`component_id`),
  CONSTRAINT `fk_sas_comp` FOREIGN KEY (`component_id`) REFERENCES `assessment_components` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sas_res` FOREIGN KEY (`subject_result_id`) REFERENCES `student_subject_results` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sas_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_assessment_scores`
--

LOCK TABLES `student_assessment_scores` WRITE;
/*!40000 ALTER TABLE `student_assessment_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_assessment_scores` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_drop_offs`
--

LOCK TABLES `student_drop_offs` WRITE;
/*!40000 ALTER TABLE `student_drop_offs` DISABLE KEYS */;
INSERT INTO `student_drop_offs` VALUES (16,'EIS-DO-20261117-F171E3',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-17','16:03:47',3,'Marcus Davis (Parent)','parent','Parent','arrived',0,NULL,NULL,NULL,'2026-11-17 16:03:47','2026-11-17 16:03:47'),(18,'EIS-DO-20261117-4F3CF3',2,'Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','2026-11-17','16:51:17',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-17 16:51:17','2026-11-17 16:51:17'),(20,'EIS-DO-20261119-DE069B',5,'Emmanuel koloman',8,'Year 3 (Oak)',2,'Primary Department','2026-11-19','09:33:00',1,'System Administrator (Admin)','super_admin','Administrator','checked in',0,NULL,NULL,NULL,'2026-11-19 09:34:02','2026-11-19 09:34:02'),(21,'EIS-DO-20261120-06A7E9',5,'Emmanuel koloman',8,'Year 3 (Oak)',2,'Primary Department','2026-11-20','08:10:37',9,'kolo Man (Parent)','parent','Parent','arrived',0,NULL,NULL,NULL,'2026-11-20 08:10:37','2026-11-20 08:10:37'),(22,'EIS-DO-20261120-5A8A7D',6,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-20','09:30:46',10,'kofi asamoah (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-20 09:30:46','2026-11-20 09:30:46'),(23,'EIS-DO-20261123-F749E5',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-23','10:05:04',3,'Marcus Davis (Parent)','parent','Parent',NULL,0,NULL,NULL,NULL,'2026-11-23 10:05:04','2026-11-23 10:05:04'),(25,'EIS-DO-20261123-61D301',6,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-23','10:48:07',10,'kofi asamoah (Parent)','parent','Parent','arrived',0,NULL,NULL,NULL,'2026-11-23 10:48:07','2026-11-23 10:48:07'),(26,'EIS-DO-20261123-4A4D90',3,'Ethan Mukasa',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-23','11:27:26',11,'Oscar Boy (Teacher)','class_teacher','Teacher',NULL,0,NULL,NULL,NULL,'2026-11-23 11:27:26','2026-11-23 11:27:26'),(27,'EIS-DO-20261126-4E5E9D',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-26','08:06:44',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-26 08:06:44','2026-11-26 08:06:44'),(28,'EIS-DO-20261126-902B59',2,'Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','2026-11-26','08:07:15',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-26 08:07:15','2026-11-26 08:07:15'),(29,'EIS-DO-20261126-560D09',6,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-26','08:08:23',10,'kofi asamoah (Parent)','parent','Parent','arrived',0,NULL,NULL,NULL,'2026-11-26 08:08:23','2026-11-26 08:08:23'),(30,'EIS-DO-20261126-42B3B7',3,'Ethan Mukasa',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-26','08:12:35',11,'Oscar Boy (Lead Teacher)','lead_teacher','Teacher','arrived',0,NULL,NULL,NULL,'2026-11-26 08:12:35','2026-11-26 08:12:35'),(31,'EIS-DO-20261130-AC20EE',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-30','09:24:47',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-30 09:24:48','2026-11-30 09:24:48'),(32,'EIS-DO-20261130-C71362',2,'Sophia Davis',9,'Year 4 (Aspen)',2,'Primary Department','2026-11-30','09:25:41',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-11-30 09:25:41','2026-11-30 09:25:41'),(33,'EIS-DO-20261130-E691A4',6,'kofi mensah',6,'Year 1 (Cedar)',2,'Primary Department','2026-11-30','09:37:58',10,'kofi asamoah (Parent)','parent','Parent',NULL,0,NULL,NULL,NULL,'2026-11-30 09:37:58','2026-11-30 09:37:58'),(34,'EIS-DO-20261207-386064',1,'Liam Davis',6,'Year 1 (Cedar)',2,'Primary Department','2026-12-07','10:56:02',3,'Marcus Davis (Parent)','parent','Parent','Marked directly from Parent Attendance Portal',0,NULL,NULL,NULL,'2026-12-07 10:56:02','2026-12-07 10:56:02');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_enrolments`
--

LOCK TABLES `student_enrolments` WRITE;
/*!40000 ALTER TABLE `student_enrolments` DISABLE KEYS */;
INSERT INTO `student_enrolments` VALUES (1,5,8,1,NULL,'Active','2026-11-19 08:52:20'),(2,6,6,1,NULL,'Active','2026-11-20 08:45:49');
/*!40000 ALTER TABLE `student_enrolments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_fee_account_summaries`
--

DROP TABLE IF EXISTS `student_fee_account_summaries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_fee_account_summaries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `total_academic_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_additional_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_confirmed_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_adjustments` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_refunded` decimal(12,2) NOT NULL DEFAULT 0.00,
  `outstanding_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `overdue_balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('Fully Paid','Partially Paid','Not Paid','No Fees Assigned') NOT NULL DEFAULT 'Not Paid',
  `has_overdue` tinyint(1) NOT NULL DEFAULT 0,
  `next_due_date` date DEFAULT NULL,
  `last_payment_at` datetime DEFAULT NULL,
  `recalculated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_year_term` (`student_id`,`academic_year_id`,`term_id`),
  KEY `idx_sfas_status` (`academic_year_id`,`term_id`,`payment_status`),
  KEY `idx_sfas_overdue` (`academic_year_id`,`term_id`,`has_overdue`),
  KEY `fk_sfas_term` (`term_id`),
  CONSTRAINT `fk_sfas_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_sfas_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`),
  CONSTRAINT `fk_sfas_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_fee_account_summaries`
--

LOCK TABLES `student_fee_account_summaries` WRITE;
/*!40000 ALTER TABLE `student_fee_account_summaries` DISABLE KEYS */;
INSERT INTO `student_fee_account_summaries` VALUES (30,1,1,1,2450000.00,0.00,2450000.00,1500554.96,0.00,0.00,949445.04,0.00,'Partially Paid',0,'2026-12-11','2026-12-07 10:19:37','2026-12-07 13:45:26'),(31,2,1,1,2450000.00,0.00,2450000.00,0.00,0.00,0.00,2450000.00,0.00,'Not Paid',0,'2026-12-11',NULL,'2026-12-07 10:56:20'),(32,3,1,1,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'No Fees Assigned',0,NULL,NULL,'2026-12-03 16:10:45'),(33,5,1,1,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'No Fees Assigned',0,NULL,NULL,'2026-12-03 15:24:55'),(34,6,1,1,0.00,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'No Fees Assigned',0,NULL,NULL,'2026-12-03 15:24:55');
/*!40000 ALTER TABLE `student_fee_account_summaries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_fee_obligations`
--

DROP TABLE IF EXISTS `student_fee_obligations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_fee_obligations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `fee_definition_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `class_id_at_assignment` int(10) unsigned DEFAULT NULL,
  `department_id_at_assignment` int(10) unsigned DEFAULT NULL,
  `fee_scope` enum('Academic','Additional') NOT NULL DEFAULT 'Academic',
  `assigned_amount` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `adjustment_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(12,2) NOT NULL,
  `due_date` date NOT NULL,
  `deadline` date NOT NULL,
  `status` enum('Not Paid','Partially Paid','Fully Paid','Overdue') NOT NULL DEFAULT 'Not Paid',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `assigned_by` int(10) unsigned DEFAULT NULL,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_fee_def` (`student_id`,`fee_definition_id`),
  KEY `idx_sfo_year_term_status` (`academic_year_id`,`term_id`,`status`),
  KEY `idx_sfo_student` (`student_id`,`academic_year_id`,`term_id`),
  KEY `idx_sfo_fee_def` (`fee_definition_id`),
  KEY `fk_sfo_term` (`term_id`),
  CONSTRAINT `fk_sfo_fee_def` FOREIGN KEY (`fee_definition_id`) REFERENCES `fee_definitions` (`id`),
  CONSTRAINT `fk_sfo_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `fk_sfo_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`),
  CONSTRAINT `fk_sfo_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_fee_obligations`
--

LOCK TABLES `student_fee_obligations` WRITE;
/*!40000 ALTER TABLE `student_fee_obligations` DISABLE KEYS */;
INSERT INTO `student_fee_obligations` VALUES (1,1,1,1,1,6,2,'Academic',2450000.00,1500554.96,0.00,949445.04,'2026-12-11','2026-12-11','Partially Paid',1,NULL,'2026-11-16 15:51:57','2026-12-07 10:19:48'),(2,2,1,1,1,9,2,'Academic',2450000.00,0.00,0.00,2450000.00,'2026-12-11','2026-12-11','Not Paid',1,NULL,'2026-11-16 15:51:57','2026-12-03 15:24:55');
/*!40000 ALTER TABLE `student_fee_obligations` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_handover_records`
--

LOCK TABLES `student_handover_records` WRITE;
/*!40000 ALTER TABLE `student_handover_records` DISABLE KEYS */;
INSERT INTO `student_handover_records` VALUES (6,15,1,NULL,1,'2026-11-23 10:17:04',1,'Handover verified and recorded at security gate',NULL),(7,16,6,5,1,'2026-11-23 10:26:37',1,'Handover verified and recorded at security gate',NULL),(8,18,6,NULL,7,'2026-11-23 12:13:49',1,'Handover verified and recorded at security gate',NULL),(9,22,6,5,7,'2026-11-23 16:34:16',1,'Handover verified and recorded at security gate',NULL),(10,24,2,NULL,7,'2026-11-23 16:58:53',1,'Handover verified and recorded at security gate',NULL),(11,25,2,4,7,'2026-11-23 17:03:06',1,'Handover verified and recorded at security gate',NULL),(12,28,6,NULL,8,'2026-11-30 15:29:38',1,'Handover verified and recorded at security gate',NULL),(13,29,6,5,8,'2026-11-30 15:32:17',1,'Handover verified and recorded at security gate',NULL),(14,31,2,4,8,'2026-11-30 15:34:59',1,'Handover verified and recorded at security gate',NULL),(15,30,1,NULL,8,'2026-11-30 15:35:26',1,'Handover verified and recorded at security gate',NULL);
/*!40000 ALTER TABLE `student_handover_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_instalment_records`
--

DROP TABLE IF EXISTS `student_instalment_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_instalment_records` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_fee_obligation_id` int(10) unsigned NOT NULL,
  `fee_instalment_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `amount_due` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(12,2) NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('Pending','Partially Paid','Paid','Overdue') NOT NULL DEFAULT 'Pending',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_obl_inst` (`student_fee_obligation_id`,`fee_instalment_id`),
  KEY `idx_sir_student` (`student_id`,`status`),
  KEY `fk_sir_inst` (`fee_instalment_id`),
  CONSTRAINT `fk_sir_inst` FOREIGN KEY (`fee_instalment_id`) REFERENCES `fee_instalments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sir_obl` FOREIGN KEY (`student_fee_obligation_id`) REFERENCES `student_fee_obligations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sir_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_instalment_records`
--

LOCK TABLES `student_instalment_records` WRITE;
/*!40000 ALTER TABLE `student_instalment_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_instalment_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_media_consent_history`
--

DROP TABLE IF EXISTS `student_media_consent_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_media_consent_history` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `consent_id` int(10) unsigned NOT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `allow_photos` tinyint(1) NOT NULL DEFAULT 0,
  `allow_videos` tinyint(1) NOT NULL DEFAULT 0,
  `allow_class_group_media` tinyint(1) NOT NULL DEFAULT 0,
  `allow_individual_media` tinyint(1) NOT NULL DEFAULT 0,
  `reason` varchar(255) DEFAULT NULL,
  `documentation_path` varchar(255) DEFAULT NULL,
  `changed_by_user_id` int(10) unsigned DEFAULT NULL,
  `changed_by_role` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_smch_student` (`student_id`,`created_at`),
  KEY `fk_smch_consent` (`consent_id`),
  CONSTRAINT `fk_smch_consent` FOREIGN KEY (`consent_id`) REFERENCES `student_media_consents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_media_consent_history`
--

LOCK TABLES `student_media_consent_history` WRITE;
/*!40000 ALTER TABLE `student_media_consent_history` DISABLE KEYS */;
INSERT INTO `student_media_consent_history` VALUES (1,1,1,'Pending','Granted',1,1,1,1,'Consent updated',NULL,1,'super_admin','2026-12-07 13:43:27'),(2,2,1,'Pending','Granted',1,1,1,1,'Consent updated',NULL,1,'super_admin','2026-12-07 13:44:28'),(3,3,1,'Pending','Granted',1,1,1,1,'Consent updated',NULL,1,'super_admin','2026-12-07 13:45:48'),(4,3,1,'Granted','Revoked',0,0,0,0,'Parent requested removal',NULL,1,'super_admin','2026-12-07 13:45:49'),(5,3,1,'Revoked','Granted',1,1,1,1,'Consent updated',NULL,1,'super_admin','2026-12-07 13:45:49');
/*!40000 ALTER TABLE `student_media_consent_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_media_consents`
--

DROP TABLE IF EXISTS `student_media_consents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_media_consents` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` int(10) unsigned NOT NULL,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `consent_status` enum('Pending','Granted','Declined','Revoked') NOT NULL DEFAULT 'Pending',
  `allow_photos` tinyint(1) NOT NULL DEFAULT 0,
  `allow_videos` tinyint(1) NOT NULL DEFAULT 0,
  `allow_class_group_media` tinyint(1) NOT NULL DEFAULT 0,
  `allow_individual_media` tinyint(1) NOT NULL DEFAULT 0,
  `consent_scope_notes` text DEFAULT NULL,
  `documentation_path` varchar(255) DEFAULT NULL,
  `granted_by_name` varchar(120) DEFAULT NULL,
  `granted_by_user_id` int(10) unsigned DEFAULT NULL,
  `consent_date` datetime DEFAULT NULL,
  `last_reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `last_reviewed_at` datetime DEFAULT NULL,
  `revoked_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  KEY `fk_smc_parent` (`parent_id`),
  CONSTRAINT `fk_smc_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_smc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_media_consents`
--

LOCK TABLES `student_media_consents` WRITE;
/*!40000 ALTER TABLE `student_media_consents` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_media_consents` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_parents`
--

LOCK TABLES `student_parents` WRITE;
/*!40000 ALTER TABLE `student_parents` DISABLE KEYS */;
INSERT INTO `student_parents` VALUES (1,1,1,1,1,'Father','2026-11-16 12:21:07'),(2,2,1,1,1,'Father','2026-11-16 12:21:07'),(7,5,2,1,1,'father ','2026-11-19 08:57:11'),(8,6,3,1,1,'father ','2026-11-20 08:50:30');
/*!40000 ALTER TABLE `student_parents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_subject_results`
--

DROP TABLE IF EXISTS `student_subject_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_subject_results` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `submission_id` int(10) unsigned DEFAULT NULL,
  `student_id` int(10) unsigned NOT NULL,
  `class_id` int(10) unsigned NOT NULL,
  `subject_id` int(10) unsigned NOT NULL,
  `academic_year_id` int(10) unsigned NOT NULL,
  `term_id` int(10) unsigned NOT NULL,
  `structure_id` int(10) unsigned DEFAULT NULL,
  `grading_scale_set_id` int(10) unsigned DEFAULT NULL,
  `total_weighted_score` decimal(6,2) NOT NULL DEFAULT 0.00,
  `grade` varchar(10) DEFAULT NULL,
  `grade_point` decimal(4,2) DEFAULT NULL,
  `remark` varchar(120) DEFAULT NULL,
  `teacher_remark` varchar(255) DEFAULT NULL,
  `is_complete` tinyint(1) NOT NULL DEFAULT 0,
  `workflow_status` enum('DRAFT','SUBMITTED','LEAD_TEACHER_REVIEW','ADMIN_REVIEW','APPROVED','PUBLISHED','RETURNED','REJECTED') NOT NULL DEFAULT 'DRAFT',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `entered_by_user_id` int(10) unsigned DEFAULT NULL,
  `reviewed_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_by_user_id` int(10) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_stud_subj_yr_term` (`student_id`,`subject_id`,`academic_year_id`,`term_id`),
  KEY `idx_ssr_sub` (`submission_id`),
  KEY `idx_ssr_class_term` (`class_id`,`academic_year_id`,`term_id`),
  KEY `fk_ssr_subj` (`subject_id`),
  KEY `fk_ssr_yr` (`academic_year_id`),
  KEY `fk_ssr_term` (`term_id`),
  CONSTRAINT `fk_ssr_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_stud` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_sub` FOREIGN KEY (`submission_id`) REFERENCES `result_submissions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ssr_subj` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_term` FOREIGN KEY (`term_id`) REFERENCES `academic_terms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ssr_yr` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_subject_results`
--

LOCK TABLES `student_subject_results` WRITE;
/*!40000 ALTER TABLE `student_subject_results` DISABLE KEYS */;
/*!40000 ALTER TABLE `student_subject_results` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,'EIS0001','Liam',NULL,'Davis','Male','2019-04-12','Ugandan',NULL,'2024-09-01',1,2,NULL,6,'Plot 45, Kololo Hill, Kampala','Marcus Davis','+256 702 333 444',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-25 11:56:47'),(2,'EIS0002','Sophia',NULL,'Davis','Female','2016-08-23','Ugandan',NULL,'2022-09-01',1,2,NULL,9,'Plot 45, Kololo Hill, Kampala','Marcus Davis','+256 702 333 444',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-25 11:56:47'),(3,'EIS0003','Ethan',NULL,'Mukasa','Male','2019-02-18','Ugandan',NULL,'2024-09-01',1,2,NULL,6,'Naguru Drive, Kampala','Dr. Mukasa','+256 772 456 789',NULL,NULL,NULL,'Active','2026-11-16 12:21:07','2026-11-25 11:56:47'),(5,'EIS0005','Emmanuel',NULL,'koloman','Male','2011-05-19','Ghanaian','assets/uploads/students/student_685f99282ef366fe.png','2026-11-19',1,2,3,8,'Kumasi, Ashtwon, Goil station','Dr koloman','0540323877',NULL,NULL,NULL,'Active','2026-11-19 08:52:20','2026-11-25 11:56:47'),(6,'EIS0006','kofi',NULL,'mensah','Male','2016-06-20','Ghanaian','assets/uploads/students/student_79af9becea8274c1.png','2026-11-20',1,2,2,6,'Ashtwon, Ghana','Kolobila Emmanuel','0540323877',NULL,NULL,NULL,'Active','2026-11-20 08:45:49','2026-11-25 11:56:47');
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
  `category` varchar(60) NOT NULL DEFAULT 'Core',
  `is_compulsory` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `department_id` (`department_id`),
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,'ENG','English Language & Literacy',2,'Literacy & Languages',1,'Grammar, reading comprehension, writing composition and phonics',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:40'),(2,'MATH','Mathematics',2,'STEM & Discovery',1,'Numeracy, problem solving, geometry and mathematical reasoning',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(3,'SCI','Science',2,'STEM & Discovery',1,'Biology, chemistry, physics, and empirical laboratory enquiry',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(4,'ICT','Computing & Coding',2,'STEM & Discovery',1,'Digital literacy, visual programming, internet safety and robotics',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(5,'ART','Creative Arts & Design',2,'Creative & Performing Arts',1,'Visual arts, painting, sculpting and craft design',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(6,'MUS','Music & Performing Arts',2,'Creative & Performing Arts',1,'Instrumental training, vocal choir, and rhythmic movement',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(7,'PE','Physical Education & Swimming',2,'Physical Education',1,'Team sports, athletics, motor agility, and swimming strokes',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(8,'FRN','French',2,'Literacy & Languages',1,'Modern foreign language speaking, listening and cultural immersion',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:40'),(9,'LIT','Early Phonics & Storytelling',1,'Literacy & Languages',1,'Foundational EYFS letter sounds, communication and storytelling',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:40'),(10,'NUM','Early Numbers & Discovery',1,'STEM & Discovery',1,'Foundational EYFS sensory counting, patterns and shape puzzles',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41'),(11,'SEND-ILP','Individual Learning Support',3,'SEND Support',1,'Tailored therapeutic learning plan at AROA iCan Centre',1,0,'2026-12-07 11:40:40','2026-12-07 11:40:41');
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
INSERT INTO `system_settings` VALUES (1,'school_name','Elmwood International School','general','Official Name of the School',1),(2,'school_motto','Nurturing Inquiring Minds, Inspiring Global Citizens','general','School Motto',1),(3,'school_currency','GHS','finance','Standard billing currency code',1),(4,'currency_symbol','GH₵','finance','Currency symbol representation',1),(5,'academic_year_id','1','academic','Current Academic Year ID',0),(6,'academic_term_id','1','academic','Current Academic Term ID',0),(7,'qr_token_validity_hours','12','security','Hours a generated pickup QR code remains valid',0),(8,'approaching_threshold_km','1.0','security','Distance in kilometres triggering approaching notification',0),(9,'brand_primary','#5d7936','theme','School Primary Green',1),(10,'brand_accent','#a3d9f9','theme','School Light Blue',1),(11,'brand_bg','#fafaea','theme','School Soft Cream Background',1);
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
  `is_lead_teacher` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `assigned_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_teacher_subject_class_yr` (`teacher_id`,`subject_id`,`class_id`,`academic_year_id`),
  KEY `subject_id` (`subject_id`),
  KEY `class_id` (`class_id`),
  KEY `academic_year_id` (`academic_year_id`),
  CONSTRAINT `teacher_subjects_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teacher_subjects_ibfk_4` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teacher_subjects`
--

LOCK TABLES `teacher_subjects` WRITE;
/*!40000 ALTER TABLE `teacher_subjects` DISABLE KEYS */;
INSERT INTO `teacher_subjects` VALUES (4,1,1,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(5,1,2,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(6,1,1,9,1,0,0,1,NULL,'2026-12-07 11:40:41'),(10,2,2,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(55,2,1,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(57,2,3,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(58,2,4,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(59,2,5,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(60,2,6,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(61,2,7,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(62,2,8,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(63,2,9,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(64,2,10,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(65,2,11,6,1,1,1,1,NULL,'2026-12-07 11:40:41'),(66,7,1,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(67,7,2,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(68,7,3,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(69,7,4,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(70,7,5,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(71,7,6,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(72,7,7,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(73,7,8,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(74,7,9,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(75,7,10,3,1,1,1,1,NULL,'2026-12-07 11:40:41'),(76,7,11,3,1,1,1,1,NULL,'2026-12-07 11:40:41');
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
  KEY `idx_teachers_assigned_class` (`assigned_class_id`),
  CONSTRAINT `fk_teachers_assigned_class` FOREIGN KEY (`assigned_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `teachers_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES (1,2,'EIS-T001',2,NULL,'Bachelor of Education (Primary)','Early Literacy & Numeracy','2023-01-15','Active','2026-11-16 12:23:03'),(2,11,'EIS-T002',2,6,'PHD','Mathematics','2026-11-23','Active','2026-11-23 10:33:05'),(5,14,'EIS-T003',1,NULL,NULL,NULL,'2026-11-30','Active','2026-11-30 08:12:26'),(6,15,'EIS-T004',2,NULL,NULL,NULL,'2026-11-30','Active','2026-11-30 08:16:09'),(7,16,'EIS-T005',1,3,NULL,NULL,'2026-11-30','Active','2026-11-30 08:19:44');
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
INSERT INTO `user_roles` VALUES (1,1),(2,3),(3,8),(4,6),(5,5),(6,2),(7,5),(8,5),(9,8),(10,8),(11,13),(14,12),(15,11),(16,13),(21,1),(22,14);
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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','admin@elmwoodschool.ac','$2y$10$AhiFex895egunZrLz/uURe2iFg6mpMZI.oQWLHINqYR230ZTwzsla','System','Administrator','+256 700 123 456',NULL,'active',NULL,NULL,'2026-12-07 11:07:52','::1','2026-11-16 09:14:21','2026-12-07 11:07:52'),(2,'teacher','teacher@elmwoodschool.ac','$2y$10$3ytXKFW/ircUwfL9NneNWu2kc0cjaEpP0tDI3WuCDup7Ne5T48ZLi','Grace','Auma','+256 701 987 654',NULL,'active',NULL,NULL,'2026-12-03 15:34:05','127.0.0.1','2026-11-16 12:18:58','2026-12-03 15:34:05'),(3,'parent','parent@elmwoodschool.ac','$2y$10$Zy1xfYhNWiW3eFT4hqIbJuc7T6F9Lpi9HjXeUtxixoOZ5iWM8NrTe','Marcus','Davis','+256 702 333 444','assets/uploads/parents/parent_577f1f039f2b0cf0.png','active',NULL,NULL,'2026-12-07 12:16:25','::1','2026-11-16 12:21:07','2026-12-07 12:16:25'),(4,'security','security@elmwoodschool.ac','$2y$10$V3ZqEe8B/R7XIEXMa5WbR..Obk0F68RjOaRNpYNsrV2uEIzd.fQLq','Patrick','Okello','+256 700 888 999',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-16 17:10:36','2026-11-16 17:10:36'),(5,'reception','reception@elmwoodschool.ac','$2y$10$HVsz3LObnER/jEhBOGxFS.Er/MCYann2wD5Q2IhwK9kzYrgRdwM.u','Grace','Nambi','+256 700 777 666',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-16 17:10:37','2026-11-16 17:10:37'),(6,'headteacher','headteacher@elmwoodschool.ac','$2y$10$c0ZX5aU0/Ax62PhBi4C5Q.fUh.kJlM4afVqFhX8vya69GbKcYR5Ui','Dr. Evelyn','Namusoke','+256 700 112 233',NULL,'active',NULL,NULL,NULL,NULL,'2026-11-17 14:28:37','2026-11-17 14:28:37'),(7,'eis-rec001','chalse@gmail.com','$2y$10$9/au7v.YZwG/ymKShJTROOg2IuNO4HuQfktrV1p5QSaOA.sAZJQvO','Bra','Chalse','0249007079',NULL,'active',NULL,NULL,'2026-11-23 17:02:46','::1','2026-11-19 08:27:46','2026-11-23 17:02:46'),(8,'eis-rec002','osiki@gmail.com','$2y$10$XN947jjkrOCWOTkCeNn0MO79VGj3DhZiE4Jv5mU4XXqUwbDgq4/pi','Osiki','James','0540323871',NULL,'active',NULL,NULL,'2026-11-30 15:34:17','::1','2026-11-19 08:35:54','2026-11-30 15:34:17'),(9,'koloman80','koloman@gmail.com','$2y$10$qXuJO4DM0bJ5KawYHyOH/eMsrTHlRtsuhvwgn8pBrhyVkMVuPh2Aa','kolo','Man','0540323877',NULL,'active',NULL,NULL,'2026-11-20 09:35:37','::1','2026-11-19 08:57:11','2026-11-20 09:35:37'),(10,'samuelemmanuel707932','samuelemmanuel7079@gmail.com','$2y$10$xGx8yGV1QRPHWJA3NJlB..Leez/qRXXSt51QfMR7z4qqhBTtKF5VW','kofi','asamoah','0244636155',NULL,'active',NULL,NULL,'2026-11-30 15:30:10','::1','2026-11-20 08:50:30','2026-11-30 15:30:10'),(11,'eis-t002','oscar@gmail.com','$2y$10$aQZmchrhurLOUTNcJKLKaeLDRk/T7pnJDLKgTsOpUsyGGcZjKVRoq','Oscar','Boy','0244636155','assets/uploads/teachers/teacher_e5ddbb5629d37d83.png','active',NULL,NULL,'2026-11-30 09:33:49','::1','2026-11-23 10:33:05','2026-11-30 09:33:49'),(14,'eis-t003','ykofi@gmail.com','$2y$10$U/jCYNQWy3Jd/DeuGb74m.fl1LXfSgMYIZTT/VfYXpuFLcv14GiJy','kofi','EYFS','1234567890','assets/uploads/teachers/teacher_5d6b5c5c4bad28ef.jpeg','active',NULL,NULL,'2026-11-30 08:12:47','::1','2026-11-30 08:12:26','2026-11-30 08:12:47'),(15,'eis-t004','cord@gmail.com','$2y$10$sl7L.qwRcDIvzfThhRjQXuRSlY7JxXNsFdVtTHQvYhiVJxFzbSa7q','Cord','Nator','0244636155','assets/uploads/teachers/teacher_962435814691a3f2.jpeg','active',NULL,NULL,'2026-11-30 09:07:18','::1','2026-11-30 08:16:09','2026-11-30 09:07:18'),(16,'eis-t005','lead@gmail.com','$2y$10$Gk12BBOqy6ABrD4h.SRHE.NQ2cg.1SGMo0cwWRx3XMH6UeaZ57c3K','lead','Ama','0244636155','assets/uploads/teachers/teacher_b257b10e7574864e.jpeg','active',NULL,NULL,'2026-11-30 09:14:39','::1','2026-11-30 08:19:44','2026-11-30 09:14:39'),(21,'sb_admin_1796314123','sb_admin_1796314123@test.local','$2y$10$VEGyElMoXlY5pUPxH5Ms/enRNcOik9625lAhJS0PNK0SWXhh6.K8.','Sidebar','Tester',NULL,NULL,'active',NULL,NULL,'2026-12-03 16:08:43','127.0.0.1','2026-12-03 16:08:43','2026-12-03 16:08:43'),(22,'eis-t006','e2e.ta.5027@elmwood.edu','$2y$10$A3tQXe18BpxFbz3W9oo2PeUhiwK8eovJyAuclE12zCdnKyQr/0K9i','Test','Assistant',NULL,NULL,'active',NULL,NULL,NULL,NULL,'2026-12-07 12:04:33','2026-12-07 12:04:33');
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

-- Dump completed on 2026-12-07 13:46:43
