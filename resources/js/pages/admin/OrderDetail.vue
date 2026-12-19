<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import BaseModal from '@/components/BaseModal/BaseModal.vue';
import OrderSummary from '@/components/OrderSummary/OrderSummary.vue';
import OrderTimeline from '@/components/OrderTimeline/OrderTimeline.vue';
import PagePanel from '@/components/PagePanel/PagePanel.vue';
import StatusBadge from '@/components/StatusBadge/StatusBadge.vue';
import { useNotifications } from '@/composables/notifications.js';
import { useOrdersStore } from '@/stores/orders.js';
import { useProductsStore } from '@/stores/products.js';
import { ACTION_LABELS, STATUS_LABELS, TRANSITIONS, formatDate } from '@/utils/orders.js';

// DEMANDE 16 : le détail d'une commande et ses transitions
const props = defineProps({
    reference: { type: String, required: true },
});

const orders = useOrdersStore();
const products = useProductsStore();
const notifications = useNotifications();

const loading = ref(true);
const notFound = ref(false);

onMounted(async () => {
    try {
        await orders.loadOne(props.reference);
    } catch (error) {
        notFound.value = error.status === 404;
        if (!notFound.value) {
            notifications.error(error.message);
        }
    } finally {
        loading.value = false;
    }
});

const order = computed(() => orders.byReference(props.reference));
const nextStatuses = computed(() => (order.value ? TRANSITIONS[order.value.status] : []));

const pending = ref(false);
const confirmCancel = ref(false);

async function changeStatus(status) {
    if (status === 'ANNULEE' && !confirmCancel.value) {
        confirmCancel.value = true;
        return;
    }

    pending.value = true;
    try {
        await orders.changeStatus(props.reference, status);
        notifications.success(`Commande ${STATUS_LABELS[status].toLowerCase()}.`);
        if (status === 'ANNULEE') {
            products.load(true);
        }
        confirmCancel.value = false;
    } catch (error) {
        notifications.error(error.message);
    } finally {
        pending.value = false;
    }
}
</script>

<template>
    <Head :title="reference" />

    <p v-if="loading && !order" class="state"><span class="spinner"></span> Chargement de la commande…</p>

    <section v-else-if="notFound" class="panel state state-error">
        <h3>Cette commande est introuvable.</h3>
        <Link class="btn" href="/admin/commandes">Toutes les commandes</Link>
    </section>

    <PagePanel v-else-if="order" overline="DÉTAIL DE LA COMMANDE" :title="order.reference" description="Consultez les coordonnées, les articles et les étapes de traitement.">
        <template #actions>
            <Link class="btn secondary" href="/admin/commandes">Toutes les commandes</Link>
        </template>

        <section class="panel">
            <div class="section-heading">
                <StatusBadge :status="order.status" />
                <span class="muted small">{{ formatDate(order.created_at, true) }}</span>
            </div>
            <p v-if="order.status === 'ANNULEE'" class="notice danger">Cette commande est annulée. Son stock a été restitué.</p>
            <OrderTimeline v-else :status="order.status" />
            <div class="row-actions">
                <span v-if="!nextStatuses.length" class="muted small">État final · aucune transition</span>
                <button
                    v-for="next in nextStatuses"
                    :key="next"
                    class="btn small-btn"
                    :class="{ secondary: next === 'ANNULEE' }"
                    data-action="changer-statut"
                    type="button"
                    :disabled="pending"
                    @click="changeStatus(next)"
                >
                    {{ ACTION_LABELS[next] }}
                </button>
            </div>
        </section>

        <div class="checkout-grid">
            <section class="panel">
                <p class="overline">LE CLIENT</p>
                <h2>{{ order.customer_name }}</h2>
                <dl class="info-list">
                    <dt>Téléphone</dt>
                    <dd>{{ order.phone }}</dd>
                    <dt>Quartier</dt>
                    <dd>{{ order.zone }}</dd>
                    <dt>Récupération</dt>
                    <dd>{{ order.fulfillment_mode === 'DELIVERY' ? 'Livraison à domicile' : 'Retrait à Castors' }}</dd>
                    <dt>Adresse</dt>
                    <dd>{{ order.address || 'Retrait chez Awa, à Castors' }}</dd>
                    <dt>Note du client</dt>
                    <dd>{{ order.note || '—' }}</dd>
                </dl>
                <p class="muted small">Les prix et les coordonnées restent figés après l’enregistrement de la commande.</p>

                <h3 class="mt">Historique</h3>
                <div v-for="(event, index) in order.events" :key="index" class="history-line">
                    <span class="history-dot"></span>
                    <div>
                        <strong>{{ event.label }}</strong>
                        <small class="block muted">{{ formatDate(event.created_at, true) }}</small>
                    </div>
                </div>
            </section>

            <OrderSummary
                :items="order.items"
                :subtotal="order.subtotal"
                :discount="order.discount"
                :discount-label="order.discount_label || 'Réduction'"
                :delivery-fee="order.delivery_fee"
                :total="order.total"
            />
        </div>
    </PagePanel>

    <BaseModal
        :open="confirmCancel"
        title="Annuler cette commande ?"
        size="sm"
        confirm-label="Annuler la commande"
        danger
        :pending="pending"
        @close="confirmCancel = false"
        @confirm="changeStatus('ANNULEE')"
    >
        <p>La commande passera à l’état final « Annulée » et son stock sera restitué.</p>
    </BaseModal>
</template>
