-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
SET FOREIGN_KEY_CHECKS=0; -- Memastikan pengecekan foreign key dimatikan secara eksplisit
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for dine_in_qr
CREATE DATABASE IF NOT EXISTS `dine_in_qr` /*!40100 DEFAULT CHARACTER SET latin1 */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `dine_in_qr`;

-- Dumping structure for table dine_in_qr.menus
CREATE TABLE IF NOT EXISTS `menus` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `tenant_id` int NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  `menu_description` text,
  `price` int NOT NULL DEFAULT 0, -- PERBAIKAN: Tanda kurung (0) dihapus
  `menu_options` varchar(255) DEFAULT NULL COMMENT 'Pilihan varian dipisahkan dengan koma. Contoh: Pedas, Sedang, Tidak Pedas',
  `menu_pict` varchar(256) DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `menu_status` enum('Ready','Out of Stock') DEFAULT NULL,
  PRIMARY KEY (`id_menu`),
  KEY `FK_menus_tenants` (`tenant_id`),
  CONSTRAINT `FK_menus_tenants` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id_tenant`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.menus: ~4 rows (approximately)
REPLACE INTO `menus` (`id_menu`, `tenant_id`, `menu_name`, `menu_description`, `price`, `menu_options`, `menu_pict`, `qty`, `menu_status`) VALUES
	(1, 3, 'Kopi Gula Aren', 'Kopi Gula Aren', 10000, 'Normal Ice, Less Ice', 'menu_1783564188.jpeg', 50, 'Ready'),
	(2, 3, 'Americano Ice', '', 8000, 'Normal Ice, Less Ice', 'menu_1783569151.jpg', 20, 'Ready'),
	(4, 2, 'Mie Yamin', '', 12000, 'level 1, level 2, level 3', 'menu_1783654404.jpg', 15, 'Ready'),
	(5, 2, 'Pangsit Chili Oil', '', 10000, 'pedas, manis, asin', 'menu_1783654509.jpg', 48, 'Ready');

-- Dumping structure for table dine_in_qr.orders_master
CREATE TABLE IF NOT EXISTS `orders_master` (
  `id_order_master` int NOT NULL AUTO_INCREMENT,
  `order_name` varchar(100) NOT NULL,
  `order_phone` varchar(20) DEFAULT NULL,
  `order_type` enum('dine in','takeaway') NOT NULL,
  `order_price` int NOT NULL DEFAULT 0, -- PERBAIKAN: Tanda kurung (0) dihapus
  `pay_status` enum('not paid','paid','expired') NOT NULL DEFAULT 'not paid',
  `queue_num` varchar(10) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_notes` text,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id_order_master`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.orders_master: ~11 rows (approximately)
REPLACE INTO `orders_master` (`id_order_master`, `order_name`, `order_phone`, `order_type`, `order_price`, `pay_status`, `queue_num`, `payment_method`, `order_notes`, `created_at`) VALUES
	(2, 'hero', '1234', 'takeaway', 10000, 'paid', 'A-001', 'QRIS', '', '2026-07-09 02:29:47'),
	(3, 'akbar', '1234', 'dine in', 8000, 'paid', 'A-002', 'QRIS', '', '2026-07-09 02:36:05'),
	(4, 'hero', '1234', 'dine in', 18000, 'paid', 'A-003', 'QRIS', '', '2026-07-09 02:39:57'),
	(5, 'hero', '1234', 'takeaway', 10000, 'paid', 'A-004', 'QRIS', '', '2026-07-09 02:44:07'),
	(6, 'weda', '989898', 'takeaway', 8000, 'paid', 'A-001', 'QRIS', '', '2026-07-09 19:56:02'),
	(7, 'yanuar', '6666', 'dine in', 62000, 'paid', 'A-002', 'QRIS', '', '2026-07-09 20:49:16'),
	(8, 'budi', '3343534', 'dine in', 18000, 'paid', 'A-003', 'QRIS', '', '2026-07-09 21:26:45'),
	(9, 'eka', '098787898998', 'dine in', 22000, 'paid', 'A-004', 'QRIS', 'tambahin sambel', '2026-07-10 08:49:16'),
	(10, 'akbar', '989898', 'takeaway', 34000, 'paid', 'A-005', 'QRIS', '', '2026-07-10 09:21:23'),
	(11, 'joko', '098787898998', 'dine in', 22000, 'paid', 'A-006', 'QRIS', '', '2026-07-10 09:26:34'),
	(12, 'jeje', '6666', 'takeaway', 80000, 'paid', 'A-007', 'QRIS', '', '2026-07-10 09:40:32');

-- Dumping structure for table dine_in_qr.orders_tenant
CREATE TABLE IF NOT EXISTS `orders_tenant` (
  `id_sub_order` int NOT NULL AUTO_INCREMENT,
  `order_master_id` int NOT NULL,
  `tenant_id` int NOT NULL,
  `total_price` int NOT NULL,
  `order_status` enum('pending','on process','done','canceled','completed') NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id_sub_order`),
  KEY `FK_orders_tenant_orders_master` (`order_master_id`),
  KEY `FK_orders_tenant_tenants` (`tenant_id`),
  CONSTRAINT `FK_orders_tenant_orders_master` FOREIGN KEY (`order_master_id`) REFERENCES `orders_master` (`id_order_master`),
  CONSTRAINT `FK_orders_tenant_tenants` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id_tenant`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.orders_tenant: ~13 rows (approximately)
REPLACE INTO `orders_tenant` (`id_sub_order`, `order_master_id`, `tenant_id`, `total_price`, `order_status`, `created_at`) VALUES
	(1, 2, 3, 0, 'done', '2026-07-09 02:29:47'),
	(2, 3, 3, 0, 'on process', '2026-07-09 02:36:05'),
	(3, 4, 3, 0, 'on process', '2026-07-09 02:39:57'),
	(4, 5, 3, 0, 'pending', '2026-07-09 02:44:07'),
	(5, 6, 3, 8000, 'pending', '2026-07-09 19:56:02'),
	(6, 7, 2, 34000, 'completed', '2026-07-09 20:49:16'),
	(7, 7, 3, 28000, 'pending', '2026-07-09 20:49:16'),
	(8, 8, 2, 10000, 'completed', '2026-07-09 21:26:45'),
	(9, 8, 3, 8000, 'canceled', '2026-07-09 21:26:45'),
	(10, 9, 2, 22000, 'canceled', '2026-07-10 08:49:16'),
	(11, 10, 2, 34000, 'completed', '2026-07-10 09:21:23'),
	(12, 11, 2, 22000, 'completed', '2026-07-10 09:26:34'),
	(13, 12, 2, 80000, 'completed', '2026-07-10 09:40:32');

-- Dumping structure for table dine_in_qr.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `order_tenant_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `item_qty` int NOT NULL,
  `item_price` int NOT NULL,
  `order_remark` text NOT NULL,
  PRIMARY KEY (`id_item`),
  KEY `FK_order_items_orders_tenant` (`order_tenant_id`),
  KEY `FK_order_items_menus` (`menu_id`),
  CONSTRAINT `FK_order_items_menus` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id_menu`),
  CONSTRAINT `FK_order_items_orders_tenant` FOREIGN KEY (`order_tenant_id`) REFERENCES `orders_tenant` (`id_sub_order`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.order_items: ~14 rows (approximately)
REPLACE INTO `order_items` (`id_item`, `order_tenant_id`, `menu_id`, `item_qty`, `item_price`, `order_remark`) VALUES
	(1, 1, 1, 1, 10000, 'Less Ice'),
	(2, 2, 2, 1, 8000, 'Normal Ice'),
	(3, 3, 1, 1, 10000, 'Normal Ice'),
	(4, 3, 2, 1, 8000, 'Normal Ice'),
	(5, 4, 1, 1, 10000, 'Normal Ice'),
	(6, 5, 2, 1, 8000, 'Less Ice'),
	(7, 6, 4, 2, 12000, 'level 2'),
	(8, 6, 5, 1, 10000, 'asin'),
	(9, 7, 1, 2, 10000, 'Less Ice'),
	(10, 7, 2, 1, 8000, 'Normal Ice'),
	(11, 8, 5, 1, 10000, 'pedas'),
	(12, 9, 2, 1, 8000, 'Less Ice'),
	(13, 10, 4, 1, 12000, 'level 3'),
	(14, 10, 5, 1, 10000, 'asin'),
	(15, 11, 4, 2, 12000, 'level 2'),
	(16, 11, 5, 1, 10000, 'pedas'),
	(17, 12, 4, 1, 12000, 'level 2'),
	(18, 12, 5, 1, 10000, 'manis'),
	(19, 13, 4, 5, 12000, 'level 2'),
	(20, 13, 5, 2, 10000, 'manis');

-- Dumping structure for table dine_in_qr.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id_role` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.roles: ~3 rows (approximately)
REPLACE INTO `roles` (`id_role`, `role_name`, `created_at`) VALUES
	(1, 'Super Admin', '2026-06-30 17:58:35'),
	(2, 'Admin Gacoan', '2026-06-30 17:59:04'),
	(3, 'Admin Kopken', '2026-06-30 17:59:27');

-- Dumping structure for table dine_in_qr.role_sidebar_access
CREATE TABLE IF NOT EXISTS `role_sidebar_access` (
  `role_id` int NOT NULL,
  `sidebar_id` int NOT NULL,
  PRIMARY KEY (`role_id`,`sidebar_id`),
  KEY `FK_access_sidebar` (`sidebar_id`),
  CONSTRAINT `FK_access_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id_role`) ON DELETE CASCADE,
  CONSTRAINT `FK_access_sidebar` FOREIGN KEY (`sidebar_id`) REFERENCES `sidebar_menus` (`id_sidebar`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.role_sidebar_access: ~19 rows (approximately)
REPLACE INTO `role_sidebar_access` (`role_id`, `sidebar_id`) VALUES
	(1, 1),
	(1, 2),
	(1, 3),
	(1, 4),
	(1, 5),
	(1, 6),
	(1, 13),
	(2, 14),
	(2, 15),
	(2, 16),
	(2, 17),
	(2, 18),
	(2, 19),
	(3, 14),
	(3, 15),
	(3, 16),
	(3, 17),
	(3, 18),
	(3, 19);

-- Dumping structure for table dine_in_qr.sidebar_menus
CREATE TABLE IF NOT EXISTS `sidebar_menus` (
  `id_sidebar` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `is_heading` tinyint(1) NOT NULL DEFAULT '0',
  `order_no` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_sidebar`),
  KEY `FK_sidebar_menus_parent` (`parent_id`),
  CONSTRAINT `FK_sidebar_menus_parent` FOREIGN KEY (`parent_id`) REFERENCES `sidebar_menus` (`id_sidebar`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.sidebar_menus: ~13 rows (approximately)
REPLACE INTO `sidebar_menus` (`id_sidebar`, `title`, `url`, `icon`, `parent_id`, `is_heading`, `order_no`) VALUES
	(1, 'Dashboard Admin', 'admin/dashboard', 'fe fe-home', NULL, 0, 1),
	(2, 'Data Master', '#', 'fe fe-codesandbox', NULL, 0, 3),
	(3, 'Manajemen Tenant', 'admin/tenant', 'fe fe-grid', 2, 0, 4),
	(4, 'Manajemen Pengguna', 'admin/user', 'fe fe-user', 2, 0, 5),
	(5, 'Management', '#', NULL, NULL, 1, 2),
	(6, 'Manajemen Menu', 'admin/menus', NULL, 2, 0, 6),
	(13, 'Manajemen Role', 'admin/roles', 'fe fe-file', 2, 0, 7),
	(14, 'Dashboard Tenant', 'tenant/index', 'fe fe-home', NULL, 0, 8),
	(15, 'Operasional', '#', '', NULL, 1, 9),
	(16, 'Pesanan Masuk', 'tenant/orders', 'fe fe-activity', NULL, 0, 10),
	(17, 'Riwayat Pesanan', 'tenant/orders/history', 'fe fe-clock', NULL, 0, 11),
	(18, 'Manajemen Produk', '#', '', NULL, 1, 12),
	(19, 'Kelola Menu Makanan', 'tenant/menus', 'fe fe-shopping-bag', NULL, 0, 13);

-- Dumping structure for table dine_in_qr.tenants
CREATE TABLE IF NOT EXISTS `tenants` (
  `id_tenant` int NOT NULL AUTO_INCREMENT,
  `name_tenant` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `slug_tenant` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `status` enum('active','disabled') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id_tenant`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.tenants: ~2 rows (approximately)
REPLACE INTO `tenants` (`id_tenant`, `name_tenant`, `slug_tenant`, `status`, `created_at`) VALUES
	(2, 'Mie Gacoan', 'mie-gacoan', 'active', '2026-07-06 09:32:18'),
	(3, 'Kopi Kenangan', 'kopi-kenangan', 'active', '2026-07-06 09:32:36');

-- Dumping structure for table dine_in_qr.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(125) NOT NULL,
  `role_id` int DEFAULT NULL,
  `tenant_id` int DEFAULT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id_user`),
  KEY `FK_users_roles` (`role_id`),
  KEY `FK_users_tenants` (`tenant_id`),
  CONSTRAINT `FK_users_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id_role`),
  CONSTRAINT `FK_users_tenants` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id_tenant`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- Dumping data for table dine_in_qr.users: ~3 rows (approximately)
REPLACE INTO `users` (`id_user`, `username`, `password`, `email`, `role_id`, `tenant_id`, `is_active`, `created_at`, `updated_at`) VALUES
	(2, 'superadmin', '$2y$10$4o7vMj1xwukf7ljG0VT1Ie9XFlZS/Gt/encMhTg3gw0owK9dVUbCS', 'superadmin@email.com', 1, NULL, 1, '2026-07-04 10:00:47', '0000-00-00 00:00:00'),
	(4, 'heromoto.picture', '$2y$10$eMsI6AGGW3RRw3FsJJdQauI99qPKNukM5FWUm/.NDsMshBGDe/R12', 'heromoto@heromoto.com', 3, 3, 1, '2026-07-06 19:10:53', '0000-00-00 00:00:00'),
	(5, 'johndue', '$2y$10$zaZ4zU.oOeKh.D.9W/L2nOCkekOeQix7YiSwHnTbe3SEw/83My9Ae', 'johndue@gmail.com', 2, 2, 1, '2026-07-08 21:08:45', '0000-00-00 00:00:00');

SET FOREIGN_KEY_CHECKS=1; -- Mengaktifkan kembali pengecekan foreign key setelah selesai
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;