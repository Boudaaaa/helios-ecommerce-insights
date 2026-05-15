<?php
/**
 * ============================================================
 * pages/revenue.php - Chiffre d'Affaires par Produit
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Chiffre d\'Affaires';
$pageSubtitle = 'Top produits par chiffre d\'affaires';
$activePage   = 'revenue';
$pageScripts  = ['assets/js/revenue.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Chiffre d'Affaires par Produit</div>
        <div class="chart-box">
            <div class="chart-content">
                <div class="chart-subtitle">Top 6 produits par chiffre d'affaires</div>
                <div class="revenue-wrap">
                    <canvas id="revenueChart"></canvas>
                </div>
                <div class="small-note">Affichage uniquement des 6 meilleurs produits par chiffre d'affaires pour un graphique plus clair.</div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
