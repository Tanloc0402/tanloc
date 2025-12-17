-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 10, 2025 at 10:35 AM
-- Server version: 9.1.0
-- PHP Version: 8.4.0

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phone_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(191) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Điện thoại', 'dien-thoai'),
(4, 'Tai nghe có dây', '-ai-nghe-c-d-y'),
(5, 'Tai nghe Bluetooth', '-ai-nghe-luetooth');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_city` varchar(50) NOT NULL,
  `notes` text,
  `total` bigint NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `customer_city`, `notes`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Triết', 'caenavon4869@gmail.com', '0779633112', 'adsasđsdsa', 'TPHCM', 'sdffssfd', 18990000, 'pending', '2025-12-09 15:55:46', '2025-12-09 15:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int NOT NULL,
  `price` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK-orderitems-products` (`product_id`),
  KEY `FK-orderitems-orders` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`) VALUES
(1, 1, 6, 'Xiaomi 15T Pro', 1, 18990000);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `stock` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `FK-product-category` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `price`, `image`, `description`, `stock`) VALUES
(1, 1, 'iPhone 16 Pro Max', 'iphone-16-pro-max', 35990000.00, 'iphone-16-pro-max.jpg', 'Chip A18 Pro, camera 48MP', 50),
(2, 1, 'Samsung Galaxy S25 Ultra', 'samsung-s25-ultra', 32990000.00, 'sam25u.jpg', 'Camera 200MP', 30),
(4, 1, 'Oppo Find X8 Pro', 'oppo-find-x8-pro', 28990000.00, 'oppo.jpg', 'Chip Dimensity 9400, camera Hasselblad, sạc 80W', 40),
(5, 1, 'OPPO Find X9', 'oppo-find-x9', 32990000.00, 'oppofindx9.jpg', 'Chip Snapdragon 8 Elite, camera Hasselblad, sạc 100W', 35),
(6, 1, 'Xiaomi 15T Pro', 'xiaomi-15t-pro', 18990000.00, 'xiaomi15tpro.jpg', 'Chip Dimensity 9400+, màn hình 144Hz, sạc 120W', 50),
(7, 1, 'iPhone 17', 'i-hone-17', 19990000.00, 'iphone17.jpg', 'Chip A19 Bionic, màn hình ProMotion 120Hz, camera 48MP', 45),
(8, 1, 'Samsung Galaxy Z Flip 7', 'samsung-z-flip-7', 25990000.00, 'samsungz7f.jpg', 'Màn hình gập 3.4 inch, Snapdragon 8 Gen 2, thiết kế nhỏ gọn', 30),
(10, 4, 'Apple EarPods', '-pple-ar-ods', 590000.00, '1765335120_AppleEarPods.jpg', 'Tai nghe chính hãng Apple', 10),
(11, 5, 'Huawei Freeclip', '-uawei-reeclip', 2990000.00, '1765335276_1765083618_huweifreeclip.jpg', 'Slim, motivated and reasonable', 5),
(12, 4, 'JBLTune310C', '-une310-', 390000.00, '1765336500_JBLTune310C.jpg', '', 4),
(13, 4, 'KZ EDX Pro', '-ro', 340000.00, '1765336531_KZEDXPro.jpg', '', 5),
(14, 1, 'Samsung EO_IC100', '-amsung-100', 290000.00, '1765336555_SamsungEO_IC100.jpg', '', 3),
(15, 4, 'SonyMDR-EX155AP', '-ony---155-', 370000.00, '1765336580_SonyMDR-EX155AP.jpg', '', 7),
(16, 5, 'Sony wh-ch520', '-ony-wh-ch520', 990000.00, '1765336659_tai-nghe-chup-tai-sony-wh-ch520-_2_.jpg', '', 4),
(17, 5, 'JBL Wave Buds 2', '-ave-uds-2', 1590000.00, '1765336719_tai-nghe-khong-day-jbl-wave-buds-2-_14_.jpg', '', 5),
(18, 5, 'Huawei Freebuds SE 4 (ANC)', '-uawei-reebuds-4-', 890000.00, '1765336806_tai-nghe-bluetooth-true-wireless-huawei-freebuds-se-4-spa.jpg', '', 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(3, 'Admin', 'admin@gmail.com', '$2y$12$Org6M8EEkcVGWDS2Yz0QXOxB1iO0MxPhGKLeerECtDm64YvXYzo26', 'admin');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `FK-orderitems-orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK-orderitems-products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `FK-product-category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
