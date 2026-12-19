<script setup>
// Les icônes du template, regroupées dans un seul composant
const props = defineProps({
    name: {
        type: String,
        required: true,
    },
    size: {
        type: [Number, String],
        default: 20,
    },
});

const paths = {
    close: 'm6 6 12 12M6 18 18 6',
    search: 'm21 21-5-5M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0',
    bag: 'M6 7h12l2 14H4L6 7Zm3 0V5a3 3 0 0 1 6 0v2',
    check: 'm5 12 4 4L19 6',
    arrowRight: 'M5 12h14m-5-5 5 5-5 5',
    arrowLeft: 'M19 12H5m5-5-5 5 5 5',
    code: 'm8 6-6 6 6 6m8-12 6 6-6 6M14 3l-4 18',
    moon: 'M21 13A9 9 0 0 1 11 3a9 9 0 1 0 10 10Z',
    sun: 'M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M5 19l1-1M18 6l1-1M17 12a5 5 0 1 1-10 0 5 5 0 0 1 10 0',
    plus: 'M12 5v14M5 12h14',
    edit: 'm4 16-1 5 5-1L21 7l-4-4L4 16Z',
    chart: 'M4 20h17M8 16v-5m5 5V6m5 10V2',
    chevron: 'm9 5 7 7-7 7',
    shop: 'M3 10h18L19 3H5l-2 7Zm2 0v11h14V10M9 21v-7h6v7',
    leaf: 'M20 3C8 2 2 8 5 15s17 4 15-12ZM5 20l10-10',
    alert: 'm12 3 10 18H2L12 3Zm0 6v5m0 3h.1',
    clock: 'M12 8v5l3 2M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0',
    settings: 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2',
    refresh: 'M20 7V2m0 5h-5M4 17v5m0-5h5M4 9a8 8 0 0 1 14-5l2 3M4 17l2 3a8 8 0 0 0 14-5',
    pin: 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
    list: 'M8 5h13M8 12h13M8 19h13M3 5h.1M3 12h.1M3 19h.1',
    grid: 'M3 3h7v7H3V3Zm11 0h7v7h-7V3ZM3 14h7v7H3v-7Zm11 0h7v7h-7v-7Z',
    info: 'M12 16v-4m0-4h.01M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0',
    truck: 'M2 5h12v12H2V5Zm12 5h4l4 4v3h-8M8 18a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm12 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0',
};
</script>

<template>
    <svg
        aria-hidden="true"
        class="icon"
        fill="none"
        :height="size"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="1.7"
        viewBox="0 0 24 24"
        :width="size"
    >
        <path :d="paths[name]"></path>
    </svg>
</template>
