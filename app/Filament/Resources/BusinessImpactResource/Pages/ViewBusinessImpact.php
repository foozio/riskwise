<?php

namespace App\Filament\Resources\BusinessImpactResource\Pages;

use App\Filament\Resources\BusinessImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBusinessImpact extends ViewRecord
{
    protected static string $resource = BusinessImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}