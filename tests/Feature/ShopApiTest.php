<?php

use App\Models\Product;

// Tests des règles métier de Teranga Market (API JSON)

beforeEach(function () {
    $this->seed();
});

function cartLines(): array
{
    return [
        ['productId' => 1, 'quantity' => 1, 'price' => 17500],
        ['productId' => 2, 'quantity' => 2, 'price' => 700],
        ['productId' => 17, 'quantity' => 1, 'price' => 1200],
    ];
}

it('enregistre une commande avec la remise et la livraison du template', function () {
    $response = $this->postJson('/api/orders', [
        'fullName' => 'Fatou Démo',
        'phone' => '+221 77 123 45 67',
        'zoneId' => 4,
        'fulfillmentMode' => 'DELIVERY',
        'address' => 'Rue de démonstration',
        'promoCode' => 'TERANGA10',
        'lines' => cartLines(),
    ]);

    $response->assertCreated()
        ->assertJsonPath('subtotal', 20100)
        ->assertJsonPath('discount', 2010)
        ->assertJsonPath('delivery_fee', 2000)
        ->assertJsonPath('total', 20090)
        ->assertJsonPath('status', 'EN_ATTENTE');

    // Le stock est retiré une seule fois
    expect(Product::find(2)->stock)->toBe(2);
});

it('refuse un code expiré ou désactivé', function () {
    $this->postJson('/api/promo-codes/check', ['code' => 'BIENVENUE15'])->assertStatus(422);
    $this->postJson('/api/promo-codes/check', ['code' => 'AWA20'])->assertStatus(422);
    $this->postJson('/api/promo-codes/check', ['code' => 'teranga10'])->assertOk()->assertJsonPath('percent', 10);
});

it('applique la remise fidélité dès 25 000 FCFA sans la cumuler', function () {
    $this->postJson('/api/orders', [
        'fullName' => 'Client Fidèle',
        'phone' => '771234567',
        'zoneId' => 1,
        'fulfillmentMode' => 'PICKUP',
        'lines' => [['productId' => 1, 'quantity' => 2, 'price' => 17500]],
    ])->assertCreated()
        ->assertJsonPath('subtotal', 35000)
        ->assertJsonPath('discount', 1750)
        ->assertJsonPath('total', 33250);
});

it('demande une nouvelle confirmation si le prix a changé', function () {
    Product::find(1)->update(['price' => 18500]);

    $this->postJson('/api/orders', [
        'fullName' => 'Fatou Démo',
        'phone' => '771234567',
        'zoneId' => 1,
        'fulfillmentMode' => 'PICKUP',
        'lines' => cartLines(),
    ])->assertStatus(409)->assertJsonPath('code', 'PRICE_CHANGED');
});

it('bloque un panier dont le stock est insuffisant', function () {
    $this->postJson('/api/orders', [
        'fullName' => 'Fatou Démo',
        'phone' => '771234567',
        'zoneId' => 1,
        'fulfillmentMode' => 'PICKUP',
        'lines' => [['productId' => 2, 'quantity' => 10, 'price' => 700]],
    ])->assertStatus(422)->assertJsonPath('code', 'STOCK');
});

it('exige l’adresse seulement pour une livraison', function () {
    $this->postJson('/api/orders', [
        'fullName' => 'Fatou Démo',
        'phone' => '771234567',
        'zoneId' => 4,
        'fulfillmentMode' => 'DELIVERY',
        'lines' => cartLines(),
    ])->assertStatus(422)->assertJsonValidationErrors('address');
});

it('n’autorise que les transitions prévues et restitue le stock à l’annulation', function () {
    $this->patchJson('/api/admin/orders/TM-DEMO-001/status', ['status' => 'TERMINEE'])->assertStatus(422);

    $before = Product::find(9)->stock;
    $this->patchJson('/api/admin/orders/TM-DEMO-004/status', ['status' => 'ANNULEE'])
        ->assertOk()
        ->assertJsonPath('status', 'ANNULEE');

    expect(Product::find(9)->stock)->toBe($before + 1);

    // Une commande annulée est un état final
    $this->patchJson('/api/admin/orders/TM-DEMO-004/status', ['status' => 'CONFIRMEE'])->assertStatus(422);
});

it('masque un produit désactivé dans la boutique', function () {
    $this->patchJson('/api/admin/products/11', ['active' => false])->assertOk();

    $this->getJson('/api/products/11')->assertNotFound();
    expect(collect($this->getJson('/api/products')->json())->pluck('id'))->not->toContain(11);
});

it('refuse un prix promotionnel supérieur au prix normal', function () {
    $this->postJson('/api/admin/products', [
        'name' => 'Thiakry',
        'category_id' => 5,
        'unit' => 'pot',
        'price' => 1500,
        'sale_price' => 1800,
        'stock' => 3,
    ])->assertStatus(422)->assertJsonValidationErrors('sale_price');
});
