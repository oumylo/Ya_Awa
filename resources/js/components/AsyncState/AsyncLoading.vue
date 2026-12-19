<script setup>
// DEMANDE 20 : affiché pendant le chargement d'un composant asynchrone
const props = defineProps({
    label: { type: String, default: 'Chargement du module de statistiques…' },
});
</script>

<template>
    <div class="panel state">
        <span class="spinner" aria-hidden="true"></span>
        <p class="loading-label">{{ label }}</p>
    </div>
</template>
