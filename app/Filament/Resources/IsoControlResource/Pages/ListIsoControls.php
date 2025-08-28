<?php

namespace App\Filament\Resources\IsoControlResource\Pages;

use App\Filament\Resources\IsoControlResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIsoControls extends ListRecords
{
    protected static string $resource = IsoControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}