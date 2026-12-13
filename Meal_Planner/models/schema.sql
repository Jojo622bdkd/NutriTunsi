-- ==============================================================================
-- NutriTunsi - Meal_Planner Standalone Database (meal_planner_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `meal_planner_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `meal_planner_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS meal_plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL DEFAULT 'Mon Planning Hebdomadaire',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_budget_dt DECIMAL(8, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_mp_user (user_id),
    INDEX idx_mp_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS meal_plan_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    meal_plan_id INT UNSIGNED NOT NULL,
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
    meal_slot ENUM('breakfast', 'lunch', 'dinner', 'snack') NOT NULL,
    recipe_ref INT UNSIGNED NULL,
    recipe_snapshot_json TEXT NULL,
    custom_meal_title VARCHAR(150) NULL,
    calories INT UNSIGNED NOT NULL DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mpi_plan FOREIGN KEY (meal_plan_id) REFERENCES meal_plans(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_plan_day_slot (meal_plan_id, day_of_week, meal_slot)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS shopping_lists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    meal_plan_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL DEFAULT 'Ma Liste de Courses',
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sl_plan FOREIGN KEY (meal_plan_id) REFERENCES meal_plans(id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_sl_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS shopping_list_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shopping_list_id INT UNSIGNED NOT NULL,
    ingredient_ref INT UNSIGNED NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(8, 2) NOT NULL DEFAULT 1.00,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    category VARCHAR(50) NOT NULL DEFAULT 'other',
    estimated_cost_dt DECIMAL(8, 2) NOT NULL DEFAULT 0.00,
    is_purchased BOOLEAN NOT NULL DEFAULT FALSE,
    in_pantry_deducted BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sli_list FOREIGN KEY (shopping_list_id) REFERENCES shopping_lists(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_sli_list_purchased (shopping_list_id, is_purchased)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Indexes for existing databases)
-- ------------------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_sli_list_purchased ON shopping_list_items (shopping_list_id, is_purchased);

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
SET @meal_planner_user_id := 2;

INSERT INTO meal_plans (user_id, title, start_date, end_date, total_budget_dt)
SELECT @meal_planner_user_id, 'Planning Sport & Terroir de la Semaine',
       CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 DAY), 85.50
WHERE NOT EXISTS (SELECT 1 FROM meal_plans WHERE user_id = @meal_planner_user_id);

SET @meal_planner_plan_id := (
    SELECT id FROM meal_plans WHERE user_id = @meal_planner_user_id ORDER BY id DESC LIMIT 1
);

INSERT INTO meal_plan_items
(meal_plan_id, day_of_week, meal_slot, recipe_ref, recipe_snapshot_json, custom_meal_title, calories, notes)
SELECT @meal_planner_plan_id, v.day_of_week, v.meal_slot, v.recipe_ref,
       v.recipe_snapshot_json, v.custom_meal_title, v.calories, v.notes
FROM (
    SELECT 'monday' AS day_of_week, 'lunch' AS meal_slot, 2 AS recipe_ref,
           '{"title":"Ojja aux œufs fermiers","calories":410}' AS recipe_snapshot_json,
           'Ojja aux œufs fermiers' AS custom_meal_title, 410 AS calories, 'Post-footing' AS notes
    UNION ALL SELECT 'monday', 'dinner', 4,
           '{"title":"Salade tunisienne croquante","calories":320}',
           'Salade tunisienne croquante', 320, 'Léger'
    UNION ALL SELECT 'tuesday', 'lunch', 6,
           '{"title":"Tajine tunisien au poulet fermier","calories":480}',
           'Tajine tunisien au poulet fermier', 480, 'Riche en protéines'
    UNION ALL SELECT 'tuesday', 'dinner', 5,
           '{"title":"Chakchouka verte","calories":290}',
           'Chakchouka verte', 290, 'Fibres et fer'
    UNION ALL SELECT 'wednesday', 'lunch', 1,
           '{"title":"Couscous complet au poisson","calories":520}',
           'Couscous complet au poisson', 520, 'Glucides lents'
    UNION ALL SELECT 'wednesday', 'dinner', 3,
           '{"title":"Lablabi réconfortant","calories":460}',
           'Lablabi réconfortant', 460, 'Anti-gaspi'
) v
WHERE @meal_planner_plan_id IS NOT NULL
AND NOT EXISTS (
    SELECT 1 FROM meal_plan_items x
    WHERE x.meal_plan_id = @meal_planner_plan_id
      AND x.day_of_week = v.day_of_week
      AND x.meal_slot = v.meal_slot
);
