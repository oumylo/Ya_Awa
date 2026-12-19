<script setup>
import Icon from '@/components/Icon/Icon.vue';
import { useNotifications } from '@/composables/notifications.js';
import { useCartStore } from '@/stores/cart.js';

// DEMANDE 17 : les notifications sont lues avec inject
const notifications = useNotifications();

// Quand le tiroir panier est ouvert, les notifications passent à gauche pour ne pas cacher ses boutons
const cart = useCartStore();
</script>

<template>
    <div
        class="toast-container"
        :style="cart.drawerOpen ? { right: 'auto', left: '24px' } : null"
        aria-live="polite"
        role="status"
    >
        <TransitionGroup name="toast">
            <div
                v-for="item in notifications.state.items"
                :key="item.id"
                class="toast-message"
                :class="item.type"
            >
                <Icon :name="item.type === 'error' ? 'alert' : item.type === 'success' ? 'check' : 'info'" :size="16" />
                <span>{{ item.message }}</span>
                <button
                    aria-label="Fermer la notification"
                    class="icon-button"
                    type="button"
                    @click="notifications.dismiss(item.id)"
                >
                    <Icon name="close" :size="14" />
                </button>
            </div>
        </TransitionGroup>
    </div>
</template>
