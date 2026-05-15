/**
 * ============================================================
 * assets/js/common.js
 * ------------------------------------------------------------
 * Utilitaires partages par toutes les pages du dashboard :
 *   - Configuration globale Chart.js
 *   - Helpers de formatage (devise, nombres)
 *   - Wrapper fetch JSON avec gestion d'erreur et session expiree
 *   - Echappement HTML (anti-XSS)
 * ============================================================
 */

// Enregistrement global du plugin datalabels
if (typeof Chart !== 'undefined' && typeof ChartDataLabels !== 'undefined') {
    Chart.register(ChartDataLabels);
}

/**
 * Base de l'API : detectee automatiquement depuis l'URL courante.
 * Si on est dans /pages/, l'API est dans ../backend/
 * Sinon (racine), l'API est dans ./backend/
 */
const HELIOS_API_BASE = (function () {
    const path = window.location.pathname;
    const idx = path.indexOf('/pages/');
    if (idx >= 0) {
        return path.substring(0, idx) + '/backend';
    }
    const dirIdx = path.lastIndexOf('/');
    return path.substring(0, dirIdx) + '/backend';
})();

/**
 * Formate un nombre en devise tunisienne (DT).
 */
function formatDT(value) {
    const num = Number(value || 0);
    return num.toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' DT';
}

/**
 * Formate un grand nombre (1234 -> "1 234").
 */
function formatNumber(value) {
    return Number(value || 0).toLocaleString('fr-FR');
}

/**
 * Formate un pourcentage.
 */
function formatPercent(value) {
    return Number(value || 0).toFixed(1) + ' %';
}

/**
 * Echappe les caracteres HTML pour eviter le XSS.
 */
function escapeHtml(str) {
    return String(str ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

/**
 * Fetch JSON avec gestion d'erreurs centralisee.
 * Si l'API renvoie 401 (non autorise), redirige vers le login.
 */
async function fetchJson(endpoint) {
    const url = endpoint.startsWith('http')
        ? endpoint
        : HELIOS_API_BASE + '/' + endpoint;

    const response = await fetch(url, { credentials: 'same-origin' });

    if (response.status === 401) {
        // Session expiree : on redirige vers le login
        const loginUrl = HELIOS_API_BASE.replace('/backend', '/auth/login.php') + '?timeout=1';
        window.location.href = loginUrl;
        throw new Error('Session expiree');
    }

    if (!response.ok) {
        throw new Error('Erreur HTTP ' + response.status);
    }

    return response.json();
}

/**
 * Affiche un message d'erreur dans un container donne.
 */
function showError(elementId, message) {
    const el = document.getElementById(elementId);
    if (el) {
        el.innerHTML = '<div style="padding:16px;background:#fee2e2;color:#991b1b;border-radius:10px;font-weight:500;">⚠ ' + escapeHtml(message) + '</div>';
    }
}
