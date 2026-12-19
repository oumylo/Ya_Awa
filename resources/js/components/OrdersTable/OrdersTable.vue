<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { money } from '@/utils/domain.js';
import { ACTION_LABELS, TRANSITIONS, formatDate } from '@/utils/orders.js';

// DEMANDE 15 : la présentation « Tableau » des commandes
const props = defineProps({
    orders: { type: Array, required: true },
    busyReference: { type: String, default: '' },
});

const emit = defineEmits({
    'change-status': (order, status) => Boolean(order?.reference && status),
});
</script>

<template>
    <div class="panel table-wrap" data-component="OrdersTable">
        <table>
            <caption class="sr-only">Commandes de la boutique</caption>
            <thead>
                <tr>
                    <th scope="col">Commande</th>
                    <th scope="col">Client</th>
                    <th scope="col">Total</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="order in orders" :key="order.id" :data-order-id="order.reference">
                    <td>
                        <span class="reference">{{ order.reference }}</span>
                        <small class="block">{{ formatDate(order.created_at) }}</small>
                    </td>
                    <td>
                        {{ order.customer_name }}
                        <small class="block">{{ order.zone }}</small>
                    </td>
                    <td class="nowrap"><strong>{{ money(order.total) }}</strong></td>
                    <td><StatusBadge :status="order.status" /></td>
                    <td>
                        <div class="row-actions">
                            <Link class="text-button" :href="`/admin/commandes/${order.reference}`">Détails</Link>
                            <button
                                v-for="next in TRANSITIONS[order.status]"
                                :key="next"
                                class="text-button"
                                :class="{ 'danger-text': next === 'ANNULEE' }"
                                data-action="changer-statut"
                                :data-next-status="next"
                                type="button"
                                :disabled="busyReference === order.reference"
                                @click="emit('change-status', order, next)"
                            >
                                {{ ACTION_LABELS[next] }}
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
