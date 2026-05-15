/**
 * ============================================================
 * assets/js/revenue.js
 * ------------------------------------------------------------
 * Page "Chiffre d'Affaires" : bar chart top 6 produits
 * ============================================================
 */

let revenueChartInstance = null;

function renderRevenueChart(revenueProducts) {
    const canvas = document.getElementById('revenueChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (revenueChartInstance) revenueChartInstance.destroy();

    const top6 = revenueProducts.slice(0, 6);

    revenueChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: top6.map(p => p.name),
            datasets: [{
                label: 'Revenue (DT)',
                data: top6.map(p => Number(p.total_revenue)),
                backgroundColor: '#60a5fa',
                borderRadius: 10,
                maxBarThickness: 70
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 25, right: 15, bottom: 15, left: 15 } },
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    color: '#111827',
                    font: { size: 14, weight: 'bold' },
                    formatter: value => Math.round(Number(value)) + ' DT'
                },
                tooltip: {
                    callbacks: {
                        label: ctx => 'Revenue : ' + formatDT(ctx.raw)
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        maxRotation: 0,
                        minRotation: 0,
                        font: { size: 13, weight: 'bold' },
                        callback: function (value) {
                            const label = this.getLabelForValue(value);
                            return label.length > 18 ? label.substring(0, 18) + '...' : label;
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: { font: { size: 13 } }
                }
            }
        }
    });
}

async function loadRevenue() {
    try {
        const revenueProducts = await fetchJson('get_revenue_products.php');
        if (!revenueProducts || revenueProducts.length === 0) return;
        renderRevenueChart(revenueProducts);
    } catch (error) {
        console.error('Erreur chargement revenue:', error);
    }
}

document.addEventListener('DOMContentLoaded', loadRevenue);
