/**
 * ============================================================
 * assets/js/users.js
 * ------------------------------------------------------------
 * Recherche en temps reel dans le tableau des utilisateurs
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('usersSearch');
    const table = document.getElementById('usersTable');
    if (!searchInput || !table) return;

    const rows = table.querySelectorAll('tbody tr');

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const searchData = row.dataset.search || '';
            const match = term === '' || searchData.includes(term);
            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });
    });
});
