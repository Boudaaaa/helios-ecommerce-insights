/**
 * ============================================================
 * assets/js/orders.js
 * ------------------------------------------------------------
 * Page "Commandes" : tableau des 30 premieres lignes
 * ============================================================
 */

function renderOrdersTable(orders) {
    const tbody = document.getElementById('ordersTableBody');
    if (!tbody) return;

    if (!orders || orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:#9ca3af;">Aucune commande.</td></tr>';
        return;
    }

    const rows = orders.slice(0, 30);
    tbody.innerHTML = rows.map(o => `
        <tr>
            <td>${escapeHtml(o.order_id)}</td>
            <td>${escapeHtml(o.customer_name)}</td>
            <td>${escapeHtml(o.product_name)}</td>
            <td>${formatNumber(o.quantity)}</td>
            <td>${formatDT(o.unit_price)}</td>
            <td>${formatDT(o.subtotal)}</td>
        </tr>
    `).join('');
}

async function loadOrders() {
    try {
        const orders = await fetchJson('get_orders.php');
        renderOrdersTable(orders);
    } catch (error) {
        console.error('Erreur chargement orders:', error);
        const tbody = document.getElementById('ordersTableBody');
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:20px;color:#dc2626;">Erreur : ' + escapeHtml(error.message) + '</td></tr>';
        }
    }
}

document.addEventListener('DOMContentLoaded', loadOrders);
