<script setup>
import { computed } from 'vue';
import { useOrdersStore } from '@/stores/orders.js';
import { STATUS_LABELS } from '@/utils/orders.js';

/**
 * DEMANDES 20 / 21 : ce composant est chargé à la demande (defineAsyncComponent).
 * Il calcule les 5 produits les plus commandés et la répartition des statuts.
 */
const orders = useOrdersStore();

// Quantités cumulées des commandes non annulées
const topProducts = computed(() => {
    const totals = {};

    for (const order of orders.items) {
        if (order.status === 'ANNULEE') {
            continue;
        }
        for (const item of order.items) {
            totals[item.product_id] ??= { name: item.name, quantity: 0 };
            totals[item.product_id].quantity += item.quantity;
        }
    }

    return Object.values(totals)
        .sort((a, b) => b.quantity - a.quantity || a.name.localeCompare(b.name, 'fr'))
        .slice(0, 5);
});

const maxQuantity = computed(() => Math.max(1, ...topProducts.value.map((product) => product.quantity)));

const byStatus = computed(() => {
    return Object.entries(STATUS_LABELS).map(([status, label]) => ({
        status,
        label,
        count: orders.items.filter((order) => order.status === status).length,
    }));
});

const maxCount = computed(() => Math.max(1, ...byStatus.value.map((row) => row.count)));
</script>

<template>
    <div class="dashboard-columns mt">
        <section class="panel">
            <p class="overline">LES FAVORIS DU QUARTIER</p>
            <h2>Les cinq produits les plus commandés</h2>
            <p class="muted small">Quantités des commandes non annulées.</p>
            <p v-if="!topProducts.length" class="state">Aucune commande pour le moment.</p>
            <div v-for="(product, index) in topProducts" :key="product.name" class="ranking-row">
                <span class="ranking-number">{{ String(index + 1).padStart(2, '0') }}</span>
                <div>
                    {{ product.name }}
                    <div class="ranking-track">
                        <span :style="{ width: (product.quantity / maxQuantity) * 100 + '%' }"></span>
                    </div>
                </div>
                <b>{{ product.quantity }} unité(s)</b>
            </div>
        </section>
        <section class="panel">
            <p class="overline">OÙ EN SONT LES COMMANDES ?</p>
            <h2>Répartition par statut</h2>
            <p class="muted small">{{ orders.items.length }} commande(s).</p>
            <div v-for="row in byStatus" :key="row.status" class="ranking-row">
                <div>
                    {{ row.label }}
                    <div class="ranking-track">
                        <span :style="{ width: (row.count / maxCount) * 100 + '%' }"></span>
                    </div>
                </div>
                <b>{{ row.count }}</b>
            </div>
        </section>
    </div>
</template>
