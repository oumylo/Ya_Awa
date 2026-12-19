<script setup>
import Icon from '@/components/Icon/Icon.vue';

// DEMANDE 20 : affiché si le composant asynchrone n'a pas pu être chargé
</script>

<template>
    <div class="panel state state-error" role="alert">
        <Icon name="alert" :size="24" />
        <h3>Le module n’a pas pu être chargé.</h3>
        <p>Vérifiez la connexion puis rechargez la page.</p>
    </div>
</template>
