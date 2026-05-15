<?php
/**
 * ============================================================
 * pages/products.php - Produits les Plus Vendus
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Top Produits';
$pageSubtitle = 'Classement des produits les plus vendus par quantite';
$activePage   = 'products';
$pageScripts  = ['assets/js/products.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Produits les Plus Vendus</div>
        <div class="top-products-grid">
            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Repartition des ventes (Top 5)</div>
                    <div class="doughnut-wrap">
                        <div class="doughnut-box">
                            <canvas id="topProductsChart"></canvas>
                        </div>
                    </div>
                    <div class="small-note">Le nombre à l'intérieur de chaque tranche est la quantité vendue.</div>
                </div>
            </div>

            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Légende</div>
                    <div id="topProductsLegend" class="legend-box"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
