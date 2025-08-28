<?php

namespace App\Filament\Resources\ComplianceRequirementResource\Pages;

use App\Filament\Resources\ComplianceRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewComplianceRequirement extends ViewRecord
{
    protected static string $resource = ComplianceRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}