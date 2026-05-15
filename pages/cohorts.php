<?php
/**
 * ============================================================
 * pages/cohorts.php - Analyse des Cohortes
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Analyse des Cohortes';
$pageSubtitle = 'Acquisition et retention des clients par mois';
$activePage   = 'cohorts';
$pageScripts  = ['assets/js/cohorts.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Analyse des Cohortes</div>

        <div class="segment-grid">
            <div class="chart-box">
                <div class="chart-content">
                    <div class="chart-subtitle">Nouveaux Clients par Cohorte Mensuelle (12 Derniers Mois)</div>
                    <div class="segment-chart-wrap">
                        <canvas id="cohortChart"></canvas>
                    </div>
                    <div class="small-note">La colonne 0 représente les clients dans leur premier mois d'achat.</div>
                </div>
            </div>

            <div class="chart-box">
                <div class="chart-subtitle">Tableau des Cohortes</div>
                <div class="orders-table-wrapper" style="max-height: 420px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Mois de Cohorte</th>
                                <th>Index</th>
                                <th>Nombre de Clients</th>
                            </tr>
                        </thead>
                        <tbody id="cohortTableBody">
                            <tr><td colspan="3" style="text-align:center;padding:20px;color:#9ca3af;">Chargement...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="small-note">Affichage des 20 dernières lignes de cohorte.</div>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
