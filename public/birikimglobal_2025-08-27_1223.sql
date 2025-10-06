/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.22-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: birikimglobal
-- ------------------------------------------------------
-- Server version	10.6.22-MariaDB-0ubuntu0.22.04.1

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
-- Table structure for table `cekimler`
--

DROP TABLE IF EXISTS `cekimler`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cekimler` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kullanici_id` int(11) DEFAULT NULL,
  `meta_id` varchar(10) DEFAULT NULL,
  `cekim_bilgisi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cekimler`
--

LOCK TABLES `cekimler` WRITE;
/*!40000 ALTER TABLE `cekimler` DISABLE KEYS */;
INSERT INTO `cekimler` VALUES (1,2,'25002','Type = crypto, Amount = 250, TRC20 = ksdghkdsjgvşlgadsgdf56hdf6h52dfkıjhdol, Note = Deneme','2025-08-22 09:35:48');
/*!40000 ALTER TABLE `cekimler` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `danismanlar`
--

DROP TABLE IF EXISTS `danismanlar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `danismanlar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ad` varchar(50) NOT NULL,
  `soyad` varchar(50) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `danismanlar`
--

LOCK TABLES `danismanlar` WRITE;
/*!40000 ALTER TABLE `danismanlar` DISABLE KEYS */;
INSERT INTO `danismanlar` VALUES (1,'Gamze','ATİK','gamze_atik','Gamzeatik00-','0000-00-00 00:00:00'),(2,'Yalın','KAYAOĞULLARI','yalin_kayaogullari','Yalinkayaogullari00-','0000-00-00 00:00:00'),(3,'Ercan','ÇELİK','ercan_celik','Ercancelik00-','0000-00-00 00:00:00'),(4,'Meryem','KAYA','meryem_kaya','Meryemkaya00-','0000-00-00 00:00:00');
/*!40000 ALTER TABLE `danismanlar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hesaplar`
--

DROP TABLE IF EXISTS `hesaplar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hesaplar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `mng_hesap_adi` varchar(100) DEFAULT NULL,
  `mng_hesap_iban` varchar(34) DEFAULT NULL,
  `mng_trc20` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hesaplar`
--

LOCK TABLES `hesaplar` WRITE;
/*!40000 ALTER TABLE `hesaplar` DISABLE KEYS */;
INSERT INTO `hesaplar` VALUES (1,'Finans BANK','TR254856275869724153425871','jhBJHVJHDSBVKjbdvsg35sf1g5-fs15vdV'),(2,'AKBANK','TR254856275869724153425872','jhBJHVJHDSBVKjbdvsg35sf1g5-fs15vdB'),(3,'GARANTİ','TR254856275869724153425873',NULL),(4,NULL,'','jhBJHVJHDSBVKjbdvsg35sf1g5-fs15vdC');
/*!40000 ALTER TABLE `hesaplar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `index_stats`
--

DROP TABLE IF EXISTS `index_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `index_stats` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `index_name` varchar(64) NOT NULL,
  `prefix_arity` int(11) unsigned NOT NULL,
  `avg_frequency` decimal(12,4) DEFAULT NULL
) ENGINE=Aria DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin PAGE_CHECKSUM=1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `index_stats`
--

LOCK TABLES `index_stats` WRITE;
/*!40000 ALTER TABLE `index_stats` DISABLE KEYS */;
/*!40000 ALTER TABLE `index_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kullanicilar`
--

DROP TABLE IF EXISTS `kullanicilar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kullanicilar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `meta_id` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `surname` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_iban` varchar(34) DEFAULT NULL,
  `trc20` varchar(100) DEFAULT NULL,
  `not1` text DEFAULT NULL,
  `not2` text DEFAULT NULL,
  `dosya1` varchar(255) DEFAULT NULL,
  `dosya2` varchar(255) DEFAULT NULL,
  `dosya3` varchar(255) DEFAULT NULL,
  `dekont` varchar(255) DEFAULT NULL,
  `trans_type` varchar(50) DEFAULT NULL,
  `aranma_talebi_konu` varchar(255) DEFAULT NULL,
  `aranma_talebi_notu` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `onay_degeri` varchar(50) DEFAULT NULL,
  `tag` varchar(50) DEFAULT NULL,
  `danisman` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kullanicilar`
--

LOCK TABLES `kullanicilar` WRITE;
/*!40000 ALTER TABLE `kullanicilar` DISABLE KEYS */;
INSERT INTO `kullanicilar` VALUES (1,'25001','TAHA','TEKIN','tahariftekin@gmail.com','Test123!','+905076370052',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-08-22 09:04:14',NULL,'Bakiyesiz','serkan_kilic'),(2,'25002','AHMET','KADAN','ahmetkadan@gmail.com','Ahmetkadan00-','+3825826457526',NULL,NULL,'ksdghkdsjgvşlgadsgdf56hdf6h52dfkıjhdol',NULL,'1. Evrak Kimlik Ön Yüz, 2. Evrak Kimlik Arka Yüz, 3. Evrak Adres Bilgisi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-08-22 09:04:33',NULL,'Bakiyesiz','yalin_kayaogullari'),(3,'25003','AHMET CIHAN','LEVENT','ahmetcihanlevent@gmail.com','Asdasd123.','+382567567567',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2025-08-22 15:10:24',NULL,'Bakiyesiz','yalin_kayaogullari');
/*!40000 ALTER TABLE `kullanicilar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `onaylar`
--

DROP TABLE IF EXISTS `onaylar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `onaylar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `onay_turu` varchar(50) NOT NULL,
  `onay_aciklamasi` text DEFAULT NULL,
  `onay_durumu` enum('bekliyor','onaylandi','reddedildi','gonderildi') DEFAULT 'bekliyor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `danismani` varchar(50) DEFAULT NULL,
  `otutar` varchar(500) DEFAULT NULL,
  `hesap_turu` varchar(5000) DEFAULT NULL,
  `ad_soyad` varchar(100) DEFAULT NULL,
  `meta_id` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `onaylar`
--

LOCK TABLES `onaylar` WRITE;
/*!40000 ALTER TABLE `onaylar` DISABLE KEYS */;
INSERT INTO `onaylar` VALUES (1,'Çekim Talebi','Deneme','gonderildi','2025-08-22 09:35:48','yalin_kayaogullari','250','ksdghkdsjgvşlgadsgdf56hdf6h52dfkıjhdol','AHMET KADAN','25002');
/*!40000 ALTER TABLE `onaylar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles_mapping`
--

DROP TABLE IF EXISTS `roles_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles_mapping` (
  `Host` char(60) NOT NULL DEFAULT '',
  `User` char(80) NOT NULL DEFAULT '',
  `Role` char(80) NOT NULL DEFAULT '',
  `Admin_option` enum('N','Y') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'N'
) ENGINE=Aria DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin PAGE_CHECKSUM=1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles_mapping`
--

LOCK TABLES `roles_mapping` WRITE;
/*!40000 ALTER TABLE `roles_mapping` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles_mapping` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `table_stats`
--

DROP TABLE IF EXISTS `table_stats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `table_stats` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `cardinality` bigint(21) unsigned DEFAULT NULL
) ENGINE=Aria DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin PAGE_CHECKSUM=1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `table_stats`
--

LOCK TABLES `table_stats` WRITE;
/*!40000 ALTER TABLE `table_stats` DISABLE KEYS */;
/*!40000 ALTER TABLE `table_stats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `yatirimlar`
--

DROP TABLE IF EXISTS `yatirimlar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `yatirimlar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ad` varchar(100) DEFAULT NULL,
  `soyad` varchar(100) DEFAULT NULL,
  `meta_id` varchar(100) DEFAULT NULL,
  `kullanici_id` int(11) DEFAULT NULL,
  `yatirim_bilgisi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `yatirimlar`
--

LOCK TABLES `yatirimlar` WRITE;
/*!40000 ALTER TABLE `yatirimlar` DISABLE KEYS */;
/*!40000 ALTER TABLE `yatirimlar` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-27 12:23:26
