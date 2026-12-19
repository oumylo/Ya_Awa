<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use App\Models\Product;
use App\Models\Zone;
use App\Models\PromoCode;
use App\Models\Order;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $data = json_decode(File::get(base_path('database/data/demon.js')), true);

           foreach ($data['categories'] as $category) {
            Category::create([
                'id' => (int) $category['id'],
                'name' => $category['name'],
                'color' => $category['color'],
                'image' => $category['image'],
            ]);
        }

        foreach ($data['products'] as $product) {
            Product::create([
                'id' => (int) $product['id'],
                'category_id' => (int) $product['categoryId'],
                'name' => $product['name'],
                'price' => $product['price'],
                'sale_price' => $product['salePrice'],
                'stock' => $product['stock'],
                'unit' => $product['unit'],
                'origin' => $product['origin'],
                'description' => $product['description'],
                'image' => $product['image'],
                'active' => $product['active'],
                'featured' => $product['featured'],
            ]);
         }


        // DEMANDE 09 : les quartiers desservis et leurs frais de livraison
        $zones = [
            1 => ['Castors', 500],
            2 => ['Liberté 6', 1000],
            3 => ['Grand-Yoff', 1500],
            4 => ['Ouakam', 2000],
            5 => ['Parcelles Assainies', 2500],
        ];

        foreach ($zones as $id => [$name, $fee]) {
            Zone::create(['id' => $id, 'name' => $name, 'delivery_fee' => $fee]);
        }

        // DEMANDE 07 : un code valide, un code expiré et un code désactivé
        PromoCode::create(['code' => 'TERANGA10', 'percent' => 10, 'active' => true, 'expires_at' => null]);
        PromoCode::create(['code' => 'BIENVENUE15', 'percent' => 15, 'active' => true, 'expires_at' => '2026-06-30']);
        PromoCode::create(['code' => 'AWA20', 'percent' => 20, 'active' => false, 'expires_at' => null]);

        // DEMANDES 10 / 15 / 16 / 21 : les 10 commandes de démonstration du template
        $products = Product::all()->keyBy('id');

        $demoOrders = [
            ['001', 'Fatou · Démo', 4, 'DELIVERY', 'Rue de démonstration, porte 12 — adresse fictive', 'Merci de regrouper les produits dans un seul panier. Exemple fictif.', 'EN_ATTENTE', [[1, 1, 17500], [2, 2, 700], [17, 1, 1200]], 'TERANGA10', '2026-10-12 10:30'],
            ['002', 'Moussa · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'CONFIRMEE', [[2, 1, 700]], null, '2026-10-02 10:00'],
            ['003', 'Aminata · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'EN_PREPARATION', [[4, 2, 2000]], null, '2026-10-03 10:00'],
            ['004', 'Ibrahima · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'PRETE', [[9, 1, 4200]], null, '2026-10-04 10:00'],
            ['005', 'Mariama · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'TERMINEE', [[17, 2, 1200]], null, '2026-10-05 10:00'],
            ['006', 'Ousmane · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'ANNULEE', [[18, 1, 1600]], null, '2026-10-06 10:00'],
            ['007', 'Aïssatou · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'TERMINEE', [[19, 2, 2500]], null, '2026-10-07 10:00'],
            ['008', 'Cheikh · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'EN_ATTENTE', [[5, 1, 650]], null, '2026-10-08 10:00'],
            ['009', 'Khady · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'CONFIRMEE', [[6, 2, 1000]], null, '2026-10-09 10:00'],
            ['010', 'Boubacar · Démo', 1, 'PICKUP', null, 'Commande fictive ; aucun contact réel.', 'TERMINEE', [[10, 1, 650]], null, '2026-10-10 10:00'],
        ];

        $path = ['EN_ATTENTE', 'CONFIRMEE', 'EN_PREPARATION', 'PRETE', 'TERMINEE'];

        foreach ($demoOrders as [$number, $name, $zoneId, $mode, $address, $note, $status, $lines, $code, $date]) {
            $subtotal = array_sum(array_map(fn ($line) => $line[1] * $line[2], $lines));
            $discount = $code ? (int) round($subtotal * 10 / 100) : 0;
            $delivery = $mode === 'DELIVERY' ? $zones[$zoneId][1] : 0;
            $createdAt = Carbon::parse($date);

            $order = Order::create([
                'reference' => 'TM-DEMO-'.$number,
                'customer_name' => $name,
                'phone' => '000000'.$number,
                'zone_id' => $zoneId,
                'fulfillment_mode' => $mode,
                'address' => $address,
                'note' => $note,
                'status' => $status,
                'promo_code' => $code,
                'discount_label' => $code ? 'Réduction (10 %)' : null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery_fee' => $delivery,
                'total' => $subtotal - $discount + $delivery,
            ]);
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            foreach ($lines as [$productId, $quantity, $price]) {
                $order->items()->create([
                    'product_id' => $productId,
                    'name' => $products[$productId]->name,
                    'unit' => $products[$productId]->unit,
                    'unit_price' => $price,
                    'quantity' => $quantity,
                    'line_total' => $price * $quantity,
                ]);
            }

            // L'historique reprend chaque étape jusqu'au statut actuel
            $order->events()->create(['status' => 'EN_ATTENTE', 'label' => 'Commande créée', 'created_at' => $createdAt]);
            $steps = $status === 'ANNULEE' ? [] : array_slice($path, 1, array_search($status, $path));
            foreach ($steps as $index => $step) {
                $order->events()->create([
                    'status' => $step,
                    'label' => Order::STATUSES[$step],
                    'created_at' => $createdAt->copy()->addHours($index + 1),
                ]);
            }
            if ($status === 'ANNULEE') {
                $order->events()->create(['status' => 'ANNULEE', 'label' => 'Commande annulée, stock restitué', 'created_at' => $createdAt->copy()->addHour()]);
            }
        }

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

    }
}
