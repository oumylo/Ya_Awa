import { defineStore } from 'pinia';
import { computed, ref } from 'vue';
import { api } from '@/lib/api.js';

// DEMANDES 15 / 16 / 21 : les commandes de la boutique
export const useOrdersStore = defineStore('orders', () => {
    const items = ref([]);
    const loaded = ref(false);
    const loading = ref(false);
    const error = ref(null);

    const pendingOrders = computed(() => items.value.filter((order) => order.status === 'EN_ATTENTE'));

    function byReference(reference) {
        return items.value.find((order) => order.reference === reference) || null;
    }

    function upsert(order) {
        const index = items.value.findIndex((item) => item.id === order.id);
        if (index === -1) {
            items.value.unshift(order);
        } else {
            items.value[index] = order;
        }
    }

    async function load(force = false) {
        if (loaded.value && !force) {
            return;
        }

        loading.value = true;
        error.value = null;

        try {
            items.value = await api('/api/admin/orders');
            loaded.value = true;
        } catch (err) {
            error.value = err;
        } finally {
            loading.value = false;
        }
    }

    async function loadOne(reference) {
        const order = await api(`/api/admin/orders/${encodeURIComponent(reference)}`);
        upsert(order);
        return order;
    }

    // DEMANDE 16 : le serveur refuse les transitions non prévues
    async function changeStatus(reference, status) {
        const order = await api(`/api/admin/orders/${encodeURIComponent(reference)}/status`, {
            method: 'PATCH',
            body: { status },
        });
        upsert(order);
        return order;
    }

    return {
        items,
        loaded,
        loading,
        error,
        pendingOrders,
        byReference,
        load,
        loadOne,
        changeStatus,
    };
});
