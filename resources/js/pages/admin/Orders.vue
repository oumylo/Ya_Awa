<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import BaseModal from '@/components/BaseModal/BaseModal.vue';
import Icon from '@/components/Icon/Icon.vue';
import OrdersCards from '@/components/OrdersCards/OrdersCards.vue';
import OrdersTable from '@/components/OrdersTable/OrdersTable.vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import { useNotifications } from '@/composables/notifications.js';
import { useOrdersStore } from '@/stores/orders.js';
import { usePreferencesStore } from '@/stores/preferences.js';
import { useProductsStore } from '@/stores/products.js';
import { ACTION_LABELS, STATUS_LABELS } from '@/utils/orders.js';

/**
 * DEMANDES 15 / 16 : les commandes.
 * <component :is> choisit OrdersTable ou OrdersCards selon la préférence enregistrée.
 */
const orders = useOrdersStore();
const products = useProductsStore();
const preferences = usePreferencesStore();
const notifications = useNotifications();

onMounted(() => orders.load());

const views = { table: OrdersTable, cards: OrdersCards };

const statusFilter = ref('');

const listed = computed(() => {
    return statusFilter.value
        ? orders.items.filter((order) => order.status === statusFilter.value)
        : orders.items;
});

const busyReference = ref('');
const toCancel = ref(null);

async function changeStatus(order, status) {
    // L'annulation demande une confirmation
    if (status === 'ANNULEE' && toCancel.value?.reference !== order.reference) {
        toCancel.value = order;
        return;
    }

    busyReference.value = order.reference;
    try {
        await orders.changeStatus(order.reference, status);
        notifications.success(`${order.reference} : ${STATUS_LABELS[status].toLowerCase()}.`);
        if (status === 'ANNULEE') {
            // DEMANDE 24 : le stock a été restitué, on recharge le catalogue
            products.load(true);
        }
        toCancel.value = null;
    } catch (error) {
        notifications.error(error.message);
    } finally {
        busyReference.value = '';
    }
}
</script>

<template>
    <Head title="Mes commandes" />

    <PagePanel overline="LE SUIVI AU QUOTIDIEN" title="Mes commandes">
        <template #description>
            {{ orders.pendingOrders.length }} commande(s) en attente. Chaque commande compte.
        </template>
        <template #actions>
            <button class="btn secondary" data-action="actualiser-commandes" type="button" :disabled="orders.loading" @click="orders.load(true)">
                <Icon name="refresh" />
                {{ orders.loading ? 'Actualisation…' : 'Actualiser' }}
            </button>
        </template>

        <div class="filters">
            <select v-model="statusFilter" aria-label="Filtrer par statut" name="orderStatus">
                <option value="">Tous les statuts</option>
                <option v-for="(label, status) in STATUS_LABELS" :key="status" :value="status">{{ label }}</option>
            </select>
            <span class="muted small">{{ listed.length }} commande(s)</span>
            <div class="view-switch">
                <button type="button" :aria-pressed="preferences.orderView === 'table'" @click="preferences.orderView = 'table'">
                    <Icon name="list" :size="15" />
                    Tableau
                </button>
                <button type="button" :aria-pressed="preferences.orderView === 'cards'" @click="preferences.orderView = 'cards'">
                    <Icon name="grid" :size="15" />
                    Cartes
                </button>
            </div>
        </div>

        <p v-if="orders.loading && !orders.loaded" class="state"><span class="spinner"></span> Chargement des commandes…</p>
        <p v-else-if="orders.error" class="notice danger" role="alert">
            {{ orders.error.message }}
            <button class="text-button" type="button" @click="orders.load(true)">Réessayer</button>
        </p>
        <p v-else-if="!listed.length" class="panel state">Aucune commande avec ce statut.</p>
        <KeepAlive v-else>
            <component
                :is="views[preferences.orderView]"
                :orders="listed"
                :busy-reference="busyReference"
                @change-status="changeStatus"
            />
        </KeepAlive>
    </PagePanel>

    <BaseModal
        :open="Boolean(toCancel)"
        title="Annuler cette commande ?"
        size="sm"
        :confirm-label="ACTION_LABELS.ANNULEE + ' la commande'"
        danger
        :pending="Boolean(busyReference)"
        @close="toCancel = null"
        @confirm="changeStatus(toCancel, 'ANNULEE')"
    >
        <p v-if="toCancel">
            La commande <strong>{{ toCancel.reference }}</strong> passera à l’état final « Annulée ».
            Son stock sera restitué.
        </p>
    </BaseModal>
</template>
