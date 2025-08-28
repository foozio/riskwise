<?php

namespace App\Filament\Resources\BusinessImpactResource\Pages;

use App\Filament\Resources\BusinessImpactResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBusinessImpacts extends ListRecords
{
    protected static string $resource = BusinessImpactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}