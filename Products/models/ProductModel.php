<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class ProductModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function listProducts(string $region = ''): array {
        $sql = "SELECT lp.*, p.business_name AS producer_name, p.region, p.city, p.is_certified_organic
                FROM local_products lp
                JOIN producers p ON lp.producer_id = p.id
                WHERE lp.in_stock = 1";
        $params = [];
        if ($region !== '') {
            $sql .= " AND p.region LIKE ?";
            $params[] = "%{$region}%";
        }
        $sql .= " ORDER BY lp.id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listSeasonal(): array {
        return $this->db->query("SELECT * FROM seasonal_products ORDER BY id ASC")->fetchAll();
    }

    public function listProducers(): array {
        return $this->db->query("SELECT * FROM producers ORDER BY id ASC")->fetchAll();
    }

    public function listAdminProducts(): array {
        return $this->db->query("SELECT lp.*, p.business_name AS producer_name, p.region FROM local_products lp JOIN producers p ON p.id=lp.producer_id ORDER BY lp.id ASC")->fetchAll();
    }

    public function updateProduct(int $id, array $data): void {
        $allowedCategories = ['oils', 'spices', 'cereals', 'fruits', 'honey', 'artisanal', 'other'];
        $category = in_array($data['category'] ?? '', $allowedCategories, true) ? $data['category'] : 'other';
        $stmt = $this->db->prepare("UPDATE local_products SET producer_id=?, name_fr=?, name_en=?, name_ar=?, category=?, price_dt=?, unit=?, image_url=?, terroir_description=?, in_stock=? WHERE id=?");
        $stmt->execute([(int)$data['producer_id'], $data['name_fr'], $data['name_en'], $data['name_ar'], $category, (float)$data['price_dt'], $data['unit'], $data['image_url'], $data['terroir_description'], !empty($data['in_stock']) ? 1 : 0, $id]);
        if ($stmt->rowCount() === 0) {
            $chk = $this->db->prepare("SELECT 1 FROM local_products WHERE id = ?");
            $chk->execute([$id]);
            if (!$chk->fetchColumn()) throw new \RuntimeException('Produit introuvable.');
        }
    }

    /** Permanently delete one product row from local_products. */
    public function deleteProduct(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM local_products WHERE id = ?");
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            throw new \RuntimeException('Produit introuvable.');
        }
    }

    // Soft delete: keep the database row and all related data intact.
    public function archiveProduct(int $id): void {
        $stmt = $this->db->prepare("UPDATE local_products SET in_stock=0 WHERE id=?");
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            $chk = $this->db->prepare("SELECT 1 FROM local_products WHERE id = ?");
            $chk->execute([$id]);
            if (!$chk->fetchColumn()) throw new \RuntimeException('Produit introuvable.');
        }
    }

    public function addProduct(array $data): int {
        $allowedCategories = ['oils', 'spices', 'cereals', 'fruits', 'honey', 'artisanal', 'other'];
        $category = in_array($data['category'] ?? '', $allowedCategories, true) ? $data['category'] : 'other';
        $title = $data['title_fr'] ?? ($data['name_fr'] ?? '');
        $stmt = $this->db->prepare("
            INSERT INTO local_products (producer_id, name_fr, name_en, name_ar, category, price_dt, unit, image_url, terroir_description, in_stock)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
        ");
        $stmt->execute([
            (int)($data['producer_id'] ?? 1),
            $title,
            ($data['title_en'] ?? '') ?: $title,
            ($data['title_ar'] ?? '') ?: $title,
            $category,
            (float)($data['price_dt'] ?? 10.0),
            ($data['unit_label'] ?? '') ?: ($data['unit'] ?? '1kg'),
            ($data['image_url'] ?? '') ?: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80',
            ($data['description_fr'] ?? '') ?: ''
        ]);
        return (int)$this->db->lastInsertId();
    }
}
