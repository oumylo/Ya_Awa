<script setup>
import StockBadge from '@/components/StockBadge/StockBadge.vue';
import { effectivePrice, money } from '@/utils/domain';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({  
    product: { 
        type: Object, 
        required: true 
    }, 
}) 

const price = computed(() => effectivePrice(props.product))

</script>
<template>

    <Head :title="product.name" /> 

   <div class="container page-space">
        <Link href="/boutique" class="back-link">
            Retour au marché
        </Link>

        <section class="product-detail">
            <div class="detail-image">
                <img :src="product.image" :alt="product.name">
            </div>
            <div>
                <p class="overline" v-if="product.origin">
                    Provenance : {{ product.origin }}
                </p>

                <h1>{{ product.name }}</h1>

                <p class="description">
                    {{ product.description }}
                </p>

                <StockBadge :stock="product.stock" />

                <div class="detail-price">
                    <del v-if="price < product.price">
                        {{ money(product.price) }}
                    </del>

                    <strong>{{ money(price) }}</strong>
                </div>
            </div>
        </section>
   </div>

</template>

<style>

</style>