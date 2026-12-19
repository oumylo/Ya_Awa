<script setup>
/**
 * DEMANDE 11 : la structure commune des pages de l'Espace Awa.
 * Slots : actions (boutons du titre), default (contenu), footer (note de bas de page).
 * Le titre peut aussi être remplacé avec le slot title.
 */
const props = defineProps({
    overline: { type: String, default: '' },
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>

<template>
    <div>
        <header class="page-title">
            <div>
                <p v-if="overline" class="overline">{{ overline }}</p>
                <h1>
                    <slot name="title">{{ title }}</slot>
                </h1>
                <p v-if="description || $slots.description" class="muted">
                    <slot name="description">{{ description }}</slot>
                </p>
            </div>
            <div v-if="$slots.actions" class="page-actions">
                <slot name="actions" />
            </div>
        </header>
        <slot />
        <p v-if="$slots.footer" class="panel-footer">
            <slot name="footer" />
        </p>
    </div>
</template>
