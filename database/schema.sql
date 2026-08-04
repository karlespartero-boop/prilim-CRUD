-- Database creation and table setup for Shoe Store System
CREATE DATABASE IF NOT EXISTS `shoe_marketing_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `shoe_marketing_db`;

-- Drop existing tables in reverse dependency order
DROP TABLE IF EXISTS `product_issues`;
DROP TABLE IF EXISTS `marketing_campaigns`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `brands`;
DROP TABLE IF EXISTS `users`;

-- 1. Users Table
CREATE TABLE `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Brands & Suppliers Table
CREATE TABLE `brands` (
    `brand_id` INT AUTO_INCREMENT PRIMARY KEY,
    `brand_name` VARCHAR(100) NOT NULL,
    `supplier_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Categories Table
CREATE TABLE `categories` (
    `category_id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_name` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Products Table
CREATE TABLE `products` (
    `product_id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_name` VARCHAR(150) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `stock_quantity` INT NOT NULL DEFAULT 0,
    `brand_id` INT DEFAULT NULL,
    `category_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`brand_id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Marketing Campaigns Table
CREATE TABLE `marketing_campaigns` (
    `campaign_id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `campaign_name` VARCHAR(150) NOT NULL,
    `discount_percentage` DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_campaigns_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Product Issues & BO Table
CREATE TABLE `product_issues` (
    `issue_id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT NOT NULL,
    `issue_type` ENUM('Back-Order', 'Select Problem', 'Damage', 'Factory Defect', 'Shoe Odor') NOT NULL DEFAULT 'Back-Order',
    `affected_quantity` INT NOT NULL DEFAULT 1,
    `notes` TEXT DEFAULT NULL,
    `reported_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_issues_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Initial Seed Data

-- Insert default admin (Username: admin / Password: admin123)
INSERT INTO `users` (`username`, `password`) VALUES 
('admin', '$2y$10$zQ9cA2kEKforGg7KnEPqseGZ0mrYVoorVv9FiL.V1Z58uYXBKAfTe');

-- Insert Sample Brands & Suppliers
INSERT INTO `brands` (`brand_id`, `brand_name`, `supplier_name`) VALUES
(1, 'Nike', 'Nike Global Trading Ltd.'),
(2, 'Adidas', 'Adidas Footwear Philippines Inc.'),
(3, 'Puma', 'Puma Sports Asia Pacific'),
(4, 'New Balance', 'NB Logistics Corp.');

-- Insert Sample Categories
INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Running Shoes'),
(2, 'Basketball Shoes'),
(3, 'Casual Sneakers'),
(4, 'Outdoor & Trail');

-- Insert Sample Products
INSERT INTO `products` (`product_id`, `product_name`, `price`, `stock_quantity`, `brand_id`, `category_id`) VALUES
(1, 'Air Zoom Pegasus 40', 6895.00, 45, 1, 1),
(2, 'Ultraboost Light', 8500.00, 30, 2, 1),
(3, 'Suede Classic XXI', 4200.00, 50, 3, 3),
(4, 'Fresh Foam X 1080v12', 7995.00, 20, 4, 1),
(5, 'LeBron XXI Tech', 10295.00, 15, 1, 2);

-- Insert Sample Marketing Campaigns
INSERT INTO `marketing_campaigns` (`product_id`, `campaign_name`, `discount_percentage`) VALUES
(1, 'Back-to-School Flash Sale', 15.00),
(2, 'Mid-Year Runner Promo', 20.00),
(5, 'Hoops Season Exclusive', 10.00);

-- Insert Sample Product Issues
INSERT INTO `product_issues` (`product_id`, `issue_type`, `affected_quantity`, `notes`) VALUES
(3, 'Damage', 2, 'Box damaged during transit, scuffed suede'),
(4, 'Shoe Odor', 1, 'Returned by customer due to strong chemical odor');
