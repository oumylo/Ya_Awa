<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import Icon from '@/components/Icon/Icon.vue';
import NotificationCenter from '@/components/NotificationCenter/NotificationCenter.vue';
import AppHeader from './AppHeader.vue';

/**
 * DEMANDE 11 : le layout de l'Espace Awa.
 * Avec Inertia, ce layout reste affiché quand on change de page admin :
 * le <slot /> joue le rôle du RouterView des routes imbriquées.
 */
const page = usePage();

const links = [
    { href: '/admin', label: 'Vue d’ensemble', icon: 'chart', exact: true },
    { href: '/admin/produits', label: 'Mes produits', icon: 'shop' },
    { href: '/admin/commandes', label: 'Mes commandes', icon: 'bag' },
    { href: '/admin/statistiques', label: 'Statistiques', icon: 'chart' },
    { href: '/admin/preferences', label: 'Préférences', icon: 'settings' },
];

function isCurrent(link) {
    const url = page.url.split('?')[0];
    return link.exact ? url === link.href : url.startsWith(link.href);
}
</script>

<template>
    <AppHeader />
    <div class="admin-shell">
        <aside class="admin-sidebar" data-component="AdminSidebar">
            <p class="overline">ESPACE AWA</p>
            <p class="sidebar-welcome">Bonjour, Awa.</p>
            <span class="muted small">Votre commerce, en un regard.</span>
            <nav aria-label="Administration">
                <Link
                    v-for="link in links"
                    :key="link.href"
                    :href="link.href"
                    :class="{ selected: isCurrent(link) }"
                    :aria-current="isCurrent(link) ? 'page' : undefined"
                >
                    <Icon :name="link.icon" :size="18" />
                    {{ link.label }}
                </Link>
            </nav>
            <div class="demo-note">
                <Icon name="info" :size="18" />
                <strong>Une boutique de démonstration</strong>
                <p>Cet espace n’est pas protégé. Les montants et les coordonnées sont fictifs.</p>
            </div>
            <small>
                M. Aly Tall Niang
                <br />
                Vue 3 · Projet de synthèse
            </small>
        </aside>
        <main id="main-content" class="admin-main" tabindex="-1">
            <slot />
        </main>
    </div>
    <NotificationCenter />
</template>
