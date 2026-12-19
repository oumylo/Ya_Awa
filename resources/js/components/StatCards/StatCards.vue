<script setup>
import { computed } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import { useOrdersStore } from '@/stores/orders.js';
import { useProductsStore } from '@/stores/products.js';
import { money } from '@/utils/domain.js';

// DEMANDE 21 : les cartes sont calculées depuis les stores, jamais écrites en dur
const products = useProductsStore();
const orders = useOrdersStore();

const cards = computed(() => [
    {
        label: 'Produits actifs',
        icon: 'shop',
        value: products.activeProducts.length,
        hint: 'Le catalogue de la boutique',
    },
    {
        label: 'Produits en rupture',
        icon: 'alert',
        value: products.activeProducts.filter((product) => product.stock === 0).length,
        hint: 'Parmi les produits actifs',
    },
    {
        label: 'Commandes en attente',
        icon: 'clock',
        value: orders.pendingOrders.length,
        hint: 'À traiter en priorité',
    },
    {
        label: 'Commandes terminées',
        icon: 'check',
        value: money(orders.items
            .filter((order) => order.status === 'TERMINEE')
            .reduce((sum, order) => sum + order.total, 0)),
        hint: 'Valeur cumulée, livraison comprise',
    },
]);
</script>

<template>
    <div class="stat-grid">
        <article v-for="card in cards" :key="card.label" class="stat-card">
            <div>
                {{ card.label }}
                <Icon :name="card.icon" :size="18" />
            </div>
            <strong>{{ card.value }}</strong>
            <small>{{ card.hint }}</small>
        </article>
    </div>
</template>
