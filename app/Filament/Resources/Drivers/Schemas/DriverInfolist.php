<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DriverInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nik'),
                TextEntry::make('nama_driver'),
                TextEntry::make('alamat')
                    ->columnSpanFull(),
                TextEntry::make('no_telepon'),
                TextEntry::make('no_sim'),
                TextEntry::make('nama_keluarga_1'),
                TextEntry::make('no_telp_kel_1'),
                TextEntry::make('nama_keluarga_2')
                    ->placeholder('-'),
                TextEntry::make('no_telp_kel_2')
                    ->placeholder('-'),
                TextEntry::make('pengalaman_kerja_1'),
                TextEntry::make('pengalaman_kerja_2')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
