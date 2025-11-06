<?php

namespace App\Filament\Resources\Ritases\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RitaseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('driver_id')
                    ->numeric(),
                TextEntry::make('tanggal')
                    ->date(),
                TextEntry::make('Alamat muat'),
                TextEntry::make('Alamat bongkar'),
                TextEntry::make('jarak_km')
                    ->numeric(),
                TextEntry::make('upah_per_rit')
                    ->numeric(),
                TextEntry::make('jumlah_rit')
                    ->numeric(),
                TextEntry::make('total_upah')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
