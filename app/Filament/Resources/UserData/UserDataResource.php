<?php

namespace App\Filament\Resources\UserData;

use App\Filament\Resources\UserData\Pages\CreateUserData;
use App\Filament\Resources\UserData\Pages\EditUserData;
use App\Filament\Resources\UserData\Pages\ListUserData;
use App\Filament\Resources\UserData\Schemas\UserDataForm;
use App\Filament\Resources\UserData\Tables\UserDataTable;
use App\Models\UserData;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserDataResource extends Resource
{
    protected static ?string $model = UserData::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Health Tracking';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Symptom Logs';

    protected static ?string $modelLabel = 'symptom log';

    protected static ?string $pluralModelLabel = 'symptom logs';

    protected static ?string $recordTitleAttribute = 'symptom_name';

    public static function form(Schema $schema): Schema
    {
        return UserDataForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserDataTable::configure($table);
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
            'index' => ListUserData::route('/'),
            'create' => CreateUserData::route('/create'),
            'edit' => EditUserData::route('/{record}/edit'),
        ];
    }
}
