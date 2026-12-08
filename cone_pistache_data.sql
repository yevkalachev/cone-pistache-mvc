-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: cone_pistache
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
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,'Montréal',1),(2,'Laval',1),(3,'Longueuil',1),(4,'Toronto',2),(5,'Ottawa',2),(6,'Hamilton',2);
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `customer_profiles`
--

LOCK TABLES `customer_profiles` WRITE;
/*!40000 ALTER TABLE `customer_profiles` DISABLE KEYS */;
INSERT INTO `customer_profiles` VALUES (1,NULL,NULL,NULL,NULL,7,NULL),(2,NULL,NULL,NULL,NULL,8,NULL),(3,NULL,NULL,NULL,NULL,9,NULL),(4,NULL,NULL,NULL,NULL,10,NULL),(5,NULL,NULL,NULL,NULL,11,NULL);
/*!40000 ALTER TABLE `customer_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `product_has_orders`
--

LOCK TABLES `product_has_orders` WRITE;
/*!40000 ALTER TABLE `product_has_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_has_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `provinces`
--

LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` VALUES (1,'Québec','QC'),(2,'Ontario','ON');
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,4,'Très bonnes glaces artisanales.','2026-12-02 19:04:18',2,1),(2,5,'Excellent service et délicieuses glaces.','2026-12-02 19:04:18',2,2);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `shop_images`
--

LOCK TABLES `shop_images` WRITE;
/*!40000 ALTER TABLE `shop_images` DISABLE KEYS */;
INSERT INTO `shop_images` VALUES (1,'/public/images/pistache.jpg',1,1),(2,'/public/images/vanille.jpg',1,2);
/*!40000 ALTER TABLE `shop_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `shops`
--

LOCK TABLES `shops` WRITE;
/*!40000 ALTER TABLE `shops` DISABLE KEYS */;
INSERT INTO `shops` VALUES (1,'Crèmerie Pistache','Une crèmerie artisanale.','123 rue Ontario',NULL,NULL,NULL,'2026-12-02 19:00:20','2026-12-02 19:00:20',1,1),(2,'Crèmerie Vanille','Des glaces pour toute la famille.','456 rue Sherbrooke',NULL,NULL,NULL,'2026-12-02 19:00:20','2026-12-02 19:00:20',1,1);
/*!40000 ALTER TABLE `shops` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Jean','Tremblay','jean@example.com','$2y$12$huUpwjfAnQ31YHjUopEkouxn9y7Z54Voklf7udXbyfQB4gBRcJU2a','owner','2026-12-02 18:54:13','2026-12-02 18:54:13'),(2,'Marie','Dubois','marie@example.com','$2y$12$huUpwjfAnQ31YHjUopEkouxn9y7Z54Voklf7udXbyfQB4gBRcJU2a','customer','2026-12-02 18:54:13','2026-12-02 18:54:13'),(5,'Pierre','Martin','pierre@email.com','$2y$10$ImmPESt2ICBfqqmv08y62.uubnJLPp3P20nkyaHR9J4Eug2G5viDe','customer','2026-12-02 22:09:26','2026-12-02 22:09:26'),(6,'Sophie','Laurent','sophie@email.com','$2y$10$THE06CPY.gVkUt7xpft1M.uyac91n28Ie4DOZYNxIzYwUKts5llhu','customer','2026-12-02 22:21:39','2026-12-02 22:21:39'),(7,'Sophie','Tremblay','sophie@example.com','$2y$10$Jv8o2PHqn1fDA0C/SDctEOOEkEo25VVhzewNp535sLEcAAYpYj58O','customer','2026-12-02 22:27:27','2026-12-02 22:27:27'),(8,'Paul','Martin','paul.test@example.com','$2y$10$TbPW.dKr/0m95mor07bdM.gR8zoOU8NSKKWiyr9nDqm7q2w55obZW','customer','2026-12-03 09:16:45','2026-12-03 09:16:45'),(9,'Julie','Dubois','julie.test@example.com','$2y$10$UgehQPF6UTjJrDvGjvguu.Z2pSzyDLprw5bJiSbU7f/oyY1aQjfPi','customer','2026-12-03 09:44:35','2026-12-03 09:44:35'),(10,'Sophie','Martin','sophie.test@example.com','$2y$10$mkEcBu30bOrHuiOWeb.SvefX.8eHqvSm9IoY1aUItE8qLaMalwWUe','customer','2026-12-03 10:44:47','2026-12-03 10:44:47'),(11,'yev','kalachev','yev@email.com','$2y$10$aOeRfjYfwbl.E8iOSEL8YugBXKCQQ3L9E39ffqUzHCqcnRI5bOjsy','customer','2026-12-04 11:14:07','2026-12-04 11:14:07');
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

-- Dump completed on 2026-12-08 18:15:05
