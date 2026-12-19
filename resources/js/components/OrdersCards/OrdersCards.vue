<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { money } from '@/utils/domain.js';
import { ACTION_LABELS, TRANSITIONS } from '@/utils/orders.js';

// DEMANDE 15 : la présentation « Cartes » des commandes (mêmes props et événements que le tableau)
const props = defineProps({
    orders: { type: Array, required: true },
    busyReference: { type: String, default: '' },
});

const emit = defineEmits({
    'change-status': (order, status) => Boolean(order?.reference && status),
});
</script>

<template>
    <div class="orders-grid" data-component="OrdersCards">
        <article v-for="order in orders" :key="order.id" class="panel" :data-order-id="order.reference">
            <div class="section-heading">
                <span class="reference">{{ order.reference }}</span>
                <StatusBadge :status="order.status" />
            </div>
            <h3>{{ order.customer_name }}</h3>
            <p>{{ order.zone }} · {{ order.fulfillment_mode === 'DELIVERY' ? 'Livraison' : 'Retrait' }}</p>
            <strong class="card-total">{{ money(order.total) }}</strong>
            <div class="row-actions">
                <Link class="text-button" :href="`/admin/commandes/${order.reference}`">Détails</Link>
                <button
                    v-for="next in TRANSITIONS[order.status]"
                    :key="next"
                    class="text-button"
                    :class="{ 'danger-text': next === 'ANNULEE' }"
                    data-action="changer-statut"
                    type="button"
                    :disabled="busyReference === order.reference"
                    @click="emit('change-status', order, next)"
                >
                    {{ ACTION_LABELS[next] }}
                </button>
            </div>
        </article>
    </div>
</template>
