<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\ViewRecord; // <--- C'est la seule différence majeure

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;
}