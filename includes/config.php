<?php
/**
 * ============================================================
 * includes/config.php
 * ------------------------------------------------------------
 * Configuration centralisee de l'application Helios.
 * Toute modification de credentials BDD se fait UNIQUEMENT ici.
 *
 * Pour la production, ces valeurs devraient venir d'un fichier
 * .env (hors versionning git), mais pour un PFE c'est suffisant.
 * ============================================================
 */

// ===== BASE DE DONNEES =====
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'helios_db');
define('DB_PORT', 3307);

// ===== APPLICATION =====
define('APP_NAME', 'Helios E-Commerce Insights');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost:800/pfe2026');

// ===== SECURITE =====
define('SESSION_TIMEOUT', 1800);          // 30 minutes d'inactivite
define('MAX_LOGIN_ATTEMPTS', 5);          // Nombre max d'echecs avant blocage
define('LOCKOUT_DURATION', 900);          // 15 minutes de blocage
define('PASSWORD_MIN_LENGTH', 8);

// ===== AFFICHAGE DES ERREURS =====
// En developpement : true ; En production : false
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ===== TIMEZONE =====
date_default_timezone_set('Africa/Tunis');
