<?php

namespace App\Filament\Resources\Upahs\Pages;

use App\Filament\Resources\Upahs\UpahResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditUpah extends EditRecord
{
    protected static string $resource = UpahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
