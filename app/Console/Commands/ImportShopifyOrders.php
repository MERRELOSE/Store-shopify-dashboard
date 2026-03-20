<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Shop;
use App\Services\ShopifyService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ImportShopifyOrders extends Command
{
    // Le nom de la commande à taper dans le terminal
    protected $signature = 'shopify:import-orders {shop_id?}';

    // La description
    protected $description = 'Importe les commandes de l\'année 2025 depuis Shopify';

    public function handle()
    {
        // 1. On récupère les boutiques actives
        $shopId = $this->argument('shop_id');
        
        $query = Shop::where('is_active', true);
        if ($shopId) {
            $query->where('id', $shopId);
        }
        
        $shops = $query->get();

        if ($shops->isEmpty()) {
            $this->error("Aucune boutique active trouvée.");
            return;
        }

        // 2. On boucle sur chaque boutique
        foreach ($shops as $shop) {
            $this->info("Traitement de la boutique : {$shop->name} ({$shop->domain}) - Récupération 2025...");

            // On initialise notre Service de connexion
            $service = new ShopifyService($shop->domain, $shop->access_token);

            // MODIFICATION ICI : On filtre sur l'année 2025 et on augmente la limite à 250
            $data = $service->get('orders.json', [
                'status' => 'any',
                'limit' => 250, // Maximum autorisé par page
                'created_at_min' => '2025-01-01T00:00:00Z',
                'created_at_max' => '2025-12-31T23:59:59Z',
            ]);

            if (!$data || !isset($data['orders'])) {
                $this->error("❌ Erreur lors de la récupération pour {$shop->name}");
                continue;
            }

            $orders = $data['orders'];
            $count = 0;

            // 3. On enregistre chaque commande
            foreach ($orders as $shopifyOrder) {
                Order::updateOrCreate(
                    ['shopify_id' => $shopifyOrder['id'], 'shop_id' => $shop->id],
                    [
                        'order_number' => $shopifyOrder['name'],
                        'total_price' => $shopifyOrder['total_price'],
                        'currency' => $shopifyOrder['currency'],
                        'financial_status' => $shopifyOrder['financial_status'],
                        'fulfillment_status' => $shopifyOrder['fulfillment_status'] ?? 'unfulfilled',
                        'processed_at' => Carbon::parse($shopifyOrder['processed_at']),
                        
                        // CHAMPS CLIENTS
                        'customer_first_name' => $shopifyOrder['customer']['first_name'] ?? null,
                        'customer_last_name' => $shopifyOrder['customer']['last_name'] ?? null,
                        'customer_email' => $shopifyOrder['customer']['email'] ?? null,

                        // LA SAUVEGARDE TOTALE
                        'shopify_data' => $shopifyOrder, 
                    ]
                );
                $count++;
            }

            $this->info("✅ {$count} commandes de 2025 importées/mises à jour pour {$shop->name}.");
        }
    }
}