<?php
/**
 * ============================================================
 * includes/session.php
 * ------------------------------------------------------------
 * Demarre une session PHP avec des parametres securises :
 *   - Cookies HttpOnly (anti-XSS)
 *   - SameSite=Strict (anti-CSRF)
 *   - Regeneration d'ID periodique (anti session-fixation)
 *   - Verification d'expiration par inactivite
 * ============================================================
 */

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    // Parametres de cookie securises AVANT session_start
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false,        // Mettre true si HTTPS
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_name('HELIOS_SESSION');
    session_start();
}

/**
 * Verifie l'expiration de session par inactivite.
 * Si depasse SESSION_TIMEOUT, deconnecte l'utilisateur.
 */
function check_session_timeout(): void
{
    if (isset($_SESSION['last_activity'])) {
        $idle = time() - (int)$_SESSION['last_activity'];
        if ($idle > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            header('Location: ' . APP_URL . '/auth/login.php?timeout=1');
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Regenere l'ID de session toutes les 10 minutes
 * pour limiter le risque de vol de session.
 */
function regenerate_session_periodically(): void
{
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 600) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

/**
 * Verifie si l'utilisateur est authentifie.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Retourne le role de l'utilisateur courant ou null.
 */
function current_user_role(): ?string
{
    return $_SESSION['role'] ?? null;
}

/**
 * Verifie si l'utilisateur a un role precis (ou superieur).
 * Hierarchie : admin > manager > viewer
 */
function user_has_role(string $required): bool
{
    $hierarchy = ['viewer' => 1, 'manager' => 2, 'admin' => 3];
    $current = current_user_role();
    if (!$current || !isset($hierarchy[$current], $hierarchy[$required])) {
        return false;
    }
    return $hierarchy[$current] >= $hierarchy[$required];
}
