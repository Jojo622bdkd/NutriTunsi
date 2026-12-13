-- ==============================================================================
-- NutriTunsi - Users Standalone Database (users_db)
-- Consolidated Schema + Safe Migration + Idempotent Seed
-- Independent Database (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `users_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `users_db`;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 1. Schema (Safe creation, no destructive DROP TABLE on module tables)
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    label_fr VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL DEFAULT 2,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    avatar_url VARCHAR(500) NULL,
    bio TEXT NULL,
    status ENUM('active', 'inactive', 'banned', 'pending') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_users_role (role_id),
    INDEX idx_users_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_preferences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    language ENUM('fr', 'en', 'ar') NOT NULL DEFAULT 'fr',
    dietary_preference VARCHAR(50) NOT NULL DEFAULT 'balanced',
    notifications_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    weekly_budget_limit_dt DECIMAL(8, 2) NULL DEFAULT 150.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_pref_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prt_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_prt_lookup (token_hash, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    type VARCHAR(50) NOT NULL DEFAULT 'info',
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) NULL,
    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_notif_user_read (user_id, is_read),
    INDEX idx_notif_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reporter_user_id INT UNSIGNED NOT NULL,
    target_type ENUM('review', 'waste_offer', 'recipe', 'comment') NOT NULL,
    target_id INT UNSIGNED NOT NULL,
    target_label VARCHAR(255) NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'investigating', 'resolved', 'dismissed') NOT NULL DEFAULT 'pending',
    resolution_notes TEXT NULL,
    resolved_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL,
    CONSTRAINT fk_rep_reporter FOREIGN KEY (reporter_user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_rep_resolver FOREIGN KEY (resolved_by) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_rep_status (status),
    INDEX idx_rep_target (target_type, target_id),
    INDEX idx_rep_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id INT UNSIGNED NULL,
    details_json TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_audit_action (action),
    INDEX idx_audit_created (created_at),
    INDEX idx_audit_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- 2. Safe Migration (Optimize indexes on existing databases; zero DROP TABLE)
-- ------------------------------------------------------------------------------
DROP INDEX IF EXISTS idx_users_email ON users;
CREATE INDEX IF NOT EXISTS idx_notif_user_created ON notifications (user_id, created_at);
CREATE INDEX IF NOT EXISTS idx_rep_target ON reports (target_type, target_id);
CREATE INDEX IF NOT EXISTS idx_rep_created ON reports (created_at);
CREATE INDEX IF NOT EXISTS idx_audit_entity ON audit_logs (entity_type, entity_id);

-- ------------------------------------------------------------------------------
-- 3. Idempotent Seed Data
-- ------------------------------------------------------------------------------
INSERT INTO roles (id, name, label_fr, description) VALUES
(1, 'admin', 'Administrateur', 'Accès complet au panneau de gestion, modération et configurations système'),
(2, 'user', 'Consommateur', 'Utilisateur standard : favoris, frigo, planificateur et réservations anti-gaspi'),
(3, 'producer', 'Producteur Partenaire', 'Agriculteurs et artisans du terroir tunisien'),
(4, 'moderator', 'Modérateur', 'Gestion des avis et modération des offres')
ON DUPLICATE KEY UPDATE
    label_fr = VALUES(label_fr),
    description = VALUES(description);

INSERT IGNORE INTO users (id, role_id, email, password_hash, full_name, avatar_url, bio, status, created_at) VALUES
(1, 1, 'admin@nutritunsi.tn', '$2y$10$Y7z4Tp1WmugjVdCVsxsSyeYdOesM.26ngyR245Uq21IPI/g297F4.', 'Dr. Amira Trabelsi', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80', 'Docteure en Nutrition & Coordinatrice Générale NutriTunsi', 'active', '2024-01-10 09:00:00'),
(2, 2, 'user@nutritunsi.tn', '$2y$10$G5Yk7HFPbCIU3N7gkL5XgeaWDm2wvjmMnNpLHv7ATHx9gkdf9bEfy', 'Mehdi Ben Amor', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80', 'Sportif amateur de course à pied & passionné de terroir tunisien', 'active', '2024-03-15 14:30:00'),
(3, 3, 'producer@nutritunsi.tn', '$2y$10$jn/WdOZV1Io.Yy0OyVvdmuTvnCju4u4Lh.pl1ef/cIbMlhyNndmgu', 'Youssef Belhadj', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80', 'Agriculteur Bio certifié & Oléiculteur à Téboursouk', 'active', '2024-02-01 11:15:00');

INSERT IGNORE INTO user_preferences (id, user_id, language, dietary_preference, notifications_enabled, weekly_budget_limit_dt) VALUES
(1, 1, 'fr', 'balanced', TRUE, 200.00),
(2, 2, 'fr', 'high-protein', TRUE, 120.00),
(3, 3, 'fr', 'organic', TRUE, 150.00);

INSERT IGNORE INTO notifications (id, user_id, type, title, message, link, is_read) VALUES
(1, 2, 'warning', 'Alerte Péremption Imminente !', 'Votre pain rassis et vos œufs doivent être consommés dans les prochaines 48 heures. Pensez au Lablabi !', 'inventory.php', FALSE),
(2, 2, 'success', 'Défi Éco Validé 🎉', 'Félicitations ! Vous avez complété avec succès le défi "Semaine Pain Zéro Perte" (+100 pts).', 'waste.php', FALSE),
(3, 2, 'info', 'Panier Anti-Gaspi Disponible', 'Une cagette primeur vient d\'être mise en ligne à proximité de Lafayette à -65%.', 'waste.php', TRUE);
