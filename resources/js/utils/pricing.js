// DEMANDE 07 : les règles de remise (les mêmes que dans app/Services/OrderPricing.php)
export const LOYALTY_THRESHOLD = 25000;
export const LOYALTY_PERCENT = 5;

// La meilleure remise est retenue : fidélité OU code promo, jamais les deux
export function bestDiscount(subtotal, promo) {
    const loyalty = subtotal >= LOYALTY_THRESHOLD
        ? Math.round((subtotal * LOYALTY_PERCENT) / 100)
        : 0;

    const promoDiscount = promo
        ? Math.round((subtotal * promo.percent) / 100)
        : 0;

    if (!promoDiscount && !loyalty) {
        return { amount: 0, label: null, source: null };
    }

    if (promoDiscount >= loyalty) {
        return {
            amount: promoDiscount,
            label: `Réduction (${promo.percent} %)`,
            source: 'promo',
        };
    }

    return {
        amount: loyalty,
        label: `Fidélité (${LOYALTY_PERCENT} %)`,
        source: 'loyalty',
    };
}
