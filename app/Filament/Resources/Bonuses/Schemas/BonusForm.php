<?php

namespace App\Filament\Resources\Bonuses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BonusForm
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
                Select::make('jenis_bonus')
                    ->options(['ritase' => 'Ritase', 'jarak' => 'Jarak', 'performa' => 'Performa', 'lainnya' => 'Lainnya'])
                    ->default('ritase')
                    ->required(),
                TextInput::make('keterangan'),
                TextInput::make('nominal')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
