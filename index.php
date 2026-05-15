<?php
/**
 * ============================================================
 * index.php
 * ------------------------------------------------------------
 * Point d'entree de l'application Helios.
 * Redirige systematiquement vers la landing page publique.
 * Les utilisateurs deja connectes y verront un bouton
 * "Acceder a mon dashboard" au lieu de "Se connecter".
 * ============================================================
 */

require_once __DIR__ . '/includes/session.php';

header('Location: ' . APP_URL . '/pages/home.php');
exit;
