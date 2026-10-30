<script setup>
import AppFooter from './AppFooter.vue';
import AppHeader from './AppHeader.vue';


</script>

<template>
  <AppHeader/>
    <main id="main-content"> 
      <slot />
    </main>
  <AppFooter/>
</template>
    
<style>

</style>