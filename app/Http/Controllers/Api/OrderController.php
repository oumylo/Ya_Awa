<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Zone;
use App\Services\OrderPricing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * DEMANDES 08 / 09 / 10 / 24 : enregistrer une commande.
     * Le serveur revérifie tout : prix, stock, produits actifs et code promo.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^(\+221)?[\s.]*(\d[\s.]*){9}$/'],
            'zoneId' => ['required', 'integer', 'exists:zones,id'],
            'fulfillmentMode' => ['required', 'in:PICKUP,DELIVERY'],
            'address' => ['nullable', 'required_if:fulfillmentMode,DELIVERY', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
            'promoCode' => ['nullable', 'string', 'max:40'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.productId' => ['required', 'integer'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.price' => ['required', 'integer', 'min:0'],
        ], [
            'fullName.required' => 'Le nom complet est obligatoire.',
            'phone.regex' => 'Saisissez neuf chiffres après l’indicatif facultatif +221.',
            'address.required_if' => 'L’adresse est obligatoire pour une livraison.',
            'lines.required' => 'Votre panier est vide.',
        ]);

        return DB::transaction(function () use ($data) {
            $ids = collect($data['lines'])->pluck('productId')->all();
            $products = Product::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            $problems = [];
            $changedPrices = [];

            foreach ($data['lines'] as $line) {
                $product = $products->get($line['productId']);

                if (! $product || ! $product->active) {
                    $problems[] = ['productId' => $line['productId'], 'message' => 'Ce produit n’est plus disponible.'];
                } elseif ($product->stock < $line['quantity']) {
                    $problems[] = ['productId' => $product->id, 'message' => "Il ne reste que {$product->stock} {$product->unit} de {$product->name}.", 'stock' => (int) $product->stock];
                } elseif ($product->effectivePrice() !== (int) $line['price']) {
                    $changedPrices[] = $product->id;
                }
            }

            // DEMANDE 24 : jamais de commande silencieuse avec un panier invalide
            if ($problems) {
                return response()->json([
                    'code' => 'STOCK',
                    'message' => 'Votre panier doit être ajusté.',
                    'problems' => $problems,
                    'products' => $products->values()->map(fn ($p) => $p->toCatalogArray()),
                ], 422);
            }

            if ($changedPrices) {
                return response()->json([
                    'code' => 'PRICE_CHANGED',
                    'message' => 'Un prix a changé. Vérifiez le nouveau total avant de confirmer.',
                    'products' => $products->values()->map(fn ($p) => $p->toCatalogArray()),
                ], 409);
            }

            $promo = null;
            if (! empty($data['promoCode'])) {
                $promo = PromoCode::where('code', strtoupper(trim($data['promoCode'])))->first();
                if (! $promo || ! $promo->isUsable()) {
                    return response()->json([
                        'code' => 'PROMO',
                        'message' => 'Ce code est inconnu ou n’est plus valide.',
                    ], 422);
                }
            }

            $subtotal = 0;
            foreach ($data['lines'] as $line) {
                $subtotal += $products[$line['productId']]->effectivePrice() * $line['quantity'];
            }

            $discount = OrderPricing::bestDiscount($subtotal, $promo);
            $zone = Zone::findOrFail($data['zoneId']);
            $deliveryFee = $data['fulfillmentMode'] === 'DELIVERY' ? (int) $zone->delivery_fee : 0;

            $order = Order::create([
                'reference' => $this->newReference(),
                'customer_name' => trim($data['fullName']),
                'phone' => preg_replace('/[\s.]/', '', $data['phone']),
                'zone_id' => $zone->id,
                'fulfillment_mode' => $data['fulfillmentMode'],
                'address' => $data['fulfillmentMode'] === 'DELIVERY' ? trim($data['address']) : null,
                'note' => $data['note'] ?? null,
                'status' => 'EN_ATTENTE',
                'promo_code' => $discount['code'],
                'discount_label' => $discount['label'],
                'subtotal' => $subtotal,
                'discount' => $discount['discount'],
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal - $discount['discount'] + $deliveryFee,
            ]);

            foreach ($data['lines'] as $line) {
                $product = $products[$line['productId']];
                $price = $product->effectivePrice();

                $order->items()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit' => $product->unit,
                    'unit_price' => $price,
                    'quantity' => $line['quantity'],
                    'line_total' => $price * $line['quantity'],
                ]);

                // Le stock est retiré une seule fois, à l'enregistrement
                $product->decrement('stock', $line['quantity']);
                $product->increment('version');
            }

            $order->events()->create(['status' => 'EN_ATTENTE', 'label' => 'Commande créée', 'created_at' => now()]);

            return response()->json($order->load(['zone', 'items', 'events'])->toApiArray(), 201);
        });
    }

    // DEMANDE 10 : retrouver une commande par sa référence
    public function show(string $reference): JsonResponse
    {
        $order = Order::with(['zone', 'items', 'events'])
            ->where('reference', strtoupper(trim($reference)))
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Cette référence est introuvable.'], 404);
        }

        return response()->json($order->toApiArray());
    }

    private function newReference(): string
    {
        do {
            $reference = 'TM-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('reference', $reference)->exists());

        return $reference;
    }
}
