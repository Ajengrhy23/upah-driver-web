<?php

namespace App\Filament\Resources\Upahs;

use App\Filament\Resources\Upahs\Pages\CreateUpah;
use App\Filament\Resources\Upahs\Pages\EditUpah;
use App\Filament\Resources\Upahs\Pages\ListUpahs;
use App\Filament\Resources\Upahs\Pages\ViewUpah;
use App\Filament\Resources\Upahs\Schemas\UpahForm;
use App\Filament\Resources\Upahs\Schemas\UpahInfolist;
use App\Filament\Resources\Upahs\Tables\UpahsTable;
use App\Models\Upah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UpahResource extends Resource
{
    protected static ?string $model = Upah::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Upah';

    public static function form(Schema $schema): Schema
    {
        return UpahForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UpahInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UpahsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUpahs::route('/'),
            'create' => CreateUpah::route('/create'),
            'view' => ViewUpah::route('/{record}'),
            'edit' => EditUpah::route('/{record}/edit'),
        ];
    }
}
