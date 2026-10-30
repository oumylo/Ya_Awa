<script setup>
import CategoryCard from '@/components/CategoryCard/CategoryCard.vue';
import HeroBanner from '@/components/HeroBanner/HeroBanner.vue';
import ProductCard from '@/components/ProductCard/ProductCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { computed, reactive, watch } from 'vue';
import { filterProducts } from '@/utils/domain.js';

// const props = defineProps({
//     products: Array,
//     categories: Array,
//     isHome : Boolean
// })
const props = defineProps({
    products: {
    type: Array,
    required: true,
    },
    categories: {
    type: Array,
    required: true,
    },
    isHome: {
    type: Boolean,
    default: false,
    },
    initialSearch: {
    type: String,
    default: "",
    },
    initialCategory: {
    type: String,
    default: "",
    },

});


// const featuredProducts = computed(() => {
//     return props.products
//     .filter((product) => product.featured)
//     .slice(0, 8);
// });
// const displayedProducts = computed(() => {
//     return props.isHome
//     ? featuredProducts.value
//     : props.products;
// });
 
const featured = computed(() => {
    return props.products
        .filter((p) => p.featured)
        .slice(0, 8);
});

const filters = reactive({
    search: '',
    categoryId: '',
    availability: 'all',
    sort: 'name',
});

function reset() {
    Object.assign(filters, {
        search: '',
        categoryId: '',
        availability: 'all',
        sort: 'name',
    });
}

watch(
    () => [props.initialSearch, props.initialCategory],
    () => {
        filters.search = props.initialSearch || '';
        filters.categoryId = props.initialCategory || '';
    },
    { immediate: true },
);

const visible = computed(() =>
    filterProducts(props.products, filters)
);

const listed = computed(() => {
    const noFilter =
        !filters.search &&
        !filters.categoryId &&
        filters.availability === 'all' &&
        filters.sort === 'name';

    return props.isHome && noFilter
        ? featured.value
        : visible.value;
});
</script>

<template>

    <div>
  <AppLayout>
  
   <div class="container page-space">
    <!-- DEMANDE 01 — À PROGRAMMER : Lier le nom, le slogan, le logo et les images avec les données de la boutique. -->
   <HeroBanner
        v-if="props.isHome"
        title="Teranga Market"
        slogan="Le marché, autrement."
        logo="/logo.svg"
        />
    <section class="categories-section">
        
        <div class="categories">
        <CategoryCard 
            v-for="categorie in categories " :key="categorie.id"
            :categorie="categorie"
            >
        </CategoryCard>
        </div>
    </section>
    <button type="button" @click="reset">
    Réinitialiser
</button>
    <section id="catalogue">
     <div class="section-heading">
      <div>
       <p class="overline">
        LA SÉLECTION D’AWA
       </p>
       <h2>
        Nos produits du moment
       </h2>
      </div>
      <Link class="text-button" href="/boutique">
       Tout le marché
       <svg aria-hidden="true" class="icon" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24" width="16">
        <path d="M5 12h14m-5-5 5 5-5 5">
        </path>
       </svg>
      </Link>
     </div>
     <p>{{ listed.length }} produit(s)</p>
     <p v-if="!listed.length" class="state">
        Aucun produit à présenter pour le moment.
    </p>
     <div class="product-grid">
      <!-- DEMANDE 02 / 05 — À PROGRAMMER : Transformer cette carte en ProductCard, déclarer les props et émettre add. Répéter les cartes depuis les données. -->
     
      <!-- DEMANDE 02 / 05 — À PROGRAMMER : Transformer cette carte en ProductCard, déclarer les props et émettre add. Répéter les cartes depuis les données. -->
        <ProductCard
            v-for="product in listed" 
            :key="product.id"
            :product="product"
            @add="add"

             
             >
        </ProductCard >
  
     </div>
    </section>


    <section class="loyalty-banner mt">
     <div>
      <p class="overline">
       LES PETITS GESTES QUI COMPTENT
      </p>
      <h2>
       Un panier généreux, une attention en plus.
      </h2>
      <p>
       5 % de réduction dès 25 000 FCFA. Avec TERANGA10, profitez de 10 % : seule la meilleure remise est retenue.
      </p>
     </div>
     <span class="coupon">
      TERANGA10
      <small>
       Votre code de démonstration
      </small>
     </span>
    </section>
    <section class="promise-strip">
     <div>
      <svg aria-hidden="true" class="icon" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24" width="20">
       <path d="M6 7h12l2 14H4L6 7Zm3 0V5a3 3 0 0 1 6 0v2">
       </path>
      </svg>
      <strong>
       Votre marché, à votre rythme
      </strong>
      <span>
       Préparez votre panier depuis chez vous.
      </span>
     </div>
     <div>
      <svg aria-hidden="true" class="icon" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24" width="20">
       <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0">
       </path>
      </svg>
      <strong>
       Au cœur du quartier
      </strong>
      <span>
       Retrait à Castors ou livraison à domicile.
      </span>
     </div>
     <div>
      <svg aria-hidden="true" class="icon" fill="none" height="20" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24" width="20">
       <path d="M20 3C8 2 2 8 5 15s17 4 15-12ZM5 20l10-10">
       </path>
      </svg>
      <strong>
       Le plaisir de partager
      </strong>
      <span>
       Des essentiels et des saveurs bien de chez nous.
      </span>
     </div>
    </section>
    <p class="template-note">
     <svg aria-hidden="true" class="icon" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24" width="16">
      <path d="m8 6-6 6 6 6m8-12 6 6-6 6M14 3l-4 18">
      </path>
     </svg>
     <span>
      Les données sont des exemples fixes. Les actions métier seront programmées par les étudiants.
     </span>
    </p>
   </div>
  
  </AppLayout>
  
    </div>
</template>

<style>

</style>