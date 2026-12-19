<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';

/**
 * DEMANDE 06 : un tiroir réutilisable.
 * Slots : header, default, footer. Prop open, événement close.
 * Échap et le clic sur le fond ferment le tiroir ; le focus revient ensuite au bouton d'origine.
 */
const props = defineProps({
    open: {
        type: Boolean,
        required: true,
    },
    title: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['close']);

const panel = ref(null);
let lastFocused = null;

function onKeydown(event) {
    if (event.key === 'Escape') {
        emit('close');
    }
}

watch(
    () => props.open,
    async (open) => {
        if (open) {
            lastFocused = document.activeElement;
            document.addEventListener('keydown', onKeydown);
            await nextTick();
            panel.value?.focus();
        } else {
            document.removeEventListener('keydown', onKeydown);
            lastFocused?.focus?.();
        }
    },
);

onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Teleport to="body">
        <Transition name="drawer">
            <div
                v-if="open"
                class="overlay"
                role="dialog"
                aria-modal="true"
                aria-labelledby="drawer-title"
                @click.self="emit('close')"
            >
                <div ref="panel" class="drawer-panel" tabindex="-1" data-component="BaseDrawer">
                    <header class="dialog-header">
                        <div>
                            <slot name="header">
                                <h2 id="drawer-title">{{ title }}</h2>
                            </slot>
                        </div>
                        <button aria-label="Fermer" class="icon-button" type="button" @click="emit('close')">
                            <Icon name="close" :size="18" />
                        </button>
                    </header>
                    <div class="drawer-body">
                        <slot />
                    </div>
                    <footer v-if="$slots.footer" class="dialog-footer">
                        <slot name="footer" />
                    </footer>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
