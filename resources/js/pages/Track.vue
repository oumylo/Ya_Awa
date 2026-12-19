<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import OrderSummary from '@/components/OrderSummary/OrderSummary.vue';
import OrderTimeline from '@/components/OrderTimeline/OrderTimeline.vue';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { useFetch } from '@/composables/useFetch.js';
import { fulfillmentLabel } from '@/utils/orders.js';

/**
 * DEMANDE 10 : rechercher une référence puis afficher le suivi.
 * /suivre affiche seulement le formulaire ; /suivi/TM-... charge la commande.
 */
const props = defineProps({
    reference: { type: String, default: '' },
});

const search = ref(props.reference);

watch(() => props.reference, (value) => {
    search.value = value;
});

const { data: order, error, loading, execute } = useFetch(
    () => (props.reference ? `/api/orders/${encodeURIComponent(props.reference)}` : null),
);

const notFound = computed(() => error.value?.status === 404);

function lookUp() {
    const value = search.value.trim().toUpperCase();
    if (value) {
        router.visit(`/suivi/${encodeURIComponent(value)}`);
    }
}
</script>

<template>
    <Head title="Suivre ma commande" />

    <div class="container narrow page-space">
        <header class="page-title">
            <div>
                <p class="overline">ON GARDE LE LIEN</p>
                <h1>Où en est votre commande ?</h1>
                <p class="muted">
                    {{ reference ? 'Une commande, cinq étapes, et le plaisir de partager.' : 'Saisissez la référence reçue à la validation.' }}
                </p>
            </div>
        </header>

        <form class="input-action mb" role="search" @submit.prevent="lookUp">
            <label class="sr-only" for="order-reference">Référence de commande</label>
            <input
                id="order-reference"
                v-model="search"
                v-focus="!reference"
                name="reference"
                placeholder="Exemple : TM-DEMO-001"
            />
            <button class="btn" data-action="rechercher-commande" type="submit">Consulter</button>
        </form>

        <template v-if="!reference">
            <p class="muted small">Exemple de référence : TM-DEMO-001.</p>
            <section class="panel mt">
                <h2>Pas encore de commande ?</h2>
                <p class="muted">Préparez votre panier et retrouvez ici les étapes de son traitement.</p>
                <Link class="btn" href="/boutique">Faire mon marché</Link>
            </section>
        </template>

        <p v-else-if="loading && !order" class="state"><span class="spinner"></span> Recherche de la commande…</p>

        <section v-else-if="notFound" class="panel state state-error" role="alert">
            <h3>Cette référence est introuvable.</h3>
            <p>Aucune commande ne correspond à {{ reference }}. Vérifiez les caractères de votre référence.</p>
        </section>

        <section v-else-if="error" class="panel state state-error" role="alert">
            <h3>Le suivi n’a pas pu être chargé.</h3>
            <button class="btn" type="button" @click="execute">Réessayer</button>
        </section>

        <template v-else-if="order">
            <section class="panel">
                <div class="section-heading">
                    <div>
                        <p class="reference">{{ order.reference }}</p>
                        <StatusBadge :status="order.status" />
                    </div>
                    <button
                        class="btn secondary small-btn"
                        data-action="actualiser-suivi"
                        type="button"
                        :disabled="loading"
                        @click="execute"
                    >
                        <Icon name="refresh" :size="16" />
                        {{ loading ? 'Actualisation…' : 'Actualiser le suivi' }}
                    </button>
                </div>

                <p v-if="order.status === 'ANNULEE'" class="notice danger">
                    Cette commande est annulée. Son stock a été restitué.
                </p>
                <OrderTimeline v-else :status="order.status" />

                <p>Bonjour {{ order.customer_name }}. {{ fulfillmentLabel(order) }}.</p>
                <p v-if="order.address" class="muted small">{{ order.address }}</p>
            </section>

            <div class="mt">
                <OrderSummary
                    :items="order.items"
                    :subtotal="order.subtotal"
                    :discount="order.discount"
                    :discount-label="order.discount_label || 'Réduction'"
                    :delivery-fee="order.delivery_fee"
                    :total="order.total"
                />
            </div>
        </template>
    </div>
</template>
