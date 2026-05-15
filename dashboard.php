<?php
/**
 * ============================================================
 * dashboard.php
 * ------------------------------------------------------------
 * Ancienne page monolithique remplacee par l'architecture
 * multi-pages dans /pages/. Ce fichier redirige vers la
 * nouvelle page d'accueil pour compatibilite avec les anciens
 * liens (bookmarks, redirections post-login, etc.).
 * ============================================================
 */

require_once __DIR__ . '/includes/session.php';

if (is_logged_in()) {
    header('Location: ' . APP_URL . '/pages/overview.php');
} else {
    header('Location: ' . APP_URL . '/auth/login.php');
}
exit;
