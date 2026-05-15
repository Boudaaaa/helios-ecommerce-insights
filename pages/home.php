<?php
/**
 * ============================================================
 * pages/home.php - Landing page publique
 * ------------------------------------------------------------
 * Page d'accueil publique de Helios E-Commerce Insights.
 * Accessible sans authentification.
 * Affiche : hero, features, processus, stats, a propos, CTA.
 * ============================================================
 */

require_once __DIR__ . '/../includes/session.php';

$isLoggedIn = is_logged_in();
$currentUser = $isLoggedIn ? [
    'full_name' => $_SESSION['full_name'] ?? 'Utilisateur',
    'role'      => $_SESSION['role']      ?? 'viewer',
] : null;

// Stats publiques (recuperees depuis la BDD pour effet "live")
$stats = ['products' => 0, 'customers' => 0, 'orders' => 0, 'revenue' => 0];
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if (!$conn->connect_error) {
        $conn->set_charset('utf8mb4');
        $res = $conn->query("SELECT
            (SELECT COUNT(*) FROM products)  AS products,
            (SELECT COUNT(*) FROM customers) AS customers,
            (SELECT COUNT(*) FROM orders)    AS orders,
            (SELECT ROUND(SUM(total_paid)) FROM orders) AS revenue");
        if ($res && $row = $res->fetch_assoc()) {
            $stats = $row;
        }
        $conn->close();
    }
} catch (Exception $e) {
    // Silencieux : les stats sont accessoires
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Plateforme intelligente d'analyse e-commerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/home.css">
</head>
<body>

<!-- ============================================================
     NAVBAR (en haut, fixe)
     ============================================================ -->
<nav class="landing-navbar">
    <div class="landing-container">
        <a href="<?= APP_URL ?>/pages/home.php" class="landing-brand">
            <div class="landing-brand-icon">📊</div>
            <div>
                <div class="landing-brand-name">Helios</div>
                <div class="landing-brand-tagline">E-Commerce Insights</div>
            </div>
        </a>

        <div class="landing-nav-links">
            <a href="#features">Fonctionnalités</a>
            <a href="#how-it-works">Comment ça marche</a>
            <a href="#stats">Statistiques</a>
            <a href="#about">À propos</a>
        </div>

        <div class="landing-nav-actions">
            <?php if ($isLoggedIn): ?>
                <span class="landing-user-greeting">Bonjour, <strong><?= htmlspecialchars($currentUser['full_name']) ?></strong></span>
                <a href="<?= APP_URL ?>/pages/overview.php" class="btn-primary">Acceder au dashboard →</a>
            <?php else: ?>
                <a href="<?= APP_URL ?>/auth/login.php" class="btn-primary">Se connecter →</a>
            <?php endif; ?>
        </div>
    </div>
</nav>


<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<header class="hero">
    <div class="hero-bg-shape hero-bg-shape-1"></div>
    <div class="hero-bg-shape hero-bg-shape-2"></div>

    <div class="landing-container">
        <div class="hero-grid">

            <div class="hero-text">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Plateforme BI nouvelle generation
                </div>

                <h1 class="hero-title">
                    Transformez vos données <br>
                    <span class="hero-title-accent">en décisions intelligentes</span>
                </h1>

                <p class="hero-subtitle">
                    Helios E-Commerce Insights centralise, analyse et visualise les données
                    de votre boutique en ligne grâce au Machine Learning. Pilotez votre business
                    avec des KPI en temps réel, des segments clients et des recommandations
                    automatisées.
                </p>

                <div class="hero-cta">
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= APP_URL ?>/pages/overview.php" class="btn-primary btn-large">
                            Accéder à mon dashboard →
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/auth/login.php" class="btn-primary btn-large">
                            Accéder à la plateforme →
                        </a>
                    <?php endif; ?>
                    <a href="#features" class="btn-secondary btn-large">
                        Decouvrir
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="hero-trust-item">
                        <strong>5+</strong>
                        <span>Sources de données</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>ML</strong>
                        <span>KMeans + Regression</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>Temps réel</strong>
                        <span>Dashboards interactifs</span>
                    </div>
                </div>
            </div>

            <div class="hero-mockup">
                <!-- Mockup dashboard stylise -->
                <div class="mockup-window">
                    <div class="mockup-window-header">
                        <span class="mockup-dot mockup-dot-red"></span>
                        <span class="mockup-dot mockup-dot-yellow"></span>
                        <span class="mockup-dot mockup-dot-green"></span>
                        <div class="mockup-url">helios.dashboard/overview</div>
                    </div>
                    <div class="mockup-window-body">
                        <div class="mockup-cards">
                            <div class="mockup-card mc-yellow">
                                <div class="mc-icon">📦</div>
                                <div class="mc-label">Produits</div>
                                <div class="mc-value"><?= number_format($stats['products'], 0, ',', ' ') ?></div>
                            </div>
                            <div class="mockup-card mc-orange">
                                <div class="mc-icon">👥</div>
                                <div class="mc-label">Clients</div>
                                <div class="mc-value"><?= number_format($stats['customers'], 0, ',', ' ') ?></div>
                            </div>
                            <div class="mockup-card mc-gray">
                                <div class="mc-icon">🛒</div>
                                <div class="mc-label">Commandes</div>
                                <div class="mc-value"><?= number_format($stats['orders'], 0, ',', ' ') ?></div>
                            </div>
                            <div class="mockup-card mc-purple">
                                <div class="mc-icon">💰</div>
                                <div class="mc-label">CA</div>
                                <div class="mc-value"><?= number_format($stats['revenue']/1000, 1, ',', ' ') ?>K</div>
                            </div>
                        </div>
                        <div class="mockup-chart">
                            <div class="mockup-bar" style="height: 40%"></div>
                            <div class="mockup-bar" style="height: 65%"></div>
                            <div class="mockup-bar" style="height: 80%"></div>
                            <div class="mockup-bar" style="height: 55%"></div>
                            <div class="mockup-bar" style="height: 90%"></div>
                            <div class="mockup-bar" style="height: 70%"></div>
                            <div class="mockup-bar" style="height: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>


<!-- ============================================================
     FEATURES SECTION
     ============================================================ -->
<section id="features" class="section-features">
    <div class="landing-container">
        <div class="section-header">
            <div class="section-eyebrow">Fonctionnalités</div>
            <h2 class="section-title">Tout ce dont vous avez besoin pour <span class="title-accent">piloter votre e-commerce</span></h2>
            <p class="section-subtitle">Une suite complete d'outils BI conçue pour les responsables e-commerce, les marketeurs et les analystes.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon feature-icon-yellow">📊</div>
                <h3>Dashboards interactifs</h3>
                <p>Visualisez vos KPI en temps réel : chiffre d'affaires, top produits, meilleurs clients, performances par catégorie.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-orange">🤖</div>
                <h3>Machine Learning</h3>
                <p>Segmentation client automatique (KMeans + RFM), prédictions de campagnes (Régression Linéaire), recommandations produits.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-purple">🔄</div>
                <h3>ETL multi-sources</h3>
                <p>Collecte et centralise vos données depuis plusieurs boutiques PrestaShop et plateformes analytics dans un data warehouse unique.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-blue">📈</div>
                <h3>Analyse de cohortes</h3>
                <p>Analysez la rétention de vos clients par mois d'acquisition et identifiez les tendances comportementales.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-green">🎯</div>
                <h3>Recommandations intelligentes</h3>
                <p>Le ML prédit le meilleur jour et la meilleure heure pour lancer vos campagnes marketing, avec estimation de revenu.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-red">🔒</div>
                <h3>Sécurité entreprise</h3>
                <p>Authentification BCrypt, sessions sécurisées, protection CSRF, gestion des rôles (Admin/Manager/Viewer), audit des connexions.</p>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     HOW IT WORKS
     ============================================================ -->
<section id="how-it-works" class="section-how-it-works">
    <div class="landing-container">
        <div class="section-header">
            <div class="section-eyebrow">Comment ça marche</div>
            <h2 class="section-title">3 étapes pour <span class="title-accent">transformer vos données</span></h2>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">📥</div>
                <h3>Collecter</h3>
                <p>L'ETL Python extrait automatiquement les données depuis vos sources : bases PrestaShop, Google Analytics, exports CSV.</p>
                <div class="step-tags">
                    <span class="step-tag">Python</span>
                    <span class="step-tag">Pandas</span>
                    <span class="step-tag">MySQL</span>
                </div>
            </div>

            <div class="step-arrow">→</div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">⚙️</div>
                <h3>Analyser</h3>
                <p>Les algorithmes de Machine Learning segmentent vos clients (RFM + KMeans) et prédisent les meilleures opportunités.</p>
                <div class="step-tags">
                    <span class="step-tag">scikit-learn</span>
                    <span class="step-tag">KMeans</span>
                    <span class="step-tag">Regression</span>
                </div>
            </div>

            <div class="step-arrow">→</div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">🎯</div>
                <h3>Décider</h3>
                <p>Vous accédez à des dashboards interactifs et des recommandations actionnables pour optimiser ventes et marketing.</p>
                <div class="step-tags">
                    <span class="step-tag">Chart.js</span>
                    <span class="step-tag">PHP</span>
                    <span class="step-tag">Insights</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     LIVE STATS
     ============================================================ -->
<section id="stats" class="section-stats">
    <div class="landing-container">
        <div class="section-header section-header-light">
            <div class="section-eyebrow">Statistiques en direct</div>
            <h2 class="section-title">La plateforme en <span class="title-accent">chiffres</span></h2>
            <p class="section-subtitle">Données réelles issues de notre Data Warehouse.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-block">
                <div class="stat-icon">📦</div>
                <div class="stat-value"><?= number_format($stats['products'], 0, ',', ' ') ?></div>
                <div class="stat-label">Produits suivis</div>
            </div>
            <div class="stat-block">
                <div class="stat-icon">👥</div>
                <div class="stat-value"><?= number_format($stats['customers'], 0, ',', ' ') ?></div>
                <div class="stat-label">Clients analysés</div>
            </div>
            <div class="stat-block">
                <div class="stat-icon">🛒</div>
                <div class="stat-value"><?= number_format($stats['orders'], 0, ',', ' ') ?></div>
                <div class="stat-label">Commandes traitées</div>
            </div>
            <div class="stat-block">
                <div class="stat-icon">💰</div>
                <div class="stat-value"><?= number_format($stats['revenue'], 0, ',', ' ') ?> <small>DT</small></div>
                <div class="stat-label">Chiffre d'affaires</div>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     ABOUT
     ============================================================ -->
<section id="about" class="section-about">
    <div class="landing-container">
        <div class="about-grid">
            <div class="about-content">
                <div class="section-eyebrow">À propos</div>
                <h2 class="section-title">Un projet en partenariat avec <span class="title-accent">Helios IT</span></h2>
                <p>
                    Cette plateforme a été développée dans le cadre d'un Projet de Fin d'Études en Licence Informatique,
                    en collaboration avec <strong>Helios IT</strong>, une société de services en ingénierie informatique basée à Bizerte, Tunisie.
                </p>
                <p>
                    Notre mission : démocratiser l'accès aux outils d'analyse e-commerce pour les PME et startups
                    qui ne disposent pas des moyens d'investir dans des solutions BI coûteuses.
                </p>

                <div class="tech-stack">
                    <div class="tech-stack-title">Stack technique</div>
                    <div class="tech-stack-badges">
                        <span class="tech-badge">PHP 8</span>
                        <span class="tech-badge">Python 3</span>
                        <span class="tech-badge">MySQL</span>
                        <span class="tech-badge">Pandas</span>
                        <span class="tech-badge">scikit-learn</span>
                        <span class="tech-badge">Chart.js</span>
                        <span class="tech-badge">BCrypt</span>
                    </div>
                </div>
            </div>

            <div class="about-card">
                <div class="about-card-icon">🏢</div>
                <h3>Helios IT</h3>
                <p class="about-card-tagline">SARL · Bizerte, Tunisie</p>
                <ul class="about-card-list">
                    <li>Services informatiques</li>
                    <li>Solutions BI</li>
                    <li>Développement sur mesure</li>
                    <li>Accompagnement digital</li>
                </ul>
            </div>
        </div>
    </div>
</section>


<!-- ============================================================
     CTA FINAL
     ============================================================ -->
<section class="section-cta">
    <div class="landing-container">
        <div class="cta-box">
            <h2>Prêt à exploiter le potentiel de vos données ?</h2>
            <p>Connectez-vous a la plateforme et découvrez vos insights e-commerce dès maintenant.</p>
            <?php if ($isLoggedIn): ?>
                <a href="<?= APP_URL ?>/pages/overview.php" class="btn-primary btn-large">
                    Acceder à mon dashboard →
                </a>
            <?php else: ?>
                <a href="<?= APP_URL ?>/auth/login.php" class="btn-primary btn-large">
                    Se connecter à la plateforme →
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>


<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="landing-footer">
    <div class="landing-container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="landing-brand" style="margin-bottom: 16px;">
                    <div class="landing-brand-icon">📊</div>
                    <div>
                        <div class="landing-brand-name">Helios</div>
                        <div class="landing-brand-tagline">E-Commerce Insights</div>
                    </div>
                </div>
                <p class="footer-text">Plateforme intelligente de collecte, d'analyse et de visualisation des données e-commerce.</p>
            </div>

            <div class="footer-col">
                <div class="footer-col-title">Plateforme</div>
                <a href="#features">Fonctionnalités</a>
                <a href="#how-it-works">Comment ça marche</a>
                <a href="#stats">Statistiques</a>
                <a href="<?= APP_URL ?>/auth/login.php">Se connecter</a>
            </div>

            <div class="footer-col">
                <div class="footer-col-title">Projet</div>
                <a href="#about">À propos</a>
                <a href="#">Helios IT</a>
                <a href="#">Documentation</a>
                <a href="#">Contact</a>
            </div>

            <div class="footer-col">
                <div class="footer-col-title">Légal</div>
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
                <a href="#">Conditions d'utilisation</a>
            </div>
        </div>

        <div class="footer-bottom">
            <div>&copy; <?= date('Y') ?> <?= APP_NAME ?> · v<?= APP_VERSION ?></div>
            <div>Made with ❤ in Bizerte, Tunisia</div>
        </div>
    </div>
</footer>


<script>
// Scroll smooth pour les ancres
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Animation des stats au scroll (compteur)
const observerOptions = { threshold: 0.3 };
const animateValue = (el, end) => {
    const duration = 1500;
    const start = 0;
    const startTime = performance.now();
    const isDecimal = String(end).includes(',');
    const step = (now) => {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
        const current = Math.floor(eased * end);
        el.textContent = current.toLocaleString('fr-FR');
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = end.toLocaleString('fr-FR');
    };
    requestAnimationFrame(step);
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const valueEl = entry.target.querySelector('.stat-value');
            if (valueEl && !valueEl.dataset.animated) {
                valueEl.dataset.animated = '1';
                const raw = valueEl.textContent.replace(/[^\d]/g, '');
                const target = parseInt(raw, 10);
                if (!isNaN(target)) {
                    // Pour les valeurs avec "DT" on garde le texte tel quel
                    if (!valueEl.querySelector('small')) {
                        animateValue(valueEl, target);
                    }
                }
            }
        }
    });
}, observerOptions);

document.querySelectorAll('.stat-block').forEach(el => observer.observe(el));
</script>

</body>
</html>
