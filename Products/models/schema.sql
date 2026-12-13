-- ==============================================================================
-- NutriTunsi - Products Standalone Database (products_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `products_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `products_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS producers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_ref INT UNSIGNED NULL,
    owner_name VARCHAR(150) NULL,
    business_name VARCHAR(150) NOT NULL,
    region VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    bio TEXT NULL,
    phone VARCHAR(30) NULL,
    email VARCHAR(191) NULL,
    is_certified_organic BOOLEAN NOT NULL DEFAULT FALSE,
    avatar_url VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_producers_region (region),
    INDEX idx_producers_organic (is_certified_organic)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS local_products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producer_id INT UNSIGNED NOT NULL,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    category ENUM('oils', 'spices', 'cereals', 'fruits', 'honey', 'artisanal', 'other') NOT NULL DEFAULT 'other',
    price_dt DECIMAL(8, 2) NOT NULL CHECK (price_dt >= 0),
    unit VARCHAR(20) NOT NULL DEFAULT 'pièce',
    image_url VARCHAR(500) NOT NULL,
    terroir_description TEXT NOT NULL,
    benefits_fr TEXT NULL,
    in_stock BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_lp_producer FOREIGN KEY (producer_id) REFERENCES producers(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_lp_producer (producer_id),
    INDEX idx_lp_category (category),
    INDEX idx_lp_instock (in_stock)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS seasonal_products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    month_number TINYINT UNSIGNED NOT NULL CHECK (month_number BETWEEN 1 AND 12),
    category ENUM('vegetables', 'fruits', 'herbs', 'seafood') NOT NULL,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    harvest_region VARCHAR(150) NOT NULL,
    season ENUM('winter', 'spring', 'summer', 'autumn') NOT NULL,
    eco_tip TEXT NULL,
    recommended_recipe_title VARCHAR(200) NULL,
    UNIQUE KEY uk_sp_month_name (month_number, name_fr),
    INDEX idx_sp_month (month_number),
    INDEX idx_sp_category (category),
    INDEX idx_sp_season (season)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Indexes & constraints for existing databases)
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_producers_organic ON producers (is_certified_organic);
CREATE INDEX IF NOT EXISTS idx_lp_instock ON local_products (in_stock);
CREATE INDEX IF NOT EXISTS idx_sp_season ON seasonal_products (season);
ALTER TABLE seasonal_products ADD UNIQUE INDEX IF NOT EXISTS uk_sp_month_name (month_number, name_fr);

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
START TRANSACTION;

INSERT IGNORE INTO producers (id, owner_ref, owner_name, business_name, region, city, bio, phone, email, is_certified_organic, avatar_url) VALUES
(1, 3, 'Youssef Belhadj', 'Domaine Belhadj - Huile d\'Olive de Téboursouk', 'Béja', 'Téboursouk', 'Oléiculteurs passionnés produisant une huile d\'olive extra vierge AOP riche en polyphénols antioxydants.', '+216 78 460 120', 'contact@domainebelhadj.tn', TRUE, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80'),
(2, NULL, NULL, 'Coopérative Féminine de Nabeul - Harissa du Terroir', 'Nabeul', 'Nabeul', 'Groupement artisanal perpétuant le séchage au soleil et le broyage à la meule des piments baklouti.', '+216 72 285 410', 'femmes.nabeul@gmail.com', TRUE, 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=300&q=80'),
(3, NULL, NULL, 'Palmeraies Durables de Tozeur - Dattes Deglet Nour', 'Tozeur', 'Degache', 'Dattes biologiques cultivées en oasis étagée traditionnelle avec gestion raisonnée de l\'eau.', '+216 76 450 330', 'oasis.tozeur@topnet.tn', TRUE, 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80');

INSERT IGNORE INTO local_products (id, producer_id, name_fr, name_en, name_ar, category, price_dt, unit, image_url, terroir_description, benefits_fr, in_stock) VALUES
(1, 1, 'Huile d\'Olive Extra Vierge AOP Téboursouk', 'Extra Virgin Olive Oil PDO Teboursouk', 'زيت زيتون بكر ممتاز محمي التسمية من تبرسق', 'oils', 24.50, 'bouteille 750ml', 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80', 'Pressée à froid à partir d\'olives Chetoui récoltées à la main dans les vergers historiques de Téboursouk.', 'Riche en polyphénols, acide oléique et vitamine E. Idéal pour la santé cardiovasculaire.', TRUE),
(2, 2, 'Harissa Pur Terroir séchée au soleil de Nabeul', 'Artisanal Sun-Dried Nabeul Harissa', 'هريسة تقليدية مجففة تحت شمس نابل', 'spices', 6.80, 'pot 350g', 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=600&q=80', 'Préparée avec des piments rouges de plein champ séchés au soleil et relevée à l\'ail rose et graines de coriandre.', 'Source de capsaïcine thermogénique et antioxydants naturels.', TRUE),
(3, 3, 'Dattes Deglet Nour Bio sur branche de Tozeur', 'Organic Deglet Nour Dates on Branch Tozeur', 'دقلة نور بيولوجية على عرجونها توزر', 'fruits', 11.50, 'boîte 1kg', 'https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?auto=format&fit=crop&w=600&q=80', 'Récoltées dans les oasis séculaires du Jérid, naturellement translucides et moelleuses sans conservateurs.', 'Recharge énergétique naturelle pour sportifs riche en potassium et magnésium.', TRUE),
(4, 1, 'Orge Perlé Concassé de Béja (Dchicha)', 'Crushed Pearl Barley from Beja', 'دشيشة شعير بلدي باجة', 'cereals', 4.20, 'paquet 1kg', 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80', 'Céréale ancestrale du Nord-Ouest tunisien, idéale en soupe ou substitut léger à la semoule.', 'Indice glycémique bas, riche en bêta-glucanes bienfaisants pour le cholestérol.', TRUE),
(5, 2, 'Eau Florale de Fleur d\'Oranger (Zahr)', 'Pure Bitter Orange Blossom Water', 'ماء زهر أصيل مقطر نابل', 'artisanal', 8.50, 'flacon 250ml', 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=600&q=80', 'Distillation traditionnelle à la vapeur d\'eau de bigaradiers du Cap Bon.', 'Apaisant digestif et aromate raffiné pour tisanes et desserts équilibrés.', TRUE),
(6, 1, 'Miel Sauvage de Romarin & Thym de Siliana', 'Wild Rosemary & Thyme Mountain Honey', 'عسل جبلي بري بإكليل الجبل والزعتر من سليانة', 'honey', 32.00, 'pot 500g', 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&w=600&q=80', 'Butiné par les abeilles indigènes dans le maquis préservé de la dorsale tunisienne.', 'Puissant antiseptique naturel et tonifiant immunitaire.', TRUE);

INSERT INTO seasonal_products (month_number, category, name_fr, name_en, name_ar, harvest_region, season, eco_tip, recommended_recipe_title) VALUES
(1, 'vegetables', 'Artichaut violet (Garnina)', 'Purple Artichoke', 'قنارية خرشوف', 'Ariana & Tebourba', 'winter', 'Consommez les feuilles en infusion dépurative du foie.', 'Couscous complet au poisson'),
(1, 'fruits', 'Oranges Maltaises AOP', 'Maltese Blood Oranges', 'برتقال مالطي نابل', 'Cap Bon', 'winter', 'Utilisez les zestes séchés pour parfumer vos tisanes.', NULL),
(1, 'seafood', 'Poulpe de roche de Kerkennah', 'Rock Octopus', 'قرنيط قرقنة', 'Îles Kerkennah', 'winter', 'Pêche durable au gargoulette respectueuse des fonds marins.', NULL),
(6, 'fruits', 'Pastèque de Sidi Bouzid', 'Sidi Bouzid Watermelon', 'دلاّع سيدي بوزيد', 'Sidi Bouzid', 'summer', 'Conservez l\'écorce blanche pour en faire une confiture anti-gaspi.', 'Salade Tunisienne croquante'),
(10, 'fruits', 'Grenade de Gabès AOP', 'Gabes Pomegranate', 'رمان قابس', 'Gabès', 'autumn', 'Les graines apportent du croquant dans vos salades de saison.', 'Salade Tunisienne croquante')
ON DUPLICATE KEY UPDATE
    name_en = VALUES(name_en),
    name_ar = VALUES(name_ar),
    harvest_region = VALUES(harvest_region),
    season = VALUES(season),
    eco_tip = VALUES(eco_tip),
    recommended_recipe_title = VALUES(recommended_recipe_title);

COMMIT;
