<template>
    <div class="export-buttons">
        <h3>📤 Exporter les données</h3>
        <button @click="exportPDF">🧾 Export PDF</button>
        <button @click="exportExcel">📊 Export Excel</button>
    </div>
    <div>
        <h2>📊 Tableau de bord hebdomadaire</h2>

        <div class="filters">
            <select v-model="selectedBoutique">
                <option value="">Toutes les boutiques</option>
                <option v-for="b in boutiques" :key="b.id" :value="b.id">{{ b.nom }}</option>
            </select>

            <select v-model="selectedEmploye">
                <option value="">Tous les employés</option>
                <option v-for="e in employes" :key="e.id" :value="e.id">{{ e.nom }}</option>
            </select>

            <input type="week" v-model="selectedWeek" />
        </div>
        <div class="stock-summary">
            <h3>📦 Stocks actuels</h3>
            <table>
                <thead>
                <tr>
                    <th>Article</th>
                    <th>Stock actuel</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(label, index) in labels" :key="label">
                    <td>{{ label }}</td>
                    <td>{{ stocks_actuels[index] }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        <canvas id="stockChart"></canvas>
    </div>
</template>

<script>
import axios from 'axios';
import Chart from 'chart.js/auto';

export default {
    data() {
        return {
            boutiques: [],
            employes: [],
            selectedBoutique: '',
            selectedEmploye: '',
            selectedWeek: '',
            chart: null,
            stocks_actuels: [],
        };
    },
    mounted() {
        axios.get('/api/user').then(res => {
            this.userRole = res.data.role;
        });
        
        this.fetchFilters();
        this.fetchDashboardData();
    },
    watch: {
        selectedBoutique: 'fetchDashboardData',
        selectedEmploye: 'fetchDashboardData',
        selectedWeek: 'fetchDashboardData',
    },
    methods: {
        exportPDF() {
            const params = new URLSearchParams();
            if (this.selectedBoutique) params.append('boutique_id', this.selectedBoutique);
            if (this.selectedEmploye) params.append('employe_id', this.selectedEmploye);
            if (this.selectedWeek) params.append('week', this.selectedWeek);

            window.open(`/export/pdf?${params.toString()}`, '_blank');
        },

        exportExcel() {
            const params = new URLSearchParams();
            if (this.selectedBoutique) params.append('boutique_id', this.selectedBoutique);
            if (this.selectedEmploye) params.append('employe_id', this.selectedEmploye);
            if (this.selectedWeek) params.append('week', this.selectedWeek);

            window.open(`/export/excel?${params.toString()}`, '_blank');
        },

        async fetchFilters() {
        const [bRes, eRes] = await Promise.all([
            axios.get('/api/boutiques'),
            axios.get('/api/employes'),
        ]);
        this.boutiques = bRes.data;
        this.employes = eRes.data;
        },
        async fetchDashboardData() {
            const res = await axios.get('/api/dashboard', {
                params: {
                    boutique_id: this.selectedBoutique,
                    employe_id: this.selectedEmploye,
                    week: this.selectedWeek,
                },
            });

            const { labels, entrees, sorties } = res.data;

            this.labels = labels;
            this.stocks_actuels = stocks_actuels;

            if (this.chart) this.chart.destroy();

            this.chart = new Chart(document.getElementById('stockChart'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Entrées',
                            data: entrees,
                            backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        },
                        {
                            label: 'Sorties',
                            data: sorties,
                            backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        },
                    ],
                },
            });
        },
    },
};
</script>