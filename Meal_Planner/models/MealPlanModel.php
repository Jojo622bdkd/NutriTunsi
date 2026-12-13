<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class MealPlanModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getActivePlan(int $userId = 2): array {
        $stmt = $this->db->prepare("SELECT * FROM meal_plans WHERE user_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$userId]);
        $plan = $stmt->fetch();
        if (!$plan) {
            return ['plan' => null, 'items' => []];
        }
        $itStmt = $this->db->prepare("SELECT * FROM meal_plan_items WHERE meal_plan_id = ? ORDER BY FIELD(day_of_week,'monday','tuesday','wednesday','thursday','friday','saturday','sunday'), FIELD(meal_slot,'breakfast','lunch','dinner','snack')");
        $itStmt->execute([$plan['id']]);
        return ['plan' => $plan, 'items' => $itStmt->fetchAll()];
    }

    public function getOrCreateActivePlan(int $userId = 2): array {
        $active = $this->getActivePlan($userId);
        if (!empty($active['plan'])) return $active;
        $stmt = $this->db->prepare("INSERT INTO meal_plans (user_id, title, start_date, end_date) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 DAY))");
        $stmt->execute([$userId, 'Mon planning hebdomadaire']);
        return $this->getActivePlan($userId);
    }

    public function addMealItem(int $planId, string $day, string $slot, string $title, int $calories, string $notes = ''): int {
        $validDays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        $validSlots = ['breakfast','lunch','dinner','snack'];
        if ($planId < 1 || !in_array($day, $validDays, true) || !in_array($slot, $validSlots, true) || trim($title) === '') {
            throw new \InvalidArgumentException('Invalid meal details.');
        }
        $snapshot = json_encode(['title' => $title, 'calories' => $calories], JSON_UNESCAPED_UNICODE);
        $stmt = $this->db->prepare("
            INSERT INTO meal_plan_items (meal_plan_id, day_of_week, meal_slot, recipe_ref, recipe_snapshot_json, custom_meal_title, calories, notes)
            VALUES (?, ?, ?, NULL, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                id = LAST_INSERT_ID(id),
                recipe_snapshot_json = VALUES(recipe_snapshot_json),
                custom_meal_title = VALUES(custom_meal_title),
                calories = VALUES(calories),
                notes = VALUES(notes)
        ");
        $stmt->execute([$planId, $day, $slot, $snapshot, $title, $calories, $notes]);
        return (int)$this->db->lastInsertId();
    }

    public function deleteMealItem(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM meal_plan_items WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getShoppingList(int $userId = 2): array {
        $stmt = $this->db->prepare("SELECT * FROM shopping_lists WHERE user_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$userId]);
        $list = $stmt->fetch();
        if (!$list) {
            return ['list' => null, 'items' => []];
        }
        $it = $this->db->prepare("SELECT * FROM shopping_list_items WHERE shopping_list_id = ? ORDER BY is_purchased ASC, id DESC");
        $it->execute([$list['id']]);
        return ['list' => $list, 'items' => $it->fetchAll()];
    }

    public function addShoppingItem(int $userId, string $name, float $qty = 1, string $unit = 'unit'): int {
        if (trim($name) === '' || $qty <= 0) throw new \InvalidArgumentException('Invalid shopping item.');
        $sl = $this->getShoppingList($userId);
        if (!$sl['list']) {
            $insList = $this->db->prepare("INSERT INTO shopping_lists (user_id, title) VALUES (?, 'Ma Liste de Courses')");
            $insList->execute([$userId]);
            $listId = (int)$this->db->lastInsertId();
        } else {
            $listId = (int)$sl['list']['id'];
        }
        $stmt = $this->db->prepare("INSERT INTO shopping_list_items (shopping_list_id, ingredient_ref, item_name, quantity, unit, category) VALUES (?, NULL, ?, ?, ?, 'general')");
        $stmt->execute([$listId, $name, $qty, $unit]);
        return (int)$this->db->lastInsertId();
    }

    public function toggleShoppingItem(int $id): void {
        $this->db->prepare("UPDATE shopping_list_items SET is_purchased = NOT is_purchased WHERE id = ?")->execute([$id]);
    }

    public function generateFromPlan(int $userId = 2): int {
        $active = $this->getActivePlan($userId);
        $count = 0;
        foreach ($active['items'] as $item) {
            $title = $item['custom_meal_title'] ?: 'Ingrédients repas';
            $this->addShoppingItem($userId, "Ingrédients : " . $title, 1, 'lot');
            $count++;
        }
        return $count;
    }
}
