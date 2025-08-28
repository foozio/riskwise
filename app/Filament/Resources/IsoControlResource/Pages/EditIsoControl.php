<?php

namespace App\Filament\Resources\IsoControlResource\Pages;

use App\Filament\Resources\IsoControlResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIsoControl extends EditRecord
{
    protected static string $resource = IsoControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}