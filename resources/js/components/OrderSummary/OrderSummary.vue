<script setup>
import Totals from '@/components/Totals/Totals.vue';
import { money } from '@/utils/domain.js';

// Le récapitulatif d'une commande (data-component="OrderSummary")
const props = defineProps({
    // [{ name, quantity, line_total }]
    items: { type: Array, required: true },
    subtotal: { type: Number, required: true },
    discount: { type: Number, default: 0 },
    discountLabel: { type: String, default: 'Réduction' },
    deliveryFee: { type: Number, default: null },
    total: { type: Number, required: true },
    sticky: { type: Boolean, default: false },
});
</script>

<template>
    <section class="panel" :class="{ 'order-summary': sticky }" data-component="OrderSummary">
        <p class="overline">EN TOUTE TRANSPARENCE</p>
        <h2>Votre récapitulatif</h2>
        <div v-for="(item, index) in items" :key="index" class="summary-line">
            <span>{{ item.quantity }} × {{ item.name }}</span>
            <strong>{{ money(item.line_total) }}</strong>
        </div>
        <Totals
            :subtotal="subtotal"
            :discount="discount"
            :discount-label="discountLabel"
            :delivery-fee="deliveryFee"
            :total="total"
        />
        <p class="muted small">Paiement à la remise. Aucun paiement réel dans ce projet.</p>
        <slot />
    </section>
</template>
