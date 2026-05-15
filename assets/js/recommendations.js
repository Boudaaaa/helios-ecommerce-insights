/**
 * ============================================================
 * assets/js/recommendations.js
 * ------------------------------------------------------------
 * Page "Recommandations ML" :
 *   - Timing statistique vs ML predit (jour/heure)
 *   - Top produits a promouvoir
 *   - Actions recommandees
 * ============================================================
 */

function parseRecommendationItems(rawText) {
    if (!rawText) return [];
    return rawText
        .split(/\s*;\s*/)
        .map(item => item.trim())
        .filter(Boolean);
}

function parseTopProduct(rawText) {
    const match = rawText.match(/^(.*)\s*\(([^)]+)\)\s*-\s*([0-9.,]+)\s*€$/);
    if (match) {
        return {
            name: match[1].trim(),
            reference: match[2].trim(),
            price: match[3].trim() + ' €'
        };
    }
    return { name: rawText, reference: '-', price: '-' };
}

function renderRecommendations(recommendations) {
    // --- Timings ---
    document.getElementById('statBestDay').textContent = recommendations.best_day || '-';
    document.getElementById('statBestHour').textContent = recommendations.best_hour !== undefined
        ? String(recommendations.best_hour).padStart(2, '0') + ':00'
        : '-';
    document.getElementById('statBestCombo').textContent = recommendations.best_day_hour || '-';

    document.getElementById('mlBestDay').textContent = recommendations.ml_predicted_best_day || '-';
    document.getElementById('mlBestHour').textContent = recommendations.ml_predicted_best_hour !== undefined
        ? String(recommendations.ml_predicted_best_hour).padStart(2, '0') + ':00'
        : '-';
    document.getElementById('mlPredictedRevenue').textContent = recommendations.ml_predicted_revenue !== undefined
        ? formatDT(recommendations.ml_predicted_revenue)
        : '-';

    // --- Produits & actions ---
    const productsContainer = document.getElementById('recoTopProductsItems');
    const actionsContainer  = document.getElementById('recoProductsActions');
    const actionsSection    = document.getElementById('recoProductsNoteList');

    productsContainer.innerHTML = '';
    actionsContainer.innerHTML  = '';
    actionsSection.style.display = '';

    // Mode "products" (donnees structurees)
    if (Array.isArray(recommendations.products) && recommendations.products.length > 0) {
        productsContainer.innerHTML = recommendations.products.map(product => `
            <div class="recommendation-card">
                <div class="recommendation-card-title">${escapeHtml(product.name)}</div>
                <div class="recommendation-card-meta">
                    <div>Réf : <strong>${escapeHtml(product.reference || '-')}</strong></div>
                    <div>Revenu : <strong>${escapeHtml(formatDT(product.revenue || 0))}</strong></div>
                </div>
                <div class="recommendation-card-meta">
                    <div>Quantité : <strong>${escapeHtml(String(product.quantity || '-'))}</strong></div>
                    <div>Commandes : <strong>${escapeHtml(String(product.order_count || '-'))}</strong></div>
                </div>
                <div class="recommendation-card-footer">
                    <span class="recommendation-badge">${escapeHtml(product.trend || '-')}</span>
                    <span class="recommendation-reason">${escapeHtml(product.reason || '-')}</span>
                </div>
            </div>
        `).join('');
        actionsSection.style.display = 'none';
        return;
    }

    // Mode "fallback" (chaines de caracteres)
    const productItems = parseRecommendationItems(recommendations.top_products);
    const actionItems  = parseRecommendationItems(recommendations.product_recommendations);

    if (productItems.length === 0) {
        productsContainer.innerHTML = '<div class="recommendation-empty">Aucune recommandation produit disponible.</div>';
    } else {
        productsContainer.innerHTML = productItems.map(item => {
            const product = parseTopProduct(item);
            return `
                <div class="recommendation-card">
                    <div class="recommendation-card-title">${escapeHtml(product.name)}</div>
                    <div class="recommendation-card-meta">
                        <div>Réf : <strong>${escapeHtml(product.reference)}</strong></div>
                        <div>Prix : <strong>${escapeHtml(product.price)}</strong></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    if (actionItems.length === 0) {
        actionsContainer.innerHTML = '<li class="recommendation-empty">Aucune action recommandée disponible.</li>';
    } else {
        actionsContainer.innerHTML = actionItems.map(item => `<li>${escapeHtml(item)}</li>`).join('');
    }
}

async function loadRecommendations() {
    try {
        const recommendations = await fetchJson('get_campaign_recommendations.php');
        renderRecommendations(recommendations);
    } catch (error) {
        console.error('Erreur chargement recommandations:', error);
        const productsContainer = document.getElementById('recoTopProductsItems');
        if (productsContainer) {
            productsContainer.innerHTML = '<div class="recommendation-empty" style="color:#dc2626;">Erreur : ' + escapeHtml(error.message) + '</div>';
        }
    }
}

document.addEventListener('DOMContentLoaded', loadRecommendations);
