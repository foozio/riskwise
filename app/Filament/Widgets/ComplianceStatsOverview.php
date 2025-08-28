<?php

namespace App\Filament\Widgets;

use App\Models\ComplianceFramework;
use App\Models\ComplianceRequirement;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ComplianceStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Frameworks', ComplianceFramework::count())
                ->description('Compliance frameworks')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
            Stat::make('Requirements', ComplianceRequirement::count())
                ->description('Total requirements')
                ->descriptionIcon('heroicon-m-list-bullet')
                ->color('success'),
            Stat::make('Avg. Requirements', round(ComplianceFramework::withCount('requirements')->get()->avg('requirements_count'), 1))
                ->description('Requirements per framework')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('warning'),
        ];
    }
}