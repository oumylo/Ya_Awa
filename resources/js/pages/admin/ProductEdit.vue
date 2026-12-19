<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import ProductForm from '@/components/ProductForm/ProductForm.vue';
import { useFetch } from '@/composables/useFetch.js';
import { useNotifications } from '@/composables/notifications.js';
import { useCartStore } from '@/stores/cart.js';
import { useProductsStore } from '@/stores/products.js';

// DEMANDE 13 : modifier un produit avec le même ProductForm
const props = defineProps({
    productId: { type: Number, required: true },
});

const store = useProductsStore();
const cart = useCartStore();
const notifications = useNotifications();
const { data: categories } = useFetch('/api/categories');

onMounted(() => store.load());

const product = computed(() => store.byId(props.productId));

function onSaved(saved) {
    // DEMANDE 24 : un prix modifié ici est repris dans le panier
    cart.syncWithProducts([saved]);
    notifications.success(`${saved.name} a été mis à jour.`);
    router.visit('/admin/produits');
}
</script>

<template>
    <Head title="Modifier un produit" />

    <PagePanel overline="CATALOGUE" :title="product ? `Modifier : ${product.name}` : 'Modifier un produit'">
        <template #actions>
            <Link class="btn secondary" href="/admin/produits">Retour aux produits</Link>
        </template>

        <p v-if="!store.loaded || !categories" class="state"><span class="spinner"></span> Chargement…</p>
        <section v-else-if="!product" class="panel state state-error">
            <h3>Ce produit est introuvable.</h3>
            <Link class="btn" href="/admin/produits">Retour aux produits</Link>
        </section>
        <ProductForm
            v-else
            :product="product"
            :categories="categories"
            @saved="onSaved"
            @cancel="router.visit('/admin/produits')"
        />
    </PagePanel>
</template>
