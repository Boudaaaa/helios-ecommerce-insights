<?php
/**
 * ============================================================
 * auth/auth_guard.php
 * ------------------------------------------------------------
 * Middleware d'authentification.
 * A inclure EN TOUT DEBUT de chaque page protegee.
 *
 * Usage :
 *   require_once __DIR__ . '/auth/auth_guard.php';
 *   require_role('manager');   // optionnel : exiger un role
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';

// 1. Verifier que la session existe
if (!is_logged_in()) {
    header('Location: ' . APP_URL . '/auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// 2. Verifier le timeout d'inactivite
check_session_timeout();

// 3. Regenerer l'ID periodiquement (anti session-fixation)
regenerate_session_periodically();

/**
 * Exige un role minimum pour acceder a la page.
 * Sinon redirige vers le dashboard.
 */
function require_role(string $required): void
{
    if (!user_has_role($required)) {
        header('Location: ' . APP_URL . '/dashboard.php?error=forbidden');
        exit;
    }
}
