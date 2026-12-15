<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    genres: { type: Array, default: () => [] },
    actif: { type: String, default: '' },
    complet: { type: Boolean, default: false },
    tous: { type: String, default: '/programmation' },
});

const choisi = ref(props.actif || '');

function appliquer() {
    document.querySelectorAll('[data-film]').forEach((carte) => {
        const genre = carte.getAttribute('data-genre') || '';
        carte.hidden = choisi.value !== '' && genre !== choisi.value;
    });
}

function choisir(titre, event) {
    if (!props.complet) {
        return;
    }

    event.preventDefault();
    choisi.value = titre;
    appliquer();
}

onMounted(() => {
    if (props.complet) {
        appliquer();
    }
});
</script>

<template>
    <div class="flex flex-wrap justify-center gap-3" role="group" aria-label="Filtrer par genre">
        <a v-for="genre in genres"
            :key="genre.title"
            :href="genre.href"
            class="rounded-full border px-5 py-2 text-sm font-medium"
            :class="choisi === genre.title ? 'border-noir bg-noir text-white' : 'border-gris_pale bg-white text-noir'"
            :aria-current="choisi === genre.title ? 'true' : undefined"
            @click="choisir(genre.title, $event)">
            {{ genre.title }}
        </a>

        <a :href="tous"
            class="rounded-full border px-5 py-2 text-sm font-medium"
            :class="choisi === '' ? 'border-noir bg-noir text-white' : 'border-gris_pale bg-white text-noir'"
            :aria-current="choisi === '' ? 'true' : undefined"
            @click="choisir('', $event)">
            Tous
        </a>
    </div>
</template>
