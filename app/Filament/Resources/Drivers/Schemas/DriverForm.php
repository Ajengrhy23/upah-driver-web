<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->required(),
                TextInput::make('nama_driver')
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('no_telepon')
                    ->tel()
                    ->required(),
                TextInput::make('no_sim')
                    ->required(),
                TextInput::make('nama_keluarga_1')
                    ->required(),
                TextInput::make('no_telp_kel_1')
                    ->tel()
                    ->required(),
                TextInput::make('nama_keluarga_2'),
                TextInput::make('no_telp_kel_2')
                    ->tel(),
                TextInput::make('pengalaman_kerja_1')
                    ->required(),
                TextInput::make('pengalaman_kerja_2'),
            ]);
    }
}
