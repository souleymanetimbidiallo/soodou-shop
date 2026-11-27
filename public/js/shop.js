// Soodou Shop : petites interactions de la boutique (sans dépendance).
document.addEventListener('DOMContentLoaded', () => {

    // Boutons + / − des champs quantité
    document.querySelectorAll('.qty-input').forEach((box) => {
        const input = box.querySelector('input');
        box.querySelectorAll('[data-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const min = parseInt(input.min || '1', 10);
                const max = parseInt(input.max || '99', 10);
                const value = Math.min(max, Math.max(min, (parseInt(input.value, 10) || min) + parseInt(btn.dataset.step, 10)));
                if (String(value) !== input.value) {
                    input.value = value;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        });
    });

    // Envoi automatique des formulaires marqués data-autosubmit (filtres, quantités du panier)
    document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
        let timer;
        form.addEventListener('change', (event) => {
            if (event.target.matches('input[type=number]')) {
                clearTimeout(timer);
                timer = setTimeout(() => form.requestSubmit(), 500);
            } else {
                form.requestSubmit();
            }
        });
    });

    // Désactive les boutons après envoi pour éviter les doubles commandes
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type=submit]').forEach((btn) => {
                btn.disabled = true;
                btn.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>');
            });
        });
    });
});
