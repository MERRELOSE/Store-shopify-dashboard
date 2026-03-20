<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    // C'est ici qu'on autorise les champs
    protected $fillable = [
        'shop_id',
        'shopify_id',
        'order_number',
        'total_price',
        'currency',
        'financial_status',
        'fulfillment_status',
        'processed_at',
        'customer_first_name',
        'customer_last_name',
        'customer_email',
        'shopify_data', 
    ];

        // La définition des types
    protected $casts = [
        'shopify_data' => 'array',     // Convertit le JSON en tableau PHP automatiquement
        'processed_at' => 'datetime',  // gère la date proprement
    ];

    // On garde ta relation si elle existe déjà
    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}