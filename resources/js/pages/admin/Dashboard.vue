<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import StatCards from '@/components/StatCards/StatCards.vue';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { useOrdersStore } from '@/stores/orders.js';
import { useProductsStore } from '@/stores/products.js';
import { money } from '@/utils/domain.js';

// DEMANDES 11 / 21 : la vue d'ensemble, calculée depuis les stores
const products = useProductsStore();
const orders = useOrdersStore();

onMounted(() => {
    products.load();
    orders.load();
});

function refresh() {
    products.load(true);
    orders.load(true);
}

const latestOrders = computed(() => orders.items.slice(0, 5));
const loading = computed(() => products.loading || orders.loading);
const failed = computed(() => products.error || orders.error);
</script>

<template>
    <Head title="Espace Awa" />

    <PagePanel overline="LA BOUTIQUE AU QUOTIDIEN" title="Une belle journée commence." description="Bienvenue dans votre boutique, Awa.">
        <template #actions>
            <button class="btn secondary" data-action="actualiser-dashboard" type="button" :disabled="loading" @click="refresh">
                <Icon name="refresh" />
                {{ loading ? 'Actualisation…' : 'Actualiser' }}
            </button>
        </template>

        <p v-if="failed" class="notice danger" role="alert">
            Les données n’ont pas pu être chargées.
            <button class="text-button" type="button" @click="refresh">Réessayer</button>
        </p>

        <StatCards />

        <div class="dashboard-columns mt">
            <section class="panel">
                <div class="section-heading">
                    <h2>Les dernières commandes</h2>
                    <Link class="text-button" href="/admin/commandes">Tout voir</Link>
                </div>
                <p v-if="!latestOrders.length && !loading" class="state">Aucune commande pour le moment.</p>
                <Link
                    v-for="order in latestOrders"
                    :key="order.id"
                    class="recent-order"
                    :href="`/admin/commandes/${order.reference}`"
                >
                    <div>
                        {{ order.customer_name }}
                        <small class="reference">{{ order.reference }}</small>
                    </div>
                    <StatusBadge :status="order.status" />
                    <strong>{{ money(order.total) }}</strong>
                </Link>
            </section>
            <section class="welcome-panel">
                <p class="overline">LES BONS RÉFLEXES</p>
                <h2>Le quartier compte sur vous.</h2>
                <p v-if="orders.pendingOrders.length">
                    {{ orders.pendingOrders.length }} commande(s) attendent votre attention.
                    Consultez les détails et faites avancer leur préparation.
                </p>
                <p v-else>Aucune commande en attente. Tout est à jour !</p>
                <div class="button-row">
                    <Link class="btn" href="/admin/commandes">Traiter mes commandes</Link>
                    <Link class="btn secondary" href="/admin/statistiques">Afficher les statistiques détaillées</Link>
                </div>
            </section>
        </div>
    </PagePanel>
</template>
