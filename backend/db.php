<?php
/**
 * ============================================================
 * backend/db.php
 * ------------------------------------------------------------
 * Etablit la connexion mysqli a la base helios_db.
 * Utilise la configuration centralisee dans includes/config.php
 * pour eviter la duplication.
 * ============================================================
 */

require_once __DIR__ . '/../includes/config.php';

// Empeche l'acces direct au fichier via l'URL
if (basename($_SERVER['PHP_SELF']) === 'db.php') {
    http_response_code(403);
    die('Acces interdit.');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conn->connect_error) {
    if (DEBUG_MODE) {
        die('Connection failed: ' . $conn->connect_error);
    }
    http_response_code(500);
    die(json_encode(['error' => 'Erreur de connexion a la base de donnees']));
}

$conn->set_charset('utf8mb4');
