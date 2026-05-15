<?php
/**
 * ============================================================
 * backend/api_guard.php
 * ------------------------------------------------------------
 * Garde d'authentification specifique aux endpoints API JSON.
 * Renvoie une reponse JSON 401 plutot qu'une redirection.
 *
 * A inclure en TOUT DEBUT de chaque get_*.php
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';

if (!is_logged_in()) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => 'Unauthorized',
        'message' => 'Vous devez etre connecte pour acceder a cette ressource.'
    ]);
    exit;
}

// Rafraichir le timestamp d'activite
check_session_timeout();
