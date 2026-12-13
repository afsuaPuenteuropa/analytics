<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Disco')
                    ->columns(2)
                    ->components([
                        TextEntry::make('icon')
                            ->label('')
                            ->size('xl'),
                        TextEntry::make('name')
                            ->label('Álbum')
                            ->weight('semibold'),
                        TextEntry::make('artist')
                            ->label('Artista'),
                        TextEntry::make('record_label')
                            ->label('Sello discográfico')
                            ->placeholder('-'),
                        TextEntry::make('release_year')
                            ->label('Año'),
                        TextEntry::make('format')
                            ->label('Formato'),
                        TextEntry::make('condition')
                            ->label('Estado'),
                        TextEntry::make('category.name')
                            ->label('Género')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('sku')
                            ->label('SKU'),
                        TextEntry::make('price')
                            ->money('EUR'),
                        TextEntry::make('compare_price')
                            ->money('EUR')
                            ->placeholder('-'),
                        TextEntry::make('stock')
                            ->numeric(),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                    ]),
                Section::make('Estado')
                    ->columns(2)
                    ->components([
                        IconEntry::make('is_active')
                            ->label('Activo')
                            ->boolean(),
                        IconEntry::make('is_featured')
                            ->label('Destacado')
                            ->boolean(),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
