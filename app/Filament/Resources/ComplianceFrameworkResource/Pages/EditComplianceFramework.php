<?php

namespace App\Filament\Resources\ComplianceFrameworkResource\Pages;

use App\Filament\Resources\ComplianceFrameworkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComplianceFramework extends EditRecord
{
    protected static string $resource = ComplianceFrameworkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}