<script setup>
// Les boutons − et + autour d'un champ quantité (data-component="QuantityControl")
const props = defineProps({
    modelValue: {
        type: Number,
        required: true,
    },
    max: {
        type: Number,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
    min: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['update:modelValue']);

function update(value) {
    const number = Math.floor(Number(value));
    const safe = Number.isNaN(number) ? props.min : Math.max(props.min, Math.min(number, props.max));
    emit('update:modelValue', safe);
}
</script>

<template>
    <div class="quantity" data-component="QuantityControl">
        <button
            :aria-label="'Diminuer la quantité de ' + label"
            data-action="diminuer-quantite"
            type="button"
            :disabled="modelValue <= min"
            @click="update(modelValue - 1)"
        >
            −
        </button>
        <input
            :aria-label="'Quantité de ' + label"
            :max="max"
            :min="min"
            name="quantity"
            step="1"
            type="number"
            :value="modelValue"
            @change="update($event.target.value)"
        />
        <button
            :aria-label="'Augmenter la quantité de ' + label"
            data-action="augmenter-quantite"
            type="button"
            :disabled="modelValue >= max"
            @click="update(modelValue + 1)"
        >
            +
        </button>
    </div>
</template>
