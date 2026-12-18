CREATE DATABASE  IF NOT EXISTS `cone_cafe` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `cone_cafe`;
-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: cone_cafe
-- ------------------------------------------------------
-- Server version	8.4.7

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `province_id` int unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `province_id` (`province_id`),
  CONSTRAINT `cities_ibfk_1` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,8,'Montréal'),(2,8,'Québec'),(3,8,'Laval'),(4,8,'Longueuil'),(5,8,'Gatineau'),(6,7,'Toronto'),(7,7,'Ottawa'),(8,2,'Vancouver'),(9,1,'Calgary'),(10,1,'Edmonton'),(11,4,'Winnipeg'),(12,6,'Halifax'),(13,5,'Moncton'),(14,9,'Regina'),(15,3,'Charlottetown'),(16,10,'Saint-Jean'),(17,11,'Yellowknife'),(18,12,'Iqaluit'),(19,13,'Whitehorse');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_profiles`
--

DROP TABLE IF EXISTS `customer_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_profiles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `city_id` int unsigned NOT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `city_id` (`city_id`),
  CONSTRAINT `customer_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `customer_profiles_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_profiles`
--

LOCK TABLES `customer_profiles` WRITE;
/*!40000 ALTER TABLE `customer_profiles` DISABLE KEYS */;
INSERT INTO `customer_profiles` VALUES (1,1,'514 514 5114','123 Rue Exemple','1987-06-02',1,'HHH 1H1'),(3,3,'514 111 1111','N/A','2000-01-01',1,'N/A'),(5,5,'514 514 5114','123 rua Exmaple','2026-12-04',13,'H3S 2T5');
/*!40000 ALTER TABLE `customer_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `user_id` int unsigned NOT NULL,
  `shop_id` int unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`shop_id`),
  KEY `shop_id` (`shop_id`),
  CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` VALUES (1,2,'2026-12-17 22:55:14'),(5,2,'2026-12-17 23:03:29');
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  PRIMARY KEY (`order_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `order_items_chk_1` CHECK ((`quantity` >= 1)),
  CONSTRAINT `order_items_chk_2` CHECK ((`unit_price` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,3,7,3.50),(1,4,3,5.50),(1,5,7,10.00),(1,7,4,2.00),(2,6,2,4.50),(3,5,1,10.00),(4,3,1,3.50),(4,4,2,5.50),(4,5,1,10.00),(4,7,1,2.00),(5,6,1,4.50),(6,7,1,2.00),(7,7,1,2.00),(8,3,1,3.50),(8,4,2,5.50),(8,5,2,10.00),(8,7,1,2.00),(9,6,5,4.50),(10,3,1,3.50),(10,4,1,5.50),(10,5,1,10.00),(10,7,1,2.00),(11,6,1,4.50),(12,6,1,4.50),(13,6,2,4.50),(14,3,1,3.50),(14,4,1,5.50),(14,7,1,2.00),(15,3,1,3.50),(15,5,1,10.00),(15,7,1,2.00),(16,3,1,3.50),(16,7,1,2.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,1,'CONE-75c6a17f02da4bdc','payee','2026-12-15 20:34:50'),(2,1,'CONE-d5555194d54bdb9d','payee','2026-12-15 20:34:50'),(3,1,'CONE-6cb73169729f0af1','payee','2026-12-15 20:42:04'),(4,1,'CONE-451b9dcae3225b39','payee','2026-12-15 20:45:59'),(5,1,'CONE-a5ffe676b7dbc1cd','payee','2026-12-15 20:45:59'),(6,1,'CONE-0cd7a3935f07287d','payee','2026-12-15 20:46:27'),(7,1,'CONE-b481de1c86848d85','payee','2026-12-15 20:48:42'),(8,1,'CONE-b4a6577780','payee','2026-12-16 14:51:01'),(9,1,'CONE-4c4b708896','payee','2026-12-17 22:27:55'),(10,1,'CONE-13623c7eb2','payee','2026-12-17 23:04:42'),(11,1,'CONE-102a00cfcc','payee','2026-12-17 23:04:42'),(12,1,'CONE-7d386c9abb','payee','2026-12-18 00:03:32'),(13,1,'CONE-9e631bc0ee','payee','2026-12-18 00:04:19'),(14,1,'CONE-81dee3ddf4','payee','2026-12-18 00:04:19'),(15,1,'CONE-b9f9e72443','payee','2026-12-18 00:09:03'),(16,1,'CONE-d7ed3bc15f','payee','2026-12-18 00:10:30');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` int unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `shop_id` (`shop_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`),
  CONSTRAINT `products_chk_1` CHECK ((`price` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,'Crème Açaí',10.00,0),(2,2,'Açaí Bowl',10.00,0),(3,2,'Açaí Cone',3.50,1),(4,2,'Coupe Glacée au Açaí',5.50,1),(5,2,'AÇAÍ Bowl',10.00,1),(6,6,'Coupe Glacée au Chocolat',4.50,1),(7,2,'Cone Vanilla',2.00,1);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` VALUES (1,'Alberta','AB'),(2,'Colombie-Britannique','BC'),(3,'Île-du-Prince-Édouard','PE'),(4,'Manitoba','MB'),(5,'Nouveau-Brunswick','NB'),(6,'Nouvelle-Écosse','NS'),(7,'Ontario','ON'),(8,'Québec','QC'),(9,'Saskatchewan','SK'),(10,'Terre-Neuve-et-Labrador','NL'),(11,'Territoires du Nord-Ouest','NT'),(12,'Nunavut','NU'),(13,'Yukon','YT');
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `user_id` int unsigned NOT NULL,
  `shop_id` int unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`shop_id`),
  KEY `shop_id` (`shop_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`),
  CONSTRAINT `reviews_chk_1` CHECK ((`rating` between 1 and 5)),
  CONSTRAINT `reviews_chk_2` CHECK ((char_length(trim(`comment`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,2,4,'Bon!','2026-12-17 19:35:44'),(1,4,5,'Très bon!','2026-12-17 22:06:41'),(1,5,5,'Très bon l\'açaí bowl!','2026-12-17 21:53:00');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shop_images`
--

DROP TABLE IF EXISTS `shop_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shop_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` int unsigned NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `position` tinyint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shop_id` (`shop_id`,`position`),
  CONSTRAINT `shop_images_ibfk_1` FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`),
  CONSTRAINT `shop_images_chk_1` CHECK ((`position` between 1 and 3))
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shop_images`
--

LOCK TABLES `shop_images` WRITE;
/*!40000 ALTER TABLE `shop_images` DISABLE KEYS */;
INSERT INTO `shop_images` VALUES (1,1,'images/shops/461e2923e2536fd963577bf90696f548.jpg',1),(2,1,'images/shops/7e28c9f84dbfa70129359e7d1e0f2859.jpg',2),(3,1,'images/shops/f79be7071365ce2592981cb123abf9b7.jpg',3),(5,2,'images/shops/b2ef4f41831e6ba61e434e3e47f7deca.jpg',2),(11,3,'images/shops/36dfdd7489dc07ce9980c48e2695b0e0.jpg',1),(13,4,'images/shops/e2eb4e278d16d8c59e6df4652df1a1ad.jpg',2),(14,4,'images/shops/edd474bd84781168b5979b2a6c4aa5a1.jpg',3),(16,5,'images/shops/2ebec45fefb4e65b6bc9e5ba60f4a967.jpg',2),(17,5,'images/shops/617134e37df7522b65f1665d1810a410.jpg',3),(18,6,'images/shops/3dd48fe2d30fb5c98bfe4a52e40318a7.jpg',1),(19,6,'images/shops/2a9d61cdb124a0c00ae724bc14d0aa56.jpg',3),(20,7,'images/shops/177c971047f966fe7b01a7e9db595b6c.jpg',1),(21,7,'images/shops/22865f7647e643099d8072d8ff258fb4.jpg',3),(22,5,'images/shops/0cb326b0ee7f4a3afca696daed4492af.jpg',1),(23,4,'images/shops/6b510ffdfff81f2f12c70c9ab13ec035.jpg',1),(25,2,'images/shops/e38a1672089b4e056b3007451202a1f7.jpg',1),(26,2,'images/shops/fce57a7389986c2851b10db551e41042.jpg',3);
/*!40000 ALTER TABLE `shop_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shops`
--

DROP TABLE IF EXISTS `shops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shops` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `owner_id` int unsigned NOT NULL,
  `city_id` int unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text,
  `address` varchar(255) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `latitude` decimal(9,6) DEFAULT NULL,
  `longitude` decimal(9,6) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  KEY `city_id` (`city_id`),
  CONSTRAINT `shops_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`),
  CONSTRAINT `shops_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shops`
--

LOCK TABLES `shops` WRITE;
/*!40000 ALTER TABLE `shops` DISABLE KEYS */;
INSERT INTO `shops` VALUES (1,5,1,'Flurry Crèmerie','Crémerie independante dediée à copier les McFlurry\'s du McDO','123 Rue Exemple','HHH 111',NULL,NULL,'2026-12-08 20:18:39','2026-12-09 18:30:43',0),(2,5,4,'AÇAItérie','Crèmerie specialisé en produits faits avec de l\'Açaí.','123 rue do Pará','HHH 111',NULL,NULL,'2026-12-08 21:11:05','2026-12-09 00:34:37',1),(3,5,1,'La Lune Sucrée','Petite crèmerie artisanale au charme rétro, La Lune Sucrée propose des crèmes glacées maison, des sundaes généreux et des saveurs originales. Son ambiance chaleureuse et ses couleurs pastel en font un endroit idéal pour une pause gourmande.','1285, rue des Étoiles','H2J 3B2',NULL,NULL,'2026-12-09 23:45:25','2026-12-09 23:45:25',1),(4,5,2,'Les Délices glacés','Les Délices glacés est une crèmerie artisanale au décor chaleureux et coloré. Elle propose une grande variété de crèmes glacées, de gelatos et de sorbets aux fruits. Ses cornets généreux et ses garnitures gourmandes sauront plaire aux petits comme aux grands.','245, rue du Petit Renard','G1R 4P5',NULL,NULL,'2026-12-09 23:51:02','2026-12-09 23:51:02',1),(5,5,5,'Açaí des Jardins','Açaí des Jardins propose des bols d’açaí garnis de fruits frais, de granola et de noix, ainsi qu’une sélection de gelatos artisanaux. Dans un décor verdoyant et accueillant, cette crèmerie offre une expérience rafraîchissante aux amateurs de saveurs fruitées et exotiques.','245, rue des Jardins','G1R 4P5',NULL,NULL,'2026-12-09 23:52:24','2026-12-09 23:52:24',1),(6,5,3,'Crèmerie du Parc','Située dans un quartier paisible et verdoyant, la Crèmerie du Parc accueille ses visiteurs dans une ambiance conviviale. Elle propose un vaste choix de crèmes glacées artisanales, de cornets gaufrés et de garnitures variées. Sa petite terrasse est idéale pour profiter des belles journées d’été.','870, boulevard du Parc','H7N 2L8',NULL,NULL,'2026-12-09 23:53:29','2026-12-09 23:56:28',1),(7,5,5,'La Banquise Sucrée','','315, rue des Hirondelles','J1H 4C7',NULL,NULL,'2026-12-09 23:54:57','2026-12-09 23:55:52',0);
/*!40000 ALTER TABLE `shops` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `users_chk_1` CHECK ((`role` in (_utf8mb4'client',_utf8mb4'proprietaire',_utf8mb4'admin')))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Jeann','Tremblay','jeann@example.com','$2y$10$p6aDBaAETiFNamzJAhi5Ve1t8Y85pRg23tcIqWbHHHlF.HNUXi3S.','client','2026-11-30 23:26:38','2026-12-02 09:27:06',1),(3,'01','Admin','admin@example.com','$2y$10$/t/WuTNIR9TGp2eei9RBKe1bp6dJo/n5.YSacETteOW/w5SQipAvi','admin','2026-12-01 19:59:12','2026-12-01 19:59:40',1),(4,'Compte','supprimé','deleted_4','','proprietaire','2026-12-06 16:01:57','2026-12-06 16:02:30',0),(5,'Count','Nosfy','nosfy@example.com','$2y$10$WPr2r2TMDetlo2u0WWqJFOSJFvUJaQ71fK1zB/KYfcB9n66GgUSze','proprietaire','2026-12-06 16:04:48','2026-12-06 16:04:48',1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18  0:19:10
