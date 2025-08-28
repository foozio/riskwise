<?php

namespace App\Filament\Widgets;

use App\Models\ActionItem;
use App\Models\Incident;
use App\Models\Risk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class IRMStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Risks', Risk::count())
                ->description('All identified risks')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
            Stat::make('Open Incidents', Incident::where('status', 'open')->count())
                ->description('Incidents requiring attention')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
            Stat::make('Pending Actions', ActionItem::where('status', 'open')->count())
                ->description('Action items to complete')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'),
        ];
    }
}