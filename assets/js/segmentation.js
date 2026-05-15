/**
 * ============================================================
 * assets/js/segmentation.js
 * ------------------------------------------------------------
 * Page "Segmentation" : RFM + KMeans (4 clusters)
 *   - 4 cartes de comptage
 *   - Bar chart distribution
 *   - Tableau top 20 clients
 *   - Recommandations par segment
 * ============================================================
 */

let segmentsChartInstance = null;

const SEGMENT_RECOMMENDATIONS = {
    'Dormant':       'Relancer ces clients avec une campagne de reactivation (email, promo personnalisee).',
    'Low Value':     'Encourager la repetition d\'achat via des programmes de fidelite.',
    'Mid Value':     'Up-selling et cross-selling pour augmenter la valeur moyenne.',
    'VIP Inactive':  'Offrir un traitement VIP pour reactiver ces clients a fort potentiel.'
};

function countSegments(segments) {
    const counts = { dormant: 0, lowValue: 0, midValue: 0, vipInactive: 0, total: segments.length };
    segments.forEach(item => {
        const label = String(item.segment_label || '').trim();
        if (label === 'Dormant') counts.dormant++;
        else if (label === 'Low Value') counts.lowValue++;
        else if (label === 'Mid Value') counts.midValue++;
        else if (label === 'VIP Inactive') counts.vipInactive++;
    });
    return counts;
}

function renderSegmentsChart(counts) {
    const canvas = document.getElementById('segmentsChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (segmentsChartInstance) segmentsChartInstance.destroy();

    segmentsChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Dormant', 'Low Value', 'Mid Value', 'VIP Inactive'],
            datasets: [{
                data: [counts.dormant, counts.lowValue, counts.midValue, counts.vipInactive],
                backgroundColor: ['#64748b', '#f59e0b', '#8b5cf6', '#059669'],
                borderRadius: 10,
                maxBarThickness: 80
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { top: 20, right: 10, bottom: 10, left: 10 } },
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    color: '#111827',
                    font: { size: 17, weight: 'bold' },
                    formatter: value => value
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.label + ': ' + formatNumber(ctx.raw) + ' clients'
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#111827', font: { size: 14, weight: 'bold' } },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#111827', font: { size: 13, weight: 'bold' } }
                }
            }
        }
    });
}

function renderSegmentsTable(segments) {
    const tbody = document.getElementById('segmentsTableBody');
    if (!tbody) return;

    const limited = segments.slice(0, 20);
    if (limited.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:20px;color:#9ca3af;">Aucun segment.</td></tr>';
        return;
    }

    tbody.innerHTML = limited.map(item => `
        <tr>
            <td>${escapeHtml(item.customer_name)}</td>
            <td><span class="segment-badge segment-badge-${(item.segment_label || '').toLowerCase().replace(/\s+/g, '-')}">${escapeHtml(item.segment_label)}</span></td>
            <td>${escapeHtml(item.recency)}</td>
            <td>${escapeHtml(item.frequency)}</td>
            <td>${formatDT(item.monetary)}</td>
        </tr>
    `).join('');
}

function renderSegmentRecommendations(counts) {
    const box = document.getElementById('segmentRecommendations');
    if (!box) return;

    box.innerHTML = `
        <div class="recommendation-title">Recommandations par segment</div>
        <ul class="recommendation-actions">
            ${Object.entries(SEGMENT_RECOMMENDATIONS).map(([seg, rec]) => `
                <li><strong>${escapeHtml(seg)}</strong> : ${escapeHtml(rec)}</li>
            `).join('')}
        </ul>
    `;
}

async function loadSegmentation() {
    try {
        const segments = await fetchJson('get_customer_segments.php');
        if (!segments || segments.length === 0) {
            showError('segmentRecommendations', 'Aucune donnee de segmentation.');
            return;
        }

        const counts = countSegments(segments);

        // Cartes de comptage
        document.getElementById('dormantCount').textContent      = formatNumber(counts.dormant);
        document.getElementById('lowValueCount').textContent     = formatNumber(counts.lowValue);
        document.getElementById('midValueCount').textContent     = formatNumber(counts.midValue);
        document.getElementById('vipInactiveCount').textContent  = formatNumber(counts.vipInactive);

        // Chart + Table + Recommandations
        renderSegmentsChart(counts);
        renderSegmentsTable(segments);
        renderSegmentRecommendations(counts);
    } catch (error) {
        console.error('Erreur chargement segmentation:', error);
        showError('segmentRecommendations', 'Erreur : ' + error.message);
    }
}

document.addEventListener('DOMContentLoaded', loadSegmentation);
