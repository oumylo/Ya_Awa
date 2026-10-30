<script setup>
import { computed } from 'vue'
import { effectivePrice, money } from '../../utils/domain.js'
import StockBadge from '../StockBadge/StockBadge.vue'
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        required: true,
        validator: p => Boolean(
            p.id && p.name && Number.isInteger(p.price)
            && p.price > 0 && Number.isInteger(p.stock)
            && p.stock >= 0
        ),
    },
    compact: { type: Boolean, default: false },
})

const emit = defineEmits({
    add: p => Boolean(p?.id)
})

const price = computed(() => effectivePrice(props.product))

function onImageError(event) {
    const img = event.target    
    if (!img.src.includes('/images/placeholder.svg')) {
        img.src = '/images/placeholder.svg'
    }
}

</script>

<template>
    <article
        class="product-card"
        :class="{ 'out-of-stock': product.stock === 0 }"
        data-component="ProductCard"
        :data-product-id="product.id"
    >

        <div class="product-media">
            <Link :aria-label="'Voir ' + product.name" :href="`/produits/${product.id}`">
                <img
                    :alt="product.name"
                    height="240"
                    loading="lazy"
                    :src="product.image || '/images/placeholder.svg'"
                    width="360"
                    @error="onImageError"
                />
            </Link>

            <span class="promo-tag" v-if="price < product.price">
                Promo -{{ Math.round( ((product.price - price) / product.price) * 100 ) }}%
            </span>
        </div>

        <div class="product-body">
            <p class="overline">
                {{ product.origin }}
            </p>

            <h3>
                <Link :href="`/produits/${product.id}`">
                    {{ product.name }}
                </Link>
            </h3>

            <p class="muted small">
                {{ product.unit }} · {{ product.stock }} disponible(s)
            </p>

            <StockBadge :stock="product.stock" />

            <div class="product-bottom">
                <div>
                    <del v-if="price < product.price">
                        {{ money(product.price) }}
                    </del>

                    <strong>
                        {{ money(price) }}
                    </strong>
                </div>

                <button
                    :aria-label="'Ajouter ' + product.name + ' au panier'"
                    class="add-button"
                    data-action="ajouter-panier"
                    type="button"
                    :disabled="product.stock === 0 || !product.active"
                    @click.stop="emit('add', product)"
                >
                    <svg
                        aria-hidden="true"
                        class="icon"
                        fill="none"
                        height="20"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.7"
                        viewBox="0 0 24 24"
                        width="20"
                    >
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                </button>
            </div>
        </div>
    </article>
</template>

<style scoped>
.product-card {
    transition: transform .2s ease, box-shadow .2s ease;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px #2923180f;
}
</style>