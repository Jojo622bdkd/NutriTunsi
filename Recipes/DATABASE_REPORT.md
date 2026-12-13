# Recipes Module Database Report (`recipes_db`)

## 1. Database & Connection
- **Database**: `recipes_db` (`utf8mb4` / `utf8mb4_unicode_ci`, InnoDB)
- **Config**: `Recipes/config.php`
- **Isolation**: Connects exclusively to `recipes_db`. Zero cross-database foreign keys or dependencies.

## 2. Tables Kept, Modified, or Removed
| Table | Status | Details |
| :--- | :--- | :--- |
| `recipe_categories` | Kept | Unchanged. |
| `ingredients` | Modified | Removed redundant `idx_ingredients_code` (already `UNIQUE` on `code`). |
| `allergens` | Kept | Unchanged. |
| `ingredient_allergens` | Modified | Removed redundant `idx_ia_ingredient` (covered by `PRIMARY KEY (ingredient_id, allergen_id)`). |
| `recipes` | Modified | Added `idx_recipes_author (author_id)` and `idx_recipes_featured_rating (is_featured, rating)`; removed redundant single-column `idx_recipes_featured`, `idx_recipes_rating`. |
| `recipe_ingredients` | Modified | Removed redundant `idx_ri_recipe` (covered by `uk_recipe_ingredient`). |
| `favorites` | Modified | Removed redundant `idx_fav_user` (covered by `uk_user_favorite`). |
| `reviews` | Modified | Added `idx_rev_recipe_approved_created (recipe_id, is_approved, created_at)`; removed redundant `idx_rev_recipe`. |
| `meal_plans` | **Removed** | Migrated 1 row to `meal_planner_db.meal_plans`, then removed from `recipes_db`. |
| `meal_plan_items` | **Removed** | Migrated 6 rows to `meal_planner_db.meal_plan_items`, then removed from `recipes_db`. |
| `shopping_lists` | **Removed** | Misplaced empty Meal_Planner table (0 rows), removed after migration. |
| `shopping_list_items` | **Removed** | Misplaced empty Meal_Planner table (0 rows), removed after migration. |
| `challenges` | **Removed** | Duplicate of `waste_db.challenges` (4 rows), unused by Recipes. |
| `user_challenges` | **Removed** | Duplicate of `waste_db.user_challenges` (3 rows), unused by Recipes. |
| `waste_offers` | **Removed** | Duplicate of `waste_db.waste_offers` (5 rows), unused by Recipes. |
| `waste_reservations` | **Removed** | Duplicate of `waste_db.waste_reservations` (0 rows), unused by Recipes. |

## 3. Code & SQL Safety Improvements
- `Recipes/models/schema.sql`: Clean DDL only, `CREATE TABLE IF NOT EXISTS`.
- `Recipes/models/RecipeModel.php`: Wrapped `addReview()` in a transaction; fixed undefined array key warnings on optional `author_name` and `difficulty` in `createRecipe()`.

## 4. Rollback Instructions
Restore the pre-migration database from `backups/db/recipes_db_backup.sql`:
```bash
mysql -u root recipes_db < backups/db/recipes_db_backup.sql
```

## 5. Test Results
- PHP syntax check: Passed (0 errors).
- Database connection (`SELECT DATABASE()`): `recipes_db` OK.
- `RecipeModel` CRUD + `utf8mb4` (FR/EN/AR) + localization: Passed.
- FrontOffice rendering (`fr`, `en`, `ar`): Passed.
