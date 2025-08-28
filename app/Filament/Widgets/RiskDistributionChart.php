<?php

namespace App\Filament\Widgets;

use App\Models\Risk;
use Filament\Widgets\ChartWidget;

class RiskDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Risk Distribution by Level';

    protected function getData(): array
    {
        $risks = Risk::all();
        
        $critical = $risks->where('risk_level', 'critical')->count();
        $high = $risks->where('risk_level', 'high')->count();
        $medium = $risks->where('risk_level', 'medium')->count();
        $low = $risks->where('risk_level', 'low')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Risks',
                    'data' => [$critical, $high, $medium, $low],
                    'backgroundColor' => [
                        'rgb(255, 99, 132)', // Critical - Red
                        'rgb(255, 159, 64)', // High - Orange
                        'rgb(255, 205, 86)', // Medium - Yellow
                        'rgb(75, 192, 192)', // Low - Green
                    ],
                ],
            ],
            'labels' => ['Critical', 'High', 'Medium', 'Low'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}