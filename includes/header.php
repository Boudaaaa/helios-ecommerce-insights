<?php
/**
 * ============================================================
 * includes/header.php
 * ------------------------------------------------------------
 * En-tete commun a toutes les pages du dashboard.
 *
 * Avant d'inclure ce fichier, la page appelante doit :
 *   1. require auth_guard.php
 *   2. definir $pageTitle    (string)
 *   3. definir $pageSubtitle (string, optionnel)
 *   4. definir $activePage   (string : 'overview','segmentation','cohorts',
 *                            'products','revenue','orders','recommendations')
 * ============================================================
 */

if (!defined('APP_URL')) {
    require_once __DIR__ . '/config.php';
}

$pageTitle    = $pageTitle    ?? 'Tableau de Bord';
$pageSubtitle = $pageSubtitle ?? '';
$activePage   = $activePage   ?? '';

$currentUser = [
    'id'        => $_SESSION['user_id']   ?? 0,
    'username'  => $_SESSION['username']  ?? '',
    'full_name' => $_SESSION['full_name'] ?? '',
    'role'      => $_SESSION['role']      ?? 'viewer',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= APP_NAME ?></title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/fixes.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/profile.css">
</head>
<body>
<div class="app-layout">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="main-content">

        <div class="top-bar">
            <div class="top-bar-title"><?= htmlspecialchars($pageTitle) ?></div>
            <div class="top-bar-user">
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($currentUser['full_name']) ?></div>
                    <div class="user-role"><?= htmlspecialchars($currentUser['role']) ?></div>
                </div>
                <div class="user-avatar">
                    <?= htmlspecialchars(strtoupper(substr($currentUser['full_name'] ?: $currentUser['username'], 0, 1))) ?>
                </div>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="<?= APP_URL ?>/auth/register.php" class="top-bar-btn top-bar-btn-add">+ Utilisateur</a>
                <?php endif; ?>
                <a href="<?= APP_URL ?>/auth/logout.php" class="top-bar-btn top-bar-btn-logout">Deconnexion</a>
            </div>
        </div>

        <?php if ($pageSubtitle !== ''): ?>
        <div class="page-header">
            <div class="page-header-title"><?= htmlspecialchars($pageTitle) ?></div>
            <div class="page-header-subtitle"><?= htmlspecialchars($pageSubtitle) ?></div>
        </div>
        <?php endif; ?>

        <div class="page-content">
