<?php

namespace App\Filament\Resources\IsoControlResource\Pages;

use App\Filament\Resources\IsoControlResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewIsoControl extends ViewRecord
{
    protected static string $resource = IsoControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}