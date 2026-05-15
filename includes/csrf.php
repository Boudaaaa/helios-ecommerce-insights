<?php
/**
 * ============================================================
 * includes/csrf.php
 * ------------------------------------------------------------
 * Protection contre les attaques CSRF (Cross-Site Request Forgery).
 *
 * Usage dans un formulaire :
 *   <?= csrf_field() ?>
 *
 * Verification a la reception :
 *   verify_csrf_or_die($_POST['csrf_token'] ?? '');
 * ============================================================
 */

require_once __DIR__ . '/session.php';

/**
 * Genere (ou recupere) un token CSRF lie a la session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Renvoie un champ hidden HTML pret a etre insere dans un formulaire.
 */
function csrf_field(): string
{
    $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Verifie le token et stoppe l'execution en cas d'invalidite.
 */
function verify_csrf_or_die(?string $token): void
{
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Erreur de securite : token CSRF invalide. Veuillez rafraichir la page et reessayer.');
    }
}
