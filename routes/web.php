<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;


Route::get('/', [CatalogController::class,'index'])->name('home');
Route::get('/boutique', [CatalogController::class, 'index'])->name('catalog');

// DEMANDE 04 : la fiche lit l'identifiant de la route et charge le produit
Route::get('/produits/{product}', [CatalogController::class, 'show'])    
        ->whereNumber('product')    
        ->name('products.show');

// DEMANDE 05 : la page du panier
Route::inertia('/panier', 'Cart')->name('cart');

// DEMANDES 08 / 09 : la commande
Route::inertia('/commande', 'Checkout')->name('checkout');

// DEMANDE 10 : confirmation et suivi
Route::get('/commande/confirmation/{reference}', fn (string $reference) => inertia('Confirmation', ['reference' => $reference]))
        ->name('checkout.confirmation');
Route::inertia('/suivre', 'Track')->name('track');
Route::get('/suivi/{reference}', fn (string $reference) => inertia('Track', ['reference' => strtoupper($reference)]))
        ->name('track.show');

// DEMANDE 11 : l'Espace Awa (pages dans resources/js/pages/admin, avec AdminLayout)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::inertia('/', 'admin/Dashboard')->name('dashboard');
    Route::inertia('/produits', 'admin/Products')->name('products');
    Route::inertia('/produits/ajouter', 'admin/ProductCreate')->name('products.create');
    Route::get('/produits/{id}/modifier', fn (int $id) => inertia('admin/ProductEdit', ['productId' => $id]))
        ->whereNumber('id')->name('products.edit');
    Route::inertia('/commandes', 'admin/Orders')->name('orders');
    Route::get('/commandes/{reference}', fn (string $reference) => inertia('admin/OrderDetail', ['reference' => $reference]))
        ->name('orders.show');
    Route::inertia('/statistiques', 'admin/Statistics')->name('statistics');
    Route::inertia('/preferences', 'admin/Preferences')->name('preferences');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
