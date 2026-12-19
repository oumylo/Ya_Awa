<script setup>
import NotificationCenter from '@/components/NotificationCenter/NotificationCenter.vue';
import AppFooter from './AppFooter.vue';
import AppHeader from './AppHeader.vue';

// DEMANDE 11 : le layout public (rôle de PublicLayout) : en-tête, contenu, pied de page
</script>

<template>
    <AppHeader />
    <main id="main-content" tabindex="-1">
        <slot />
    </main>
    <AppFooter />
    <NotificationCenter />
</template>
