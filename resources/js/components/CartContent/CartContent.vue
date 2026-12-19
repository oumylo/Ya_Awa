<script setup>
import Icon from '@/components/Icon/Icon.vue';
import QuantityControl from '@/components/QuantityControl/QuantityControl.vue';
import { useCartStore } from '@/stores/cart.js';
import { money } from '@/utils/domain.js';

// DEMANDE 06 : les lignes du panier, utilisées dans le tiroir et sur la page panier
const cart = useCartStore();

const props = defineProps({
    // Préfixe des identifiants, pour éviter les doublons tiroir / page
    idPrefix: {
        type: String,
        default: 'cart',
    },
});

function problemFor(productId) {
    return cart.problems.find((problem) => problem.productId === productId);
}
</script>

<template>
    <div class="cart-items">
        <article
            v-for="line in cart.lines"
            :key="line.productId"
            class="cart-line"
            :data-product-id="line.productId"
        >
            <img :alt="line.name" height="70" :src="line.image" width="64" />
            <div class="cart-line-main">
                <strong>{{ line.name }}</strong>
                <small>{{ money(line.price) }} / {{ line.unit }}</small>
                <QuantityControl
                    :id="idPrefix + '-' + line.productId"
                    :label="line.name"
                    :max="Math.max(line.stock, 0)"
                    :model-value="line.quantity"
                    @update:model-value="cart.setQuantity(line.productId, $event)"
                />
                <small v-if="problemFor(line.productId)" class="field-error">
                    {{ problemFor(line.productId).message }}
                </small>
            </div>
            <div class="cart-line-end">
                <button
                    :aria-label="'Retirer ' + line.name"
                    class="icon-button"
                    data-action="retirer-produit"
                    type="button"
                    @click="cart.remove(line.productId)"
                >
                    <Icon name="close" :size="16" />
                </button>
                <strong>{{ money(line.price * line.quantity) }}</strong>
            </div>
        </article>
    </div>
</template>
