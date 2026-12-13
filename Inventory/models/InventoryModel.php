<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class InventoryModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function listItems(int $userId = 2): array {
        $stmt = $this->db->prepare("SELECT * FROM inventory_items WHERE user_id = ? ORDER BY expiry_date ASC, id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function addItem(array $data, int $userId = 2): int {
        $stmt = $this->db->prepare("
            INSERT INTO inventory_items (user_id, ingredient_ref, calories_100g, protein_100g, custom_name, quantity, unit, expiry_date, category, added_date)
            VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, CURDATE())
        ");
        $stmt->execute([
            $userId,
            (float)($data['calories_100g'] ?? 0),
            (float)($data['protein_100g'] ?? 0),
            $data['custom_name'],
            (float)($data['quantity'] ?? 1),
            $data['unit'] ?: 'g',
            !empty($data['expiry_date']) ? $data['expiry_date'] : date('Y-m-d', strtotime('+7 days')),
            $data['category'] ?: 'vegetables'
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function deleteItem(int $id, int $userId = 2): bool {
        $stmt = $this->db->prepare("DELETE FROM inventory_items WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public function matchRecipes(int $userId = 2): array {
        $items = $this->listItems($userId);
        $names = array_map(fn($i) => mb_strtolower($i['custom_name']), $items);
        $ideas = $this->db->query("SELECT * FROM pantry_recipe_ideas ORDER BY id ASC")->fetchAll();

        $results = [];
        foreach ($ideas as $idea) {
            $keywords = array_filter(array_map('trim', explode(',', mb_strtolower($idea['required_keywords']))));
            $matched = 0;
            foreach ($keywords as $kw) {
                foreach ($names as $n) {
                    if (str_contains($n, $kw)) {
                        $matched++;
                        break;
                    }
                }
            }
            $total = max(1, count($keywords));
            $idea['match_percent'] = (int)round(($matched / $total) * 100);
            $idea['matched_count'] = $matched;
            $idea['total_keywords'] = $total;
            $results[] = $idea;
        }
        usort($results, fn($a, $b) => $b['match_percent'] <=> $a['match_percent']);
        return $results;
    }
}
