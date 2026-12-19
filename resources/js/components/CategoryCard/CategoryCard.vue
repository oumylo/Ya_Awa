<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    categorie: {
        type: Object,
        required: true,
    },
    selected: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
     <!-- DEMANDE 01 / 03 : catégories de l’API pour les images, la couleur CSS et le filtre. -->
      <Link class="category" :class="{ selected }" :aria-current="selected ? 'true' : undefined" :href="`/boutique?categorie=${categorie.id}`"
            :style="{ '--category-color': categorie.color }"
            >
            
       <img alt="" height="48" :src="categorie.image" width="56"/>
       <span>
        {{ categorie.name }}
       </span>
      </Link>
</template>
