<?php

namespace App\Filament\Resources\MedicalConditions;

use App\Filament\Resources\MedicalConditions\Pages\CreateMedicalCondition;
use App\Filament\Resources\MedicalConditions\Pages\EditMedicalCondition;
use App\Filament\Resources\MedicalConditions\Pages\ListMedicalConditions;
use App\Filament\Resources\MedicalConditions\Schemas\MedicalConditionForm;
use App\Filament\Resources\MedicalConditions\Tables\MedicalConditionsTable;
use App\Models\MedicalCondition;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MedicalConditionResource extends Resource
{
    protected static ?string $model = MedicalCondition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldExclamation;

    protected static string|UnitEnum|null $navigationGroup = 'Health Library';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MedicalConditionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MedicalConditionsTable::configure($table);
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
            'index' => ListMedicalConditions::route('/'),
            'create' => CreateMedicalCondition::route('/create'),
            'edit' => EditMedicalCondition::route('/{record}/edit'),
        ];
    }
}
