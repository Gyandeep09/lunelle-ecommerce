-- MySQL dump 10.13  Distrib 8.2.0, for Win64 (x86_64)
--
-- Host: localhost    Database: lunelle_ecommerce
-- ------------------------------------------------------
-- Server version	8.2.0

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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','123456');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_posts`
--

DROP TABLE IF EXISTS `blog_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `excerpt` text,
  `content` text,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_posts`
--

LOCK TABLES `blog_posts` WRITE;
/*!40000 ALTER TABLE `blog_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `blog_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `brand_id` int NOT NULL AUTO_INCREMENT,
  `brand_name` varchar(100) NOT NULL,
  PRIMARY KEY (`brand_id`),
  UNIQUE KEY `brand_name` (`brand_name`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Zara'),(2,'H&M'),(3,'Roadster'),(4,'Nike'),(5,'Adidas'),(6,'Uniqlo'),(7,'Tommy Hilfiger'),(8,'Savana'),(9,'The Indian Garage Co'),(10,'Seiko'),(11,'ARZONAI');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `quantity` int DEFAULT '1',
  PRIMARY KEY (`cart_id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart`
--

LOCK TABLES `cart` WRITE;
/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
INSERT INTO `cart` VALUES (46,2,12,'10',2),(45,1,4,'L',7),(44,1,4,'S',2),(43,1,4,'M',4),(42,1,5,'S',1),(40,1,15,'One Size',6),(41,1,12,'7',9);
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`category_id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Men','men',NULL),(2,NULL,'Women','women',NULL),(3,NULL,'Kids','kids',NULL),(5,NULL,'Accessories','accessories',NULL),(6,1,'T-Shirts','men-tshirts',NULL),(7,1,'Casual Shirts','men-casual-shirts',NULL),(8,1,'Formal Shirts','men-formal-shirts',NULL),(9,1,'Sweatshirts','men-sweatshirts',NULL),(10,1,'Jackets','men-jackets',NULL),(11,1,'Jeans','men-jeans',NULL),(12,1,'Casual Trousers','men-casual-trousers',NULL),(13,1,'Formal Trousers','men-formal-trousers',NULL),(14,1,'Shorts','men-shorts',NULL),(15,2,'Kurtas & Suits','women-kurtas',NULL),(16,2,'Sarees','women-sarees',NULL),(17,2,'Ethnic Wear','women-ethnic',NULL),(18,2,'Dresses','women-dresses',NULL),(19,2,'Tops','women-tops',NULL),(20,2,'Jeans & Jeggings','women-jeans',NULL),(21,100,'Casual Shoes','men-casual-shoes',NULL),(22,100,'Sports Shoes','men-sports-shoes',NULL),(23,100,'Formal Shoes','men-formal-shoes',NULL),(24,100,'Flats','women-flats',NULL),(25,100,'Heels','women-heels',NULL),(26,3,'Boys Clothing','kids-boys',NULL),(27,3,'Girls Clothing','kids-girls',NULL),(28,3,'Infants','kids-infants',NULL),(29,100,'Kids Footwear','kids-footwear',NULL),(30,3,'School Supplies','kids-school',NULL),(31,5,'Watches','acc-watches',NULL),(32,5,'Bags & Backpacks','acc-bags',NULL),(33,5,'Belts & Wallets','acc-belts',NULL),(34,5,'Jewellery','acc-jewellery',NULL),(35,5,'Sunglasses','acc-sunglasses',NULL),(103,NULL,'Summer Collection','summer-collection',NULL),(102,NULL,'Winter Collection','winter-collection',NULL),(44,1,'Shirts','',NULL),(45,1,'T-Shirts','',NULL),(46,1,'Jeans','',NULL),(47,1,'Trousers','',NULL),(48,2,'Dresses','',NULL),(49,2,'Tops','',NULL),(50,2,'Ethnic Wear','',NULL),(51,3,'Toys','',NULL),(52,3,'Infant Wear','',NULL),(53,4,'Watches','',NULL),(54,4,'Handbags','',NULL),(101,NULL,'Summer Collection','summer-collection',NULL),(100,NULL,'Footwear','footwear',NULL),(59,1,'Shirts','',NULL),(60,1,'T-Shirts','',NULL),(61,1,'Jeans','',NULL),(62,1,'Trousers','',NULL),(63,2,'Dresses','',NULL),(64,2,'Tops','',NULL),(65,2,'Ethnic Wear','',NULL),(66,3,'Toys','',NULL),(67,3,'Infant Wear','',NULL),(68,4,'Watches','',NULL),(69,4,'Handbags','',NULL),(104,NULL,'Winter Collection','winter-collection',NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `coupon_id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `discount_type` enum('percent','flat') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT '0.00',
  `expiry_date` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`coupon_id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME50','flat',50.00,500.00,'2030-12-31',1),(2,'SAVE10','percent',10.00,1000.00,'2030-12-31',1);
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `item_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`item_id`),
  KEY `order_id` (`order_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,'Floral Cuban Collar Short Sleeve Shirt','L',899.00,1,899.00),(2,2,6,'Aqua Blue Long Sleeve','L',1023.00,1,1023.00),(3,3,6,'Aqua Blue Long Sleeve','L',1023.00,1,1023.00),(4,3,7,'Padded Long Sleeve','M',1800.00,1,1800.00),(5,3,7,'Padded Long Sleeve','S',1800.00,1,1800.00),(6,4,8,'Wide Jeggings','M',1600.00,1,1600.00),(7,5,14,'Seiko Prospex','One Size',45000.00,1,45000.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_requests`
--

DROP TABLE IF EXISTS `order_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_requests` (
  `request_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `request_type` enum('Cancel','Return','Exchange') NOT NULL,
  `reason_subject` varchar(100) NOT NULL,
  `reason_details` text,
  `request_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_requests`
--

LOCK TABLES `order_requests` WRITE;
/*!40000 ALTER TABLE `order_requests` DISABLE KEYS */;
INSERT INTO `order_requests` VALUES (1,3,1,'Cancel','Defective Product','aere','Approved','2026-01-01 09:34:44'),(2,5,1,'Cancel','Size issue','sdvsdvbsd','Approved','2026-01-03 02:28:34');
/*!40000 ALTER TABLE `order_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `address_id` int DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `shipping_fee` decimal(10,2) DEFAULT '0.00',
  `tax_amount` decimal(10,2) DEFAULT '0.00',
  `final_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `order_status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  KEY `address_id` (`address_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-6955E9C82A4C9',1,1,899.00,0.00,50.00,44.95,993.95,'COD','Pending','Cancelled','2026-01-01 03:28:08'),(2,'ORD-6955EF714EF4F',1,2,920.70,0.00,50.00,0.00,990.70,'NetBanking','Paid','Delivered','2026-01-01 03:52:17'),(3,'ORD-69562DB67AC65',1,3,4160.70,0.00,0.00,0.00,4180.70,'Card','Paid','Cancelled','2026-01-01 08:17:58'),(4,'ORD-69563D75C3C8D',1,6,1600.00,0.00,0.00,80.00,1680.00,'COD','Pending','Cancelled','2026-01-01 09:25:09'),(5,'ORD-69579CD500204',1,7,45000.00,0.00,0.00,2250.00,47250.00,'COD','Pending','Cancelled','2026-01-02 10:24:21');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otp_verifications`
--

DROP TABLE IF EXISTS `otp_verifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `otp_verifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `identifier` varchar(100) DEFAULT NULL,
  `otp_code` varchar(10) DEFAULT NULL,
  `expiry_time` datetime DEFAULT NULL,
  `is_used` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_verifications`
--

LOCK TABLES `otp_verifications` WRITE;
/*!40000 ALTER TABLE `otp_verifications` DISABLE KEYS */;
INSERT INTO `otp_verifications` VALUES (1,'gyandeepdehingia00@gmail.com','315077','2026-01-01 08:17:06',1),(2,'gyandeepdehingia00@gmail.com','161964','2026-01-01 08:18:49',1),(3,'8453992833','910533','2026-01-01 08:19:16',1),(4,'gyandeepdehingia00@gmail.com','515182','2026-01-01 08:20:54',1),(5,'gyandeepdehingia00@gmail.com','485935','2026-01-01 10:48:47',1),(6,'gyandeepdehingia00@gmail.com','434118','2026-01-01 12:29:04',1),(7,'gyandeepdehingia00@gmail.com','479721','2026-01-02 13:13:25',1),(8,'gyandeepdehingia00@gmail.com','373914','2026-01-03 07:55:19',1),(9,'gyandeepdehingia00@gmail.com','556944','2026-01-04 12:27:22',1),(10,'9864874820','130636','2026-01-26 17:04:14',1);
/*!40000 ALTER TABLE `otp_verifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `page_id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`page_id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (5,'delivery','Delivery Information','<h3>Delivery Info</h3><p>We deliver nationwide...</p>','2026-01-01 08:07:00'),(6,'privacy',' Privacy Policy - Lunelle','<!DOCTYPE html>\r\n<html lang=\"en\">\r\n<head>\r\n<meta charset=\"UTF-8\">\r\n<title>Lunelle </title>\r\n<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\r\n\r\n<style>\r\n    body {\r\n        margin: 0;\r\n        font-family: \"Inter\", \"Segoe UI\", sans-serif;\r\n        background: #f7f8fc;\r\n        color: #1f2937;\r\n    }\r\n\r\n    .header {\r\n        padding: 60px 20px;\r\n        text-align: center;\r\n        background: linear-gradient(135deg, #ede9fe, #f7f8fc);\r\n    }\r\n\r\n    .header h1 {\r\n        font-size: 40px;\r\n        margin-bottom: 6px;\r\n        color: #4c1d95;\r\n    }\r\n\r\n    .header p {\r\n        font-size: 14px;\r\n        color: #6b7280;\r\n    }\r\n\r\n    .container {\r\n        max-width: 1100px;\r\n        margin: auto;\r\n        padding: 40px 20px;\r\n        display: grid;\r\n        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));\r\n        gap: 24px;\r\n    }\r\n\r\n    .card {\r\n        background: #ffffff;\r\n        border-radius: 16px;\r\n        padding: 26px;\r\n        box-shadow: 0 10px 25px rgba(0,0,0,0.06);\r\n        transition: all 0.25s ease;\r\n        border: 1px solid #e5e7eb;\r\n    }\r\n\r\n    .card:hover {\r\n        transform: translateY(-6px);\r\n        box-shadow: 0 16px 35px rgba(0,0,0,0.1);\r\n    }\r\n\r\n    .card h2 {\r\n        font-size: 18px;\r\n        margin-bottom: 12px;\r\n        color: #5b21b6;\r\n    }\r\n\r\n    .card ul {\r\n        padding-left: 18px;\r\n        font-size: 14px;\r\n        color: #374151;\r\n    }\r\n\r\n    .card li {\r\n        margin-bottom: 8px;\r\n    }\r\n\r\n    .footer {\r\n        text-align: center;\r\n        padding: 28px 20px;\r\n        font-size: 13px;\r\n        color: #6b7280;\r\n        border-top: 1px solid #e5e7eb;\r\n        background: #ffffff;\r\n    }\r\n\r\n    @media (max-width: 500px) {\r\n        .header h1 {\r\n            font-size: 28px;\r\n        }\r\n    }\r\n</style>\r\n</head>\r\n\r\n<body>\r\n\r\n<div class=\"header\">\r\n    <h1>Lunelle - Your Fashion Store</h1>\r\n</div>\r\n\r\n<div class=\"container\">\r\n\r\n    <div class=\"card\">\r\n        <h2>What We Collect</h2>\r\n        <ul>\r\n            <li>Name, email & phone number</li>\r\n            <li>Shipping & billing address</li>\r\n            <li>Orders & transaction data</li>\r\n        </ul>\r\n    </div>\r\n\r\n    <div class=\"card\">\r\n        <h2>How We Use Data</h2>\r\n        <ul>\r\n            <li>Process orders & payments</li>\r\n            <li>Manage user accounts</li>\r\n            <li>Customer support</li>\r\n        </ul>\r\n    </div>\r\n\r\n    <div class=\"card\">\r\n        <h2>Security</h2>\r\n        <ul>\r\n            <li>Encrypted passwords</li>\r\n            <li>Secure payment gateways</li>\r\n            <li>Fraud prevention systems</li>\r\n        </ul>\r\n    </div>\r\n\r\n    <div class=\"card\">\r\n        <h2>Cookies</h2>\r\n        <ul>\r\n            <li>Login & checkout support</li>\r\n            <li>Improve site performance</li>\r\n            <li>Personalized experience</li>\r\n        </ul>\r\n    </div>\r\n\r\n    <div class=\"card\">\r\n        <h2>Your Rights</h2>\r\n        <ul>\r\n            <li>Access & update information</li>\r\n            <li>Delete your account</li>\r\n            <li>Opt-out of marketing</li>\r\n        </ul>\r\n    </div>\r\n\r\n    <div class=\"card\">\r\n        <h2>Contact</h2>\r\n        <ul>\r\n            <li>Email: support@lunelle.com</li>\r\n            <li>Phone: +91-XXXXXXXXXX</li>\r\n            <li>Service for 18+ users</li>\r\n        </ul>\r\n    </div>\r\n\r\n</div>\r\n\r\n<div class=\"footer\">\r\n    © 2026 Lunelle. All rights reserved.\r\n</div>\r\n\r\n</body>\r\n</html>\r\n','2026-01-01 08:14:58'),(7,'terms','Terms & Conditions','<h3>Terms</h3><p>Standard terms apply...</p>','2026-01-01 08:07:00'),(8,'help','Help Center','<h3>Help</h3><p>Contact us for support...</p>','2026-01-01 08:07:00');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `image_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`image_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,12,'image/products/1767345994_g0_AIR+JORDAN+1+MID+SE+(GS) (4).avif'),(2,12,'image/products/1767345994_g1_AIR+JORDAN+1+MID+SE+(GS) (3).avif'),(3,12,'image/products/1767345994_g2_AIR+JORDAN+1+MID+SE+(GS) (2).avif'),(4,12,'image/products/1767345994_g3_AIR+JORDAN+1+MID+SE+(GS) (1).avif'),(5,15,'image/products/1767406986_g0_51wqpIkFTML._SX679_.jpg'),(6,15,'image/products/1767406986_g1_5175meF9-xL._SX679_.jpg'),(7,15,'image/products/1767406986_g2_51oTKX6UVCL._SX569_.jpg'),(8,15,'image/products/1767406986_g3_61D9Wou2JOL._SX679_.jpg');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `discount_percent` int DEFAULT '0',
  `image_main` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `stock_quantity` int DEFAULT '0',
  `season` enum('Summer','Winter','All') DEFAULT 'All',
  `is_bogo` tinyint(1) DEFAULT '0' COMMENT '1=Buy 1 Get 1 Free',
  `available_sizes` varchar(255) DEFAULT NULL COMMENT 'Comma separated sizes e.g. S,M,L',
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,7,'Uniqlo','Floral Cuban Collar Short Sleeve Shirt','Amazing Shirt, Beautifully crafted, Italian stitched',899.00,15,'image/products/1767177695_f1.jpg','2025-12-31 10:41:35',0,'All',0,NULL),(2,7,'Uniqlo','Savanah Cuban Collar Short Sleeve Shirt','Amazing, Wndeww;cm',899.00,15,'image/products/1767177763_f2.jpg','2025-12-31 10:42:43',0,'All',0,NULL),(3,7,'Uniqlo','Cherry Blossom Cuban Collar','fewfewfw',899.00,15,'image/products/1767177817_f4.jpg','2025-12-31 10:43:37',0,'All',0,NULL),(4,7,'Uniqlo','Herbal roses Cuban Collar','ewcqewqce',899.00,15,'image/products/1767177860_f3.jpg','2025-12-31 10:44:20',0,'All',0,NULL),(5,7,'Uniqlo','Linen Cuban Collar','dewdwed',899.00,15,'image/products/1767177905_f5.jpg','2025-12-31 10:45:05',0,'All',0,NULL),(6,8,'Zara','Aqua Blue Long Sleeve','trhrthtrh',1023.00,10,'image/products/1767178326_n1.jpg','2025-12-31 10:52:06',0,'All',0,NULL),(12,21,'Nike','Air Jordan 1 Mid SE','This special-edition mid-top AJ1 comes through with serious sparkle. Soft suede and sturdy denim mix with pops of pink and a sequin Swoosh logo for fun style you can wear every day.\r\n\r\n\r\nColour Shown: Cobalt Bliss/White/Pink Glow\r\nStyle: HQ1999-400\r\nCountry/Region of Origin: Indonesia',8260.00,12,'image/products/1767345994_main_AIR+JORDAN+1+MID+SE+(GS).avif','2026-01-02 09:26:34',12,'All',0,NULL),(10,10,'The Indian Garage Co','Full Sleeve Solid Men Jacket (Olive)','Everyday essential apparel Premium fabric quality Smart casual men’s fashion Durable all-day wear Trendy streetwear style Comfortable fit design Long-lasting denim quality Modern wardrobe staples Stylish men’s outfits Tailored contemporary look good quality clothes premium clothes premium clothing Shop Men Winter Jacket',1449.00,0,'image/products/1767341866_compress_0222-jkt47-1-olive__3.jpg','2026-01-02 08:17:46',32,'Winter',0,''),(15,35,'ARZONAI','Polaroid Sunglasses (Black & Brown) (Pack of 2)','\"Arzonai is committed to provide high quality fashionable and trendy shades or sunglasses. All Arzonai sunglasses are made using top notch materials. Arzonai unisex sunglasses are ideal for getting a charge out of the daylight, travelling, driving, fishing or shopping. Show your unique and top of the line i.e high-end taste with these mens/womens sunglasses. What\'s more, these shades for men/women are light weighted to enable you long time wearing without fatigue. Arzonai eyewear designed to help protect the eyes from excessive sunlight. Arzonai sunglasses originally invented to reduce distracting glare and allow more comfortable viewing in bright light. Arzonai sunglasses consist of a pair of light-filtering lenses and a frame to hold them in place. The vast majority of lenses are made of colorized plastic, such as polycarbonate. However, glass is still employed for high quality. There are two key elements to consider regarding sunglasses design, fashion and function. In the last few decades sunglasses have become a high fashion item, and the current design process reflects this status. Whether you are on your way to work or travelling abroad with family, lifestyle accessory like Sunglasses help to add a touch of sophistication and class to your otherwise mundane and regular daily wear. When it all comes down to it, eye catchy sunglasses and intricately designed and finished timepieces are what separate you from the rest.\"\r\n\r\n',1499.00,80,'image/products/1767406986_51Lw0cgPQxL._SX679_.jpg','2026-01-03 02:23:06',25,'All',1,'');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_chk_1` CHECK (((`rating` >= 1) and (`rating` <= 5)))
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,6,1,3,'Thui','2026-01-01 09:40:07');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int NOT NULL,
  `shipping_charge` decimal(10,2) DEFAULT '50.00',
  `free_shipping_threshold` decimal(10,2) DEFAULT '1000.00',
  `tax_rate` decimal(5,2) DEFAULT '5.00',
  `platform_fee` decimal(10,2) DEFAULT '20.00',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,50.00,1000.00,5.00,20.00);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_addresses`
--

DROP TABLE IF EXISTS `user_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_addresses` (
  `address_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `address_line1` text,
  `address_line2` text,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `type` enum('Home','Work') DEFAULT 'Home',
  `is_default` tinyint(1) DEFAULT '0',
  `address_line_1` text,
  `address_line_2` text,
  PRIMARY KEY (`address_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_addresses`
--

LOCK TABLES `user_addresses` WRITE;
/*!40000 ALTER TABLE `user_addresses` DISABLE KEYS */;
INSERT INTO `user_addresses` VALUES (7,1,'Gyandeep Dehingia','09864874820','786191',NULL,NULL,NULL,NULL,'Home',0,'Vill: Tipomia, P.O: Bokuloni Chariali','fvefververv, Dibrugarh, Assam');
/*!40000 ALTER TABLE `user_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Gyandeep Dehingia','gyandeepdehingia00@gmail.com','8453992833',25,'Male','2026-01-01 02:37:16'),(2,'Ankur Sada','','9864874820',21,'Male','2026-01-26 11:24:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlist` (
  `wishlist_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `folder_id` int DEFAULT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`wishlist_id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  KEY `folder_id` (`folder_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES (1,1,7,NULL,'2026-01-01 05:13:10'),(3,1,5,3,'2026-01-01 05:28:24'),(6,1,4,2,'2026-01-02 09:59:39'),(5,1,6,2,'2026-01-01 05:41:25'),(7,1,12,4,'2026-01-04 06:49:55'),(8,1,15,NULL,'2026-01-04 08:33:01');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist_folders`
--

DROP TABLE IF EXISTS `wishlist_folders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlist_folders` (
  `folder_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `folder_name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`folder_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist_folders`
--

LOCK TABLES `wishlist_folders` WRITE;
/*!40000 ALTER TABLE `wishlist_folders` DISABLE KEYS */;
INSERT INTO `wishlist_folders` VALUES (2,1,'Her Collection','2026-01-03 07:55:06'),(3,1,'His Collection','2026-01-03 07:55:20'),(4,1,'My Collection','2026-01-03 08:55:16');
/*!40000 ALTER TABLE `wishlist_folders` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-11 21:26:48
