-- ==============================================================================
-- NutriTunsi - Anti_Gaspillage Standalone Database (waste_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `waste_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `waste_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS waste_offers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    merchant_ref INT UNSIGNED NULL,
    merchant_name VARCHAR(150) NOT NULL DEFAULT 'Partenaire NutriTunsi',
    title VARCHAR(200) NOT NULL,
    store_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'boulangerie',
    original_price_dt DECIMAL(8, 2) NOT NULL,
    discounted_price_dt DECIMAL(8, 2) NOT NULL,
    quantity_available INT UNSIGNED NOT NULL DEFAULT 1,
    pickup_time_start TIME NOT NULL,
    pickup_time_end TIME NOT NULL,
    pickup_date DATE NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    description TEXT NULL,
    status ENUM('available', 'sold_out', 'expired', 'cancelled') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_wo_status_qty (status, quantity_available),
    INDEX idx_wo_city (city),
    INDEX idx_wo_pickup_date (pickup_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS waste_reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    offer_id INT UNSIGNED NOT NULL,
    user_ref INT UNSIGNED NULL,
    customer_name VARCHAR(150) NOT NULL DEFAULT 'Client NutriTunsi',
    customer_email VARCHAR(191) NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    total_price_dt DECIMAL(8, 2) NOT NULL,
    reservation_code VARCHAR(32) NOT NULL UNIQUE,
    status ENUM('confirmed', 'collected', 'cancelled') NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_wr_offer FOREIGN KEY (offer_id) REFERENCES waste_offers(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_wr_user (user_ref),
    INDEX idx_wr_offer (offer_id),
    INDEX idx_wr_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS challenges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    title_fr VARCHAR(150) NOT NULL,
    title_en VARCHAR(150) NOT NULL,
    title_ar VARCHAR(150) NOT NULL,
    description_fr TEXT NOT NULL,
    description_en TEXT NOT NULL,
    description_ar TEXT NOT NULL,
    badge_name VARCHAR(100) NOT NULL,
    badge_icon VARCHAR(50) NOT NULL DEFAULT 'award',
    points INT UNSIGNED NOT NULL DEFAULT 50,
    duration_days INT UNSIGNED NOT NULL DEFAULT 7,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_challenges_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_challenges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_ref INT UNSIGNED NOT NULL,
    participant_name VARCHAR(150) NOT NULL DEFAULT 'Membre NutriTunsi',
    challenge_id INT UNSIGNED NOT NULL,
    progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 0 CHECK (progress_percent BETWEEN 0 AND 100),
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    completed_at DATETIME NULL,
    points_earned INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_uc_challenge FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_challenge (user_ref, challenge_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Optimize indexes for existing databases)
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_wo_status_qty ON waste_offers (status, quantity_available);
CREATE INDEX IF NOT EXISTS idx_wo_pickup_date ON waste_offers (pickup_date);
CREATE INDEX IF NOT EXISTS idx_wr_created ON waste_reservations (created_at);
CREATE INDEX IF NOT EXISTS idx_challenges_active ON challenges (is_active);
DROP INDEX IF EXISTS idx_wr_code ON waste_reservations;
DROP INDEX IF EXISTS idx_uc_user ON user_challenges;
DROP INDEX IF EXISTS idx_wo_status ON waste_offers;

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
INSERT IGNORE INTO waste_offers (id, merchant_ref, merchant_name, title, store_name, address, city, category, original_price_dt, discounted_price_dt, quantity_available, pickup_time_start, pickup_time_end, pickup_date, image_url, description, status) VALUES
(2, 1, 'Dr. Amira Trabelsi', 'Cagette Primeur - Légumes & Fruits Maraîchers', 'Marché Frais Lafayette', '45 Rue de Palestine', 'Tunis', 'primeur', 22.00, 7.50, 4, '17:45:00', '19:30:00', CURDATE(), 'https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=600&q=80', 'Tomates bien mûres parfaites pour sauce ou Ojja, courgettes fraîches et blettes du terroir.', 'available'),
(3, 1, 'Dr. Amira Trabelsi', 'Box Poissonnerie Côtière - Filets & Poissons du Jour', 'Pêcherie La Goulette Bleue', 'Port de pêche de La Goulette', 'La Goulette', 'poissonnerie', 35.00, 14.00, 2, '18:00:00', '19:15:00', CURDATE(), 'https://images.unsplash.com/photo-1534483509719-3feaee7c30da?auto=format&fit=crop&w=600&q=80', 'Petits poissons de roche et découpes fraîches pour bouillon parfumé ou couscous.', 'available'),
(4, 1, 'Dr. Amira Trabelsi', 'Pâtisserie Tunisienne Légère du Jour', 'Maison Masmoudi', 'Ennasr 2', 'Ariana', 'patisserie', 25.00, 9.00, 1, '19:00:00', '20:30:00', CURDATE(), 'https://images.unsplash.com/photo-1579372786545-d24232daf58c?auto=format&fit=crop&w=600&q=80', 'Gâteaux traditionnels légers aux amandes et dattes de première qualité.', 'available'),
(5, 1, 'Dr. Amira Trabelsi', 'Panier Épicerie Fine Bio - Légumineuses & Vrac', 'Biomarché Menzah 6', 'Centre Makni', 'Tunis', 'epicerie', 20.00, 8.00, 5, '18:00:00', '20:00:00', CURDATE(), 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80', 'Légumineuses sèches (lentilles, pois chiches) et flocons d\'avoine en DLUO proche.', 'available');

INSERT INTO challenges (id, code, title_fr, title_en, title_ar, description_fr, description_en, description_ar, badge_name, badge_icon, points, duration_days, is_active) VALUES
(1, 'pain-zero-perte', 'Semaine Pain Zéro Perte', 'Zero-Bread-Waste Week', 'أسبوع الخبز دون إهدار', 'Ne jetez plus aucun morceau de pain pendant 7 jours. Cuisinez-les en Lablabi ou faites-en de la chapelure.', 'Do not throw away any piece of bread for 7 days.', 'لا ترمِ أي قطعة خبز لمدة 7 أيام وحولها للبلابي أو بقسماط.', 'Sauveur du Pain Tunisien', 'wheat', 100, 7, TRUE),
(2, 'terroir-100-local', '100% Produits de Saison', '100% Seasonal Challenge', 'تحدي الموسمية 100%', 'Consommez exclusivement des fruits et légumes issus du calendrier saisonnier tunisien pendant une semaine.', 'Eat 100% seasonal local produce for a week.', 'استهلك خضار وغلال الموسم التونسي حصراً لمدة أسبوع.', 'Gardien du Terroir', 'sun', 150, 7, TRUE),
(3, 'bouillon-epluchures', 'Alchimiste des Épluchures', 'Peel Stock Alchemist', 'سيد مرق القشور', 'Collectez vos épluchures de légumes propres au congélateur et réalisez un bouillon maison parfumé.', 'Collect vegetable peels and brew a delicious homemade broth.', 'اجمع قشور الخضار النظيفة واصنع منها مرقاً منزلياً غنياً.', 'Alchimiste Éco', 'soup', 80, 5, TRUE),
(4, 'panier-sauve', 'Sauvetage Anti-Gaspi', 'Food Saver Hero', 'بطل إنقاذ الأغذية', 'Réservez et récupérez au moins un panier de surplus auprès d\'un commerce partenaire NutriTunsi.', 'Rescue at least one food surplus basket from a partner.', 'أنقذ سلة أطعمة فائضة واحدة على الأقل من متجر شريك.', 'Héros Zéro Gaspillage', 'shopping-bag', 120, 3, TRUE)
ON DUPLICATE KEY UPDATE
    title_fr = VALUES(title_fr),
    title_en = VALUES(title_en),
    title_ar = VALUES(title_ar);

INSERT IGNORE INTO user_challenges (id, user_ref, participant_name, challenge_id, progress_percent, is_completed, completed_at, points_earned) VALUES
(1, 2, 'Mehdi Ben Amor', 1, 100, TRUE, '2024-11-20 18:00:00', 100),
(2, 2, 'Mehdi Ben Amor', 2, 60, FALSE, NULL, 0),
(3, 2, 'Mehdi Ben Amor', 4, 100, TRUE, '2024-11-25 19:30:00', 120);
