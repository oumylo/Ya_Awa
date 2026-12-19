<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';

/**
 * DEMANDE 23 : une fenêtre réutilisable.
 * Slots nommés : title, default (scoped : pending), footer (scoped : close, confirm, pending).
 * Le <dialog> natif bloque le fond et garde le focus à l'intérieur ;
 * à la fermeture, le focus revient sur le bouton qui a ouvert la fenêtre.
 */
const props = defineProps({
    open: {
        type: Boolean,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value),
    },
    // Pendant l'enregistrement, on ne peut ni fermer ni confirmer une deuxième fois
    pending: {
        type: Boolean,
        default: false,
    },
    confirmLabel: {
        type: String,
        default: 'Confirmer',
    },
    danger: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits({
    close: null,
    confirm: null,
});

const dialog = ref(null);
let lastFocused = null;

function close() {
    if (!props.pending) {
        emit('close');
    }
}

function confirm() {
    if (!props.pending) {
        emit('confirm');
    }
}

// Échap : le navigateur envoie l'événement cancel
function onCancel(event) {
    event.preventDefault();
    close();
}

function onBackdropClick(event) {
    if (event.target === dialog.value) {
        close();
    }
}

watch(
    () => props.open,
    async (open) => {
        await nextTick();
        if (!dialog.value) {
            return;
        }

        if (open && !dialog.value.open) {
            lastFocused = document.activeElement;
            dialog.value.showModal();
            const first = dialog.value.querySelector('[data-autofocus], input, select, textarea, button:not(.icon-button)');
            first?.focus();
        } else if (!open && dialog.value.open) {
            dialog.value.close();
            lastFocused?.focus?.();
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (dialog.value?.open) {
        dialog.value.close();
    }
});
</script>

<template>
    <dialog
        ref="dialog"
        class="base-modal"
        :class="'modal-' + size"
        aria-labelledby="modal-title"
        :aria-busy="pending"
        @cancel="onCancel"
        @click="onBackdropClick"
    >
        <template v-if="open">
            <header class="dialog-header">
                <h2 id="modal-title">
                    <slot name="title">{{ title }}</slot>
                </h2>
                <button
                    aria-label="Fermer la fenêtre"
                    class="icon-button"
                    type="button"
                    :disabled="pending"
                    @click="close"
                >
                    <Icon name="close" :size="18" />
                </button>
            </header>
            <div class="modal-body">
                <slot :pending="pending" />
            </div>
            <footer class="dialog-footer">
                <slot name="footer" :close="close" :confirm="confirm" :pending="pending">
                    <button class="btn secondary" type="button" :disabled="pending" @click="close">
                        Revenir
                    </button>
                    <button
                        class="btn"
                        :class="{ 'danger-btn': danger }"
                        data-autofocus
                        type="button"
                        :disabled="pending"
                        @click="confirm"
                    >
                        {{ pending ? 'Enregistrement…' : confirmLabel }}
                    </button>
                </slot>
            </footer>
        </template>
    </dialog>
</template>
