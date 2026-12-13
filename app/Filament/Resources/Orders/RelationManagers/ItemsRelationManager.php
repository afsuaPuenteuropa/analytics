<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Purchased products';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                TextColumn::make('product_name')
                    ->label('Product')
                    ->searchable()
                    ->weight('semibold')
                    ->description(fn ($record): string => $record->product_sku),
                TextColumn::make('unit_price')
                    ->money('EUR')
                    ->label('Unit price'),
                TextColumn::make('quantity')
                    ->numeric()
                    ->alignCenter(),
                TextColumn::make('subtotal')
                    ->money('EUR')
                    ->weight('semibold'),
            ]);
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
