<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // DEMANDES 12 / 13 / 14 : tous les produits, actifs et inactifs
    public function index(): JsonResponse
    {
        return response()->json(Product::orderBy('name')->get()->map(fn ($p) => $p->toCatalogArray()));
    }

    // DEMANDE 12 : ajouter un produit
    public function store(Request $request): JsonResponse
    {
        $product = Product::create($this->validated($request));

        return response()->json($product->toCatalogArray(), 201);
    }

    // DEMANDES 13 / 14 : modifier un produit, ou seulement l'activer / le désactiver
    public function update(Request $request, Product $product): JsonResponse
    {
        $product->fill($this->validated($request, true));
        $product->version = $product->version + 1;
        $product->save();

        return response()->json($product->toCatalogArray());
    }

    private function validated(Request $request, bool $partial = false): array
    {
        $rule = $partial ? 'sometimes' : 'required';

        $data = $request->validate([
            'name' => [$rule, 'string', 'max:255'],
            'category_id' => [$rule, 'integer', 'exists:categories,id'],
            'unit' => [$rule, 'string', 'max:100'],
            'price' => [$rule, 'integer', 'min:1'],
            'sale_price' => ['nullable', 'integer', 'min:1'],
            'stock' => [$rule, 'integer', 'min:0'],
            'origin' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:2048'],
            'active' => ['sometimes', 'boolean'],
            'featured' => ['sometimes', 'boolean'],
        ], [
            'name.required' => 'Le nom du produit est obligatoire.',
            'category_id.required' => 'Choisissez une catégorie.',
            'price.min' => 'Le prix doit être positif.',
            'stock.integer' => 'Le stock doit être un nombre entier.',
        ]);

        // Un prix promotionnel est toujours inférieur au prix normal
        $price = $data['price'] ?? $request->route('product')?->price;
        if (! empty($data['sale_price']) && $price !== null && $data['sale_price'] >= $price) {
            abort(response()->json([
                'message' => 'Le prix promotionnel doit être inférieur au prix normal.',
                'errors' => ['sale_price' => ['Le prix promotionnel doit être inférieur au prix normal.']],
            ], 422));
        }

        if (array_key_exists('image', $data) && empty($data['image'])) {
            $data['image'] = '/images/placeholder.svg';
        }

        return $data;
    }
}
