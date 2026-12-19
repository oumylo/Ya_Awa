<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    // DEMANDE 07 : vérifier qu'un code existe, est actif et n'a pas expiré
    public function check(Request $request): JsonResponse
    {
        $code = strtoupper(trim((string) $request->input('code')));
        $promo = $code === '' ? null : PromoCode::where('code', $code)->first();

        if (! $promo || ! $promo->isUsable()) {
            return response()->json([
                'valid' => false,
                'message' => 'Ce code est inconnu ou n’est plus valide.',
            ], 422);
        }

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'percent' => (int) $promo->percent,
        ]);
    }
}
