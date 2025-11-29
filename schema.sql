-- ------------------------------------------------------------
-- Aunt Joy's Restaurant - Database Schema
-- Generated on 2025-11-27
-- ------------------------------------------------------------

-- Ensure deterministic SQL mode and timezone
SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
SET time_zone = '+00:00';

-- Create database
CREATE DATABASE IF NOT EXISTS `aunt_joys_restaurant`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `aunt_joys_restaurant`;

-- ------------------------------------------------------------
-- Table: users
-- Stores platform users for all roles (admin, sales, manager, customer)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `role` ENUM('admin','sales','manager','customer') NOT NULL DEFAULT 'customer',
  `password_hash` VARCHAR(255) NOT NULL,
  `profile_photo` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uk_users_email` (`email`),
  UNIQUE KEY `uk_users_phone` (`phone`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: meal_categories
-- Optional lookup for menu filtering and reporting
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `meal_categories` (
  `category_id` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(60) NOT NULL,
  `category_slug` VARCHAR(60) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uk_meal_categories_slug` (`category_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: meals
-- Core menu with stock tracking and pricing
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `meals` (
  `meal_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `meal_name` VARCHAR(120) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `category` VARCHAR(60) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL DEFAULT 'assets/images/meals/default.jpg',
  `in_stock` SMALLINT UNSIGNED NOT NULL DEFAULT 50,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`meal_id`),
  KEY `idx_meals_category` (`category`),
  KEY `idx_meals_availability` (`is_available`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: inventory_adjustments
-- Keeps history of stock changes made by admins
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inventory_adjustments` (
  `adjustment_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `meal_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `quantity_before` SMALLINT NOT NULL,
  `quantity_after` SMALLINT NOT NULL,
  `quantity_change` SMALLINT NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`adjustment_id`),
  KEY `idx_inventory_meal` (`meal_id`),
  KEY `idx_inventory_user` (`user_id`),
  CONSTRAINT `fk_inventory_meal` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`meal_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inventory_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: orders
-- Customer orders with delivery + payment summary
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(25) NOT NULL,
  `customer_id` INT UNSIGNED DEFAULT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `delivery_address` VARCHAR(255) NOT NULL,
  `delivery_notes` VARCHAR(255) DEFAULT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('new','preparing','delivering','delivered','cancelled') NOT NULL DEFAULT 'new',
  `payment_method` ENUM('cash','mobile_money','card') NOT NULL DEFAULT 'cash',
  `payment_status` ENUM('pending','paid','refunded') NOT NULL DEFAULT 'pending',
  `order_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  UNIQUE KEY `uk_orders_number` (`order_number`),
  KEY `idx_orders_customer` (`customer_id`),
  KEY `idx_orders_status_date` (`status`,`order_date`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: order_items
-- Line items linked to orders
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_item_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `meal_id` INT UNSIGNED DEFAULT NULL,
  `meal_name` VARCHAR(120) NOT NULL,
  `quantity` SMALLINT UNSIGNED NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_item_id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_meal` (`meal_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_meal` FOREIGN KEY (`meal_id`) REFERENCES `meals` (`meal_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: order_status_history
-- Audit trail for workflow changes in Sales/Manager modules
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_status_history` (
  `history_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `previous_status` ENUM('new','preparing','delivering','delivered','cancelled') DEFAULT NULL,
  `new_status` ENUM('new','preparing','delivering','delivered','cancelled') NOT NULL,
  `changed_by` INT UNSIGNED DEFAULT NULL,
  `remarks` VARCHAR(255) DEFAULT NULL,
  `changed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`),
  KEY `idx_status_history_order` (`order_id`),
  KEY `idx_status_history_user` (`changed_by`),
  CONSTRAINT `fk_status_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_status_history_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: reports_cache
-- Stores monthly aggregates for quick Manager dashboard access
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reports_cache` (
  `cache_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_month` CHAR(7) NOT NULL,
  `total_orders` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_revenue` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `average_order_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `best_selling_meal` VARCHAR(120) DEFAULT NULL,
  `generated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cache_id`),
  UNIQUE KEY `uk_reports_month` (`report_month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Seed Data: Roles & Users (default credentials from FINAL_CHECKLIST)
-- Password hash generated via PHP password_hash('admin123', PASSWORD_DEFAULT)
-- ------------------------------------------------------------
INSERT INTO `users` (`full_name`, `email`, `phone`, `address`, `role`, `password_hash`, `is_active`)
VALUES
  ('System Administrator', 'admin@auntjoys.com', '+265990000001', 'Aunt Joy HQ, Mzuzu', 'admin', '$2y$10$wDaZv3TeY30rbri498DHBOonoiMVpW5kKrKppDATkeGfjayCX4PLC', 1),
  ('Sales Supervisor', 'sales@auntjoys.com', '+265990000002', 'Sales Office, Mzuzu', 'sales', '$2y$10$wDaZv3TeY30rbri498DHBOonoiMVpW5kKrKppDATkeGfjayCX4PLC', 1),
  ('Restaurant Manager', 'manager@auntjoys.com', '+265990000003', 'Head Office, Mzuzu', 'manager', '$2y$10$wDaZv3TeY30rbri498DHBOonoiMVpW5kKrKppDATkeGfjayCX4PLC', 1),
  ('John Customer', 'john@example.com', '+265990000004', 'Area 4, Mzuzu', 'customer', '$2y$10$wDaZv3TeY30rbri498DHBOonoiMVpW5kKrKppDATkeGfjayCX4PLC', 1)
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);

-- ------------------------------------------------------------
-- Seed Data: Meal Categories
-- ------------------------------------------------------------
INSERT INTO `meal_categories` (`category_name`, `category_slug`, `description`, `display_order`)
VALUES
  ('Burgers', 'burgers', 'Gourmet burgers and sandwiches', 1),
  ('Pizza', 'pizza', 'Wood-fired and classic pizzas', 2),
  ('Chicken', 'chicken', 'Fried and grilled chicken dishes', 3),
  ('Rice & Bowls', 'rice-bowls', 'Hearty rice-based meals', 4),
  ('Desserts', 'desserts', 'Sweet treats and cakes', 5),
  ('Drinks', 'drinks', 'Cold beverages and soft drinks', 6)
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`);

-- ------------------------------------------------------------
-- Seed Data: Meals
-- ------------------------------------------------------------
INSERT INTO `meals` (`meal_name`, `description`, `price`, `category`, `image_path`, `in_stock`, `is_featured`)
VALUES
  ('Classic Beef Burger', 'Juicy beef patty with lettuce, tomato, and house sauce.', 8500.00, 'Burgers', 'assets/images/meals/burger.jpg', 100, 1),
  ('Pepperoni Pizza', '12-inch pizza with spicy pepperoni and mozzarella.', 12000.00, 'Pizza', 'assets/images/meals/pepperoni-pizza.jpg', 60, 1),
  ('Grilled Chicken', 'Herb-marinated chicken served with veggies.', 9500.00, 'Chicken', 'assets/images/meals/chicken.jpg', 80, 0),
  ('Fried Rice Supreme', 'Stir-fried rice with chicken, prawns, and veggies.', 7500.00, 'Rice & Bowls', 'assets/images/meals/Fried Rice.jpg', 120, 0),
  ('Chocolate Lava Cake', 'Warm chocolate cake with molten center.', 6500.00, 'Desserts', 'assets/images/meals/cake.jpg', 40, 0),
  ('Coke 500ml', 'Chilled Coca-Cola bottle.', 1500.00, 'Drinks', 'assets/images/meals/coke.jpg', 200, 0)
ON DUPLICATE KEY UPDATE `description` = VALUES(`description`), `price` = VALUES(`price`);

-- ------------------------------------------------------------
-- Sample Data: Orders & Order Items (for dashboards/testing)
-- ------------------------------------------------------------
INSERT INTO `orders` (`order_number`, `customer_id`, `customer_name`, `customer_phone`, `delivery_address`, `delivery_notes`, `subtotal`, `delivery_fee`, `total_amount`, `status`, `payment_method`, `payment_status`, `order_date`)
VALUES
  ('ORD202511270001', 4, 'John Customer', '+265990000004', 'Area 4, Mzuzu', 'Ring the bell twice', 20500.00, 2000.00, 22500.00, 'delivered', 'cash', 'paid', NOW() - INTERVAL 3 DAY),
  ('ORD202511270002', 4, 'John Customer', '+265990000004', 'Area 4, Mzuzu', 'Extra serviettes please', 15000.00, 2000.00, 17000.00, 'preparing', 'cash', 'pending', NOW() - INTERVAL 1 DAY)
ON DUPLICATE KEY UPDATE `status` = VALUES(`status`);

DELETE FROM `order_items`
WHERE `order_id` IN (
  SELECT `order_id` FROM `orders`
  WHERE `order_number` IN ('ORD202511270001','ORD202511270002')
);

INSERT INTO `order_items` (`order_id`, `meal_id`, `meal_name`, `quantity`, `unit_price`, `subtotal`)
VALUES
  ((SELECT order_id FROM orders WHERE order_number = 'ORD202511270001'), 1, 'Classic Beef Burger', 2, 8500.00, 17000.00),
  ((SELECT order_id FROM orders WHERE order_number = 'ORD202511270001'), 2, 'Pepperoni Pizza', 1, 12000.00, 12000.00),
  ((SELECT order_id FROM orders WHERE order_number = 'ORD202511270002'), 4, 'Fried Rice Supreme', 2, 7500.00, 15000.00);

-- ------------------------------------------------------------
-- Views for reporting (Manager dashboard helpers)
-- ------------------------------------------------------------
CREATE OR REPLACE VIEW `view_daily_sales` AS
SELECT
  DATE(`order_date`) AS `sales_date`,
  COUNT(*) AS `orders_count`,
  SUM(`total_amount`) AS `total_revenue`
FROM `orders`
WHERE `status` = 'delivered'
GROUP BY DATE(`order_date`);

CREATE OR REPLACE VIEW `view_best_sellers` AS
SELECT
  oi.`meal_id`,
  oi.`meal_name`,
  SUM(oi.`quantity`) AS `total_quantity`,
  SUM(oi.`subtotal`) AS `total_revenue`
FROM `order_items` oi
JOIN `orders` o ON oi.`order_id` = o.`order_id`
WHERE o.`status` = 'delivered'
GROUP BY oi.`meal_id`, oi.`meal_name`
ORDER BY `total_quantity` DESC;

-- ------------------------------------------------------------
-- Stored procedure example: get_monthly_report
-- ------------------------------------------------------------
DELIMITER $$
CREATE PROCEDURE `get_monthly_report`(IN report_month CHAR(7))
BEGIN
  SELECT
    report_month AS `period`,
    IFNULL(SUM(total_amount),0) AS `total_revenue`,
    COUNT(*) AS `total_orders`,
    IFNULL(AVG(total_amount),0) AS `avg_order_value`
  FROM `orders`
  WHERE DATE_FORMAT(order_date, '%Y-%m') = report_month
    AND `status` = 'delivered';
END$$
DELIMITER ;

-- ------------------------------------------------------------
-- Done!
-- ------------------------------------------------------------

