-- ============================================================
-- ERP Qubeteck - Complete Database Migration
-- Version: 2.0.0
-- Date: 2026-12-02
-- Description: Full upgrade for Printing & Photo Studio ERP
-- Includes: Credit Sales, Product Types/Attributes/Bundles,
--           Stock Alerts, Enhanced Customers, Notifications,
--           Chart of Accounts, General Ledger, Stock Movements
-- ============================================================

-- Safety: Disable FK checks for migration
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET NAMES utf8mb4;

-- ============================================================
-- SECTION 1: CORE TABLE ALTERATIONS
-- ============================================================

-- 1.1 Convert MyISAM tables to InnoDB for transaction support
ALTER TABLE `payment` ENGINE=InnoDB;
ALTER TABLE `process` ENGINE=InnoDB;
ALTER TABLE `customer` ENGINE=InnoDB;
ALTER TABLE `employee` ENGINE=InnoDB;
ALTER TABLE `property` ENGINE=InnoDB;
ALTER TABLE `property_certificate` ENGINE=InnoDB;

-- 1.2 Enhance products table
ALTER TABLE `products`
  ADD COLUMN `product_type_id` INT DEFAULT 3 AFTER `category_id`,
  ADD COLUMN `base_price` DECIMAL(18,2) DEFAULT 0 AFTER `price`,
  ADD COLUMN `cost_price` DECIMAL(18,2) DEFAULT 0 AFTER `base_price`,
  ADD COLUMN `reorder_point` INT DEFAULT 10 AFTER `qty`,
  ADD COLUMN `reorder_qty` INT DEFAULT 50 AFTER `reorder_point`,
  ADD COLUMN `track_inventory` TINYINT(1) DEFAULT 1 AFTER `reorder_qty`,
  ADD COLUMN `is_bundle` TINYINT(1) DEFAULT 0 AFTER `track_inventory`,
  ADD COLUMN `bundle_config` JSON NULL AFTER `is_bundle`;

-- 1.3 Enhance customer table
ALTER TABLE `customer`
  ADD COLUMN `customer_type` ENUM('walk_in','regular','corporate','wholesale') DEFAULT 'walk_in' AFTER `status`,
  ADD COLUMN `credit_limit` DECIMAL(18,2) DEFAULT 0 AFTER `customer_type`,
  ADD COLUMN `payment_terms_days` INT DEFAULT 0 AFTER `credit_limit`,
  ADD COLUMN `email` VARCHAR(150) NULL AFTER `phone`,
  ADD COLUMN `tax_id` VARCHAR(50) NULL AFTER `email`,
  ADD COLUMN `notes` TEXT NULL AFTER `tax_id`,
  ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 AFTER `notes`,
  ADD COLUMN `created_by` INT NULL AFTER `is_active`,
  ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `created_by`,
  ADD COLUMN `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- 1.3b Remove SMS columns from company table (moved to backend config)
ALTER TABLE `company`
  DROP COLUMN IF EXISTS `sms_enabled`,
  DROP COLUMN IF EXISTS `sms_token`,
  DROP COLUMN IF EXISTS `sms_shortcode`;

-- 1.4 Enhance orders table for credit tracking
ALTER TABLE `orders`
  ADD COLUMN `credit_id` BIGINT NULL AFTER `user_id`,
  ADD COLUMN `payment_received` DECIMAL(18,2) DEFAULT 0 AFTER `net_amount`,
  ADD COLUMN `balance_due` DECIMAL(18,2) DEFAULT 0 AFTER `payment_received`,
  ADD INDEX `idx_credit_id` (`credit_id`);

-- 1.5 Enhance orders_item for attributes
ALTER TABLE `orders_item`
  ADD COLUMN `attribute_selections` JSON NULL AFTER `amount`,
  ADD COLUMN `unit_cost` DECIMAL(18,4) DEFAULT 0 AFTER `attribute_selections`;

-- ============================================================
-- SECTION 2: PRODUCT TYPES & ATTRIBUTES
-- ============================================================

-- 2.1 Product Types
CREATE TABLE `product_types` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `description` TEXT,
  `has_inventory` TINYINT(1) DEFAULT 1,
  `requires_dimensions` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2.2 Product Attributes (per type)
CREATE TABLE `product_attributes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_type_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `code` VARCHAR(30) NOT NULL,
  `input_type` ENUM('select','text','number','textarea','checkbox','radio') DEFAULT 'select',
  `is_required` TINYINT(1) DEFAULT 0,
  `affects_price` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_type_id`) REFERENCES `product_types`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `uk_type_code` (`product_type_id`, `code`)
) ENGINE=InnoDB;

-- 2.3 Product Attribute Values (options for select/radio)
CREATE TABLE `product_attribute_values` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `attribute_id` INT NOT NULL,
  `value` VARCHAR(100) NOT NULL,
  `price_adjustment` DECIMAL(18,2) DEFAULT 0,
  `adjustment_type` ENUM('fixed','percent') DEFAULT 'fixed',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`attribute_id`) REFERENCES `product_attributes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2.4 Product Bundle Items
CREATE TABLE `product_bundle_items` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `bundle_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `qty` DECIMAL(18,4) DEFAULT 1,
  `is_optional` TINYINT(1) DEFAULT 0,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`bundle_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `uk_bundle_product` (`bundle_id`, `product_id`)
) ENGINE=InnoDB;

-- 2.5 Order Item Attributes (configured attributes per order line)
CREATE TABLE `order_item_attributes` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `order_item_id` BIGINT NOT NULL,
  `attribute_id` INT NOT NULL,
  `attribute_value_id` INT NULL,
  `custom_value` VARCHAR(255) NULL,
  `price_impact` DECIMAL(18,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_item_id`) REFERENCES `orders_item`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`attribute_id`) REFERENCES `product_attributes`(`id`),
  FOREIGN KEY (`attribute_value_id`) REFERENCES `product_attribute_values`(`id`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 3: CUSTOMER CREDITS (Credit Sales / Loans)
-- ============================================================

-- 3.1 Customer Credits Main Table
CREATE TABLE `customer_credits` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `order_id` BIGINT NOT NULL,
  `credit_no` VARCHAR(30) NOT NULL UNIQUE,
  `original_amount` DECIMAL(18,2) NOT NULL,
  `paid_amount` DECIMAL(18,2) DEFAULT 0,
  `balance` DECIMAL(18,2) NOT NULL,
  `credit_date` DATE NOT NULL,
  `due_date` DATE NOT NULL,
  `status` ENUM('active','partial','paid','overdue','written_off') DEFAULT 'active',
  `notes` TEXT,
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customer`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT,
  INDEX `idx_customer_status` (`customer_id`, `status`),
  INDEX `idx_due_date` (`due_date`, `status`),
  INDEX `idx_credit_no` (`credit_no`)
) ENGINE=InnoDB;

-- 3.2 Credit Payments History
CREATE TABLE `credit_payments` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `credit_id` BIGINT NOT NULL,
  `payment_no` VARCHAR(30) NOT NULL UNIQUE,
  `amount` DECIMAL(18,2) NOT NULL,
  `payment_date` DATETIME NOT NULL,
  `payment_method` ENUM('cash','card','telebirr','bank','mixed') NOT NULL,
  `reference` VARCHAR(100),
  `received_by` INT NOT NULL,
  `notes` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`credit_id`) REFERENCES `customer_credits`(`id`) ON DELETE CASCADE,
  INDEX `idx_credit_date` (`credit_id`, `payment_date`),
  INDEX `idx_payment_no` (`payment_no`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 4: CHART OF ACCOUNTS & GENERAL LEDGER
-- ============================================================

-- 4.1 Chart of Accounts
CREATE TABLE `accounts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `type` ENUM('asset','liability','equity','revenue','expense') NOT NULL,
  `sub_type` VARCHAR(50), -- e.g., 'current_asset', 'accounts_receivable', 'inventory'
  `parent_id` INT NULL,
  `currency` CHAR(3) DEFAULT 'ETB',
  `is_active` TINYINT(1) DEFAULT 1,
  `is_control` TINYINT(1) DEFAULT 0, -- header account (no direct posting)
  `allow_manual_entry` TINYINT(1) DEFAULT 1,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`parent_id`) REFERENCES `accounts`(`id`) ON DELETE SET NULL,
  INDEX `idx_type` (`type`),
  INDEX `idx_parent` (`parent_id`)
) ENGINE=InnoDB;

-- 4.2 Journal Entries Header
CREATE TABLE `journal_entries` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `entry_date` DATE NOT NULL,
  `ref_no` VARCHAR(50) NOT NULL,
  `ref_type` VARCHAR(30) NOT NULL, -- 'pos_sale', 'credit_payment', 'credit_created', 'adjustment', 'stock_movement'
  `memo` VARCHAR(255),
  `status` ENUM('draft','posted','reversed') DEFAULT 'draft',
  `created_by` INT NOT NULL,
  `posted_by` INT NULL,
  `posted_at` DATETIME NULL,
  `reversed_by` INT NULL,
  `reversed_at` DATETIME NULL,
  `reverse_reason` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_date` (`entry_date`),
  INDEX `idx_ref` (`ref_type`, `ref_no`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB;

-- 4.3 Journal Entry Lines (Double-entry)
CREATE TABLE `journal_lines` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `entry_id` BIGINT NOT NULL,
  `account_id` INT NOT NULL,
  `debit` DECIMAL(18,2) DEFAULT 0,
  `credit` DECIMAL(18,2) DEFAULT 0,
  `description` VARCHAR(255),
  `dimension1` VARCHAR(50), -- e.g., customer_id, product_id
  `dimension2` VARCHAR(50), -- e.g., store_id, credit_id
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`entry_id`) REFERENCES `journal_entries`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`account_id`) REFERENCES `accounts`(`id`) ON DELETE RESTRICT,
  INDEX `idx_entry` (`entry_id`),
  INDEX `idx_account` (`account_id`),
  INDEX `idx_dimensions` (`dimension1`, `dimension2`)
) ENGINE=InnoDB;

-- 4.4 Opening Balances
CREATE TABLE `account_opening_balances` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `account_id` INT NOT NULL,
  `fiscal_year` YEAR NOT NULL,
  `opening_debit` DECIMAL(18,2) DEFAULT 0,
  `opening_credit` DECIMAL(18,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`account_id`) REFERENCES `accounts`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `uk_account_year` (`account_id`, `fiscal_year`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 5: STOCK MOVEMENTS & VALUATION
-- ============================================================

-- 5.1 Stock Movements (Audit trail + valuation)
CREATE TABLE `stock_movements` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `store_id` INT NOT NULL,
  `type` ENUM('sale','return','adjustment_in','adjustment_out','transfer_in','transfer_out','opening','bundle_component') NOT NULL,
  `qty` DECIMAL(18,4) NOT NULL, -- signed: +in, -out
  `unit_cost` DECIMAL(18,4) DEFAULT 0,
  `total_cost` DECIMAL(18,2) DEFAULT 0, -- qty * unit_cost
  `ref_type` VARCHAR(30), -- 'orders', 'adjustment', 'transfer', 'bundle'
  `ref_id` BIGINT,
  `batch_no` VARCHAR(50), -- for FIFO layers
  `expiry_date` DATE NULL,
  `from_store_id` INT NULL, -- for transfers
  `to_store_id` INT NULL,   -- for transfers
  `user_id` INT NOT NULL,
  `notes` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`from_store_id`) REFERENCES `stores`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`to_store_id`) REFERENCES `stores`(`id`) ON DELETE SET NULL,
  INDEX `idx_product_date` (`product_id`, `created_at`),
  INDEX `idx_ref` (`ref_type`, `ref_id`),
  INDEX `idx_type_date` (`type`, `created_at`),
  INDEX `idx_batch` (`batch_no`)
) ENGINE=InnoDB;

-- 5.2 Stock Alerts
CREATE TABLE `stock_alerts` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT NOT NULL,
  `store_id` INT NOT NULL,
  `alert_type` ENUM('low_stock','out_of_stock','reorder_due','overstock') NOT NULL,
  `current_qty` DECIMAL(18,4) NOT NULL,
  `threshold_qty` DECIMAL(18,4) NOT NULL,
  `status` ENUM('active','acknowledged','resolved') DEFAULT 'active',
  `notified_at` TIMESTAMP NULL,
  `acknowledged_by` INT NULL,
  `acknowledged_at` TIMESTAMP NULL,
  `resolved_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`store_id`) REFERENCES `stores`(`id`) ON DELETE CASCADE,
  INDEX `idx_status_product` (`status`, `product_id`),
  INDEX `idx_type` (`alert_type`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 6: NOTIFICATIONS & COMMUNICATIONS
-- ============================================================

-- 6.1 Notification Templates
CREATE TABLE `notification_templates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `channel` ENUM('sms','email','both') DEFAULT 'sms',
  `subject` VARCHAR(200),
  `body` TEXT NOT NULL,
  `variables` JSON, -- documented placeholders
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 6.2 Notification Logs
CREATE TABLE `notification_logs` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `template_id` INT NOT NULL,
  `recipient_type` ENUM('customer','user','supplier') NOT NULL,
  `recipient_id` INT NOT NULL,
  `channel` ENUM('sms','email') NOT NULL,
  `subject` VARCHAR(200),
  `message` TEXT NOT NULL,
  `status` ENUM('pending','sent','failed','bounced') DEFAULT 'pending',
  `provider` VARCHAR(50), -- 'geezsms', 'email_smtp'
  `provider_response` TEXT,
  `sent_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`template_id`) REFERENCES `notification_templates`(`id`) ON DELETE SET NULL,
  INDEX `idx_recipient_status` (`recipient_type`, `recipient_id`, `status`),
  INDEX `idx_template_date` (`template_id`, `created_at`)
) ENGINE=InnoDB;

-- 6.3 Scheduled Notifications (for cron)
CREATE TABLE `scheduled_notifications` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `template_id` INT NOT NULL,
  `recipient_type` ENUM('customer','user') NOT NULL,
  `recipient_id` INT NOT NULL,
  `channel` ENUM('sms','email','both') DEFAULT 'sms',
  `scheduled_for` DATETIME NOT NULL,
  `status` ENUM('pending','sent','cancelled','failed') DEFAULT 'pending',
  `retry_count` INT DEFAULT 0,
  `last_error` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`template_id`) REFERENCES `notification_templates`(`id`) ON DELETE CASCADE,
  INDEX `idx_scheduled_status` (`scheduled_for`, `status`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 7: REPORTING & ANALYTICS SUPPORT
-- ============================================================

-- 7.1 Report Definitions (for saved reports)
CREATE TABLE `report_definitions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `category` VARCHAR(50), -- 'sales', 'inventory', 'financial', 'customer'
  `query_sql` TEXT, -- parameterized query
  `parameters` JSON, -- UI parameter definitions
  `chart_config` JSON, -- Chart.js config
  `is_scheduled` TINYINT(1) DEFAULT 0,
  `schedule_cron` VARCHAR(100), -- e.g., '0 8 * * 1' (weekly Monday 8AM)
  `schedule_recipients` JSON, -- user IDs or emails
  `is_active` TINYINT(1) DEFAULT 1,
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 7.2 Report Executions (audit)
CREATE TABLE `report_executions` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `report_id` INT NOT NULL,
  `parameters` JSON,
  `executed_by` INT NOT NULL,
  `execution_time_ms` INT,
  `row_count` INT,
  `status` ENUM('success','error') DEFAULT 'success',
  `error_message` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`report_id`) REFERENCES `report_definitions`(`id`) ON DELETE CASCADE,
  INDEX `idx_report_date` (`report_id`, `created_at`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 8: SYSTEM CONFIGURATION & AUDIT
-- ============================================================

-- 8.1 System Settings (key-value store)
CREATE TABLE `system_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `setting_type` ENUM('string','number','boolean','json') DEFAULT 'string',
  `category` VARCHAR(50), -- 'general', 'pos', 'inventory', 'accounting', 'notifications'
  `description` VARCHAR(255),
  `is_public` TINYINT(1) DEFAULT 0, -- can be read by frontend
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8.2 Audit Log
CREATE TABLE `audit_logs` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `action` VARCHAR(50) NOT NULL, -- 'create', 'update', 'delete', 'login', 'payment', 'credit'
  `entity_type` VARCHAR(50), -- 'order', 'customer', 'product', 'credit', 'journal_entry'
  `entity_id` BIGINT,
  `old_values` JSON,
  `new_values` JSON,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user_action` (`user_id`, `action`),
  INDEX `idx_entity` (`entity_type`, `entity_id`),
  INDEX `idx_date` (`created_at`)
) ENGINE=InnoDB;

-- ============================================================
-- SECTION 9: FOREIGN KEYS (Added after all tables exist)
-- ============================================================

-- Products -> Product Types
ALTER TABLE `products` 
  ADD CONSTRAINT `fk_products_type` FOREIGN KEY (`product_type_id`) REFERENCES `product_types`(`id`) ON DELETE SET NULL;

-- Orders -> Customer Credits
ALTER TABLE `orders` 
  ADD CONSTRAINT `fk_orders_credit` FOREIGN KEY (`credit_id`) REFERENCES `customer_credits`(`id`) ON DELETE SET NULL;

-- ============================================================
-- SECTION 10: INITIAL DATA / SEEDS
-- ============================================================

-- 10.1 Product Types
INSERT INTO `product_types` (`name`, `code`, `description`, `has_inventory`, `requires_dimensions`, `sort_order`) VALUES
('Printing Service', 'PRINT', 'Banners, cards, certificates, stamps, ID cards, etc.', 0, 1, 1),
('Photo Service', 'PHOTO', 'Studio sessions, prints, albums, editing, framing', 0, 0, 2),
('Physical Product', 'GOODS', 'Frames, albums, USB drives, paper rolls, ink, materials', 1, 0, 3);

-- 10.2 Product Attributes for Printing Service
INSERT INTO `product_attributes` (`product_type_id`, `name`, `code`, `input_type`, `is_required`, `affects_price`, `sort_order`) VALUES
(1, 'Size', 'size', 'select', 1, 1, 1),
(1, 'Paper Type', 'paper_type', 'select', 1, 1, 2),
(1, 'Finish', 'finish', 'select', 0, 1, 3),
(1, 'Color Mode', 'color_mode', 'select', 0, 1, 4),
(1, 'Pages', 'pages', 'number', 0, 1, 5),
(1, 'Binding', 'binding', 'select', 0, 1, 6);

-- 10.3 Attribute Values for Printing
INSERT INTO `product_attribute_values` (`attribute_id`, `value`, `price_adjustment`, `adjustment_type`, `sort_order`) VALUES
-- Size
(1, 'A5 (148x210mm)', 0, 'fixed', 1),
(1, 'A4 (210x297mm)', 50, 'fixed', 2),
(1, 'A3 (297x420mm)', 150, 'fixed', 3),
(1, 'A2 (420x594mm)', 300, 'fixed', 4),
(1, 'A1 (594x841mm)', 500, 'fixed', 5),
(1, 'Custom', 0, 'fixed', 6),
-- Paper Type
(2, 'Standard Bond 80gsm', 0, 'fixed', 1),
(2, 'Premium Bond 100gsm', 20, 'fixed', 2),
(2, 'Glossy Photo 180gsm', 80, 'fixed', 3),
(2, 'Matte Photo 180gsm', 80, 'fixed', 4),
(2, 'Cardstock 250gsm', 100, 'fixed', 5),
(2, 'Vinyl Banner 440gsm', 200, 'fixed', 6),
-- Finish
(3, 'None', 0, 'fixed', 1),
(3, 'Lamination - Glossy', 30, 'fixed', 2),
(3, 'Lamination - Matte', 35, 'fixed', 3),
(3, 'UV Spot', 50, 'fixed', 4),
-- Color Mode
(4, 'Black & White', 0, 'fixed', 1),
(4, 'Full Color (CMYK)', 0, 'fixed', 2),
(4, 'Single Color', -20, 'fixed', 3),
-- Binding
(6, 'None', 0, 'fixed', 1),
(6, 'Spiral Binding', 40, 'fixed', 2),
(6, 'Perfect Binding', 60, 'fixed', 3),
(6, 'Saddle Stitch', 30, 'fixed', 4),
(6, 'Hard Cover', 150, 'fixed', 5);

-- 10.4 Product Attributes for Photo Service
INSERT INTO `product_attributes` (`product_type_id`, `name`, `code`, `input_type`, `is_required`, `affects_price`, `sort_order`) VALUES
(2, 'Print Size', 'print_size', 'select', 1, 1, 1),
(2, 'Paper Finish', 'paper_finish', 'select', 1, 1, 2),
(2, 'Album Type', 'album_type', 'select', 0, 1, 3),
(2, 'Pages/Spreads', 'pages', 'number', 0, 1, 4);

INSERT INTO `product_attribute_values` (`attribute_id`, `value`, `price_adjustment`, `adjustment_type`, `sort_order`) VALUES
-- Print Size
(7, '4x6 inch', 0, 'fixed', 1),
(7, '5x7 inch', 20, 'fixed', 2),
(7, '8x10 inch', 80, 'fixed', 3),
(7, '8x12 inch', 100, 'fixed', 4),
(7, '12x18 inch', 250, 'fixed', 5),
(7, 'Custom', 0, 'fixed', 6),
-- Paper Finish
(8, 'Glossy', 0, 'fixed', 1),
(8, 'Matte', 10, 'fixed', 2),
(8, 'Metallic', 50, 'fixed', 3),
(8, 'Canvas', 150, 'fixed', 4),
-- Album Type
(9, 'Standard Photo Book', 0, 'fixed', 1),
(9, 'Premium Layflat', 200, 'fixed', 2),
(9, 'Leather Cover', 350, 'fixed', 3),
(9, 'Flush Mount', 500, 'fixed', 4);

-- 10.5 Chart of Accounts - Standard Ethiopian Accounting Structure
INSERT INTO `accounts` (`code`, `name`, `type`, `sub_type`, `is_control`, `allow_manual_entry`, `description`) VALUES
-- ASSETS (1000-1999)
('1000', 'Cash on Hand', 'asset', 'current_asset', 0, 1, 'Physical cash in register'),
('1010', 'Telebirr', 'asset', 'current_asset', 0, 1, 'Telebirr mobile money balance'),
('1020', 'Bank - Commercial Bank of Ethiopia', 'asset', 'current_asset', 0, 1, 'Main operating bank account'),
('1030', 'Bank - Other Accounts', 'asset', 'current_asset', 0, 1, 'Additional bank accounts'),
('1100', 'Accounts Receivable', 'asset', 'current_asset', 1, 0, 'Control account for customer credits'),
('1110', 'AR - Regular Customers', 'asset', 'current_asset', 0, 0, 'Sub-ledger for regular customers'),
('1120', 'AR - Corporate Clients', 'asset', 'current_asset', 0, 0, 'Sub-ledger for corporate clients'),
('1130', 'AR - Wholesale', 'asset', 'current_asset', 0, 0, 'Sub-ledger for wholesale'),
('1200', 'Inventory', 'asset', 'current_asset', 1, 0, 'Control account for inventory'),
('1210', 'Raw Materials', 'asset', 'current_asset', 0, 0, 'Paper, ink, vinyl, chemicals'),
('1220', 'Work in Progress', 'asset', 'current_asset', 0, 0, 'Jobs in production'),
('1230', 'Finished Goods', 'asset', 'current_asset', 0, 0, 'Ready for sale items'),
('1240', 'Goods for Resale', 'asset', 'current_asset', 0, 0, 'Frames, albums, USB drives'),
('1300', 'Prepaid Expenses', 'asset', 'current_asset', 0, 1, 'Prepaid rent, insurance, etc.'),
('1400', 'Fixed Assets', 'asset', 'fixed_asset', 1, 0, 'Control account'),
('1410', 'Equipment - Printing', 'asset', 'fixed_asset', 0, 1, 'Printers, cutters, laminators'),
('1420', 'Equipment - Photo Studio', 'asset', 'fixed_asset', 0, 1, 'Cameras, lights, backdrops'),
('1430', 'Furniture & Fixtures', 'asset', 'fixed_asset', 0, 1, 'Office furniture, display units'),
('1440', 'Vehicles', 'asset', 'fixed_asset', 0, 1, 'Delivery vehicles'),
('1450', 'Accumulated Depreciation', 'asset', 'fixed_asset', 0, 0, 'Contra-asset account'),

-- LIABILITIES (2000-2999)
('2000', 'Accounts Payable', 'liability', 'current_liability', 1, 0, 'Control account for suppliers'),
('2010', 'AP - Materials', 'liability', 'current_liability', 0, 0, 'Paper, ink suppliers'),
('2020', 'AP - Services', 'liability', 'current_liability', 0, 0, 'Utilities, rent, internet'),
('2100', 'VAT Payable', 'liability', 'current_liability', 0, 0, 'Output VAT collected'),
('2110', 'Withholding Tax Payable', 'liability', 'current_liability', 0, 0, 'WHT from payments'),
('2120', 'Payroll Liabilities', 'liability', 'current_liability', 0, 0, 'Pension, tax, benefits'),
('2200', 'Customer Deposits', 'liability', 'current_liability', 0, 0, 'Advance payments on orders'),
('2300', 'Loans Payable', 'liability', 'long_term_liability', 0, 1, 'Bank loans'),

-- EQUITY (3000-3999)
('3000', 'Owner\'s Capital', 'equity', 'equity', 0, 1, 'Initial and additional capital'),
('3100', 'Retained Earnings', 'equity', 'equity', 0, 0, 'Accumulated profits'),
('3200', 'Current Year Earnings', 'equity', 'equity', 0, 0, 'Auto-calculated'),

-- REVENUE (4000-4999)
('4000', 'Printing Revenue', 'revenue', 'operating_revenue', 0, 0, 'Banner, card, certificate printing'),
('4010', 'Photo Service Revenue', 'revenue', 'operating_revenue', 0, 0, 'Studio, prints, albums'),
('4020', 'Product Sales Revenue', 'revenue', 'operating_revenue', 0, 0, 'Frames, albums, materials'),
('4030', 'Service Charge Revenue', 'revenue', 'operating_revenue', 0, 0, 'Design, setup fees'),
('4100', 'Discounts Given', 'revenue', 'contra_revenue', 0, 0, 'Contra-revenue account'),

-- EXPENSES (5000-5999)
('5000', 'Cost of Goods Sold', 'expense', 'cogs', 1, 0, 'Control account'),
('5010', 'COGS - Printing Materials', 'expense', 'cogs', 0, 0, 'Paper, ink, vinyl consumed'),
('5020', 'COGS - Photo Materials', 'expense', 'cogs', 0, 0, 'Photo paper, chemicals'),
('5030', 'COGS - Goods for Resale', 'expense', 'cogs', 0, 0, 'Frames, albums, USB cost'),
('5100', 'Salaries & Wages', 'expense', 'operating_expense', 0, 1, 'Staff salaries'),
('5110', 'Casual Labor', 'expense', 'operating_expense', 0, 1, 'Daily workers'),
('5200', 'Rent Expense', 'expense', 'operating_expense', 0, 1, 'Shop/studio rent'),
('5210', 'Utilities', 'expense', 'operating_expense', 0, 1, 'Electricity, water, internet'),
('5300', 'Equipment Maintenance', 'expense', 'operating_expense', 0, 1, 'Printer/service contracts'),
('5310', 'Vehicle Expenses', 'expense', 'operating_expense', 0, 1, 'Fuel, repairs'),
('5400', 'Marketing & Advertising', 'expense', 'operating_expense', 0, 1, 'Promotions, ads'),
('5410', 'SMS/Communication', 'expense', 'operating_expense', 0, 1, 'GeezSMS costs'),
('5500', 'Depreciation Expense', 'expense', 'operating_expense', 0, 0, 'Fixed asset depreciation'),
('5600', 'Bank Charges', 'expense', 'financial_expense', 0, 1, 'Transfer fees, commissions'),
('5610', 'Telebirr Fees', 'expense', 'financial_expense', 0, 1, 'Transaction fees'),
('5700', 'Office Supplies', 'expense', 'operating_expense', 0, 1, 'Stationery, cleaning'),
('5800', 'Professional Fees', 'expense', 'operating_expense', 0, 1, 'Accounting, legal'),
('5900', 'Miscellaneous Expenses', 'expense', 'operating_expense', 0, 1, 'Other expenses');

-- 10.6 Notification Templates
INSERT INTO `notification_templates` (`code`, `name`, `channel`, `subject`, `body`, `variables`) VALUES
('credit_due_reminder', 'Credit Due Reminder (3 Days)', 'sms', NULL,
 'Dear {customer_name}, your payment of ETB {amount} for credit {credit_no} is due on {due_date}. Please pay to avoid late fees. Thank you! - {company_name}',
 '["customer_name", "amount", "credit_no", "due_date", "company_name"]'),
('credit_overdue', 'Credit Overdue Notice', 'sms', NULL,
 'URGENT: {customer_name}, your credit {credit_no} of ETB {amount} was due on {due_date}. Please settle immediately. Contact us: {company_phone} - {company_name}',
 '["customer_name", "amount", "credit_no", "due_date", "company_phone", "company_name"]'),
('credit_payment_received', 'Credit Payment Confirmation', 'sms', NULL,
 'Thank you {customer_name}! We received ETB {amount} for credit {credit_no}. Remaining balance: ETB {balance}. - {company_name}',
 '["customer_name", "amount", "credit_no", "balance", "company_name"]'),
('low_stock_alert', 'Low Stock Alert', 'both',
 'Low Stock Alert: {product_name}',
 'Product {product_name} (SKU: {sku}) has only {current_qty} units left. Reorder point: {reorder_point}. Please restock. - {company_name}',
 '["product_name", "sku", "current_qty", "reorder_point", "company_name"]'),
('out_of_stock_alert', 'Out of Stock Alert', 'both',
 'OUT OF STOCK: {product_name}',
 'Product {product_name} (SKU: {sku}) is now OUT OF STOCK. Immediate reorder required. - {company_name}',
 '["product_name", "sku", "company_name"]'),
('daily_sales_summary', 'Daily Sales Summary', 'email',
 'Daily Sales Summary - {date}',
 'Sales Summary for {date}:\nTotal Orders: {order_count}\nCash Sales: ETB {cash_sales}\nCredit Sales: ETB {credit_sales}\nTotal Revenue: ETB {total_revenue}\n\nTop Products:\n{top_products}\n\n- {company_name}',
 '["date", "order_count", "cash_sales", "credit_sales", "total_revenue", "top_products", "company_name"]'),
('order_ready_notification', 'Order Ready for Pickup', 'sms', NULL,
 'Dear {customer_name}, your order {order_no} is ready for pickup at {company_name}. Total: ETB {amount}. Thank you!',
 '["customer_name", "order_no", "company_name", "amount"]');

-- 10.7 System Settings
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_type`, `category`, `description`, `is_public`) VALUES
('company_name', 'Yeroo Printing', 'string', 'general', 'Company display name', 1),
('company_phone', '+251911223344', 'string', 'general', 'Company contact phone', 1),
('company_address', 'Magaalaa Ciroo', 'string', 'general', 'Company address', 1),
('currency', 'ETB', 'string', 'general', 'Base currency code', 1),
('currency_symbol', 'ETB', 'string', 'general', 'Currency display symbol', 1),
('vat_rate', '15', 'number', 'accounting', 'Default VAT rate %', 1),
('service_charge_rate', '1', 'number', 'accounting', 'Default service charge %', 1),
('default_payment_terms', '0', 'number', 'accounting', 'Default payment terms in days (0=COD)', 1),
('credit_reminder_days_before', '3', 'number', 'notifications', 'Days before due date to send reminder', 0),
('overdue_notice_enabled', '1', 'boolean', 'notifications', 'Send overdue notices automatically', 0),
('low_stock_alert_enabled', '1', 'boolean', 'notifications', 'Enable low stock alerts', 0),
('stock_alert_recipients', '[1]', 'json', 'notifications', 'User IDs to receive stock alerts', 0),
('pos_receipt_printer', 'thermal_80mm', 'string', 'pos', 'Receipt printer type', 0),
('pos_auto_print_receipt', '1', 'boolean', 'pos', 'Auto-print receipt on sale', 0),
('barcode_scanner_enabled', '1', 'boolean', 'pos', 'Enable barcode scanner in POS', 0),
('fiscal_year_start', '07-08', 'string', 'accounting', 'Fiscal year start (MM-DD) Ethiopian', 0),
('decimal_places', '2', 'number', 'general', 'Decimal places for currency', 1),
('rounding_method', 'round', 'string', 'general', 'Rounding: round, floor, ceil', 0),
-- SMS Configuration (Backend only - NOT exposed to UI)
('sms_provider', 'geezsms', 'string', 'notifications', 'SMS provider: geezsms, twilio, etc.', 0),
('sms_enabled', '1', 'boolean', 'notifications', 'Enable SMS notifications globally', 0),
('sms_geezsms_token', '', 'string', 'notifications', 'GeeSMS API token (set via ENV var GEEZSMS_TOKEN)', 0),
('sms_geezsms_shortcode', 'Soora', 'string', 'notifications', 'GeeSMS Shortcode ID (set via ENV var GEEZSMS_SHORTCODE)', 0),
('sms_geezsms_api_url', 'https://api.geezsms.com/api/v1/sms/send', 'string', 'notifications', 'GeeSMS API endpoint', 0),
('sms_default_sender', 'YerooPrint', 'string', 'notifications', 'Default sender ID for SMS', 0);

-- ============================================================
-- SECTION 11: VIEWS FOR REPORTING
-- ============================================================

-- 11.1 Customer Credit Summary
CREATE OR REPLACE VIEW `v_customer_credit_summary` AS
SELECT 
  c.`id` AS customer_id,
  c.`username` AS customer_name,
  c.`oname` AS organization_name,
  c.`phone`,
  c.`email`,
  c.`customer_type`,
  c.`credit_limit`,
  c.`payment_terms_days`,
  COALESCE(SUM(cc.`balance`), 0) AS total_outstanding,
  COUNT(cc.`id`) AS active_credits_count,
  SUM(CASE WHEN cc.`status` = 'overdue' THEN cc.`balance` ELSE 0 END) AS overdue_amount,
  SUM(CASE WHEN cc.`status` = 'partial' THEN cc.`balance` ELSE 0 END) AS partial_amount,
  MIN(cc.`due_date`) AS next_due_date,
  MAX(cc.`credit_date`) AS last_credit_date
FROM `customer` c
LEFT JOIN `customer_credits` cc ON c.`id` = cc.`customer_id` AND cc.`status` IN ('active','partial','overdue')
WHERE c.`is_active` = 1
GROUP BY c.`id`;

-- 11.2 Product Performance
CREATE OR REPLACE VIEW `v_product_performance` AS
SELECT 
  p.`id` AS product_id,
  p.`name`,
  p.`sku`,
  pt.`name` AS product_type,
  pt.`code` AS product_type_code,
  p.`base_price`,
  p.`cost_price`,
  p.`qty` AS current_stock,
  p.`reorder_point`,
  p.`reorder_qty`,
  p.`track_inventory`,
  p.`is_bundle`,
  COALESCE(SUM(oi.`qty`), 0) AS total_sold_qty,
  COALESCE(SUM(oi.`amount`), 0) AS total_revenue,
  COALESCE(SUM(oi.`qty` * p.`cost_price`), 0) AS total_cogs,
  COALESCE(SUM(oi.`amount`), 0) - COALESCE(SUM(oi.`qty` * p.`cost_price`), 0) AS gross_profit,
  CASE WHEN COALESCE(SUM(oi.`amount`), 0) > 0 
       THEN ROUND(((COALESCE(SUM(oi.`amount`), 0) - COALESCE(SUM(oi.`qty` * p.`cost_price`), 0)) / COALESCE(SUM(oi.`amount`), 0)) * 100, 2)
       ELSE 0 END AS gross_margin_pct,
  COUNT(DISTINCT o.`id`) AS order_count,
  MAX(o.`date_time`) AS last_sold_date
FROM `products` p
JOIN `product_types` pt ON p.`product_type_id` = pt.`id`
LEFT JOIN `orders_item` oi ON p.`id` = oi.`product_id`
LEFT JOIN `orders` o ON oi.`order_id` = o.`id` AND o.`paid_status` IN (1,2)
WHERE p.`availability` = 1
GROUP BY p.`id`;

-- 11.3 Daily Sales Summary
CREATE OR REPLACE VIEW `v_daily_sales` AS
SELECT 
  DATE(FROM_UNIXTIME(o.`date_time`)) AS sale_date,
  COUNT(DISTINCT o.`id`) AS order_count,
  SUM(o.`net_amount`) AS total_sales,
  SUM(CASE WHEN o.`paid_status` = 1 THEN o.`net_amount` ELSE 0 END) AS cash_sales,
  SUM(CASE WHEN o.`paid_status` = 2 THEN o.`net_amount` ELSE 0 END) AS credit_sales,
  SUM(CASE WHEN o.`paid_status` = 0 THEN o.`net_amount` ELSE 0 END) AS loan_sales,
  SUM(o.`vat_charge`) AS total_vat,
  SUM(o.`service_charge`) AS total_service_charge,
  SUM(o.`discount`) AS total_discounts,
  COUNT(DISTINCT o.`customer_name`) AS unique_customers,
  AVG(o.`net_amount`) AS avg_order_value
FROM `orders` o
WHERE o.`date_time` > 0
GROUP BY DATE(FROM_UNIXTIME(o.`date_time`));

-- 11.4 Inventory Valuation
CREATE OR REPLACE VIEW `v_inventory_valuation` AS
SELECT 
  p.`id` AS product_id,
  p.`name`,
  p.`sku`,
  pt.`name` AS product_type,
  p.`qty` AS current_qty,
  p.`cost_price`,
  p.`reorder_point`,
  p.`reorder_qty`,
  (p.`qty` * p.`cost_price`) AS stock_value,
  CASE 
    WHEN p.`qty` <= 0 THEN 'Out of Stock'
    WHEN p.`qty` <= p.`reorder_point` THEN 'Low Stock'
    WHEN p.`qty` >= (p.`reorder_point` * 5) THEN 'Overstock'
    ELSE 'OK'
  END AS stock_status,
  s.`name` AS store_name
FROM `products` p
JOIN `product_types` pt ON p.`product_type_id` = pt.`id`
LEFT JOIN `stores` s ON p.`store_id` = s.`id`
WHERE p.`track_inventory` = 1 AND p.`availability` = 1;

-- 11.5 Credit Aging
CREATE OR REPLACE VIEW `v_credit_aging` AS
SELECT 
  c.`id` AS customer_id,
  c.`username` AS customer_name,
  c.`oname` AS organization_name,
  c.`phone`,
  c.`email`,
  cc.`id` AS credit_id,
  cc.`credit_no`,
  cc.`original_amount`,
  cc.`paid_amount`,
  cc.`balance`,
  cc.`credit_date`,
  cc.`due_date`,
  cc.`status`,
  DATEDIFF(CURDATE(), cc.`due_date`) AS days_overdue,
  CASE 
    WHEN cc.`due_date` >= CURDATE() THEN 'Current'
    WHEN DATEDIFF(CURDATE(), cc.`due_date`) <= 30 THEN '1-30 Days'
    WHEN DATEDIFF(CURDATE(), cc.`due_date`) <= 60 THEN '31-60 Days'
    WHEN DATEDIFF(CURDATE(), cc.`due_date`) <= 90 THEN '61-90 Days'
    ELSE '90+ Days'
  END AS aging_bucket
FROM `customer_credits` cc
JOIN `customer` c ON cc.`customer_id` = c.`id`
WHERE cc.`status` IN ('active','partial','overdue') AND cc.`balance` > 0;

-- 11.6 General Ledger Trial Balance
CREATE OR REPLACE VIEW `v_trial_balance` AS
SELECT 
  a.`id` AS account_id,
  a.`code`,
  a.`name`,
  a.`type`,
  COALESCE(SUM(CASE WHEN je.`entry_date` < ? THEN jl.`debit` ELSE 0 END), 0) AS opening_debit,
  COALESCE(SUM(CASE WHEN je.`entry_date` < ? THEN jl.`credit` ELSE 0 END), 0) AS opening_credit,
  COALESCE(SUM(CASE WHEN je.`entry_date` BETWEEN ? AND ? THEN jl.`debit` ELSE 0 END), 0) AS period_debit,
  COALESCE(SUM(CASE WHEN je.`entry_date` BETWEEN ? AND ? THEN jl.`credit` ELSE 0 END), 0) AS period_credit
FROM `accounts` a
LEFT JOIN `journal_lines` jl ON a.`id` = jl.`account_id`
LEFT JOIN `journal_entries` je ON jl.`entry_id` = je.`id` AND je.`status` = 'posted'
WHERE a.`is_active` = 1 AND a.`is_control` = 0
GROUP BY a.`id`, a.`code`, a.`name`, a.`type`;

-- ============================================================
-- SECTION 12: STORED PROCEDURES & FUNCTIONS
-- ============================================================

DELIMITER //

-- 12.1 Generate next credit number
CREATE FUNCTION `fn_generate_credit_no`() RETURNS VARCHAR(30)
READS SQL DATA
DETERMINISTIC
BEGIN
  DECLARE v_prefix VARCHAR(15);
  DECLARE v_seq INT;
  DECLARE v_credit_no VARCHAR(30);
  
  SET v_prefix = CONCAT('CR-', DATE_FORMAT(CURDATE(), '%Y'), '-');
  
  SELECT COALESCE(MAX(CAST(SUBSTRING(`credit_no`, LENGTH(v_prefix) + 1) AS UNSIGNED)), 0) + 1
  INTO v_seq
  FROM `customer_credits`
  WHERE `credit_no` LIKE CONCAT(v_prefix, '%');
  
  SET v_credit_no = CONCAT(v_prefix, LPAD(v_seq, 4, '0'));
  RETURN v_credit_no;
END//

-- 12.2 Generate next payment number
CREATE FUNCTION `fn_generate_payment_no`() RETURNS VARCHAR(30)
READS SQL DATA
DETERMINISTIC
BEGIN
  DECLARE v_prefix VARCHAR(15);
  DECLARE v_seq INT;
  DECLARE v_payment_no VARCHAR(30);
  
  SET v_prefix = CONCAT('CP-', DATE_FORMAT(CURDATE(), '%Y%m%d'), '-');
  
  SELECT COALESCE(MAX(CAST(SUBSTRING(`payment_no`, LENGTH(v_prefix) + 1) AS UNSIGNED)), 0) + 1
  INTO v_seq
  FROM `credit_payments`
  WHERE `payment_no` LIKE CONCAT(v_prefix, '%');
  
  SET v_payment_no = CONCAT(v_prefix, LPAD(v_seq, 4, '0'));
  RETURN v_payment_no;
END//

-- 12.3 Generate next journal entry number
CREATE FUNCTION `fn_generate_journal_ref`(p_ref_type VARCHAR(30)) RETURNS VARCHAR(50)
READS SQL DATA
DETERMINISTIC
BEGIN
  DECLARE v_prefix VARCHAR(20);
  DECLARE v_seq INT;
  DECLARE v_ref_no VARCHAR(50);
  
  SET v_prefix = CONCAT(UPPER(p_ref_type), '-', DATE_FORMAT(CURDATE(), '%Y%m'), '-');
  
  SELECT COALESCE(MAX(CAST(SUBSTRING(`ref_no`, LENGTH(v_prefix) + 1) AS UNSIGNED)), 0) + 1
  INTO v_seq
  FROM `journal_entries`
  WHERE `ref_no` LIKE CONCAT(v_prefix, '%');
  
  SET v_ref_no = CONCAT(v_prefix, LPAD(v_seq, 5, '0'));
  RETURN v_ref_no;
END//

-- 12.4 Post Journal Entry (with validation)
CREATE PROCEDURE `sp_post_journal_entry`(
  IN p_entry_date DATE,
  IN p_ref_type VARCHAR(30),
  IN p_memo VARCHAR(255),
  IN p_created_by INT,
  IN p_lines JSON -- [{"account_code": "1000", "debit": 100, "credit": 0, "description": "..."}, ...]
)
BEGIN
  DECLARE v_entry_id BIGINT;
  DECLARE v_ref_no VARCHAR(50);
  DECLARE v_total_debit DECIMAL(18,2) DEFAULT 0;
  DECLARE v_total_credit DECIMAL(18,2) DEFAULT 0;
  DECLARE v_line_count INT;
  DECLARE i INT DEFAULT 0;
  DECLARE v_account_code VARCHAR(20);
  DECLARE v_debit DECIMAL(18,2);
  DECLARE v_credit DECIMAL(18,2);
  DECLARE v_description VARCHAR(255);
  DECLARE v_account_id INT;
  DECLARE v_error VARCHAR(255);
  
  -- Calculate totals from JSON
  SET v_line_count = JSON_LENGTH(p_lines);
  
  WHILE i < v_line_count DO
    SET v_account_code = JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].account_code')));
    SET v_debit = CAST(JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].debit'))) AS DECIMAL(18,2));
    SET v_credit = CAST(JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].credit'))) AS DECIMAL(18,2));
    SET v_description = JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].description')));
    
    SET v_total_debit = v_total_debit + v_debit;
    SET v_total_credit = v_total_credit + v_credit;
    
    SET i = i + 1;
  END WHILE;
  
  -- Validate balanced
  IF ABS(v_total_debit - v_total_credit) > 0.01 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Journal entry not balanced: debits != credits';
  END IF;
  
  IF v_total_debit = 0 AND v_total_credit = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Journal entry has no amounts';
  END IF;
  
  -- Generate ref_no
  SET v_ref_no = fn_generate_journal_ref(p_ref_type);
  
  -- Insert header
  INSERT INTO `journal_entries` (`entry_date`, `ref_no`, `ref_type`, `memo`, `status`, `created_by`, `posted_by`, `posted_at`)
  VALUES (p_entry_date, v_ref_no, p_ref_type, p_memo, 'posted', p_created_by, p_created_by, NOW());
  
  SET v_entry_id = LAST_INSERT_ID();
  
  -- Insert lines
  SET i = 0;
  WHILE i < v_line_count DO
    SET v_account_code = JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].account_code')));
    SET v_debit = CAST(JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].debit'))) AS DECIMAL(18,2));
    SET v_credit = CAST(JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].credit'))) AS DECIMAL(18,2));
    SET v_description = JSON_UNQUOTE(JSON_EXTRACT(p_lines, CONCAT('$[', i, '].description')));
    
    SELECT `id` INTO v_account_id FROM `accounts` WHERE `code` = v_account_code AND `is_active` = 1;
    
    IF v_account_id IS NULL THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = CONCAT('Account not found: ', v_account_code);
    END IF;
    
    INSERT INTO `journal_lines` (`entry_id`, `account_id`, `debit`, `credit`, `description`)
    VALUES (v_entry_id, v_account_id, v_debit, v_credit, v_description);
    
    SET i = i + 1;
  END WHILE;
  
  SELECT v_entry_id AS entry_id, v_ref_no AS ref_no;
END//

-- 12.5 Update Credit Status
CREATE PROCEDURE `sp_update_credit_status`(IN p_credit_id BIGINT)
BEGIN
  DECLARE v_balance DECIMAL(18,2);
  DECLARE v_due_date DATE;
  DECLARE v_new_status VARCHAR(20);
  
  SELECT `balance`, `due_date` INTO v_balance, v_due_date
  FROM `customer_credits` WHERE `id` = p_credit_id;
  
  IF v_balance <= 0 THEN
    SET v_new_status = 'paid';
  ELSEIF v_due_date < CURDATE() THEN
    SET v_new_status = 'overdue';
  ELSEIF v_balance < (SELECT `original_amount` FROM `customer_credits` WHERE `id` = p_credit_id) THEN
    SET v_new_status = 'partial';
  ELSE
    SET v_new_status = 'active';
  END IF;
  
  UPDATE `customer_credits` SET `status` = v_new_status WHERE `id` = p_credit_id;
END//

-- 12.6 Check and Create Stock Alerts
CREATE PROCEDURE `sp_check_stock_alerts`()
BEGIN
  DECLARE done INT DEFAULT FALSE;
  DECLARE v_product_id INT;
  DECLARE v_store_id INT;
  DECLARE v_qty DECIMAL(18,4);
  DECLARE v_reorder_point INT;
  DECLARE v_name VARCHAR(255);
  DECLARE v_sku VARCHAR(255);
  DECLARE v_alert_type VARCHAR(30);
  DECLARE v_threshold DECIMAL(18,4);
  
  DECLARE cur CURSOR FOR
    SELECT `id`, `store_id`, `qty`, `reorder_point`, `name`, `sku`
    FROM `products`
    WHERE `track_inventory` = 1 AND `availability` = 1;
  
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
  
  OPEN cur;
  read_loop: LOOP
    FETCH cur INTO v_product_id, v_store_id, v_qty, v_reorder_point, v_name, v_sku;
    IF done THEN LEAVE read_loop; END IF;
    
    IF v_qty <= 0 THEN
      SET v_alert_type = 'out_of_stock';
      SET v_threshold = 0;
    ELSEIF v_qty <= v_reorder_point THEN
      SET v_alert_type = 'low_stock';
      SET v_threshold = v_reorder_point;
    ELSE
      ITERATE read_loop;
    END IF;
    
    -- Check if alert already exists
    IF NOT EXISTS (
      SELECT 1 FROM `stock_alerts` 
      WHERE `product_id` = v_product_id AND `store_id` = v_store_id 
        AND `alert_type` = v_alert_type AND `status` = 'active'
    ) THEN
      INSERT INTO `stock_alerts` (`product_id`, `store_id`, `alert_type`, `current_qty`, `threshold_qty`, `status`)
      VALUES (v_product_id, v_store_id, v_alert_type, v_qty, v_threshold, 'active');
    ELSE
      -- Update existing alert
      UPDATE `stock_alerts` 
      SET `current_qty` = v_qty, `threshold_qty` = v_threshold, `notified_at` = NULL
      WHERE `product_id` = v_product_id AND `store_id` = v_store_id 
        AND `alert_type` = v_alert_type AND `status` = 'active';
    END IF;
    
  END LOOP;
  CLOSE cur;
END//

DELIMITER ;

-- ============================================================
-- SECTION 13: TRIGGERS FOR AUTOMATION
-- ============================================================

-- 13.1 Auto-create credit when order has balance due
DELIMITER //
CREATE TRIGGER `trg_order_after_insert` AFTER INSERT ON `orders`
FOR EACH ROW
BEGIN
  IF NEW.`paid_status` = 0 OR NEW.`payment_received` < NEW.`net_amount` THEN
    INSERT INTO `customer_credits` (
      `customer_id`, `order_id`, `credit_no`, `original_amount`, 
      `paid_amount`, `balance`, `credit_date`, `due_date`, 
      `status`, `created_by`
    ) VALUES (
      NEW.`customer_name`, NEW.`id`, fn_generate_credit_no(), 
      NEW.`net_amount`, NEW.`payment_received`, 
      NEW.`net_amount` - NEW.`payment_received`,
      DATE(FROM_UNIXTIME(NEW.`date_time`)),
      DATE_ADD(DATE(FROM_UNIXTIME(NEW.`date_time`)), INTERVAL 30 DAY),
      CASE WHEN NEW.`payment_received` > 0 THEN 'partial' ELSE 'active' END,
      NEW.`user_id`
    );
  END IF;
END//

-- 13.2 Update credit balance on payment
CREATE TRIGGER `trg_credit_payment_after_insert` AFTER INSERT ON `credit_payments`
FOR EACH ROW
BEGIN
  UPDATE `customer_credits` 
  SET `paid_amount` = `paid_amount` + NEW.`amount`,
      `balance` = `original_amount` - (`paid_amount` + NEW.`amount`),
      `status` = CASE 
        WHEN `original_amount` - (`paid_amount` + NEW.`amount`) <= 0 THEN 'paid'
        WHEN `due_date` < CURDATE() THEN 'overdue'
        WHEN `paid_amount` + NEW.`amount` > 0 THEN 'partial'
        ELSE 'active'
      END
  WHERE `id` = NEW.`credit_id`;
  
  CALL sp_update_credit_status(NEW.`credit_id`);
END//

-- 13.3 Stock movement on order creation
CREATE TRIGGER `trg_order_item_after_insert` AFTER INSERT ON `orders_item`
FOR EACH ROW
BEGIN
  DECLARE v_product_type INT;
  DECLARE v_track_inventory TINYINT;
  DECLARE v_cost_price DECIMAL(18,4);
  DECLARE v_store_id INT;
  
  SELECT `product_type_id`, `track_inventory`, `cost_price`, `store_id`
  INTO v_product_type, v_track_inventory, v_cost_price, v_store_id
  FROM `products` WHERE `id` = NEW.`product_id`;
  
  IF v_track_inventory = 1 THEN
    -- Update product qty
    UPDATE `products` SET `qty` = `qty` - NEW.`qty` WHERE `id` = NEW.`product_id`;
    
    -- Create stock movement
    INSERT INTO `stock_movements` (
      `product_id`, `store_id`, `type`, `qty`, `unit_cost`, `total_cost`,
      `ref_type`, `ref_id`, `user_id`
    ) VALUES (
      NEW.`product_id`, v_store_id, 'sale', -NEW.`qty`, 
      COALESCE(v_cost_price, 0), COALESCE(v_cost_price, 0) * NEW.`qty`,
      'orders', NEW.`order_id`, 
      (SELECT `user_id` FROM `orders` WHERE `id` = NEW.`order_id`)
    );
    
    -- Check for alerts
    CALL sp_check_stock_alerts();
  END IF;
END//

-- 13.4 Audit log on credit changes
CREATE TRIGGER `trg_credit_after_update` AFTER UPDATE ON `customer_credits`
FOR EACH ROW
BEGIN
  IF OLD.`balance` != NEW.`balance` OR OLD.`status` != NEW.`status` THEN
    INSERT INTO `audit_logs` (`user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`)
    VALUES (
      @current_user_id, 'update', 'customer_credit', NEW.`id`,
      JSON_OBJECT('balance', OLD.`balance`, 'status', OLD.`status`, 'paid_amount', OLD.`paid_amount`),
      JSON_OBJECT('balance', NEW.`balance`, 'status', NEW.`status`, 'paid_amount', NEW.`paid_amount`)
    );
  END IF;
END//

DELIMITER ;

-- ============================================================
-- SECTION 14: INDEXES FOR PERFORMANCE
-- ============================================================

-- Orders indexes
CREATE INDEX `idx_orders_customer_date` ON `orders` (`customer_name`, `date_time`);
CREATE INDEX `idx_orders_paid_status` ON `orders` (`paid_status`);
CREATE INDEX `idx_orders_process_status` ON `orders` (`process_status`);

-- Payments indexes
CREATE INDEX `idx_payment_order` ON `payment` (`order_no`);
CREATE INDEX `idx_payment_date` ON `payment` (`datetime`);

-- Stock movements indexes
CREATE INDEX `idx_stock_product_store` ON `stock_movements` (`product_id`, `store_id`);

-- Notification indexes
CREATE INDEX `idx_notification_scheduled` ON `scheduled_notifications` (`scheduled_for`, `status`);

-- ============================================================
-- RE-ENABLE FOREIGN KEY CHECKS
-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- MIGRATION COMPLETE
-- ============================================================
SELECT 'Migration 001_complete_erp_upgrade completed successfully' AS status;