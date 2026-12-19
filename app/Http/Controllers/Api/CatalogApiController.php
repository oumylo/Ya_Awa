<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogApiController extends Controller
{
    // DEMANDE 24 : ?ids=1,2 renvoie aussi les produits désactivés, pour revérifier un panier
    public function products(Request $request): JsonResponse
    {
        $query = Product::query()->orderBy('name');

        if ($request->filled('ids')) {
            $ids = array_filter(array_map('intval', explode(',', $request->query('ids'))));
            $query->whereIn('id', $ids);
        } else {
            $query->where('active', true);
        }

        return response()->json($query->get()->map(fn ($product) => $product->toCatalogArray()));
    }

    // DEMANDE 04 : une fiche produit, ou 404 si elle n'existe pas ou n'est plus active
    public function product(int $id): JsonResponse
    {
        $product = Product::where('active', true)->find($id);

        if (! $product) {
            return response()->json(['message' => 'Produit introuvable.'], 404);
        }

        return response()->json($product->toCatalogArray());
    }

    public function categories(): JsonResponse
    {
        return response()->json(Category::orderBy('id')->get()->map(fn ($category) => $category->toCatalogArray()));
    }

    // DEMANDE 09 : les quartiers et leurs frais
    public function zones(): JsonResponse
    {
        return response()->json(Zone::orderBy('id')->get()->map(fn ($zone) => $zone->toApiArray()));
    }
}
