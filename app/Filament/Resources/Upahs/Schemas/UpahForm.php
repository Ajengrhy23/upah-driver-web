<?php

namespace App\Filament\Resources\Upahs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UpahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('driver_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('tanggal')
                    ->required(),
                TextInput::make('jumlah_km')
                    ->required()
                    ->numeric(),
                TextInput::make('upah_per_km')
                    ->required()
                    ->numeric(),
                TextInput::make('bonus driver')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('total_upah')
                    ->required()
                    ->numeric(),
            ]);
    }
}
