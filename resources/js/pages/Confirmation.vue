<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import OrderSummary from '@/components/OrderSummary/OrderSummary.vue';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { useFetch } from '@/composables/useFetch.js';
import { fulfillmentLabel } from '@/utils/orders.js';

// DEMANDE 10 : afficher la commande enregistrée avec sa référence
const props = defineProps({
    reference: { type: String, required: true },
});

const { data: order, error, loading, retry } = useFetch(() => `/api/orders/${encodeURIComponent(props.reference)}`);

const firstName = computed(() => order.value?.customer_name.split(' ')[0] ?? '');
</script>

<template>
    <Head title="Commande confirmée" />

    <div class="container narrow page-space">
        <p v-if="loading && !order" class="state"><span class="spinner"></span> Chargement de votre commande…</p>

        <section v-else-if="error" class="panel state state-error" role="alert">
            <h3>{{ error.status === 404 ? 'Cette référence est introuvable.' : 'La commande n’a pas pu être chargée.' }}</h3>
            <button v-if="error.status !== 404" class="btn" type="button" @click="retry">Réessayer</button>
            <Link class="btn secondary" href="/suivre">Suivre une commande</Link>
        </section>

        <template v-else-if="order">
            <section class="confirmation-hero">
                <span class="success-circle"><Icon name="check" :size="28" /></span>
                <p class="overline">MERCI POUR VOTRE CONFIANCE</p>
                <h1>Votre marché est entre de bonnes mains.</h1>
                <p class="muted">Bonjour {{ firstName }}. Votre commande est enregistrée chez Awa.</p>
                <span class="reference reference-ticket">{{ order.reference }}</span>
                <p class="small muted">Gardez cette référence : elle permet de suivre votre commande.</p>
                <div class="button-row centered">
                    <Link class="btn" :href="`/suivi/${order.reference}`">
                        Suivre ma commande
                        <Icon name="arrowRight" />
                    </Link>
                    <Link class="btn secondary" href="/boutique">Retour au marché</Link>
                </div>
            </section>

            <div class="info-grid mb">
                <div class="panel compact-info">
                    <Icon :name="order.fulfillment_mode === 'DELIVERY' ? 'truck' : 'pin'" />
                    <strong>{{ fulfillmentLabel(order) }}</strong>
                    <span>{{ order.address || 'Retrait chez Awa, à Castors' }}</span>
                </div>
                <div class="panel compact-info">
                    <Icon name="clock" />
                    <strong><StatusBadge :status="order.status" /></strong>
                    <span>Awa doit prendre en charge la commande.</span>
                </div>
            </div>

            <OrderSummary
                :items="order.items"
                :subtotal="order.subtotal"
                :discount="order.discount"
                :discount-label="order.discount_label || 'Réduction'"
                :delivery-fee="order.delivery_fee"
                :total="order.total"
            />
        </template>
    </div>
</template>
