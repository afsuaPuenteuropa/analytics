<?php

namespace App\Filament\Resources\Analytics\Tables;

use App\Models\Analytic;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('10s')
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('key')
                    ->label('Event')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Analytic::labelFor($state))
                    ->color(fn (string $state): string => Analytic::colorFor($state))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('User')
                    ->placeholder('Guest')
                    ->searchable(),
                TextColumn::make('product.name')
                    ->label('Product')
                    ->placeholder('—')
                    ->limit(30)
                    ->searchable(),
                TextColumn::make('order.number')
                    ->label('Order')
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('path')
                    ->limit(40)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('metadata')
                    ->formatStateUsing(fn (?array $state): string => $state ? (string) json_encode($state) : '—')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('session_id')
                    ->label('Session')
                    ->limit(12)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->label('Event')
                    ->options(Analytic::KEYS)
                    ->multiple(),
                SelectFilter::make('product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when(
                            $data['from'] ?? null,
                            fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', $date),
                        )
                        ->when(
                            $data['until'] ?? null,
                            fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', $date),
                        )),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
