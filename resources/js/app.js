import './bootstrap';
import { createApp } from 'vue';
import FiltreHoraire from './components/FiltreHoraire.vue';

const el = document.getElementById('filtre-horaire');

if (el) {
    createApp(FiltreHoraire, {
        genres: JSON.parse(el.dataset.genres || '[]'),
        actif: el.dataset.actif || '',
        complet: el.dataset.complet === '1',
        tous: el.dataset.tous || '/programmation',
    }).mount(el);
}
