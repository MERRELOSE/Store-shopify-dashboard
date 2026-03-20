<?php

namespace App\Filament\Widgets;

use App\Models\Shop;
use App\Models\Order; // On n'oublie pas d'importer le modèle Order
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters; 
    // Le chiffre 1 assure qu'il sera tout en haut
    protected static ?int $sort = 1; 
    protected ?string $heading = 'Performances en Temps Réel';

    protected function getStats(): array
    {
        // Calcul des vraies données depuis la base de données
        $totalRevenue = Order::sum('total_price');
        $averageCart = Order::avg('total_price') ?? 0; // 0 si pas de commande
        $totalOrders = Order::count();

        // Petit tableau pour le graphique (les 7 derniers jours de commandes)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $chartData[] = Order::whereDate('processed_at', now()->subDays($i))->sum('total_price');
        }

        return [
            // 1. Chiffre d'Affaires Réel
            Stat::make('Chiffre d\'Affaires', number_format($totalRevenue, 2, ',', ' ') . ' €')
                ->description('Total généré')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('success')
                ->chart($chartData), // Affiche la courbe des 7 derniers jours

            // 2. Nombre de Commandes Réel
            Stat::make('Commandes', $totalOrders)
                ->description('Total commandes reçues')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),

            // 3. Panier Moyen Réel
            Stat::make('Panier Moyen', number_format($averageCart, 2, ',', ' ') . ' €')
                ->description('Valeur moyenne')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
            
            // 4. Boutiques
            Stat::make('Boutiques Actives', Shop::where('is_active', true)->count())
                ->description('Boutiques connectées')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('gray'),
        ];
    }
}