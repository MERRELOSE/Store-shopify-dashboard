<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 1. Crée une boutique de test
        $shop = \App\Models\Shop::create([
            'name' => 'Boutique Paris (Démo)',
            'domain' => 'demo-paris.myshopify.com',
            'access_token' => 'fake_token_123',
            'currency' => 'EUR',
            'is_active' => true,
        ]);

        // 2. Génère 50 fausses commandes sur les 30 derniers jours
        for ($i = 0; $i < 50; $i++) {
            \App\Models\Order::create([
                'shop_id' => $shop->id,
                'shopify_id' => 100000 + $i,
                'order_number' => '#10' . $i,
                'total_price' => rand(20, 150), // Prix aléatoire entre 20 et 150€
                'currency' => 'EUR',
                'financial_status' => 'paid',
                'fulfillment_status' => rand(0, 1) ? 'fulfilled' : 'unfulfilled',
                // Date aléatoire dans les 30 derniers jours
                'processed_at' => now()->subDays(rand(0, 30)),
            ]);
        }
    }

}
