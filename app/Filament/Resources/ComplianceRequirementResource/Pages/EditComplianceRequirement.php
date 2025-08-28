<?php

namespace App\Filament\Resources\ComplianceRequirementResource\Pages;

use App\Filament\Resources\ComplianceRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComplianceRequirement extends EditRecord
{
    protected static string $resource = ComplianceRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}