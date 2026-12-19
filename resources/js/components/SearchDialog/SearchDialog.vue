<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import BaseModal from '@/components/BaseModal/BaseModal.vue';
import Icon from '@/components/Icon/Icon.vue';

// DEMANDE 18 : la fenêtre de recherche ; v-focus place le curseur dans le champ
const props = defineProps({
    open: { type: Boolean, required: true },
});

const emit = defineEmits(['close']);

const query = ref('');

function search() {
    emit('close');
    router.visit(`/boutique?q=${encodeURIComponent(query.value.trim())}`);
    query.value = '';
}
</script>

<template>
    <BaseModal :open="open" title="Que cherchez-vous ?" size="md" @close="emit('close')">
        <form class="input-action" role="search" @submit.prevent="search">
            <label class="sr-only" for="search-dialog-input">Rechercher un produit</label>
            <input
                id="search-dialog-input"
                v-model="query"
                v-focus="open"
                name="search"
                placeholder="Du riz, des oignons, du bissap…"
                type="search"
            />
            <button class="btn" type="submit">
                <Icon name="search" :size="16" />
                Rechercher
            </button>
        </form>
        <template #footer="{ close }">
            <button class="btn secondary" type="button" @click="close">Fermer</button>
        </template>
    </BaseModal>
</template>
