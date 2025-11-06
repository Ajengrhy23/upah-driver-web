<?php

namespace App\Filament\Resources\Ritases\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RitaseForm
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
                TextInput::make('Alamat muat')
                    ->required(),
                TextInput::make('Alamat bongkar')
                    ->required(),
                TextInput::make('jarak_km')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('upah_per_rit')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('jumlah_rit')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('total_upah')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
