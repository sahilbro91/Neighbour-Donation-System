-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: nds_db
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
-- Current Database: `nds_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `nds_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `nds_db`;

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `adminId` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('SuperAdmin','Verifier') NOT NULL DEFAULT 'Verifier',
  `lastLogin` datetime DEFAULT NULL,
  PRIMARY KEY (`adminId`),
  UNIQUE KEY `admin_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'Demo Admin','demo.admin@nds.local','admin123','SuperAdmin','2026-05-20 18:31:49');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donation`
--

DROP TABLE IF EXISTS `donation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donation` (
  `donationId` int(11) NOT NULL AUTO_INCREMENT,
  `donorId` int(11) NOT NULL,
  `itemName` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `imageURL` varchar(255) NOT NULL,
  `postDate` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Approved','Rejected','Booked') NOT NULL DEFAULT 'Pending',
  `adminRemark` text DEFAULT NULL,
  PRIMARY KEY (`donationId`),
  KEY `donorId` (`donorId`),
  CONSTRAINT `donation_donor_fk` FOREIGN KEY (`donorId`) REFERENCES `donor` (`donorId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donation`
--

LOCK TABLES `donation` WRITE;
/*!40000 ALTER TABLE `donation` DISABLE KEYS */;
INSERT INTO `donation` VALUES (4,1,'Demo CBSE Class 12 Books Set','Complete PCM book set in good condition for senior secondary students.','Books','assets/uploads/donations/demo_photo_books_cbse.jpg','2026-05-20 18:24:51','Approved',NULL),(5,3,'Demo Winter Jacket Pack','Two warm jackets suitable for teenagers, washed and ready to use.','Clothes','assets/uploads/donations/demo_photo_winter_jacket.jpg','2026-05-20 18:24:51','Booked',NULL),(6,4,'Demo Study Table','Wooden study table with minor scratches but strong condition.','Furniture','assets/uploads/donations/demo_photo_study_table.jpg','2026-05-20 18:24:51','Approved',NULL),(7,5,'Demo LED Desk Lamp','Working desk lamp useful for students and home study.','Electronics','assets/uploads/donations/demo_photo_desk_lamp.jpg','2026-05-20 18:24:51','Pending',NULL),(8,6,'Demo Toy Car Collection','Set of small toy cars for children aged 4 to 8 years.','Toys','assets/uploads/donations/demo_photo_toy_cars.jpg','2026-05-20 18:24:51','Approved',NULL),(9,7,'Demo Rice And Pulses Kit','Dry food kit packed for a small family.','Food','assets/uploads/donations/demo_photo_food_kit.jpg','2026-05-20 18:24:51','Approved',NULL),(10,8,'Demo School Bag','Blue school bag with multiple compartments and working zips.','Other','assets/uploads/donations/demo_photo_school_bag.jpg','2026-05-20 18:24:51','Rejected','Please upload a clearer image of the item condition.'),(11,9,'Demo Cotton Shirts Bundle','Five cotton shirts in usable condition for daily wear.','Clothes','assets/uploads/donations/demo_photo_shirts_bundle.jpg','2026-05-20 18:24:51','Approved',NULL),(12,10,'Demo Story Books For Kids','Children story books with colorful pages and clean condition.','Books','assets/uploads/donations/demo_photo_story_books.jpg','2026-05-20 18:24:51','Booked',NULL),(13,11,'Demo Computer Keyboard','USB keyboard tested and working properly.','Electronics','assets/uploads/donations/demo_photo_keyboard.jpg','2026-05-20 18:24:51','Approved',NULL),(14,12,'Demo Dining Chair Pair','Two sturdy dining chairs suitable for home use.','Furniture','assets/uploads/donations/demo_photo_dining_chair.jpg','2026-05-20 18:24:51','Pending',NULL),(15,13,'Demo Cricket Bat','Used cricket bat suitable for beginner practice.','Toys','assets/uploads/donations/demo_photo_cricket_bat.jpg','2026-05-20 18:24:51','Approved',NULL),(16,1,'Demo Geometry Box Set','Unused stationery and geometry boxes for school students.','Other','assets/uploads/donations/demo_photo_geometry_box.jpg','2026-05-20 18:24:51','Approved',NULL),(17,3,'Demo Blanket Set','Two clean blankets for winter use.','Clothes','assets/uploads/donations/demo_photo_blanket_set.jpg','2026-05-20 18:24:51','Approved',NULL),(18,4,'Demo Basic Calculator','Working calculator for school and college use.','Electronics','assets/uploads/donations/demo_photo_calculator.jpg','2026-05-20 18:24:51','Rejected','Item details are incomplete. Please mention model and working condition.'),(19,5,'Demo Office Chair','Comfortable chair with adjustable height and wheels.','Furniture','assets/uploads/donations/demo_photo_office_chair.jpg','2026-05-20 18:24:51','Approved',NULL),(20,6,'Demo Board Game Pack','Family board games with all important pieces available.','Toys','assets/uploads/donations/demo_photo_board_game.jpg','2026-05-20 18:24:51','Approved',NULL),(21,7,'Demo NCERT Book Bundle','NCERT books for classes 8 to 10 in readable condition.','Books','assets/uploads/donations/demo_photo_ncert_books.jpg','2026-05-20 18:24:51','Approved',NULL),(22,8,'Demo Lunch Box Set','Three clean lunch boxes with lids.','Other','assets/uploads/donations/demo_photo_lunch_box.jpg','2026-05-20 18:24:51','Pending',NULL),(23,9,'Demo Packaged Snacks Box','Sealed snack packets within expiry date.','Food','assets/uploads/donations/demo_photo_snacks_box.jpg','2026-05-20 18:24:51','Approved',NULL),(24,10,'Demo Mobile Charger','Working Android charger with cable.','Electronics','assets/uploads/donations/demo_photo_mobile_charger.jpg','2026-05-20 18:24:51','Approved',NULL),(25,11,'Demo Bedsheet Pair','Two washed bedsheets with simple design.','Clothes','assets/uploads/donations/demo_photo_bedsheet.jpg','2026-05-20 18:24:51','Approved',NULL),(26,12,'Demo Small Bookshelf','Compact bookshelf suitable for students.','Furniture','assets/uploads/donations/demo_photo_bookshelf.jpg','2026-05-20 18:24:51','Approved',NULL),(27,13,'Demo Drawing Kit','Crayons, sketch pens, and drawing sheets for children.','Toys','assets/uploads/donations/demo_photo_drawing_kit.jpg','2026-05-20 18:24:51','Pending',NULL),(28,1,'Demo English Grammar Guide','Grammar guide book useful for school students.','Books','assets/uploads/donations/demo_photo_grammar_book.jpg','2026-05-20 18:24:51','Approved',NULL);
/*!40000 ALTER TABLE `donation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donor`
--

DROP TABLE IF EXISTS `donor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donor` (
  `donorId` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `registerDate` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`donorId`),
  UNIQUE KEY `donor_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donor`
--

LOCK TABLES `donor` WRITE;
/*!40000 ALTER TABLE `donor` DISABLE KEYS */;
INSERT INTO `donor` VALUES (1,'Demo Donor','demo.donor01@nds.local','9811100101','Demo Donor Address, New Delhi','donor123','2026-05-19 16:09:25','Active'),(3,'Aarav Sharma','demo.donor02@nds.local','9811100202','Lajpat Nagar, New Delhi','donor123','2026-05-20 18:24:51','Active'),(4,'Priya Verma','demo.donor03@nds.local','9811100303','Rohini Sector 7, New Delhi','donor123','2026-05-20 18:24:51','Active'),(5,'Karan Mehta','demo.donor04@nds.local','9811100404','Dwarka Sector 10, New Delhi','donor123','2026-05-20 18:24:51','Active'),(6,'Neha Singh','demo.donor05@nds.local','9811100505','Karol Bagh, New Delhi','donor123','2026-05-20 18:24:51','Active'),(7,'Rohan Gupta','demo.donor06@nds.local','9811100606','Pitampura, New Delhi','donor123','2026-05-20 18:24:51','Active'),(8,'Simran Kaur','demo.donor07@nds.local','9811100707','Tilak Nagar, New Delhi','donor123','2026-05-20 18:24:51','Active'),(9,'Aditya Jain','demo.donor08@nds.local','9811100808','Janakpuri, New Delhi','donor123','2026-05-20 18:24:51','Active'),(10,'Meera Kapoor','demo.donor09@nds.local','9811100909','Saket, New Delhi','donor123','2026-05-20 18:24:51','Active'),(11,'Vivek Yadav','demo.donor10@nds.local','9811101010','Mayur Vihar, New Delhi','donor123','2026-05-20 18:24:51','Active'),(12,'Ananya Rao','demo.donor11@nds.local','9811101111','Green Park, New Delhi','donor123','2026-05-20 18:24:51','Active'),(13,'Nikhil Bansal','demo.donor12@nds.local','9811101212','Rajouri Garden, New Delhi','donor123','2026-05-20 18:24:51','Active');
/*!40000 ALTER TABLE `donor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receiver`
--

DROP TABLE IF EXISTS `receiver`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receiver` (
  `receiverId` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `registerDate` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`receiverId`),
  UNIQUE KEY `receiver_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receiver`
--

LOCK TABLES `receiver` WRITE;
/*!40000 ALTER TABLE `receiver` DISABLE KEYS */;
INSERT INTO `receiver` VALUES (1,'Demo Receiver','demo.receiver01@nds.local','9822200101','Demo Receiver Address, New Delhi','receiver123','2026-05-19 16:12:43','Active'),(4,'Riya Malhotra','demo.receiver02@nds.local','9822200202','Govindpuri, New Delhi','receiver123','2026-05-20 18:24:51','Active'),(5,'Kabir Khan','demo.receiver03@nds.local','9822200303','Okhla Phase 2, New Delhi','receiver123','2026-05-20 18:24:51','Active'),(6,'Pooja Chauhan','demo.receiver04@nds.local','9822200404','Uttam Nagar, New Delhi','receiver123','2026-05-20 18:24:51','Active'),(7,'Sahil Arora','demo.receiver05@nds.local','9822200505','Vasant Kunj, New Delhi','receiver123','2026-05-20 18:24:51','Active'),(8,'Tanya Sethi','demo.receiver06@nds.local','9822200606','Kalkaji, New Delhi','receiver123','2026-05-20 18:24:51','Active'),(9,'Mohit Batra','demo.receiver07@nds.local','9822200707','Patel Nagar, New Delhi','receiver123','2026-05-20 18:24:51','Active');
/*!40000 ALTER TABLE `receiver` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `request`
--

DROP TABLE IF EXISTS `request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `request` (
  `requestId` int(11) NOT NULL AUTO_INCREMENT,
  `donationId` int(11) NOT NULL,
  `receiverId` int(11) NOT NULL,
  `requestDate` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `adminRemark` text NOT NULL,
  PRIMARY KEY (`requestId`),
  KEY `donationId` (`donationId`),
  KEY `receiverId` (`receiverId`),
  CONSTRAINT `request_donation_fk` FOREIGN KEY (`donationId`) REFERENCES `donation` (`donationId`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `request_receiver_fk` FOREIGN KEY (`receiverId`) REFERENCES `receiver` (`receiverId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `request`
--

LOCK TABLES `request` WRITE;
/*!40000 ALTER TABLE `request` DISABLE KEYS */;
INSERT INTO `request` VALUES (4,12,1,'2026-05-20 18:24:51','Approved',''),(5,4,4,'2026-05-20 18:24:51','Pending',''),(6,5,5,'2026-05-20 18:24:51','Approved',''),(7,13,6,'2026-05-20 18:24:51','Rejected','Receiver already received a similar item recently.'),(8,15,7,'2026-05-20 18:24:51','Pending',''),(9,21,8,'2026-05-20 18:24:51','Rejected','Request reason was unclear. Please submit again with proper need details.');
/*!40000 ALTER TABLE `request` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-20 22:44:43




