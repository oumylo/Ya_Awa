<script setup>
import { ref, watch } from 'vue';
import Icon from '@/components/Icon/Icon.vue';
import { useCartStore } from '@/stores/cart.js';
import { LOYALTY_THRESHOLD } from '@/utils/pricing.js';
import { money } from '@/utils/domain.js';

// DEMANDE 07 : vérifier un code et garder la meilleure remise
const cart = useCartStore();

const props = defineProps({
    inputId: { type: String, default: 'cart-promo-code' },
});

const code = ref(cart.promo?.code || '');
const message = ref('');
const success = ref(Boolean(cart.promo));
const checking = ref(false);

// Les anciens messages disparaissent dès que la saisie change
watch(code, () => {
    message.value = '';
});

async function apply() {
    if (!code.value.trim()) {
        message.value = 'Saisissez un code.';
        success.value = false;
        return;
    }

    checking.value = true;

    try {
        const result = await cart.applyCode(code.value.trim());
        code.value = result.code;
        success.value = true;
        message.value = cart.discount.source === 'promo'
            ? `Code ${result.code} appliqué : −${result.percent} %.`
            : `Code ${result.code} valable, mais la remise fidélité est plus avantageuse.`;
    } catch (error) {
        cart.removeCode();
        success.value = false;
        message.value = error.data?.message || 'Ce code est inconnu ou n’est plus valide.';
    } finally {
        checking.value = false;
    }
}

function removeCode() {
    cart.removeCode();
    code.value = '';
    success.value = false;
}
</script>

<template>
    <div class="promo-box" data-component="PromoCode">
        <label :for="inputId">Un petit avantage pour votre marché ?</label>
        <form class="input-action" @submit.prevent="apply">
            <input
                :id="inputId"
                v-model="code"
                :aria-describedby="inputId + '-message'"
                name="promoCode"
                placeholder="Votre code promo"
            />
            <button class="btn small-btn" data-action="appliquer-code" type="submit" :disabled="checking">
                {{ checking ? '…' : 'Appliquer' }}
            </button>
        </form>
        <p
            v-if="message"
            :id="inputId + '-message'"
            :class="success ? 'code-success' : 'field-error'"
            role="status"
        >
            <Icon v-if="success" name="check" :size="14" />
            {{ message }}
        </p>
        <button v-if="cart.promo" class="text-button" type="button" @click="removeCode">
            Retirer le code {{ cart.promo.code }}
        </button>
        <small>
            La meilleure remise est retenue. Les réductions ne se cumulent pas.
            Fidélité : −5 % dès {{ money(LOYALTY_THRESHOLD) }}.
        </small>
    </div>
</template>
