<?php

namespace App\Filament\Widgets;

use App\Models\IsoControl;
use Filament\Widgets\ChartWidget;

class ISOControlsChart extends ChartWidget
{
    protected static ?string $heading = 'ISO Controls by Type';

    protected function getData(): array
    {
        $controls = IsoControl::all();
        
        // Group controls by control_type
        $types = $controls->groupBy('control_type')->map->count();
        
        return [
            'datasets' => [
                [
                    'label' => 'Number of Controls',
                    'data' => $types->values()->toArray(),
                    'backgroundColor' => [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(153, 102, 255)',
                        'rgb(255, 159, 64)',
                    ],
                ],
            ],
            'labels' => $types->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}