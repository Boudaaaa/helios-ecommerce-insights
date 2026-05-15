<?php
/**
 * ============================================================
 * pages/recommendations.php - Recommandations ML
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Recommandations ML';
$pageSubtitle = 'Predictions Machine Learning : timing optimal + produits recommandes';
$activePage   = 'recommendations';
$pageScripts  = ['assets/js/recommendations.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Recommandations Automatisées</div>
        <div class="grid-2">

            <!-- Timing recommendations -->
            <div class="chart-box timing-chart-box">
                <div class="chart-content timing-chart-content">
                    <div class="chart-subtitle">Meilleur moment pour campagne</div>
                    <div class="recommendation-box timing-recommendation-box">
                        <div class="timing-comparison">
                            <div class="timing-section">
                                <div class="timing-section-title">Timing Statistique</div>
                                <div class="time-metric-grid">
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Jour</div>
                                        <div class="time-metric-value" id="statBestDay">-</div>
                                    </div>
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Heure</div>
                                        <div class="time-metric-value" id="statBestHour">-</div>
                                    </div>
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Combo</div>
                                        <div class="time-metric-value" id="statBestCombo">-</div>
                                    </div>
                                </div>
                            </div>
                            <div class="timing-section">
                                <div class="timing-section-title">Timing ML Prédit</div>
                                <div class="time-metric-grid">
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Jour</div>
                                        <div class="time-metric-value" id="mlBestDay">-</div>
                                    </div>
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Heure</div>
                                        <div class="time-metric-value" id="mlBestHour">-</div>
                                    </div>
                                    <div class="time-metric-card">
                                        <div class="time-metric-label">Revenu</div>
                                        <div class="time-metric-value" id="mlPredictedRevenue">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="recommendation-short-note">Le modèle combine l'historique des commandes avec les variables jour, heure et mois pour estimer le meilleur créneau.</div>
                    </div>
                    <div class="small-note">Suggestions basées sur l'analyse historique et les prédictions ML.</div>
                </div>
            </div>

            <!-- Product recommendations -->
            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Produits et actions recommandés</div>
                    <div class="recommendation-list" id="recoTopProductsList">
                        <div class="recommendation-title">Top produits recommandés</div>
                        <div class="recommendation-items" id="recoTopProductsItems">Chargement des recommandations produits...</div>
                    </div>
                    <div class="recommendation-list" id="recoProductsNoteList">
                        <div class="recommendation-title">Actions recommandées</div>
                        <ul class="recommendation-actions" id="recoProductsActions"></ul>
                    </div>
                    <div class="small-note">Suggestions basées sur les meilleures ventes et les potentiels de promotion.</div>
                </div>
            </div>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
