<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category')
                    ->columns(2)
                    ->components([
                        TextEntry::make('icon')
                            ->label('')
                            ->size('xl'),
                        TextEntry::make('name')
                            ->weight('semibold'),
                        TextEntry::make('slug'),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('position')
                            ->numeric(),
                        TextEntry::make('created_at')
                            ->dateTime(),
                    ]),
            ]);
    }
}
