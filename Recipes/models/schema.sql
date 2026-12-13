-- ==============================================================================
-- NutriTunsi - Recipes Standalone Database (recipes_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `recipes_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `recipes_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE on module tables)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS recipe_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name_fr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'utensils',
    description_fr TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ingredients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    category ENUM('cereals', 'legumes', 'fats', 'spices', 'vegetables', 'fruits', 'seafood', 'meat', 'dairy', 'eggs', 'nuts_seeds', 'herbs', 'other') NOT NULL DEFAULT 'other',
    calories_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    protein_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    carbs_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    fat_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    fiber_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    sodium_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    default_unit VARCHAR(20) NOT NULL DEFAULT 'g',
    price_per_unit DECIMAL(8, 4) NOT NULL DEFAULT 0.0000,
    grams_per_piece DECIMAL(6, 2) NULL DEFAULT 60.00,
    carbon_kg_co2_per_kg DECIMAL(6, 3) NOT NULL DEFAULT 0.500,
    is_local_tunisian BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ingredients_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS allergens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name_fr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'alert-circle',
    severity ENUM('mild', 'moderate', 'severe') NOT NULL DEFAULT 'moderate'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ingredient_allergens (
    ingredient_id INT UNSIGNED NOT NULL,
    allergen_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (ingredient_id, allergen_id),
    CONSTRAINT fk_ia_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ia_allergen FOREIGN KEY (allergen_id) REFERENCES allergens(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_ia_allergen (allergen_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS recipes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    author_name VARCHAR(150) NOT NULL DEFAULT 'Chef NutriTunsi',
    slug VARCHAR(191) NOT NULL UNIQUE,
    title_fr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    title_ar VARCHAR(255) NOT NULL,
    description_fr TEXT NOT NULL,
    description_en TEXT NOT NULL,
    description_ar TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'medium',
    prep_time_min INT UNSIGNED NOT NULL DEFAULT 15,
    cook_time_min INT UNSIGNED NOT NULL DEFAULT 20,
    default_servings INT UNSIGNED NOT NULL DEFAULT 4,
    rating DECIMAL(3, 2) NOT NULL DEFAULT 5.00,
    reviews_count INT UNSIGNED NOT NULL DEFAULT 0,
    is_featured BOOLEAN NOT NULL DEFAULT FALSE,
    instructions_json LONGTEXT NOT NULL,
    tags_json TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_recipes_category FOREIGN KEY (category_id) REFERENCES recipe_categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_recipes_category (category_id),
    INDEX idx_recipes_author (author_id),
    INDEX idx_recipes_featured_rating (is_featured, rating),
    INDEX idx_recipes_difficulty (difficulty)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS recipe_ingredients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT UNSIGNED NOT NULL,
    ingredient_id INT UNSIGNED NOT NULL,
    amount DECIMAL(8, 2) NOT NULL,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    amount_in_grams DECIMAL(8, 2) NOT NULL,
    notes_fr VARCHAR(255) NULL,
    notes_en VARCHAR(255) NULL,
    notes_ar VARCHAR(255) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_ri_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ri_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE KEY uk_recipe_ingredient (recipe_id, ingredient_id),
    INDEX idx_ri_ingredient (ingredient_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    recipe_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fav_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_favorite (user_id, recipe_id),
    INDEX idx_fav_recipe (recipe_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    reviewer_name VARCHAR(150) NOT NULL DEFAULT 'Membre NutriTunsi',
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    is_approved BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rev_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_recipe_review (user_id, recipe_id),
    INDEX idx_rev_recipe_approved_created (recipe_id, is_approved, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Optimize indexes on existing databases; zero DROP TABLE)
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_recipes_author ON recipes (author_id);
CREATE INDEX IF NOT EXISTS idx_recipes_featured_rating ON recipes (is_featured, rating);
CREATE INDEX IF NOT EXISTS idx_rev_recipe_approved_created ON reviews (recipe_id, is_approved, created_at);

DROP INDEX IF EXISTS idx_ingredients_code ON ingredients;
DROP INDEX IF EXISTS idx_ia_ingredient ON ingredient_allergens;
DROP INDEX IF EXISTS idx_ri_recipe ON recipe_ingredients;
DROP INDEX IF EXISTS idx_fav_user ON favorites;
DROP INDEX IF EXISTS idx_recipes_featured ON recipes;
DROP INDEX IF EXISTS idx_recipes_rating ON recipes;
DROP INDEX IF EXISTS idx_rev_recipe ON reviews;

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
INSERT INTO recipe_categories (id, slug, name_fr, name_en, name_ar, icon, description_fr) VALUES
(1, 'wellness', 'Équilibre & Santé', 'Wellness & Health', 'صحة وتوازن', 'heart-pulse', 'Recettes équilibrées riches en micronutriments et antioxydants du terroir'),
(2, 'sport', 'Nutrition Sportive', 'Sports Nutrition', 'تغذية رياضية', 'dumbbell', 'Plats riches en protéines et glucides complexes pour sportifs'),
(3, 'waste-reduction', 'Zéro Déchet', 'Zero Waste', 'مقاومة الهدر', 'recycle', 'Recettes créatives pour transformer les restes et invendus'),
(4, 'express', 'Rapide & Facile', 'Quick & Easy', 'سريع وسهل', 'clock', 'Préparations savoureuses en moins de 25 minutes'),
(5, 'traditional', 'Tradition Tunisienne', 'Tunisian Tradition', 'أطباق تقليدية', 'chef-hat', 'Les grands classiques du patrimoine culinaire tunisien réinventés')
ON DUPLICATE KEY UPDATE
    slug = VALUES(slug),
    name_fr = VALUES(name_fr),
    name_en = VALUES(name_en),
    name_ar = VALUES(name_ar),
    icon = VALUES(icon),
    description_fr = VALUES(description_fr);

INSERT INTO ingredients (id, code, name_fr, name_en, name_ar, category, calories_100g, protein_100g, carbs_100g, fat_100g, fiber_100g, sodium_100g, default_unit, price_per_unit, grams_per_piece, carbon_kg_co2_per_kg, is_local_tunisian) VALUES
(1, 'ing-1', 'Semoule de blé dur complète', 'Whole Wheat Semolina', 'سميد القمح الصلب الكامل', 'cereals', 345.00, 12.50, 68.00, 1.50, 7.20, 0.005, 'g', 0.0032, 60.00, 0.400, TRUE),
(2, 'ing-2', 'Pois chiches cuits', 'Cooked Chickpeas', 'حمص مطبوخ', 'legumes', 164.00, 8.90, 27.40, 2.60, 7.60, 0.024, 'g', 0.0045, 60.00, 0.350, TRUE),
(3, 'ing-3', 'Huile d\'olive vierge extra tunisienne', 'Tunisian Extra Virgin Olive Oil', 'زيت زيتون بكر ممتاز تونسي', 'fats', 884.00, 0.00, 0.00, 100.00, 0.00, 0.000, 'ml', 0.0220, 60.00, 0.850, TRUE),
(4, 'ing-4', 'Harissa artisanale de Nabeul', 'Traditional Nabeul Harissa', 'هريسة عربي أصيلة نابل', 'spices', 78.00, 3.20, 11.50, 2.10, 4.10, 0.850, 'g', 0.0120, 60.00, 0.450, TRUE),
(5, 'ing-5', 'Tomates fraîches locales', 'Fresh Local Tomatoes', 'طماطم طازجة محلية', 'vegetables', 18.00, 0.90, 3.90, 0.20, 1.20, 0.005, 'g', 0.0020, 120.00, 0.250, TRUE),
(6, 'ing-6', 'Piments verts tunisiens', 'Tunisian Green Peppers', 'فلفل أخضر تونسي', 'vegetables', 20.00, 1.00, 4.60, 0.20, 1.70, 0.003, 'g', 0.0035, 45.00, 0.300, TRUE),
(7, 'ing-7', 'Œuf fermier frais', 'Fresh Free-Range Egg', 'بيض مزارع طازج', 'eggs', 143.00, 12.60, 0.70, 9.50, 0.00, 0.142, 'piece', 0.4000, 60.00, 1.200, TRUE),
(8, 'ing-8', 'Daurade royale ou mérou frais', 'Fresh Sea Bream or Grouper', 'وراطة ملكية أو مناني طازج', 'seafood', 105.00, 19.80, 0.00, 2.80, 0.00, 0.065, 'g', 0.0280, 300.00, 1.900, TRUE),
(9, 'ing-9', 'Pain rassis traditionnel', 'Stale Traditional Bread', 'خبز بايت تقليدي', 'cereals', 265.00, 9.00, 49.00, 3.20, 2.70, 0.490, 'g', 0.0010, 250.00, 0.100, TRUE),
(10, 'ing-10', 'Oignon blanc de terroir', 'Local White Onion', 'بصل أبيض محلي', 'vegetables', 40.00, 1.10, 9.30, 0.10, 1.70, 0.004, 'g', 0.0018, 100.00, 0.200, TRUE),
(11, 'ing-11', 'Ail rouge tunisien', 'Tunisian Red Garlic', 'ثوم أحمر تونسي', 'vegetables', 149.00, 6.40, 33.10, 0.50, 2.10, 0.017, 'g', 0.0080, 10.00, 0.150, TRUE),
(12, 'ing-12', 'Mélange Tabil & Carvi', 'Tabil & Caraway Spice Blend', 'خلطة تابل وكروية', 'spices', 333.00, 12.00, 48.00, 14.00, 21.00, 0.035, 'g', 0.0250, 5.00, 0.400, TRUE),
(13, 'ing-13', 'Cumin moulu', 'Ground Cumin', 'كمون مرحي', 'spices', 375.00, 17.80, 44.20, 22.30, 10.50, 0.168, 'g', 0.0200, 5.00, 0.400, TRUE),
(14, 'ing-14', 'Thon entier à l\'huile d\'olive', 'Tuna Chunks in Olive Oil', 'تونة بالزيت زيتون', 'seafood', 186.00, 26.50, 0.00, 8.50, 0.00, 0.350, 'g', 0.0320, 160.00, 2.100, TRUE),
(15, 'ing-15', 'Courgettes fraîches', 'Fresh Zucchini', 'قرع أخضر (كوسا)', 'vegetables', 17.00, 1.20, 3.10, 0.30, 1.00, 0.008, 'g', 0.0022, 150.00, 0.200, TRUE),
(16, 'ing-16', 'Blettes fraîches (Silq)', 'Fresh Swiss Chard', 'سلق طازج', 'vegetables', 19.00, 1.80, 3.70, 0.20, 1.60, 0.213, 'g', 0.0025, 200.00, 0.180, TRUE),
(17, 'ing-17', 'Poulet fermier désossé', 'Deboned Free-Range Chicken', 'دجاج مزارع فيليه', 'meat', 165.00, 31.00, 0.00, 3.60, 0.00, 0.074, 'g', 0.0160, 150.00, 2.400, TRUE),
(18, 'ing-18', 'Persil plat frais', 'Fresh Flat-Leaf Parsley', 'معدنوس طازج', 'herbs', 36.00, 3.00, 6.30, 0.80, 3.30, 0.056, 'g', 0.0040, 50.00, 0.150, TRUE),
(19, 'ing-19', 'Fromage blanc artisanal type Sicilien', 'Artisanal Fresh White Cheese', 'جبن أبيض بلدي تقليدي', 'dairy', 98.00, 11.50, 3.20, 4.30, 0.00, 0.420, 'g', 0.0180, 100.00, 1.600, TRUE),
(20, 'ing-20', 'Menthe séchée froissée', 'Crushed Dried Mint', 'نعناع شايح مهروش', 'herbs', 285.00, 19.90, 52.00, 6.00, 29.80, 0.344, 'g', 0.0300, 10.00, 0.300, TRUE)
ON DUPLICATE KEY UPDATE
    name_fr = VALUES(name_fr),
    name_en = VALUES(name_en),
    name_ar = VALUES(name_ar),
    category = VALUES(category),
    calories_100g = VALUES(calories_100g),
    protein_100g = VALUES(protein_100g),
    carbs_100g = VALUES(carbs_100g),
    fat_100g = VALUES(fat_100g),
    fiber_100g = VALUES(fiber_100g),
    sodium_100g = VALUES(sodium_100g),
    default_unit = VALUES(default_unit),
    price_per_unit = VALUES(price_per_unit),
    grams_per_piece = VALUES(grams_per_piece),
    carbon_kg_co2_per_kg = VALUES(carbon_kg_co2_per_kg),
    is_local_tunisian = VALUES(is_local_tunisian);

INSERT INTO allergens (id, code, name_fr, name_en, name_ar, icon, severity) VALUES
(1, 'gluten', 'Gluten (Blé / Semoule / Orge)', 'Gluten (Wheat / Barley)', 'غلوتين (قمح / سميد / شعير)', 'wheat', 'severe'),
(2, 'seafood', 'Poisson & Fruits de mer', 'Fish & Seafood', 'سمك وفواكه البحر', 'fish', 'severe'),
(3, 'eggs', 'Œufs', 'Eggs', 'بيض', 'egg', 'moderate'),
(4, 'dairy', 'Lactose & Produits laitiers', 'Dairy & Lactose', 'مشتقات الحليب واللاكتوز', 'milk', 'moderate'),
(5, 'nuts', 'Fruits à coque & Amandes', 'Nuts & Almonds', 'مكسرات ولوز', 'nut', 'severe'),
(6, 'sesame', 'Graines de sésame (Jeljlane)', 'Sesame Seeds', 'جلجلان (سمسم)', 'circle-dot', 'moderate')
ON DUPLICATE KEY UPDATE
    name_fr = VALUES(name_fr),
    name_en = VALUES(name_en),
    name_ar = VALUES(name_ar),
    icon = VALUES(icon),
    severity = VALUES(severity);

INSERT IGNORE INTO ingredient_allergens (ingredient_id, allergen_id) VALUES
(1, 1), (8, 2), (14, 2), (7, 3), (9, 1), (19, 4);

INSERT IGNORE INTO recipes (id, category_id, author_id, author_name, slug, title_fr, title_en, title_ar, description_fr, description_en, description_ar, image_url, difficulty, prep_time_min, cook_time_min, default_servings, rating, reviews_count, is_featured, instructions_json, tags_json) VALUES
(1, 1, 1, 'Dr. Amira Trabelsi', 'couscous-poisson-legumes',
 'Couscous complet au poisson et légumes de saison',
 'Whole Grain Fish Couscous with Seasonal Vegetables',
 'كسكسي كامل بالسمك وخضار الموسم',
 'Une version saine et équilibrée du plat national tunisien. Riche en oméga-3, en fibres grâce à la semoule complète, et parfumé au tabil traditionnel.',
 'A healthy, balanced take on the national Tunisian dish. Rich in omega-3 and fiber with whole wheat semolina and aromatic spices.',
 'نسخة صحية ومتوازنة من الطبق الوطني التونسي. غني بأوميغا 3 والألياف مع سميد القمح الكامل والتوابل التقليدية.',
 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=1000&q=80',
 'medium', 25, 35, 4, 4.90, 28, TRUE,
 '[{"fr":"Faire revenir dans le bas du couscoussier l\'oignon émincé, l\'ail et les épices dans l\'huile d\'olive à feu doux pendant 3 minutes.","en":"Sauté sliced onion, garlic and spices in olive oil for 3 minutes.","ar":"في قاع الكسكاس، نقلي البصل والثوم والتوابل في زيت الزيتون لمدة 3 دقائق."},{"fr":"Ajouter la pulpe de tomates fraîches, l\'harissa et 750ml d\'eau tiède. Porter à ébullition, puis ajouter courgettes et poivrons.","en":"Add fresh tomatoes, harissa and 750ml water. Bring to boil, add zucchini and peppers.","ar":"نضيف الطماطم والهريسة و750 مل ماء. نتركها تغلي ثم نضيف الكوسا والفلفل."},{"fr":"Mouiller la semoule complète avec un peu d\'eau salée et 1 c.à.s d\'huile d\'olive. Cuire à la vapeur 15 minutes.","en":"Moisten whole semolina with salted water and olive oil. Steam for 15 minutes.","ar":"نبلل السميد الكامل بماء مملح وزيت زيتون ونبخر لمدة 15 دقيقة."},{"fr":"Déposer délicatement les morceaux de poisson dans le bouillon et cuire 10 à 12 minutes.","en":"Gently add fish fillets to broth and cook for 10-12 minutes.","ar":"نضع قطع السمك في المرق ونطهو لمدة 10-12 دقيقة."}]',
 '["Oméga-3", "Riche en fibres", "Terroir", "Cardio-protecteur"]'
),
(2, 2, 1, 'Dr. Amira Trabelsi', 'ojja-tunisienne-oeufs',
 'Ojja traditionnelle aux œufs pochés et tomates fraîches',
 'Traditional Tunisian Shakshuka / Ojja with Poached Eggs',
 'عجة تونسية تقليدية بالبيض والطماطم الطازجة',
 'Le classique réconfortant du terroir tunisien. Riche en lycopène et en protéines d\'œufs fermiers pour une récupération musculaire idéale.',
 'The quintessential comforting Tunisian skillet dish. Rich in lycopene and free-range egg protein for optimal recovery.',
 'الطبق التونسي السريع والمغذي، غني بالبروتينات ومضادات الأكسدة ومثالي للرياضيين.',
 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=1000&q=80',
 'easy', 10, 15, 2, 4.85, 42, TRUE,
 '[{"fr":"Chauffer l\'huile d\'olive dans une poêle en fonte, ajouter l\'ail écrasé, le carvi et l\'harissa artisanale.","en":"Heat olive oil in a skillet, add crushed garlic, caraway and harissa.","ar":"نسخن زيت الزيتون في المقلاة، ونضيف الثوم والكروية والهريسة العربي."},{"fr":"Ajouter les tomates fraîches concassées et les piments verts émincés. Laisser mijoter 8 minutes.","en":"Add crushed tomatoes and sliced green peppers. Simmer 8 minutes.","ar":"نضيف الطماطم المفرومة والفلفل الأخضر ونتركها تتسبك لمدة 8 دقائق."},{"fr":"Casser les œufs un à un sur la sauce mijotée. Couvrir 3 à 4 minutes jusqu\'à ce que le blanc soit pris.","en":"Crack eggs directly into the simmering sauce. Cover 3-4 minutes until whites are set.","ar":"نكسر البيض فوق الصلصة ونغطي المقلاة 3 إلى 4 دقائق."}]',
 '["Riche en protéines", "Rapide", "Post-Workout", "Végétarien"]'
),
(3, 3, 2, 'Mehdi Ben Amor', 'lablabi-tunisien-traditionnel',
 'Lablabi authentique anti-gaspillage au cumin et pois chiches',
 'Authentic Zero-Waste Tunisian Lablabi Chickpea Soup',
 'لبلابي تونسي أصيل بالكمون ومقاوم للهدر',
 'Le roi de la cuisine anti-gaspillage tunisienne ! Transforme le pain rassis en un chef-d\'œuvre nutritionnel chaud, riche en fibres et minéraux.',
 'The ultimate Tunisian zero-waste champion! Turns stale bread into a hearty, high-fiber, mineral-rich comforting feast.',
 'سيد الأطباق التونسية في تدوير الخبز البائت، غني بالألياف والبروتين النباتي والطاقة.',
 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1000&q=80',
 'easy', 10, 20, 2, 4.95, 65, TRUE,
 '[{"fr":"Émietter le pain rassis en morceaux de taille moyenne au fond de deux bols en terre cuite.","en":"Tear stale bread into bite-sized pieces into bowls.","ar":"نفرك الخبز البائت قطعا متوسطة في قاع صحفيين فخار."},{"fr":"Faire bouillir les pois chiches dans leur bouillon avec de l\'ail et une pincée de sel pendant 15 minutes.","en":"Simmer chickpeas with garlic and broth for 15 minutes.","ar":"نغلي الحمص في مرقه مع الثوم ورشة ملح لمدة 15 دقيقة."},{"fr":"Arroser généreusement le pain sec avec le bouillon bouillant et les pois chiches.","en":"Ladle the hot broth and chickpeas generously over the dry bread.","ar":"نسكب مرق الحمص المغلي بسخاء فوق الخبز الجاف."},{"fr":"Ajouter le cumin, l\'harissa, le thon, l\'huile d\'olive et casser un œuf poché tiède sur le dessus.","en":"Top with cumin, harissa, tuna, olive oil, and a soft-poached egg.","ar":"نفوح بالكمون والهريسة والتونة وزيت الزيتون ونضيف بيضة مروبة."}]',
 '["Anti-Gaspi", "Économique", "Fibres & Énergie", "Terroir"]'
),
(4, 1, 1, 'Dr. Amira Trabelsi', 'salade-tunisienne-croquante',
 'Salade Tunisienne croquante & menthe séchée',
 'Crunchy Tunisian Diced Salad with Dried Mint',
 'سلاطة تونسية مقرمشة بالنعناع الشايح',
 'La fraîcheur absolue des potagers tunisiens. Coupée en très petits dés, assaisonnée d\'huile d\'olive vierge extra et de menthe sauvage.',
 'Classic diced garden salad bursting with freshness, dressed with extra virgin olive oil and wild dried mint.',
 'أيقونة الانتعاش التونسي، خضار طازجة مقطعة ناعمة مع زيت الزيتون والنعناع.',
 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1000&q=80',
 'easy', 15, 0, 4, 4.70, 19, FALSE,
 '[{"fr":"Laver et couper en tout petits dés réguliers les concombres, tomates, oignon et piments.","en":"Finely dice cucumbers, tomatoes, onion and green pepper.","ar":"نغسل ونقطع الخيار والطماطم والبصل والفلفل إلى مكعبات صغيرة جدا."},{"fr":"Mélanger dans un saladier avec le jus de citron frais et l\'huile d\'olive extra vierge.","en":"Toss in a bowl with lemon juice and extra virgin olive oil.","ar":"نخلط في إناء مع عصير الليمون وزيت الزيتون البكر الممتاز."},{"fr":"Parsemer de menthe séchée froissée entre les paumes et garnir de thon et d\'œufs durs.","en":"Rub dried mint between palms over the salad, garnish with tuna and hard-boiled eggs.","ar":"نفرك النعناع الشايح بين الكفين ونزين بالتونة والبيض المسلوق."}]',
 '["Hydratant", "Faible calorie", "Vitamines", "Fraîcheur"]'
),
(5, 1, 2, 'Mehdi Ben Amor', 'chakchouka-verte-blettes-courgettes',
 'Chakchouka verte bienfaisante aux blettes et courgettes',
 'Nutritious Green Shakshuka with Swiss Chard & Zucchini',
 'شكشوكة خضراء مغذية بالسلق والقرع الأخضر',
 'Concentré de verdure méditerranéenne riche en fer, magnésium et fibres douces. Légère, digestive et rapide.',
 'A verdant Mediterranean delight loaded with plant iron, magnesium, and gentle dietary fiber.',
 'وجبة خفيفة غنية بالحديد والمغنيسيوم، تجمع بين السلق والقرع وزيت الزيتون.',
 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1000&q=80',
 'easy', 15, 20, 3, 4.80, 22, FALSE,
 '[{"fr":"Faire suer les blettes émincées dans 2 c.à.s d\'huile d\'olive avec l\'oignon et l\'ail pendant 5 minutes.","en":"Sauté sliced Swiss chard in olive oil with onion and garlic for 5 minutes.","ar":"نقلي السلق المفروم في زيت الزيتون مع البصل والثوم لمدة 5 دقائق."},{"fr":"Ajouter les courgettes en dés, un demi-verre d\'eau tiède, saler et parfumer au carvi.","en":"Add diced zucchini, half a glass of warm water, salt and caraway.","ar":"نضيف الكوسا ونصف كأس ماء دافئ، ونتبل بالملح والكروية."},{"fr":"Laisser réduire à couvert 10 minutes, puis ménager des creux pour pocher les œufs.","en":"Cover and simmer 10 minutes, then create wells to poach the eggs.","ar":"نتركها تنضج 10 دقائق ثم نكسر البيض ونغطيه حتى يتماسك."}]',
 '["Détox & Fer", "Riche en fibres", "Végétarien", "Légèreté"]'
),
(6, 2, 1, 'Dr. Amira Trabelsi', 'tajine-tunisien-poulet-fermier',
 'Tajine Tunisien léger au poulet fermier & persil frais',
 'Light Tunisian Chicken & Herb Frittata',
 'طاجين تونسي خفيف بدجاج المزارع والمعدنوس',
 'Une version allégée du tajine traditionnel cuite au four. Moins de fromage affiné, plus de persil frais riche en vitamine C et fer.',
 'A wholesome baked frittata with free-range chicken breast and vitamin C rich fresh parsley.',
 'طاجين مخبوز خفيف وصحي، غني بالمعدنوس والبروتين الصافي وقليل الدسم.',
 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1000&q=80',
 'medium', 20, 30, 6, 4.90, 34, TRUE,
 '[{"fr":"Faire revenir les dés de poulet avec l\'oignon, le curcuma, le tabil et une c.à.s d\'huile d\'olive jusqu\'à cuisson complète.","en":"Sauté chicken cubes with onion, turmeric, spices and olive oil until cooked.","ar":"نقلي مكعبات الدجاج مع البصل والكركم والتابل وزيت الزيتون حتى تنضج."},{"fr":"Hacher finement le persil frais et mélanger dans un saladier avec le poulet tiédi.","en":"Finely chop fresh parsley and combine with the cooled chicken.","ar":"نفرم المعدنوس ناعما ونخلطه مع الدجاج بعد أن يبرد."},{"fr":"Battre les œufs avec le fromage blanc artisanal, incorporer au mélange et verser dans un plat huilé.","en":"Whisk eggs with fresh artisanal cheese, fold into mixture and pour into greased dish.","ar":"نخفق البيض مع الجبن ونخلط الكل ونسكب في طبق فرن."},{"fr":"Cuire au four préchauffé à 180°C pendant 25 à 30 minutes jusqu\'à belle coloration dorée.","en":"Bake at 180°C (350°F) for 25-30 minutes until golden brown.","ar":"نخبز في فرن مسخن على 180 درجة لمدة 25-30 دقيقة حتى يكتسب لونا ذهبيا."}]',
 '["Haute teneur en protéines", "Vitamine C & Fer", "Meal Prep", "Four"]'
);

INSERT IGNORE INTO recipe_ingredients (recipe_id, ingredient_id, amount, unit, amount_in_grams, notes_fr, notes_en, notes_ar, sort_order) VALUES
(1, 1, 300.00, 'g', 300.00, 'Semoule complète roulée à la main', 'Hand-rolled semolina', 'مفتول باليد', 1),
(1, 8, 500.00, 'g', 500.00, 'Daurade royale ou mérou frais', 'Fresh sea bream', 'وراطة ملكية طازجة', 2),
(1, 3, 40.00, 'ml', 40.00, 'Huile d\'olive extra vierge', 'Extra virgin olive oil', 'زيت زيتون بكر ممتاز', 3),
(1, 5, 300.00, 'g', 300.00, 'Pelées et concassées', 'Peeled & crushed', 'مقشرة ومفرومة', 4),
(1, 6, 150.00, 'g', 150.00, 'Piments fendus', 'Slit green peppers', 'فلفل أخضر مشقوق', 5),
(1, 15, 200.00, 'g', 200.00, 'En gros tronçons', 'Thick chunks', 'مقطعة قطع كبيرة', 6),
(1, 10, 120.00, 'g', 120.00, 'Émincé', 'Finely sliced', 'مفروم', 7),
(1, 11, 15.00, 'g', 15.00, 'Gousses écrasées', 'Crushed cloves', 'فصوص مهروسة', 8),
(1, 12, 12.00, 'g', 12.00, 'Tabil et carvi', 'Tabil & caraway', 'تابل وكروية', 9),
(1, 4, 20.00, 'g', 20.00, 'Selon le goût', 'To taste', 'حسب الذوق', 10),
(2, 7, 4.00, 'piece', 240.00, 'Œufs fermiers extra-frais', 'Fresh eggs', 'بيض مزارع طازج', 1),
(2, 5, 400.00, 'g', 400.00, 'Tomates bien mûres', 'Ripe tomatoes', 'طماطم ناضجة', 2),
(2, 6, 120.00, 'g', 120.00, 'Piments doux ou piquants', 'Peppers', 'فلفل مقطع', 3),
(2, 3, 30.00, 'ml', 30.00, 'Huile d\'olive vierge', 'Olive oil', 'زيت زيتون', 4),
(2, 11, 20.00, 'g', 20.00, 'Ail pilé', 'Minced garlic', 'ثوم مهروس', 5),
(2, 4, 25.00, 'g', 25.00, 'Harissa traditionnelle', 'Traditional harissa', 'هريسة عربي', 6),
(2, 12, 8.00, 'g', 8.00, 'Carvi et coriandre', 'Caraway & coriander', 'كروية وتابل', 7),
(3, 2, 400.00, 'g', 400.00, 'Pois chiches trempés et cuits', 'Cooked chickpeas', 'حمص مسلوق', 1),
(3, 9, 200.00, 'g', 200.00, 'Pain rassis de la veille', 'Stale bread pieces', 'خبز بايت', 2),
(3, 3, 30.00, 'ml', 30.00, 'Huile d\'olive crue', 'Raw olive oil', 'زيت زيتون نيء', 3),
(3, 11, 20.00, 'g', 20.00, 'Ail frais écrasé', 'Crushed garlic', 'ثوم طازج', 4),
(3, 13, 15.00, 'g', 15.00, 'Cumin moulu', 'Ground cumin', 'كمون مرحي', 5),
(3, 4, 30.00, 'g', 30.00, 'Harissa délayée', 'Harissa sauce', 'هريسة عربي', 6),
(3, 14, 80.00, 'g', 80.00, 'Thon à l\'huile', 'Canned tuna', 'تونة', 7),
(3, 7, 2.00, 'piece', 120.00, 'Œufs pochés tièdes', 'Poached eggs', 'بيض مروب', 8),
(4, 5, 250.00, 'g', 250.00, 'Tomates fermes', 'Firm tomatoes', 'طماطم متماسكة', 1),
(4, 6, 120.00, 'g', 120.00, 'Piments doux', 'Mild peppers', 'فلفل حلو', 2),
(4, 10, 80.00, 'g', 80.00, 'Oignon émincé', 'Diced onion', 'بصل', 3),
(4, 3, 25.00, 'ml', 25.00, 'Huile d\'olive extra vierge', 'Olive oil', 'زيت زيتون', 4),
(4, 20, 5.00, 'g', 5.00, 'Menthe séchée froissée', 'Crushed dried mint', 'نعناع شايح', 5),
(4, 14, 80.00, 'g', 80.00, 'Thon de Mahdia', 'Local tuna', 'تونة', 6),
(4, 7, 2.00, 'piece', 120.00, 'Œufs durs en quartiers', 'Hard boiled eggs', 'بيض مسلوق', 7),
(5, 16, 300.00, 'g', 300.00, 'Blettes fraîches lavées', 'Swiss chard leaves', 'سلق طازج مغسول', 1),
(5, 15, 250.00, 'g', 250.00, 'Courgettes en dés', 'Diced zucchini', 'قرع أخضر', 2),
(5, 7, 3.00, 'piece', 180.00, 'Œufs fermiers', 'Fresh eggs', 'بيض مزارع', 3),
(5, 10, 90.00, 'g', 90.00, 'Oignon blanc', 'White onion', 'بصل أبيض', 4),
(5, 3, 25.00, 'ml', 25.00, 'Huile d\'olive', 'Olive oil', 'زيت زيتون', 5),
(5, 11, 10.00, 'g', 10.00, 'Ail écrasé', 'Crushed garlic', 'ثوم مهروس', 6),
(6, 17, 350.00, 'g', 350.00, 'Poulet fermier en dés', 'Chicken breast cubes', 'صدر دجاج مقطع', 1),
(6, 7, 6.00, 'piece', 360.00, 'Œufs frais entiers', 'Whole eggs', 'بيض طازج', 2),
(6, 18, 100.00, 'g', 100.00, 'Persil plat émincé', 'Flat parsley', 'معدنوس مفروم', 3),
(6, 19, 100.00, 'g', 100.00, 'Fromage blanc artisanal', 'Fresh artisanal cheese', 'جبن بلدي', 4),
(6, 10, 80.00, 'g', 80.00, 'Oignon doré', 'Diced onion', 'بصل', 5),
(6, 3, 20.00, 'ml', 20.00, 'Huile d\'olive', 'Olive oil', 'زيت زيتون', 6);

INSERT IGNORE INTO favorites (id, user_id, recipe_id) VALUES (1, 2, 1), (2, 2, 2);

INSERT IGNORE INTO reviews (id, recipe_id, user_id, reviewer_name, rating, comment, is_approved) VALUES
(1, 1, 2, 'Mehdi Ben Amor', 5, 'Le couscous complet au mérou est un pur délice ! Très digeste avant mes sorties longues du dimanche.', TRUE),
(2, 2, 2, 'Mehdi Ben Amor', 5, 'Excellente ojja bien pimentée, idéale après ma séance d\'entraînement pour faire le plein de protéines.', TRUE),
(3, 3, 1, 'Dr. Amira Trabelsi', 5, 'Une recette zéro gaspillage exemplaire. Le vrai goût du lablabi de Bab Souika chez soi !', TRUE);
