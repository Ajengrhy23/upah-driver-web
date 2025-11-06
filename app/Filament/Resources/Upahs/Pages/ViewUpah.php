<?php

namespace App\Filament\Resources\Upahs\Pages;

use App\Filament\Resources\Upahs\UpahResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUpah extends ViewRecord
{
    protected static string $resource = UpahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
