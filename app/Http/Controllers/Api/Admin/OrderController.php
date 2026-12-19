<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // DEMANDES 15 / 16 / 21 : toutes les commandes, les plus récentes d'abord
    public function index(): JsonResponse
    {
        $orders = Order::with(['zone', 'items', 'events'])->latest()->get();

        return response()->json($orders->map(fn ($order) => $order->toApiArray()));
    }

    public function show(string $reference): JsonResponse
    {
        $order = Order::with(['zone', 'items', 'events'])->where('reference', $reference)->first();

        if (! $order) {
            return response()->json(['message' => 'Commande introuvable.'], 404);
        }

        return response()->json($order->toApiArray());
    }

    // DEMANDE 16 : seulement les transitions prévues ; l'annulation restitue le stock
    public function updateStatus(Request $request, string $reference): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Order::STATUSES))],
        ]);

        return DB::transaction(function () use ($data, $reference) {
            $order = Order::with('items')->where('reference', $reference)->lockForUpdate()->firstOrFail();

            if (! $order->canMoveTo($data['status'])) {
                return response()->json([
                    'message' => 'Ce changement de statut n’est pas autorisé.',
                ], 422);
            }

            if ($data['status'] === 'ANNULEE') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->status = $data['status'];
            $order->save();

            $order->events()->create([
                'status' => $data['status'],
                'label' => $data['status'] === 'ANNULEE'
                    ? 'Commande annulée, stock restitué'
                    : Order::STATUSES[$data['status']],
                'created_at' => now(),
            ]);

            return response()->json($order->fresh(['zone', 'items', 'events'])->toApiArray());
        });
    }
}
