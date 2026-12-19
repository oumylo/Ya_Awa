<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('active', true)
            // ->where('featured', true)
            ->orderBy('name')
            ->get()
            ->map(fn ($product) => $product->toCatalogArray());

        $categories = Category::orderBy('id')
            ->get()
            ->map(fn ($category) => $category->toCatalogArray());

        return Inertia::render('Welcome', [
            'products' => $products,
            'categories' => $categories,
            'isHome' => $request->routeIs('home'),
            'initialSearch' => (string) $request->query('q', ''),
            'initialCategory' => (string) $request->query('categorie', ''),
        ]);
    }

    // DEMANDE 04 : la page reçoit seulement l'identifiant ; le produit est chargé depuis l'API
    public function show(int $product)
    {
        return Inertia::render('Product', [
            'productId' => $product,
        ]);
    }
}
