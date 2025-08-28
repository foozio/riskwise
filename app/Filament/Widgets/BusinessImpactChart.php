<?php

namespace App\Filament\Widgets;

use App\Models\BusinessImpact;
use Filament\Widgets\ChartWidget;

class BusinessImpactChart extends ChartWidget
{
    protected static ?string $heading = 'Business Impact by Priority';

    protected function getData(): array
    {
        $impacts = BusinessImpact::all();
        
        // Group impacts by priority label
        $priorities = $impacts->map(function ($impact) {
            $impact->priority_label = $impact->priority_label;
            return $impact;
        })->groupBy('priority_label')->map->count();
        
        return [
            'datasets' => [
                [
                    'label' => 'Number of Processes',
                    'data' => $priorities->values()->toArray(),
                    'backgroundColor' => [
                        'rgb(255, 99, 132)', // Critical - Red
                        'rgb(255, 159, 64)', // High - Orange
                        'rgb(255, 205, 86)', // Medium - Yellow
                        'rgb(75, 192, 192)', // Low - Green
                        'rgb(153, 102, 255)', // Very Low - Purple
                    ],
                ],
            ],
            'labels' => $priorities->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}