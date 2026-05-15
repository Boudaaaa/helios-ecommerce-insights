<?php
/**
 * ============================================================
 * pages/overview.php
 * ------------------------------------------------------------
 * Vue d'ensemble : KPI principaux + apercu analytique +
 * resume & insights + points forts.
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Vue d\'ensemble';
$pageSubtitle = 'KPI cles et apercu global de la plateforme e-commerce';
$activePage   = 'overview';
$pageScripts  = ['assets/js/overview.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <!-- KPI Cards -->
    <div class="cards">
        <div class="card yellow">
            <div class="card-icon">📦</div>
            <div class="card-title">Total des Produits</div>
            <div class="card-value" id="totalProducts">0</div>
        </div>
        <div class="card orange">
            <div class="card-icon">👥</div>
            <div class="card-title">Total des Clients</div>
            <div class="card-value" id="totalCustomers">0</div>
        </div>
        <div class="card gray">
            <div class="card-icon">🛒</div>
            <div class="card-title">Total des Commandes</div>
            <div class="card-value" id="totalOrders">0</div>
        </div>
        <div class="card purple">
            <div class="card-icon">💰</div>
            <div class="card-title">Chiffre d'Affaires Total</div>
            <div class="card-value" id="totalRevenue">0 DT</div>
        </div>
    </div>

    <!-- Apercu Analytique -->
    <div class="section">
        <div class="section-title">Aperçu Analytique</div>
        <div class="grid-2">
            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Comptes Système</div>
                    <div class="overview-wrapper">
                        <canvas id="overviewChart"></canvas>
                    </div>
                    <div class="small-note">Résumé des produits, clients et commandes.</div>
                </div>
            </div>

            <div class="chart-box revenue-highlight">
                <div class="chart-subtitle">Point Fort du Chiffre d'Affaires</div>
                <div class="revenue-value" id="revenueHighlight">0 DT</div>
                <div style="font-size:16px;font-weight:700;">Chiffre d'Affaires Total</div>
            </div>
        </div>
    </div>

    <!-- Resume & Insights -->
    <div class="section">
        <div class="section-title">Résumé Rapide & Insights</div>
        <div class="summary-grid">
            <div class="summary-list">
                <div class="summary-row">
                    <span class="summary-label">Produits en catalogue</span>
                    <span class="summary-value" id="summaryProducts">0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Clients enregistrés</span>
                    <span class="summary-value" id="summaryCustomers">0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total des commandes</span>
                    <span class="summary-value" id="summaryOrders">0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Chiffre d'affaires généré</span>
                    <span class="summary-value" id="summaryRevenue">0 DT</span>
                </div>
            </div>

            <div class="insight-box" id="insightsBox">Chargement des insights...</div>
        </div>
    </div>

    <!-- Points Forts -->
    <div class="section">
        <div class="section-title">Points Forts</div>
        <div class="highlights">
            <div class="highlight-card highlight-green">
                <span id="topProductLabel" class="rtl-text">Produit le Plus Vendu: -</span>
                <span id="topProductSold">Vendu: 0</span>
            </div>
            <div class="highlight-card highlight-blue">
                <span id="topRevenueProductLabel" class="rtl-text">Produit à Plus Haut Revenu: -</span>
                <span id="topRevenueProductValue">0 DT</span>
            </div>
            <div class="highlight-card highlight-purple">
                <span id="bestCustomerLabel">Meilleur Client: -</span>
                <span id="bestCustomerSpent">Dépensé: 0 DT</span>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
