/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 8.0.30 : Database - db_crud
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_crud` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_crud`;

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` text,
  `username` varchar(200) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `user` */

insert  into `user`(`id`,`nama`,`username`,`password`,`alamat`) values 
(6,'Andi Saputra','andi','andi123','Pekanbaru'),
(7,'Budi Santoso','budi','budi123','Kampar'),
(8,'Citra Lestari','citra','citra123','Bengkalis'),
(9,'Dedi Pratama','dedi','dedi123','Indragiri Hilir'),
(10,'Eka Putri','eka','eka123','Indragiri Hulu'),
(11,'Fajar Maulana','fajar','fajar123','Kepulauan Meranti'),
(12,'Gita Ananda','gita','gita123','Kuantan Singingi'),
(13,'Hendra Wijaya','hendra','hendra123','Pelalawan'),
(14,'Intan Permata','intan','intan123','Rokan Hilir'),
(15,'Joko Susilo','joko','joko123','Rokan Hulu'),
(16,'Kartika Dewi','kartika','kartika123','Siak'),
(17,'Lukman Hakim','lukman','lukman123','Dumai');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
