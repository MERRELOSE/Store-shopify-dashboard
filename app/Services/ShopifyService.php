<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    protected string $domain;
    protected string $token;
    protected string $apiVersion = '2024-01';

    public function __construct(string $domain, string $token)
    {
        // On s'assure que le domaine est propre (sans https://)
        $this->domain = str_replace(['https://', 'http://'], '', $domain);
        
        // Si le domaine ne finit pas par myshopify.com, on l'ajoute (sécurité)
        if (!str_contains($this->domain, 'myshopify.com')) {
            $this->domain .= '.myshopify.com';
        }
        
        $this->token = $token;
    }

    /**
     * Envoie une requête GET à Shopify
     */
    public function get(string $endpoint, array $params = [])
    {
        $url = "https://{$this->domain}/admin/api/{$this->apiVersion}/{$endpoint}";

        $response = Http::withOptions([
            'verify' => false, // Désactive SSL check
        ])->withHeaders([
            'X-Shopify-Access-Token' => $this->token,
            'Content-Type' => 'application/json',
        ])->get($url, $params);

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }
}