<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <footer class="container site-footer" data-component="AppFooter">
        <div>
            <strong>
                teranga
                <span>market.</span>
            </strong>
            <p>
                Une boutique de quartier. Toute la teranga.
            </p>
        </div>
        <div class="footer-links">
            <Link href="/boutique">Le marché</Link>
            <Link href="/suivre">Suivre ma commande</Link>
            <Link href="/admin">Espace Awa</Link>
        </div>
        <p>
            Projet Vue 3 · Laravel · Inertia · Données fictives
            <br />
            M. Aly Tall Niang · Teranga Market
        </p>
    </footer>
</template>
