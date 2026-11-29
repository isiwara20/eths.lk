-- ==========================================
-- ETHS.LK (Eastern Trading House (Pvt) Ltd) E-Commerce Database Setup
-- Run this in phpMyAdmin (SQL tab)
-- ==========================================

-- Create database
CREATE DATABASE IF NOT EXISTS eths_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eths_db;

-- ==========================================
-- CORE TABLES
-- ==========================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(64) NULL,
    points INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password Reset Tokens table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- PRODUCT TABLES
-- ==========================================

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Subcategories table
CREATE TABLE IF NOT EXISTS subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    subcategory_id INT NULL DEFAULT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    details TEXT NULL,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) NULL,
    cost_price DECIMAL(10,2) NULL,
    stock INT DEFAULT 0,
    warranty_period VARCHAR(20) NULL DEFAULT NULL,
    image VARCHAR(255) NULL,
    images TEXT NULL,
    author VARCHAR(100) DEFAULT 'ETHS.LK',
    status ENUM('active', 'inactive') DEFAULT 'active',
    featured TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    rating INT NOT NULL DEFAULT 5,
    comment TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- SHOPPING TABLES
-- ==========================================

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Coupons table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_type ENUM('percentage', 'fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    max_uses INT DEFAULT 0,
    used_count INT DEFAULT 0,
    expires_at DATE NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- ORDER TABLES
-- ==========================================

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NULL,
    phone VARCHAR(20) NOT NULL,
    district VARCHAR(50) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NULL,
    address_1 VARCHAR(255) NOT NULL,
    address_2 VARCHAR(255) NULL,
    notes TEXT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    delivery_fee DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    coupon_code VARCHAR(50) NULL,
    delivery_method VARCHAR(20) DEFAULT 'standard',
    payment_method VARCHAR(20) DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    points_earned INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Product serial numbers entered by admin during order processing
CREATE TABLE IF NOT EXISTS order_item_serials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    order_item_id INT NOT NULL,
    unit_index TINYINT UNSIGNED NOT NULL DEFAULT 1,
    serial_number VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_item_unit (order_item_id, unit_index),
    UNIQUE KEY uniq_serial (serial_number),
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- USER RELATED TABLES
-- ==========================================

-- User Saved Addresses table
CREATE TABLE IF NOT EXISTS user_saved_addresses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    label VARCHAR(50) DEFAULT 'Home',
    full_name VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NULL,
    district VARCHAR(100) NULL,
    postal_code VARCHAR(10) NULL,
    is_default TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Points History table
CREATE TABLE IF NOT EXISTS points_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    points INT NOT NULL,
    type ENUM('earned', 'redeemed') DEFAULT 'earned',
    description VARCHAR(255) NULL,
    order_id INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- CONTENT TABLES
-- ==========================================

-- Banners table
CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NULL,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255) NULL,
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NULL,
    rating INT NOT NULL DEFAULT 5,
    message TEXT NOT NULL,
    order_number VARCHAR(50) NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Subscribers table
CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Site Settings table
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    value TEXT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- CHAT TABLES
-- ==========================================

-- Chat Conversations table
CREATE TABLE IF NOT EXISTS chat_conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    guest_name VARCHAR(100) NULL,
    guest_email VARCHAR(150) NULL,
    status ENUM('bot', 'awaiting_email', 'human_requested', 'human_active', 'closed') DEFAULT 'bot',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Chat Messages table
CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT NOT NULL,
    sender ENUM('user', 'bot', 'admin') DEFAULT 'user',
    message TEXT NOT NULL,
    message_type ENUM('text', 'products', 'quick_replies') DEFAULT 'text',
    metadata JSON NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_conversation (conversation_id),
    INDEX idx_sender (sender)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==========================================
-- DEFAULT DATA
-- ==========================================

-- Insert default admin (email: etnpvt@gmail.com, password: Admin@123)
INSERT INTO admins (name, email, password, role) VALUES 
('ETHS.LK Admin', 'etnpvt@gmail.com', '$2y$10$8WxYfKzR1t5J5rQXtHkVxOZ1xGfF5HXJN0q5v5PJZV9b0kFz5XQWK', 'super_admin')
ON DUPLICATE KEY UPDATE name = name;

-- Insert default site settings
INSERT INTO site_settings (setting_key, value) VALUES 
('store_name', 'ETHS.LK'),
('store_phone', '077 209 3737 / 074 336 3739'),
('store_email', 'etnpvt@gmail.com'),
('store_address', '243/1, Old Harbor Road, Neithal Nagar, Mutur-01'),
('whatsapp_number', '94743363739'),
('order_notification_email', 'etnpvt@gmail.com'),
('low_stock_email', 'etnpvt@gmail.com'),
('low_stock_threshold', '5'),
('delivery_fee', '350'),
('free_delivery_min', '2500'),
('sms_enabled', '0'),
('sms_api_provider', 'notify_lk'),
('sms_shoutout_api_key', ''),
('sms_shoutout_source', ''),
('sms_order_placed_enabled', '1'),
('sms_order_status_enabled', '1'),
('sms_admin_new_order_enabled', '1'),
('sms_admin_low_stock_enabled', '1'),
('google_analytics_enabled', '0'),
('google_analytics_id', '')
ON DUPLICATE KEY UPDATE value = value;

-- SMS log table
CREATE TABLE IF NOT EXISTS sms_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_name VARCHAR(150) NULL,
    recipient VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('sent','failed') NOT NULL DEFAULT 'sent',
    error_message VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at),
    INDEX idx_campaign (campaign_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Warranty registry (one row per purchased unit)
CREATE TABLE IF NOT EXISTS warranty_registry (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    order_item_id INT NOT NULL,
    product_id INT NOT NULL,
    user_id INT NULL,
    invoice_number VARCHAR(80) NOT NULL,
    serial_number VARCHAR(100) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    warranty_period VARCHAR(20) NOT NULL,
    purchase_date DATE NOT NULL,
    expires_at DATE NOT NULL,
    unit_index TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_serial (serial_number),
    INDEX idx_invoice (invoice_number),
    INDEX idx_order (order_id),
    INDEX idx_user (user_id),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Warranty claims
CREATE TABLE IF NOT EXISTS warranty_claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_number VARCHAR(24) NOT NULL UNIQUE,
    registry_id INT NULL,
    order_id INT NULL,
    user_id INT NULL,
    invoice_number VARCHAR(80) NOT NULL,
    invoice_date DATE NULL,
    serial_number VARCHAR(100) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NULL,
    phone VARCHAR(30) NOT NULL,
    issue_type VARCHAR(150) NOT NULL,
    issue_description TEXT NOT NULL,
    attachment VARCHAR(255) NULL,
    status ENUM('pending','approved','replaced') NOT NULL DEFAULT 'pending',
    admin_notes TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_claim_number (claim_number),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Main Categories for ETHS.LK (Eastern Trading House (Pvt) Ltd)
INSERT INTO categories (name, slug, description, sort_order, status) VALUES
('Poultry Farming', 'poultry-farming', 'Egg incubators, poultry feeders, drinkers, brooders, cages, ventilation fans, and poultry farm supplies.', 1, 'active'),
('Animal Farming', 'animal-farming', 'Cattle, goat, sheep, pig, and dairy farming equipment, milking machines, feeders, drinkers, and livestock handling tools.', 2, 'active'),
('Agriculture & Gardening', 'agriculture-gardening', 'Agricultural machinery, grass chaff cutters, water pumps, irrigation systems, sprayers, gardening tools, and greenhouse supplies.', 3, 'active'),
('Electronics & Electrical Accessories', 'electronics-electrical-accessories', 'Temperature & humidity controllers, sensors, probes, timers, relays, motors, fans, pumps, power supplies, and electronic components.', 4, 'active'),
('Animal Fencing & Security', 'animal-fencing-security', 'Galvanized wire, electric fence systems, insulators, fence accessories, and gate springs.', 5, 'active'),
('Food Processing & Equipment', 'food-processing-equipment', 'Food dehydrators, yogurt incubators, food processing machines, drying equipment, packaging machines, and stainless steel equipment.', 6, 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), sort_order = VALUES(sort_order), status = 'active';

-- Insert Subcategories
-- 1. Poultry Farming
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Egg Incubators & Hatchers', 'egg-incubators-hatchers', 1, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Poultry Feeders', 'poultry-feeders', 2, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Poultry Drinkers', 'poultry-drinkers', 3, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Brooder Equipment', 'brooder-equipment', 4, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Egg Trays & Accessories', 'egg-trays-accessories', 5, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Poultry Cages', 'poultry-cages', 6, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Ventilation Fans', 'ventilation-fans', 7, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Poultry Farm Equipment', 'poultry-farm-equipment', 8, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Poultry Farm Supplies', 'poultry-farm-supplies', 9, 'active' FROM categories WHERE slug = 'poultry-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

-- 2. Animal Farming
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Cattle Farming Equipment', 'cattle-farming-equipment', 1, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Goat & Sheep Farming', 'goat-sheep-farming', 2, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Pig Farming Equipment', 'pig-farming-equipment', 3, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Dairy Farming Equipment', 'dairy-farming-equipment', 4, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Animal Feeders & Drinkers', 'animal-feeders-drinkers', 5, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Milking Equipment', 'milking-equipment', 6, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Livestock Handling Equipment', 'livestock-handling-equipment', 7, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Animal Farm Accessories', 'animal-farm-accessories', 8, 'active' FROM categories WHERE slug = 'animal-farming'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

-- 3. Agriculture & Gardening
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Agricultural Machinery', 'agricultural-machinery', 1, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Grass Chaff Cutters', 'grass-chaff-cutters', 2, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Water Pumps', 'water-pumps', 3, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Irrigation Systems', 'irrigation-systems', 4, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Agricultural Sprayers', 'agricultural-sprayers', 5, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Gardening Tools', 'gardening-tools', 6, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Greenhouse Equipment', 'greenhouse-equipment', 7, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Seeds & Planting Accessories', 'seeds-planting-accessories', 8, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Fertilizer & Farm Supplies', 'fertilizer-farm-supplies', 9, 'active' FROM categories WHERE slug = 'agriculture-gardening'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

-- 4. Electronics & Electrical Accessories
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Temperature Controllers', 'temperature-controllers', 1, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Humidity Controllers', 'humidity-controllers', 2, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Sensors & Probes', 'sensors-probes', 3, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Timers & Relays', 'timers-relays', 4, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Motors & Actuators', 'motors-actuators', 5, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Fans & Blowers', 'fans-blowers', 6, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Pumps', 'pumps', 7, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Power Supplies', 'power-supplies', 8, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Cables & Connectors', 'cables-connectors', 9, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Electronic Components', 'electronic-components', 10, 'active' FROM categories WHERE slug = 'electronics-electrical-accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

-- 5. Animal Fencing & Security
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Galvanized Wire', 'galvanized-wire', 1, 'active' FROM categories WHERE slug = 'animal-fencing-security'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Electric Fence Systems', 'electric-fence-systems', 2, 'active' FROM categories WHERE slug = 'animal-fencing-security'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Insulator', 'insulator', 3, 'active' FROM categories WHERE slug = 'animal-fencing-security'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Fence Accessories', 'fence-accessories', 4, 'active' FROM categories WHERE slug = 'animal-fencing-security'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Gate spring', 'gate-spring', 5, 'active' FROM categories WHERE slug = 'animal-fencing-security'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);

-- 6. Food Processing & Equipment
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Food Dehydrators', 'food-dehydrators', 1, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Yogurt Incubators', 'yogurt-incubators', 2, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Food Processing Machines', 'food-processing-machines', 3, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Drying Equipment', 'drying-equipment', 4, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Packaging Machines', 'packaging-machines', 5, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
INSERT INTO subcategories (category_id, name, slug, sort_order, status)
SELECT id, 'Stainless Steel Equipment', 'stainless-steel-equipment', 6, 'active' FROM categories WHERE slug = 'food-processing-equipment'
ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order);
