<script setup>
import { Link } from '@inertiajs/vue3';
import BaseDrawer from '@/components/BaseDrawer/BaseDrawer.vue';
import CartContent from '@/components/CartContent/CartContent.vue';
import Totals from '@/components/Totals/Totals.vue';
import { useCartStore } from '@/stores/cart.js';

// DEMANDE 06 : le panier accessible partout, dans un tiroir
const cart = useCartStore();
</script>

<template>
    <BaseDrawer :open="cart.drawerOpen" title="Mon panier" @close="cart.closeDrawer()">
        <template #header>
            <p class="overline">VOTRE SÉLECTION</p>
            <h2 id="drawer-title">
                Mon panier
                <span class="small muted">{{ cart.unitCount }} unité(s)</span>
            </h2>
        </template>

        <p v-if="!cart.lineCount" class="state">Votre panier est vide pour le moment.</p>
        <template v-else>
            <CartContent id-prefix="drawer" />
            <Totals
                :subtotal="cart.subtotal"
                :discount="cart.discount.amount"
                :discount-label="cart.discount.label || 'Réduction'"
                :total="cart.totalWithoutDelivery"
                total-label="Total hors livraison"
            />
        </template>

        <template #footer>
            <Link class="btn secondary" href="/panier" @click="cart.closeDrawer()">Voir mon panier</Link>
            <Link
                v-if="cart.lineCount"
                class="btn"
                href="/commande"
                @click="cart.closeDrawer()"
            >
                Commander
            </Link>
        </template>
    </BaseDrawer>
</template>
