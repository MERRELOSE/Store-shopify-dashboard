<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Lien vers notre table 'shops' (clé étrangère)
            // Si on supprime une boutique, ça supprime ses commandes automatiquement (cascade)
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            
            // ID unique de la commande chez Shopify
            // BigInteger car c'est un nombre énorme (ex: 5647382910)
            $table->unsignedBigInteger('shopify_id')->unique();
            
            // Numéro de commande lisible (ex: #1001)
            $table->string('order_number');
            
            // Montants
            $table->decimal('total_price', 10, 2); // Prix total (ex: 150.50)
            $table->string('currency', 3); // Devise (EUR, USD...)
            
            // Statuts
            $table->string('financial_status'); // paid, pending, refunded
            $table->string('fulfillment_status')->nullable(); // fulfilled, unfulfilled (peut être vide)
            
            // Dates
            $table->timestamp('processed_at'); // Date de la commande chez Shopify
            
            $table->timestamps(); // Created_at et Updated_at de notre base
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};