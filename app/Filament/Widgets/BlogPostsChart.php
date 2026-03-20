<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class BlogPostsChart extends ChartWidget
{
    use InteractsWithPageFilters;
    // Le chiffre 2 assure qu'il sera tout en bas
    protected static ?int $sort = 2; 
    // Une petite astuce bonus : Prend toute la largeur pour être plus joli
    protected int | string | array $columnSpan = 'full'; 
    // Titre du graphique (comme dans la doc : $heading)
    protected ?string $heading = 'Commandes (30 derniers jours)';

    // Couleur du graphique (comme dans la doc : $color)
    protected string $color = 'info';

    protected function getData(): array
    {
        // Utilisation du package Trend comme recommandé dans la doc
        $data = Trend::model(Order::class)
            ->between(
                start: now()->subDays(30),
                end: now(),
            )
            ->dateColumn('processed_at') // <--- C'EST LA CLÉ ! On utilise la vraie date de commande
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Nombre de commandes',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    // Si tu veux personnaliser les couleurs (section "Customizing the chart color")
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#9BD0F5',
                    'fill' => true, // Optionnel, pour remplir sous la courbe
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Type de graphique (comme dans la doc)
    }
}