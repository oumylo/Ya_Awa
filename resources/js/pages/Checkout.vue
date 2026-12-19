<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';
import { computed, nextTick, ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import OrderSummary from '@/components/OrderSummary/OrderSummary.vue';
import { useFetch } from '@/composables/useFetch.js';
import { useNotifications } from '@/composables/notifications.js';
import { api } from '@/lib/api.js';
import { useCartStore } from '@/stores/cart.js';
import { money } from '@/utils/domain.js';

/**
 * DEMANDES 08 / 09 / 18 / 24 : la commande.
 * - useForm de VeeValidate valide les champs ;
 * - le bouton est bloqué pendant l'envoi (pas de double commande) ;
 * - en cas d'erreur, le formulaire et le panier sont conservés ;
 * - les prix et les stocks sont revérifiés avant le POST.
 */
const cart = useCartStore();
const notifications = useNotifications();

// DEMANDE 09 : les quartiers viennent de l'API
const { data: zones, error: zonesError, loading: zonesLoading, retry: reloadZones } = useFetch('/api/zones');

const { defineField, errors, handleSubmit, setErrors, setFieldValue, setFieldError, values } = useForm({
    initialValues: {
        fullName: '',
        phone: '',
        zoneId: '',
        fulfillmentMode: 'PICKUP',
        address: '',
        note: '',
    },
    validationSchema: {
        fullName: (value) => (value && value.trim().length >= 2) || 'Le nom complet est obligatoire.',
        phone: (value) => /^(\+221)?[\s.]*(\d[\s.]*){9}$/.test(value || '') || 'Saisissez neuf chiffres après l’indicatif facultatif +221.',
        zoneId: (value) => Boolean(value) || 'Choisissez votre quartier.',
        fulfillmentMode: (value) => ['PICKUP', 'DELIVERY'].includes(value) || 'Choisissez un mode de récupération.',
        address: (value, { form }) => form.fulfillmentMode !== 'DELIVERY' || Boolean(value && value.trim()) || 'L’adresse est obligatoire pour une livraison.',
        note: (value) => !value || value.length <= 500 || 'La précision ne doit pas dépasser 500 caractères.',
    },
});

const [fullName] = defineField('fullName');
const [phone] = defineField('phone');
const [zoneId] = defineField('zoneId');
const [fulfillmentMode] = defineField('fulfillmentMode');
const [address] = defineField('address');
const [note] = defineField('note');

// DEMANDE 09 : en retrait, l'adresse disparaît et n'est plus demandée
watch(fulfillmentMode, (mode) => {
    if (mode === 'PICKUP') {
        setFieldValue('address', '');
        setFieldError('address', undefined);
    }
});

const selectedZone = computed(() => zones.value?.find((zone) => String(zone.id) === String(values.zoneId)) || null);

// DEMANDE 09 : les frais de livraison sont recalculés à chaque changement
const deliveryFee = computed(() => {
    if (values.fulfillmentMode !== 'DELIVERY' || !selectedZone.value) {
        return 0;
    }
    return selectedZone.value.delivery_fee;
});

const total = computed(() => cart.totalWithoutDelivery + deliveryFee.value);

const summaryItems = computed(() => cart.lines.map((line) => ({
    name: line.name,
    quantity: line.quantity,
    line_total: line.price * line.quantity,
})));

// DEMANDE 18 : référence de template pour placer le curseur sur le premier champ invalide
const form = ref(null);
const fieldOrder = ['fullName', 'phone', 'zoneId', 'fulfillmentMode', 'address', 'note'];

async function focusFirstError() {
    await nextTick();
    const first = fieldOrder.find((field) => errors.value[field]);
    if (first) {
        form.value?.querySelector(`[name="${first}"]`)?.focus();
    }
}

const errorCount = computed(() => Object.values(errors.value).filter(Boolean).length);
const triedOnce = ref(false);

const pending = ref(false);
const failure = ref('');

// DEMANDE 24 : prix changés => on montre le nouveau total et on redemande une confirmation
const priceNotice = ref(null);

async function sendOrder(formValues) {
    const order = await api('/api/orders', {
        method: 'POST',
        body: {
            ...formValues,
            zoneId: Number(formValues.zoneId),
            promoCode: cart.promo?.code || null,
            lines: cart.lines.map((line) => ({
                productId: line.productId,
                quantity: line.quantity,
                price: line.price,
            })),
        },
    });

    cart.clear();
    notifications.success(`Commande ${order.reference} enregistrée. Merci !`);
    router.visit(`/commande/confirmation/${order.reference}`);
}

const submit = handleSubmit(async (formValues) => {
    // Empêcher les doubles envois
    if (pending.value) {
        return;
    }

    pending.value = true;
    failure.value = '';

    try {
        // DEMANDE 24 : on recharge les produits avant d'envoyer, sauf si le client vient de confirmer le nouveau total
        if (!priceNotice.value) {
            const oldTotal = total.value;
            const changes = await cart.recheck();

            if (changes.length) {
                priceNotice.value = { changes, oldTotal };
                return;
            }
        }

        if (!cart.isValid) {
            failure.value = 'Votre panier doit être ajusté : un produit n’est plus disponible en quantité suffisante.';
            return;
        }

        await sendOrder(formValues);
        priceNotice.value = null;
    } catch (error) {
        if (error.status === 409 && error.data?.products) {
            const oldTotal = total.value;
            const changes = cart.syncWithProducts(error.data.products);
            priceNotice.value = { changes, oldTotal };
        } else if (error.status === 422 && error.data?.code === 'STOCK') {
            cart.syncWithProducts(error.data.products);
            failure.value = 'Votre panier doit être ajusté : un produit n’est plus disponible en quantité suffisante.';
        } else if (error.status === 422 && error.data?.code === 'PROMO') {
            cart.removeCode();
            failure.value = `${error.data.message} Le code a été retiré : vérifiez le nouveau total.`;
        } else if (error.status === 422 && error.data?.errors) {
            setErrors(Object.fromEntries(
                Object.entries(error.data.errors).map(([field, messages]) => [field, messages[0]]),
            ));
            focusFirstError();
        } else {
            failure.value = 'Impossible de terminer l’enregistrement. Vos coordonnées et votre panier sont conservés. Vérifiez votre connexion avant de recommencer.';
        }
    } finally {
        pending.value = false;
    }
}, () => {
    triedOnce.value = true;
    focusFirstError();
});
</script>

<template>
    <Head title="Commander" />

    <div class="container page-space">
        <nav aria-label="Fil d’Ariane" class="breadcrumbs">
            <Link href="/">Accueil</Link>
            <Icon name="chevron" :size="12" />
            <Link href="/panier">Panier</Link>
            <Icon name="chevron" :size="12" />
            <span aria-current="page">Commander</span>
        </nav>
        <header class="page-title">
            <div>
                <p class="overline">DERNIÈRE ÉTAPE</p>
                <h1>On prépare votre marché ?</h1>
                <p class="muted">Vos coordonnées, votre mode de récupération, et c’est parti.</p>
            </div>
        </header>

        <section v-if="!cart.lineCount" class="panel state">
            <Icon name="bag" :size="28" />
            <h3>Votre panier est vide.</h3>
            <p>Ajoutez quelques produits avant de commander.</p>
            <Link class="btn" href="/boutique">Faire mon marché</Link>
        </section>

        <div v-else class="checkout-grid">
            <form ref="form" class="panel checkout-form" data-component="CheckoutForm" novalidate @submit.prevent="submit">
                <h2>Vos informations</h2>

                <p v-if="triedOnce && errorCount" class="notice danger" role="alert">
                    Le formulaire contient {{ errorCount }} erreur(s). Aucune commande n’a été enregistrée.
                </p>
                <div v-if="failure" class="notice danger" role="alert">
                    <strong>La commande n’a pas été confirmée.</strong>
                    <p class="mb-0">{{ failure }}</p>
                    <Link v-if="cart.problems.length" class="text-button" href="/panier">Ajuster mon panier</Link>
                </div>

                <div class="form-grid">
                    <label class="field span-2" for="field-fullName">
                        Nom complet *
                        <input id="field-fullName" v-model="fullName" autocomplete="name" :aria-invalid="Boolean(errors.fullName)" name="fullName" type="text" />
                        <span class="field-error">{{ errors.fullName }}</span>
                    </label>
                    <label class="field" for="field-phone">
                        Téléphone *
                        <input id="field-phone" v-model="phone" autocomplete="tel" :aria-invalid="Boolean(errors.phone)" name="phone" placeholder="+221 00 000 00 00" type="tel" />
                        <span class="field-error">{{ errors.phone }}</span>
                    </label>
                    <label class="field" for="field-zoneId">
                        Quartier *
                        <select id="field-zoneId" v-model="zoneId" :aria-invalid="Boolean(errors.zoneId)" :disabled="zonesLoading" name="zoneId">
                            <option value="">{{ zonesLoading ? 'Chargement des quartiers…' : 'Choisir mon quartier' }}</option>
                            <option v-for="zone in zones || []" :key="zone.id" :value="String(zone.id)">
                                {{ zone.name }}
                            </option>
                        </select>
                        <span class="field-error">{{ errors.zoneId }}</span>
                        <button v-if="zonesError" class="text-button" type="button" @click="reloadZones">
                            Les quartiers n’ont pas pu être chargés. Réessayer
                        </button>
                    </label>

                    <fieldset class="span-2 fulfillment">
                        <legend>Comment récupérer vos produits ?</legend>
                        <label :class="{ selected: fulfillmentMode === 'PICKUP' }">
                            <input v-model="fulfillmentMode" name="fulfillmentMode" type="radio" value="PICKUP" />
                            <span>
                                <strong>Retrait en boutique</strong>
                                <small>Chez Awa, à Castors · gratuit</small>
                            </span>
                        </label>
                        <label :class="{ selected: fulfillmentMode === 'DELIVERY' }">
                            <input v-model="fulfillmentMode" name="fulfillmentMode" type="radio" value="DELIVERY" />
                            <span>
                                <strong>Livraison à domicile</strong>
                                <small>Dans les quartiers desservis</small>
                            </span>
                        </label>
                    </fieldset>

                    <!-- DEMANDE 09 : l'adresse n'existe que pour une livraison -->
                    <label v-if="fulfillmentMode === 'DELIVERY'" class="field span-2" for="field-address">
                        Adresse et indications *
                        <textarea id="field-address" v-model="address" :aria-invalid="Boolean(errors.address)" name="address" rows="3"></textarea>
                        <span class="field-error">{{ errors.address }}</span>
                    </label>

                    <label class="field span-2" for="field-note">
                        Une précision ? <span class="muted">(facultatif)</span>
                        <textarea id="field-note" v-model="note" maxlength="500" name="note" placeholder="Exemple : regrouper les produits dans un seul panier." rows="3"></textarea>
                        <span class="field-error">{{ errors.note }}</span>
                    </label>
                </div>

                <p class="inline-notice mt">
                    <Icon name="pin" :size="16" />
                    <template v-if="fulfillmentMode === 'PICKUP'">Retrait chez Awa, à Castors. Aucun frais de livraison.</template>
                    <template v-else-if="selectedZone">Livraison à {{ selectedZone.name }} : {{ money(selectedZone.delivery_fee) }}.</template>
                    <template v-else>Choisissez votre quartier pour connaître les frais de livraison.</template>
                </p>

                <!-- DEMANDE 24 : le prix a changé, une nouvelle confirmation est demandée -->
                <div v-if="priceNotice" class="notice warning-notice mt" role="alert">
                    <strong>Votre panier a été mis à jour.</strong>
                    <p v-for="change in priceNotice.changes" :key="change.name" class="mb-0">
                        Le prix de {{ change.name }} est passé de {{ money(change.oldPrice) }} à {{ money(change.newPrice) }}.
                    </p>
                    <p class="mb-0">
                        Ancien total : {{ money(priceNotice.oldTotal) }} · Nouveau total : <strong>{{ money(total) }}</strong>.
                        Aucune commande n’a été envoyée.
                    </p>
                </div>

                <button class="btn full" data-action="soumettre-commande" type="submit" :disabled="pending">
                    <template v-if="pending">Enregistrement…</template>
                    <template v-else-if="priceNotice">Confirmer le nouveau total</template>
                    <template v-else>Confirmer ma commande</template>
                    <Icon name="arrowRight" />
                </button>
                <small class="muted">Données fictives uniquement. Aucun numéro ne sera contacté.</small>
            </form>

            <OrderSummary
                :items="summaryItems"
                :subtotal="cart.subtotal"
                :discount="cart.discount.amount"
                :discount-label="cart.discount.label || 'Réduction'"
                :delivery-fee="deliveryFee"
                :total="total"
                sticky
            />
        </div>
    </div>
</template>
