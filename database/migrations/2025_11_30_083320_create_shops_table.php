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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom interne (ex: "Boutique France")
            $table->string('domain')->unique(); // ex: "mon-shop.myshopify.com"
            $table->string('access_token'); // Le Token Admin Shopify (shpat_...)
            $table->string('currency')->default('EUR'); // Devise de la boutique
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
