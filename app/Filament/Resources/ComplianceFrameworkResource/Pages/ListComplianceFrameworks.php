<?php

namespace App\Filament\Resources\ComplianceFrameworkResource\Pages;

use App\Filament\Resources\ComplianceFrameworkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComplianceFrameworks extends ListRecords
{
    protected static string $resource = ComplianceFrameworkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}