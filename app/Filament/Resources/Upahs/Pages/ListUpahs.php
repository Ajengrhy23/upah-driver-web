<?php

namespace App\Filament\Resources\Upahs\Pages;

use App\Filament\Resources\Upahs\UpahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUpahs extends ListRecords
{
    protected static string $resource = UpahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
