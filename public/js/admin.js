// Soodou Shop : scripts du back-office.
document.addEventListener('DOMContentLoaded', () => {

    // Confirmation avant les actions destructrices
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    // Envoi automatique des filtres
    document.querySelectorAll('form[data-autosubmit]').forEach((form) => {
        form.querySelectorAll('select').forEach((select) => select.addEventListener('change', () => form.requestSubmit()));
    });

    // Aperçu de la photo produit avant envoi
    const photoInput = document.querySelector('input[type=file][name=photo]');
    const preview = document.getElementById('photo-preview');
    if (photoInput && preview) {
        photoInput.addEventListener('change', () => {
            const [file] = photoInput.files;
            if (file) preview.src = URL.createObjectURL(file);
        });
    }

    if (!window.Chart) return;

    // Graphiques du tableau de bord : les données sont fournies en JSON par la page
    const read = (id) => JSON.parse(document.getElementById(id)?.textContent || 'null');
    const euro = (v) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(v);
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = '#64748b';
    Chart.defaults.animation.duration = 500;

    const monthly = read('data-monthly');
    const revenueCanvas = document.getElementById('chart-revenue');
    if (monthly && revenueCanvas) {
        const ctx = revenueCanvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(225, 29, 72, .25)');
        gradient.addColorStop(1, 'rgba(225, 29, 72, 0)');
        new Chart(revenueCanvas, {
            data: {
                labels: monthly.map((m) => m.label),
                datasets: [
                    {
                        type: 'line', label: "Chiffre d'affaires", data: monthly.map((m) => m.ca), yAxisID: 'y', order: 0,
                        borderColor: '#e11d48', backgroundColor: gradient, fill: true, tension: .35,
                        pointRadius: 3, pointBackgroundColor: '#e11d48', borderWidth: 2.5,
                    },
                    {
                        type: 'bar', label: 'Commandes', data: monthly.map((m) => m.commandes), yAxisID: 'y1', order: 1,
                        backgroundColor: '#e2e8f0', borderRadius: 6, maxBarThickness: 28,
                    },
                ],
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                    tooltip: { callbacks: { label: (c) => c.dataset.yAxisID === 'y' ? ` ${euro(c.parsed.y)}` : ` ${c.parsed.y} commande(s)` } },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { callback: (v) => euro(v) }, grid: { color: '#f1f5f9' } },
                    y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } },
                },
            },
        });
    }

    const categories = read('data-categories');
    const categoryCanvas = document.getElementById('chart-categories');
    if (categories && categoryCanvas) {
        new Chart(categoryCanvas, {
            type: 'doughnut',
            data: {
                labels: categories.map((c) => c.titre),
                datasets: [{
                    data: categories.map((c) => Number(c.ca)),
                    backgroundColor: ['#e11d48', '#0f172a', '#64748b', '#fb7185', '#cbd5e1'],
                    borderWidth: 0, hoverOffset: 6,
                }],
            },
            options: {
                maintainAspectRatio: false, cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } },
                    tooltip: { callbacks: { label: (c) => ` ${c.label} : ${euro(c.parsed)}` } },
                },
            },
        });
    }
});
