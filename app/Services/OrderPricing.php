<?php

namespace App\Services;

use App\Models\PromoCode;

/**
 * DEMANDES 07 / 09 : les mêmes règles que le store panier, vérifiées par le serveur.
 */
class OrderPricing
{
    public const LOYALTY_THRESHOLD = 25000;

    public const LOYALTY_PERCENT = 5;

    /**
     * Retourne la meilleure remise : fidélité (5 % dès 25 000 FCFA) ou code promo.
     * Les deux ne se cumulent jamais.
     *
     * @return array{discount:int,label:?string,code:?string}
     */
    public static function bestDiscount(int $subtotal, ?PromoCode $promo): array
    {
        $loyalty = $subtotal >= self::LOYALTY_THRESHOLD
            ? (int) round($subtotal * self::LOYALTY_PERCENT / 100)
            : 0;

        $promoDiscount = $promo && $promo->isUsable()
            ? (int) round($subtotal * $promo->percent / 100)
            : 0;

        if ($promoDiscount === 0 && $loyalty === 0) {
            return ['discount' => 0, 'label' => null, 'code' => null];
        }

        if ($promoDiscount >= $loyalty) {
            return [
                'discount' => $promoDiscount,
                'label' => "Réduction ({$promo->percent} %)",
                'code' => $promo->code,
            ];
        }

        return [
            'discount' => $loyalty,
            'label' => 'Fidélité ('.self::LOYALTY_PERCENT.' %)',
            'code' => null,
        ];
    }
}
