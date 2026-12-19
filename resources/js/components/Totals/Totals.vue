<script setup>
import { money } from '@/utils/domain.js';

// DEMANDES 05 / 07 / 09 : les montants calculés, arrondis au FCFA
const props = defineProps({
    subtotal: { type: Number, required: true },
    discount: { type: Number, default: 0 },
    discountLabel: { type: String, default: 'Réduction' },
    // null = la livraison n'est pas encore connue (page panier)
    deliveryFee: { type: Number, default: null },
    total: { type: Number, required: true },
    totalLabel: { type: String, default: 'Total à payer' },
});
</script>

<template>
    <div class="totals" data-component="Totals">
        <div>
            <span>Sous-total</span>
            <strong>{{ money(subtotal) }}</strong>
        </div>
        <div v-if="discount > 0">
            <span>{{ discountLabel }}</span>
            <strong class="success-text">−{{ money(discount) }}</strong>
        </div>
        <div v-if="deliveryFee !== null">
            <span>Livraison</span>
            <strong>{{ deliveryFee > 0 ? money(deliveryFee) : 'Gratuite' }}</strong>
        </div>
        <div class="total-row">
            <span>{{ totalLabel }}</span>
            <strong>{{ money(total) }}</strong>
        </div>
    </div>
</template>
