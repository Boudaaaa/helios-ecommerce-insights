-- ============================================================
-- HELIOS E-COMMERCE INSIGHTS
-- Schema d'authentification et de logs
-- A executer dans la base helios_db
-- ============================================================

USE helios_db;

-- ------------------------------------------------------------
-- Table : users
-- Stocke les comptes utilisateurs de la plateforme
-- ------------------------------------------------------------
DROP TABLE IF EXISTS login_logs;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user        INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(150) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    full_name      VARCHAR(150) NOT NULL,
    role           ENUM('admin','manager','viewer') NOT NULL DEFAULT 'viewer',
    is_active      TINYINT(1)   NOT NULL DEFAULT 1,
    failed_attempts INT         NOT NULL DEFAULT 0,
    locked_until   DATETIME     NULL,
    last_login     DATETIME     NULL,
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Table : login_logs
-- Historique des tentatives de connexion (succes + echecs)
-- Utile pour audit de securite et detection d'anomalies
-- ------------------------------------------------------------
CREATE TABLE login_logs (
    id_log      INT AUTO_INCREMENT PRIMARY KEY,
    id_user     INT NULL,
    username    VARCHAR(50) NOT NULL,
    ip_address  VARCHAR(45) NOT NULL,
    user_agent  VARCHAR(255) NULL,
    success     TINYINT(1) NOT NULL,
    attempt_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username_attempt (username, attempt_at),
    INDEX idx_ip_attempt (ip_address, attempt_at),
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Compte admin par defaut
-- IMPORTANT : Le mot de passe ci-dessous est "Admin@2026"
-- Le hash a ete genere avec password_hash('Admin@2026', PASSWORD_BCRYPT)
-- A CHANGER apres la premiere connexion !
-- ------------------------------------------------------------
INSERT INTO users (username, email, password_hash, full_name, role, is_active)
VALUES (
    'admin',
    'admin@helios-it.com',
    '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy',
    'Administrateur Helios',
    'admin',
    1
);

-- Le hash ci-dessus est un placeholder.
-- ATTENTION : il faut le regenerer avec PHP (voir generate_hash.php)
