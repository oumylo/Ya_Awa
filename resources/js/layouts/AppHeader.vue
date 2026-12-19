<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CartDrawer from '@/components/CartDrawer/CartDrawer.vue';
import Icon from '@/components/Icon/Icon.vue';
import SearchDialog from '@/components/SearchDialog/SearchDialog.vue';
import { useTheme } from '@/composables/useTheme.js';
import { useCartStore } from '@/stores/cart.js';

// DEMANDES 01 / 06 / 11 : l'en-tête commun, avec le tiroir panier, la recherche et le thème
const page = usePage();
const cart = useCartStore();
const { isDark, toggleTheme } = useTheme();

const searchOpen = ref(false);

// Le lien actif dépend de l'adresse de la page
const isMarket = computed(() => page.url === '/' || page.url.startsWith('/boutique') || page.url.startsWith('/produits'));
const isTracking = computed(() => page.url.startsWith('/suivre') || page.url.startsWith('/suivi'));
const isAdmin = computed(() => page.url.startsWith('/admin'));
</script>

<template>
    <a class="skip-link" href="#main-content">
        Aller au contenu
    </a>
    <div class="topbar">
        Le marché du quartier, à votre rythme.
        <span>
            Castors · Dakar · Démonstration
        </span>
    </div>
    <header class="site-header" data-component="AppHeader">
        <div class="container header-inner">
            <Link aria-label="Teranga Market — Accueil" class="brand" href="/">
                <img alt="" height="42" src="/assets/logo.svg" width="42" />
                <span>
                    teranga
                    <b>market.</b>
                </span>
            </Link>

            <nav aria-label="Navigation principale">
                <Link :class="{ 'is-active router-link-active': isMarket }" href="/boutique">
                    Le marché
                </Link>
                <Link :class="{ 'is-active router-link-active': isTracking }" href="/suivre">
                    Suivre ma commande
                </Link>
                <Link :class="{ 'is-active router-link-active': isAdmin }" href="/admin">
                    Espace Awa
                </Link>
            </nav>

            <div class="header-actions">
                <button aria-label="Rechercher un produit" class="icon-button" type="button" @click="searchOpen = true">
                    <Icon name="search" />
                </button>
                <button
                    :aria-label="isDark ? 'Passer au thème clair' : 'Passer au thème sombre'"
                    class="icon-button"
                    type="button"
                    @click="toggleTheme"
                >
                    <Icon :name="isDark ? 'sun' : 'moon'" />
                </button>
                <button
                    :aria-label="'Ouvrir mon panier, ' + cart.unitCount + ' unité(s)'"
                    class="btn small-btn"
                    type="button"
                    @click="cart.openDrawer()"
                >
                    <Icon name="bag" />
                    <span>
                        Mon panier
                    </span>
                    <b class="cart-count">
                        {{ cart.unitCount }}
                    </b>
                </button>
            </div>
        </div>
    </header>

    <CartDrawer />
    <SearchDialog :open="searchOpen" @close="searchOpen = false" />
</template>
