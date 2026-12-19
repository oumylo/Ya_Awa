<script setup>
import { computed } from 'vue';
import { STATUS_LABELS, STEPS } from '@/utils/orders.js';

// DEMANDE 10 : les cinq étapes d'une commande
const props = defineProps({
    status: { type: String, required: true },
});

const currentIndex = computed(() => STEPS.indexOf(props.status));
</script>

<template>
    <ol class="timeline" data-component="OrderTimeline">
        <li
            v-for="(step, index) in STEPS"
            :key="step"
            :class="{ done: index <= currentIndex }"
            :aria-current="index === currentIndex ? 'step' : undefined"
        >
            <span>{{ index + 1 }}</span>
            {{ STATUS_LABELS[step] }}
        </li>
    </ol>
</template>
