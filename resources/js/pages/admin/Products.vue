<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import BaseModal from '@/components/BaseModal/BaseModal.vue';
import Icon from '@/components/Icon/Icon.vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import StockBadge from '@/components/StockBadge/StockBadge.vue';
import { useDebounce } from '@/composables/useDebounce.js';
import { useNotifications } from '@/composables/notifications.js';
import { useCartStore } from '@/stores/cart.js';
import { useProductsStore } from '@/stores/products.js';
import { effectivePrice, money, normalize } from '@/utils/domain.js';

// DEMANDES 12 / 13 / 14 : la liste des produits de l'Espace Awa
const store = useProductsStore();
const cart = useCartStore();
const notifications = useNotifications();

onMounted(() => store.load());

const search = ref('');
const debouncedSearch = useDebounce(search, 250);
const activeFilter = ref('all');

const listed = computed(() => {
    return store.items.filter((product) => {
        if (activeFilter.value === 'active' && !product.active) return false;
        if (activeFilter.value === 'inactive' && product.active) return false;
        return normalize(product.name).includes(normalize(debouncedSearch.value));
    });
});

// DEMANDE 14 : une confirmation avant de désactiver
const toDeactivate = ref(null);
const pending = ref(false);

async function setActive(product, active) {
    pending.value = true;
    try {
        const updated = await store.setActive(product.id, active);
        // DEMANDE 24 : le panier de cette page est synchronisé avec le produit modifié
        cart.syncWithProducts([updated]);
        notifications.success(active ? `${product.name} est de nouveau en vente.` : `${product.name} est masqué de la boutique.`);
        toDeactivate.value = null;
    } catch (error) {
        notifications.error(error.message);
    } finally {
        pending.value = false;
    }
}
</script>

<template>
    <Head title="Mes produits" />

    <PagePanel overline="GÉRER LA SÉLECTION" title="Mes produits" description="Un catalogue à jour, des clients bien informés.">
        <template #actions>
            <Link class="btn" href="/admin/produits/ajouter">
                <Icon name="plus" />
                Ajouter un produit
            </Link>
        </template>

        <div class="filters">
            <label class="search-field">
                <Icon name="search" />
                <input v-model="search" aria-label="Rechercher dans les produits" name="adminProductSearch" placeholder="Rechercher dans les produits…" type="search" />
            </label>
            <select v-model="activeFilter" aria-label="Filtrer par visibilité" name="activeFilter">
                <option value="all">Tous les produits · {{ store.items.length }}</option>
                <option value="active">Actifs · {{ store.activeProducts.length }}</option>
                <option value="inactive">Inactifs · {{ store.inactiveProducts.length }}</option>
            </select>
        </div>

        <p v-if="store.loading && !store.loaded" class="state"><span class="spinner"></span> Chargement des produits…</p>
        <p v-else-if="store.error" class="notice danger" role="alert">
            {{ store.error.message }}
            <button class="text-button" type="button" @click="store.load(true)">Réessayer</button>
        </p>

        <div v-else class="panel table-wrap">
            <table>
                <caption class="sr-only">Catalogue administrateur</caption>
                <thead>
                    <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Prix effectif</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Visibilité</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="product in listed" :key="product.id" :class="{ inactive: !product.active }">
                        <td>
                            <div class="table-product">
                                <img :alt="product.name" :src="product.image" />
                                <div>
                                    {{ product.name }}
                                    <small>{{ product.unit }}<template v-if="product.origin"> · {{ product.origin }}</template></small>
                                </div>
                            </div>
                        </td>
                        <td class="nowrap">
                            <strong>{{ money(effectivePrice(product)) }}</strong>
                            <del v-if="effectivePrice(product) < product.price" class="block">{{ money(product.price) }}</del>
                        </td>
                        <td>
                            {{ product.stock }}
                            <StockBadge class="block" :stock="product.stock" />
                        </td>
                        <td>
                            <span class="status-badge" :class="product.active ? 'success' : 'danger'">
                                {{ product.active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <Link class="text-button" :href="`/admin/produits/${product.id}/modifier`">Modifier</Link>
                                <button v-if="product.active" class="text-button danger-text" type="button" @click="toDeactivate = product">
                                    Désactiver
                                </button>
                                <button v-else class="text-button" data-action="activer-produit" type="button" :disabled="pending" @click="setActive(product, true)">
                                    Réactiver
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!listed.length">
                        <td colspan="5" class="state">Aucun produit ne correspond.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </PagePanel>

    <BaseModal
        :open="Boolean(toDeactivate)"
        title="Désactiver ce produit ?"
        size="sm"
        confirm-label="Désactiver"
        danger
        :pending="pending"
        @close="toDeactivate = null"
        @confirm="setActive(toDeactivate, false)"
    >
        <p v-if="toDeactivate">
            <strong>{{ toDeactivate.name }}</strong> ne sera plus visible dans la boutique.
            Vous pourrez le réactiver à tout moment.
        </p>
    </BaseModal>
</template>
