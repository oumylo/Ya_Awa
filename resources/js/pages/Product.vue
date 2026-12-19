<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import QuantityControl from '@/components/QuantityControl/QuantityControl.vue';
import StockBadge from '@/components/StockBadge/StockBadge.vue';
import { useFetch } from '@/composables/useFetch.js';
import { useNotifications } from '@/composables/notifications.js';
import { useCartStore } from '@/stores/cart.js';
import { effectivePrice, money } from '@/utils/domain';

/**
 * DEMANDE 04 : la page reçoit l'identifiant de la route,
 * charge le produit depuis l'API, recharge si l'identifiant change,
 * et affiche le chargement ou « introuvable ».
 */
const props = defineProps({
    productId: {
        type: Number,
        required: true,
    },
});

const cart = useCartStore();
const notifications = useNotifications();

const { data: product, error, loading, retry } = useFetch(() => `/api/products/${props.productId}`);

// Les produits du même rayon (pour passer d'une fiche à l'autre)
const { data: allProducts } = useFetch('/api/products');
const related = computed(() => {
    if (!product.value || !allProducts.value) {
        return [];
    }
    return allProducts.value
        .filter((item) => item.category_id === product.value.category_id && item.id !== product.value.id)
        .slice(0, 4);
});

const notFound = computed(() => error.value?.status === 404);
const price = computed(() => (product.value ? effectivePrice(product.value) : 0));

const quantity = ref(1);

// Quand on change de produit, on repart d'une quantité de 1
watch(() => props.productId, () => {
    quantity.value = 1;
});

function addToCart() {
    if (cart.add(product.value, quantity.value)) {
        notifications.success(`${quantity.value} × ${product.value.name} ajouté au panier.`);
        cart.openDrawer();
    }
}
</script>

<template>
    <Head :title="product ? product.name : 'Produit'" />

    <div class="container page-space">
        <nav aria-label="Fil d’Ariane" class="breadcrumbs">
            <Link href="/">Accueil</Link>
            <Icon name="chevron" :size="12" />
            <Link href="/boutique">Boutique</Link>
            <Icon name="chevron" :size="12" />
            <span aria-current="page">{{ product ? product.name : 'Fiche produit' }}</span>
        </nav>

        <!-- Chargement -->
        <section v-if="loading && !product" class="product-detail" aria-busy="true">
            <div class="detail-image skeleton skeleton-media"></div>
            <div>
                <p class="loading-label">Chargement du produit…</p>
                <div class="skeleton skeleton-title"></div>
                <div class="skeleton skeleton-line"></div>
                <div class="skeleton skeleton-line skeleton-wide"></div>
            </div>
        </section>

        <!-- Produit introuvable -->
        <section v-else-if="notFound" class="panel state">
            <span class="giant-number">404</span>
            <h3>Ce produit est introuvable.</h3>
            <p>Il n’existe pas ou n’est plus proposé par Awa.</p>
            <Link class="btn" href="/boutique">Revenir au marché</Link>
        </section>

        <!-- Erreur de l'API -->
        <section v-else-if="error" class="panel state state-error" role="alert">
            <Icon name="alert" :size="24" />
            <h3>Le produit n’a pas pu être chargé.</h3>
            <p>{{ error.message }}</p>
            <button class="btn" data-action="retenter-api" type="button" @click="retry">Réessayer</button>
        </section>

        <section v-else-if="product" class="product-detail" data-component="ProductDetail">
            <div class="detail-image">
                <img :alt="product.name" height="520" :src="product.image" width="600" />
            </div>
            <div class="detail-copy">
                <p v-if="product.origin" class="overline">Provenance : {{ product.origin }}</p>
                <h1>{{ product.name }}</h1>
                <p class="muted">{{ product.unit }}</p>
                <StockBadge :stock="product.stock" />
                <p class="description">{{ product.description }}</p>

                <div class="detail-price">
                    <del v-if="price < product.price">{{ money(product.price) }}</del>
                    <strong>{{ money(price) }}</strong>
                </div>

                <div v-if="product.stock > 0" class="detail-buy">
                    <QuantityControl v-model="quantity" :label="product.name" :max="product.stock" :min="1" />
                    <button class="btn" data-action="ajouter-panier" type="button" @click="addToCart">
                        <Icon name="bag" />
                        Ajouter au panier
                    </button>
                </div>
                <p class="small muted">
                    {{ product.stock }} unité(s) disponible(s). La quantité sera vérifiée avant confirmation.
                </p>

                <div class="detail-facts">
                    <span><Icon name="pin" :size="16" /> Retrait à Castors</span>
                    <span><Icon name="truck" :size="16" /> Livraison par quartier</span>
                    <span><Icon name="check" :size="16" /> Paiement à la remise</span>
                </div>
            </div>
        </section>

        <section v-if="related.length" class="mt">
            <div class="section-heading">
                <div>
                    <p class="overline">DANS LE MÊME RAYON</p>
                    <h2>Pour compléter votre marché</h2>
                </div>
                <Link class="text-button" href="/boutique">Revenir à la boutique</Link>
            </div>
            <div class="product-grid">
                <article v-for="item in related" :key="item.id" class="product-card">
                    <div class="product-media">
                        <Link :aria-label="'Voir ' + item.name" :href="`/produits/${item.id}`">
                            <img :alt="item.name" height="240" loading="lazy" :src="item.image" width="360" />
                        </Link>
                    </div>
                    <div class="product-body">
                        <p class="overline">{{ item.origin }}</p>
                        <h3><Link :href="`/produits/${item.id}`">{{ item.name }}</Link></h3>
                        <p class="muted small">{{ item.unit }}</p>
                        <strong>{{ money(effectivePrice(item)) }}</strong>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
