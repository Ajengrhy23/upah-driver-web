<?php

namespace App\Filament\Resources\Potongans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PotonganForm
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
                Select::make('jenis_potongan')
                    ->options([
            'return_barang' => 'Return barang',
            'refund_uang_jalan' => 'Refund uang jalan',
            'laka_lantas' => 'Laka lantas',
            'lainnya' => 'Lainnya',
        ])
                    ->default('lainnya')
                    ->required(),
                TextInput::make('keterangan'),
                TextInput::make('nominal')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
