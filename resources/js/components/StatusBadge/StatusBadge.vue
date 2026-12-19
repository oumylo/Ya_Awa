<script setup>
import { computed } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import { STATUS_LABELS, STATUS_TONES } from '@/utils/orders.js';

const props = defineProps({
    status: {
        type: String,
        required: true,
        validator: (value) => Object.keys(STATUS_LABELS).includes(value),
    },
});

const icon = computed(() => {
    if (props.status === 'ANNULEE') return 'close';
    if (['PRETE', 'TERMINEE'].includes(props.status)) return 'check';
    return 'clock';
});
</script>

<template>
    <span class="status-badge" :class="STATUS_TONES[status]" :data-status="status">
        <Icon :name="icon" :size="12" />
        {{ STATUS_LABELS[status] }}
    </span>
</template>
