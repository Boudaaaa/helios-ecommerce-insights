<?php
/**
 * ============================================================
 * pages/orders.php - Tableau des Commandes
 * ============================================================
 */

require_once __DIR__ . '/../auth/auth_guard.php';

$pageTitle    = 'Commandes';
$pageSubtitle = 'Detail des commandes et lignes de produits';
$activePage   = 'orders';
$pageScripts  = ['assets/js/orders.js'];

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section">
        <div class="section-title">Tableau des Commandes</div>
        <div class="orders-table-wrapper">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>ID Commande</th>
                        <th>Client</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Sous-Total</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    <tr><td colspan="6" style="text-align:center;padding:20px;color:#9ca3af;">Chargement des commandes...</td></tr>
                </tbody>
            </table>
        </div>
        <div class="small-note">Affichage des 30 premières lignes de commande avec défilement.</div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
