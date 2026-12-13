-- ==============================================================================
-- NutriTunsi - Inventory Standalone Database (inventory_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `inventory_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inventory_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inventory_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    ingredient_ref INT UNSIGNED NULL,
    calories_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    protein_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    custom_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(8, 2) NOT NULL DEFAULT 1.00,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    expiry_date DATE NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'other',
    added_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_inv_user_expiry (user_id, expiry_date),
    INDEX idx_inv_expiry (expiry_date),
    INDEX idx_inv_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pantry_recipe_ideas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_fr VARCHAR(200) NOT NULL,
    title_en VARCHAR(200) NOT NULL,
    title_ar VARCHAR(200) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'traditional',
    prep_time_min INT UNSIGNED NOT NULL DEFAULT 20,
    required_keywords VARCHAR(500) NOT NULL,
    calories_per_serving INT UNSIGNED NOT NULL DEFAULT 350,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pri_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Optimize indexes for existing databases)
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_inv_user_expiry ON inventory_items (user_id, expiry_date);
CREATE INDEX IF NOT EXISTS idx_inv_category ON inventory_items (category);
CREATE INDEX IF NOT EXISTS idx_pri_category ON pantry_recipe_ideas (category);
DROP INDEX IF EXISTS idx_inv_user ON inventory_items;

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
INSERT IGNORE INTO inventory_items (id, user_id, ingredient_ref, calories_100g, protein_100g, custom_name, quantity, unit, expiry_date, category, added_date) VALUES
(1, 2, 9, 265.00, 9.00, 'Pain rassis traditionnel', 300.00, 'g', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'cereals', CURDATE()),
(2, 2, 7, 143.00, 12.60, 'Œufs fermiers frais', 6.00, 'piece', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'eggs', CURDATE()),
(3, 2, 5, 18.00, 0.90, 'Tomates fraîches', 450.00, 'g', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'vegetables', CURDATE()),
(4, 2, 6, 20.00, 1.00, 'Piments verts', 150.00, 'g', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'vegetables', CURDATE()),
(5, 2, 2, 164.00, 8.90, 'Pois chiches cuits', 500.00, 'g', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'legumes', CURDATE()),
(6, 2, 3, 884.00, 0.00, 'Huile d\'olive vierge extra', 750.00, 'ml', DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'fats', CURDATE());

INSERT IGNORE INTO pantry_recipe_ideas (id, title_fr, title_en, title_ar, category, prep_time_min, required_keywords, calories_per_serving) VALUES
(1, 'Lablabi authentique anti-gaspillage', 'Authentic Zero-Waste Lablabi', 'لبلابي تونسي أصيل', 'waste-reduction', 30, 'pain,pois chiches,huile,œuf', 460),
(2, 'Ojja traditionnelle aux œufs', 'Traditional Tunisian Ojja', 'عجة تونسية تقليدية', 'sport', 25, 'tomates,piments,œuf,huile', 410),
(3, 'Salade Tunisienne croquante', 'Crunchy Tunisian Salad', 'سلاطة تونسية مقرمشة', 'wellness', 15, 'tomates,piments,huile', 180);
