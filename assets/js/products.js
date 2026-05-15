/**
 * ============================================================
 * assets/js/products.js
 * ------------------------------------------------------------
 * Page "Top Produits" : doughnut chart + legende
 * ============================================================
 */

let topProductsChartInstance = null;

const PRODUCT_COLORS = ['#f4c414', '#f58220', '#8d98aa', '#9b6cff', '#34d399'];

function renderTopProductsChart(topProducts) {
    const canvas = document.getElementById('topProductsChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (topProductsChartInstance) topProductsChartInstance.destroy();

    const labels = topProducts.map(p => p.name);
    const data   = topProducts.map(p => Number(p.total_sold));

    topProductsChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: PRODUCT_COLORS,
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: { display: false },
                datalabels: {
                    color: '#fff',
                    font: { weight: 'bold', size: 14 },
                    formatter: value => formatNumber(value)
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.label + ' : ' + formatNumber(ctx.parsed) + ' ventes'
                    }
                }
            }
        }
    });
}

function renderTopProductsLegend(topProducts) {
    const box = document.getElementById('topProductsLegend');
    if (!box) return;

    box.innerHTML = topProducts.map((p, i) => `
        <div class="legend-item">
            <span class="legend-color" style="background:${PRODUCT_COLORS[i % PRODUCT_COLORS.length]}"></span>
            <span class="legend-label">${escapeHtml(p.name)}</span>
            <span class="legend-value">${formatNumber(p.total_sold)} ventes</span>
        </div>
    `).join('');
}

async function loadProducts() {
    try {
        const topProducts = await fetchJson('get_top_products.php');
        if (!topProducts || topProducts.length === 0) {
            showError('topProductsLegend', 'Aucun produit a afficher.');
            return;
        }
        renderTopProductsChart(topProducts);
        renderTopProductsLegend(topProducts);
    } catch (error) {
        console.error('Erreur chargement products:', error);
        showError('topProductsLegend', 'Erreur : ' + error.message);
    }
}

document.addEventListener('DOMContentLoaded', loadProducts);
