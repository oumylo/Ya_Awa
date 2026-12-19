<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import ProductForm from '@/components/ProductForm/ProductForm.vue';
import { useFetch } from '@/composables/useFetch.js';
import { useNotifications } from '@/composables/notifications.js';

// DEMANDE 12 : ajouter un produit
const notifications = useNotifications();
const { data: categories } = useFetch('/api/categories');

function onSaved(product) {
    notifications.success(`${product.name} a été ajouté.`);
    router.visit('/admin/produits');
}
</script>

<template>
    <Head title="Ajouter un produit" />

    <PagePanel overline="CATALOGUE" title="Ajouter un produit" description="Une même structure de formulaire pour créer et modifier.">
        <template #actions>
            <Link class="btn secondary" href="/admin/produits">Retour aux produits</Link>
        </template>
        <ProductForm v-if="categories" :categories="categories" @saved="onSaved" @cancel="router.visit('/admin/produits')" />
        <p v-else class="state"><span class="spinner"></span> Chargement…</p>
    </PagePanel>
</template>
