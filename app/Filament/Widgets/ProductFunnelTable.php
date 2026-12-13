<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductFunnelTable extends TableWidget
{
    protected static ?int $sort = 6;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Embudo por producto (de la visita a la compra)')
            ->description('Seguimiento paso a paso de cada disco hasta su compra en los últimos 30 días.')
            ->query(function (): Builder {
                $since = now()->subDays(30);

                return Product::query()
                    ->where('is_active', true)
                    ->with('category')
                    ->withCount([
                        'analytics as views_count' => fn (Builder $query): Builder => $query
                            ->where('key', Analytic::KEY_PRODUCT_VIEWED)
                            ->where('created_at', '>=', $since),
                        'analytics as added_count' => fn (Builder $query): Builder => $query
                            ->where('key', Analytic::KEY_CART_ITEM_ADDED)
                            ->where('created_at', '>=', $since),
                        'analytics as removed_count' => fn (Builder $query): Builder => $query
                            ->where('key', Analytic::KEY_CART_ITEM_REMOVED)
                            ->where('created_at', '>=', $since),
                        'analytics as checkout_count' => fn (Builder $query): Builder => $query
                            ->where('key', Analytic::KEY_CHECKOUT_STARTED)
                            ->where('created_at', '>=', $since),
                        'analytics as purchased_count' => fn (Builder $query): Builder => $query
                            ->where('key', Analytic::KEY_ORDER_PLACED)
                            ->where('created_at', '>=', $since),
                    ]);
            })
            ->defaultSort('views_count', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Disco')
                    ->searchable()
                    ->weight('semibold')
                    ->description(fn (Product $record): string => $record->artist.' · '.$record->format),
                TextColumn::make('category.name')
                    ->label('Género')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('views_count')
                    ->label('Vistas')
                    ->numeric()
                    ->sortable()
                    ->color('info'),
                TextColumn::make('added_count')
                    ->label('En cesta')
                    ->numeric()
                    ->sortable()
                    ->color('warning'),
                TextColumn::make('removed_count')
                    ->label('Quitados')
                    ->numeric()
                    ->sortable()
                    ->color('gray'),
                TextColumn::make('checkout_count')
                    ->label('Checkouts')
                    ->numeric()
                    ->sortable()
                    ->color('primary'),
                TextColumn::make('purchased_count')
                    ->label('Compras')
                    ->numeric()
                    ->sortable()
                    ->color('success'),
                TextColumn::make('conversion')
                    ->label('Conversión')
                    ->state(function (Product $record): string {
                        $views = (int) $record->getAttribute('views_count');
                        $purchased = (int) $record->getAttribute('purchased_count');

                        if ($views <= 0) {
                            return '0.0%';
                        }

                        return number_format($purchased / $views * 100, 1).'%';
                    })
                    ->badge()
                    ->color(function (Product $record): string {
                        $views = (int) $record->getAttribute('views_count');
                        $purchased = (int) $record->getAttribute('purchased_count');

                        return $views > 0 && $purchased > 0 ? 'success' : 'gray';
                    }),
            ]);
    }
}
