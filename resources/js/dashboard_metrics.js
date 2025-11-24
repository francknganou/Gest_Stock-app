    const KPIPalette = {
        up:   '#16a34a', // vert
        down: '#dc2626', // rouge
        flat: '#ca8a04', // jaune
        zero: '#111827'  // noir
    };

    let prevKpis = null;
    let weeklyChart = null;
    let pieChart = null;

    async function fetchMetrics() {
        const res = await fetch("{{ route('dashboard.metrics') }}", { cache: 'no-store' });
        if (!res.ok) return;
        const data = await res.json();

        // 1) KPIs + couleurs dynamiques
        updateKPIs(data.kpis);

        // 2) Flux hebdomadaires (variation réelle)
        renderWeeklyFlux(data.weekly_flux);

        // 3) Camembert Inventaires en %
        renderInventoryPie(data.inventory_pie);

        // 4) Top 10 (ordre croissant)
        renderTop10(data.top10);
    }

    function updateKPIs(kpis) {
        const els = document.querySelectorAll('.kpi-value');
        const otherChanged = prevKpis ? Object.keys(kpis).some(k => kpis[k] !== prevKpis[k]) : false;

        els.forEach(span => {
            const key = span.dataset.kpi;
            const newVal = kpis[key] ?? 0;

            // Couleur selon variation
            let color = KPIPalette.zero;
            if (newVal === 0) {
                color = KPIPalette.zero;
            } else if (prevKpis && prevKpis[key] !== undefined) {
                if (newVal > prevKpis[key]) color = KPIPalette.up;
                else if (newVal < prevKpis[key]) color = KPIPalette.down;
                else color = otherChanged ? KPIPalette.flat : span.style.color || '#111827';
            } else {
                // première charge : pas de comparaison -> couleur par défaut
                color = '#111827';
            }

            span.style.color = color;
            span.textContent = newVal.toLocaleString();
        });

        prevKpis = kpis;
    }

    function renderWeeklyFlux(weekly) {
        const ctx = document.getElementById('weeklyFlux').getContext('2d');

        const cfg = {
            type: 'line',
            data: {
                labels: weekly.labels,
                datasets: [
                    {
                        label: 'Entrées',
                        data: weekly.entries,
                        tension: 0.3
                    },
                    {
                        label: 'Sorties',
                        data: weekly.exits,
                        tension: 0.3
                    },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            afterBody: (items) => {
                                // Variation jour/jour pour le point survolé
                                const item = items[0];
                                const idx = item.dataIndex;
                                const dsIdx = item.datasetIndex;
                                const arr = dsIdx === 0 ? weekly.entries : weekly.exits;
                                if (idx === 0) return '';
                                const d = arr[idx] - arr[idx-1];
                                const sign = d > 0 ? '↑' : (d < 0 ? '↓' : '→');
                                return `Variation: ${sign} ${d}`;
                            }
                        }
                    },
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision:0 } }
                }
            }
        };

        if (weeklyChart) weeklyChart.destroy();
        weeklyChart = new Chart(ctx, cfg);
    }

    function renderInventoryPie(pie) {
        const ctx = document.getElementById('inventoryPie').getContext('2d');

        const cfg = {
            type: 'pie',
            data: {
                labels: pie.labels,
                datasets: [{
                    data: pie.data
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: ${ctx.raw}%`
                        }
                    },
                    legend: { position: 'bottom' }
                }
            }
        };

        if (pieChart) pieChart.destroy();
        pieChart = new Chart(ctx, cfg);
    }

    function renderTop10(rows) {
        const ul = document.getElementById('top10List');
        ul.innerHTML = '';
        if (!rows || rows.length === 0) {
            ul.innerHTML = '<li class="text-sm text-gray-400">Aucune vente sur la période</li>';
            return;
        }
        rows.forEach(r => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between text-sm';
            li.innerHTML = `
                <span class="truncate pr-2">${r.article}</span>
                <span class="font-semibold">${r.percent}%</span>
            `;
            ul.appendChild(li);
        });
    }

    // Auto-refresh : toutes les 10s
    const REFRESH_MS = 10000;
    fetchMetrics();
    setInterval(fetchMetrics, REFRESH_MS);

    // Hook facultatif : émettre window.dispatchEvent(new Event('metrics:refresh')) après un mouvement réussi
    window.addEventListener('metrics:refresh', fetchMetrics);