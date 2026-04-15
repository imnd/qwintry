/*
SQLyog Ultimate v9.02 
MySQL - 5.5.31-0ubuntu0.12.04.2 : Database - ff_dev
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `expected_incoming` */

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `expected_incoming` */

insert  into `expected_incoming`(`id`,`tracking`,`user_id`,`shop`,`decl_type`,`create_time`,`update_time`,`store_id`,`hub_id`,`received`,`user_notes`) values (4,'324424424',6,'amazon',NULL,NULL,NULL,1,NULL,1,'notes'),(5,'1zefregg3244',6,'6pm',NULL,NULL,NULL,1,NULL,0,'The package from 6pm'),(6,'4349999',6,'amazon',NULL,NULL,NULL,1,NULL,1,'jeans');

/*Table structure for table `hub` */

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `hub` */

insert  into `hub`(`id`,`name`,`code`,`addr_city`,`addr_zip`,`addr_state`,`pickup`,`consolidation`,`addr_country`) values (1,'Oregon Qwintry','OR1','Tualatin','97062','Oregon',1,0,'US'),(2,'Delaware Qwintry','DE1','Newark','19713','Delaware',1,0,'US'),(3,'New York Delex','NY1','JFK airport','11430','New York',1,1,'US'),(4,'SVO airport','MSK1','Moscow','141425','',0,0,'RU');

/*Table structure for table `incoming` */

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `incoming` */

insert  into `incoming`(`id`,`status`,`weight`,`tracking`,`shop`,`user_id`,`outgoing_id`,`decl_type`,`create_time`,`update_time`,`op_notes`,`store_id`,`hub_id`,`location`,`expected_incoming_id`,`part_number`) values (9,'stock','5.00','324424424','amazon',6,NULL,'',1421254456,1421254456,'package was damaged',1,NULL,'R1A-234-12',4,'QWI-2344424'),(10,'sending','3.00','4349999','amazon',6,27,'',1421254552,1421254606,'',1,NULL,'R1B-332-12',6,'QWI-41122');

/*Table structure for table `inventory` */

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

/*Data for the table `inventory` */

/*Table structure for table `inventory_change` */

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

/*Data for the table `inventory_change` */

/*Table structure for table `item` */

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

/*Data for the table `item` */

/*Table structure for table `log` */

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Table structure for table `outgoing` */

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
  `invoice_shipping` decimal(5,2) DEFAULT NULL,
  `invoice_insurance` decimal(5,2) DEFAULT NULL,
  `invoice_other` decimal(5,2) DEFAULT NULL,
  `invoice_total` decimal(5,2) DEFAULT NULL,
  `shipping_label_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `store_id` int(11) unsigned NOT NULL,
  `hub_id` int(11) unsigned DEFAULT NULL,
  `invoice_paid` tinyint(1) unsigned DEFAULT '0',
  `invoice_create_time` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_outgoing` (`user_id`),
  KEY `FK_outgoing_store` (`store_id`),
  KEY `FK_outgoing_hub` (`hub_id`),
  CONSTRAINT `FK_outgoing_hub` FOREIGN KEY (`hub_id`) REFERENCES `hub` (`id`),
  CONSTRAINT `FK_outgoing_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_outgoing_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `outgoing` */

insert  into `outgoing`(`id`,`user_id`,`addr_line1`,`addr_line2`,`addr_city`,`addr_state`,`addr_zip`,`addr_country`,`user_title`,`tracking`,`weight`,`status`,`phone`,`mail`,`remove_invoices`,`security_tape`,`insurance`,`user_notes`,`operator_notes`,`type`,`first_name`,`last_name`,`first_name_rus`,`last_name_rus`,`patronymic_rus`,`method`,`create_time`,`update_time`,`invoice_packing`,`invoice_shipping`,`invoice_insurance`,`invoice_other`,`invoice_total`,`shipping_label_file`,`store_id`,`hub_id`,`invoice_paid`,`invoice_create_time`) values (27,6,'Orenburgskaya st','','Ulyanovsk','','432057','RU',NULL,NULL,NULL,NULL,'123','anton.sidashin@gmail.com',0,1,0,'убрать все инвойсы и коробки от обуви!',NULL,'incoming','Anton','Sidashin',NULL,NULL,NULL,'express',1421254606,1421254606,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,0,NULL);

/*Table structure for table `outgoing_inventory` */

CREATE TABLE `outgoing_inventory` (
  `outgoing_id` int(11) unsigned NOT NULL,
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `qty` int(10) NOT NULL,
  `inventory_id` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `outgoing_inventory` */

/*Table structure for table `store` */

CREATE TABLE `store` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `domain` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customer_login` tinyint(1) DEFAULT '1',
  `balance` decimal(10,2) unsigned NOT NULL DEFAULT '0.00',
  `customer_balance` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `customer_signup` tinyint(1) unsigned NOT NULL DEFAULT '1',
  `template_class` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `store` */

insert  into `store`(`id`,`domain`,`name`,`customer_login`,`balance`,`customer_balance`,`customer_signup`,`template_class`) values (1,'sh.qwintry.com','Shopzz Delaware',1,'0.00',1,0,'shopozz'),(2,'catalog.qwintry.com','Catalog Qwintry',0,'0.00',1,1,NULL),(3,'ff2.qwintry.com','Qwintry',1,'0.00',1,1,NULL);

/*Table structure for table `transaction` */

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
  PRIMARY KEY (`id`),
  KEY `FK_transaction_user` (`user_id`),
  KEY `FK_transaction_store` (`store_id`),
  KEY `FK_transaction_outgoing` (`outgoing_id`),
  CONSTRAINT `FK_transaction_outgoing` FOREIGN KEY (`outgoing_id`) REFERENCES `outgoing` (`id`),
  CONSTRAINT `FK_transaction_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`),
  CONSTRAINT `FK_transaction_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `transaction` */

/*Table structure for table `user` */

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
  `balance` decimal(10,2) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `FK_user_store` (`store_id`),
  CONSTRAINT `FK_user_store` FOREIGN KEY (`store_id`) REFERENCES `store` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `user` */

insert  into `user`(`id`,`username`,`auth_key`,`password_hash`,`password_reset_token`,`email`,`role`,`status`,`created_at`,`updated_at`,`phone`,`website`,`first_name`,`last_name`,`company_name`,`store_id`,`balance`) values (1,'admin','ugUPxD_D3LUCTtzpTnvq5jSppvNXGDU8','$2y$13$H/M3ZL1xOMSwkLgx2dOXyeJWplltn2hUTanIJe37gtj1ImKw8KESO',NULL,'admin@qwintry.com',20,10,1411969753,1414844973,NULL,'','admin','ff','',NULL,NULL),(2,'Store Operator #2','hUpvnFW3Ac734_8VJM9yqWhwYQtX3Uva','$2y$13$GxPREy9MUQ5WQHMkOqrEHuiqUSIw8b5q7/94/G6jIMmAzZkKt4Q4a',NULL,'store@operator.com',12,10,1411971321,1419770215,'','','Store','Operator','',1,NULL),(3,'','QCFdt4eP_orQ_UMtWRzavP7Uxu0VWoKR','$2y$13$VRKSAC/DbMGWiO.KjqvAOOuxuGFKiAJgTOn0svZ8MDhyfIUMaIDYS',NULL,'ewfew@efewf.ru2',8,10,1414848463,1419358894,'','','1234','12345','',2,NULL),(4,'ewfew@efewf.ru','2kGY9TMXVgT_R5bFF7C_2Ia-ZmI_KNRA','$2y$13$Kvl45WHRnXtELmVBZNpro.Gei/woRBHibVmBwcIMtJHsGz0N3C2/u',NULL,'ewfew@efewf.ru4',8,10,1414848581,1419358903,'','','1234','1234','lfe',1,NULL),(5,'c@b.c','3F3q1t-VmUFmxOUw8Lfs5qD5-vX-8heo','$2y$13$n22/ewWxwqyjGQG/tyCHxeDJr1Xp6lVGDu7OEqHqan5pZ3TXk1/RC',NULL,'c@b.c',8,10,1414863587,1414863587,'','','12345','12345','gg',1,NULL),(6,'Anton Sidashin #6','lbTIhhd3IEMmxHnAicZjuSWAgnRSBivR','$2y$13$JxxTUEaZbu/0iAJM3QpwderfCDlfCNZuSBuKjOEBypgNjAC0q42tq',NULL,'anton.sidashin@gmail.com',8,10,1419580087,1419591631,'123','','Anton','Sidashin','',1,NULL),(7,'Vasily Petrovich #7','pvUruMHZZgH5ePEYzsT4gfhfHmBYis27','$2y$13$cKEjr2klnL9vGpWutoiThetU3/Soo1bjvTqWQ4DZOEIRAgLOIHiS.',NULL,'anton.sidashin@gmail.com1',8,10,1419591905,1419591905,'ewfw','','Vasily','Petrovich','',1,NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
