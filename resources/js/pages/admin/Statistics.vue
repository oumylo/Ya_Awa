<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, defineAsyncComponent, onMounted } from 'vue';
import AsyncError from '@/components/AsyncState/AsyncError.vue';
import AsyncLoading from '@/components/AsyncState/AsyncLoading.vue';
import Icon from '@/components/Icon/Icon.vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import StatCards from '@/components/StatCards/StatCards.vue';
import { useOrdersStore } from '@/stores/orders.js';
import { useProductsStore } from '@/stores/products.js';

/**
 * DEMANDE 20 : StatisticsPanel n'est téléchargé que quand cette page s'ouvre.
 * Pendant le chargement : AsyncLoading ; en cas d'échec : AsyncError.
 * (Les pages admin elles-mêmes sont déjà chargées à la demande par Inertia.)
 */
const StatisticsPanel = defineAsyncComponent({
    loader: () => import('@/components/StatisticsPanel/StatisticsPanel.vue'),
    loadingComponent: AsyncLoading,
    errorComponent: AsyncError,
    delay: 150,
    timeout: 10000,
});

const products = useProductsStore();
const orders = useOrdersStore();

onMounted(() => {
    products.load();
    orders.load();
});

const loading = computed(() => products.loading || orders.loading);

function refresh() {
    products.load(true);
    orders.load(true);
}
</script>

<template>
    <Head title="Statistiques" />

    <PagePanel overline="TABLEAU DE BORD" title="Les chiffres du quartier." description="Prenez du recul sur les commandes et les produits les plus demandés.">
        <template #actions>
            <button class="btn secondary" data-action="actualiser-statistiques" type="button" :disabled="loading" @click="refresh">
                <Icon name="refresh" />
                Actualiser
            </button>
        </template>

        <StatCards />
        <StatisticsPanel v-if="orders.loaded" />
        <AsyncLoading v-else label="Chargement des commandes…" />
    </PagePanel>
</template>
