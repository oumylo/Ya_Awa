<script setup>
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    status: {
        type: Number,
        required: true,
    },
})
</script>

<template>
    <Head title="Erreur" />

    <div class="container page-space">
        <h1 v-if="status === 404">
            Page introuvable
        </h1>

        <h1 v-else-if="status === 403">
            Accès refusé
        </h1>

        <h1 v-else>
            Une erreur est survenue
        </h1>

        <p v-if="status === 404">
            La page demandée n'existe pas ou n'est plus disponible.
        </p>

        <p v-else-if="status === 403">
            Tu n'es pas autorisé à accéder à cette page.
        </p>

        <p v-else>
            Une erreur inattendue s'est produite.
        </p>

        <Link href="/boutique" class="back-link">
            ← Retour à la boutique
        </Link>
    </div>
</template>
