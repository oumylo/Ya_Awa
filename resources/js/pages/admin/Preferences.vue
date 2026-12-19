<script setup>
import { Head } from '@inertiajs/vue3';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import { useTheme } from '@/composables/useTheme.js';
import { usePreferencesStore } from '@/stores/preferences.js';

// DEMANDE 19 : les préférences sont lues et écrites dans un seul store, sauvegardé automatiquement
const preferences = usePreferencesStore();
const { theme, setTheme } = useTheme();
</script>

<template>
    <Head title="Préférences" />

    <PagePanel overline="MES PRÉFÉRENCES" title="À votre façon." description="Une interface qui s’adapte à vos habitudes.">
        <div class="settings-grid">
            <section class="panel">
                <h2>Votre thème</h2>
                <p class="muted small">Choisissez l’ambiance dans laquelle vous préférez travailler.</p>
                <div class="theme-choices">
                    <label class="theme-option">
                        <input :checked="theme === 'light'" name="theme" type="radio" value="light" @change="setTheme('light')" />
                        <span class="theme-swatch light-swatch"></span>
                        Clair
                    </label>
                    <label class="theme-option">
                        <input :checked="theme === 'dark'" name="theme" type="radio" value="dark" @change="setTheme('dark')" />
                        <span class="theme-swatch dark-swatch"></span>
                        Sombre
                    </label>
                </div>
            </section>
            <section class="panel">
                <h2>Votre affichage</h2>
                <div class="form-grid">
                    <label class="field" for="pref-catalog">
                        Catalogue
                        <select id="pref-catalog" v-model="preferences.catalogView" name="catalogView">
                            <option value="grid">Grille</option>
                            <option value="list">Liste</option>
                        </select>
                    </label>
                    <label class="field" for="pref-orders">
                        Commandes
                        <select id="pref-orders" v-model="preferences.orderView" name="orderView">
                            <option value="table">Tableau</option>
                            <option value="cards">Cartes</option>
                        </select>
                    </label>
                </div>
            </section>
        </div>
        <template #footer>
            Vos choix sont enregistrés dans ce navigateur et retrouvés à la prochaine visite.
        </template>
    </PagePanel>
</template>
