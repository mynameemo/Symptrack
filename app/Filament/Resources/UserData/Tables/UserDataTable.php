<?php

namespace App\Filament\Resources\UserData\Tables;

use App\Models\UserData;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserDataTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('logged_at', 'desc')
            ->striped()
            ->columns([
                TextColumn::make('user_name')
                    ->label('Patient')
                    ->weight('medium')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->searchable(),
                TextColumn::make('symptom_name')
                    ->label('Symptom')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
                TextColumn::make('severity')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state . ' / 10')
                    ->color(fn ($state) => match (true) {
                        $state >= 7 => 'danger',
                        $state >= 4 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('duration_value')
                    ->label('Duration')
                    ->formatStateUsing(fn ($state, UserData $record) => trim($state . ' ' . $record->duration_unit))
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('trigger_name')
                    ->label('Trigger')
                    ->icon(Heroicon::OutlinedBolt)
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('medication_name')
                    ->label('Medication')
                    ->description(fn (UserData $record) => $record->medication_dosage)
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('logged_at')
                    ->label('Logged')
                    ->dateTime('M j, Y · g:i A')
                    ->sortable(),
                TextColumn::make('duration_unit')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('medication_dosage')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('severity_band')
                    ->label('Severity')
                    ->options([
                        'mild' => 'Mild (1–3)',
                        'moderate' => 'Moderate (4–6)',
                        'severe' => 'Severe (7–10)',
                    ])
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        'mild' => $query->whereBetween('severity', [1, 3]),
                        'moderate' => $query->whereBetween('severity', [4, 6]),
                        'severe' => $query->where('severity', '>=', 7),
                        default => $query,
                    }),
                Filter::make('last_7_days')
                    ->label('Last 7 days')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->where('logged_at', '>=', now()->subDays(7))),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentList)
            ->emptyStateHeading('No symptom logs yet')
            ->emptyStateDescription('Logs appear here as users record symptoms on the site.');
    }
}
