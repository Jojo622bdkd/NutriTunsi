<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function authenticate(string $email, string $password): ?array {
        $stmt = $this->db->prepare("
            SELECT u.*, r.name AS role_name, r.label_fr AS role_label
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = ? LIMIT 1
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || ($user['status'] ?? '') !== 'active' || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        unset($user['password_hash']);
        $this->logAudit((int)$user['id'], 'login', 'user', (int)$user['id'], 'Connexion réussie');
        return $user;
    }

    public function register(string $fullName, string $email, string $password, string $language = 'fr'): array {
        $check = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            throw new \RuntimeException("Cet email est déjà utilisé.");
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO users (role_id, email, password_hash, full_name, status) VALUES (2, ?, ?, ?, 'active')");
            $stmt->execute([$email, $hash, $fullName]);
            $id = (int)$this->db->lastInsertId();

            $pref = $this->db->prepare("INSERT INTO user_preferences (user_id, language) VALUES (?, ?)");
            $pref->execute([$id, in_array($language, ['fr','en','ar'], true) ? $language : 'fr']);
            $this->logAudit($id, 'register', 'user', $id, 'Nouveau compte créé');
            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }

        return $this->findById($id);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT u.id, u.role_id, u.email, u.full_name, u.avatar_url, u.bio, u.status, u.created_at,
                   r.name AS role_name, r.label_fr AS role_label,
                   p.language, p.dietary_preference, p.notifications_enabled, p.weekly_budget_limit_dt
            FROM users u
            JOIN roles r ON u.role_id = r.id
            LEFT JOIN user_preferences p ON p.user_id = u.id
            WHERE u.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function updateProfile(int $id, string $fullName, string $bio, string $language, string $diet): ?array {
        $stmt = $this->db->prepare("UPDATE users SET full_name = ?, bio = ? WHERE id = ?");
        $stmt->execute([$fullName, $bio, $id]);

        $pref = $this->db->prepare("UPDATE user_preferences SET language = ?, dietary_preference = ? WHERE user_id = ?");
        $pref->execute([in_array($language, ['fr','en','ar'], true) ? $language : 'fr', $diet, $id]);
        $this->logAudit($id, 'update_profile', 'user', $id, 'Profil mis à jour');
        return $this->findById($id);
    }

    public function listAll(): array {
        return $this->db->query("
            SELECT u.id, u.email, u.full_name, u.status, u.created_at, r.name AS role_name, r.label_fr
            FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id ASC
        ")->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['active', 'inactive', 'banned', 'pending'], true)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function listNotifications(int $userId): array {
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function listReports(): array {
        return $this->db->query("
            SELECT rep.*, u.full_name AS reporter_name
            FROM reports rep
            JOIN users u ON rep.reporter_user_id = u.id
            ORDER BY rep.created_at DESC
        ")->fetchAll();
    }

    public function logAudit(?int $userId, string $action, ?string $entityType, ?int $entityId, string $details): void {
        $stmt = $this->db->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details_json, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $action,
            $entityType ?: 'system',
            $entityId,
            json_encode(['message' => $details], JSON_UNESCAPED_UNICODE),
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);
    }
}
