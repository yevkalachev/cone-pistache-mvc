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
INSERT INTO `customer_profiles` VALUES (1,NULL,NULL,NULL,NULL,7,NULL),(2,NULL,NULL,NULL,NULL,8,NULL),(3,NULL,NULL,NULL,NULL,9,NULL),(4,'514-555-0123','123, rue Exemple','H2L 5E8','1995-05-15',10,1),(5,NULL,NULL,NULL,NULL,11,NULL),(6,'5149240986','810 Amherst app.# 05','H2L 5O8','2026-12-14',1,1);
/*!40000 ALTER TABLE `customer_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
INSERT INTO `favorites` VALUES ('2026-12-11 12:10:29',1,8),('2026-12-13 19:15:37',1,14),('2026-12-14 11:10:22',9,13),('2026-12-11 10:12:41',10,14);
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'CMD-001','Payée','2026-12-14 11:36:12',11,1),(2,'CMD-002','Annulée','2026-12-14 11:36:12',11,2),(3,'CMD-003','Payée','2026-12-14 11:36:12',2,4);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,4.50,'Glace à la pistache','Pistache',1),(2,4.00,'Glace au chocolat','Chocolat',1),(3,3.50,'Glace à la vanille','Vanille',2),(4,4.00,'Glace au chocolat','Chocolat',2),(5,4.50,'Glace au chocolat','Chocolat',4),(11,4.50,'Glace aux fraises','Fraise',7),(12,4.50,'Glace aux framboises','Framboise',7),(13,5.00,'Glace aux bleuets','Bleuet',7),(14,4.50,'Glace au caramel salé','Caramel',8),(15,5.00,'Glace au café','Café',8),(16,4.00,'Glace à la vanille','Vanille',8),(17,5.00,'Sorbet à la mangue','Mangue',9),(18,4.50,'Sorbet au citron','Citron',9),(19,4.50,'Glace aux fraises','Fraise',9),(20,4.50,'Glace aux framboises','Framboise',10),(21,4.00,'Glace aux fraises','Fraise',10),(22,5.00,'Glace aux bleuets','Bleuet',10),(23,4.50,'Sorbet au citron','Citron',11),(24,5.00,'Sorbet à la mangue','Mangue',11),(25,4.50,'Glace à la menthe','Menthe',11),(26,4.50,'Glace à la menthe','Menthe',12),(27,4.50,'Glace au chocolat','Chocolat',12),(28,4.00,'Glace à la vanille','Vanille',12),(29,5.00,'Glace au café','Café',13),(30,4.50,'Glace au chocolat','Chocolat',13),(31,4.50,'Glace au caramel salé','Caramel',13),(32,5.00,'Glace aux bleuets','Bleuet',14),(33,4.50,'Glace aux framboises','Framboise',14),(34,4.50,'Glace aux fraises','Fraise',14);
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `product_has_orders`
--

LOCK TABLES `product_has_orders` WRITE;
/*!40000 ALTER TABLE `product_has_orders` DISABLE KEYS */;
INSERT INTO `product_has_orders` VALUES (1,1,2,4.50),(2,1,1,4.00),(3,2,1,3.50),(4,2,2,4.00),(5,3,2,4.50);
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
INSERT INTO `shop_images` VALUES (15,'/public/images/chocolat.jpg',1,4),(16,'/public/images/pistache.jpg',1,1),(17,'/public/images/vanille.jpg',1,2),(21,'/public/images/caramel.jpg',1,8),(22,'/public/images/Intérieur.jpg',2,8),(23,'/public/images/Extérieur.jpg',3,8),(24,'/public/images/mangue.jpg',1,9),(25,'/public/images/Intérieur.jpg',2,9),(26,'/public/images/Extérieur.jpg',3,9),(27,'/public/images/framboise.jpg',1,10),(28,'/public/images/Intérieur.jpg',2,10),(29,'/public/images/Extérieur.jpg',3,10),(30,'/public/images/citron.jpg',1,11),(31,'/public/images/Intérieur.jpg',2,11),(32,'/public/images/Extérieur.jpg',3,11),(33,'/public/images/menthe.jpg',1,12),(34,'/public/images/Intérieur.jpg',2,12),(35,'/public/images/Extérieur.jpg',3,12),(36,'/public/images/cafe.jpg',1,13),(37,'/public/images/Intérieur.jpg',2,13),(38,'/public/images/Extérieur.jpg',3,13),(42,'/public/images/Intérieur.jpg',2,1),(43,'/public/images/Extérieur.jpg',3,1),(44,'/public/images/Intérieur.jpg',2,2),(45,'/public/images/Extérieur.jpg',3,2),(46,'/public/images/Intérieur.jpg',2,4),(47,'/public/images/Extérieur.jpg',3,4),(51,'/public/images/fraise.jpg',1,7),(52,'/public/images/Intérieur.jpg',2,7),(53,'/public/images/Extérieur.jpg',3,7),(60,'/public/images/bleuet.jpg',1,14),(61,'/public/images/Intérieur.jpg',2,14),(62,'https://www.eis-perfecto.de/wp-content/uploads/2024/04/Rainbow-Dash-Milcheis-Rezept-1536x865.jpg',3,14);
/*!40000 ALTER TABLE `shop_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `shops`
--

LOCK TABLES `shops` WRITE;
/*!40000 ALTER TABLE `shops` DISABLE KEYS */;
INSERT INTO `shops` VALUES (1,'Crèmerie Pistache','Une crèmerie artisanale spécialisée dans les glaces à la pistache et au chocolat.','123 rue Ontario','',NULL,NULL,'2026-12-02 19:00:20','2026-12-10 17:32:42',1,1),(2,'Crèmerie Vanille','Des glaces pour toute la famille.','456 rue Sherbrooke','',NULL,NULL,'2026-12-02 19:00:20','2026-12-10 17:33:16',1,1),(4,'Crèmerie Chocolat','Une crèmerie spécialisée dans les glaces au chocolat.','789 rue Saint-Denis','H2J 2L1',NULL,NULL,'2026-12-08 18:26:50','2026-12-10 17:32:00',1,1),(7,'Crèmerie Fraise','Une crèmerie artisanale spécialisée dans les glaces aux fraises et aux fruits frais.','150 boulevard des Laurentides','L7N 1A1',NULL,NULL,'2026-12-10 12:36:17','2026-12-10 18:47:42',1,2),(8,'Crèmerie Caramel','Une crèmerie artisanale proposant des glaces au caramel salé, au café et à la vanille.','250 boulevard Saint-Martin','H7M 1Y1',NULL,NULL,'2026-12-10 12:38:24','2026-12-10 12:38:24',1,2),(9,'Crèmerie Mangue','Une crèmerie spécialisée dans les glaces tropicales et les sorbets aux fruits frais.','180 rue Saint-Charles','J4H 1C6',NULL,NULL,'2026-12-10 12:40:45','2026-12-10 12:40:45',1,3),(10,'Crèmerie Framboise','Une crèmerie artisanale proposant des glaces aux framboises, aux fraises et aux bleuets.','320 rue Rachel Est','H2J 2J1',NULL,NULL,'2026-12-10 12:42:20','2026-12-10 12:42:20',1,1),(11,'Crèmerie Citron','Une crèmerie spécialisée dans les sorbets rafraîchissants au citron et aux fruits tropicaux.','420 rue Saint-Laurent','J4H 1M1',NULL,NULL,'2026-12-10 12:44:03','2026-12-10 12:44:03',1,3),(12,'Crèmerie Menthe','Une crèmerie artisanale proposant des glaces à la menthe, au chocolat et à la vanille.','350 boulevard de la Concorde','H7G 2E5',NULL,NULL,'2026-12-10 12:45:38','2026-12-10 12:45:38',1,2),(13,'Crèmerie Café','Une crèmerie artisanale spécialisée dans les glaces au café, au chocolat et au caramel salé.','520 rue Saint-Denis','H2J 2L5',NULL,NULL,'2026-12-10 12:47:19','2026-12-10 12:47:19',1,1),(14,'Bleuet','jh;lhjklh','l;;\'k','J4H 1H3',NULL,NULL,'2026-12-10 12:48:40','2026-12-11 17:05:18',1,4);
/*!40000 ALTER TABLE `shops` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Jean','Tremblay','jean@example.com','$2y$12$huUpwjfAnQ31YHjUopEkouxn9y7Z54Voklf7udXbyfQB4gBRcJU2a','owner','2026-12-02 18:54:13','2026-12-02 18:54:13'),(2,'Marie','Dubois','marie@example.com','$2y$12$huUpwjfAnQ31YHjUopEkouxn9y7Z54Voklf7udXbyfQB4gBRcJU2a','customer','2026-12-02 18:54:13','2026-12-02 18:54:13'),(5,'Pierre','Martin','pierre@email.com','$2y$10$ImmPESt2ICBfqqmv08y62.uubnJLPp3P20nkyaHR9J4Eug2G5viDe','customer','2026-12-02 22:09:26','2026-12-02 22:09:26'),(6,'Sophie','Laurent','sophie@email.com','$2y$10$THE06CPY.gVkUt7xpft1M.uyac91n28Ie4DOZYNxIzYwUKts5llhu','customer','2026-12-02 22:21:39','2026-12-02 22:21:39'),(7,'Sophie','Tremblay','sophie@example.com','$2y$10$Jv8o2PHqn1fDA0C/SDctEOOEkEo25VVhzewNp535sLEcAAYpYj58O','customer','2026-12-02 22:27:27','2026-12-02 22:27:27'),(8,'Paul','Martin','paul.test@example.com','$2y$10$TbPW.dKr/0m95mor07bdM.gR8zoOU8NSKKWiyr9nDqm7q2w55obZW','customer','2026-12-03 09:16:45','2026-12-03 09:16:45'),(9,'Julie','Dubois','julie.test@example.com','$2y$10$UgehQPF6UTjJrDvGjvguu.Z2pSzyDLprw5bJiSbU7f/oyY1aQjfPi','customer','2026-12-03 09:44:35','2026-12-03 09:44:35'),(10,'Sophia','Tremblay','sophia.test@example.com','$2y$10$mkEcBu30bOrHuiOWeb.SvefX.8eHqvSm9IoY1aUItE8qLaMalwWUe','customer','2026-12-03 10:44:47','2026-12-03 10:44:47'),(11,'yev','kalachev','yev@email.com','$2y$10$aOeRfjYfwbl.E8iOSEL8YugBXKCQQ3L9E39ffqUzHCqcnRI5bOjsy','customer','2026-12-04 11:14:07','2026-12-04 11:14:07');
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

-- Dump completed on 2026-12-14 13:09:31
