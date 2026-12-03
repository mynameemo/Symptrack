<?php

namespace App\Filament\Resources\Carousels;

use App\Filament\Resources\Carousels\Pages\CreateCarousel;
use App\Filament\Resources\Carousels\Pages\EditCarousel;
use App\Filament\Resources\Carousels\Pages\ListCarousels;
use App\Filament\Resources\Carousels\Schemas\CarouselForm;
use App\Filament\Resources\Carousels\Tables\CarouselsTable;
use App\Models\Carousel;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CarouselResource extends Resource
{
    protected static ?string $model = Carousel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Hero Carousel';

    protected static ?string $modelLabel = 'carousel slide';

    protected static ?string $pluralModelLabel = 'hero carousel';

    public static function form(Schema $schema): Schema
    {
        return CarouselForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarouselsTable::configure($table);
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
            'index' => ListCarousels::route('/'),
            'create' => CreateCarousel::route('/create'),
            'edit' => EditCarousel::route('/{record}/edit'),
        ];
    }
}
