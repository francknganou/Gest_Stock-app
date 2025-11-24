<template>
    <div class="mouvement-form">
        <h3>➕ Enregistrer un mouvement de stock</h3>

        <form @submit.prevent="submitMouvement">
            <div>
                <label>Type de mouvement</label>
                <select v-model="form.type">
                    <option value="entree">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
            </div>

            <div>
                <label>Article</label>
                <select v-model="form.article_id">
                    <option v-for="a in articles" :key="a.id" :value="a.id">{{ a.nom }}</option>
                </select>
            </div>

            <div>
                <label>Employé</label>
                <select v-model="form.employe_id">
                    <option v-for="e in employes" :key="e.id" :value="e.id">{{ e.nom }}</option>
                </select>
            </div>

            <div>
                <label>Quantité</label>
                <input type="number" v-model="form.quantite" min="1" required />
            </div>

            <div>
                <label>Date</label>
                <input type="date" v-model="form.date" required />
            </div>

            <button type="submit">💾 Enregistrer</button>
        </form>

        <p v-if="message">{{ message }}</p>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
        form: {
            type: 'entree',
            article_id: '',
            employe_id: '',
            quantite: '',
            date: '',
        },
        articles: [],
        employes: [],
        message: '',
        };
    },
    mounted() {
        axios.get('/api/articles').then(res => this.articles = res.data);
        axios.get('/api/employes').then(res => this.employes = res.data);
    },
    methods: {
        async submitMouvement() {
            try {
                const res = await axios.post('/api/mouvements', this.form);
                this.message = res.data.message;
                this.form = {
                    type: 'entree',
                    article_id: '',
                    employe_id: '',
                    quantite: '',
                    date: '',
                };
            } catch (err) {
                this.message = err.response?.data?.message || 'Erreur lors de l’enregistrement';
            }
        }
    }
    };
</script>

<style scoped>
.mouvement-form {
    padding: 1rem;
    border: 1px solid #ccc;
    border-radius: 8px;
    max-width: 500px;
    margin: 2rem auto;
}
.mouvement-form label {
    display: block;
    margin-top: 1rem;
}
.mouvement-form input,
.mouvement-form select {
    width: 100%;
    padding: 0.5rem;
    margin-top: 0.25rem;
}
.mouvement-form button {
    margin-top: 1rem;
    padding: 0.5rem 1rem;
}
</style>