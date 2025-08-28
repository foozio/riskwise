<?php

namespace App\Filament\Resources\BusinessImpactResource\Pages;

use App\Filament\Resources\BusinessImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBusinessImpact extends EditRecord
{
    protected static string $resource = BusinessImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}