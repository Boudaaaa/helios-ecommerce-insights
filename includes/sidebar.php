<?php
/**
 * ============================================================
 * includes/sidebar.php
 * ------------------------------------------------------------
 * Menu lateral du dashboard.
 * Necessite la variable $activePage definie par la page courante.
 * ============================================================
 */

if (!defined('APP_URL')) {
    require_once __DIR__ . '/config.php';
}

$activePage = $activePage ?? '';

// --- Definition du menu (centralisee) ---
$menuMain = [
    ['key' => 'overview',         'icon' => '📊', 'label' => 'Vue d\'ensemble',  'url' => '/pages/overview.php'],
    ['key' => 'recommendations',  'icon' => '🤖', 'label' => 'Recommandations', 'url' => '/pages/recommendations.php'],
];

$menuAnalysis = [
    ['key' => 'segmentation', 'icon' => '👥', 'label' => 'Segmentation',  'url' => '/pages/segmentation.php'],
    ['key' => 'cohorts',      'icon' => '📈', 'label' => 'Cohortes',      'url' => '/pages/cohorts.php'],
    ['key' => 'products',     'icon' => '📦', 'label' => 'Produits',      'url' => '/pages/products.php'],
    ['key' => 'revenue',      'icon' => '💰', 'label' => 'Chiffre d\'affaires', 'url' => '/pages/revenue.php'],
    ['key' => 'orders',       'icon' => '🛒', 'label' => 'Commandes',     'url' => '/pages/orders.php'],
];

/**
 * Affiche un item de menu.
 */
function render_menu_item(array $item, string $activePage): void
{
    $isActive = $activePage === $item['key'] ? 'active' : '';
    $url      = APP_URL . $item['url'];
    echo '<li class="sidebar-menu-item">';
    echo '  <a href="' . htmlspecialchars($url) . '" class="sidebar-menu-link ' . $isActive . '">';
    echo '    <span class="sidebar-menu-icon">' . $item['icon'] . '</span>';
    echo '    <span>' . htmlspecialchars($item['label']) . '</span>';
    echo '  </a>';
    echo '</li>';
}
?>
<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">📊</div>
        <div>
            <div class="sidebar-brand-text">Helios</div>
            <div class="sidebar-brand-subtitle">E-Commerce Insights</div>
        </div>
    </div>

    <div class="sidebar-section-title">Tableau de bord</div>
    <ul class="sidebar-menu">
        <?php foreach ($menuMain as $item) render_menu_item($item, $activePage); ?>
    </ul>

    <div class="sidebar-section-title">Analyses</div>
    <ul class="sidebar-menu">
        <?php foreach ($menuAnalysis as $item) render_menu_item($item, $activePage); ?>
    </ul>

    <div class="sidebar-section-title">Mon compte</div>
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="<?= APP_URL ?>/pages/profile.php" class="sidebar-menu-link <?= $activePage === 'profile' ? 'active' : '' ?>">
                <span class="sidebar-menu-icon">👤</span>
                <span>Mon profil</span>
            </a>
        </li>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <li class="sidebar-menu-item">
            <a href="<?= APP_URL ?>/pages/users.php" class="sidebar-menu-link <?= $activePage === 'users' ? 'active' : '' ?>">
                <span class="sidebar-menu-icon">👥</span>
                <span>Gestion utilisateurs</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-section-title">Plateforme</div>
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="<?= APP_URL ?>/pages/home.php" class="sidebar-menu-link">
                <span class="sidebar-menu-icon">🏠</span>
                <span>Page d'accueil</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <?= APP_NAME ?><br>
        v<?= APP_VERSION ?> &copy; <?= date('Y') ?>
    </div>

</aside>
