/**
 * ============================================================
 * assets/js/overview.js
 * ------------------------------------------------------------
 * Logique de la page "Vue d'ensemble" :
 *   - Chargement des KPI
 *   - Chart d'apercu (bar chart Produits/Clients/Commandes)
 *   - Resume & Insights
 *   - Points Forts (top produit, top revenu, meilleur client)
 * ============================================================
 */

let overviewChartInstance = null;

function buildInsights(kpis, topProducts, revenueProducts, bestCustomer) {
    const topProduct = topProducts?.[0];
    const highestRevenue = revenueProducts?.[0];
    const avgOrderValue = Number(kpis.total_orders) > 0
        ? Number(kpis.total_revenue) / Number(kpis.total_orders)
        : 0;

    return `
        <div>Le produit le plus vendu est <strong>${escapeHtml(topProduct?.name || '-')}</strong> avec <strong>${escapeHtml(topProduct?.total_sold || 0)}</strong> ventes.</div>
        <div>Le produit à plus haut revenu est <strong>${escapeHtml(highestRevenue?.name || '-')}</strong> avec <strong>${formatDT(highestRevenue?.total_revenue || 0)}</strong>.</div>
        <div>Le meilleur client est <strong>${escapeHtml(bestCustomer?.name || '-')}</strong> avec un total dépensé de <strong>${formatDT(bestCustomer?.total_spent || 0)}</strong>.</div>
        <div>La plateforme gère actuellement <strong>${formatNumber(kpis.total_products)}</strong> produits, <strong>${formatNumber(kpis.total_customers)}</strong> clients, et <strong>${formatNumber(kpis.total_orders)}</strong> commandes.</div>
        <div>Le chiffre d'affaires total généré est de <strong>${formatDT(kpis.total_revenue)}</strong>.</div>
        <div>La valeur moyenne des commandes est de <strong>${formatDT(avgOrderValue)}</strong>.</div>
    `;
}

function renderOverviewChart(kpis) {
    const canvas = document.getElementById('overviewChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (overviewChartInstance) overviewChartInstance.destroy();

    overviewChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Produits', 'Clients', 'Commandes'],
            datasets: [{
                data: [
                    Number(kpis.total_products),
                    Number(kpis.total_customers),
                    Number(kpis.total_orders)
                ],
                backgroundColor: ['#f4c414', '#f58220', '#8d98aa'],
                borderRadius: 10,
                maxBarThickness: 80
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 25, right: 20, bottom: 10, left: 20 } },
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'end',
                    offset: -4,
                    color: '#111827',
                    font: { size: 16, weight: 'bold' },
                    formatter: value => formatNumber(value)
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 13, weight: '600' } } },
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 12 } } }
            }
        }
    });
}

async function loadOverview() {
    try {
        // Chargement parallele de toutes les donnees
        const [kpis, topProducts, revenueProducts, bestCustomer] = await Promise.all([
            fetchJson('get_kpis.php'),
            fetchJson('get_top_products.php'),
            fetchJson('get_revenue_products.php'),
            fetchJson('get_best_customer.php')
        ]);

        // --- KPI Cards ---
        document.getElementById('totalProducts').textContent  = formatNumber(kpis.total_products);
        document.getElementById('totalCustomers').textContent = formatNumber(kpis.total_customers);
        document.getElementById('totalOrders').textContent    = formatNumber(kpis.total_orders);
        document.getElementById('totalRevenue').textContent   = formatDT(kpis.total_revenue);

        // --- Apercu Chart + Revenue Highlight ---
        renderOverviewChart(kpis);
        document.getElementById('revenueHighlight').textContent = formatDT(kpis.total_revenue);

        // --- Resume ---
        document.getElementById('summaryProducts').textContent  = formatNumber(kpis.total_products);
        document.getElementById('summaryCustomers').textContent = formatNumber(kpis.total_customers);
        document.getElementById('summaryOrders').textContent    = formatNumber(kpis.total_orders);
        document.getElementById('summaryRevenue').textContent   = formatDT(kpis.total_revenue);

        // --- Insights ---
        document.getElementById('insightsBox').innerHTML = buildInsights(kpis, topProducts, revenueProducts, bestCustomer);

        // --- Points Forts ---
        const topProduct = topProducts?.[0];
        const topRevenue = revenueProducts?.[0];

        if (topProduct) {
            document.getElementById('topProductLabel').textContent = 'Produit le Plus Vendu: ' + (topProduct.name || '-');
            document.getElementById('topProductSold').textContent  = 'Vendu: ' + formatNumber(topProduct.total_sold || 0);
        }
        if (topRevenue) {
            document.getElementById('topRevenueProductLabel').textContent = 'Produit à Plus Haut Revenu: ' + (topRevenue.name || '-');
            document.getElementById('topRevenueProductValue').textContent = formatDT(topRevenue.total_revenue || 0);
        }
        if (bestCustomer) {
            document.getElementById('bestCustomerLabel').textContent = 'Meilleur Client: ' + (bestCustomer.name || '-');
            document.getElementById('bestCustomerSpent').textContent = 'Dépensé: ' + formatDT(bestCustomer.total_spent || 0);
        }

    } catch (error) {
        console.error('Erreur chargement overview:', error);
        showError('insightsBox', 'Erreur lors du chargement des donnees : ' + error.message);
    }
}

// Lancement au chargement de la page
document.addEventListener('DOMContentLoaded', loadOverview);
