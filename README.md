# Teranga Market – Boutique de quartier en Vue 3 et Laravel

Teranga Market est la boutique en ligne d'Awa, une commerçante de Castors (Dakar). Les clients font leur marché, appliquent un code promo, commandent en retrait ou en livraison, puis suivent leur commande avec une référence. Awa gère ses produits, ses commandes et ses statistiques dans l'**Espace Awa**.

Projet de synthèse Vue 3 (M. Aly Tall Niang), réalisé à partir du template HTML/CSS « Teranga Market » et de ses 24 demandes.

## Fonctionnalités

**Côté client**
- Accueil avec les produits du moment, boutique avec recherche, catégories, disponibilité, tri, vue grille ou liste
- Fiche produit chargée depuis l'API, avec états « chargement » et « introuvable »
- Panier (store Pinia) gardé dans le navigateur, accessible partout dans un tiroir
- Codes promo et remise fidélité (5 % dès 25 000 FCFA) : seule la meilleure remise est retenue
- Commande avec validation VeeValidate, retrait gratuit ou livraison selon le quartier
- Prix et stocks revérifiés avant l'envoi : si un prix a changé, une nouvelle confirmation est demandée
- Confirmation avec référence, puis suivi de la commande en cinq étapes

**Espace Awa**
- Vue d'ensemble : indicateurs, dernières commandes
- Produits : ajout, modification, désactivation et réactivation
- Commandes : présentation tableau ou cartes, transitions de statut autorisées uniquement, annulation avec restitution du stock
- Statistiques : les cinq produits les plus commandés et la répartition des statuts
- Préférences : thème clair ou sombre, modes d'affichage, gardés dans le navigateur

## Technologies

| Partie | Technologies |
| --- | --- |
| Front-end | Vue 3 (`<script setup>`), Inertia.js, Pinia, VeeValidate, Vite |
| Back-end | Laravel 13, API JSON (`routes/api.php`) |
| Base de données | MySQL |
| Tests | Pest (49 tests) |

## Les 24 demandes dans le code

Chaque endroit important porte un commentaire `DEMANDE XX`.

| Demande | Où |
| --- | --- |
| 01 Boutique liée aux données | `pages/Welcome.vue`, `components/HeroBanner`, `components/CategoryCard` |
| 02 ProductCard et badges | `components/ProductCard`, `components/StockBadge` |
| 03 Filtres | `pages/Welcome.vue`, `utils/domain.js` |
| 04 Fiche produit | `pages/Product.vue` (identifiant de route, API, watch, chargement, introuvable) |
| 05 Store panier | `stores/cart.js`, `pages/Cart.vue` |
| 06 Tiroir panier | `components/BaseDrawer`, `components/CartContent`, `components/CartDrawer` |
| 07 Codes et fidélité | `components/PromoCode`, `utils/pricing.js`, `app/Services/OrderPricing.php` |
| 08 Formulaire de commande | `pages/Checkout.vue` (useForm, double envoi bloqué, formulaire conservé) |
| 09 Frais par quartier | `pages/Checkout.vue` (quartiers de l'API, watcher du mode) |
| 10 Confirmation et suivi | `pages/Confirmation.vue`, `pages/Track.vue` |
| 11 Layouts | `layouts/AppLayout.vue` (public), `layouts/AdminLayout.vue`, `components/PagePanel` |
| 12 Ajouter un produit | `pages/admin/ProductCreate.vue`, `components/ProductForm` |
| 13 Modifier un produit | `pages/admin/ProductEdit.vue`, `components/ProductForm` (copie de la prop) |
| 14 Désactiver un produit | `pages/admin/Products.vue` |
| 15 Présentation des commandes | `pages/admin/Orders.vue` (`<component :is>`), `components/OrdersTable`, `components/OrdersCards` |
| 16 Traiter les commandes | `stores/orders.js`, `pages/admin/OrderDetail.vue`, `app/Http/Controllers/Api/Admin/OrderController.php` |
| 17 Notifications | `composables/notifications.js` (provide/inject), `components/NotificationCenter` |
| 18 Focus | `directives/focus.js` (v-focus), premier champ invalide dans `Checkout.vue` et `ProductForm` |
| 19 Préférences | `stores/preferences.js`, `composables/useTheme.js`, `pages/admin/Preferences.vue` |
| 20 Chargement à la demande | `pages/admin/Statistics.vue` (`defineAsyncComponent`), `components/AsyncState` |
| 21 Indicateurs | `components/StatCards`, `components/StatisticsPanel` |
| 22 Composables | `composables/useFetch.js`, `composables/useDebounce.js` |
| 23 Fenêtres réutilisables | `components/BaseModal` (slots nommés et scoped slots, Échap, focus, état pending) |
| 24 Application cohérente | `stores/cart.js` (`recheck`, `syncWithProducts`), `pages/Checkout.vue`, `app/Http/Controllers/Api/OrderController.php` |

Les chemins front-end sont dans `resources/js/`.

**Différence avec le sujet :** le sujet prévoit Vue Router et JSON Server. Ce projet utilise Laravel avec Inertia : les routes sont dans `routes/web.php`, l'API dans `routes/api.php`, et le layout persistant d'Inertia joue le rôle du `RouterView` des routes imbriquées.

## Installation en local

Prérequis : PHP 8.3, Composer, Node.js et MySQL.

```bash
git clone https://github.com/oumylo/vue_ya_awa.git
cd vue_ya_awa
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Créez la base de données dans MySQL :

```sql
CREATE DATABASE teranga_market;
```

Renseignez votre mot de passe MySQL dans `.env` (`DB_PASSWORD`), puis :

```bash
php artisan migrate --seed
composer run dev
```

Le site est disponible sur `http://localhost:8000`. L'Espace Awa est sur `/admin`.

## Données de démonstration

| Élément | Valeur |
| --- | --- |
| Code promo valide | `TERANGA10` (−10 %) |
| Code expiré | `BIENVENUE15` |
| Code désactivé | `AWA20` |
| Remise fidélité | 5 % dès 25 000 FCFA |
| Commande de démonstration | `TM-DEMO-001` (et `TM-DEMO-002` à `TM-DEMO-010`) |
| Frais de livraison | Castors 500, Liberté 6 1 000, Grand-Yoff 1 500, Ouakam 2 000, Parcelles Assainies 2 500 FCFA |

Le scénario du template donne le même résultat : 1 sac de riz, 2 kg d'oignons et 1 sachet de bissap avec `TERANGA10`, livrés à Ouakam = **20 090 FCFA**.

## Tests

```bash
php artisan test
```

Les tests de `tests/Feature/ShopApiTest.php` vérifient les règles métier : totaux et remises, codes expirés, prix modifié, stock insuffisant, adresse obligatoire en livraison, transitions de statut, restitution du stock et produits désactivés.

## Limites

L'Espace Awa n'est pas protégé par une connexion, comme dans le sujet. Les données sont fictives et aucun paiement n'est réalisé.

## Autrice

**Oumy LO** – [github.com/oumylo](https://github.com/oumylo)# Ya_Awa
