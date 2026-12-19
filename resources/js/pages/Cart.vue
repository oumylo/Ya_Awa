<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import BaseModal from '@/components/BaseModal/BaseModal.vue';
import CartContent from '@/components/CartContent/CartContent.vue';
import Icon from '@/components/Icon/Icon.vue';
import PromoCode from '@/components/PromoCode/PromoCode.vue';
import Totals from '@/components/Totals/Totals.vue';
import { useNotifications } from '@/composables/notifications.js';
import { useCartStore } from '@/stores/cart.js';
import { money } from '@/utils/domain.js';

// DEMANDES 05 / 07 / 24 : la page panier
const cart = useCartStore();
const notifications = useNotifications();

const confirmClear = ref(false);
const priceChanges = ref([]);

// DEMANDE 24 : à l'ouverture, on revérifie les prix et les stocks
onMounted(async () => {
    try {
        priceChanges.value = await cart.recheck();
    } catch {
        // Si l'API ne répond pas, la vérification sera refaite avant la commande
    }
});

function clearCart() {
    cart.clear();
    confirmClear.value = false;
    notifications.notify('Votre panier a été vidé.');
}
</script>

<template>
    <Head title="Mon panier" />

    <div class="container page-space">
        <nav aria-label="Fil d’Ariane" class="breadcrumbs">
            <Link href="/">Accueil</Link>
            <Icon name="chevron" :size="12" />
            <span aria-current="page">Mon panier</span>
        </nav>
        <header class="page-title">
            <div>
                <p class="overline">VOTRE SÉLECTION</p>
                <h1>Mon panier</h1>
                <p class="muted">Un peu de saveurs, beaucoup de partage.</p>
            </div>
            <div class="page-actions">
                <Link class="btn secondary" href="/boutique">
                    <Icon name="arrowLeft" />
                    Continuer mon marché
                </Link>
            </div>
        </header>

        <!-- Panier vide -->
        <section v-if="!cart.lineCount" class="panel state">
            <Icon name="bag" :size="28" />
            <h3>Votre panier est vide pour le moment.</h3>
            <p>Du riz, du bissap, des légumes frais… tout vous attend au marché.</p>
            <Link class="btn" href="/boutique">Faire mon marché</Link>
        </section>

        <div v-else class="checkout-grid">
            <section class="panel">
                <div class="section-heading">
                    <h2>{{ cart.lineCount }} produit(s) · {{ cart.unitCount }} unité(s)</h2>
                    <button class="text-button danger-text" type="button" @click="confirmClear = true">
                        Vider le panier
                    </button>
                </div>

                <div v-if="priceChanges.length" class="notice warning-notice" role="status">
                    <strong>Votre panier a été mis à jour.</strong>
                    <p v-for="change in priceChanges" :key="change.name" class="mb-0">
                        Le prix de {{ change.name }} est passé de {{ money(change.oldPrice) }} à {{ money(change.newPrice) }}.
                    </p>
                </div>

                <CartContent id-prefix="main-cart" />
            </section>

            <div>
                <section class="panel">
                    <PromoCode />
                    <Totals
                        :subtotal="cart.subtotal"
                        :discount="cart.discount.amount"
                        :discount-label="cart.discount.label || 'Réduction'"
                        :total="cart.totalWithoutDelivery"
                        total-label="Total hors livraison"
                    />
                    <p v-if="cart.problems.length" class="notice danger" role="alert">
                        Votre panier doit être ajusté avant de commander.
                    </p>
                    <Link v-if="cart.isValid" class="btn full" href="/commande">
                        Passer ma commande
                        <Icon name="arrowRight" />
                    </Link>
                    <button v-else class="btn full" type="button" disabled>
                        Passer ma commande
                    </button>
                    <p class="muted small mt">Les frais de livraison seront précisés à l’étape suivante.</p>
                </section>
                <p class="mini-proof">
                    <Icon name="check" :size="16" />
                    Aucun paiement en ligne.
                </p>
            </div>
        </div>
    </div>

    <!-- DEMANDE 23 : BaseModal pour confirmer avant de vider le panier -->
    <BaseModal
        :open="confirmClear"
        title="Vider le panier ?"
        size="sm"
        confirm-label="Vider le panier"
        danger
        @close="confirmClear = false"
        @confirm="clearCart"
    >
        <p>Tous les articles seront retirés de votre panier.</p>
    </BaseModal>
</template>
