<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\UserData\UserDataResource;
use App\Models\UserData;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestSymptomLogs extends TableWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Latest symptom logs';

    public function table(Table $table): Table
    {
        return $table
            ->query(UserData::query()->latest('logged_at'))
            ->defaultPaginationPageOption(5)
            ->paginated([5, 10, 25])
            ->recordUrl(fn (UserData $record) => UserDataResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('user_name')
                    ->label('Patient')
                    ->weight('medium')
                    ->searchable(),
                TextColumn::make('symptom_name')
                    ->label('Symptom')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('severity')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state . ' / 10')
                    ->color(fn ($state) => match (true) {
                        $state >= 7 => 'danger',
                        $state >= 4 => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('trigger_name')
                    ->label('Trigger')
                    ->placeholder('—'),
                TextColumn::make('logged_at')
                    ->label('Logged')
                    ->since()
                    ->dateTimeTooltip()
                    ->sortable(),
            ]);
    }
}
