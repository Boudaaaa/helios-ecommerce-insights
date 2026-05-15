<?php
/**
 * ============================================================
 * pages/segmentation.php - Segmentation Clientele ML
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Segmentation Clientèle';
$pageSubtitle = 'Clustering RFM + KMeans : identifier les profils clients';
$activePage   = 'segmentation';
$pageScripts  = ['assets/js/segmentation.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Segmentation Clientèle (ML - RFM + KMeans)</div>

        <!-- 4 cartes de comptage par segment -->
        <div class="segment-cards">
            <div class="segment-card seg-dormant">
                <div class="segment-card-title">Clients Dormants</div>
                <div class="segment-card-value" id="dormantCount">0</div>
            </div>
            <div class="segment-card seg-low">
                <div class="segment-card-title">Clients à Faible Valeur</div>
                <div class="segment-card-value" id="lowValueCount">0</div>
            </div>
            <div class="segment-card seg-mid">
                <div class="segment-card-title">Clients à Valeur Moyenne</div>
                <div class="segment-card-value" id="midValueCount">0</div>
            </div>
            <div class="segment-card seg-vip">
                <div class="segment-card-title">VIP Inactive Clients</div>
                <div class="segment-card-value" id="vipInactiveCount">0</div>
            </div>
        </div>

        <!-- Chart + Table -->
        <div class="segment-grid">
            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Distribution des Segments</div>
                    <div class="segment-chart-wrap">
                        <canvas id="segmentsChart"></canvas>
                    </div>
                    <div class="recommendation-list" id="segmentRecommendations">
                        Chargement des recommandations de segments...
                    </div>
                </div>
            </div>

            <div class="chart-box">
                <div class="chart-subtitle">Principaux Clients Segmentés</div>
                <div class="orders-table-wrapper" style="max-height: 420px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Segment</th>
                                <th>Récence</th>
                                <th>Fréquence</th>
                                <th>Monétaire</th>
                            </tr>
                        </thead>
                        <tbody id="segmentsTableBody">
                            <tr><td colspan="5" style="text-align:center;padding:20px;color:#9ca3af;">Chargement...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="small-note">Affichage des 20 premières lignes de segmentation client.</div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
