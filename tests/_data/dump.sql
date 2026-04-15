-- MySQL dump 10.13  Distrib 5.5.35, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: ff_dev
-- ------------------------------------------------------
-- Server version	5.5.35-1ubuntu1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `expected_incoming`
--

DROP TABLE IF EXISTS `expected_incoming`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `expected_incoming` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tracking` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `shop` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `decl_type` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(10) unsigned DEFAULT NULL,
  `update_time` int(10) unsigned DEFAULT NULL,
  `store_id` int(11) unsigned DEFAULT NULL,
  `hub_id` int(11) unsigned DEFAULT NULL,
  `received` tinyint(1) NOT NULL DEFAULT '0',
  `user_notes` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `FK_expected_incoming_store` (`store_id`),
  KEY `FK_expected_incoming_hub` (`hub_id`),
  CONSTRAINT `FK_expected_incoming_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`),
  CONSTRAINT `FK_expected_incoming_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_expected_incoming_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `file`
--

DROP TABLE IF EXISTS `file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `file` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `filepath` varchar(255) NOT NULL,
  `extension` varchar(3) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `relatedId` int(11) unsigned DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `storage` varchar(100) DEFAULT NULL,
  `create_time` int(11) unsigned NOT NULL,
  `update_time` int(11) unsigned NOT NULL,
  `store_id` int(10) unsigned DEFAULT NULL,
  `hub_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_file_related_idx` (`relatedId`),
  KEY `fk_file_related_role_idx` (`relatedId`,`role`),
  KEY `fk_file_store_idx` (`store_id`),
  KEY `fk_file_hub_idx` (`hub_id`),
  CONSTRAINT `fk_file_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_file_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `hub`
--

DROP TABLE IF EXISTS `hub`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hub` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `addr_city` varchar(255) DEFAULT NULL,
  `addr_zip` varchar(7) DEFAULT NULL,
  `addr_state` varchar(255) DEFAULT NULL,
  `pickup` tinyint(4) DEFAULT '1',
  `consolidation` tinyint(4) DEFAULT '0',
  `addr_country` varchar(2) DEFAULT 'US',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `incoming`
--

DROP TABLE IF EXISTS `incoming`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `incoming` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `status` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `tracking` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `shop` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) unsigned NOT NULL,
  `outgoing_id` int(11) unsigned DEFAULT NULL,
  `decl_type` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(10) unsigned DEFAULT NULL,
  `update_time` int(10) unsigned DEFAULT NULL,
  `op_notes` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `store_id` int(11) unsigned DEFAULT NULL,
  `hub_id` int(11) unsigned DEFAULT NULL,
  `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `expected_incoming_id` int(11) unsigned DEFAULT NULL,
  `part_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_incoming_user` (`user_id`),
  KEY `FK_incoming_store` (`store_id`),
  KEY `FK_incoming_hub` (`hub_id`),
  CONSTRAINT `FK_incoming_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`),
  CONSTRAINT `FK_incoming_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_incoming_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory` (
  `sku` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `qty` int(10) DEFAULT '0',
  `user_id` int(11) unsigned DEFAULT NULL,
  `hub_id` int(11) unsigned DEFAULT NULL,
  `create_time` int(10) unsigned NOT NULL,
  `update_time` int(10) unsigned DEFAULT NULL,
  `cost` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory_change`
--

DROP TABLE IF EXISTS `inventory_change`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_change` (
  `inventory_id` int(11) unsigned DEFAULT NULL,
  `qty_change` int(10) DEFAULT NULL,
  `create_time` int(10) unsigned DEFAULT NULL,
  `update_time` int(10) unsigned DEFAULT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `note` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `outgoing_id` int(11) unsigned DEFAULT NULL,
  `qty_after` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `item`
--

DROP TABLE IF EXISTS `item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_type` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `parent_id` int(11) unsigned NOT NULL,
  `descr` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `descr_ru` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `line_value` decimal(7,2) DEFAULT NULL,
  `line_weight` decimal(5,2) DEFAULT NULL,
  `url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `qty` tinyint(1) unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `log`
--

DROP TABLE IF EXISTS `log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `level` int(11) DEFAULT NULL,
  `category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `log_time` int(11) DEFAULT NULL,
  `prefix` text COLLATE utf8_unicode_ci,
  `message` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `idx_log_level` (`level`),
  KEY `idx_log_category` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=1073 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `outgoing`
--

DROP TABLE IF EXISTS `outgoing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `outgoing` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `addr_line1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `addr_line2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `addr_city` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `addr_state` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `addr_zip` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `addr_country` varchar(2) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_title` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tracking` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `status` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mail` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `remove_invoices` tinyint(1) NOT NULL,
  `security_tape` tinyint(1) NOT NULL,
  `insurance` tinyint(1) NOT NULL,
  `user_notes` text COLLATE utf8_unicode_ci,
  `operator_notes` text COLLATE utf8_unicode_ci,
  `type` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `first_name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `last_name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `first_name_rus` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `last_name_rus` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `patronymic_rus` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `method` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(10) unsigned DEFAULT NULL,
  `update_time` int(10) unsigned DEFAULT NULL,
  `invoice_packing` decimal(5,2) DEFAULT NULL,
  `invoice_materials` decimal(5,2) DEFAULT NULL,
  `invoice_shipping` decimal(5,2) DEFAULT NULL,
  `invoice_insurance` decimal(5,2) DEFAULT NULL,
  `invoice_consolidation` decimal(5,2) DEFAULT NULL,
  `shipping_retail_cost` decimal(5,2) DEFAULT NULL,
  `invoice_spec_requests` decimal(5,2) DEFAULT NULL,
  `invoice_storage` decimal(5,2) DEFAULT NULL,
  `invoice_security_tape` decimal(5,2) DEFAULT NULL,
  `invoice_other` decimal(5,2) DEFAULT NULL,
  `invoice_total` decimal(5,2) DEFAULT NULL,
  `shipping_label_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `store_id` int(11) unsigned NOT NULL,
  `hub_id` int(11) unsigned DEFAULT NULL,
  `invoice_paid` tinyint(1) unsigned DEFAULT '0',
  `invoice_create_time` int(10) unsigned DEFAULT NULL,
  `shipping_internal_cost` decimal(5,2) DEFAULT NULL,
  `dimensions` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `items_value` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_outgoing` (`user_id`),
  KEY `FK_outgoing_store` (`store_id`),
  KEY `FK_outgoing_hub` (`hub_id`),
  CONSTRAINT `FK_outgoing_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`),
  CONSTRAINT `FK_outgoing_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_outgoing_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `outgoing_inventory`
--

DROP TABLE IF EXISTS `outgoing_inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `outgoing_inventory` (
  `outgoing_id` int(11) unsigned NOT NULL,
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `qty` int(10) NOT NULL,
  `inventory_id` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `spec_request`
--

DROP TABLE IF EXISTS `spec_request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spec_request` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customerNotes` text,
  `relatedType` varchar(200) NOT NULL,
  `relatedId` int(10) unsigned NOT NULL,
  `type` enum('dimensions','photo','photo_coupons','photo_invoice','photo_label','check','repack','send_back','send_back_part','check_weight','divide','remove','misc') NOT NULL,
  `status` enum('active','canceled','completed') NOT NULL DEFAULT 'active',
  `notes` text,
  `handling` tinyint(1) unsigned NOT NULL,
  `charge` int(10) unsigned DEFAULT NULL,
  `operatorId` int(10) unsigned DEFAULT NULL,
  `authorId` int(10) unsigned DEFAULT NULL,
  `store_id` int(10) unsigned DEFAULT NULL,
  `hub_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_spec_request_related` (`relatedType`,`relatedId`),
  KEY `fk_spec_request_operator_idx` (`operatorId`),
  KEY `fk_spec_request_status_idx` (`status`),
  KEY `fk_spec_request_author_idx` (`authorId`),
  KEY `fk_spec_request_store_idx` (`store_id`),
  KEY `fk_spec_request_hub_idx` (`hub_id`),
  CONSTRAINT `fk_spec_request_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_spec_request_operator` FOREIGN KEY (`operatorId`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_spec_request_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `store`
--

DROP TABLE IF EXISTS `store`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `domain` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customer_login` tinyint(1) DEFAULT '1',
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `customer_balance` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `customer_signup` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `template_class` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `transaction`
--

DROP TABLE IF EXISTS `transaction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transaction` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` int(11) unsigned DEFAULT NULL,
  `store_id` int(11) unsigned DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `result` decimal(10,2) NOT NULL,
  `outgoing_id` int(11) unsigned DEFAULT NULL,
  `note` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ip` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` int(10) unsigned DEFAULT NULL,
  `current_user_id` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_transaction_user` (`user_id`),
  KEY `FK_transaction_store` (`store_id`),
  KEY `FK_transaction_outgoing` (`outgoing_id`),
  CONSTRAINT `FK_transaction_outgoing` FOREIGN KEY (`outgoing_id`) REFERENCES `outgoing` (`id`),
  CONSTRAINT `FK_transaction_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_transaction_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` smallint(6) NOT NULL DEFAULT '8',
  `status` smallint(6) NOT NULL DEFAULT '10',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `phone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `website` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `company_name` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `store_id` int(11) unsigned DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT NULL,
  `external_id` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `FK_user_store` (`store_id`),
  CONSTRAINT `FK_user_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2015-02-04 13:31:02
