/*
SQLyog Ultimate v13.1.1 (64 bit)
MySQL - 8.0.30 : Database - sitemanapip_lokal
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`sitemanapip_lokal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `sitemanapip_lokal`;

/*Table structure for table `tbl_konfigurasi_db` */

DROP TABLE IF EXISTS `tbl_konfigurasi_db`;

CREATE TABLE `tbl_konfigurasi_db` (
  `id_konfigurasi` int NOT NULL AUTO_INCREMENT,
  `nama_module` varchar(50) DEFAULT NULL,
  `hostname` varchar(25) DEFAULT NULL,
  `username` varchar(30) DEFAULT NULL,
  `password` varchar(35) DEFAULT NULL,
  `database` varchar(35) DEFAULT NULL,
  PRIMARY KEY (`id_konfigurasi`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;

/*Data for the table `tbl_konfigurasi_db` */

insert  into `tbl_konfigurasi_db`(`id_konfigurasi`,`nama_module`,`hostname`,`username`,`password`,`database`) values 
(1,'sitemanapip','10.200.1.24:6033','sitemanapip36','!OafFd6aze]7YK4E','sitemanapip'),
(2,'local','localhost','root',NULL,'ci_mazer'),
(3,'permenperin','10.200.1.24:6033','e-permenperin36','(ij3*idI6l1ffYaZ','e_permenperin'),
(4,'sip_new','localhost','root',NULL,'db_sip_2025'),
(5,'spm_aklap','10.200.1.24:6033','sahabatakuntansi2025','oCJU!8fm0Ibr)veT','sahabatakutansi'),
(6,'mcsp','10.200.1.24:6033','mcsp_kpk','0W46kDJSMmKuYIAE','mcsp_kpk'),
(8,'wbs','10.200.1.24:6033','wbs36','h6i8SO0kH*@[KUmF','wbs'),
(9,'mcsp','localhost','root',NULL,'mcsp_kpk'),
(10,'sitemanapip_lokal','localhost','root',NULL,'sitemanapip');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
