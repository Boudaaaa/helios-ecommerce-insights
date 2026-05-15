/**
 * ============================================================
 * assets/js/cohorts.js
 * ------------------------------------------------------------
 * Page "Cohortes" : bar chart 12 derniers mois + table
 * ============================================================
 */

let cohortChartInstance = null;

function renderCohortChart(cohorts) {
    const canvas = document.getElementById('cohortChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (cohortChartInstance) cohortChartInstance.destroy();

    // On garde uniquement les cohortes index=0 (nouveaux clients), 12 derniers mois
    const cohortZero = cohorts
        .filter(item => String(item.cohort_index) === '0')
        .sort((a, b) => a.cohort_month.localeCompare(b.cohort_month))
        .slice(-12);

    const labels = cohortZero.map(item => item.cohort_month);
    const values = cohortZero.map(item => Number(item.customer_count));

    cohortChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nouveaux clients',
                data: values,
                backgroundColor: '#60a5fa',
                borderRadius: 8,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.label + ' : ' + formatNumber(ctx.raw) + ' clients'
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#111827', font: { size: 12, weight: 'bold' } },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#111827', font: { size: 12 } }
                }
            }
        }
    });
}

function renderCohortTable(cohorts) {
    const tbody = document.getElementById('cohortTableBody');
    if (!tbody) return;

    const limited = cohorts.slice(-20);
    if (limited.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:#9ca3af;">Aucune cohorte.</td></tr>';
        return;
    }

    tbody.innerHTML = limited.map(item => `
        <tr>
            <td>${escapeHtml(item.cohort_month)}</td>
            <td>${escapeHtml(item.cohort_index)}</td>
            <td>${formatNumber(item.customer_count)}</td>
        </tr>
    `).join('');
}

async function loadCohorts() {
    try {
        const cohorts = await fetchJson('get_customer_cohorts.php');
        if (!cohorts || cohorts.length === 0) {
            const tbody = document.getElementById('cohortTableBody');
            if (tbody) tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:#9ca3af;">Aucune donnee.</td></tr>';
            return;
        }
        renderCohortChart(cohorts);
        renderCohortTable(cohorts);
    } catch (error) {
        console.error('Erreur chargement cohortes:', error);
    }
}

document.addEventListener('DOMContentLoaded', loadCohorts);
