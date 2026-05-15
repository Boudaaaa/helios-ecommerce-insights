/**
 * ============================================================
 * assets/js/profile.js
 * ------------------------------------------------------------
 * Validation cote client du formulaire de mot de passe
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', () => {
    const newPwd = document.getElementById('newPassword');
    const confirmPwd = document.getElementById('confirmPassword');
    const matchEl = document.getElementById('passwordMatch');
    const form = document.getElementById('passwordForm');

    function checkMatch() {
        if (!confirmPwd.value) {
            matchEl.textContent = '';
            matchEl.style.color = '';
            return;
        }
        if (newPwd.value === confirmPwd.value) {
            matchEl.textContent = '✓ Les mots de passe correspondent';
            matchEl.style.color = '#059669';
        } else {
            matchEl.textContent = '✗ Les mots de passe ne correspondent pas';
            matchEl.style.color = '#dc2626';
        }
    }

    if (newPwd && confirmPwd) {
        newPwd.addEventListener('input', checkMatch);
        confirmPwd.addEventListener('input', checkMatch);
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            if (newPwd.value !== confirmPwd.value) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas.');
            }
        });
    }
});
