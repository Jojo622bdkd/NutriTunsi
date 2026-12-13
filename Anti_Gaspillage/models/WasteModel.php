<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class WasteModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function listOffers(string $city = ''): array {
        $sql = "SELECT * FROM waste_offers WHERE status = 'available' AND quantity_available > 0";
        $params = [];
        if ($city !== '') {
            $sql .= " AND city LIKE ?";
            $params[] = "%{$city}%";
        }
        $sql .= " ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function reserveOffer(int $offerId, string $customerName, string $customerEmail, int $qty = 1): string {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("SELECT * FROM waste_offers WHERE id = ? FOR UPDATE");
            $stmt->execute([$offerId]);
            $offer = $stmt->fetch();
            if (!$offer || (int)$offer['quantity_available'] < $qty) {
                throw new \RuntimeException("Quantité insuffisante pour cette offre.");
            }
            $code = 'NT-' . strtoupper(bin2hex(random_bytes(3)));
            $total = (float)$offer['discounted_price_dt'] * $qty;
            $ins = $this->db->prepare("
                INSERT INTO waste_reservations (offer_id, user_ref, customer_name, customer_email, quantity, total_price_dt, reservation_code, status)
                VALUES (?, 2, ?, ?, ?, ?, ?, 'confirmed')
            ");
            $ins->execute([$offerId, $customerName, $customerEmail, $qty, $total, $code]);

            $upd = $this->db->prepare("UPDATE waste_offers SET quantity_available = quantity_available - ?, status = IF(quantity_available - ? <= 0, 'sold_out', 'available') WHERE id = ?");
            $upd->execute([$qty, $qty, $offerId]);
            $this->db->commit();
            return $code;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function listReservations(): array {
        return $this->db->query("
            SELECT r.*, o.title AS offer_title, o.store_name, o.address, o.city
            FROM waste_reservations r
            JOIN waste_offers o ON r.offer_id = o.id
            ORDER BY r.created_at DESC
        ")->fetchAll();
    }

    public function listChallenges(int $userRef = 2): array {
        $stmt = $this->db->prepare("
            SELECT c.*, uc.progress_percent, uc.is_completed, uc.points_earned
            FROM challenges c
            LEFT JOIN user_challenges uc ON uc.challenge_id = c.id AND uc.user_ref = ?
            WHERE c.is_active = 1
            ORDER BY c.id ASC
        ");
        $stmt->execute([$userRef]);
        return $stmt->fetchAll();
    }
}
