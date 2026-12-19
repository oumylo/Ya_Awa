<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DEMANDES 07 / 09 / 10 / 16 : codes promo, quartiers, commandes et historique.
     */
    public function up(): void
    {
        // DEMANDE 09 : les quartiers et leurs frais de livraison
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('delivery_fee');
            $table->timestamps();
        });

        // DEMANDE 07 : les codes promo
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->unsignedTinyInteger('percent');
            $table->boolean('active')->default(true);
            $table->date('expires_at')->nullable();
            $table->timestamps();
        });

        // DEMANDE 10 : la commande garde les prix et coordonnées du moment
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->foreignId('zone_id')->constrained()->restrictOnDelete();
            $table->string('fulfillment_mode', 10); // PICKUP ou DELIVERY
            $table->text('address')->nullable();
            $table->text('note')->nullable();
            $table->string('status', 20)->default('EN_ATTENTE');
            $table->string('promo_code')->nullable();
            $table->string('discount_label')->nullable();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('total');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('unit', 100);
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('line_total');
        });

        // DEMANDE 16 : l'historique des changements de statut
        Schema::create('order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20);
            $table->string('label');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_events');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('zones');
    }
};
