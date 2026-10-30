<script setup>
    const props = defineProps({
        categorie: Object
    })
</script>

<template>
     <!-- DEMANDE 01 / 03 — À PROGRAMMER : Utiliser les catégories de l’API pour les images, la couleur CSS et le filtre. -->
      <a class="category" href="categories/cereales.html" 
            :style="{ '--category-color': categorie.color }"
            >
            
       <img alt="" height="48" :src="categorie.image" width="56"/>
       <span>
        {{ categorie.name }}
       </span>
      </a>
</template>
