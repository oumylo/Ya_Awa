import { defineStore } from 'pinia';
import { computed, ref } from 'vue';
import { api } from '@/lib/api.js';

// DEMANDES 12 / 13 / 14 / 21 : le catalogue complet de l'Espace Awa
export const useProductsStore = defineStore('products', () => {
    const items = ref([]);
    const loaded = ref(false);
    const loading = ref(false);
    const error = ref(null);

    const activeProducts = computed(() => items.value.filter((product) => product.active));
    const inactiveProducts = computed(() => items.value.filter((product) => !product.active));

    function byId(id) {
        return items.value.find((product) => product.id === Number(id)) || null;
    }

    // Remplace le produit s'il existe déjà, sinon l'ajoute : jamais de doublon
    function upsert(product) {
        const index = items.value.findIndex((item) => item.id === product.id);
        if (index === -1) {
            items.value.push(product);
        } else {
            items.value[index] = product;
        }
        items.value.sort((a, b) => a.name.localeCompare(b.name, 'fr'));
    }

    async function load(force = false) {
        if (loaded.value && !force) {
            return;
        }

        loading.value = true;
        error.value = null;

        try {
            items.value = await api('/api/admin/products');
            loaded.value = true;
        } catch (err) {
            error.value = err;
        } finally {
            loading.value = false;
        }
    }

    // DEMANDE 12 : POST puis synchronisation de la liste
    async function create(values) {
        const product = await api('/api/admin/products', { method: 'POST', body: values });
        upsert(product);
        return product;
    }

    // DEMANDE 13 : PATCH
    async function update(id, values) {
        const product = await api(`/api/admin/products/${id}`, { method: 'PATCH', body: values });
        upsert(product);
        return product;
    }

    // DEMANDE 14 : désactiver ou réactiver
    function setActive(id, active) {
        return update(id, { active });
    }

    return {
        items,
        loaded,
        loading,
        error,
        activeProducts,
        inactiveProducts,
        byId,
        upsert,
        load,
        create,
        update,
        setActive,
    };
});
