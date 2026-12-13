<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class RecipeModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function listCategories(): array {
        $rows = $this->db->query("SELECT * FROM recipe_categories ORDER BY id ASC")->fetchAll();
        foreach ($rows as &$row) $row['name'] = \App\Core\Locale::field($row, 'name');
        unset($row);
        return $rows;
    }

    public function listRecipes(string $search = '', int $categoryId = 0): array {
        $sql = "SELECT r.*, c.slug AS category_slug, c.name_fr AS category_fr, c.name_en AS category_en, c.name_ar AS category_ar
                FROM recipes r
                JOIN recipe_categories c ON r.category_id = c.id
                WHERE 1=1";
        $params = [];
        if ($categoryId > 0) {
            $sql .= " AND r.category_id = ?";
            $params[] = $categoryId;
        }
        if ($search !== '') {
            $sql .= " AND (r.title_fr LIKE ? OR r.title_en LIKE ? OR r.title_ar LIKE ? OR r.description_fr LIKE ? OR r.description_en LIKE ? OR r.description_ar LIKE ?)";
            $like = "%{$search}%";
            array_push($params, $like, $like, $like, $like, $like, $like);
        }
        $sql .= " ORDER BY r.is_featured DESC, r.rating DESC, r.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) $row = $this->localizeRecipeRow($row);
        unset($row);
        return $rows;
    }

    public function getDetail(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT r.*, c.name_fr AS category_fr, c.name_en AS category_en, c.name_ar AS category_ar
            FROM recipes r
            JOIN recipe_categories c ON r.category_id = c.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        $recipe = $stmt->fetch();
        if (!$recipe) return null;
        $recipe = $this->localizeRecipeRow($recipe);

        $ingStmt = $this->db->prepare("
            SELECT ri.*, i.name_fr, i.name_en, i.name_ar, i.calories_100g, i.protein_100g, i.carbs_100g, i.fat_100g, i.fiber_100g
            FROM recipe_ingredients ri
            JOIN ingredients i ON ri.ingredient_id = i.id
            WHERE ri.recipe_id = ?
        ");
        $ingStmt->execute([$id]);
        $recipe['ingredients'] = $ingStmt->fetchAll();
        foreach ($recipe['ingredients'] as &$ingredient) $ingredient['name'] = \App\Core\Locale::field($ingredient, 'name');
        unset($ingredient);

        $algStmt = $this->db->prepare("
            SELECT DISTINCT a.*
            FROM allergens a
            JOIN ingredient_allergens ia ON a.id = ia.allergen_id
            JOIN recipe_ingredients ri ON ia.ingredient_id = ri.ingredient_id
            WHERE ri.recipe_id = ?
        ");
        $algStmt->execute([$id]);
        $recipe['allergens'] = $algStmt->fetchAll();
        foreach ($recipe['allergens'] as &$allergen) $allergen['name'] = \App\Core\Locale::field($allergen, 'name');
        unset($allergen);

        $revStmt = $this->db->prepare("SELECT * FROM reviews WHERE recipe_id = ? AND is_approved = 1 ORDER BY created_at DESC");
        $revStmt->execute([$id]);
        $recipe['reviews'] = $revStmt->fetchAll();
        $steps = json_decode((string)$recipe['instructions_json'], true) ?: [];
        $lang = \App\Core\Locale::current();
        $recipe['instructions'] = array_map(static function ($step) use ($lang) {
            if (is_string($step)) return $step;
            return (string)($step[$lang] ?? $step['fr'] ?? $step['en'] ?? $step['ar'] ?? '');
        }, $steps);

        return $recipe;
    }

    public function listFavorites(int $userRef = 2): array {
        $stmt = $this->db->prepare("
            SELECT r.*, c.name_fr AS category_fr, c.name_en AS category_en, c.name_ar AS category_ar
            FROM favorites f
            JOIN recipes r ON f.recipe_id = r.id
            JOIN recipe_categories c ON r.category_id = c.id
            WHERE f.user_id = ?
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$userRef]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) $row = $this->localizeRecipeRow($row);
        unset($row);
        return $rows;
    }

    public function toggleFavorite(int $recipeId, int $userRef = 2): bool {
        $chk = $this->db->prepare("SELECT id FROM favorites WHERE user_id = ? AND recipe_id = ?");
        $chk->execute([$userRef, $recipeId]);
        if ($row = $chk->fetch()) {
            $del = $this->db->prepare("DELETE FROM favorites WHERE id = ?");
            $del->execute([$row['id']]);
            return false;
        }
        $ins = $this->db->prepare("INSERT INTO favorites (user_id, recipe_id) VALUES (?, ?)");
        $ins->execute([$userRef, $recipeId]);
        return true;
    }

    public function addReview(int $recipeId, string $reviewerName, int $rating, string $comment, int $userRef = 2): void {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                INSERT INTO reviews (recipe_id, user_id, reviewer_name, rating, comment, is_approved)
                VALUES (?, ?, ?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE
                    reviewer_name = VALUES(reviewer_name),
                    rating = VALUES(rating),
                    comment = VALUES(comment)
            ");
            $stmt->execute([$recipeId, $userRef, $reviewerName, max(1, min(5, $rating)), $comment]);
            $upd = $this->db->prepare("UPDATE recipes SET reviews_count = (SELECT COUNT(*) FROM reviews WHERE recipe_id = ? AND is_approved = 1), rating = (SELECT COALESCE(AVG(rating), 5) FROM reviews WHERE recipe_id = ? AND is_approved = 1) WHERE id = ?");
            $upd->execute([$recipeId, $recipeId, $recipeId]);
            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function createRecipe(array $data): int {
        $titleFallback = $data['title_fr'] ?: ($data['title_en'] ?: ($data['title_ar'] ?? ''));
        $descriptionFallback = $data['description_fr'] ?: ($data['description_en'] ?: ($data['description_ar'] ?? ''));
        $instructionFallback = $data['instructions_fr'] ?: ($data['instructions_en'] ?: ($data['instructions_ar'] ?? ''));
        $data['title_fr'] = $data['title_fr'] ?: $titleFallback;
        $data['title_en'] = $data['title_en'] ?: $titleFallback;
        $data['title_ar'] = $data['title_ar'] ?: $titleFallback;
        $data['description_fr'] = $data['description_fr'] ?: $descriptionFallback;
        $data['description_en'] = $data['description_en'] ?: $descriptionFallback;
        $data['description_ar'] = $data['description_ar'] ?: $descriptionFallback;
        $data['instructions_fr'] = $data['instructions_fr'] ?: $instructionFallback;
        $data['instructions_en'] = $data['instructions_en'] ?: $instructionFallback;
        $data['instructions_ar'] = $data['instructions_ar'] ?: $instructionFallback;
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($data['title_fr'])) . '-' . time();
        $stmt = $this->db->prepare("
            INSERT INTO recipes (category_id, author_id, author_name, slug, title_fr, title_en, title_ar, description_fr, description_en, description_ar, image_url, difficulty, prep_time_min, cook_time_min, default_servings, instructions_json, tags_json)
            VALUES (?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            (int)$data['category_id'],
            ($data['author_name'] ?? '') ?: 'Chef NutriTunsi',
            $slug,
            $data['title_fr'],
            $data['title_en'] ?: $data['title_fr'],
            $data['title_ar'] ?: $data['title_fr'],
            $data['description_fr'],
            $data['description_en'],
            $data['description_ar'],
            ($data['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=1000&q=80',
            ($data['difficulty'] ?? '') ?: 'easy',
            (int)($data['prep_time_min'] ?? 15),
            (int)($data['cook_time_min'] ?? 20),
            (int)($data['default_servings'] ?? 2),
            json_encode([[
                'fr' => ($data['instructions_fr'] ?? '') ?: ($data['instructions'] ?? 'Préparer et servir frais.'),
                'en' => $data['instructions_en'],
                'ar' => $data['instructions_ar']
            ]], JSON_UNESCAPED_UNICODE),
            json_encode(['Terroir'], JSON_UNESCAPED_UNICODE)
        ]);
        return (int)$this->db->lastInsertId();
    }

    private function localizeRecipeRow(array $row): array {
        $row['title'] = \App\Core\Locale::field($row, 'title');
        $row['description'] = \App\Core\Locale::field($row, 'description');
        $row['category'] = \App\Core\Locale::field($row, 'category');
        if (!isset($row['category']) || $row['category'] === '') {
            $categoryFields = ['fr' => $row['category_fr'] ?? '', 'en' => $row['category_en'] ?? '', 'ar' => $row['category_ar'] ?? ''];
            $row['category'] = \App\Core\Locale::field([
                'category_fr' => $categoryFields['fr'], 'category_en' => $categoryFields['en'], 'category_ar' => $categoryFields['ar']
            ], 'category');
        }
        return $row;
    }
}
