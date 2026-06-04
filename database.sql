-- SmartBill Database Schema
-- AI-Assisted Tanglish Voice, Image & Barcode-Based Smart Retail Billing System
-- Run this in phpMyAdmin or MySQL CLI: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS smartbill CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartbill;

-- ─────────────────────────────────────────────
-- PRODUCTS TABLE
-- ─────────────────────────────────────────────
CREATE TABLE products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(200) NOT NULL,
    barcode    VARCHAR(100) UNIQUE,
    price      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock      INT NOT NULL DEFAULT 0,
    category   VARCHAR(100),
    image_path VARCHAR(300),
    unit       VARCHAR(50) DEFAULT 'pcs',
    gst_rate   DECIMAL(5,2) DEFAULT 5.00,
    is_active  TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─────────────────────────────────────────────
-- BILLS TABLE
-- ─────────────────────────────────────────────
CREATE TABLE bills (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    bill_number  VARCHAR(50) UNIQUE NOT NULL,
    subtotal     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    gst_amount   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_mode ENUM('cash','upi','card','credit') DEFAULT 'cash',
    cashier_name VARCHAR(100),
    bill_date    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    pdf_path     VARCHAR(300)
);

-- ─────────────────────────────────────────────
-- BILL ITEMS TABLE
-- ─────────────────────────────────────────────
CREATE TABLE bill_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    bill_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    gst_rate   DECIMAL(5,2) NOT NULL DEFAULT 5.00,
    total      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (bill_id)    REFERENCES bills(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- ─────────────────────────────────────────────
-- SALES LOG (for prediction engine)
-- ─────────────────────────────────────────────
CREATE TABLE sales_log (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity   INT NOT NULL,
    sale_date  DATE NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────────
-- PRICE HISTORY (for dynamic pricing)
-- ─────────────────────────────────────────────
CREATE TABLE price_history (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    product_id  INT NOT NULL,
    old_price   DECIMAL(10,2),
    new_price   DECIMAL(10,2),
    changed_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    changed_by  VARCHAR(100) DEFAULT 'admin',
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ─────────────────────────────────────────────
-- SAMPLE DATA
-- ─────────────────────────────────────────────
INSERT INTO products (name, barcode, price, stock, category, unit, gst_rate) VALUES
('Coca-Cola 500ml',       '8901428000011', 45.00, 50, 'Beverages',     'bottle', 12.00),
('Sprite 750ml',          '8901428000012', 40.00, 35, 'Beverages',     'bottle', 12.00),
('Lays Classic 26g',      '8901519110016', 20.00, 80, 'Snacks',        'pcs',    12.00),
('Parle-G Biscuit 100g',  '8901384000016', 10.00, 120,'Biscuits',      'pcs',     0.00),
('Head & Shoulders 200ml','8901030731418',180.00,  8, 'Personal Care', 'bottle', 18.00),
('Oreo Cookies 120g',     '8901396120016', 35.00, 40, 'Biscuits',      'pcs',    12.00),
('Maggi Noodles 70g',     '1234567890018', 14.00, 60, 'Food',          'pcs',    12.00),
('Amul Butter 100g',      '8901289012017', 52.00, 20, 'Dairy',         'pcs',     0.00),
('Lifebuoy Soap 100g',    '8901056100018', 28.00, 55, 'Personal Care', 'pcs',    18.00),
('Colgate 100g',          '8901314000019', 65.00, 30, 'Personal Care', 'pcs',    18.00),
('Sunflower Oil 1L',      '8901030010010', 155.00, 15,'Grocery',       'bottle',  5.00),
('Britannia GoodDay 50g', '8901396050013', 25.00, 45, 'Biscuits',      'pcs',    12.00);
