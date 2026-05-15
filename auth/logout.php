<?php
/**
 * ============================================================
 * auth/logout.php
 * ------------------------------------------------------------
 * Detruit la session et redirige vers la page de login.
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';

// Vider toutes les variables de session
$_SESSION = [];

// Supprimer le cookie de session cote client
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Detruire la session
session_destroy();

// Rediriger vers le login
header('Location: ' . APP_URL . '/auth/login.php?logout=1');
exit;
