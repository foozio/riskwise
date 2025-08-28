<?php

namespace App\Filament\Resources\ActionItemResource\Pages;

use App\Filament\Resources\ActionItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewActionItem extends ViewRecord
{
    protected static string $resource = ActionItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}