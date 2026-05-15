-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for isdn_system
CREATE DATABASE IF NOT EXISTS `isdn_system` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `isdn_system`;

-- Dumping structure for table isdn_system.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.categories: ~4 rows (approximately)
DELETE FROM `categories`;
INSERT INTO `categories` (`category_id`, `name`) VALUES
	(1, 'Packaged Foods'),
	(2, 'Beverages'),
	(3, 'Home Cleaning'),
	(4, 'Personal Care');

-- Dumping structure for table isdn_system.deliveries
CREATE TABLE IF NOT EXISTS `deliveries` (
  `delivery_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `current_lat` decimal(10,8) DEFAULT NULL,
  `current_lng` decimal(11,8) DEFAULT NULL,
  `progress_pct` int(11) DEFAULT 0,
  PRIMARY KEY (`delivery_id`),
  KEY `order_id` (`order_id`),
  KEY `driver_id` (`driver_id`),
  CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `deliveries_ibfk_2` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.deliveries: ~1 rows (approximately)
DELETE FROM `deliveries`;
INSERT INTO `deliveries` (`delivery_id`, `order_id`, `driver_id`, `driver_name`, `status`, `current_lat`, `current_lng`, `progress_pct`) VALUES
	(1, 1, 1, 'Saman Kumara', 'Delivered', 6.85710000, 79.87120000, 100);

-- Dumping structure for table isdn_system.drivers
CREATE TABLE IF NOT EXISTS `drivers` (
  `driver_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `vehicle_no` varchar(20) DEFAULT NULL,
  `logistics_manager_id` int(11) DEFAULT NULL,
  `status` enum('Available','On Duty','Offline') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`driver_id`),
  KEY `logistics_manager_id` (`logistics_manager_id`),
  CONSTRAINT `drivers_ibfk_1` FOREIGN KEY (`logistics_manager_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.drivers: ~3 rows (approximately)
DELETE FROM `drivers`;
INSERT INTO `drivers` (`driver_id`, `name`, `contact`, `vehicle_no`, `logistics_manager_id`, `status`, `created_at`) VALUES
	(1, 'Saman Kumara', '0771234567', 'WP BC-1234', 3, 'Available', '2026-01-17 05:32:02'),
	(2, 'Sunil Perera', '0772345678', 'CP BC-5678', 3, 'Available', '2026-01-17 05:32:02'),
	(3, 'Kamal Silva', '0773456789', 'SP BC-9012', 3, 'Available', '2026-01-17 05:32:02');

-- Dumping structure for table isdn_system.inventory
CREATE TABLE IF NOT EXISTS `inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` varchar(10) DEFAULT NULL,
  `rdc_id` varchar(10) DEFAULT NULL,
  `stock_on_hand` int(11) DEFAULT 0,
  `stock_allocated` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id` (`product_id`,`rdc_id`),
  KEY `rdc_id` (`rdc_id`),
  CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`),
  CONSTRAINT `inventory_ibfk_2` FOREIGN KEY (`rdc_id`) REFERENCES `rdcs` (`rdc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.inventory: ~30 rows (approximately)
DELETE FROM `inventory`;
INSERT INTO `inventory` (`id`, `product_id`, `rdc_id`, `stock_on_hand`, `stock_allocated`) VALUES
	(1, 'p1', 'rdc-n', 293, 27),
	(2, 'p1', 'rdc-s', 284, 19),
	(3, 'p1', 'rdc-e', 64, 20),
	(4, 'p1', 'rdc-w', 332, 34),
	(5, 'p1', 'rdc-c', 722, 15),
	(6, 'p2', 'rdc-n', 421, 5),
	(7, 'p2', 'rdc-s', 416, 36),
	(8, 'p2', 'rdc-e', 102, 1),
	(9, 'p2', 'rdc-w', 460, 37),
	(10, 'p2', 'rdc-c', 86, 50),
	(11, 'p3', 'rdc-n', 111, 41),
	(12, 'p3', 'rdc-s', 218, 46),
	(13, 'p3', 'rdc-e', 449, 49),
	(14, 'p3', 'rdc-w', 480, 35),
	(15, 'p3', 'rdc-c', 361, 18),
	(16, 'p4', 'rdc-n', 290, 35),
	(17, 'p4', 'rdc-s', 374, 15),
	(18, 'p4', 'rdc-e', 402, 15),
	(19, 'p4', 'rdc-w', 496, 31),
	(20, 'p4', 'rdc-c', 297, 16),
	(21, 'p5', 'rdc-n', 341, 5),
	(22, 'p5', 'rdc-s', 343, 12),
	(23, 'p5', 'rdc-e', 202, 21),
	(24, 'p5', 'rdc-w', 161, 45),
	(25, 'p5', 'rdc-c', 57, 44),
	(26, 'p6', 'rdc-n', 473, 12),
	(27, 'p6', 'rdc-s', 127, 42),
	(28, 'p6', 'rdc-e', 151, 9),
	(29, 'p6', 'rdc-w', 361, 8),
	(30, 'p6', 'rdc-c', 449, 30);

-- Dumping structure for table isdn_system.invoices
CREATE TABLE IF NOT EXISTS `invoices` (
  `invoice_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('Unpaid','Paid','Overdue') DEFAULT 'Unpaid',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`invoice_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.invoices: ~1 rows (approximately)
DELETE FROM `invoices`;
INSERT INTO `invoices` (`invoice_id`, `order_id`, `amount`, `status`, `due_date`, `created_at`) VALUES
	(1, 1, 14400.00, 'Paid', '2026-01-25', '2026-01-18 02:41:41');

-- Dumping structure for table isdn_system.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `rdc_id` varchar(10) DEFAULT NULL,
  `status` enum('Awaiting Payment','Pending','Processing','Dispatched','In Transit','Delivered','Cancelled') DEFAULT 'Awaiting Payment',
  `total_amount` decimal(12,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `estimated_delivery` date DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `customer_id` (`customer_id`),
  KEY `rdc_id` (`rdc_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`rdc_id`) REFERENCES `rdcs` (`rdc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.orders: ~1 rows (approximately)
DELETE FROM `orders`;
INSERT INTO `orders` (`order_id`, `customer_id`, `rdc_id`, `status`, `total_amount`, `order_date`, `estimated_delivery`) VALUES
	(1, 1, 'rdc-c', 'Delivered', 14400.00, '2026-01-18 02:41:41', NULL);

-- Dumping structure for table isdn_system.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `product_id` varchar(10) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.order_items: ~1 rows (approximately)
DELETE FROM `order_items`;
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`) VALUES
	(1, 1, 'p1', 12, 1200.00);

-- Dumping structure for table isdn_system.products
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` varchar(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.products: ~6 rows (approximately)
DELETE FROM `products`;
INSERT INTO `products` (`product_id`, `name`, `category_id`, `price`, `image_url`, `description`) VALUES
	('p1', 'Premium Basmati Rice', 1, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', ''),
	('p2', 'Organic Coconut Oil', 1, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', ''),
	('p3', 'Ceylon Black Tea', 2, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', ''),
	('p4', 'Natural Mineral Water', 2, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', ''),
	('p5', 'Eco Dishwash Liquid', 3, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', ''),
	('p6', 'Herbal Toothpaste', 4, 1200.00, 'https://imgs.search.brave.com/HhOaZ22QxyRAE_bLHq_EfKXz2WlAVr3Vp9zlJZXXc44/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/c2h1dHRlcnN0b2Nr/LmNvbS9pbWFnZS1w/aG90by93aGl0ZS1y/aWNlLXNhY2stYmFn/LWlzb2xhdGVkLTI2/MG53LTcwOTE0NzAw/OS5qcGc', '');

-- Dumping structure for table isdn_system.promotions
CREATE TABLE IF NOT EXISTS `promotions` (
  `promo_id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `discount_pct` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` enum('Active','Expired','Disabled') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`promo_id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.promotions: ~0 rows (approximately)
DELETE FROM `promotions`;

-- Dumping structure for table isdn_system.rdcs
CREATE TABLE IF NOT EXISTS `rdcs` (
  `rdc_id` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `region` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`rdc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.rdcs: ~5 rows (approximately)
DELETE FROM `rdcs`;
INSERT INTO `rdcs` (`rdc_id`, `name`, `region`, `address`) VALUES
	('rdc-c', 'Central RDC (HQ)', 'Central', 'HQ Towers, Kandy'),
	('rdc-e', 'Eastern RDC', 'East', '789 Eastern Ave, Trincomalee'),
	('rdc-n', 'Northern RDC', 'North', '123 Northern St, Jaffna'),
	('rdc-s', 'Southern RDC', 'South', '456 Southern Rd, Galle'),
	('rdc-w', 'Western RDC', 'West', '101 Western Blvd, Colombo');

-- Dumping structure for table isdn_system.stock_transfers
CREATE TABLE IF NOT EXISTS `stock_transfers` (
  `transfer_id` int(11) NOT NULL AUTO_INCREMENT,
  `from_rdc_id` varchar(10) DEFAULT NULL,
  `to_rdc_id` varchar(10) DEFAULT NULL,
  `product_id` varchar(10) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('Requested','Approved','In Transit','Completed','Cancelled') DEFAULT 'Requested',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`transfer_id`),
  KEY `from_rdc_id` (`from_rdc_id`),
  KEY `to_rdc_id` (`to_rdc_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `stock_transfers_ibfk_1` FOREIGN KEY (`from_rdc_id`) REFERENCES `rdcs` (`rdc_id`),
  CONSTRAINT `stock_transfers_ibfk_2` FOREIGN KEY (`to_rdc_id`) REFERENCES `rdcs` (`rdc_id`),
  CONSTRAINT `stock_transfers_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.stock_transfers: ~0 rows (approximately)
DELETE FROM `stock_transfers`;

-- Dumping structure for table isdn_system.users
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('CUSTOMER','RDC_STAFF','LOGISTICS','HEAD_OFFICE') NOT NULL,
  `rdc_id` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  KEY `rdc_id` (`rdc_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`rdc_id`) REFERENCES `rdcs` (`rdc_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.users: ~4 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `rdc_id`, `created_at`) VALUES
  (1, 'Example Customer', 'customer@isdn.lk', '$2y$10$gLeYmY2B4D.uKRhTij0qHuzFcoXOXYkNIxX1XOhPvsnhOskHW5j82', 'CUSTOMER', NULL, '2026-01-17 05:32:02'),
  (2, 'RDC Manager', 'rdc@isdn.lk', '$2y$10$5PZEDY5sxZ1IWqalV41Hvu3S6bBteDMEavbNxjfL9wVHz/GR82KNK', 'RDC_STAFF', 'rdc-c', '2026-01-17 05:32:02'),
  (3, 'Logistics Lead', 'logistics@isdn.lk', '$2y$10$PZVnph0PHl2cO966U.FjjeGstdwN2SVc1sm10vkB.Czm4I6CLBHla', 'LOGISTICS', NULL, '2026-01-17 05:32:02'),
  (4, 'HO Executive', 'ho@isdn.lk', '$2y$10$XPIebX7ICvyUfujEiyIUuOqrwl9fGNCTyR0lyHAtA3sfcz8thB1mO', 'HEAD_OFFICE', NULL, '2026-01-17 05:32:02');

-- Dumping structure for table isdn_system.vendors
CREATE TABLE IF NOT EXISTS `vendors` (
  `vendor_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  PRIMARY KEY (`vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table isdn_system.vendors: ~3 rows (approximately)
DELETE FROM `vendors`;
INSERT INTO `vendors` (`vendor_id`, `name`, `category`, `contact_person`, `email`, `rating`) VALUES
	(1, 'Ceylon Foods Ltd', 'Packaged Foods', 'Bandara', 'info@ceylonfoods.lk', 4.8),
	(2, 'Pure Sip Beverages', 'Beverages', 'Jayasinghe', 'pure@sip.lk', 4.5),
	(3, 'EcoClean Industries', 'Home Cleaning', 'Fernando', 'contact@ecoclean.lk', 4.2);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
