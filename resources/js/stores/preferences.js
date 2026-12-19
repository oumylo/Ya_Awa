import { defineStore } from 'pinia';
import { ref, watch } from 'vue';

const STORAGE_KEY = 'teranga-preferences';

function readSaved() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
    } catch {
        return {};
    }
}

// DEMANDES 15 / 19 : une seule source pour le thème et les modes d'affichage
export const usePreferencesStore = defineStore('preferences', () => {
    const saved = typeof window !== 'undefined' ? readSaved() : {};

    const theme = ref(saved.theme === 'dark' ? 'dark' : 'light');
    const catalogView = ref(saved.catalogView === 'list' ? 'list' : 'grid');
    const orderView = ref(saved.orderView === 'cards' ? 'cards' : 'table');

    // Le watcher enregistre chaque changement dans le navigateur
    watch([theme, catalogView, orderView], () => {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({
            theme: theme.value,
            catalogView: catalogView.value,
            orderView: orderView.value,
        }));
    });

    return { theme, catalogView, orderView };
});
